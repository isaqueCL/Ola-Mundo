# Library — Gestão de empréstimos

Projeto de estudo de portfólio, desenvolvido com assistência de IA.

**Nível:** Iniciante/intermediário  
**Stack:** Java 17+, POO, records, persistência em arquivo

## O que faz
Cadastro de livros, listagem, empréstimo e devolução com UUID e persistência local.

## Executar localmente
Pré-requisitos: JDK 17+.

```bash
javac Library.java LibraryTest.java
java Library add "Redes de Computadores" "Autor exemplo"
java Library list
```

Copie o UUID exibido e use java Library borrow UUID ou java Library return UUID.

## Arquitetura
`Library.java` concentra o modelo, operações e persistência; `LibraryTest.java` testa as regras e reabertura do arquivo.

## Testes
```bash
java LibraryTest
```

O workflow GitHub Actions executa os testes em Linux.

## Limitações
Aplicação de terminal para uso individual; sem acesso concorrente, exclusão ou autenticação.

## Aprendizado sugerido
Execute os testes, leia a função central, faça uma alteração pequena e acrescente um teste que demonstre a mudança. Documente a alteração no seu histórico Git.
