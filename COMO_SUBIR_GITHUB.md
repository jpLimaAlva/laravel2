# GUIA PARA SUBIR O PROJETO NO GITHUB

Este guia mostra como criar um repositório público no GitHub e fazer o push do projeto.

## Passo 1: Criar Repositório no GitHub

1. Acesse: https://github.com/new
2. Preencha os dados:
   - **Repository name:** laravel-produtos (ou outro nome)
   - **Description:** Sistema de Gerenciamento de Produtos - Trabalho Final Tópicos Especiais I
   - **Visibilidade:** ✅ **PUBLIC** (IMPORTANTE!)
   - **Initialize:** ❌ NÃO marque nenhuma opção (não adicione README, .gitignore, etc)
3. Clique em "Create repository"

## Passo 2: Inicializar Git no Projeto

Abra o terminal na pasta do projeto e execute:

```bash
# Inicializar repositório Git
git init

# Adicionar todos os arquivos
git add .

# Fazer o primeiro commit
git commit -m "Initial commit - Sistema de Gerenciamento de Produtos"
```

## Passo 3: Conectar ao Repositório Remoto

Substitua `SEU_USUARIO` e `NOME_DO_REPO` pelos seus dados:

```bash
# Adicionar repositório remoto
git remote add origin https://github.com/SEU_USUARIO/NOME_DO_REPO.git

# Renomear branch para main (se necessário)
git branch -M main

# Fazer push para o GitHub
git push -u origin main
```

## Exemplo Completo:

Se seu usuário for "joaosilva" e o repositório for "laravel-produtos":

```bash
# Inicializar
git init
git add .
git commit -m "Initial commit - Sistema de Gerenciamento de Produtos"

# Conectar e enviar
git remote add origin https://github.com/joaosilva/laravel-produtos.git
git branch -M main
git push -u origin main
```

## Passo 4: Verificar no GitHub

1. Acesse seu repositório no GitHub
2. Verifique se todos os arquivos estão lá
3. Confirme que o repositório está **PÚBLICO** (ícone de cadeado aberto)

## Passo 5: Copiar o Link do Repositório

1. No GitHub, clique no botão verde "Code"
2. Copie a URL que aparece (algo como: https://github.com/seu-usuario/laravel-produtos)
3. **COLE ESTE LINK NA RESPOSTA DA APS** ⚠️

---

## ⚠️ IMPORTANTE - CHECKLIST FINAL

Antes de enviar o link do repositório para o professor, verifique:

- [ ] ✅ Repositório é PÚBLICO (não privado)
- [ ] ✅ Todos os arquivos foram commitados (não faltou nada)
- [ ] ✅ Arquivo README.md está presente e completo
- [ ] ✅ Arquivo .env.example está presente (mas .env NÃO deve estar)
- [ ] ✅ Pasta vendor/ NÃO está no repositório (está no .gitignore)
- [ ] ✅ Pasta node_modules/ NÃO está no repositório (está no .gitignore)
- [ ] ✅ Documentação (INSTALACAO.md, REQUISITOS_ATENDIDOS.md) está presente

---

## Comandos Git Úteis

```bash
# Ver status dos arquivos
git status

# Ver histórico de commits
git log --oneline

# Ver arquivos que serão commitados
git diff

# Adicionar arquivo específico
git add arquivo.php

# Fazer commit
git commit -m "Descrição da mudança"

# Enviar para GitHub
git push

# Ver repositórios remotos configurados
git remote -v

# Clonar o repositório (para testar)
git clone https://github.com/seu-usuario/seu-repo.git
```

---

## Problemas Comuns

### Erro: "fatal: not a git repository"
**Solução:** Execute `git init` na pasta correta do projeto

### Erro: "failed to push some refs"
**Solução:** Execute `git pull origin main --rebase` e depois `git push`

### Repositório aparece como Privado
**Solução:** 
1. Vá em Settings do repositório
2. Role até o final
3. Em "Danger Zone", clique em "Change visibility"
4. Selecione "Make public"

### Arquivo .env foi commitado por engano
**Solução:**
```bash
git rm --cached .env
git commit -m "Remove .env file"
git push
```

### Pasta vendor/ está no GitHub
**Solução:**
```bash
git rm -r --cached vendor/
git commit -m "Remove vendor folder"
git push
```

---

## Formato do Link para Entregar

O link deve estar neste formato:
```
https://github.com/SEU_USUARIO/NOME_DO_REPOSITORIO
```

Exemplo:
```
https://github.com/joaosilva/laravel-produtos
```

**NÃO envie:**
- ❌ Link de clone (git@github.com...)
- ❌ Link de zip
- ❌ Link de branch específica
- ❌ Link de arquivo específico

**Envie apenas:**
- ✅ Link principal do repositório público

---

## Após Enviar

O professor deverá conseguir:
1. Acessar o repositório sem login
2. Ver todos os arquivos
3. Clonar o repositório
4. Seguir as instruções do INSTALACAO.md
5. Executar o sistema

---

**Boa sorte com o trabalho! 🚀**
