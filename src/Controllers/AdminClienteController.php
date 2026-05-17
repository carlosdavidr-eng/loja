<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminClienteModel;
use Exception;

/**
 * 🎮 AdminClienteController - Loja
 */
class AdminClienteController {
    private AdminClienteModel $model;

    public function __construct(AdminClienteModel $model) {
        $this->model = $model;
    }

    public function exibir(): void {
        require_once dirname(__DIR__) . '/Views/admin/clientes_view.php';
    }

    public function processarAjax(string $acao): void {
        header('Content-Type: application/json');

        // Blindagem CSRF para ações de escrita
        $acoesEscrita = ['salvar', 'excluir', 'sincronizar'];
        if (in_array($acao, $acoesEscrita)) {
            validarCsrf();
        }

        try {
            switch ($acao) {
                case 'listar':
                    $termo = $_POST['termo'] ?? '';
                    $dados = $this->model->listar(['termo' => $termo]);
                    echo json_encode(['sucesso' => true, 'dados' => $dados]);
                    break;

                case 'buscar':
                    $id = (int)($_POST['id'] ?? 0);
                    $item = $this->model->buscarPorId($id);
                    if ($item) {
                        echo json_encode(['sucesso' => true, 'dados' => $item]);
                    } else {
                        echo json_encode(['sucesso' => false, 'erro' => 'Cliente não encontrado.']);
                    }
                    break;

                case 'salvar':
                    $this->lidarComSalvamento();
                    break;

                case 'excluir':
                    $id = (int)($_POST['id'] ?? 0);
                    if ($this->model->excluir($id)) {
                        echo json_encode(['sucesso' => true]);
                    } else {
                        echo json_encode(['sucesso' => false, 'erro' => 'Falha ao remover cliente da base.']);
                    }
                    break;

                case 'sincronizar':
                    $contagem = $this->model->sincronizarContas();
                    echo json_encode(['sucesso' => true, 'mensagem' => "Base sincronizada: {$contagem} vínculos realizados."]);
                    break;

                default:
                    echo json_encode(['sucesso' => false, 'erro' => 'Ação não reconhecida.']);
            }
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }

    private function lidarComSalvamento(): void {
        $id = (int)($_POST['id'] ?? 0);
        
        $dados = [
            'id' => $id,
            'cpf' => trim((string)$_POST['cpf']),
            'nome' => trim((string)$_POST['nome']),
            'email' => trim((string)$_POST['email']),
            'telefone' => trim((string)$_POST['telefone']),
            'cep' => trim((string)$_POST['cep']),
            'endereco' => trim((string)$_POST['endereco']),
            'numero' => trim((string)$_POST['numero']),
            'complemento' => trim((string)($_POST['complemento'] ?? '')),
            'bairro' => trim((string)$_POST['bairro']),
            'cidade' => trim((string)$_POST['cidade']),
            'estado' => trim((string)$_POST['estado']),
            'senha' => !empty($_POST['senha']) ? (string)$_POST['senha'] : null
        ];

        // Validações Básicas
        if (empty($dados['cpf']) || empty($dados['nome']) || empty($dados['email'])) {
            echo json_encode(['sucesso' => false, 'erro' => 'CPF, Nome e E-mail são campos obrigatórios.']);
            return;
        }

        // Se for novo cliente, a senha é obrigatória (ou usa padrão 123456)
        if ($id === 0 && empty($dados['senha'])) {
            $dados['senha'] = '123456';
        }

        if ($this->model->salvar($dados)) {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Cliente atualizado com sucesso no sistema.']);
        } else {
            echo json_encode(['sucesso' => false, 'erro' => 'Erro interno ao persistir dados do cliente.']);
        }
    }
}
