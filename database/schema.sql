-- Sistema de Controle de Ordens de Serviço

CREATE TABLE IF NOT EXISTS veiculos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    placa VARCHAR(8) NOT NULL UNIQUE,
    modelo VARCHAR(100) NOT NULL,
    ano INT NOT NULL,
    status ENUM('ativo', 'inativo', 'manutencao') DEFAULT 'ativo',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_placa (placa),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ordens_servico (
    id INT PRIMARY KEY AUTO_INCREMENT,
    veiculo_id INT NOT NULL,
    descricao_problema TEXT NOT NULL,
    status ENUM('pendente', 'em_andamento', 'finalizado', 'cancelado') DEFAULT 'pendente',
    data_entrada DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_conclusao DATETIME NULL,
    observacoes TEXT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_veiculo_id FOREIGN KEY (veiculo_id) 
        REFERENCES veiculos(id) 
        ON DELETE RESTRICT 
        ON UPDATE CASCADE,
    
    INDEX idx_veiculo_id (veiculo_id),
    INDEX idx_status (status),
    INDEX idx_data_entrada (data_entrada),
    INDEX idx_veiculo_status (veiculo_id, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dados de exemplo
INSERT INTO veiculos (placa, modelo, ano, status) VALUES
('AAA0001', 'Volvo FH16 740', 2022, 'ativo'),
('BBB0002', 'Mercedes-Benz Actros 1951', 2021, 'ativo'),
('CCC0003', 'Scania R450', 2023, 'ativo'),
('DDD0004', 'Iveco Stralis 260S42', 2020, 'manutencao');

INSERT INTO ordens_servico (veiculo_id, descricao_problema, status, data_entrada) VALUES
(1, 'Vazamento de oleo no motor - troca de corrente de distribuicao', 'em_andamento', NOW()),
(2, 'Pneu traseiro esquerdo furado - substituicao e balanceamento', 'pendente', NOW()),
(3, 'Revisao preventiva conforme manual do fabricante (60.000 km)', 'pendente', DATE_SUB(NOW(), INTERVAL 3 DAY));
