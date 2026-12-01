# Saldo — Dashboard financeiro

Projeto de estudo de portfólio, desenvolvido com assistência de IA.

**Nível:** Iniciante  
**Stack:** HTML, CSS, JavaScript (ES modules), localStorage

## O que faz
Controle local de receitas e despesas, valores em centavos inteiros, filtros e exclusão. Interface responsiva.

## Executar localmente
Pré-requisitos: Python 3 para servidor local; Node.js 22 para testes.

```bash
python -m http.server 8000
```

http://localhost:8000

## Arquitetura
`model.js` contém regras puras; `app.js` controla o DOM e a persistência.

## Testes
```bash
npm test
```

## Limitações
Sem sincronização, login ou backup remoto; não use para dados sensíveis.

## Aprendizado sugerido
Execute os testes, leia a função central, faça uma alteração pequena e acrescente um teste que demonstre a mudança. Documente a alteração no seu histórico Git.
