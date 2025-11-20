<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php';

function enviarEmailComunicado($titulo, $data, $imagemUrl) {
    global $conn;

    // Buscar todos os e-mails dos usuários
    $stmt = $conn->query("SELECT email FROM usuario");
    $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($emails)) {
        return false;
    }

    $url = "https://api.brevo.com/v3/smtp/email";

    $payload = [
        "sender" => [
            "name"  => BREVO_SENDER_NAME,
            "email" => BREVO_SENDER_EMAIL
        ],
        "to" => array_map(fn($e) => ["email" => $e], $emails),
        "subject" => "Novo Comunicado – $titulo",
        "htmlContent" => "
            <h2>Novo Comunicado Publicado</h2>
            <p><b>Título:</b> $titulo</p>
            <p><b>Data:</b> $data</p>
            <br><br>
            <p>Para mais detalhes, acesse o site.</p>
        "
    ];

    $headers = [
        "accept: application/json",
        "api-key: " . BREVO_API_KEY,
        "content-type: application/json"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return true;
}
