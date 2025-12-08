# GUIA DE INSTALAÇÃO E CONFIGURAÇÃO

Este guia explica detalhadamente como configurar e executar o Sistema de Gerenciamento de Produtos.

## Pré-requisitos

Antes de começar, certifique-se de ter instalado:

- PHP 8.1 ou superior
- Composer (gerenciador de dependências do PHP)
- MySQL, PostgreSQL ou SQL Server
- Servidor web (Apache, Nginx) ou usar o servidor embutido do Laravel

## Passo 1: Clonar o Repositório

```bash
git clone <seu-repositorio>
cd laravel-produtos
```

## Passo 2: Instalar Dependências

```bash
composer install
```

Este comando instalará todas as dependências do Laravel definidas no composer.json.

## Passo 3: Configurar o Arquivo .env

1. Copie o arquivo .env.example para .env:

```bash
cp .env.example .env
```

2. Abra o arquivo .env e configure as variáveis de ambiente, especialmente:

**Para MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_produtos
DB_USERNAME=root
DB_PASSWORD=sua_senha_aqui
```

**Para PostgreSQL:**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_produtos
DB_USERNAME=postgres
DB_PASSWORD=sua_senha_aqui
```

**Para SQL Server:**
```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=laravel_produtos
DB_USERNAME=sa
DB_PASSWORD=sua_senha_aqui
```

## Passo 4: Gerar Chave da Aplicação

```bash
php artisan key:generate
```

Este comando gera uma chave de criptografia única para sua aplicação.

## Passo 5: Criar o Banco de Dados

Abra seu cliente MySQL/PostgreSQL/SQL Server e execute:

**MySQL/PostgreSQL:**
```sql
CREATE DATABASE laravel_produtos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**SQL Server:**
```sql
CREATE DATABASE laravel_produtos;
```

## Passo 6: Executar as Migrations

```bash
php artisan migrate
```

Este comando criará todas as tabelas necessárias no banco de dados.

## Passo 7: Popular o Banco com Dados Iniciais

```bash
php artisan db:seed
```

Este comando criará um usuário padrão:
- **Email:** admin@example.com
- **Senha:** password

## Passo 8: Criar Link Simbólico para Storage

```bash
php artisan storage:link
```

Este comando cria um link simbólico da pasta storage/app/public para public/storage, permitindo que as imagens dos produtos sejam acessíveis publicamente.

## Passo 9: Iniciar o Servidor

```bash
php artisan serve
```

O sistema estará disponível em: http://localhost:8000

## Passo 10: Acessar o Sistema

1. Abra seu navegador e acesse: http://localhost:8000
2. Faça login com as credenciais:
   - Email: admin@example.com
   - Senha: password

## Estrutura de Pastas Importante

```
laravel-produtos/
├── app/
│   ├── Http/
│   │   └── Controllers/     # Controllers do sistema
│   └── Models/              # Models (Eloquent)
├── database/
│   ├── migrations/          # Migrations do banco
│   └── seeders/             # Seeders
├── resources/
│   └── views/               # Views (Blade templates)
├── routes/
│   └── web.php             # Rotas da aplicação
├── storage/
│   └── app/
│       └── public/         # Imagens dos produtos
└── public/
    └── storage/            # Link simbólico para storage
```

## Funcionalidades do Sistema

✅ **CRUD Completo de Produtos**
- Criar novos produtos
- Listar produtos cadastrados
- Editar produtos existentes
- Excluir produtos

✅ **Sistema de Autenticação**
- Login de usuários
- Registro de novos usuários
- Logout
- Proteção de rotas

✅ **Upload de Imagens**
- Upload de imagens PNG/JPG
- Validação de formato e tamanho
- Preview antes do upload

✅ **Gerenciamento de Sessões**
- Sessões de usuário autenticado
- Proteção contra CSRF

✅ **Cookies**
- Cookie para lembrar última categoria acessada
- Cookie para tema escuro/claro

## Tecnologias Utilizadas

- **Framework:** Laravel 10.x
- **PHP:** 8.1+
- **Frontend:** Bootstrap 5, Font Awesome
- **Banco de Dados:** MySQL/PostgreSQL/SQL Server
- **Autenticação:** Laravel Auth

## Solução de Problemas Comuns

### Erro: "No application encryption key has been specified"
**Solução:** Execute `php artisan key:generate`

### Erro: "Access denied for user"
**Solução:** Verifique as credenciais do banco de dados no arquivo .env

### Erro: "The stream or file could not be opened"
**Solução:** Execute:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Imagens não aparecem
**Solução:** Execute `php artisan storage:link`

### Erro nas migrations
**Solução:** 
1. Verifique se o banco de dados existe
2. Verifique as credenciais no .env
3. Execute `php artisan migrate:fresh` (ATENÇÃO: isso apagará todos os dados)

## Comandos Úteis

```bash
# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Recriar banco de dados (apaga tudo)
php artisan migrate:fresh --seed

# Ver rotas da aplicação
php artisan route:list

# Abrir console interativo
php artisan tinker
```

## Suporte

Para dúvidas ou problemas, consulte a documentação oficial do Laravel:
https://laravel.com/docs

---

**Desenvolvido como Trabalho Final - Tópicos Especiais I - 2025/02**
