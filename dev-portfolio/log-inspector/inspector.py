"""Summarize Apache/Nginx combined access logs locally; never modify the source."""
import argparse
import json
import re
from collections import Counter
from pathlib import Path

LINE = re.compile(r'^\S+ \S+ \S+ \[[^\]]+\] "(?P<method>\S+) (?P<target>\S+) HTTP/[^" ]+" (?P<status>\d{3}) (?P<size>\d+|-)(?:\s|$)')


def analyze(lines):
    statuses, paths, methods = Counter(), Counter(), Counter()
    invalid = total = transferred = 0
    for line in lines:
        match = LINE.match(line)
        if not match or not 100 <= int(match['status']) <= 599:
            invalid += 1
            continue
        total += 1
        statuses[match['status']] += 1
        paths[match['target'].split('?', 1)[0]] += 1
        methods[match['method']] += 1
        transferred += int(match['size']) if match['size'] != '-' else 0
    errors = sum(n for code,n in statuses.items() if int(code) >= 400)
    return {'requests':total,'invalid_lines':invalid,'bytes':transferred,
            'error_rate_pct': round(100*errors/total,2) if total else 0,
            'status_codes':dict(sorted(statuses.items())), 'methods':dict(methods),
            'top_paths':paths.most_common(10)}


def main():
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('log', type=Path); parser.add_argument('--output',type=Path)
    args=parser.parse_args()
    try:
        if args.output and args.output.resolve()==args.log.resolve():
            parser.error('Output must differ from source log')
        with args.log.open(encoding='utf-8',errors='replace') as src:
            report=json.dumps(analyze(src),indent=2,ensure_ascii=False)+'\n'
        if args.output: args.output.write_text(report,encoding='utf-8')
        else: print(report,end='')
    except OSError as exc: parser.exit(1,f'{exc}\n')

if __name__=='__main__': main()
