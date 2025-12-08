# Sistema de Gerenciamento de Produtos - Laravel

## Trabalho Final - Tópicos Especiais I

Sistema completo de gerenciamento de produtos desenvolvido em Laravel, implementando CRUD, autenticação, upload de imagens, sessões e cookies.

## Requisitos Atendidos

✅ **CRUD Completo** - Create, Read, Update, Delete de produtos  
✅ **Banco de Dados Relacional** - MySQL/PostgreSQL/SQL Server  
✅ **Gerenciamento de Sessão** - Sistema de login implementado  
✅ **Upload de Arquivos** - Upload de imagens PNG/JPG dos produtos  
✅ **Uso de Cookies** - Cookie para lembrar tema escuro/claro  
✅ **Estrutura MVC** - Organização completa seguindo boas práticas  

## Funcionalidades

- Sistema de login e autenticação
- Cadastro de produtos com imagem
- Listagem de produtos
- Edição de produtos
- Exclusão de produtos
- Upload de imagens (apenas PNG/JPG)
- Modo escuro/claro (salvo em cookie)
- Validação de dados
- Mensagens de sucesso/erro

## Requisitos do Sistema

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL/SQL Server
- Laravel 10.x

## Instalação

1. Clone o repositório:
```bash
git clone <seu-repositorio>
cd laravel-produtos
```

2. Instale as dependências:
```bash
composer install
```

3. Configure o arquivo .env:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure o banco de dados no .env:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_produtos
DB_USERNAME=root
DB_PASSWORD=
```

5. Execute as migrations:
```bash
php artisan migrate
```

6. Crie o link simbólico para o storage:
```bash
php artisan storage:link
```

7. Inicie o servidor:
```bash
php artisan serve
```

## Acesso ao Sistema

- URL: http://localhost:8000
- Usuário padrão: admin@example.com
- Senha: password

## Estrutura do Projeto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   └── ProdutoController.php
│   └── Middleware/
│       └── CheckAuth.php
├── Models/
│   ├── User.php
│   └── Produto.php
database/
├── migrations/
│   ├── create_users_table.php
│   └── create_produtos_table.php
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php
│   ├── auth/
│   │   └── login.blade.php
│   └── produtos/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
routes/
└── web.php
```

## Autor

Desenvolvido como trabalho final da disciplina Tópicos Especiais I - 2025/02
