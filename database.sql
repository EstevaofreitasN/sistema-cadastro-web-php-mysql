-- Parte 1 do projeto de estudo avançado: o banco de dados
CREATE DATABASE IF NOT EXISTS cadastro_estudo;
USE cadastro_estudo;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Conferir (não mostra senhas de verdade, só o hash)
SELECT id, nome, email, criado_em FROM usuarios;
