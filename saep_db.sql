-- CRIAÇÃO DO BANCO DE DADOS
CREATE DATABASE IF NOT EXISTS saep_db;
USE saep_db;

-- TABELA USUARIO
CREATE TABLE IF NOT EXISTS usuario (
    usuario_id INT PRIMARY KEY,
    usuario_nome VARCHAR(45),
    usuario_email VARCHAR(45),
    usuario_senha VARCHAR(45),
    usuario_tipo VARCHAR(45)
);

-- TABELA CATEGORIA
CREATE TABLE IF NOT EXISTS categoria (
    categoria_id INT PRIMARY KEY,
    categoria_nome VARCHAR(45)
);

-- TABELA PRODUTO
CREATE TABLE IF NOT EXISTS produto (
    produto_id INT AUTO_INCREMENT PRIMARY KEY,
    produto_nome VARCHAR(200),
    produto_marca VARCHAR(45),
    produto_modelo VARCHAR(45),
    produto_tensao VARCHAR(45),
    produto_dimensao VARCHAR(45),
    produto_resolucao VARCHAR(45),
    produto_armazenamento VARCHAR(45),
    produto_conectividade VARCHAR(45),
    produto_estoque_atual VARCHAR(45),
    produto_estoque_minimo VARCHAR(45),
    categoria_categoria_id INT,
    FOREIGN KEY (categoria_categoria_id) REFERENCES categoria(categoria_id)
);

-- TABELA MOVIMENTACOES
CREATE TABLE IF NOT EXISTS movimentacoes (
    movimentacoes_id INT AUTO_INCREMENT PRIMARY KEY,
    movimentacoes_quantidade VARCHAR(45),
    movimentacoes_tipo INT,
    movimentacoes_data_hora DATETIME,
    usuario_usuario_id INT,
    produto_produto_id INT,
    FOREIGN KEY (usuario_usuario_id) REFERENCES usuario(usuario_id),
    FOREIGN KEY (produto_produto_id) REFERENCES produto(produto_id)
);

-- POPULAÇÃO (ITEM 3.2: PELO MENOS TRÊS REGISTROS POR TABELA)

-- Usuarios
INSERT INTO usuario (usuario_id, usuario_nome, usuario_email, usuario_senha, usuario_tipo) VALUES 
(1, 'Administrador', 'admin@sistema.com', 'admin123', 'admin'),
(2, 'Almoxarife João', 'joao@sistema.com', '123456', 'comum'),
(3, 'Suporte Técnico', 'suporte@sistema.com', 'senai123', 'comum');

-- Categorias
INSERT INTO categoria (categoria_id, categoria_nome) VALUES 
(1, 'Smartphone'),
(2, 'Notebook'),
(3, 'Smart TV');

-- Produtos
INSERT INTO produto (produto_nome, produto_marca, produto_modelo, produto_tensao, produto_dimensao, produto_resolucao, produto_armazenamento, produto_conectividade, produto_estoque_atual, produto_estoque_minimo, categoria_categoria_id) VALUES 
('iPhone 15', 'Apple', 'Base', 'N/A', '147mm', 'Retina', '128GB', '5G', '10', '5', 1),
('Dell Inspiron', 'Dell', '3520', 'Bivolt', '15.6"', 'Full HD', '512GB', 'WiFi', '8', '3', 2),
('Smart TV Samsung', 'Samsung', 'QLED', '110v', '55"', '4K', 'N/A', 'BT', '5', '2', 3);

-- Movimentacoes
INSERT INTO movimentacoes (movimentacoes_quantidade, movimentacoes_tipo, movimentacoes_data_hora, usuario_usuario_id, produto_produto_id) VALUES 
('5', 1, NOW(), 1, 1),
('2', 0, NOW(), 2, 2),
('10', 1, NOW(), 3, 3);
