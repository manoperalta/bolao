<?php
require_once 'includes/config.php';

// Verifica autenticação
require_once 'auth/auth_check.php'; 



// Verificar se assinatura está ativa (permitir acesso gratuito temporário)
$pdo = conectarBanco();
$stmt = $pdo->prepare("SELECT subscription_status FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Permitir acesso gratuito ou com assinatura ativa
$acesso_liberado = true; // Para teste, liberar acesso
if (!$user) {
    header('Location: index.php');
    exit;
}
?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JavaScript Original (mantido intacto) -->
    <script src="bolao.js"></script>
</body>
</html>

