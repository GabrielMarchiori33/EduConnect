<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chave = $_POST['chave'] ?? '';
    $texto_novo = $_POST['texto_novo'] ?? '';

    if (empty($chave) || empty($texto_novo)) {
        header("Location: ../welcomeadm.php?erro=Campos+obrigatórios+não+preenchidos");
        exit;
    }

    try {
        $stmt = $conn->prepare("UPDATE conteudo_welcome SET texto = :texto WHERE chave = :chave");
        $stmt->bindParam(':texto', $texto_novo);
        $stmt->bindParam(':chave', $chave);
        $stmt->execute();

        header("Location: ../welcomeadm.php?sucesso=Texto+atualizado+com+sucesso!");
        exit;
    } catch (PDOException $e) {
        header("Location: ../welcomeadm.php?erro=" . urlencode("Erro ao salvar: " . $e->getMessage()));
        exit;
    }
}
?>
