<?php

function bestaatSpelcode(PDO $pdo, string $spelcode): bool {
    $stmt = $pdo-> prepare("SELECT EXISTS(SELECT 1 FROM spellen WHERE spelcode = :spelcode)");
    $stmt->execute(['spelcode' => $spelcode]);
    return (bool) $stmt->fetchColumn();
}

function maakSpelAan(PDO $pdo, string $spelcode): int {
    $stmt = $pdo -> prepare("INSERT INTO spellen (spelcode) VALUES (:spelcode);");
    $stmt->execute(['spelcode'=>$spelcode]);
    return (int) $pdo->lastInsertId();
}

function heeftActiefSpel(PDO $pdo, int $spelerId): bool {
    $stmt = $pdo->prepare("
        SELECT EXISTS (
            SELECT 1
            FROM speldeelnemers AS d
            INNER JOIN spellen AS s ON d.spel_id = s.id
            WHERE d.speler_id = :spelerId
            AND s.status IN ('waiting', 'setup', 'playing')
        )
    ");

    $stmt->execute(['spelerId' => $spelerId]);

    return (bool) $stmt->fetchColumn();
}