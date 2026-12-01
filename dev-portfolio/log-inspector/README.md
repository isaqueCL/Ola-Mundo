# Log Inspector — Análise de logs

Projeto de estudo de portfólio, desenvolvido com assistência de IA.

**Nível:** Intermediário  
**Stack:** Python 3, regex, CLI, JSON

## O que faz
Analisa logs HTTP no formato combined, contabiliza status, erros, bytes, métodos e caminhos mais frequentes.

## Executar localmente
Pré-requisitos: Python 3.10+; sem dependências externas.

```bash
python inspector.py sample.log --output report.json
```

Relatório JSON salvo em report.json. Sem --output, imprime no terminal.

## Arquitetura
`inspector.py` separa análise e interface de terminal; `sample.log` contém dados fictícios.

## Testes
```bash
python -m unittest -v
```

## Limitações
Não interpreta todos os formatos de log; sanitização de dados reais é responsabilidade do operador.

## Aprendizado sugerido
Execute os testes, leia a função central, faça uma alteração pequena e acrescente um teste que demonstre a mudança. Documente a alteração no seu histórico Git.
