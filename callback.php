<?php
/**
 * 🔗 Google Callback - Loja
 */

require_once 'includes/db.php';
require_once 'src/Models/AuthModel.php';
require_once 'src/Controllers/AuthController.php';

use src\Models\AuthModel;
use src\Controllers\AuthController;

$code = $_GET['code'] ?? null;

if (!$code) {
    header("Location: login.php?erro=" . urlencode("Acesso negado pelo Google."));
    exit;
}

$model = new AuthModel($pdo);
$controller = new AuthController($model);

$controller->callbackGoogle($code);
