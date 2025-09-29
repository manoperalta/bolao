<?php
// Iniciar sessão
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define("DB_USER", "root");
define("DB_PASS", "");
define('DB_NAME', 'bolao_system');

// Função para conectar ao banco
function conectarBanco() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch(PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}

// Função para calcular subtotais e totais
function calcularTotais($jogadas_cancha) {
    return array_sum($jogadas_cancha);
}

// Função para verificar se primeira jogada é 9 (para campo Exp)
function verificarExp($primeira_jogada) {
    return $primeira_jogada != 9;
}
?>

