# 📦 SISTEMA DE GERENCIAMENTO DE PRODUTOS

## Trabalho Final - Tópicos Especiais I - 2025/02

---

## 🎯 RESUMO EXECUTIVO

Este é um sistema web completo de gerenciamento de produtos desenvolvido em Laravel, atendendo a todos os requisitos do trabalho final da disciplina Tópicos Especiais I.

### O que o sistema faz?
- Permite cadastrar, listar, editar e excluir produtos
- Sistema de login e autenticação de usuários
- Upload de imagens dos produtos
- Filtro de produtos por categoria
- Tema escuro/claro (preferência salva em cookie)

### Tecnologias Utilizadas:
- **Backend:** PHP 8.1+ com Laravel 10
- **Frontend:** Bootstrap 5 + Font Awesome
- **Banco de Dados:** MySQL / PostgreSQL / SQL Server
- **Upload:** Sistema de arquivos local (storage)

---

## ✅ REQUISITOS ATENDIDOS

| # | Requisito | Status | Onde está |
|---|-----------|--------|-----------|
| 1 | CRUD Completo | ✅ Implementado | `ProdutoController.php` |
| 2 | Banco Relacional | ✅ MySQL/PostgreSQL/SQL Server | Migrations |
| 3 | Gerenciamento de Sessão | ✅ Sistema de Login | `AuthController.php` |
| 4 | Upload de Arquivos | ✅ PNG/JPG apenas | `ProdutoController@store` |
| 5 | Uso de Cookies | ✅ 2 cookies implementados | `ProdutoController@index` + Layout |
| 6 | Organização MVC | ✅ Estrutura completa | Todo o projeto |

---

## 📂 ESTRUTURA DO PROJETO

```
laravel-produtos/
│
├── 📄 README.md                    # Visão geral
├── 📄 INSTALACAO.md                # Guia de instalação completo
├── 📄 REQUISITOS_ATENDIDOS.md      # Detalhamento dos requisitos
├── 📄 GUIA_VISUAL.md               # Descrição das telas
├── 📄 CHECKLIST_FINAL.md           # Checklist antes da entrega
├── 📄 COMO_SUBIR_GITHUB.md         # Como subir no GitHub
├── 📄 database.sql                 # Script SQL para criar banco
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php         # Login/Logout/Registro
│   │       └── ProdutoController.php      # CRUD de Produtos
│   └── Models/
│       ├── User.php                       # Model de Usuário
│       └── Produto.php                    # Model de Produto
│
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php         # Tabela de usuários
│   │   └── create_produtos_table.php      # Tabela de produtos
│   └── seeders/
│       └── DatabaseSeeder.php             # Cria usuário padrão
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php              # Layout principal
│       ├── auth/
│       │   ├── login.blade.php            # Tela de login
│       │   └── register.blade.php         # Tela de registro
│       └── produtos/
│           ├── index.blade.php            # Lista produtos
│           ├── create.blade.php           # Criar produto
│           └── edit.blade.php             # Editar produto
│
├── routes/
│   └── web.php                            # Rotas da aplicação
│
├── storage/
│   └── app/
│       └── public/
│           └── produtos/                  # Imagens dos produtos
│
├── .env.example                           # Exemplo de configuração
├── .gitignore                             # Arquivos ignorados pelo Git
├── composer.json                          # Dependências PHP
└── package.json                           # Dependências Node
```

---

## 🚀 INSTALAÇÃO RÁPIDA

```bash
# 1. Clonar repositório
git clone <seu-repositorio>
cd laravel-produtos

# 2. Instalar dependências
composer install

# 3. Configurar ambiente
cp .env.example .env
php artisan key:generate
# Editar .env com dados do banco

# 4. Criar banco de dados
# MySQL: CREATE DATABASE laravel_produtos;

# 5. Executar migrations
php artisan migrate
php artisan db:seed

# 6. Criar link simbólico para storage
php artisan storage:link

# 7. Iniciar servidor
php artisan serve
```

**Acesso padrão:**
- URL: http://localhost:8000
- Email: admin@example.com
- Senha: password

