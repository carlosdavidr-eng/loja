<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminPagamentoModel;
use Exception;

class AdminPagamentoController {
    private AdminPagamentoModel $model;

    public function __construct($pdo) {
        $this->model = new AdminPagamentoModel($pdo);
    }

    /**
     * Resposta JSON Padronizada
     */
    private function respostaJson(bool $sucesso, string $mensagem, $dados = null): void {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'sucesso' => $sucesso,
            'mensagem' => $mensagem,
            'dados'    => $dados
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Roteamento de Ações AJAX
     */
    public function gerenciarAcao($acao) {
        // Blindagem CSRF para ações de escrita
        $acoesEscrita = ['salvar', 'excluir', 'status'];
        if (in_array($acao, $acoesEscrita)) {
            validarCsrf();
        }

        switch ($acao) {
            case 'listar':
                $this->listar();
                break;
            case 'obter':
                $this->obter();
                break;
            case 'salvar':
                $this->salvar();
                break;
            case 'excluir':
                $this->excluir();
                break;
            case 'status':
                $this->alternarStatus();
                break;
            default:
                $this->respostaJson(false, 'Ação inválida: ' . $acao);
        }
    }

    private function listar(): void {
        $lista = $this->model->listarTodas();
        $this->respostaJson(true, 'Lista de pagamentos carregada com sucesso.', $lista);
    }

    private function obter(): void {
        if (!isset($_GET['id'])) $this->respostaJson(false, 'Identificador (ID) não fornecido.');
        $item = $this->model->obterPorId((int)$_GET['id']);
        if ($item) {
            $this->respostaJson(true, 'Dados recuperados com sucesso.', $item);
        } else {
            $this->respostaJson(false, 'O registro solicitado não foi encontrado.');
        }
    }

    private function salvar(): void {
        $dados = $_POST;
        
        if (empty($dados['nome']) || empty($dados['tipo'])) {
            $this->respostaJson(false, 'Por favor, preencha todos os campos obrigatórios.');
        }

        if ($dados['tipo'] === 'pix' && empty($dados['pix_chave'])) {
            $this->respostaJson(false, 'A Chave Pix é obrigatória para este tipo de pagamento.');
        }

        try {
            $resultado = $this->model->salvar($dados);
            if ($resultado) {
                $this->respostaJson(true, 'Configurações de pagamento salvas com sucesso!');
            } else {
                $this->respostaJson(false, 'Não foi possível salvar os dados no momento.');
            }
        } catch (Exception $e) {
            $this->respostaJson(false, 'Erro técnico: ' . $e->getMessage());
        }
    }

    private function excluir(): void {
        if (!isset($_POST['id'])) $this->respostaJson(false, 'ID não informado para exclusão.');
        if($this->model->excluir((int)$_POST['id'])) {
            $this->respostaJson(true, 'Forma de pagamento excluída permanentemente.');
        } else {
            $this->respostaJson(false, 'Erro ao tentar excluir o registro.');
        }
    }

    private function alternarStatus(): void {
        if (!isset($_POST['id'])) $this->respostaJson(false, 'ID não informado.');
        if($this->model->alternarStatus((int)$_POST['id'])) {
            $this->respostaJson(true, 'Status de operação atualizado.');
        } else {
            $this->respostaJson(false, 'Falha ao sincronizar status.');
        }
    }
}
