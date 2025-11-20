<?php
header('Content-Type: application/json; charset=UTF-8');

$data = json_decode(file_get_contents('php://input'), true);
$question = trim($data['question'] ?? '');
$answer = trim($data['answer'] ?? '');

if (!$question || !$answer) {
    echo json_encode(['success' => false, 'message' => 'Campos obrigatórios.']);
    exit;
}

$file = __DIR__ . '/faq.json';
$faqs = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$faqs[] = ['question' => $question, 'answer' => $answer];
file_put_contents($file, json_encode($faqs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['success' => true]);
?>
