<?php

function maakSpelerAan(PDO $pdo, string $naam): int {
    $stmt = $pdo->prepare("INSERT INTO spelers (naam) VALUES (:naam); ");
    $stmt->execute(['naam' => $naam]);
    return (int) $pdo->lastInsertId();
}

function bestaatSpeler(PDO $pdo, int $spelerId): bool {
    $stmt = $pdo-> prepare("SELECT EXISTS(SELECT 1 FROM spelers WHERE id = :spelerId)");
    $stmt->execute(['spelerId' => $spelerId]);
    return (bool) $stmt->fetchColumn();
}
