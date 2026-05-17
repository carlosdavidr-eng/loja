<?php
/**
 * 🚪 Logout - Loja
 */

require_once 'includes/db.php';
require_once 'src/Models/AuthModel.php';
require_once 'src/Controllers/AuthController.php';

use src\Models\AuthModel;
use src\Controllers\AuthController;

$model = new AuthModel($pdo);
$controller = new AuthController($model);

$controller->logout();
