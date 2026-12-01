# Uptime Monitor — Verificação concorrente HTTP

Projeto de estudo de portfólio, desenvolvido com assistência de IA.

**Nível:** Avançado  
**Stack:** Go 1.23, HTTP, goroutines, channels, worker pool

## O que faz
Verifica endpoints autorizados em paralelo, com timeout, limite de concorrência e relatório JSON na ordem de entrada.

## Executar localmente
Pré-requisitos: Go 1.23+.

```bash
go run . -workers 4 -timeout 5s https://example.com
```

Código de saída 0 quando todos os endpoints respondem 2xx/3xx, 1 quando há falhas; 2 para argumentos inválidos (compile com go build para obter códigos diretamente).

## Arquitetura
`check` executa uma requisição, `run` distribui os trabalhos por goroutines; testes usam servidores HTTP locais.

## Testes
```bash
go test -race -v ./...
```

O workflow GitHub Actions executa os testes em Linux.

## Limitações
Verifica apenas o status HTTP, sem histórico, alertas ou agendamento. Use apenas endpoints que você tem autorização para monitorar.

## Aprendizado sugerido
Execute os testes, leia a função central, faça uma alteração pequena e acrescente um teste que demonstre a mudança. Documente a alteração no seu histórico Git.
