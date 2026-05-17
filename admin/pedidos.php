<?php
/**
 * 🛒 Entrypoint de Pedidos Administrativo
 * Loja - MVC Implementation
 */
require_once '../includes/db.php';
require_once 'auth_admin.php';

require_once '../src/Models/AdminPedidoModel.php';
require_once '../src/Controllers/AdminPedidoController.php';

use src\Models\AdminPedidoModel;
use src\Controllers\AdminPedidoController;

$model = new AdminPedidoModel($pdo);
$controller = new AdminPedidoController($model);

// Roteamento Ajax vs Renderização
$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao) {
    $controller->processarAjax((string)$acao);
} else {
    $controller->exibir();
}
