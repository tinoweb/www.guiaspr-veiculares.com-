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

// Remove prefixo 0:["..."] e pega só o JSON
$lines = explode("\n", $response);
$jsonLine = '';
foreach ($lines as $line) {
    if (strpos($line, '{') === 0) {
        $jsonLine = $line;
        break;
    }
}

if ($jsonLine === '') {
    echo "Nenhuma linha começando com { encontrada.\n";
    exit(1);
}

echo "=== JSON LINE ===\n";
echo $jsonLine . "\n\n";

$data = json_decode($jsonLine, true);
if ($data === null) {
    echo "JSON decode failed.\n";
    exit(1);
}

$placa = $data['placa'] ?? ($data['extra']['placa'] ?? 'NOT FOUND');
echo "Placa encontrada: $placa\n";
echo "Chaves no topo: " . implode(', ', array_keys($data)) . "\n";
