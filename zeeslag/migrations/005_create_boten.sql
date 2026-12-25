CREATE TABLE IF NOT EXISTS boten (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    deelnemer_id INT UNSIGNED NOT NULL,
    start_x INT NOT NULL,
    start_y INT NOT NULL,
    richting ENUM('H', 'V') NOT NULL,
    lengte TINYINT UNSIGNED NOT NULL,
    FOREIGN KEY (deelnemer_id) REFERENCES speldeelnemers(id) ON DELETE CASCADE,
    CONSTRAINT chk_boot_lengte CHECK (lengte >= 1)
)