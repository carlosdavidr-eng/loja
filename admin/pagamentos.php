<?php
/**
 * 💳 Loja - Gestão de Formas de Pagamento
 * Arquitetura MVC Adaptada / Blindagem de Saída
 */

require_once '../includes/db.php';
require_once 'auth_admin.php';
ob_start();
require_once '../src/Models/AdminPagamentoModel.php';
require_once '../src/Controllers/AdminPagamentoController.php';

use src\Controllers\AdminPagamentoController;

$controller = new AdminPagamentoController($pdo);
$acao = $_GET['acao'] ?? null;

// 2. Roteamento de API (AJAX)
if ($acao) {
    try {
        $controller->gerenciarAcao($acao);
    } catch (Exception $e) {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
    }
    exit;
}

// 3. Renderização da View (Página Normal)
$page_title = "Formas de Pagamento";
include '../src/Views/admin/pagamentos_view.php';
ob_end_flush();
