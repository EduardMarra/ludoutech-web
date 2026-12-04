CREATE DATABASE ludoutech;

USE ludoutech;

-- Tabela CLIENTE
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(100),
    empresa VARCHAR(100)
);

-- Tabela SERVICO
CREATE TABLE servico (
    id_servico INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    categoria VARCHAR(100)
);

-- Tabela SOLICITACAO_ORCAMENTO
CREATE TABLE solicitacao_orcamento (
    id_solicitacao INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_servico INT NOT NULL,
    data_solicitacao DATE NOT NULL,
    status VARCHAR(30) DEFAULT 'Pendente',

    FOREIGN KEY (id_cliente)
        REFERENCES cliente(id_cliente),

    FOREIGN KEY (id_servico)
        REFERENCES servico(id_servico)
);

-- Cadastro dos serviços
INSERT INTO servico (nome, descricao, categoria)
VALUES
('Cabeamento Estruturado',
 'Instalacao e organizacao de cabos de rede',
 'Infraestrutura de Redes'),

('Controle de Acesso',
 'Solucoes para controle de entrada e saida',
 'Seguranca Eletronica'),

('Monitoramento',
 'Instalacao de sistemas de monitoramento',
 'Seguranca Eletronica'),

('Suporte em TI',
 'Suporte e manutencao de equipamentos',
 'Tecnologia');