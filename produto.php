<?php
/**
 * Loja - Detalhes do Produto
 * Ponto de entrada (Bootstrap) para a arquitetura MVC.
 */
declare(strict_types=1);

require_once 'includes/config.php';
require_once 'includes/db.php';

// Carregamento Manual das Classes MVC (Simulando Autoload)
require_once 'src/Models/ProdutoModel.php';
require_once 'src/Controllers/ProdutoController.php';

use src\Models\ProdutoModel;
use src\Controllers\ProdutoController;

// Inicialização da Model e Controller
$produtoModel = new ProdutoModel($pdo);
$produtoController = new ProdutoController($produtoModel);

// Execução da Orquestração (Processamento de Requisição)
// Nota: O Controller buscará o ID exclusivamente via $_POST conforme diretriz de segurança.
$produtoController->exibir($_POST);
