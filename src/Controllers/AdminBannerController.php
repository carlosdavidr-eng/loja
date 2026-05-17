<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminBannerModel;
use Exception;

class AdminBannerController {
    private AdminBannerModel $model;

    public function __construct(AdminBannerModel $model) {
        $this->model = $model;
    }

    public function exibirListagem(): void {
        $banners = $this->model->listar();
        require_once dirname(__DIR__) . '/Views/admin/banners_view.php';
    }

    public function listarAjax(): void {
        header('Content-Type: application/json');
        try {
            $banners = $this->model->listar();
            echo json_encode(['sucesso' => true, 'dados' => $banners]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }

    public function buscarAjax(int $id): void {
        header('Content-Type: application/json');
        try {
            $banner = $this->model->buscarPorId($id);
            if ($banner) {
                echo json_encode(['sucesso' => true, 'dados' => $banner]);
            } else {
                echo json_encode(['sucesso' => false, 'erro' => 'Banner não encontrado']);
            }
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        }
        exit;
    }

    public function salvar(): void {
        $isAjax = !empty($_POST['ajax']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

        try {
            $id = (int)($_POST['id'] ?? 0);
            $dados = [
                'id' => $id,
                'titulo' => trim((string)($_POST['titulo'] ?? '')),
                'subtitulo' => trim((string)($_POST['subtitulo'] ?? '')),
                'link_url' => trim((string)($_POST['link_url'] ?? '')),
                'ordem' => (int)($_POST['ordem'] ?? 0),
                'ativo' => isset($_POST['ativo']) ? 1 : 0
            ];

            $uploadDir = $this->getUploadDir();

            if (isset($_FILES['imagem_desktop']) && $_FILES['imagem_desktop']['error'] === UPLOAD_ERR_OK) {
                $caminho = $this->fazerUpload($_FILES['imagem_desktop'], 'desk', $uploadDir);
                if ($caminho) $dados['imagem_desktop'] = $caminho;
            } elseif (!empty($_POST['lib_imagem_desktop'])) {
                $dados['imagem_desktop'] = $this->normalizarCaminho($_POST['lib_imagem_desktop']);
            }

            if (isset($_FILES['imagem_mobile']) && $_FILES['imagem_mobile']['error'] === UPLOAD_ERR_OK) {
                $caminho = $this->fazerUpload($_FILES['imagem_mobile'], 'mob', $uploadDir);
                if ($caminho) $dados['imagem_mobile'] = $caminho;
            } elseif (!empty($_POST['lib_imagem_mobile'])) {
                $dados['imagem_mobile'] = $this->normalizarCaminho($_POST['lib_imagem_mobile']);
            }

            if ($id > 0) {
                $dados['id'] = $id;
            } else {
                unset($dados['id']);
            }

            $result = $this->model->salvar($dados);
            if ($result->isSuccess()) {
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['sucesso' => true, 'mensagem' => 'Banner sincronizado com sucesso!']);
                    exit;
                }
                header("Location: banners.php?msg=sucesso");
            } else {
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['sucesso' => false, 'erro' => $result->getErrorOr('Falha ao salvar no banco de dados.')]);
                    exit;
                }
                header("Location: banners.php?erro=banco");
            }
        } catch (Exception $e) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
                exit;
            }
            header("Location: banners.php?erro=" . urlencode($e->getMessage()));
        }
        exit;
    }

    public function excluir(int $id): void {
        $isAjax = !empty($_POST['ajax']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');

        try {
            $result = $this->model->excluir($id);
            if ($result->isSuccess()) {
                $bannerData = $result->getValueOr(null);
                if ($bannerData) {
                    $this->removerArquivos((array)$bannerData);
                }
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['sucesso' => true, 'mensagem' => 'Banner removido!']);
                    exit;
                }
                header("Location: banners.php?msg=excluido");
            } else {
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['sucesso' => false, 'erro' => $result->getErrorOr('Falha ao excluir o banner.')]);
                    exit;
                }
                header("Location: banners.php?erro=excluir_falha");
            }
        } catch (Exception $e) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
                exit;
            }
            header("Location: banners.php?erro=" . urlencode($e->getMessage()));
        }
        exit;
    }

    public function toggle(int $id): void {
        $this->model->toggle($id);
        header("Location: banners.php?msg=alternado");
        exit;
    }

    private function getUploadDir(): string {
        $dir = dirname(__DIR__, 2) . '/public/uploads/banners/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    private function fazerUpload(array $file, string $prefix, string $uploadDir): ?string {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
            return null;
        }

        $filename = 'banner_' . $prefix . '_' . time() . '_' . substr(uniqid(), -8) . '.' . $ext;
        $fullPath = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $fullPath)) {
            return 'public/uploads/banners/' . $filename;
        }
        return null;
    }

    private function normalizarCaminho(string $path): string {
        $path = ltrim($path, '/');
        if (strpos($path, 'public/uploads/banners/') !== 0) {
            $path = 'public/uploads/banners/' . basename($path);
        }
        return $path;
    }

    private function removerArquivos(array $banner): void {
        $root = dirname(__DIR__, 2) . '/';
        $paths = ['imagem_desktop', 'imagem_mobile'];

        foreach ($paths as $campo) {
            if (!empty($banner[$campo])) {
                $path = $root . ltrim($banner[$campo], '/');
                if (file_exists($path) && strpos($banner[$campo], 'public/uploads/banners/') !== false) {
                    @unlink($path);
                }
            }
        }
    }
}