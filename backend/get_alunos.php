<?php
header('Content-Type: application/json; charset=UTF-8');
require_once 'db.php'; // contém $conn

try {
    $stmt = $conn->query("SELECT id, nome, ra FROM alunos ORDER BY nome ASC");
    $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($alunos, JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erro ao buscar alunos: ' . $e->getMessage()]);
}
?>
