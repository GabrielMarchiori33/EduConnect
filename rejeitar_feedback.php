<?php
session_start();

// Verifica apenas se o usuário está logado
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit;
}

require 'conexao.php';

// Obtém o ID do feedback
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: feedadm.php");
    exit;
}

// Atualiza o status para "rejeitado"
$sql = "UPDATE feedbacks SET status='rejeitado' WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

$conn->close();

// Redireciona de volta para a página de feedbacks
header("Location: feedadm.php");
exit;
?>
