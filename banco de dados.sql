CREATE DATABASE IF NOT EXISTS desenvolvimento_sistemas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE desenvolvimento_sistemas;

CREATE TABLE IF NOT EXISTS respostas_quiz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    melhor_professor VARCHAR(255) NOT NULL,
    tecnologias TEXT NULL,
    atividades TEXT NULL,
    vai_continuar ENUM('Sim','Não') NOT NULL,
    vai_fazer_faculdade ENUM('Sim','Não') NOT NULL,
    vai_fazer_curso ENUM('Sim','Não') NOT NULL,
    data_resposta TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);