# GUIA VISUAL DO SISTEMA

Este documento descreve as principais telas e funcionalidades do sistema.

---

## 📱 TELA 1: LOGIN

**Localização:** `/login`

### Elementos:
- Logo do sistema (ícone de carrinho de compras)
- Título "Sistema de Produtos"
- Formulário de login com:
  - Campo de e-mail
  - Campo de senha
  - Checkbox "Lembrar-me"
  - Botão "Entrar"
- Link para página de registro
- Credenciais de teste exibidas

### Funcionalidades:
- Validação de campos obrigatórios
- Mensagens de erro para credenciais inválidas
- Sessão criada após login bem-sucedido
- Redirecionamento para lista de produtos

### Cookies Utilizados:
- Session cookie (gerenciamento de sessão)

---

## 📱 TELA 2: REGISTRO

**Localização:** `/register`

### Elementos:
- Título "Criar Nova Conta"
- Formulário com:
  - Nome completo
  - E-mail
  - Senha (mínimo 8 caracteres)
  - Confirmação de senha
  - Botão "Registrar"
- Link para página de login

### Funcionalidades:
- Validação de e-mail único
- Validação de senha forte
- Confirmação de senha
- Criação automática de sessão após registro

---

## 📱 TELA 3: LISTA DE PRODUTOS (INDEX)

**Localização:** `/produtos`

### Elementos:

#### Header (Topo):
- Navbar com:
  - Logo e nome do sistema
  - Link "Produtos"
  - Link "Novo Produto"
  - Dropdown com nome do usuário
  - Botão de logout
  - Ícone de alternância de tema (lua/sol)

#### Filtros:
- Card com filtro por categoria
- Dropdown com todas as categorias disponíveis
- Botão "Filtrar"
- Mensagem mostrando última categoria acessada (via cookie)

#### Grid de Produtos:
- Cards responsivos (3 colunas em telas grandes)
- Cada card contém:
  - Imagem do produto (200px altura)
  - Badge com categoria
  - Nome do produto
  - Descrição (limitada a 100 caracteres)
  - Preço em destaque (verde)
  - Badge com quantidade em estoque
  - Botões "Editar" (amarelo) e "Excluir" (vermelho)

#### Paginação:
- Links de navegação entre páginas
- Mostra página atual

#### Estado Vazio:
- Alerta amigável se não houver produtos
- Ícone de informação
- Mensagem motivacional

### Funcionalidades:
- Listagem paginada de produtos
- Filtro por categoria
- Cookie salva última categoria filtrada
- Confirmação JavaScript antes de excluir
- Tema escuro/claro alternável (salvo em cookie)

### Cookies Utilizados:
- `ultima_categoria` - Lembra última categoria filtrada (30 dias)
- `theme` - Salva preferência de tema (365 dias)

---

## 📱 TELA 4: CRIAR PRODUTO

**Localização:** `/produtos/create`

### Elementos:
- Card com header azul "Cadastrar Novo Produto"
- Formulário com:
  - **Nome do Produto** (texto)
  - **Preço** (número decimal)
  - **Descrição** (textarea, 4 linhas)
  - **Categoria** (select com opções):
    - Eletrônicos
    - Roupas
    - Alimentos
    - Livros
    - Móveis
    - Esportes
    - Ferramentas
    - Outros
  - **Quantidade em Estoque** (número inteiro)
  - **Imagem** (file upload, aceita apenas PNG/JPG)
  - Preview da imagem selecionada
- Botões:
  - "Cancelar" (cinza, volta para lista)
  - "Cadastrar Produto" (azul, salva)
- Alerta informativo sobre campos obrigatórios

### Funcionalidades:
- Validação de todos os campos
- Mensagens de erro personalizadas em português
- Preview da imagem antes de enviar
- Upload de imagem apenas PNG/JPG (máx 2MB)
- Armazenamento em `storage/app/public/produtos/`
- Mensagem de sucesso após cadastro
- Redirecionamento para lista

### Upload de Arquivos:
- ✅ Aceita: .png, .jpg, .jpeg
- ❌ Rejeita: .pdf, .gif, .svg, etc.
- Tamanho máximo: 2MB
- Preview em tempo real usando JavaScript

---

## 📱 TELA 5: EDITAR PRODUTO

**Localização:** `/produtos/{id}/edit`

### Elementos:
- Card com header amarelo "Editar Produto"
- Formulário pré-preenchido com dados do produto
- Todos os campos da tela de criar
- **Adicional:**
  - Exibição da imagem atual do produto
  - Campo de imagem marcado como opcional
  - Nota: "Deixe em branco para manter a imagem atual"
- Botões:
  - "Cancelar" (cinza)
  - "Salvar Alterações" (amarelo)

### Funcionalidades:
- Carrega dados atuais do produto
- Permite editar todos os campos
- Upload de nova imagem (opcional)
- Se nova imagem enviada:
  - Remove imagem antiga do storage
  - Salva nova imagem
- Preview da nova imagem
- Validação completa
- Mensagem de sucesso após atualização

---

