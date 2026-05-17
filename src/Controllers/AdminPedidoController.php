<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminPedidoModel;
use Exception;

/**
 * 🎮 AdminPedidoController - Loja
 * Orquestrador para o CRUD de Pedidos Administrativos.
 */
class AdminPedidoController {
    private AdminPedidoModel $model;

    public function __construct(AdminPedidoModel $model) {
        $this->model = $model;
    }

    /**
     * Renderiza a página inicial de pedidos (Estrutura Base).
     */
    public function exibir(): void {
        try {
            include __DIR__ . '/../Views/admin/pedidos_view.php';
        } catch (Exception $e) {
            error_log("Erro no AdminPedidoController (exibir): " . $e->getMessage());
            die("Erro crítico ao carregar tela de pedidos.");
        }
    }

    /**
     * Processa requisições assíncronas (AJAX).
     */
    public function processarAjax(string $acao): void {
        header('Content-Type: application/json; charset=UTF-8');
        
        // Blindagem CSRF para ações de escrita
        $acoesEscrita = ['atualizar_status', 'editar', 'excluir'];
        if (in_array($acao, $acoesEscrita)) {
            validarCsrf();
        }

        try {
            if ($acao === 'listar') {
                $filtros = [
                    'status' => filter_var($_POST['status'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'termo'  => filter_var($_POST['termo'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'data_inicio' => filter_var($_POST['data_inicio'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'data_fim' => filter_var($_POST['data_fim'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS)
                ];

                $lista = $this->model->listar($filtros);
                echo json_encode(['sucesso' => true, 'dados' => $lista]);
                exit;
            }

            if ($acao === 'buscar_por_id') {
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método não permitido.");
                
                $id = (int)($_POST['id'] ?? 0);
                if ($id <= 0) throw new Exception("ID inválido");

                $pedido = $this->model->buscarPorId($id);
                if (!$pedido) throw new Exception("Pedido não encontrado");

                echo json_encode(['sucesso' => true, 'dados' => $pedido]);
                exit;
            }

            if ($acao === 'atualizar_status') {
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método não permitido.");

                $id = (int)($_POST['id'] ?? 0);
                $status = filter_var($_POST['status'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

                if ($id <= 0 || empty($status)) throw new Exception("Dados insuficientes");

                $ok = $this->model->atualizarStatus($id, $status);
                echo json_encode(['sucesso' => $ok, 'mensagem' => $ok ? 'Status atualizado!' : 'Falha ao atualizar status']);
                exit;
            }

            if ($acao === 'editar') {
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método não permitido.");

                $id = (int)($_POST['id'] ?? 0);
                if ($id <= 0) throw new Exception("ID de pedido inválido.");

                $cpfInput = filter_var($_POST['cpf'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                
                // Busca o CPF "Oficial" na base de clientes via Model (Smart Match)
                $cpfOficial = $this->model->buscarCpfOficial($cpfInput);

                if (!$cpfOficial) {
                    throw new Exception("O CPF informado ($cpfInput) não foi encontrado na base de clientes.");
                }

                $dados = [
                    'nome' => filter_var($_POST['nome'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'telefone' => filter_var($_POST['telefone'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
                    'endereco' => filter_var($_POST['endereco'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'numero' => filter_var($_POST['numero'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'complemento' => filter_var($_POST['complemento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'bairro' => filter_var($_POST['bairro'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'cidade' => filter_var($_POST['cidade'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'cep' => filter_var($_POST['cep'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'estado' => filter_var($_POST['estado'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'cpf' => $cpfOficial,
                    'status' => filter_var($_POST['status'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'tipo_entrega' => filter_var($_POST['tipo_entrega'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'taxa_entrega' => (float)($_POST['taxa_entrega'] ?? 0),
                    'forma_pagamento' => filter_var($_POST['forma_pagamento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS)
                ];

                if (empty($dados['nome']) || empty($dados['telefone'])) {
                    throw new Exception("Nome e Telefone são obrigatórios.");
                }

                $ok = $this->model->editarPedido($id, $dados);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Pedido atualizado com sucesso!']);
                exit;
            }

            if ($acao === 'buscar_pagamentos') {
                $lista = $this->model->listarPagamentosAtivos();
                echo json_encode(['sucesso' => true, 'dados' => $lista]);
                exit;
            }

            if ($acao === 'excluir') {
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método não permitido.");

                $id = (int)($_POST['id'] ?? 0);
                if ($id <= 0) throw new Exception("ID inválido");

                $ok = $this->model->excluir($id);
                echo json_encode(['sucesso' => $ok, 'mensagem' => $ok ? 'Pedido excluído!' : 'Erro ao excluir pedido.']);
                exit;
            }

            echo json_encode(['sucesso' => false, 'erro' => 'Ação desconhecida']);

        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }
}
