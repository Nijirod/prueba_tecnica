CREATE DATABASE IF NOT EXISTS prueba_tecnica;
USE prueba_tecnica;

CREATE TABLE IF NOT EXISTS teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    city VARCHAR(255),
    sport VARCHAR(100),
    created_at DATE NOT NULL,
    created_at_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    number INT,
    team_id INT NOT NULL,
    is_captain TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    UNIQUE KEY unique_number_per_team (number, team_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO teams (name, city, sport, created_at) VALUES 
('Los Campeones', 'Madrid', 'Fútbol', '2024-01-15'),
('Equipo Azul', 'Barcelona', 'Baloncesto', '2024-02-10');

INSERT INTO players (name, number, team_id, is_captain) VALUES 
('Juan García', 10, 1, 1),
('Carlos López', 7, 1, 0),
('María Rodríguez', 5, 2, 1),
('Pedro Martínez', 23, 2, 0);
