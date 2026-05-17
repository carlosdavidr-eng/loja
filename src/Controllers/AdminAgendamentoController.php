<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminAgendamentoModel;
use Exception;

/**
 * 🎮 AdminAgendamentoController
 */
class AdminAgendamentoController {
    private AdminAgendamentoModel $model;

    public function __construct(AdminAgendamentoModel $model) {
        $this->model = $model;
    }

    public function exibir(): void {
        try {
            include __DIR__ . '/../Views/admin/agendamentos_view.php';
        } catch (Exception $e) {
            error_log("Erro no AdminAgendamentoController (exibir): " . $e->getMessage());
            die("Erro crítico ao carregar tela de agendamentos.");
        }
    }

    public function exibirGrade(): void {
        try {
            $profissionais = $this->model->listarProfissionaisAtivos();
            include __DIR__ . '/../Views/admin/agenda_grade_view.php';
        } catch (Exception $e) {
            error_log("Erro no AdminAgendamentoController (exibirGrade): " . $e->getMessage());
            die("Erro crítico ao carregar a grade de agendamentos.");
        }
    }

    public function processarAjax(string $acao): void {
        header('Content-Type: application/json; charset=UTF-8');

        // Blindagem CSRF para ações de escrita
        $acoesEscrita = ['criar', 'editar', 'atualizar_status', 'deletar'];
        if (in_array($acao, $acoesEscrita)) {
            validarCsrf();
        }
        
        try {
            if ($acao === 'listar') {
                $status = $_GET['status'] ?? '';
                $data_inicio = $_GET['data_inicio'] ?? '';
                $data_fim = $_GET['data_fim'] ?? '';

                $filtros = [];
                if (!empty($status)) $filtros['status'] = (string)$status;
                if (!empty($data_inicio)) $filtros['data_inicio'] = (string)$data_inicio;
                if (!empty($data_fim)) $filtros['data_fim'] = (string)$data_fim;

                $lista = $this->model->listar($filtros);
                echo json_encode(['sucesso' => true, 'dados' => $lista], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'listar_calendario') {
                $start = $_GET['start'] ?? '';
                $end = $_GET['end'] ?? '';
                $proId = !empty($_GET['id_profissional']) ? (int)$_GET['id_profissional'] : null;
                
                // FullCalendar envia formato ISO8601 (2023-10-01T00:00:00Z)
                // Precisamos apenas da parte da data Y-m-d
                $start = substr($start, 0, 10);
                $end = substr($end, 0, 10);

                $eventos = $this->model->listarParaCalendario($start, $end, $proId);
                echo json_encode($eventos, JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'atualizar_status') {
                $id = (int)($_POST['id'] ?? 0);
                $status = filter_var($_POST['status'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                
                if ($id > 0 && !empty($status)) {
                    $ok = $this->model->atualizarStatus($id, $status);
                    echo json_encode(['sucesso' => $ok, 'mensagem' => $ok ? 'Status atualizado com sucesso' : 'Erro ao atualizar'], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Dados inválidos'], JSON_UNESCAPED_UNICODE);
                }
                exit;
            }

            if ($acao === 'buscar_tratamentos') {
                $lista = $this->model->listarTratamentosAtivos();
                echo json_encode(['sucesso' => true, 'dados' => $lista], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'buscar_pagamentos') {
                $lista = $this->model->listarPagamentosAtivos();
                echo json_encode(['sucesso' => true, 'dados' => $lista], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'verificar_disponibilidade') {
                $data = filter_var($_GET['data'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
                $lista = $this->model->verificarDisponibilidade($data);
                echo json_encode(['sucesso' => true, 'dados' => $lista], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'criar') {
                // Aqui a action vira POST restrito e validado
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método não permitido.");
                
                $dados = [
                    'id_tratamento' => (int)($_POST['id_tratamento'] ?? 0),
                    'data' => filter_var($_POST['data'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'hora' => filter_var($_POST['hora'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'cpf' => filter_var($_POST['cpf'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'nome' => filter_var($_POST['nome'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'telefone' => filter_var($_POST['telefone'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
                    'cep' => filter_var($_POST['cep'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'endereco' => filter_var($_POST['endereco'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'numero' => filter_var($_POST['numero'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'complemento' => filter_var($_POST['complemento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'bairro' => filter_var($_POST['bairro'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'cidade' => filter_var($_POST['cidade'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'estado' => filter_var($_POST['estado'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'forma_pagamento' => filter_var($_POST['forma_pagamento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS)
                ];

                if (!$dados['id_tratamento'] || !$dados['data'] || !$dados['hora'] || !$dados['nome'] || !$dados['telefone']) {
                    throw new Exception("Preencha todos os campos obrigatórios.");
                }

                $this->model->criarAgendamento($dados);

                echo json_encode(['sucesso' => true, 'mensagem' => 'Agendamento criado com sucesso!'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'buscar_por_id') {
                $id = (int)($_GET['id'] ?? 0);
                if ($id <= 0) throw new Exception("ID inválido");
                $dados = $this->model->buscarPorId($id);
                if (!$dados) throw new Exception("Agendamento não encontrado");
                echo json_encode(['sucesso' => true, 'dados' => $dados], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'editar') {
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método não permitido.");
                
                $id = (int)($_POST['id_agendamento'] ?? 0);
                if ($id <= 0) throw new Exception("ID de agendamento inválido.");

                $dados = [
                    'id_tratamento' => (int)($_POST['id_tratamento'] ?? 0),
                    'data' => filter_var($_POST['data'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'hora' => filter_var($_POST['hora'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'cpf' => filter_var($_POST['cpf'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'nome' => filter_var($_POST['nome'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'telefone' => filter_var($_POST['telefone'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
                    'cep' => filter_var($_POST['cep'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'endereco' => filter_var($_POST['endereco'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'numero' => filter_var($_POST['numero'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'complemento' => filter_var($_POST['complemento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'bairro' => filter_var($_POST['bairro'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'cidade' => filter_var($_POST['cidade'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'estado' => filter_var($_POST['estado'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                    'forma_pagamento' => filter_var($_POST['forma_pagamento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS)
                ];

                if (!$dados['id_tratamento'] || !$dados['data'] || !$dados['hora'] || !$dados['nome'] || !$dados['telefone']) {
                    throw new Exception("Preencha todos os campos obrigatórios.");
                }

                $this->model->editarAgendamento($id, $dados);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Agendamento atualizado com sucesso!'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($acao === 'deletar') {
                if ($_SERVER['REQUEST_METHOD'] !== 'POST') throw new Exception("Método não permitido.");
                $id = (int)($_POST['id'] ?? 0);
                if ($id <= 0) throw new Exception("ID inválido");
                
                $ok = $this->model->deletarAgendamento($id);
                echo json_encode(['sucesso' => $ok, 'mensagem' => $ok ? 'Agendamento removido' : 'Erro ao remover'], JSON_UNESCAPED_UNICODE);
                exit;
            }

            echo json_encode(['sucesso' => false, 'erro' => 'Ação desconhecida']);

        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }
}
