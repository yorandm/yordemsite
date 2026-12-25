START TRANSACTION;

INSERT INTO spelers (naam)
VALUES
    ('Testspeler A'),
    ('Testspeler B');

INSERT INTO spellen(spelcode)
VALUES
    ('TEST01');


SET @spel_id = (
    SELECT id FROM spellen WHERE spelcode = 'TEST01'
);

SET @speler_a_id = (
    SELECT id FROM spelers WHERE naam = 'Testspeler A'
);
SET @speler_b_id = (
    SELECT id FROM spelers WHERE naam = 'Testspeler B'
);

INSERT INTO speldeelnemers(spel_id, speler_id)
VALUES
    (@spel_id, @speler_a_id),
    (@spel_id, @speler_b_id);

SET @deelnemer_a_id = (
    SELECT id FROM speldeelnemers
    WHERE spel_id = @spel_id AND speler_id = @speler_a_id
);

SET @deelnemer_b_id = (
    SELECT id FROM speldeelnemers
    WHERE spel_id = @spel_id AND speler_id = @speler_b_id
);

INSERT INTO boten(deelnemer_id, start_x, start_y, richting, lengte)
VALUES 
    (@deelnemer_a_id, 2, 1, 'H', 3),
    (@deelnemer_a_id, 5, 3, 'V', 2),
    (@deelnemer_b_id, 1, 4, 'H', 3),
    (@deelnemer_b_id, 4, 1, 'V', 2);

INSERT INTO schoten(schutter_id, doelwit_id, x, y, geraakt)
VALUES
    (@deelnemer_a_id, @deelnemer_b_id, 3, 4, 1),
    (@deelnemer_b_id, @deelnemer_a_id, 1, 2, 0),
    (@deelnemer_a_id, @deelnemer_b_id, 4, 2, 1),
    (@deelnemer_b_id, @deelnemer_a_id, 5, 3, 1);

UPDATE spellen 
SET huidige_beurt_id = @deelnemer_a_id,
    status = 'playing'
WHERE id = @spel_id;


SELECT * FROM spellen;
SELECT * FROM spelers;
SELECT * FROM speldeelnemers;
SELECT * FROM boten;
SELECT * FROM schoten;

ROLLBACK;