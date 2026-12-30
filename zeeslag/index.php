<?php

require_once __DIR__ . '/session.php';

?>

<!DOCTYPE html>
<html lang="nl-BE">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="js/app.js" defer></script>
    <title>Zeeslag</title>
</head>
<body>
    <input type="text" id="spelerNaam" placeholder="Voer je naam in">
    <button type="button" onclick="setSpelerNaam(document.getElementById('spelerNaam').value)">Stel Speler Naam In</button>
    <button type="button" onclick="testNieuwSpel()">
    Nieuw spel aanmaken
    </button>
</body>
</html>