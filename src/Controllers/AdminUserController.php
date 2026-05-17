<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminUserModel;
use Exception;

/**
 * 🎮 AdminUserController - Loja
 */
class AdminUserController {
    private AdminUserModel $model;

    public function __construct(AdminUserModel $model) {
        $this->model = $model;
    }

    public function exibir(): void {
        global $pdo;
        $clientesDisponiveis = $this->model->listarClientesDisponiveis();
        require_once dirname(__DIR__) . '/Views/admin/usuarios_view.php';
    }

    public function processarAjax(string $acao): void {
        header('Content-Type: application/json');

        // Blindagem CSRF
        $acoesEscrita = ['salvar', 'excluir'];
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
                        echo json_encode(['sucesso' => false, 'erro' => 'Usuário não encontrado.']);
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
                        echo json_encode(['sucesso' => false, 'erro' => 'Falha ao remover administrador da base.']);
                    }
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
        $userId = (int)($_POST['user_id'] ?? 0);
        
        $dados = [
            'user_id' => $userId,
            'cliente_id' => (int)($_POST['cliente_id'] ?? 0),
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

        if (empty($dados['cpf']) || empty($dados['nome']) || empty($dados['email'])) {
            echo json_encode(['sucesso' => false, 'erro' => 'CPF, Nome e E-mail são obrigatórios para Admins.']);
            return;
        }

        if ($this->model->salvar($dados)) {
            echo json_encode(['sucesso' => true, 'mensagem' => 'Administrador sincronizado com sucesso.']);
        } else {
            echo json_encode(['sucesso' => false, 'erro' => 'Erro interno ao persistir administrador.']);
        }
    }
}
