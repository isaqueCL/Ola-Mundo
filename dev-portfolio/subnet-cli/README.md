# Subnet CLI — Calculadora IPv4

Projeto de estudo de portfólio, desenvolvido com assistência de IA.

**Nível:** Intermediário  
**Stack:** C17, aritmética de bits, CLI

## O que faz
Calcula rede, máscara, broadcast e intervalo de hosts, inclusive /0, /31 e /32.

## Executar localmente
Pré-requisitos: GCC ou Clang e Python 3 para testes; no Windows use WSL ou MinGW (ajuste o executável).

```bash
gcc -std=c17 -Wall -Wextra -Werror subnet.c -o subnet
./subnet 192.168.1.37/26
```

Exibe rede 192.168.1.0, broadcast 192.168.1.63 e 62 hosts.

## Arquitetura
`subnet.c` valida o CIDR e usa inteiros de 32 bits para os endereços e 64 bits para a contagem.

## Testes
```bash
python -m unittest -v test.py
```

## Limitações
IPv4 apenas. /31 considera enlace ponto a ponto e /32 um host.

## Aprendizado sugerido
Execute os testes, leia a função central, faça uma alteração pequena e acrescente um teste que demonstre a mudança. Documente a alteração no seu histórico Git.
