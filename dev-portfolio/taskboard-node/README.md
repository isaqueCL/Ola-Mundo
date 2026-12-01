# Flow — Kanban full-stack

Projeto de estudo de portfólio, desenvolvido com assistência de IA.

**Nível:** Avançado  
**Stack:** Node.js 22.13+, SQLite, REST API, HTML, CSS, JavaScript

## Funcionalidades
Cria, lista, edita, move e exclui tarefas; persistência SQLite, validação e consultas parametrizadas. Interface responsiva.

## Executar localmente
Instale Node.js 22.13+ (node:sqlite incluído; pode emitir aviso experimental). Não requer npm install.

```bash
npm start
```

Abra http://127.0.0.1:3000.

## Arquitetura
`server.js` contém rotas HTTP e persistência; `public/` é o frontend; `server.test.js` testa CRUD HTTP e reabertura do banco.

## Testes
```bash
npm test
```

## Limitações
Protótipo local, sem autenticação, multiusuário, controle de concorrência de edição ou deploy. Não exponha à internet.

## Aprendizado sugerido
Execute os testes, leia a função central, faça uma alteração e acrescente um teste que demonstre a mudança.
