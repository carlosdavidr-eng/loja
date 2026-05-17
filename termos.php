<?php
/**
 * 🌿 Loja - Ponto de Entrada: Termos de Uso
 * Arquitetura MVC (PHP 8)
 */
declare(strict_types=1);

require_once __DIR__ . '/src/Controllers/LegalController.php';

use App\Controllers\LegalController;

$controller = new LegalController();
$controller->exibirTermos();
