<?php
/**
 * 🔒 Recuperar Senha - Loja
 * Ponto de entrada para redefinição final.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/src/Models/AuthModel.php';
require_once __DIR__ . '/src/Controllers/AuthController.php';

use src\Models\AuthModel;
use src\Controllers\AuthController;

$model = new AuthModel($pdo);
$controller = new AuthController($model);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->processarResetSenha();
} else {
    $token = $_GET['token'] ?? '';
    $controller->exibirRecuperarSenha($token);
}
