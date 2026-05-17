<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminProdutoModel;
use Exception;

/**
 * 🎮 AdminProdutoController - Loja
 */
class AdminProdutoController {
    private AdminProdutoModel $model;

    public function __construct(AdminProdutoModel $model) {
        $this->model = $model;
    }

    public function exibir(): void {
        try {
            $categorias = $this->model->listarCategorias();
            include __DIR__ . '/../Views/admin/produtos_view.php';
        } catch (Exception $e) {
            error_log("Erro AdminProdutoController exibir: " . $e->getMessage());
            die("Erro ao carregar página. Tente novamente.");
        }
    }

    public function processarAjax(string $acao): void {
        header('Content-Type: application/json');

        // Blindagem CSRF
        $acoesEscrita = ['salvar', 'excluir', 'alternar_status'];
        if (in_array($acao, $acoesEscrita)) {
            validarCsrf();
        }

        try {
            switch ($acao) {
                case 'listar':
                    $filtros = [
                        'id_categoria' => $_POST['id_categoria'] ?? null,
                        'ativo' => $_POST['ativo'] ?? '',
                        'termo' => filter_var($_POST['termo'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS)
                    ];
                    $dados = $this->model->listar($filtros);
                    echo json_encode(['sucesso' => true, 'dados' => $dados]);
                    break;

                case 'buscar':
                    $id = (int)($_POST['id'] ?? 0);
                    $produto = $this->model->buscarPorId($id);
                    if (!$produto) throw new Exception("Produto não encontrado.");
                    echo json_encode(['sucesso' => true, 'dados' => $produto]);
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
                        echo json_encode(['sucesso' => true, 'mensagem' => 'Produto removido com sucesso!']);
                    } else {
                        throw new Exception("Falha ao excluir produto.");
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
            'preco' => (float)str_replace(',', '.', $_POST['preco'] ?? '0'),
            'preco_antigo' => (float)str_replace(',', '.', $_POST['preco_antigo'] ?? '0'),
            'id_categoria' => (int)($_POST['id_categoria'] ?? 0),
            'ativo' => (isset($_POST['ativo']) && $_POST['ativo'] == '1') ? 1 : 0,
            'destaque' => isset($_POST['destaque']) ? 1 : 0,
            'descricaoGeral' => sanitizarHtml($_POST['descricaoGeral'] ?? ''),
            'imagem' => $_POST['imagem_atual'] ?? ''
        ];

        if (empty($dados['nome'])) {
            throw new Exception("Nome é obrigatório.");
        }

        // Upload Logic
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['imagem']['tmp_name']);

            if (!in_array($mimeType, $allowedMimes)) {
                echo json_encode(['sucesso' => false, 'erro' => 'Tipo de arquivo não permitido. Use JPEG, PNG, GIF ou WebP.']);
                exit;
            }

            $uploadDir = __DIR__ . '/../../public/uploads/produtos/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $ext = strtolower($ext);
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                echo json_encode(['sucesso' => false, 'erro' => 'Extensão não permitida.']);
                exit;
            }

            $novoNome = 'prod_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $caminhoDestino = $uploadDir . $novoNome;

            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminhoDestino)) {
                if (!empty($dados['imagem']) && !str_starts_with($dados['imagem'], 'http')) {
                    $antiga = __DIR__ . '/../../' . $dados['imagem'];
                    if (file_exists($antiga)) @unlink($antiga);
                }
                $dados['imagem'] = 'public/uploads/produtos/' . $novoNome;
            }
        } elseif (!empty($_POST['imagem_url'])) {
            if (filter_var($_POST['imagem_url'], FILTER_VALIDATE_URL) && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $_POST['imagem_url'])) {
                $dados['imagem'] = $_POST['imagem_url'];
            }
        }

        $sucesso = $this->model->salvar($dados);
        echo json_encode([
            'sucesso' => $sucesso, 
            'mensagem' => $sucesso ? 'Produto salvo!' : 'Erro ao cadastrar no banco.'
        ]);
    }
}