---

## 🎨 FUNCIONALIDADES PRINCIPAIS

### 1. Autenticação
- ✅ Login de usuários
- ✅ Registro de novos usuários
- ✅ Logout
- ✅ Proteção de rotas
- ✅ Gerenciamento de sessões

### 2. CRUD de Produtos
- ✅ **Create:** Cadastrar novos produtos com imagem
- ✅ **Read:** Listar todos os produtos com paginação
- ✅ **Update:** Editar produtos existentes
- ✅ **Delete:** Excluir produtos com confirmação

### 3. Upload de Imagens
- ✅ Aceita apenas PNG e JPG
- ✅ Tamanho máximo: 2MB
- ✅ Preview antes do upload
- ✅ Armazenamento em storage/app/public
- ✅ Remoção automática ao excluir produto

### 4. Filtros e Busca
- ✅ Filtro por categoria
- ✅ Paginação de resultados
- ✅ Cookie lembra última categoria filtrada

### 5. Tema Escuro/Claro
- ✅ Alternância de tema
- ✅ Persistência via cookie
- ✅ Carregamento automático

### 6. Interface Responsiva
- ✅ Bootstrap 5
- ✅ Design moderno
- ✅ Funciona em mobile, tablet e desktop
- ✅ Ícones Font Awesome

---

## 📊 BANCO DE DADOS

### Tabela: users
```sql
- id (PK)
- name (VARCHAR)
- email (VARCHAR, UNIQUE)
- password (VARCHAR, HASHED)
- remember_token (VARCHAR)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### Tabela: produtos
```sql
- id (PK)
- nome (VARCHAR)
- descricao (TEXT)
- preco (DECIMAL 10,2)
- quantidade (INTEGER)
- imagem (VARCHAR)
- categoria (VARCHAR)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

---

## 🍪 COOKIES IMPLEMENTADOS

### 1. ultima_categoria
- **Propósito:** Lembrar última categoria filtrada
- **Duração:** 30 dias
- **Valor:** Nome da categoria (ex: "Eletrônicos")
- **Uso:** Exibido como informação ao usuário

### 2. theme
- **Propósito:** Salvar preferência de tema
- **Duração:** 365 dias
- **Valor:** "light" ou "dark"
- **Uso:** Aplicar tema automaticamente

---

## 🔒 SEGURANÇA

### Medidas Implementadas:
- ✅ Proteção CSRF em todos os formulários
- ✅ Hash de senhas com bcrypt
- ✅ Validação de inputs server-side
- ✅ Middleware de autenticação
- ✅ Proteção contra Mass Assignment
- ✅ Validação de tipos de arquivo
- ✅ SQL Injection prevention (Eloquent ORM)
- ✅ Regeneração de token de sessão

---

## 📝 VALIDAÇÕES

### Produto (Create/Update):
- ✅ Nome: obrigatório, string, máximo 255 caracteres
- ✅ Descrição: obrigatória, texto
- ✅ Preço: obrigatório, numérico, mínimo 0
- ✅ Quantidade: obrigatória, inteiro, mínimo 0
- ✅ Categoria: obrigatória, string
- ✅ Imagem: obrigatória (create), PNG/JPG, máximo 2MB

### Usuário (Login):
- ✅ Email: obrigatório, formato email
- ✅ Senha: obrigatória

### Usuário (Registro):
- ✅ Nome: obrigatório, string, máximo 255 caracteres
- ✅ Email: obrigatório, único, formato email
- ✅ Senha: obrigatória, mínimo 8 caracteres, confirmação

---

## 🎯 ROTAS PRINCIPAIS

### Públicas (Guest):
- `GET /` - Redireciona para login ou produtos
- `GET /login` - Tela de login
- `POST /login` - Processar login
- `GET /register` - Tela de registro
- `POST /register` - Processar registro

