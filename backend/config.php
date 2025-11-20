<?php
// NÃO comitar este arquivo em repositórios públicos

// 1. Carregar arquivo .env (se existir)
$envPath = __DIR__ . '/../.env';
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
    foreach ($env as $key => $value) {
        putenv("$key=$value");
        $_ENV[$key] = $value;
    }
}

// 2. Carregar as chaves a partir do .env
define('BREVO_API_KEY', getenv('BREVO_API_KEY'));
define('BREVO_SENDER_EMAIL', getenv('BREVO_SENDER_EMAIL'));
define('BREVO_SENDER_NAME', getenv('BREVO_SENDER_NAME'));