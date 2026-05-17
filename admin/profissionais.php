<?php
/**
 * 👥 Gestão de Equipe e Profissionais
 * Loja - Dashboard Administrativo
 */

require_once dirname(__DIR__) . '/includes/db.php';
require_once 'auth_admin.php'; 
require_once dirname(__DIR__) . '/src/Models/AdminProfissionalModel.php';
require_once dirname(__DIR__) . '/src/Controllers/AdminProfissionalController.php';

use src\Models\AdminProfissionalModel;
use src\Controllers\AdminProfissionalController;

$model = new AdminProfissionalModel($pdo);
$controller = new AdminProfissionalController($model);

$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao) {
    $controller->processarAjax((string)$acao);
} else {
    $controller->exibir();
}
