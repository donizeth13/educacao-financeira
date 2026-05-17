-- Criação do banco de dados para Educação Financeira

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS educacao_financeira;
USE educacao_financeira;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    idade INT NOT NULL
);

-- Tabela de metas
CREATE TABLE IF NOT EXISTS metas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nome_meta VARCHAR(255) NOT NULL,
    valor_meta DECIMAL(10,2) NOT NULL,
    valor_atual DECIMAL(10,2) DEFAULT 0.00,
    prazo DATE NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Inserir dados de exemplo (opcional)
-- INSERT INTO usuarios (nome, email, senha, idade) VALUES ('João Silva', 'joao@example.com', '$2y$10$examplehash', 25);
