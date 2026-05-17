<?php
/**
 * Roteador AJAX para chamadas do CRUD de Agendamentos.
 */
require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__) . '/auth_admin.php'; // 🛡️ Proteção de sessão

require_once dirname(__DIR__, 2) . '/src/Models/AdminAgendamentoModel.php';
require_once dirname(__DIR__, 2) . '/src/Controllers/AdminAgendamentoController.php';

use src\Models\AdminAgendamentoModel;
use src\Controllers\AdminAgendamentoController;

$model = new AdminAgendamentoModel($pdo);
$controller = new AdminAgendamentoController($model);

ob_start();
header('Content-Type: application/json');

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
if (empty($acao)) {
    ob_clean();
    echo json_encode(['sucesso' => false, 'erro' => 'Nenhuma ação solicitada']);
    exit;
}

$controller->processarAjax($acao);
ob_end_flush();
