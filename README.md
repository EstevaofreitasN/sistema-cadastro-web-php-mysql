# Sistema de Cadastro Web — PHP e MySQL

> **Projeto de estudo avançado** de Estevão Freitas (Técnico em Informática pela ETEC), para **reproduzir aprendendo, passo a passo**. Não é um sistema profissional e não significa que já domino tudo — é o próximo degrau depois dos projetos simples.

Um cadastro de usuário completo, juntando: **HTML** (formulário), **CSS** (aparência), **JavaScript** (validação no navegador), **PHP** (receber e salvar) e **MySQL** (guardar os dados).

## Arquivos

- `database.sql` — cria o banco e a tabela `usuarios`
- `config.example.php` — modelo de conexão (copiar para `config.php`)
- `index.php` — formulário com CSS e validação em JavaScript
- `salvar.php` — valida no servidor, gera hash da senha e salva com prepared statement

## Como recriar por partes (ensino passo a passo)

### Parte 1 — Banco de dados
1. Abra o MySQL e execute `database.sql` um bloco por vez.
2. Confira a tabela com `SELECT id, nome, email FROM usuarios;`.

### Parte 2 — Conexão
1. Copie `config.example.php` para `config.php`.
2. Ajuste usuário e senha **locais**. Nunca envie `config.php` com senha para o GitHub.

### Parte 3 — Formulário
1. Recrie `index.php` só com HTML e teste no navegador.
2. Adicione o CSS e mude uma cor para ver o efeito.
3. Adicione o JavaScript que confere o tamanho da senha.

### Parte 4 — Salvar no banco
1. Recrie `salvar.php` recebendo `$_POST`.
2. Valide nome, e-mail e senha no servidor (nunca confie só no navegador).
3. Use `password_hash` — senha pura nunca vai para o banco.
4. Use prepared statement (`prepare` + `execute`) contra SQL injection.

### Parte 5 — Testar tudo
1. Na pasta do projeto: `php -S localhost:8000`
2. Abra `http://localhost:8000`, cadastre um usuário de teste.
3. Confira no MySQL se a linha apareceu (com hash, não com a senha).
4. Tente cadastrar o mesmo e-mail de novo e veja o erro tratado.

## O que aprendi / vou aprender

- Como front-end e back-end conversam (formulário → PHP → MySQL)
- Por que validar nos dois lados
- Hash de senha e prepared statements

## Próximos passos (futuro)

- Tela de login com `password_verify`
- Listar usuários cadastrados
- Separar CSS e JavaScript em arquivos próprios
