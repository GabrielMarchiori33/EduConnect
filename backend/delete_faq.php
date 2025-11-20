<?php
header('Content-Type: application/json; charset=UTF-8');

$data = json_decode(file_get_contents('php://input'), true);
$index = intval($data['index'] ?? -1);

$file = __DIR__ . '/faq.json';
if (!file_exists($file)) {
    echo json_encode(['success' => false, 'message' => 'Arquivo não encontrado.']);
    exit;
}

$faqs = json_decode(file_get_contents($file), true);
if ($index < 0 || $index >= count($faqs)) {
    echo json_encode(['success' => false, 'message' => 'Índice inválido.']);
    exit;
}

array_splice($faqs, $index, 1);
file_put_contents($file, json_encode($faqs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['success' => true]);
?>
