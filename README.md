# Sistema de Login e Cadastro com MySQL

## 📖 Descrição do Produto

O **Sistema de Login e Cadastro com MySQL** é uma solução completa e moderna de autenticação de usuários desenvolvida em PHP com integração MySQL. Este sistema oferece uma base sólida e segura para aplicações web que necessitam de funcionalidades de registro e autenticação de usuários.

### ✨ Principais Características

- **Interface Moderna e Responsiva**: Design elegante com gradientes e animações CSS para uma experiência de usuário agradável e profissional
- **Segurança Robusta**: Implementação de criptografia de senhas usando bcrypt (`password_hash()`), proteção contra SQL Injection e validação de dados em múltiplas camadas
- **Fácil Integração**: Arquitetura modular e bem estruturada, permitindo fácil integração em projetos existentes ou como base para novos desenvolvimentos
- **API RESTful**: Endpoints PHP estruturados para comunicação assíncrona via AJAX, proporcionando experiência fluida sem recarregamento de página
- **Gerenciamento de Usuários**: Funções completas para cadastro, autenticação, busca e listagem de usuários
- **Banco de Dados Estruturado**: Schema MySQL otimizado com timestamp automático para rastreamento de cadastros

### 🎯 Casos de Uso

Este sistema é ideal para:
- Projetos acadêmicos e educacionais
- Prototipagem rápida de aplicações web
- Base para sistemas mais complexos que necessitam autenticação
- Aprendizado de desenvolvimento web com PHP e MySQL
- Projetos colaborativos (como este projeto da Prepara)

### 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3 (com animações personalizadas)
- **JavaScript**: Vanilla JS para interações assíncronas
- **Arquitetura**: Padrão MVC simplificado

## 📋 Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior (ou MariaDB 10.2+)
- Servidor web (Apache, Nginx, ou PHP built-in server)

## 🚀 Instalação

### 1. Configurar o Banco de Dados

1. Abra o MySQL e execute o script `database.sql`:
```bash
mysql -u root -p < database.sql
```

Ou execute manualmente no MySQL:
- Crie o banco de dados `sistema_login`
- Execute o script SQL para criar a tabela `usuarios`

### 2. Configurar a Conexão

Edite o arquivo `config.php` e ajuste as credenciais do banco de dados:

```php
define('DB_HOST', 'localhost');    // Host do MySQL
define('DB_USER', 'root');         // Usuário do MySQL
define('DB_PASS', '');             // Senha do MySQL
define('DB_NAME', 'sistema_login'); // Nome do banco de dados
```

### 3. Iniciar o Servidor

#### Opção 1: Servidor PHP Built-in
```bash
php -S localhost:8000
```

#### Opção 2: XAMPP/WAMP
- Coloque os arquivos na pasta `htdocs` (XAMPP) ou `www` (WAMP)
- Acesse através do navegador: `http://localhost/atividade3`

### 4. Acessar a Aplicação

Abra no navegador:
- Login: `http://localhost:8000/login.html`
- Cadastro: `http://localhost:8000/cadastro.html`

## 📁 Estrutura de Arquivos

```
atividade3/
├── login.html          # Página de login
├── cadastro.html       # Página de cadastro
├── config.php          # Configurações do banco de dados
├── database.php        # Funções MySQL (conexão, cadastro, login)
├── login.php           # Endpoint API para login
├── cadastro.php        # Endpoint API para cadastro
├── database.sql        # Script SQL para criar banco e tabelas
├── ps4-animations.css  # Estilos CSS
└── README.md           # Este arquivo
```

## 🔧 Funcionalidades

### Funções MySQL Disponíveis

#### `conectarBanco()`
Estabelece conexão com o banco de dados MySQL.

#### `cadastrarUsuario($nome, $sobrenome, $email, $senha)`
Cadastra um novo usuário no banco de dados.
- Valida se o e-mail já existe
- Criptografa a senha usando `password_hash()`
- Retorna array com sucesso e mensagem

#### `fazerLogin($email, $senha)`
Autentica um usuário no sistema.
- Verifica se o e-mail existe
- Valida a senha usando `password_verify()`
- Retorna dados do usuário se autenticado com sucesso

#### `buscarUsuarioPorId($id)`
Busca um usuário pelo ID.

#### `listarUsuarios()`
Lista todos os usuários cadastrados.

## 🔒 Segurança

- Senhas são criptografadas usando `password_hash()` (bcrypt)
- Validação de e-mail no frontend e backend
- Proteção contra SQL Injection usando `mysqli_real_escape_string()`
- Validação de dados de entrada

## 🐛 Solução de Problemas

### Erro de conexão com o banco de dados
- Verifique se o MySQL está rodando
- Confirme as credenciais em `config.php`
- Verifique se o banco de dados `sistema_login` foi criado

### Erro 405 (Método não permitido)
- Certifique-se de que as requisições estão sendo feitas via POST
- Verifique se o servidor PHP está configurado corretamente

### CORS Errors
- Se estiver usando um servidor diferente, ajuste os headers CORS nos arquivos PHP

## 📝 Notas

- Em produção, altere o valor de `SALT` em `config.php`
- Configure adequadamente os headers de segurança
- Use HTTPS em produção
- Considere adicionar rate limiting para prevenir brute force

