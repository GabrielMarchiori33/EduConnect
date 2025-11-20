<?php
header('Content-Type: application/json');

// Ler JSON enviado via fetch (php://input)
$data = json_decode(file_get_contents('php://input'), true);

// Verificar ID
if (!isset($data['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID não fornecido']);
    exit;
}

$id = intval($data['id']);

$file = __DIR__ . '/comunicados.json';

// Verifica se o arquivo existe
if (!file_exists($file)) {
    echo json_encode(['status' => 'error', 'message' => 'Arquivo não encontrado']);
    exit;
}

$comunicados = json_decode(file_get_contents($file), true);
if (!$comunicados) $comunicados = [];

$indexToRemove = null;

// Encontrar o comunicado pelo ID
foreach ($comunicados as $index => $c) {

    if (intval($c['id']) === $id) {
        $indexToRemove = $index;

        // 🔥 Deletar imagem corretamente
        if (!empty($c['imagem'])) {

            // A imagem no JSON vem assim:
            // backend/uploads/comunicado_xyz.jpg
            // Então precisamos pegar apenas o nome do arquivo:
            $fileName = basename($c['imagem']);

            // Caminho real da imagem no servidor:
            $imagemPath = __DIR__ . '/uploads/' . $fileName;

            if (file_exists($imagemPath)) {
                unlink($imagemPath);
            }
        }

        break;
    }
}

// Se encontrou, remover
if ($indexToRemove !== null) {

    array_splice($comunicados, $indexToRemove, 1);

    file_put_contents(
        $file,
        json_encode($comunicados, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );

    echo json_encode(['status' => 'success']);

} else {

    echo json_encode(['status' => 'error', 'message' => 'Comunicado não encontrado']);
}
