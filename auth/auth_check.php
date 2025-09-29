<?php
// auth_check.php
session_start();

// Se o usuário já estiver logado, redireciona para o dashboard
if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
    header("Location: /dashboard.php");
    exit();
}

// Caso não esteja logado, redireciona para a tela de login
header("Location: auth/login.php");
exit();
?>
