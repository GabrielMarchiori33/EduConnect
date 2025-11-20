<?php
header('Content-Type: application/json');

// Carregar config e função de email
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/send_email.php';

$file = __DIR__ . '/comunicados.json';

// Criar arquivo JSON se não existir
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['titulo'] ?? '';
    $data = $_POST['data'] ?? '';
    $imagem = $_FILES['imagem'] ?? null;

    if (!$titulo || !$data || !$imagem) {
        echo json_encode(['status' => 'error', 'message' => 'Preencha todos os campos.']);
        exit;
    }

    // Diretório de uploads
    $uploadDir = __DIR__ . '/uploads/';
    $relativePath = 'backend/uploads/';

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = pathinfo($imagem['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('comunicado_') . '.' . $ext;
    $uploadPath = $uploadDir . $fileName;

    if (move_uploaded_file($imagem['tmp_name'], $uploadPath)) {

        $comunicados = json_decode(file_get_contents($file), true);

        // 🔥 Criar ID único baseado no timestamp
        $id = time();

        // Registrar novo comunicado
        $entry = [
            'id' => $id,
            'titulo' => $titulo,
            'data' => $data,
            'imagem' => $relativePath . $fileName
        ];

        $comunicados[] = $entry;

        file_put_contents(
            $file,
            json_encode($comunicados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        // Enviar email
        enviarEmailComunicado($titulo, $data, $entry['imagem']);

        echo json_encode(['status' => 'success', 'message' => 'Comunicado salvo com sucesso!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erro ao enviar imagem.']);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Método inválido.']);
}
