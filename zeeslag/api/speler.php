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


require_once __DIR__ . '/../session.php';
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../repositories/spelerRepository.php';


$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

if(json_last_error() !== JSON_ERROR_NONE || !is_array($data)){
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Ongeldige JSON-invoer.'
    ]);
    exit;
}

$naam = $data['naam'] ?? null;

if(!is_string($naam)){
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Naam moet een string zijn.'
    ]);
    exit;
}

$naam = trim($naam);
if ($naam === '' || mb_strlen($naam, 'UTF-8') > 100) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Ongeldige naam. De naam mag niet leeg zijn en moet maximaal 100 tekens bevatten.'
    ]);
    exit;
}


if (isset($_SESSION['speler_id'])) {
    http_response_code(409);
    echo json_encode([
        'success' => false,
        'message' => 'Er is al een speler aangemaakt in deze sessie.'
    ]);
    exit;
}

$spelerId = maakSpelerAan($pdo, $naam);
session_regenerate_id(true);

$_SESSION['speler_id'] = $spelerId;
echo json_encode([
    'success' => true,
    'spelerId' => $spelerId,
    'naam' => $naam
]);