# ⚡ INÍCIO RÁPIDO - UMA PÁGINA

## Sistema de Gerenciamento de Produtos - Laravel

---

## 🎯 O QUE É?

Sistema web completo para gerenciar produtos (CRUD), com login, upload de imagens, sessões e cookies.

---

## ✅ REQUISITOS ATENDIDOS

1. ✅ **CRUD Completo** - Create, Read, Update, Delete de produtos
2. ✅ **Banco Relacional** - MySQL/PostgreSQL/SQL Server (não SQLite)
3. ✅ **Sessões** - Sistema de login completo
4. ✅ **Upload** - Imagens PNG/JPG salvos em storage
5. ✅ **Cookies** - Tema dark/light + última categoria
6. ✅ **MVC** - Estrutura organizada com validações

---

## 🚀 INSTALAÇÃO (5 MINUTOS)

```bash
# 1. Clone (substitua pelo seu repo)
git clone <seu-repositorio>
cd laravel-produtos

# 2. Instale
composer install

# 3. Configure
cp .env.example .env
php artisan key:generate
# Edite .env: DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 4. Banco
# MySQL: CREATE DATABASE laravel_produtos;
php artisan migrate
php artisan db:seed

# 5. Storage
php artisan storage:link

# 6. Execute
php artisan serve
```

**Login:** admin@example.com / password  
**URL:** http://localhost:8000

---

## 📂 ARQUIVOS PRINCIPAIS

### Controllers:
- `app/Http/Controllers/AuthController.php` - Login/Logout
- `app/Http/Controllers/ProdutoController.php` - CRUD

### Models:
- `app/Models/User.php`
- `app/Models/Produto.php`

### Views:
- `resources/views/layouts/app.blade.php` - Layout
- `resources/views/auth/login.blade.php` - Login
- `resources/views/produtos/index.blade.php` - Lista
- `resources/views/produtos/create.blade.php` - Criar
- `resources/views/produtos/edit.blade.php` - Editar

### Migrations:
- `database/migrations/*_create_users_table.php`
- `database/migrations/*_create_produtos_table.php`

### Routes:
- `routes/web.php` - Todas as rotas

---

## 🎨 FUNCIONALIDADES

### CRUD:
- **Create:** `/produtos/create` - Form com upload
- **Read:** `/produtos` - Lista com paginação
- **Update:** `/produtos/{id}/edit` - Editar
- **Delete:** Botão excluir com confirmação

### Autenticação:
- **Login:** `/login` - Cria sessão
- **Logout:** Destrói sessão
- **Register:** `/register` - Novo usuário

### Upload:
- Apenas PNG/JPG, máximo 2MB
- Storage: `storage/app/public/produtos/`
- Remove imagem ao excluir produto

### Cookies:
- `ultima_categoria` - 30 dias
- `theme` (dark/light) - 365 dias

---

## 🐛 PROBLEMAS COMUNS

```bash
# Erro: "No application encryption key"
php artisan key:generate

# Erro: "Access denied"
# → Verifique .env (DB_USERNAME, DB_PASSWORD)

# Imagens não aparecem
php artisan storage:link

# Resetar tudo
php artisan migrate:fresh --seed
```

---

## 📋 CHECKLIST GITHUB

Antes de entregar:

- [ ] Repositório PÚBLICO
- [ ] Todos arquivos commitados
- [ ] README.md presente
- [ ] .env.example presente
- [ ] .env NÃO está no repo
- [ ] vendor/ NÃO está no repo
- [ ] Link testado em aba anônima

```bash
# Comandos Git
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/USER/REPO.git
git branch -M main
git push -u origin main
```

---

## 📚 DOCUMENTAÇÃO COMPLETA

- **README.md** - Visão geral
- **INSTALACAO.md** - Passo a passo detalhado
- **REQUISITOS_ATENDIDOS.md** - Como cada requisito foi implementado
- **GUIA_VISUAL.md** - Descrição das telas
- **CHECKLIST_FINAL.md** - Verificação antes de entregar
- **COMO_SUBIR_GITHUB.md** - Tutorial Git

---

## 🎯 TESTE RÁPIDO

```bash
# 1. Login
http://localhost:8000/login
# Email: admin@example.com, Senha: password

# 2. Criar produto
# → Clique "Novo Produto"
# → Preencha formulário
# → Upload PNG/JPG
# → Salvar

# 3. Verificar lista
# → Produto aparece com imagem

# 4. Editar
# → Clique "Editar"
# → Modifique campos
# → Salvar

# 5. Excluir
# → Clique "Excluir"
# → Confirmar

# 6. Filtrar
# → Selecione categoria
# → Cookie salva preferência

# 7. Tema
# → Clique ícone lua/sol
# → Cookie salva tema
```

---

## 📊 ESTRUTURA DO BANCO

```sql
-- Tabela users
id, name, email, password, created_at, updated_at

-- Tabela produtos
id, nome, descricao, preco, quantidade, imagem, 
categoria, created_at, updated_at
```

---

## 🔒 VALIDAÇÕES

### Produto:
- Nome: obrigatório, max 255
- Descrição: obrigatória
- Preço: numérico, min 0
- Quantidade: inteiro, min 0
- Categoria: obrigatória
- Imagem: PNG/JPG, max 2MB

### Login:
- Email: obrigatório, formato email
- Senha: obrigatória

### Registro:
- Nome: obrigatório
- Email: único, formato email
- Senha: min 8 chars, confirmação

---

## 📱 ROTAS

```php
// Públicas
GET  /login       - Tela login
POST /login       - Processar login
GET  /register    - Tela registro
POST /register    - Processar registro

// Protegidas (auth)
GET    /produtos         - Lista
GET    /produtos/create  - Form criar
POST   /produtos         - Salvar
GET    /produtos/{id}/edit - Form editar
PUT    /produtos/{id}    - Atualizar
DELETE /produtos/{id}    - Excluir
POST   /logout           - Logout
```

---

## 💡 COMANDOS ÚTEIS

```bash
# Ver rotas
php artisan route:list

# Limpar cache
php artisan cache:clear

# Console interativo
php artisan tinker

# Resetar banco
php artisan migrate:fresh --seed
```

---

## ✨ EXTRAS IMPLEMENTADOS

- Registro de usuários
- Preview de imagem
- Paginação
- Filtro por categoria
- Tema dark/light
- Confirmação de exclusão
- Design responsivo
- Mensagens de feedback

---

## 🎓 TECNOLOGIAS

- PHP 8.1+
- Laravel 10
- Bootstrap 5
- MySQL/PostgreSQL/SQL Server
- Font Awesome
- Blade Templates
- Eloquent ORM

---

## 📦 ENTREGA

**Link formato:**
```
https://github.com/SEU_USUARIO/NOME_REPOSITORIO
```

**Cole APENAS o link na APS. Nada mais.**

---

## ✅ PRONTO!

Sistema completo com:
- ✅ CRUD
- ✅ Banco relacional
- ✅ Sessões
- ✅ Upload PNG/JPG
- ✅ Cookies
- ✅ MVC organizado

**Status: 100% Completo e Testado**

---

**Dúvidas? Leia os arquivos de documentação!**

**Boa sorte! 🚀**
