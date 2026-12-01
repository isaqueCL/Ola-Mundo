# StockCore — Inventory REST API

API REST demonstrativa para controle de estoque. Projeto de estudo desenvolvido com assistência de IA; dados fictícios.

## Stack
PHP 8.3+, POO, PDO, PostgreSQL 16, JSON e Docker Compose.

## Executar
1. Instale Docker Desktop.
2. Copie `.env.example` para `.env` (PowerShell: `Copy-Item .env.example .env`) e substitua a senha e o token por valores locais próprios.
3. Execute `docker compose up --build -d`.
4. Acesse http://localhost:8081/health. Para consultar produtos, envie o token no cabeçalho Authorization.

| Método | Rota | Finalidade |
|---|---|---|
| GET | /health | Disponibilidade HTTP (não testa o banco) |
| GET | /api/products | Listar produtos |
| GET | /api/products?low_stock=1 | Estoque de até 5 unidades |
| GET | /api/products/{id} | Consultar produto |
| POST | /api/products | Criar produto |
| PUT | /api/products/{id} | Atualizar produto |
| DELETE | /api/products/{id} | Excluir produto |

No PowerShell, use `curl.exe -H "Authorization: Bearer SEU_TOKEN" http://localhost:8081/api/products`.
POST e PUT recebem JSON com os campos sku, name, quantity e price_cents. O preço em centavos evita arredondamentos; o SKU é único. Use Content-Type: application/json. Respostas: 201 criação, 204 exclusão, 400 JSON inválido, 401 token inválido, 404 inexistente, 409 conflito, 422 validação.

## Testes
`php tests/run.php` valida as regras de domínio sem banco. Importe `docs/StockCore.postman_collection.json` no Postman, ajuste token e execute as requisições em ordem. Se necessário, use um SKU novo. O PostgreSQL ainda requer homologação integrada.

## Limitações
API local de laboratório, sem usuários individuais, paginação, auditoria, histórico ou rate limiting. Não exponha à internet. Próximos passos: Laravel, migrations e testes de integração.
