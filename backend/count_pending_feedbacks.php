<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/db.php'; // conexão PDO ($conn)

try {
    // Conta feedbacks cujo status = 'pendente'
    $sql = "SELECT COUNT(*) AS pendentes FROM feedbacks WHERE status = 'pendente'";
    $stmt = $conn->query($sql);
    $count = (int) $stmt->fetchColumn();

    echo json_encode([
        'success' => true,
        'pendentes' => $count
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Erro ao contar feedbacks pendentes: ' . $e->getMessage()
    ]);
}
?>
