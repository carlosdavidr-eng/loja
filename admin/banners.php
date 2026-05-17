<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once 'auth_admin.php';

try {
    require_once dirname(__DIR__) . '/src/Lib/Result.php';
    require_once dirname(__DIR__) . '/src/Models/AdminBannerModel.php';
    require_once dirname(__DIR__) . '/src/Controllers/AdminBannerController.php';

    $model = new \src\Models\AdminBannerModel($pdo);
    $controller = new \src\Controllers\AdminBannerController($model);

    $acao = $_POST['acao'] ?? $_GET['acao'] ?? null;

    if ($acao) {
        switch ($acao) {
            case 'listar':
                $controller->listarAjax();
                break;
            case 'buscar':
                $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
                $controller->buscarAjax($id);
                break;
            case 'excluir':
                $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
                $controller->excluir($id);
                break;
            case 'salvar':
                $controller->salvar();
                break;
            default:
                $controller->exibirListagem();
                break;
        }
    } else {
        $controller->exibirListagem();
    }
} catch (Throwable $e) {
    error_log("ERRO banners.php: " . $e->getMessage());
    die('ERRO: ' . htmlspecialchars($e->getMessage()));
}