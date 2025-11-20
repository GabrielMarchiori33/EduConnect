<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['nome'])) {
    echo json_encode([
        'success' => true,
        'nome' => $_SESSION['nome']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'nome' => null
    ]);
}
?>