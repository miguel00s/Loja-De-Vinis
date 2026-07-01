CREATE DATABASE IF NOT EXISTS lubistore;
USE lubistore;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  tipo VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  imagem VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS compras (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL,
  id_produto INT NOT NULL,
  data_compra DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
  FOREIGN KEY (id_produto) REFERENCES produtos(id) ON DELETE CASCADE
);

INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador', 'admin@lubi.com', '123', 'administrador'),
('Usuario Teste', 'user@lubi.com', '123', 'usuario');

INSERT INTO produtos (nome, descricao, preco, imagem) VALUES
('Chromakopia - Tyler, The Creator', 'Album fisico para colecionador', 340.00, 'chroma.png'),
('After Hours - The Weeknd', 'Album fisico edicao especial', 470.00, 'after.png'),
('Sweetener - Ariana Grande', 'Album fisico pop', 315.00, 'sweetener.png'),
('Maquina do Tempo - Matue', 'Album nacional de rap e trap', 230.00, 'mdt.png'),
('SOS - SZA', 'Album R&B fisico', 325.00, 'sos.png'),
('Beauty Behind The Madness - The Weeknd', 'Album fisico The Weeknd', 382.00, 'bbtm1.png');
