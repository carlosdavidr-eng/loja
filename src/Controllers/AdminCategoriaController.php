<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminCategoriaModel;
use Exception;

/**
 * 📦 AdminCategoriaController - Loja
 * Refatorado para seguir a técnica "Elite" dos Produtos.
 */
class AdminCategoriaController {
    private AdminCategoriaModel $model;

    public function __construct(AdminCategoriaModel $model) {
        $this->model = $model;
    }

    public function exibir(): void {
        try {
            include __DIR__ . '/../Views/admin/categorias_view.php';
        } catch (Exception $e) {
            die("Erro ao carregar visão de categorias: " . $e->getMessage());
        }
    }

    public function processarAjax(string $acao): void {
        header('Content-Type: application/json');

        // Blindagem CSRF Seletiva (Apenas escrita)
        $acoesEscrita = ['salvar', 'excluir'];
        if (in_array($acao, $acoesEscrita)) {
            validarCsrf();
        }

        try {
            switch ($acao) {
                case 'listar':
                    $filtros = [
                        'termo' => filter_var($_POST['termo'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
                        'ativo' => $_POST['ativo'] ?? ''
                    ];
                    $dados = $this->model->listar($filtros);
                    echo json_encode(['sucesso' => true, 'dados' => $dados]);
                    break;

                case 'buscar':
                    $id = (int)($_POST['id'] ?? 0);
                    $cat = $this->model->buscarPorId($id);
                    if (!$cat) throw new Exception("Categoria não encontrada.");
                    echo json_encode(['sucesso' => true, 'dados' => $cat]);
                    break;

                case 'salvar':
                    $this->tratarSalvar();
                    break;

                case 'excluir':
                    $id = (int)($_POST['id'] ?? 0);
                    $imagemAntiga = $this->model->excluir($id);
                    if ($imagemAntiga !== null) {
                        if (!empty($imagemAntiga) && !str_starts_with($imagemAntiga, 'http')) {
                            $caminhoFisico = __DIR__ . '/../../' . $imagemAntiga;
                            if (file_exists($caminhoFisico)) @unlink($caminhoFisico);
                        }
                        echo json_encode(['sucesso' => true, 'mensagem' => 'Categoria removida com sucesso!']);
                    } else {
                        throw new Exception("Falha ao excluir categoria.");
                    }
                    break;

                default:
                    throw new Exception("Ação inválida.");
            }
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }

    private function tratarSalvar(): void {
        $id = (int)($_POST['id'] ?? 0);
        $dados = [
            'id' => $id,
            'nome' => filter_var($_POST['nome'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
            'descricao' => filter_var($_POST['descricao'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS),
            'ordem' => (int)($_POST['ordem'] ?? 0),
            'ativo' => (isset($_POST['ativo']) && $_POST['ativo'] == '1') ? 1 : 0,
            'imagem' => $_POST['imagem_atual'] ?? null
        ];

        if (empty($dados['nome'])) {
            throw new Exception("O nome da categoria é obrigatório.");
        }

        // Lógica de Upload / Biblioteca
        $libImagem = $_POST['lib_imagem'] ?? '';
        
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/categorias/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'])) {
                throw new Exception("Formato de imagem não permitido.");
            }

            $novoNome = 'cat_' . time() . '_' . uniqid() . '.' . $ext;
            $caminhoDestino = $uploadDir . $novoNome;

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminhoDestino)) {
                // Limpeza de imagem antiga se houver troca
                if (!empty($dados['imagem']) && !str_starts_with($dados['imagem'], 'http')) {
                    $antiga = __DIR__ . '/../../' . $dados['imagem'];
                    if (file_exists($antiga)) @unlink($antiga);
                }
                $dados['imagem'] = 'public/uploads/categorias/' . $novoNome;
            }
        } elseif (!empty($libImagem)) {
            // Se não subiu arquivo novo, mas escolheu da biblioteca
            $dados['imagem'] = $libImagem;
        }

        $sucesso = $this->model->salvar($dados);
        echo json_encode([
            'sucesso' => $sucesso, 
            'mensagem' => $sucesso ? 'Categoria salva com sucesso!' : 'Erro ao persistir no banco de dados.'
        ]);
    }
}
