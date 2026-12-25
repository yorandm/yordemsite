<?php

if(PHP_SAPI !== 'cli'){
    http_response_code(403);
    exit("Toegang geweigerd.");
}


require_once __DIR__ . '/database.php';
$sql = "CREATE TABLE IF NOT EXISTS schema_migrations(
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    filename VARCHAR(255) NOT NULL UNIQUE,
    executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$pdo->exec($sql);

echo "Migraationtabel klaar!";

$resultaat = $pdo->query("SELECT filename FROM schema_migrations");
$uitgevoerdeMigraties = $resultaat ->fetchAll(PDO::FETCH_COLUMN);

$migratieBestanden = glob(__DIR__.'/migrations/*.sql');
if ($migratieBestanden === false) {
    throw new RuntimeException("Kan migratiebestanden niet vinden in de map 'migrations'.");
}
sort($migratieBestanden, SORT_STRING);
foreach($migratieBestanden as $bestand){
    $bestandsnaam = basename($bestand);
    echo "\n$bestandsnaam\n";
    
    if(!in_array($bestandsnaam, $uitgevoerdeMigraties, true)){
        echo "Migratie $bestandsnaam uitvoeren ... \n";
        $sql = file_get_contents($bestand);
        if ($sql === false) {
            throw new RuntimeException("Kan bestand niet lezen: $bestand");
        }
        $pdo ->exec($sql);
        $insertStatement = $pdo->prepare("INSERT INTO schema_migrations (filename) VALUES (?)");
        $insertStatement->execute([$bestandsnaam]);
        echo "Migratie $bestandsnaam succesvol uitgevoerd.\n";
    } else {
        echo "Migratie $bestandsnaam is al uitgevoerd. \n";
    }
}
echo "\nAlle migraties verwerkt.\n";
