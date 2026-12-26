<?php

function maakSpelerAan(PDO $pdo, string $naam): int {
    $stmt = $pdo->prepare("INSERT INTO spelers (naam) VALUES (:naam); ");
    $stmt->execute(['naam' => $naam]);
    return (int) $pdo->lastInsertId();
}