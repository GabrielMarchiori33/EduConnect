<?php
// login_test.php - apenas para testar
session_start();
// troque os valores conforme quiser
$_SESSION['username'] = 'Mario';        // usuário comum
// Para testar como admin:
$_SESSION['username'] = 'Admin';
$_SESSION['is_admin'] = true;
echo "Sessão criada. <a href='feed.php'>Ir para feed</a> | <a href='feedadm.php'>Ir para feedadm</a>";

session_start();
$_SESSION['username'] = 'Administrador';
$_SESSION['is_admin'] = true;
header("Location: feedadm.php");
