<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminProfissionalModel;
use src\Models\AdminTratamentoModel;

/**
 * 🎮 AdminProfissionalController
 * Controlador para gestão de equipe e especialidades.
 */
class AdminProfissionalController {
    private AdminProfissionalModel $model;

    public function __construct(AdminProfissionalModel $model) {
        $this->model = $model;
    }

    public function exibir(): void {
        global $pdo;
        // Precisamos dos tratamentos para o checklist
        require_once __DIR__ . '/../Models/AdminTratamentoModel.php';
        $tModel = new AdminTratamentoModel($pdo);
        $todosTratamentos = $tModel->listar(null, 1);
        $clientesDisponiveis = $this->model->listarClientesDisponiveis();
        
        include __DIR__ . '/../Views/admin/profissionais_view.php';
    }

    public function processarAjax(string $acao): void {
        header('Content-Type: application/json');

        try {
            switch ($acao) {
                case 'listar':
                    $termo = $_POST['termo'] ?? null;
                    $ativo = isset($_POST['ativo']) && $_POST['ativo'] !== '' ? (int)$_POST['ativo'] : null;
                    $dados = $this->model->listar($termo, $ativo);
                    echo json_encode(['sucesso' => true, 'dados' => $dados]);
                    break;

                case 'buscar':
                    $id = (int)($_POST['id'] ?? 0);
                    $dados = $this->model->buscarPorId($id);
                    echo json_encode(['sucesso' => !!$dados, 'dados' => $dados]);
                    break;

                case 'salvar':
                    $this->handleSalvar();
                    break;

                case 'excluir':
                    $id = (int)($_POST['id'] ?? 0);
                    $sucesso = $this->model->excluir($id);
                    echo json_encode(['sucesso' => $sucesso, 'mensagem' => $sucesso ? 'Excluído com sucesso!' : 'Erro ao excluir.']);
                    break;

                default:
                    echo json_encode(['sucesso' => false, 'erro' => 'Ação desconhecida.']);
                    break;
            }
        } catch (\Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }

    private function handleSalvar(): void {
        $id = (int)($_POST['id'] ?? 0);
        $cliente_id = (int)($_POST['cliente_id'] ?? 0);
        $especialidade = trim((string)($_POST['especialidade'] ?? ''));
        
        if ($cliente_id <= 0) {
            echo json_encode(['sucesso' => false, 'erro' => 'Selecione a Pessoa Física (Cliente).']);
            exit;
        }

        $foto = $_POST['foto_atual'] ?? '';
        $libFoto = $_POST['lib_foto'] ?? '';

        // Prioridade: Upload > Biblioteca > Atual
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $nomeArquivo = 'pro_' . time() . '_' . uniqid() . '.' . $ext;
            $diretorio = dirname(__DIR__, 2) . '/public/uploads/profissionais/';
            
            if (!is_dir($diretorio)) mkdir($diretorio, 0755, true);

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $diretorio . $nomeArquivo)) {
                $foto = 'public/uploads/profissionais/' . $nomeArquivo;
            }
        } elseif (!empty($libFoto)) {
            $foto = $libFoto;
        }

        $dados = [
            'id' => $id,
            'cliente_id' => $cliente_id,
            'especialidade' => $especialidade,
            'bio' => $_POST['bio'] ?? '',
            'foto' => $foto,
            'ativo' => (int)($_POST['ativo'] ?? 1),
            'servicos' => $_POST['servicos'] ?? []
        ];

        $resultado = $this->model->salvar($dados);
        echo json_encode($resultado);
        exit;
    }
}
