<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;
use src\Lib\Result;

class ProdutoModel {
    public function __construct(
        private readonly PDO $pdo
    ) {
    }

    public function obterPorId(int $id): ?array {
        try {
            $sql = "SELECT p.*, c.nome as categoriaNome 
                    FROM produtos p 
                    LEFT JOIN categorias c ON p.id_categoria = c.id 
                    WHERE p.id = :id AND p.ativo = 1
                    LIMIT 1";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("Erro no ProdutoModel (obterPorId): {$e->getMessage()}");
            return null;
        }
    }

    public function obterRelacionados(int $categoriaId, int $produtoId, int $limite = 4): array {
        try {
            $sql = "SELECT * FROM produtos 
                    WHERE id_categoria = :catId AND id != :prodId AND ativo = 1 
                    ORDER BY RAND() 
                    LIMIT :limite";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':catId', $categoriaId, PDO::PARAM_INT);
            $stmt->bindValue(':prodId', $produtoId, PDO::PARAM_INT);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no ProdutoModel (obterRelacionados): {$e->getMessage()}");
            return [];
        }
    }

    public function listar(array $filtros = []): array {
        try {
            $sql = "SELECT p.*, c.nome as categoriaNome 
                    FROM produtos p 
                    LEFT JOIN categorias c ON p.id_categoria = c.id 
                    WHERE p.ativo = 1";
            $params = [];

            if (!empty($filtros['categoria_id'])) {
                $sql .= " AND p.id_categoria = :categoria_id";
                $params[':categoria_id'] = (int)$filtros['categoria_id'];
            }

            if (!empty($filtros['termo'])) {
                $sql .= " AND (p.nome LIKE :termo OR p.descricaoGeral LIKE :termo)";
                $params[':termo'] = "%{$filtros['termo']}%";
            }

            if (!empty($filtros['preco_max'])) {
                $sql .= " AND p.preco <= :preco_max";
                $params[':preco_max'] = (float)$filtros['preco_max'];
            }

            $orderBy = match ($filtros['ordem'] ?? 'nome_asc') {
                'preco_asc' => 'p.preco ASC',
                'preco_desc' => 'p.preco DESC',
                'novidades' => 'p.lancamento DESC, p.criado_em DESC',
                default => 'p.nome ASC'
            };

            $sql .= " ORDER BY {$orderBy}";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no ProdutoModel (listar): {$e->getMessage()}");
            return [];
        }
    }

    public function obterDestaques(int $limite = 8): array {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nome as categoriaNome 
                FROM produtos p 
                LEFT JOIN categorias c ON p.id_categoria = c.id 
                WHERE p.ativo = 1 AND p.destaque = 1 
                ORDER BY p.criado_em DESC 
                LIMIT :limite
            ");
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no ProdutoModel (obterDestaques): {$e->getMessage()}");
            return [];
        }
    }

    public function count(?int $categoriaId = null): int {
        try {
            $sql = "SELECT COUNT(*) FROM produtos WHERE ativo = 1";
            if ($categoriaId) {
                $sql .= " AND id_categoria = ?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$categoriaId]);
            } else {
                $stmt = $this->pdo->query($sql);
            }
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            error_log("Erro no ProdutoModel (count): {$e->getMessage()}");
            return 0;
        }
    }
}