<?php
header('Content-Type: application/json; charset=UTF-8');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método inválido.']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID inválido.']);
    exit;
}

try {
    // 1) Buscar dados do aluno antes de excluir
    $stmtSelect = $conn->prepare("SELECT nome, ra FROM alunos WHERE id = :id");
    $stmtSelect->execute([':id' => $id]);
    $aluno = $stmtSelect->fetch(PDO::FETCH_ASSOC);

    if (!$aluno) {
        echo json_encode(['success' => false, 'message' => 'Aluno não encontrado.']);
        exit;
    }

    $ra = $aluno['ra'];
    $nome = $aluno['nome'];

    // 2) Excluir aluno da tabela alunos
    $stmtDeleteAluno = $conn->prepare("DELETE FROM alunos WHERE id = :id");
    $stmtDeleteAluno->execute([':id' => $id]);

    if ($stmtDeleteAluno->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'Falha ao excluir aluno (aconteceu algo inesperado).']);
        exit;
    }

    // 3) Detectar se a tabela 'usuario' tem coluna 'ra'
    $hasRaColumn = false;
    $schemaCheck = $conn->prepare("
        SELECT COUNT(*) as cnt
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = :db AND TABLE_NAME = 'usuario' AND COLUMN_NAME = 'ra'
    ");
    // Pegando nome do DB a partir da DSN ou usando uma variável (db.php define $dbname)
    $dbName = isset($dbname) ? $dbname : (isset($conn) ? $conn->query('select database()')->fetchColumn() : null);
    $schemaCheck->execute([':db' => $dbName]);
    $row = $schemaCheck->fetch(PDO::FETCH_ASSOC);
    if ($row && intval($row['cnt']) > 0) $hasRaColumn = true;

    // 4) Excluir usuário conforme esquema disponível
    if ($hasRaColumn) {
        $stmtDeleteUser = $conn->prepare("DELETE FROM usuario WHERE ra = :ra");
        $stmtDeleteUser->execute([':ra' => $ra]);
        $deletedUsers = $stmtDeleteUser->rowCount();
    } else {
        // tenta excluir por id (caso você tenha usado id = ra em cadastros antigos) e/ou por nome
        $stmtDeleteUser = $conn->prepare("DELETE FROM usuario WHERE id = :ra_int OR nome = :nome");
        // Alguns sistemas usam id numérico, vamos passar o RA como int para tentar casar
        $stmtDeleteUser->execute([':ra_int' => $ra, ':nome' => $nome]);
        $deletedUsers = $stmtDeleteUser->rowCount();
    }

    echo json_encode([
        'success' => true,
        'message' => 'Aluno excluído e usuário(s) relacionados removidos (se existentes).',
        'deleted_users' => $deletedUsers
    ]);
    exit;

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao excluir aluno: ' . $e->getMessage()]);
    exit;
}
