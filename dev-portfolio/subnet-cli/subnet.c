#include <stdio.h>
#include <stdlib.h>
#include <stdint.h>
#include <inttypes.h>
#include <string.h>
#include <ctype.h>

static int parse(const char *s, uint32_t *ip, unsigned *prefix) {
    unsigned long vals[5]; const char *p=s; char *end;
    for(int i=0;i<5;i++) {
        if(!isdigit((unsigned char)*p))return 0;
        vals[i]=strtoul(p,&end,10);
        if(end==p || vals[i]>(i==4?32UL:255UL))return 0;
        if(i<4){if(*end!=(i==3?'/':'.'))return 0;p=end+1;}
        else if(*end!='\0')return 0;
    }
    *ip=0;for(int i=0;i<4;i++)*ip=(*ip<<8)|(uint32_t)vals[i];*prefix=(unsigned)vals[4];return 1;
}
static void display(const char *label,uint32_t ip){printf("%s: %u.%u.%u.%u\n",label,(unsigned)(ip>>24),(unsigned)((ip>>16)&255),(unsigned)((ip>>8)&255),(unsigned)(ip&255));}
int main(int argc,char **argv){uint32_t ip;unsigned prefix;if(argc!=2||!parse(argv[1],&ip,&prefix)){fprintf(stderr,"Usage: subnet 192.168.1.10/24\n");return 1;}
    uint32_t mask=prefix?UINT32_MAX<<(32-prefix):0,network=ip&mask,last=network|~mask;uint64_t count=UINT64_C(1)<<(32-prefix);
    display("Network",network);display("Mask",mask);display("Last address",last);
    if(prefix<=30){display("Broadcast",last);display("First host",network+1);display("Last host",last-1);count-=2;}else{display("First host",network);display("Last host",last);puts("No directed broadcast (point-to-point /31 or host /32). ");}
    printf("Usable hosts: %" PRIu64 "\n",count);return 0;
}
