<?php
/**
 * 🔑 Esqueceu Senha - Loja
 */
// Garantir que nenhum output prévio corrompa a resposta JSON em POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ob_start();
}

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/src/Models/AuthModel.php';
require_once __DIR__ . '/src/Controllers/AuthController.php';

use src\Models\AuthModel;
use src\Controllers\AuthController;

$model = new AuthModel($pdo);
$controller = new AuthController($model, $pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ob_clean(); // Limpar qualquer output gerado pelos requires
    $controller->processarPedidoRecuperacao();
} else {
    $controller->exibirEsqueceuSenha();
}
