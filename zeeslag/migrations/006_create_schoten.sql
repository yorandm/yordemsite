CREATE TABLE IF NOT EXISTS schoten (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    schutter_id INT UNSIGNED NOT NULL,
    doelwit_id INT UNSIGNED NOT NULL,
    x INT NOT NULL, 
    y INT NOT NULL,
    geraakt BOOLEAN NOT NULL, 
    tijdstip TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (schutter_id) REFERENCES speldeelnemers(id) ON DELETE CASCADE,
    FOREIGN KEY (doelwit_id) REFERENCES speldeelnemers(id) ON DELETE CASCADE,
    CONSTRAINT niet_op_zichzelf CHECK (schutter_id != doelwit_id),
    CONSTRAINT unieke_schot UNIQUE (schutter_id, doelwit_id, x, y),
    CONSTRAINT geraakt_check CHECK (geraakt IN (0, 1))
)