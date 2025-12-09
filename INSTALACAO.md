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

