<?php
/**
 * 🏥 Entrypoint de Tratamentos Administrativos
 * Loja - Gestão Profissional de Serviços
 */

// 1. Requerer conexões e dependências
require_once dirname(__DIR__) . '/includes/db.php';
require_once 'auth_admin.php'; // Proteção de sessão
require_once dirname(__DIR__) . '/src/Models/AdminTratamentoModel.php';
require_once dirname(__DIR__) . '/src/Controllers/AdminTratamentoController.php';

use src\Models\AdminTratamentoModel;
use src\Controllers\AdminTratamentoController;

// 2. Inicializar Camadas MVC
$model = new AdminTratamentoModel($pdo);
$controller = new AdminTratamentoController($model);

// 3. Roteamento de Ações
$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao) {
    // Blindagem de Saída (Output Buffering) para AJAX
    ob_start();
    header('Content-Type: application/json');
    $controller->processarAjax((string)$acao);
    ob_end_flush();
} else {
    // Carregamento da Interface HTML (View)
    $controller->exibir();
}
