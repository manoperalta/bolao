<?php
require_once '../includes/config.php';

// Iniciar a sessão se ainda não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    // Redirecionar para a página de login ou exibir uma mensagem de erro
    header('Location: ../auth/login.php');
    exit();
}

$loggedInUserId = $_SESSION['user_id'];

try {
    $pdo = conectarBanco();
    
    // Buscar todas as sessões com estatísticas para o usuário logado
    $stmt = $pdo->prepare("
        SELECT 
            s.id as sessao_id,
            j.nome as jogador,
            s.local_jogo,
            s.data_jogo,
            s.hora_jogo,
            es.ttt_acumulado,
            es.jogos_jogados,
            es.media_geral
        FROM sessoes s
        JOIN jogadores j ON s.jogador_id = j.id
        LEFT JOIN estatisticas_sessao es ON s.id = es.sessao_id
        WHERE j.user_id = ?
        ORDER BY s.data_jogo DESC, s.hora_jogo DESC
    ");
    $stmt->execute([$loggedInUserId]);
    $sessoes = $stmt->fetchAll();
    
    // Buscar jogos detalhados se uma sessão for selecionada
    $jogos_detalhados = [];
    $sessao_selecionada = null;
    if (isset($_GET['sessao_id'])) {
        $sessao_id = $_GET['sessao_id'];
        
        // Verificar se a sessão pertence ao usuário logado antes de buscar os detalhes
        $stmt = $pdo->prepare("
            SELECT s.id 
            FROM sessoes s
            JOIN jogadores j ON s.jogador_id = j.id
            WHERE s.id = ? AND j.user_id = ?
        ");
        $stmt->execute([$sessao_id, $loggedInUserId]);
        if (!$stmt->fetch()) {
            // Se a sessão não pertence ao usuário logado, redirecionar ou mostrar erro
            header('Location: resultados.php');
            exit();
        }

        $stmt = $pdo->prepare("
            SELECT 
                numero_jogo,
                exp_cancha1, exp_cancha2, exp_cancha3, exp_cancha4,
                cancha1_jog1, cancha1_jog2, cancha1_jog3, cancha1_jog4, cancha1_jog5,
                cancha2_jog1, cancha2_jog2, cancha2_jog3, cancha2_jog4, cancha2_jog5,
                cancha3_jog1, cancha3_jog2, cancha3_jog3, cancha3_jog4, cancha3_jog5,
                cancha4_jog1, cancha4_jog2, cancha4_jog3, cancha4_jog4, cancha4_jog5,
                subtotal_cancha1, subtotal_cancha2, subtotal_cancha3, subtotal_cancha4,
                total_canchas12, total_canchas34, tt_total,
                created_at
            FROM jogos 
            WHERE sessao_id = ? 
            ORDER BY numero_jogo
        ");
        $stmt->execute([$sessao_id]);
        $jogos_detalhados = $stmt->fetchAll();
        
        // Buscar informações da sessão
        $stmt = $pdo->prepare("
            SELECT s.*, j.nome as jogador_nome 
            FROM sessoes s 
            JOIN jogadores j ON s.jogador_id = j.id 
            WHERE s.id = ? AND j.user_id = ?
        ");
        $stmt->execute([$sessao_id, $loggedInUserId]);
        $sessao_selecionada = $stmt->fetch();
    }
    
} catch (Exception $e) {
    $erro = "Erro ao buscar dados: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - Sistema de Bolão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/gaming-theme.css">
</head>
<style>
    .results-table {
    width: 100%;
    border-collapse: collapse;
    background: ;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    color: #2c3e50;
}

.results-table th,
.results-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 2px solid #ffffffff;
}

.results-table th {
    background: #2c3e50;
    color: white;
    font-weight: bold;
}

.results-table tr:nth-child(even) {
    background: #ffffffff;
}

.results-table tr:hover {
    background: #a687fcff;
    color: #2c3e50;
}
/* Totais */
.totals-section {
    background: #e6f7ff; /* Azul muito claro */
    padding: 1.5rem;
    border-radius: 10px;
    margin-top: 2rem;
    border: 1px solid #b3e0ff;
}

.totals-section h3 {
    text-align: center;
    color: #0056b3;
    margin-bottom: 1.5rem;
    font-size: 1.8em;
}

.totals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    text-align: center;
}

.total-item {
    background: #ffffff;
    padding: 1.2rem;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.total-label {
    font-weight: bold;
    color: #2c3e50;
    font-size: 1.1em;
    margin-bottom: 5px;
}

.total-value {
    font-size: 1.5em;
    color: #d35400; /* Laranja para destaque */
    font-weight: bold;
}

</style>
<body>
    <header>
        <div class="particles" id="particles"></div>

    <div class="container-fluid">
        <div class="gaming-container">
            <!-- Gaming Header -->
            <div class="gaming-header">
                <h1><i class="bi bi-controller me-3"></i>GAMING BOLÃO</h1>
                <p><i class="bi bi-trophy-fill me-2"></i>Sistema Profissional de Registro de Jogadas</p>
            </div>
        </div>
    </header>

    <div class="container mt-4">
        <div class="navigation" style="padding: 10px; display: flex; gap: 10px;">
            <a href="index.php" class="gaming-btn gaming-btn-success">Novo Jogo</a>
            <a href="../dashboard.php" class="gaming-btn gaming-btn-success">Dashboard</a>
            <?php if (isset($_GET['sessao_id'])): ?>
                <a href="resultados_user.php" class="gaming-btn gaming-btn-success">Voltar</a>
            <?php endif; ?>
        </div>

        <?php if (isset($erro)): ?>
            <div class="alert alert-error"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if (!isset($_GET['sessao_id'])): ?>
            <!-- Lista de Sessões -->
            <div class="form-container">
                <h2>Sessões de Jogo</h2>
                <?php if (empty($sessoes)): ?>
                    <p>Nenhuma sessão encontrada. <a href="index.php">Registre o primeiro jogo!</a></p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="results-table table table-dark table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Jogador</th>
                                <th>Local</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th>Jogos</th>
                                <th>TTT Total</th>
                                <th>Média</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessoes as $sessao): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($sessao['jogador']); ?></td>
                                    <td><?php echo htmlspecialchars($sessao['local_jogo']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($sessao['data_jogo'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($sessao['hora_jogo'])); ?></td>
                                    <td><?php echo $sessao['jogos_jogados'] ?: 0; ?></td>
                                    <td><?php echo $sessao['ttt_acumulado'] ?: 0; ?></td>
                                    <td><?php echo number_format($sessao['media_geral'] ?: 0, 2); ?></td>
                                    <td>
                                        <a href="?sessao_id=<?php echo $sessao['sessao_id']; ?>" class="gaming-btn gaming-btn-success">Ver</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- Detalhes da Sessão -->
            <?php if ($sessao_selecionada): ?>
                <div class="form-container">
                    <h2>Detalhes da Sessão</h2>
                    <div class="totals-grid">
                        <div class="total-item">
                            <div class="total-label">Jogador</div>
                            <div class="total-value"><?php echo htmlspecialchars($sessao_selecionada['jogador_nome']); ?></div>
                        </div>
                        <div class="total-item">
                            <div class="total-label">Local</div>
                            <div class="total-value"><?php echo htmlspecialchars($sessao_selecionada['local_jogo']); ?></div>
                        </div>
                        <div class="total-item">
                            <div class="total-label">Data/Hora</div>
                            <div class="total-value">
                                <?php echo date('d/m/Y H:i', strtotime($sessao_selecionada['data_jogo'] . ' ' . $sessao_selecionada['hora_jogo'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Jogos Detalhados -->
            <div class="form-container">
                <h2>Jogos da Sessão</h2>
                <?php if (empty($jogos_detalhados)): ?>
                    <p>Nenhum jogo encontrado para esta sessão.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="results-table table table-dark table-striped table-hover">
                            <thead>
                                <tr>
                                    <th rowspan="2">Jogo</th>
                                    <th colspan="6">CANCHA 1</th>
                                    <th colspan="6">CANCHA 2</th>
                                    <th colspan="6">CANCHA 3</th>
                                    <th colspan="6">CANCHA 4</th>
                                    <th rowspan="2">TT</th>
                                    <th rowspan="2">Data/Hora</th>
                                </tr>
                                <tr>
                                    <th>Exp</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th>
                                    <th>Exp</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th>
                                    <th>Exp</th><th>11</th><th>12</th><th>13</th><th>14</th><th>15</th>
                                    <th>Exp</th><th>16</th><th>17</th><th>18</th><th>19</th><th>20</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $ttt_acumulado = 0;
                                foreach ($jogos_detalhados as $jogo): 
                                    $ttt_acumulado += $jogo['tt_total'];
                                ?>
                                    <tr>
                                        <td><strong><?php echo $jogo['numero_jogo']; ?></strong></td>
                                        
                                        <!-- Cancha 1 -->
                                        <td style="background-color: #fff3cd;"><?php echo $jogo['exp_cancha1'] ?: '-'; ?></td>
                                        <td><?php echo $jogo['cancha1_jog1']; ?></td>
                                        <td><?php echo $jogo['cancha1_jog2']; ?></td>
                                        <td><?php echo $jogo['cancha1_jog3']; ?></td>
                                        <td><?php echo $jogo['cancha1_jog4']; ?></td>
                                        <td><?php echo $jogo['cancha1_jog5']; ?></td>
                                        
                                        <!-- Cancha 2 -->
                                        <td style="background-color: #fff3cd;"><?php echo $jogo['exp_cancha2'] ?: '-'; ?></td>
                                        <td><?php echo $jogo['cancha2_jog1']; ?></td>
                                        <td><?php echo $jogo['cancha2_jog2']; ?></td>
                                        <td><?php echo $jogo['cancha2_jog3']; ?></td>
                                        <td><?php echo $jogo['cancha2_jog4']; ?></td>
                                        <td><?php echo $jogo['cancha2_jog5']; ?></td>
                                        
                                        <!-- Cancha 3 -->
                                        <td style="background-color: #fff3cd;"><?php echo $jogo['exp_cancha3'] ?: '-'; ?></td>
                                        <td><?php echo $jogo['cancha3_jog1']; ?></td>
                                        <td><?php echo $jogo['cancha3_jog2']; ?></td>
                                        <td><?php echo $jogo['cancha3_jog3']; ?></td>
                                        <td><?php echo $jogo['cancha3_jog4']; ?></td>
                                        <td><?php echo $jogo['cancha3_jog5']; ?></td>
                                        
                                        <!-- Cancha 4 -->
                                        <td style="background-color: #fff3cd;"><?php echo $jogo['exp_cancha4'] ?: '-'; ?></td>
                                        <td><?php echo $jogo['cancha4_jog1']; ?></td>
                                        <td><?php echo $jogo['cancha4_jog2']; ?></td>
                                        <td><?php echo $jogo['cancha4_jog3']; ?></td>
                                        <td><?php echo $jogo['cancha4_jog4']; ?></td>
                                        <td><?php echo $jogo['cancha4_jog5']; ?></td>
                                        
                                        <td><strong><?php echo $jogo['tt_total']; ?></strong></td>
                                        <td><?php echo date('d/m H:i', strtotime($jogo['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr style="background-color: #e8f5e8; font-weight: bold;">
                                    <td colspan="25">TTT (Total Acumulado)</td>
                                    <td><?php echo $ttt_acumulado; ?></td>
                                    <td>Média: <?php echo number_format($ttt_acumulado / count($jogos_detalhados), 2); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Resumo por Cancha -->
                    <div class="totals-section" style="margin-top: 2rem;">
                        <h3>Resumo por Cancha</h3>
                        <div class="table-responsive">
                            <table class="results-table table table-dark table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Jogo</th>
                                    <th>Subtotal C1</th>
                                    <th>Subtotal C2</th>
                                    <th>Total C1+C2</th>
                                    <th>Subtotal C3</th>
                                    <th>Subtotal C4</th>
                                    <th>Total C3+C4</th>
                                    <th>TT</th>
                                    <th>TTT Acum.</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $ttt_running = 0;
                                foreach ($jogos_detalhados as $jogo): 
                                    $ttt_running += $jogo['tt_total'];
                                ?>
                                    <tr>
                                        <td><?php echo $jogo['numero_jogo']; ?></td>
                                        <td><?php echo $jogo['subtotal_cancha1']; ?></td>
                                        <td><?php echo $jogo['subtotal_cancha2']; ?></td>
                                        <td><?php echo $jogo['total_canchas12']; ?></td>
                                        <td><?php echo $jogo['subtotal_cancha3']; ?></td>
                                        <td><?php echo $jogo['subtotal_cancha4']; ?></td>
                                        <td><?php echo $jogo['total_canchas34']; ?></td>
                                        <td><strong><?php echo $jogo['tt_total']; ?></strong></td>
                                        <td><strong><?php echo $ttt_running; ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
