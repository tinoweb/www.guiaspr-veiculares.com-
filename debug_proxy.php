<?php

declare(strict_types=1);

$url = 'http://localhost:8081/proxy_veiculo.php';
$payload = json_encode(['placa' => 'CLV2241']);

$opts = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => $payload,
        'ignore_errors' => true,
    ],
];

$ctx = stream_context_create($opts);
$response = file_get_contents($url, false, $ctx);

echo "=== RAW RESPONSE ===\n";
var_dump($response);
echo "\n=== PARSED JSON ===\n";
$data = json_decode($response, true);
var_dump($data);
