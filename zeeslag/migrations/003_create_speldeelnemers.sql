CREATE TABLE IF NOT EXISTS speldeelnemers (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    spel_id INT UNSIGNED NOT NULL,
    speler_id INT UNSIGNED NOT NULL,
    FOREIGN KEY (spel_id) REFERENCES spellen(id) ON DELETE CASCADE,
    FOREIGN KEY (speler_id) REFERENCES spelers(id) ON DELETE CASCADE,
    CONSTRAINT unique_spel_speler UNIQUE(spel_id, speler_id)
)