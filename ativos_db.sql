-- Banco de dados do sistema de Gestão de Ativos de Estoque
-- Criado a partir do DER: usuario, fornecedor e ativo (1 fornecedor : N ativos)

DROP DATABASE IF EXISTS ativos_db;
CREATE DATABASE ativos_db CHARACTER SET utf8mb4;
USE ativos_db;

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE fornecedor (
    id_fornecedor INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cnpj VARCHAR(18) NOT NULL UNIQUE,
    telefone VARCHAR(20)
);

CREATE TABLE ativo (
    id_ativo INT AUTO_INCREMENT PRIMARY KEY,
    id_fornecedor INT NOT NULL,
    patrimonio VARCHAR(20) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    quantidade INT NOT NULL,
    valor_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_fornecedor) REFERENCES fornecedor (id_fornecedor)
);

