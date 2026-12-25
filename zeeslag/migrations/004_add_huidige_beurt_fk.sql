ALTER TABLE spellen
ADD CONSTRAINT fk_huidige_beurt FOREIGN KEY (huidige_beurt_id) REFERENCES speldeelnemers(id) ON DELETE SET NULL;
