<?php
/**
 * 🖼️ Biblioteca de Elite - Roteador Administrativo
 */
require_once __DIR__ . '/../includes/db.php';
require_once 'auth_admin.php'; // 🛡️ Proteção de sessão

require_once __DIR__ . '/../src/Models/AdminMediaModel.php';
require_once __DIR__ . '/../src/Controllers/AdminMediaController.php';

use src\Models\AdminMediaModel;
use src\Controllers\AdminMediaController;

$model = new AdminMediaModel();
$controller = new AdminMediaController($model);

// Roteamento simples de ações
$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';

if ($acao === 'excluir') {
    $controller->ajaxExcluir();
} else {
    $controller->exibir();
}
