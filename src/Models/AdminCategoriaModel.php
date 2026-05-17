<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;
use src\Lib\Result;

class AdminCategoriaModel {
    public function __construct(
        private readonly PDO $pdo
    ) {
    }

    public function listar(array $filtros = []): array {
        try {
            $sql = "SELECT * FROM categorias WHERE 1=1";
            $params = [];

            if (isset($filtros['ativo']) && $filtros['ativo'] !== '') {
                $sql .= " AND ativo = :ativo";
                $params[':ativo'] = (int)$filtros['ativo'];
            }

            if (!empty($filtros['termo'])) {
                $sql .= " AND (nome LIKE :termo OR descricao LIKE :termo)";
                $params[':termo'] = "%{$filtros['termo']}%";
            }

            $sql .= " ORDER BY ordem ASC, id DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (listar): {$e->getMessage()}");
            return [];
        }
    }

    public function buscarPorId(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (buscarPorId): {$e->getMessage()}");
            return null;
        }
    }

    public function salvar(array $dados): Result {
        try {
            $this->touch();

            if (!empty($dados['id']) && (int)$dados['id'] > 0) {
                $sql = "UPDATE categorias SET 
                        nome = :nome, 
                        descricao = :descricao, 
                        ordem = :ordem,
                        ativo = :ativo,
                        imagem = :imagem,
                        slug = :slug,
                        categoria_pai_id = :categoria_pai_id,
                        atualizado_em = NOW() 
                        WHERE id = :id";
            } else {
                unset($dados['id']);
                $sql = "INSERT INTO categorias (nome, descricao, ordem, ativo, imagem, slug, categoria_pai_id, criado_em, atualizado_em) 
                        VALUES (:nome, :descricao, :ordem, :ativo, :imagem, :slug, :categoria_pai_id, NOW(), NOW())";
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($dados);

            return Result::success(['id' => $this->pdo->lastInsertId()]);
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (salvar): {$e->getMessage()}");
            return Result::failure($e->getMessage());
        }
    }

    public function excluir(int $id): Result {
        try {
            $stmtCheck = $this->pdo->prepare("SELECT count(*) FROM produtos WHERE id_categoria = ?");
            $stmtCheck->execute([$id]);

            if ($stmtCheck->fetchColumn() > 0) {
                return Result::failure("Não é possível excluir categoria com produtos atrelados.");
            }

            $stmt = $this->pdo->prepare("SELECT imagem FROM categorias WHERE id = ?");
            $stmt->execute([$id]);
            $imagem = $stmt->fetchColumn();

            $stmt = $this->pdo->prepare("DELETE FROM categorias WHERE id = ?");
            $stmt->execute([$id]);

            return Result::success(['imagem' => $imagem]);
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (excluir): {$e->getMessage()}");
            return Result::failure($e->getMessage());
        }
    }

    public function getTree(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM categorias WHERE ativo = 1 ORDER BY ordem ASC, id ASC");
            $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $tree = [];
            $map = [];
            
            foreach ($categorias as $cat) {
                $cat['filhos'] = [];
                $map[$cat['id']] = $cat;
            }
            
            foreach ($categorias as $cat) {
                if (!empty($cat['categoria_pai_id']) && isset($map[$cat['categoria_pai_id']])) {
                    $map[$cat['categoria_pai_id']]['filhos'][] = $cat;
                } else {
                    $tree[] = $cat;
                }
            }
            
            return $tree;
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (getTree): {$e->getMessage()}");
            return [];
        }
    }

    public function getAtivos(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM categorias WHERE ativo = 1 ORDER BY ordem ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (getAtivos): {$e->getMessage()}");
            return [];
        }
    }

    public function getPorSlug(string $slug): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM categorias WHERE slug = :slug AND ativo = 1 LIMIT 1");
            $stmt->execute([':slug' => $slug]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: null;
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (getPorSlug): {$e->getMessage()}");
            return null;
        }
    }

    public function count(): int {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM categorias WHERE ativo = 1");
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            error_log("Erro no AdminCategoriaModel (count): {$e->getMessage()}");
            return 0;
        }
    }
}