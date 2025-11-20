<?php
require_once 'db.php';

try {
    $stmt = $conn->query("SELECT COUNT(*) AS total FROM usuario");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'total' => $result['total']
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao contar usuários: ' . $e->getMessage()
    ]);
}
?>
