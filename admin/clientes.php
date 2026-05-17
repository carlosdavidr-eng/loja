<?php
/**
 * 📦 Entrypoint de Gestão de Clientes - Administrativo
 * Loja
 */

require_once dirname(__DIR__) . '/includes/db.php';
require_once 'auth_admin.php';
require_once dirname(__DIR__) . '/src/Models/AdminClienteModel.php';
require_once dirname(__DIR__) . '/src/Controllers/AdminClienteController.php';

use src\Models\AdminClienteModel;
use src\Controllers\AdminClienteController;

$model = new AdminClienteModel($pdo);
$controller = new AdminClienteController($model);

$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao) {
    $controller->processarAjax((string)$acao);
} else {
    $controller->exibir();
}
