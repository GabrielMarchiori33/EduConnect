<?php
require_once 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Captura e limpa os dados do formulário
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Verifica se os campos foram preenchidos
    if (!empty($nome) && !empty($senha)) {
        try {
            // Busca o usuário pelo nome
            $stmt = $conn->prepare("SELECT id, nome, senha, is_admin FROM usuario WHERE nome = :nome LIMIT 1");
            $stmt->bindParam(':nome', $nome);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Verifica a senha
                if (password_verify($senha, $user['senha'])) {
                    // Cria sessão segura
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['nome'];
                    $_SESSION['is_admin'] = $user['is_admin'];

                    // Redireciona conforme o tipo de conta
                    if ((int)$user['is_admin'] === 1) {
                        header("Location: ../inicioadm.php");
                    } else {
                        header("Location: ../inicio.php");
                    }
                    exit;
                } else {
                    header("Location: ../index.html?login=erro_senha");
                    exit;
                }
            } else {
                header("Location: ../index.html?login=erro_usuario");
                exit;
            }
        } catch (PDOException $e) {
            // Evita mostrar erros sensíveis diretamente
            error_log("Erro no login: " . $e->getMessage());
            header("Location: ../index.html?login=erro_interno");
            exit;
        }
    } else {
        // Caso campos estejam vazios
        header("Location: ../index.html?login=erro_campos");
        exit;
    }
} else {
    echo "Método de requisição inválido.";
}
?>
