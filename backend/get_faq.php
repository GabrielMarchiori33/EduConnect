<?php
header('Content-Type: application/json; charset=UTF-8');
$file = __DIR__ . '/faq.json';

if (!file_exists($file)) {
    echo json_encode([]);
    exit;
}

echo file_get_contents($file);
?>
