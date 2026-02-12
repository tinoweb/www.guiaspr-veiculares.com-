<?php

declare(strict_types=1);

function fail(string $message, int $code = 1): void
{
    fwrite(STDERR, $message . PHP_EOL);
    exit($code);
}

function ok(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

function parseJsonFromText(string $txt): array
{
    // A API retorna duas linhas: 0:[...] e 1:{...}
    $lines = explode("\n", trim($txt));
    $jsonLine = '';
    foreach ($lines as $line) {
        if (strpos($line, '1:{') === 0) {
            // Remove o prefixo "1:" e pega só o JSON
            $jsonLine = substr($line, 2);
            break;
        }
    }

    if ($jsonLine === '') {
        fail('Resposta não contém linha JSON válida. Início do body: ' . substr($txt, 0, 250));
    }

    $data = json_decode($jsonLine, true);
    if (is_array($data)) {
        // Acessa o campo "data" dentro do JSON
        $inner = $data['data'] ?? null;
        if (is_array($inner)) {
            return $inner;
        }
    }

    fail('Resposta não é JSON válido ou não contém "data". Início do body: ' . substr($txt, 0, 250));
}

$baseUrl = $argv[1] ?? 'http://localhost:8081';
$placa = $argv[2] ?? 'CLV2241';

$endpoint = rtrim($baseUrl, '/') . '/proxy_veiculo.php';
$payload = json_encode(['placa' => $placa], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$ch = curl_init($endpoint);
if ($ch === false) {
    fail('Falha ao inicializar cURL');
}

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json; charset=UTF-8',
    ],
    CURLOPT_TIMEOUT => 25,
]);

$body = curl_exec($ch);
$errNo = curl_errno($ch);
$err = curl_error($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($errNo) {
    fail('Erro cURL: ' . $err);
}

if ($body === false || $body === '') {
    fail('Resposta vazia do proxy. HTTP ' . $httpCode);
}

if ($httpCode < 200 || $httpCode >= 300) {
    fail('HTTP inesperado do proxy: ' . $httpCode . '. Body: ' . substr($body, 0, 250));
}

$data = parseJsonFromText($body);

if (!isset($data['placa']) && !(isset($data['extra']) && is_array($data['extra']) && isset($data['extra']['placa']))) {
    fail('JSON não contém campo placa/extra.placa');
}

$retPlaca = (string) ($data['placa'] ?? ($data['extra']['placa'] ?? ''));
if (strtoupper($retPlaca) !== strtoupper($placa)) {
    fail('Placa retornada diferente. Esperado=' . $placa . ' Obtido=' . $retPlaca);
}

if (!isset($data['fipe']) || !is_array($data['fipe'])) {
    fail('JSON não contém objeto fipe');
}

ok('OK: proxy respondeu JSON para placa ' . $placa);
exit(0);
