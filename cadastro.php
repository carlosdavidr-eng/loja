<?php
/**
 * 🔐 Entrypoint de Cadastro - Loja
 */

require_once 'includes/db.php';
require_once 'src/Models/AuthModel.php';
require_once 'src/Controllers/AuthController.php';

use src\Models\AuthModel;
use src\Controllers\AuthController;

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_level'] === 'admin') { header('Location: admin/index.php'); }
    else { header('Location: painel-cliente.php'); }
    exit;
}

$model = new AuthModel($pdo);
$controller = new AuthController($model);

$acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

if ($acao === 'cadastrar') {
    $controller->cadastrarTradicional();
} elseif ($acao === 'google') {
    $controller->loginGoogle();
} else {
    $controller->exibirCadastro();
}