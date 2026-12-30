<?php
header('Content-Type: application/json; charset=utf-8');
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    http_response_code(405);
    header('Allow: POST');
    echo json_encode([
        'success' => false,
        'message' => 'Alleen POST-verzoeken zijn toegestaan.'
    ]);
    exit;
}

try {
    require_once __DIR__ . '/../session.php';
    require_once __DIR__ . '/../database.php';
    require_once __DIR__ . '/../services/spelService.php';
    require_once __DIR__ . '/../repositories/spelerRepository.php';


    $spelerId = $_SESSION['speler_id'] ?? null;
    if($spelerId === null){
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Speler niet aangemeld.'
        ]);
        exit; 
    }
    if(!bestaatSpeler($pdo, $spelerId)){
        http_response_code(401);
        unset(
        $_SESSION['speler_id'],
        $_SESSION['spel_id'],
        $_SESSION['deelnemer_id']
        );
        echo json_encode([
            'success' => false,
            'message' => 'Speler bestaat niet (meer).'
        ]);
        exit; 
    }

    if(heeftActiefSpel($pdo,$spelerId)){
        http_response_code(409);

        echo json_encode([
            'success' => false,
            'message' => 'Speler heeft al actief spel.'
        ]);
        exit; 
    }

    $spelInfo = startNieuwSpel($pdo,$spelerId);
    $_SESSION['spel_id'] = $spelInfo['spel_id'];
    $_SESSION['deelnemer_id'] = $spelInfo['deelnemer_id'];

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'spelcode' => $spelInfo['spelcode']

    ]);
} catch (\Throwable $th) {
    error_log($th->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Er is een interne fout opgetreden.'

    ]);
}