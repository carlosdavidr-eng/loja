<?php
declare(strict_types=1);

namespace src\Models;

use PDO;

/**
 * 🏥 AdminTratamentoModel
 * Camada de persistência para os tipos de serviços/tratamentos do Studio.
 */
class AdminTratamentoModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lista todos os tratamentos com filtros opcionais.
     */
    public function listar(?string $termo = null, ?int $ativo = null): array {
        try {
            $sql = "SELECT * FROM tratamentos WHERE 1=1";
            $params = [];

            if ($termo) {
                $sql .= " AND (nome LIKE :termo OR descricao LIKE :termo)";
                $params[':termo'] = "%$termo%";
            }

            if ($ativo !== null) {
                $sql .= " AND ativo = :ativo";
                $params[':ativo'] = $ativo;
            }

            $sql .= " ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Erro no AdminTratamentoModel (listar): " . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca um tratamento específico pelo ID.
     */
    public function buscarPorId(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tratamentos WHERE id = ?");
            $stmt->execute([$id]);
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res ?: null;
        } catch (\PDOException $e) {
            error_log("Erro no AdminTratamentoModel (buscarPorId): " . $e->getMessage());
            return null;
        }
    }

    /**
     * Salva (Cria ou Atualiza) um tratamento.
     */
    public function salvar(array $dados): array {
        try {
            $id = isset($dados['id']) ? (int)$dados['id'] : 0;

            if ($id > 0) {
                // UPDATE
                $sql = "UPDATE tratamentos SET 
                            nome = :nome, 
                            descricao = :descricao, 
                            preco = :preco, 
                            imagem = :imagem, 
                            ativo = :ativo, 
                            atualizado_em = NOW() 
                        WHERE id = :id";
                $params = [
                    ':id' => $id,
                    ':nome' => $dados['nome'],
                    ':descricao' => $dados['descricao'],
                    ':preco' => (float)$dados['preco'],
                    ':imagem' => $dados['imagem'],
                    ':ativo' => (int)$dados['ativo']
                ];
            } else {
                // INSERT
                $sql = "INSERT INTO tratamentos (nome, descricao, preco, imagem, ativo, criado_em, atualizado_em) 
                        VALUES (:nome, :descricao, :preco, :imagem, :ativo, NOW(), NOW())";
                $params = [
                    ':nome' => $dados['nome'],
                    ':descricao' => $dados['descricao'],
                    ':preco' => (float)$dados['preco'],
                    ':imagem' => $dados['imagem'],
                    ':ativo' => (int)$dados['ativo']
                ];
            }

            $stmt = $this->pdo->prepare($sql);
            $sucesso = $stmt->execute($params);

            return [
                'sucesso' => $sucesso,
                'id' => $id > 0 ? $id : (int)$this->pdo->lastInsertId(),
                'mensagem' => $sucesso ? "Tratamento salvo com sucesso!" : "Erro ao salvar tratamento."
            ];
        } catch (\PDOException $e) {
            error_log("Erro no AdminTratamentoModel (salvar): " . $e->getMessage());
            return ['sucesso' => false, 'erro' => $e->getMessage()];
        }
    }

    /**
     * Exclui um tratamento permanentemente.
     */
    public function excluir(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM tratamentos WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\PDOException $e) {
            error_log("Erro no AdminTratamentoModel (excluir): " . $e->getMessage());
            return false;
        }
    }
}
