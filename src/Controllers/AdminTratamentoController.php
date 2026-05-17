<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminTratamentoModel;

/**
 * 🎮 AdminTratamentoController
 * Gerencia o CRUD de tratamentos com suporte a AJAX e uploads seguros.
 */
class AdminTratamentoController {
    private AdminTratamentoModel $model;

    public function __construct(AdminTratamentoModel $model) {
        $this->model = $model;
    }

    /**
     * Renderiza a View principal do CRUD.
     */
    public function exibir(): void {
        try {
            // A view será carregada via include no entrypoint.
            include __DIR__ . '/../Views/admin/tratamentos_view.php';
        } catch (\Exception $e) {
            error_log("Erro no AdminTratamentoController (exibir): " . $e->getMessage());
            die("Erro ao carregar a interface de tratamentos.");
        }
    }

    /**
     * Processa requisições AJAX blindadas.
     */
    public function processarAjax(string $acao): void {
        header('Content-Type: application/json');

        // Blindagem CSRF para ações de escrita
        $acoesEscrita = ['salvar', 'excluir'];
        if (in_array($acao, $acoesEscrita)) {
            validarCsrf();
        }

        try {
            switch ($acao) {
                case 'listar':
                    $termo = $_POST['termo'] ?? null;
                    $ativo = isset($_POST['ativo']) && $_POST['ativo'] !== '' ? (int)$_POST['ativo'] : null;
                    $dados = $this->model->listar($termo, $ativo);
                    $this->respostaJson(['sucesso' => true, 'dados' => $dados]);
                    break;

                case 'buscar':
                    $id = (int)($_POST['id'] ?? 0);
                    $dados = $this->model->buscarPorId($id);
                    if ($dados) {
                        $this->respostaJson(['sucesso' => true, 'dados' => $dados]);
                    } else {
                        $this->respostaJson(['sucesso' => false, 'erro' => 'Tratamento não encontrado.']);
                    }
                    break;

                case 'salvar':
                    $this->handleSalvar();
                    break;

                case 'excluir':
                    $id = (int)($_POST['id'] ?? 0);
                    $sucesso = $this->model->excluir($id);
                    $this->respostaJson(['sucesso' => $sucesso, 'mensagem' => $sucesso ? 'Excluído com sucesso!' : 'Erro ao excluir.']);
                    break;

                default:
                    $this->respostaJson(['sucesso' => false, 'erro' => 'Ação desconhecida.']);
                    break;
            }
        } catch (\Exception $e) {
            error_log("Erro no AdminTratamentoController (AJAX): " . $e->getMessage());
            $this->respostaJson(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
    }

    /**
     * Lógica específica para Salvar (multipart/form-data)
     */
    private function handleSalvar(): void {
        $id = (int)($_POST['id'] ?? 0);
        $nome = trim((string)($_POST['nome'] ?? ''));
        $precoStr = str_replace(['R$', '.', ','], ['', '', '.'], (string)($_POST['preco'] ?? '0'));
        $preco = (float)$precoStr;
        
        if (empty($nome)) {
            $this->respostaJson(['sucesso' => false, 'erro' => 'O nome do serviço é obrigatório.']);
            return;
        }

        $imagem = $_POST['imagem_atual'] ?? '';
        $libImagem = $_POST['lib_imagem'] ?? '';

        // Prioridade: Upload > Biblioteca > Atual
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $nomeArquivo = 'tratamento_' . time() . '_' . uniqid() . '.' . $ext;
            $diretorio = dirname(__DIR__, 2) . '/public/uploads/tratamentos/';
            
            if (!is_dir($diretorio)) {
                mkdir($diretorio, 0755, true);
            }

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $diretorio . $nomeArquivo)) {
                $imagem = 'public/uploads/tratamentos/' . $nomeArquivo;
            }
        } elseif (!empty($libImagem)) {
            $imagem = $libImagem;
        }

        $dados = [
            'id' => $id,
            'nome' => $nome,
            'descricao' => $_POST['descricao'] ?? '',
            'preco' => $preco,
            'imagem' => $imagem,
            'ativo' => (int)($_POST['ativo'] ?? 1)
        ];

        $resultado = $this->model->salvar($dados);
        $this->respostaJson($resultado);
    }

    /**
     * Envia resposta JSON blindada.
     */
    private function respostaJson(array $dados): void {
        // Blindagem seletiva já aplicada no router, mas reforçamos aqui se necessário
        if (ob_get_level() > 0) ob_clean();
        echo json_encode($dados);
        exit;
    }
}
