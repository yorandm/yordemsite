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


$rawData = file_get_contents('php://input');
$data = json_decode($rawData, true);

echo json_encode([
    'success' => true,
    'message' => $data["naam"] ?? "Geen naam ontvangen"
]);