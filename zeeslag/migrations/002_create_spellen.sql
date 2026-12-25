CREATE TABLE IF NOT EXISTS spellen (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    spelcode char(6) NOT NULL UNIQUE,
    status ENUM('waiting', 'setup', 'playing', 'finished', 'cancelled') NOT NULL DEFAULT 'waiting',
    huidige_beurt_id INT UNSIGNED DEFAULT NULL, 
    aangemaakt_op TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

