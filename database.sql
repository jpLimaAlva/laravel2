-- ============================================
-- Script SQL para Criação do Banco de Dados
-- Sistema de Gerenciamento de Produtos
-- ============================================

-- =======================================
-- MYSQL
-- =======================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS laravel_produtos 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Usar o banco
USE laravel_produtos;

-- Verificar criação
SELECT 'Banco de dados MySQL criado com sucesso!' AS Status;

-- =======================================
-- POSTGRESQL
-- =======================================

-- Execute este comando no PostgreSQL:
-- CREATE DATABASE laravel_produtos 
-- WITH ENCODING 'UTF8' 
-- LC_COLLATE='pt_BR.UTF-8' 
-- LC_CTYPE='pt_BR.UTF-8' 
-- TEMPLATE=template0;

-- =======================================
-- SQL SERVER
-- =======================================

-- Execute este comando no SQL Server:
-- CREATE DATABASE laravel_produtos;
-- GO

-- ============================================
-- OBSERVAÇÕES
-- ============================================

-- 1. Após criar o banco, configure o arquivo .env com:
--    - DB_CONNECTION=mysql (ou pgsql, ou sqlsrv)
--    - DB_HOST=127.0.0.1
--    - DB_PORT=3306 (ou 5432 para PostgreSQL, ou 1433 para SQL Server)
--    - DB_DATABASE=laravel_produtos
--    - DB_USERNAME=seu_usuario
--    - DB_PASSWORD=sua_senha

-- 2. Execute as migrations do Laravel:
--    php artisan migrate

-- 3. Execute o seeder para criar usuário padrão:
--    php artisan db:seed

-- 4. Credenciais do usuário padrão:
--    Email: admin@example.com
--    Senha: password

-- ============================================
-- COMANDOS ÚTEIS
-- ============================================

-- MySQL - Verificar tabelas criadas:
-- SHOW TABLES;

-- MySQL - Verificar estrutura da tabela produtos:
-- DESCRIBE produtos;

-- MySQL - Verificar registros:
-- SELECT * FROM produtos;
-- SELECT * FROM users;

-- PostgreSQL - Verificar tabelas:
-- \dt

-- PostgreSQL - Verificar estrutura:
-- \d produtos

-- SQL Server - Verificar tabelas:
-- SELECT * FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE='BASE TABLE';

-- ============================================
-- RESETAR BANCO (CUIDADO!)
-- ============================================

-- MySQL - Apagar banco (CUIDADO: apaga todos os dados!)
-- DROP DATABASE IF EXISTS laravel_produtos;

-- Ou use o comando Laravel:
-- php artisan migrate:fresh --seed
-- (Este comando recria todas as tabelas e executa os seeders)
