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

echo "=== RAW RESPONSE LENGTH ===\n";
echo strlen($response) . " bytes\n\n";

echo "=== RAW RESPONSE (first 2000 chars) ===\n";
echo substr($response, 0, 2000) . "\n\n";

echo "=== RAW RESPONSE (last 500 chars) ===\n";
echo substr($response, -500) . "\n\n";

echo "=== JSON DECODE ===\n";
$data = json_decode($response, true);
if ($data === null) {
    echo "JSON decode failed. Error: " . json_last_error_msg() . "\n";
    // Tenta extrair JSON com regex
    if (preg_match('/\{[\s\S]*\}/', $response, $m)) {
        echo "Trying regex extract...\n";
        $data2 = json_decode($m[0], true);
        if ($data2 !== null) {
            echo "Regex extract success. Placa: " . ($data2['placa'] ?? ($data2['extra']['placa'] ?? 'NOT FOUND')) . "\n";
        } else {
            echo "Regex extract also failed.\n";
        }
    }
} else {
    echo "JSON decode success. Placa: " . ($data['placa'] ?? ($data['extra']['placa'] ?? 'NOT FOUND')) . "\n";
}
