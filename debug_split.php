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

// Procura pelo início do JSON: 1:{...}
if (preg_match('/^1:\{(.+)\}$/s', $response, $m)) {
    $jsonStr = '{' . $m[1] . '}';
    echo "JSON extraído com sucesso.\n";
    $data = json_decode($jsonStr, true);
    if ($data === null) {
        echo "Falha ao decodificar JSON.\n";
        exit(1);
    }
    $placa = $data['placa'] ?? ($data['extra']['placa'] ?? 'NOT FOUND');
    echo "Placa encontrada: $placa\n";
    echo "Chaves no topo: " . implode(', ', array_keys($data)) . "\n";
} else {
    echo "Não foi possível extrair JSON.\n";
    echo "Início da resposta: " . substr($response, 0, 200) . "\n";
}
