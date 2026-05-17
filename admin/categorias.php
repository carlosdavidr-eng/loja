<?php
/**
 * 📦 Entrypoint de Categorias Administrativas
 * Loja
 */

require_once dirname(__DIR__) . '/includes/db.php';
require_once 'auth_admin.php';
require_once dirname(__DIR__) . '/src/Models/AdminCategoriaModel.php';
require_once dirname(__DIR__) . '/src/Controllers/AdminCategoriaController.php';

use src\Models\AdminCategoriaModel;
use src\Controllers\AdminCategoriaController;

$model = new AdminCategoriaModel($pdo);
$controller = new AdminCategoriaController($model);

$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao) {
    ob_start();
    header('Content-Type: application/json');
    $controller->processarAjax((string)$acao);
} else {
    // Carregamento de Interface (GET)
    $controller->exibir();
}
