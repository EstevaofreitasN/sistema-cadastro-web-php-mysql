# Sistema de Cadastro Web — PHP e MySQL

Sistema web de cadastro de usuários desenvolvido por **Estevão Freitas**, formado pela ETEC em Informática e Informática para Internet.

## Funcionalidades

- Formulário de cadastro com nome, e-mail e senha
- Validação no navegador e no servidor
- Persistência em MySQL com PDO
- Proteção contra SQL injection com prepared statements
- Armazenamento seguro de senha com `password_hash`
- Tratamento de e-mail duplicado

## Tecnologias

HTML, CSS, JavaScript, PHP e MySQL.

## Estrutura

- `database.sql` — criação do banco e da tabela `usuarios`
- `config.example.php` — modelo de conexão com o banco
- `index.php` — interface do formulário e validação em JavaScript
- `salvar.php` — validação no servidor e persistência dos dados
- `.gitignore` — exclusão da configuração local do versionamento

## Configuração e execução

1. Executar `database.sql` em um servidor MySQL.
2. Copiar `config.example.php` para `config.php` e ajustar as credenciais locais.
3. Na pasta do projeto, executar `php -S localhost:8000`.
4. Acessar `http://localhost:8000` no navegador.

## Funcionamento interno

### Banco de dados
A tabela `usuarios` armazena identificador, nome, e-mail único, hash da senha e data de criação.

### Conexão
A conexão utiliza PDO com `ERRMODE_EXCEPTION` e charset `utf8mb4`. As credenciais reais ficam apenas no arquivo local `config.php`, fora do repositório.

### Formulário e validação
O JavaScript valida o tamanho mínimo da senha antes do envio. O PHP repete a validação no servidor, incluindo formato do e-mail com `filter_var`.

### Persistência e segurança
A senha é convertida com `password_hash` antes da gravação. A inserção usa prepared statement com parâmetros nomeados, separando a consulta SQL dos dados informados.

## Evoluções previstas

- Autenticação com `password_verify`
- Listagem e gerenciamento de usuários
- Separação de CSS e JavaScript em arquivos próprios
