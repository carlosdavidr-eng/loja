<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\ProdutoModel;
use src\Lib\Exceptions\NotFoundException;

/**
 * ProdutoController - Controlador de Detalhes do Produto
 * Aplicando PHP 8.1+ best practices
 */
class ProdutoController {
    public function __construct(
        private readonly ProdutoModel $model
    ) {}

    public function exibir(array $requestData): never {
        $id = (int)($requestData['id'] ?? $_REQUEST['id'] ?? 0);

        if ($id <= 0) {
            $this->redirectToStore();
        }

        try {
            $produto = $this->model->obterPorId($id);

            if (!$produto) {
                $this->logAndRedirect("Produto ID $id não encontrado ou inativo.", $id);
            }

            $relacionados = $this->model->obterRelacionados(
                (int)($produto['id_categoria'] ?? 0),
                $id
            );

            $this->renderizarView($produto, $relacionados);

        } catch (\Exception $e) {
            $this->handleException($e, $id);
        }
    }

    private function renderizarView(array $produto, array $relacionados): never {
        $page_title = ($produto['nome'] ?? 'Produto') . " | Athos Artes | Barra do Garças";
        $page_description = mb_strimwidth(
            strip_tags($produto['descricaoGeral'] ?? ''),
            0,
            155,
            "..."
        ) . " | Adquira na Athos Artes em Barra do Garças.";

        include __DIR__ . '/../Views/produto_view.php';
        exit;
    }

    private function redirectToStore(): never {
        header("Location: loja.php");
        exit;
    }

    private function logAndRedirect(string $message, int $id): never {
        if (function_exists('registrar_log')) {
            registrar_log("ProdutoController: {$message}");
        }
        $this->redirectToStore();
    }

    private function handleException(\Exception $e, int $id): never {
        if (function_exists('registrar_log')) {
            registrar_log("Erro no ProdutoController (ID $id): {$e->getMessage()}");
        }
        error_log("Erro no ProdutoController: {$e->getMessage()}");
        $this->redirectToStore();
    }
}