<?php
header('Content-Type: application/json; charset=UTF-8');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php'; // cria $conn

// 🔹 Antes de qualquer inserção, verifica se a tabela está vazia e reseta o AUTO_INCREMENT
try {
    $check = $conn->query("SELECT COUNT(*) AS total FROM alunos");
    $total = $check->fetch(PDO::FETCH_ASSOC)['total'];

    if ($total == 0) {
        $conn->exec("ALTER TABLE alunos AUTO_INCREMENT = 1");
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao verificar tabela: ' . $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método inválido']);
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$ra = trim($_POST['ra'] ?? '');

if ($nome === '' || $ra === '') {
    echo json_encode(['success' => false, 'message' => 'Preencha todos os campos.']);
    exit;
}

if (!preg_match('/^\d{5}$/', $ra)) {
    echo json_encode(['success' => false, 'message' => 'O RA deve ter 5 números.']);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO alunos (nome, ra) VALUES (:nome, :ra)");
    $stmt->execute([':nome' => $nome, ':ra' => $ra]);
    echo json_encode(['success' => true, 'message' => 'Aluno adicionado com sucesso.']);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        echo json_encode(['success' => false, 'message' => 'Este RA já está cadastrado.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()]);
    }
}
?>
