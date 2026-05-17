<?php
/**
 * 🔐 Entrypoint de Gestão de Usuários Administradores
 * Loja
 */

require_once dirname(__DIR__) . '/includes/db.php';
require_once 'auth_admin.php';
require_once dirname(__DIR__) . '/src/Models/AdminUserModel.php';
require_once dirname(__DIR__) . '/src/Controllers/AdminUserController.php';

use src\Models\AdminUserModel;
use src\Controllers\AdminUserController;

$model = new AdminUserModel($pdo);
$controller = new AdminUserController($model);

$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao) {
    $controller->processarAjax((string)$acao);
} else {
    $controller->exibir();
}
