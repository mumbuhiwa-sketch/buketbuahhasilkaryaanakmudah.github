<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$dataFile = __DIR__ . DIRECTORY_SEPARATOR . 'portfolio-data.json';
$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists($dataFile)) { http_response_code(404); echo json_encode(['error' => 'Belum ada data tersimpan']); exit; }
    readfile($dataFile); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error' => 'Method tidak didukung']); exit; }
$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);
if (!is_array($payload)) { http_response_code(400); echo json_encode(['error' => 'Data tidak valid']); exit; }

if (isset($payload['_uploads']) && is_array($payload['_uploads'])) {
    foreach ($payload['_uploads'] as $id => $encoded) {
        if (!preg_match('/^[a-zA-Z0-9._-]+$/', $id) || !is_string($encoded)) continue;
        $comma = strpos($encoded, ',');
        $content = base64_decode($comma === false ? $encoded : substr($encoded, $comma + 1), true);
        if ($content !== false) file_put_contents($uploadDir . DIRECTORY_SEPARATOR . $id, $content, LOCK_EX);
    }
    unset($payload['_uploads']);
}

file_put_contents($dataFile, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
echo json_encode(['ok' => true]);
