<?php
/**
 * 📡 Feed de Produtos - Loja
 * Este arquivo gera o XML dinâmico para integração com o Catálogo do Facebook.
 */
require_once 'includes/db.php';
require_once 'src/Models/CatalogModel.php';
require_once 'src/Controllers/CatalogController.php';

use src\Controllers\CatalogController;

$controller = new CatalogController($pdo);
$controller->renderizarFeed();