## 📱 TELA 6: CONFIRMAÇÃO DE EXCLUSÃO

**Tipo:** Modal JavaScript

### Elementos:
- Alerta JavaScript nativo do navegador
- Mensagem: "Tem certeza que deseja excluir este produto? Esta ação não pode ser desfeita."
- Botões:
  - "OK" (confirma exclusão)
  - "Cancelar" (cancela operação)

### Funcionalidades:
- Acionado ao clicar no botão "Excluir"
- Se confirmado:
  - Remove imagem do storage
  - Remove registro do banco
  - Mensagem de sucesso
  - Atualiza lista
- Se cancelado:
  - Nenhuma ação

---

## 🎨 TEMA ESCURO/CLARO

### Funcionalidade:
- Botão no navbar (ícone de lua/sol)
- Alterna entre tema claro e escuro
- Animação de rotação no ícone
- Mudanças aplicadas:
  - Cor de fundo da página
  - Cor do texto
  - Cor dos cards
  - Cor da navbar
- **Persistência:** Salvo em cookie `theme`
- Duração: 365 dias
- Carregamento automático ao acessar o sistema

### Estados:
- **Claro (padrão):**
  - Fundo: branco/cinza claro
  - Texto: preto
  - Cards: branco
  - Ícone: lua (🌙)

- **Escuro:**
  - Fundo: cinza escuro
  - Texto: branco
  - Cards: cinza médio
  - Ícone: sol (☀️)

---

## 📊 FLUXO DE NAVEGAÇÃO

```
Login (/login)
    ↓
    ├─> Registro (/register) → Auto-login → Lista Produtos
    ↓
Lista de Produtos (/produtos)
    ↓
    ├─> Criar Produto (/produtos/create)
    │       ↓
    │   [Salvar] → Volta para Lista (com mensagem de sucesso)
    │       ↓
    │   [Cancelar] → Volta para Lista
    │
    ├─> Editar Produto (/produtos/{id}/edit)
    │       ↓
    │   [Salvar] → Volta para Lista (com mensagem de sucesso)
    │       ↓
    │   [Cancelar] → Volta para Lista
    │
    └─> Excluir Produto (confirmação)
            ↓
        [Confirmar] → Remove e atualiza Lista
            ↓
        [Cancelar] → Permanece na Lista
```

---

## 💾 PERSISTÊNCIA DE DADOS

### Sessões (Session):
- Login do usuário
- Token CSRF
- Mensagens flash (sucesso/erro)
- Duração: configurável no .env (padrão: 120 minutos)

### Cookies:
1. **ultima_categoria**
   - Valor: nome da categoria
   - Duração: 30 dias
   - Uso: lembrar filtro de categoria

2. **theme**
   - Valor: 'light' ou 'dark'
   - Duração: 365 dias
   - Uso: preferência de tema

3. **laravel_session**
   - Valor: hash da sessão
   - Duração: conforme configuração
   - Uso: gerenciamento de sessão

### Banco de Dados:
- Tabela `users` - dados de autenticação
- Tabela `produtos` - CRUD de produtos
- Tabela `migrations` - controle de versão do schema

### Arquivos (Storage):
- `storage/app/public/produtos/` - imagens dos produtos
- Link simbólico: `public/storage` → `storage/app/public`

---

## 🔒 SEGURANÇA IMPLEMENTADA

### 1. Autenticação:
- Middleware `auth` protege rotas de produtos
- Hash de senhas com bcrypt
- Regeneração de token após login

### 2. Autorização:
- Apenas usuários logados acessam CRUD
- Guest middleware para páginas públicas

### 3. CSRF Protection:
- Token em todos os formulários
- Validação automática pelo Laravel

### 4. Validação de Input:
- Server-side validation em todos os forms
- Sanitização de dados
- Mensagens de erro descritivas

### 5. Upload Seguro:
- Validação de tipo de arquivo
- Limite de tamanho (2MB)
- Armazenamento fora da pasta public

### 6. SQL Injection:
- Uso de Eloquent ORM
- Prepared statements automáticos

---

## 📱 RESPONSIVIDADE

### Desktop (>768px):
- 3 colunas de produtos
- Navbar horizontal completa
- Formulários com 2 colunas

### Tablet (768px - 991px):
- 2 colunas de produtos
- Navbar colapsável
- Formulários responsivos

### Mobile (<768px):
- 1 coluna de produtos
- Menu hamburguer
- Formulários em coluna única
- Botões em largura total

---

## 🎯 PRINCIPAIS RECURSOS

### ✅ Implementados:
- CRUD completo de produtos
- Sistema de autenticação
- Upload de imagens
- Filtro por categoria
- Paginação
- Tema escuro/claro
- Mensagens de feedback
- Validação completa
- Interface responsiva
- Cookies funcionais

### 🎁 Extras:
- Preview de imagem
- Confirmação de exclusão
- Design moderno (Bootstrap 5)
- Ícones (Font Awesome)
- Animações suaves
- SEO-friendly

---

**Sistema completo e funcional! 🚀**
