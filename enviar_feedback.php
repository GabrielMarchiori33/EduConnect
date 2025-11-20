<?php
// enviar_feedback.php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuário não autenticado.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

require 'conexao.php';

$username = $_SESSION['username'];
$titulo = trim($_POST['titulo'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');
$estrelas = intval($_POST['estrelas'] ?? 0);

if ($titulo === '' || $mensagem === '' || $estrelas < 1 || $estrelas > 5) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Dados inválidos.']);
    exit;
}

$sql = "INSERT INTO feedbacks (username, titulo, mensagem, estrelas, status) VALUES (?, ?, ?, ?, 'pendente')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $username, $titulo, $mensagem, $estrelas);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Feedback enviado e aguardando aprovação.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar feedback.']);
}

$stmt->close();
$conn->close();
