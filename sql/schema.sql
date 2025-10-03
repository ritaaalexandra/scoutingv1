-- schema.sql
CREATE DATABASE IF NOT EXISTS sportscouting
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_general_ci;


USE sportscouting;


-- Tabela de utilizadores
CREATE TABLE IF NOT EXISTS utilizadores (
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
tipo ENUM('Jogador','Diretor','Olheiro','Agente','Admin') NOT NULL DEFAULT 'Jogador',
clubeAtual VARCHAR(100) DEFAULT NULL,
bio TEXT DEFAULT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- Estatísticas por época para jogadores
CREATE TABLE IF NOT EXISTS estatisticas (
id INT AUTO_INCREMENT PRIMARY KEY,
jogador_id INT NOT NULL,
epoca VARCHAR(20) NOT NULL,
jogos INT DEFAULT 0,
golos INT DEFAULT 0,
assistencias INT DEFAULT 0,
FOREIGN KEY (jogador_id) REFERENCES utilizadores(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Tabela de videos (guardamos URL por agora)
CREATE TABLE IF NOT EXISTS videos (
id INT AUTO_INCREMENT PRIMARY KEY,
jogador_id INT NOT NULL,
titulo VARCHAR(150),
url VARCHAR(255) NOT NULL,
data_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (jogador_id) REFERENCES utilizadores(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Avaliações feitas por olheiros
CREATE TABLE IF NOT EXISTS avaliacoes (
id INT AUTO_INCREMENT PRIMARY KEY,
olheiro_id INT NOT NULL,
jogador_id INT NOT NULL,
nota INT, -- ex: 0-100
comentario TEXT,
data_avaliacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (olheiro_id) REFERENCES utilizadores(id) ON DELETE CASCADE,
FOREIGN KEY (jogador_id) REFERENCES utilizadores(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- Favoritos (diretores e agentes podem favoritar jogadores)
CREATE TABLE IF NOT EXISTS favoritos (
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
jogador_id INT NOT NULL,
data_adicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES utilizadores(id) ON DELETE CASCADE,
FOREIGN KEY (jogador_id) REFERENCES utilizadores(id) ON DELETE CASCADE
) ENGINE=InnoDB;