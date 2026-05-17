<?php
/**
 * Roteador (Endpoint de API Local) para chamadas AJAX do Dashboard Admin.
 * Baseado no skill dashboard-admin que solicita chamadas para "controllers/DashboardController.php".
 */
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__) . '/auth_admin.php'; // 🛡️ Proteção de sessão

// Implementando autoloader simples ou requires directos para o padrão do projeto
require_once dirname(__DIR__, 2) . '/src/Models/AdminDashboardModel.php';
require_once dirname(__DIR__, 2) . '/src/Controllers/AdminDashboardController.php';

use src\Models\AdminDashboardModel;
use src\Controllers\AdminDashboardController;

$model = new AdminDashboardModel($pdo);
$controller = new AdminDashboardController($model);

// Receber a requisição POST (skill de segurança)
$acao = $_POST['acao'] ?? '';

if ($acao === 'carregar_estatisticas') {
    // Controller lida com JSON response e exit internamente
    $controller->carregarEstatisticasAjax();
} else {
    header('Content-Type: application/json');
    echo json_encode(['sucesso' => false, 'erro' => 'Ação não permitida']);
    exit;
}
