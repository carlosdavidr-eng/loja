<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;

/**
 * 📦 AdminProdutoModel - Loja
 * Correção: Sincronizado com os campos reais do DB.
 */
class AdminProdutoModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar(array $filtros = []): array {
        try {
            $sql = "SELECT p.*, c.nome as categoria_nome 
                    FROM produtos p 
                    LEFT JOIN categorias c ON p.id_categoria = c.id 
                    WHERE 1=1";
            $params = [];

            if (!empty($filtros['id_categoria'])) {
                $sql .= " AND p.id_categoria = :cat_id";
                $params[':cat_id'] = $filtros['id_categoria'];
            }

            if (isset($filtros['ativo']) && $filtros['ativo'] !== '') {
                $sql .= " AND p.ativo = :ativo";
                $params[':ativo'] = $filtros['ativo'];
            }

            if (!empty($filtros['termo'])) {
                $sql .= " AND p.nome LIKE :termo";
                $params[':termo'] = "%" . $filtros['termo'] . "%";
            }

            $sql .= " ORDER BY p.id DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminProdutoModel (listar): " . $e->getMessage());
            return [];
        }
    }

    public function buscarPorId(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("Erro no AdminProdutoModel (buscarPorId): " . $e->getMessage());
            return null;
        }
    }

    public function salvar(array $dados): bool {
        try {
            if (!empty($dados['id']) && (int)$dados['id'] > 0) {
                // UPDATE (Campos reais: nome, preco, preco_antigo, imagem, id_categoria, ativo, destaque, descricaoGeral)
                $sql = "UPDATE produtos SET 
                    nome = :nome, 
                    preco = :preco, 
                    preco_antigo = :preco_antigo,
                    imagem = :imagem, 
                    id_categoria = :id_categoria, 
                    ativo = :ativo, 
                    destaque = :destaque,
                    descricaoGeral = :descricaoGeral,
                    atualizado_em = NOW() 
                    WHERE id = :id";
                $params = $dados;
            } else {
                // INSERT
                unset($dados['id']);
                $sql = "INSERT INTO produtos (nome, preco, preco_antigo, imagem, id_categoria, ativo, destaque, descricaoGeral, criado_em, atualizado_em) 
                        VALUES (:nome, :preco, :preco_antigo, :imagem, :id_categoria, :ativo, :destaque, :descricaoGeral, NOW(), NOW())";
                $params = $dados;
            }

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (Exception $e) {
            error_log("Erro no AdminProdutoModel (salvar): " . $e->getMessage());
            return false;
        }
    }

    public function excluir(int $id): ?string {
        try {
            $stmt = $this->pdo->prepare("SELECT imagem FROM produtos WHERE id = ?");
            $stmt->execute([$id]);
            $imagem = $stmt->fetchColumn();

            $stmt = $this->pdo->prepare("DELETE FROM produtos WHERE id = ?");
            if ($stmt->execute([$id])) {
                return $imagem ?: "";
            }
            return null;
        } catch (Exception $e) {
            error_log("Erro no AdminProdutoModel (excluir): " . $e->getMessage());
            return null;
        }
    }

    public function listarCategorias(): array {
        try {
            $stmt = $this->pdo->prepare("SELECT id, nome FROM categorias ORDER BY nome ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
}
