<?php
$host = 'localhost';
$dbname = 'asn';
$user = 'root'; // Altere se seu usuário for diferente
$password = ''; // Altere se sua senha do MySQL for diferente

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    // Habilita mensagens de erro
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>
