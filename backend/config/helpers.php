<?php
//File Fungsi Bantuan : biar g nulis ulang2 di setiap endpoint 
function kirimJson(int $statusCode, bool $success, string $message, $data = null): void{
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function ambilInputJson():array{
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);

    return is_array($decoded) ? $decoded : [];
}