### Protegidas (Auth):
- `GET /produtos` - Lista produtos
- `GET /produtos/create` - Formulário criar produto
- `POST /produtos` - Salvar novo produto
- `GET /produtos/{id}/edit` - Formulário editar produto
- `PUT /produtos/{id}` - Atualizar produto
- `DELETE /produtos/{id}` - Excluir produto
- `POST /logout` - Realizar logout

---

## 📚 DOCUMENTAÇÃO

Documentação completa disponível em:

1. **README.md** - Visão geral e instruções básicas
2. **INSTALACAO.md** - Guia passo a passo de instalação
3. **REQUISITOS_ATENDIDOS.md** - Detalhamento de cada requisito
4. **GUIA_VISUAL.md** - Descrição detalhada das telas
5. **CHECKLIST_FINAL.md** - Verificação antes da entrega
6. **COMO_SUBIR_GITHUB.md** - Tutorial Git/GitHub

---

## 🐛 SOLUÇÃO DE PROBLEMAS

### Erro: "No application encryption key"
```bash
php artisan key:generate
```

### Erro: "Access denied for user"
- Verifique credenciais no .env

### Imagens não aparecem
```bash
php artisan storage:link
```

### Erro nas migrations
```bash
php artisan migrate:fresh --seed
```

---

## 💡 COMANDOS ÚTEIS

```bash
# Limpar caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Ver rotas
php artisan route:list

# Recriar banco (APAGA DADOS!)
php artisan migrate:fresh --seed

# Console interativo
php artisan tinker
```

---

## 📦 REQUISITOS DO SISTEMA

### Mínimos:
- PHP 8.1 ou superior
- Composer
- MySQL 5.7+ / PostgreSQL 9.6+ / SQL Server 2017+
- 50MB de espaço em disco

### Recomendados:
- PHP 8.2+
- MySQL 8.0+ / PostgreSQL 14+
- 100MB de espaço em disco
- Memória: 512MB RAM

---

## 📞 SUPORTE

Para dúvidas sobre Laravel:
- Documentação oficial: https://laravel.com/docs
- Laracasts: https://laracasts.com

---

## 📜 LICENÇA

Este projeto foi desenvolvido como trabalho acadêmico para a disciplina Tópicos Especiais I.

---

## 👨‍💻 DESENVOLVIMENTO

**Disciplina:** Tópicos Especiais I  
**Período:** 2025/02  
**Tema:** Sistema em Laravel  
**Requisitos:** 6 requisitos obrigatórios implementados  

---

## 📊 ESTATÍSTICAS DO PROJETO

- **Linhas de código:** ~2.000+
- **Arquivos PHP:** 10+
- **Views Blade:** 6
- **Controllers:** 2
- **Models:** 2
- **Migrations:** 2
- **Rotas:** 10+
- **Tempo estimado de desenvolvimento:** 20-30 horas

---

## ✨ FEATURES EXTRAS

Além dos requisitos, o sistema inclui:

- ✅ Registro de usuários
- ✅ Preview de imagem antes do upload
- ✅ Filtro por categoria
- ✅ Paginação
- ✅ Tema escuro/claro
- ✅ Confirmação antes de excluir
- ✅ Mensagens de feedback amigáveis
- ✅ Design responsivo
- ✅ Animações suaves
- ✅ Ícones intuitivos

---

## 🎓 APRENDIZADOS

Este projeto demonstra conhecimento em:

- ✅ Padrão MVC
- ✅ Framework Laravel
- ✅ Eloquent ORM
- ✅ Blade Templates
- ✅ Migrations
- ✅ Validações
- ✅ Upload de arquivos
- ✅ Sessões e Cookies
- ✅ Autenticação
- ✅ Git e GitHub
- ✅ Bootstrap
- ✅ Boas práticas de código

---

## 🚀 CONCLUSÃO

Sistema completo e funcional que atende a todos os requisitos do trabalho final, demonstrando domínio das tecnologias Laravel e desenvolvimento web full-stack.

**Status:** ✅ Pronto para entrega

---

**Link do Repositório:**
```
[Cole aqui o link do seu repositório GitHub]
```

**Desenvolvido com ❤️ para Tópicos Especiais I - 2025/02**
