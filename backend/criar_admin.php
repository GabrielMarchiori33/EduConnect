<?php
require_once 'db.php';

try {
    // Dados do administrador padrão
    $nome = "Admin";
    $email = "admin@gmail.com"; // altere se quiser
    $senha = "@Admin123";     // altere e troque depois!
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Verifica se já existe um admin com esse email
    $check = $conn->prepare("SELECT 1 FROM usuario WHERE email = :email");
    $check->execute([':email' => $email]);

    if ($check->rowCount() > 0) {
        echo "⚠️ Já existe um administrador com o email: $email";
        exit;
    }

    // Insere o administrador
    $insert = $conn->prepare("
        INSERT INTO usuario (nome, email, senha, is_admin)
        VALUES (:nome, :email, :senha, 1)
    ");
    $insert->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senhaHash
    ]);

    echo "✅ Administrador criado com sucesso!";
    echo "<br>Email: $email";
    echo "<br>Senha: $senha";

} catch (PDOException $e) {
    echo "Erro ao criar administrador: " . $e->getMessage();
}
?>
