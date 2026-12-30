<?php

function maakSpeldeelnemerAan( PDO $pdo, int $spelId, int $spelerId): int {
    $stmt = $pdo->prepare("INSERT INTO speldeelnemers (spel_id, speler_id) VALUES(:spel_id, :speler_id);");
    $stmt->execute(['spel_id' => $spelId, 'speler_id' =>$spelerId]);
    return (int) $pdo->lastInsertId();
}