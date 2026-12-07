# CineCatálogo

Projeto acadêmico em PHP que implementa um CRUD completo de filmes: cadastrar, listar, pesquisar, editar e excluir.

## Como executar no XAMPP

1. Inicie **Apache** e **MySQL** no painel do XAMPP.
2. Abra `http://localhost/phpmyadmin`, use a aba **Importar** e selecione o arquivo `banco.sql`.
3. Acesse `http://localhost/recuperacao/`.

As credenciais padrão estão em `config.php` (usuário `root`, senha vazia). Caso o seu MySQL use outra senha, crie um arquivo `config.local.php` com o mesmo conteúdo e ajuste apenas nele. Esse arquivo não será enviado ao Git.

## Funcionalidades

- Cadastro de filmes com título, gênero, direção, ano, duração, capa e sinopse;
- Listagem responsiva dos filmes cadastrados;
- Busca por título, gênero ou direção;
- Edição de dados;
- Exclusão com confirmação;
- Validação no servidor, consultas preparadas e proteção CSRF nos formulários.
