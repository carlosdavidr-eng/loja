<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;

/**
 * 🛒 AdminPedidoModel - Loja
 * Gerenciamento de persistência de pedidos na arquitetura MVC.
 */
class AdminPedidoModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lista pedidos com filtros opcionais.
     */
    public function listar(array $filtros = []): array {
        try {
            $sql = "SELECT * FROM pedidos WHERE 1=1";
            $params = [];

            if (!empty($filtros['status'])) {
                $sql .= " AND status = :status";
                $params[':status'] = $filtros['status'];
            }

            if (!empty($filtros['termo'])) {
                $sql .= " AND (cliente_nome LIKE :termo OR cliente_cpf LIKE :termo OR id = :id_exato)";
                $params[':termo'] = "%" . $filtros['termo'] . "%";
                $params[':id_exato'] = $filtros['termo'];
            }

            if (!empty($filtros['data_inicio'])) {
                $sql .= " AND criado_em >= :data_inicio";
                $params[':data_inicio'] = $filtros['data_inicio'] . " 00:00:00";
            }

            if (!empty($filtros['data_fim'])) {
                $sql .= " AND criado_em <= :data_fim";
                $params[':data_fim'] = $filtros['data_fim'] . " 23:59:59";
            }

            $sql .= " ORDER BY id DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminPedidoModel (listar): " . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca dados detalhados de um pedido, incluindo itens.
     */
    public function buscarPorId(int $id): ?array {
        try {
            // Detalhes do Pedido
            $stmt = $this->pdo->prepare("SELECT * FROM pedidos WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pedido) return null;

            // Itens do Pedido
            $stmtItens = $this->pdo->prepare("
                SELECT ip.*, 
                       COALESCE(p.nome, ip.produto_nome) as produto_nome, 
                       COALESCE(p.imagem, ip.produto_imagem) as produto_imagem 
                FROM itens_pedido ip 
                LEFT JOIN produtos p ON ip.produto_id = p.id 
                WHERE ip.pedido_id = :pedido_id
            ");
            $stmtItens->bindValue(':pedido_id', $id, PDO::PARAM_INT);
            $stmtItens->execute();
            $pedido['itens'] = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

            return $pedido;
        } catch (Exception $e) {
            error_log("Erro no AdminPedidoModel (buscarPorId): " . $e->getMessage());
            return null;
        }
    }

    /**
     * Atualiza apenas o status do pedido.
     */
    public function atualizarStatus(int $id, string $status): bool {
        try {
            $stmt = $this->pdo->prepare("UPDATE pedidos SET status = :status, atualizado_em = NOW() WHERE id = :id");
            return $stmt->execute([':status' => $status, ':id' => $id]);
        } catch (Exception $e) {
            error_log("Erro no AdminPedidoModel (atualizarStatus): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Edita dados cadastrais do pedido.
     */
    public function editarPedido(int $id, array $dados): bool {
        try {
            $sql = "UPDATE pedidos SET 
                cliente_nome = :nome, 
                cliente_telefone = :telefone, 
                cliente_email = :email, 
                cliente_endereco = :endereco, 
                cliente_numero = :numero,
                cliente_complemento = :complemento,
                cliente_bairro = :bairro, 
                cliente_cidade = :cidade, 
                cliente_cep = :cep,
                cliente_estado = :estado, 
                cliente_cpf = :cpf,
                status = :status,
                tipo_entrega = :tipo_entrega,
                taxa_entrega = :taxa_entrega,
                forma_pagamento = :forma_pagamento,
                atualizado_em = NOW() 
                WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nome' => $dados['nome'],
                ':telefone' => $dados['telefone'],
                ':email' => $dados['email'],
                ':endereco' => $dados['endereco'],
                ':numero' => $dados['numero'],
                ':complemento' => $dados['complemento'],
                ':bairro' => $dados['bairro'],
                ':cidade' => $dados['cidade'],
                ':cep' => $dados['cep'],
                ':estado' => $dados['estado'],
                ':cpf' => $dados['cpf'],
                ':status' => $dados['status'],
                ':tipo_entrega' => $dados['tipo_entrega'] ?? 'Não especificado',
                ':taxa_entrega' => $dados['taxa_entrega'] ?? 0,
                ':forma_pagamento' => $dados['forma_pagamento'] ?? 'Pix',
                ':id' => $id
            ]);
        } catch (Exception $e) {
            error_log("Erro no AdminPedidoModel (editarPedido): " . $e->getMessage());
            throw $e; // Lança para o controller capturar a mensagem real
        }
    }

    /**
     * Exclui um pedido e seus itens.
     */
    public function excluir(int $id): bool {
        try {
            $this->pdo->beginTransaction();

            // Deleta itens primeiro (caso não tenha cascade no DB)
            $stmt = $this->pdo->prepare("DELETE FROM itens_pedido WHERE pedido_id = :id");
            $stmt->execute([':id' => $id]);

            // Deleta o pedido
            $stmt = $this->pdo->prepare("DELETE FROM pedidos WHERE id = :id");
            $ok = $stmt->execute([':id' => $id]);

            $this->pdo->commit();
            return $ok;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("Erro no AdminPedidoModel (excluir): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Retorna lista de formas de pagamento ativas
     */
    public function listarPagamentosAtivos(): array {
        try {
            $stmt = $this->pdo->prepare("SELECT id, nome, tipo FROM formas_pagamento WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    /**
     * Busca o formato oficial do CPF na base de clientes (Smart Match)
     */
    public function buscarCpfOficial(string $cpf): ?string {
        try {
            $original = trim($cpf);
            $limpo = preg_replace('/\D/', '', $original);
            $stmt = $this->pdo->prepare("SELECT cpf FROM clientes WHERE cpf = :original OR cpf = :limpo LIMIT 1");
            $stmt->execute([':original' => $original, ':limpo' => $limpo]);
            return $stmt->fetchColumn() ?: null;
        } catch (Exception $e) {
            return null;
        }
    }
}
