<?php
/**
 * 📦 Entrypoint de Produtos Administrativos
 * Loja - Gestão Profissional de Acervo
 */

// 1. Requerer conexões e dependências
require_once dirname(__DIR__) . '/includes/db.php';
require_once 'auth_admin.php';
require_once dirname(__DIR__) . '/src/Models/AdminProdutoModel.php';
require_once dirname(__DIR__) . '/src/Controllers/AdminProdutoController.php';

use src\Models\AdminProdutoModel;
use src\Controllers\AdminProdutoController;

// 2. Inicializar Camadas MVC
$model = new AdminProdutoModel($pdo);
$controller = new AdminProdutoController($model);

// 3. Roteamento de Ações (AJAX vs Renderização de Tela)
$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao) {
    ob_start();
    header('Content-Type: application/json');
    $controller->processarAjax((string)$acao);
} else {
    // Carregamento de Interface (GET)
    $controller->exibir();
}
