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

// Divide por linhas e pega a que começa com 1:{
$lines = explode("\n", $response);
$jsonLine = '';
foreach ($lines as $line) {
    if (strpos($line, '1:{') === 0) {
        $jsonLine = substr($line, 2); // remove "1:"
        break;
    }
}

if ($jsonLine === '') {
    echo "Linha JSON não encontrada.\n";
    exit(1);
}

$data = json_decode($jsonLine, true);
if ($data === null) {
    echo "Falha ao decodificar JSON.\n";
    exit(1);
}

// Acessa data.data
$veiculo = $data['data'] ?? [];
$placa = $veiculo['placa'] ?? ($veiculo['extra']['placa'] ?? 'NOT FOUND');
echo "Placa encontrada: $placa\n";
echo "Chaves em data: " . implode(', ', array_keys($veiculo)) . "\n";
