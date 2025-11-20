<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Método inválido.";
    exit;
}

$nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_SPECIAL_CHARS);

if (empty($nome) || empty($email) || empty($senha)) {
    echo "Por favor, preencha todos os campos!";
    exit;
}

try {
    // Verifica se o email já está cadastrado
    $checkUsuario = $conn->prepare("SELECT 1 FROM usuario WHERE email = :email LIMIT 1");
    $checkUsuario->execute([':email' => $email]);

    if ($checkUsuario->rowCount() > 0) {
        echo "Já existe um usuário cadastrado com esse email.";
        exit;
    }

    // Cria o hash da senha
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere o novo usuário
    $insert = $conn->prepare("
        INSERT INTO usuario (nome, email, senha, is_admin)
        VALUES (:nome, :email, :senha, 0)
    ");
    $insert->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senhaHash
    ]);

    // Redireciona em caso de sucesso
    header("Location: ../index.html?cadastro=sucesso");
    exit;

} catch (PDOException $e) {
    echo "Erro ao cadastrar: " . $e->getMessage();
    exit;
}
?>
