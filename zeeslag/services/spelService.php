<?php

require_once __DIR__ . '/../repositories/spelRepository.php';
require_once __DIR__ . '/../repositories/speldeelnemerRepository.php';


function genereerSpelCode(): string {
    $tekens = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $lengte = 6;
    $code = '';

    for ($i = 0; $i < $lengte; $i++){
        $index = random_int(0, strlen($tekens)-1);
        $code .= $tekens[$index];
    }
    return $code;
}

function genereerBeschikbareSpelcode(PDO $pdo): string {
    do {
        $spelcode = genereerSpelCode();
    }while(bestaatSpelcode($pdo, $spelcode));
    return $spelcode;
}

function startNieuwSpel(PDO $pdo, int $spelerId): array{
    for($poging = 1; $poging <= 5; $poging++){
        $spelAangemaakt = false;
        try {
            $spelcode = genereerBeschikbareSpelcode($pdo);
            $pdo->beginTransaction();
            $spelId = maakSpelAan($pdo, $spelcode);
            $spelAangemaakt = true;
            $deelnemerId = maakSpeldeelnemerAan($pdo, $spelId, $spelerId);
            $pdo->commit();
            return [
                'spel_id' => $spelId,
                'spelcode' => $spelcode,
                'deelnemer_id' => $deelnemerId
            ];
        } catch (\Throwable $th) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if($th instanceof PDOException && ($th->errorInfo[1] ?? null ) === 1062 && $poging < 5 && !$spelAangemaakt){
                continue;
            }
            throw $th;
        }
    }
}