SET @spel_id = (
    SELECT id FROM spellen WHERE spelcode = 'TEST01'
);

SET @speler_a_id = (
    SELECT id FROM spelers WHERE naam = 'Testspeler A'
);
SET @speler_b_id = (
    SELECT id FROM spelers WHERE naam = 'Testspeler B'
);

SET @deelnemer_a_id = (
    SELECT id FROM speldeelnemers WHERE spel_id = @spel_id AND speler_id = @speler_a_id
);
SET @deelnemer_b_id = (
    SELECT id FROM speldeelnemers WHERE spel_id = @spel_id AND speler_id = @speler_b_id
);

INSERT INTO spellen (spelcode)
VALUES ('TEST01');


INSERT INTO speldeelnemers(spel_id, speler_id)
values(@spel_id, @speler_b_id);

INSERT INTO boten(deelnemer_id, start_x, start_y, richting, lengte)
VALUES(@deelnemer_a_id, 0,0,'H', 0);

INSERT INTO schoten(schutter_id, doelwit_id, x,y,geraakt)
VALUES (@deelnemer_b_id, @deelnemer_b_id, 0, 0, 1);

INSERT INTO schoten(schutter_id, doelwit_id, x,y,geraakt)
VALUES (@deelnemer_a_id, @deelnemer_b_id, 0, 0, 1);

INSERT INTO schoten(schutter_id, doelwit_id, x,y,geraakt)
VALUES (@deelnemer_a_id, @deelnemer_b_id, 0, 0, 1);

INSERT INTO schoten(schutter_id, doelwit_id, x,y,geraakt)
VALUES (@deelnemer_a_id, @deelnemer_b_id, 0, 0, 3);

INSERT INTO speldeelnemers(spel_id, speler_id)
VALUES(@spel_id, 1234567);