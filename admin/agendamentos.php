<?php
/**
 * Entrypoint de Agendamentos Administrativo
 * View / Renderização Inicial
 */
require_once '../includes/db.php';
require_once 'auth_admin.php';

require_once '../src/Models/AdminAgendamentoModel.php';
require_once '../src/Controllers/AdminAgendamentoController.php';

use src\Models\AdminAgendamentoModel;
use src\Controllers\AdminAgendamentoController;

$model = new AdminAgendamentoModel($pdo);
$controller = new AdminAgendamentoController($model);

// Roteamento Ajax vs Renderização
$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;
$view = $_GET['view'] ?? 'lista';

if ($acao) {
    $controller->processarAjax((string)$acao);
} else {
    if ($view === 'grade') {
        $controller->exibirGrade();
    } else {
        $controller->exibir();
    }
}
