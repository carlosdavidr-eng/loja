<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;
use src\Lib\Result;

/**
 * AdminBannerModel - Modelo de Banners
 * Aplicando PHP 8.1+ best practices
 */
class AdminBannerModel {

    public function __construct(
        private readonly PDO $pdo
    ) {
    }

    public function listar(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM banners ORDER BY ordem ASC, id DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminBannerModel (listar): {$e->getMessage()}");
            return [];
        }
    }

    public function buscarPorId(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM banners WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("Erro no AdminBannerModel (buscarPorId): {$e->getMessage()}");
            return null;
        }
    }

    public function salvar(array $dados): Result {
        try {
            $ordem = (int)($dados['ordem'] ?? 99);
            $ativo = (int)($dados['ativo'] ?? 1);

            if (!empty($dados['id']) && (int)$dados['id'] > 0) {
                $sql = "UPDATE banners SET 
                        titulo = :titulo, 
                        subtitulo = :subtitulo, 
                        link_url = :link_url, 
                        ordem = :ordem, 
                        ativo = :ativo";
                
                $params = [
                    ':titulo' => $dados['titulo'] ?? null,
                    ':subtitulo' => $dados['subtitulo'] ?? null,
                    ':link_url' => $dados['link_url'] ?? null,
                    ':ordem' => $ordem,
                    ':ativo' => $ativo,
                    ':id' => $dados['id']
                ];

                if (!empty($dados['imagem_desktop'])) {
                    $sql .= ", imagem_desktop = :img_desk";
                    $params[':img_desk'] = $dados['imagem_desktop'];
                }
                if (!empty($dados['imagem_mobile'])) {
                    $sql .= ", imagem_mobile = :img_mob";
                    $params[':img_mob'] = $dados['imagem_mobile'];
                }

                $sql .= " WHERE id = :id";
            } else {
                $sql = "INSERT INTO banners (titulo, subtitulo, link_url, imagem_desktop, imagem_mobile, ordem, ativo, criado_em) 
                        VALUES (:titulo, :subtitulo, :link_url, :img_desk, :img_mob, :ordem, :ativo, NOW())";
                $params = [
                    ':titulo' => $dados['titulo'] ?? null,
                    ':subtitulo' => $dados['subtitulo'] ?? null,
                    ':link_url' => $dados['link_url'] ?? null,
                    ':img_desk' => $dados['imagem_desktop'] ?? null,
                    ':img_mob' => $dados['imagem_mobile'] ?? null,
                    ':ordem' => $ordem,
                    ':ativo' => $ativo
                ];
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return Result::success(['id' => $this->pdo->lastInsertId()]);
        } catch (Exception $e) {
            error_log("Erro no AdminBannerModel (salvar): {$e->getMessage()}");
            return Result::failure($e->getMessage());
        }
    }

    public function excluir(int $id): Result {
        try {
            $banner = $this->buscarPorId($id);
            if (!$banner) {
                return Result::failure("Banner não encontrado");
            }

            $stmt = $this->pdo->prepare("DELETE FROM banners WHERE id = ?");
            $stmt->execute([$id]);

            return Result::success($banner);
        } catch (Exception $e) {
            error_log("Erro no AdminBannerModel (excluir): {$e->getMessage()}");
            return Result::failure($e->getMessage());
        }
    }

    public function toggle(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("UPDATE banners SET ativo = NOT ativo WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            error_log("Erro no AdminBannerModel (toggle): {$e->getMessage()}");
            return false;
        }
    }

    public function getAtivos(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM banners WHERE ativo = 1 ORDER BY ordem ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminBannerModel (getAtivos): {$e->getMessage()}");
            return [];
        }
    }

    public function count(): int {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM banners WHERE ativo = 1");
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            error_log("Erro no AdminBannerModel (count): {$e->getMessage()}");
            return 0;
        }
    }
}