<?php
declare(strict_types=1);

namespace src\Models;

use PDO;

/**
 * 🏛️ AdminProfissionalModel
 * Abstração de banco de dados para gestão de profissionais e seus vínculos.
 */
class AdminProfissionalModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lista todos os profissionais vinculados a clientes.
     */
    public function listar(?string $termo = null, ?int $ativo = null): array {
        $sql = "SELECT p.*, c.nome, c.email, c.cpf 
                FROM profissionais p
                JOIN clientes c ON p.cliente_id = c.id";
        $params = [];

        $filtros = [];
        if ($termo) {
            $filtros[] = "(c.nome LIKE ? OR c.email LIKE ? OR p.especialidade LIKE ? OR c.cpf LIKE ?)";
            $params[] = "%$termo%";
            $params[] = "%$termo%";
            $params[] = "%$termo%";
            $params[] = "%$termo%";
        }

        if ($ativo !== null) {
            $filtros[] = "p.ativo = ?";
            $params[] = $ativo;
        }

        if ($filtros) {
            $sql .= " WHERE " . implode(" AND ", $filtros);
        }

        $sql .= " ORDER BY c.nome ASC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Busca um profissional pelo ID com dados do cliente.
     */
    public function buscarPorId(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT p.*, c.nome, c.email, c.cpf FROM profissionais p JOIN clientes c ON p.cliente_id = c.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $pro = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($pro) {
            // Busca serviços vinculados
            $stmtS = $this->pdo->prepare("SELECT tratamento_id FROM profissional_tratamento WHERE profissional_id = ?");
            $stmtS->execute([$id]);
            $pro['servicos'] = $stmtS->fetchAll(PDO::FETCH_COLUMN);
        }
        
        return $pro ?: null;
    }

    /**
     * Salva ou Atualiza um profissional vinculado a um cliente (PF).
     */
    public function salvar(array $dados): array {
        try {
            $this->pdo->beginTransaction();

            $id = $dados['id'] ?? 0;

            if ($id > 0) {
                // Update
                $sql = "UPDATE profissionais SET cliente_id = ?, especialidade = ?, bio = ?, foto = ?, ativo = ? WHERE id = ?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    $dados['cliente_id'],
                    $dados['especialidade'],
                    $dados['bio'],
                    $dados['foto'],
                    $dados['ativo'],
                    $id
                ]);
            } else {
                // Insert
                $sql = "INSERT INTO profissionais (cliente_id, especialidade, bio, foto, ativo) VALUES (?, ?, ?, ?, ?)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([
                    $dados['cliente_id'],
                    $dados['especialidade'],
                    $dados['bio'],
                    $dados['foto'],
                    $dados['ativo']
                ]);
                $id = (int)$this->pdo->lastInsertId();
            }

            // Atualiza vínculos de serviços
            $this->pdo->prepare("DELETE FROM profissional_tratamento WHERE profissional_id = ?")->execute([$id]);
            if (!empty($dados['servicos'])) {
                $stmtV = $this->pdo->prepare("INSERT INTO profissional_tratamento (profissional_id, tratamento_id) VALUES (?, ?)");
                foreach ($dados['servicos'] as $t_id) {
                    $stmtV->execute([$id, $t_id]);
                }
            }

            $this->pdo->commit();
            return ['sucesso' => true, 'id' => $id, 'mensagem' => 'Profissional salvo com sucesso!'];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            return ['sucesso' => false, 'erro' => $e->getMessage()];
        }
    }

    /**
     * Lista clientes disponíveis para serem profissionais.
     */
    public function listarClientesDisponiveis(int $idAtualPro = 0): array {
        $sql = "SELECT id, nome, email, cpf FROM clientes WHERE id NOT IN (SELECT cliente_id FROM profissionais";
        if ($idAtualPro > 0) {
            $sql .= " WHERE id != $idAtualPro";
        }
        $sql .= ") ORDER BY nome ASC";
        
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Exclui um profissional.
     */
    public function excluir(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM profissionais WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
