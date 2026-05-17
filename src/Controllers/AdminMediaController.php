<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminMediaModel;

/**
 * 🖼️ AdminMediaController
 * Orquestra a visualização e gestão da Biblioteca de Mídia.
 */
class AdminMediaController {
    private AdminMediaModel $model;

    public function __construct(AdminMediaModel $model) {
        $this->model = $model;
    }

    /**
     * Exibe a página principal da biblioteca.
     */
    public function exibir(): void {
        try {
            $subpasta = $_GET['pasta'] ?? '';
            $pesquisa = $_GET['q'] ?? '';
            
            $arquivos = $this->model->listar($subpasta, $pesquisa);
            
            include __DIR__ . '/../Views/admin/media_view.php';
        } catch (\Exception $e) {
            error_log("Erro no AdminMediaController (exibir): " . $e->getMessage());
            die("Erro crítico ao carregar a biblioteca de mídia.");
        }
    }

    /**
     * Ação AJAX para excluir um arquivo.
     */
    public function ajaxExcluir(): void {
        header('Content-Type: application/json');
        
        try {
            $caminho = $_POST['caminho'] ?? '';
            
            if (empty($caminho)) {
                echo json_encode(['sucesso' => false, 'erro' => 'Caminho inválido.']);
                return;
            }

            $sucesso = $this->model->excluir($caminho);

            if ($sucesso) {
                echo json_encode(['sucesso' => true, 'mensagem' => 'Arquivo excluído com sucesso!']);
            } else {
                echo json_encode(['sucesso' => false, 'erro' => 'Não foi possível excluir o arquivo.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }
}
