<?php
header('Content-Type: application/json');
require 'db.php'; // Conexão com o banco

try {
    // Consulta total de feedbacks aprovados
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total_feedbacks, AVG(estrelas) AS media_estrelas 
        FROM feedbacks 
        WHERE status = 'aprovado'
    ");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $total = intval($result['total_feedbacks']);
    $media = $result['media_estrelas'] !== null ? round(floatval($result['media_estrelas']), 1) : 0;

    echo json_encode([
        'success' => true,
        'total_feedbacks' => $total,
        'media_estrelas' => $media
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
