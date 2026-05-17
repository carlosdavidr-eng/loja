<?php
/**
 * Entrypoint do Dashboard Administrativo
 * Skill: Arquitetura e Segurança (MVC)
 */
require_once '../includes/auto_install.php'; // 🛡️ Guard: banco migrado?
require_once '../includes/db.php';
require_once 'auth_admin.php';

// Carregar as dependências MVC
require_once '../src/Models/AdminDashboardModel.php';
require_once '../src/Controllers/AdminDashboardController.php';

use src\Models\AdminDashboardModel;
use src\Controllers\AdminDashboardController;

// Instanciar o fluxo (DIP - Dependency Inversion Principle)
$model = new AdminDashboardModel($pdo);
$controller = new AdminDashboardController($model);

// O processamento pesado e o carregamento do Dashboard ocorrem aqui.
$controller->exibir();
