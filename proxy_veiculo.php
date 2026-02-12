<?php

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(204);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$decoded = json_decode($raw, true);

$placa = '';
if (is_array($decoded)) {
    if (isset($decoded['placa'])) {
        $placa = (string)$decoded['placa'];
    } elseif (isset($decoded[0]) && is_string($decoded[0])) {
        $placa = (string)$decoded[0];
    }
}

$placa = strtoupper(trim($placa));
if ($placa === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Placa obrigatória']);
    exit;
}

$targetUrl = 'https://site-oficialdetran.vercel.app/veiculo';
$targetBody = json_encode([$placa], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$ch = curl_init($targetUrl);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $targetBody,
    CURLOPT_HTTPHEADER => [
        'accept: text/x-component',
        'content-type: text/plain;charset=UTF-8',
        'next-action: 18e9d199af9c76d96d0ff9435c8aba0441010a46',
        'next-router-state-tree: %5B%22%22%2C%7B%22children%22%3A%5B%22veiculo%22%2C%7B%22children%22%3A%5B%22__PAGE__%22%2C%7B%7D%2Cnull%2Cnull%5D%7D%2Cnull%2Cnull%5D%7D%2Cnull%2Cnull%2Ctrue%5D',
        'referer: https://site-oficialdetran.vercel.app/veiculo',
        'origin: https://site-oficialdetran.vercel.app'
    ],
    CURLOPT_TIMEOUT => 60,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 3,
]);

$responseBody = curl_exec($ch);
$curlErrNo = curl_errno($ch);
$curlErr = curl_error($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($curlErrNo) {
    http_response_code(502);
    echo json_encode([
        'error' => 'Falha ao consultar API externa',
        'detail' => $curlErr,
    ]);
    exit;
}

http_response_code($httpCode ?: 502);

if (is_string($responseBody)) {
    // Remove possíveis BOM e garante UTF-8
    $responseBody = mb_convert_encoding($responseBody, 'UTF-8', 'UTF-8,ISO-8859-1');
    echo $responseBody;
} else {
    echo json_encode(['error' => 'Resposta inválida da API externa']);
}
?>
