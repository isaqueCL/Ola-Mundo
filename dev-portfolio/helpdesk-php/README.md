# DeskFlow — IT Help Desk

Sistema demonstrativo de chamados de TI, inspirado em rotinas de suporte técnico. Dados fictícios. Projeto de estudo desenvolvido com assistência de IA.

## Funcionalidades
- Login local por senha configurada no ambiente e sessão PHP.
- Abertura, listagem, atualização de status e exclusão de chamados.
- Dashboard com contadores SQL e filtro de status.
- Interface responsiva, validação, PDO com prepared statements, escaping HTML e proteção CSRF.

## Tecnologias
PHP 8.3+, POO, MySQL 8.4, HTML, CSS, JavaScript, Docker Compose.

## Executar localmente
1. Instale Docker Desktop com Compose.
2. Copie `.env.example` para `.env` (`Copy-Item .env.example .env` no PowerShell ou `cp .env.example .env` no Linux).
3. Substitua as três senhas de exemplo por senhas locais próprias.
4. Execute `docker compose up --build -d`.
5. Acesse http://localhost:8080 e entre com `ADMIN_PASSWORD`.

O banco inicializa com três chamados fictícios. `docker compose down` encerra os serviços; `docker compose down -v` também apaga os dados.

## Arquitetura
`public/` contém a interface e o controlador; `src/Ticket.php` contém as regras de validação; `src/TicketRepository.php` concentra o acesso ao banco; `database/` contém a estrutura SQL.

## Testes
`php tests/run.php` executa verificações de domínio sem banco. Para homologação manual, crie um chamado, filtre por status, altere para resolvido, exclua e tente criar um chamado vazio. Integração com MySQL ainda precisa ser validada.

## Limitações e evolução
Protótipo local, com um administrador e sem recuperação de senha, limitação de tentativas, auditoria ou controle de acesso por usuário. Não destinado à produção. Próximos passos: autenticação com usuários persistidos, testes de integração e migração para Laravel.
