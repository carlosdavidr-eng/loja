<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;

/**
 * 🔐 AdminUserModel - Loja
 * Gestão de Administradores com Perfil de Pessoa Física.
 */
class AdminUserModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listar(array $filtros = []): array {
        try {
            // No caso de Admin, ignoramos órfãos (admins devem ter conta)
            $sql = "SELECT c.*, u.email as usuario_email, u.id as user_id, u.nome as usuario_nome 
                    FROM usuarios u
                    LEFT JOIN clientes c ON c.usuario_id = u.id
                    WHERE u.nivel = 'admin'";
            $params = [];

            if (!empty($filtros['termo'])) {
                $sql .= " AND (u.nome LIKE :termo OR u.email LIKE :termo OR c.cpf LIKE :termo)";
                $params[':termo'] = "%" . $filtros['termo'] . "%";
            }

            $sql .= " ORDER BY u.nome ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminUserModel (listar): " . $e->getMessage());
            return [];
        }
    }

    public function buscarPorId(int $userId): ?array {
        try {
            $sql = "SELECT c.*, u.email as usuario_email, u.id as user_id, u.nome as usuario_nome 
                    FROM usuarios u
                    LEFT JOIN clientes c ON c.usuario_id = u.id
                    WHERE u.id = :id AND u.nivel = 'admin'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("Erro no AdminUserModel (buscarPorId): " . $e->getMessage());
            return null;
        }
    }

    public function salvar(array $dados): bool {
        try {
            $this->pdo->beginTransaction();

            $userId = !empty($dados['user_id']) ? (int)$dados['user_id'] : 0;
            $clienteId = !empty($dados['cliente_id']) ? (int)$dados['cliente_id'] : 0;
            $isEdit = $userId > 0;

            if ($isEdit) {
                // UPDATE USUÁRIO EXISTENTE
                $sqlUser = "UPDATE usuarios SET nome = :nome, email = :email, atualizado_em = NOW()";
                $paramsUser = [
                    ':nome' => $dados['nome'],
                    ':email' => $dados['email'],
                    ':id' => $userId
                ];

                if (!empty($dados['senha'])) {
                    $sqlUser .= ", senha = :senha";
                    $paramsUser[':senha'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
                }

                $sqlUser .= " WHERE id = :id";
                $stmtUser = $this->pdo->prepare($sqlUser);
                $stmtUser->execute($paramsUser);

                // UPDATE NO PERFIL (CLIENTES)
                $sqlCheckCli = "SELECT id FROM clientes WHERE usuario_id = :uid";
                $stmtCheck = $this->pdo->prepare($sqlCheckCli);
                $stmtCheck->execute([':uid' => $userId]);
                $cid = $stmtCheck->fetchColumn();

                if ($cid) {
                    $sqlCli = "UPDATE clientes SET 
                                nome = :nome, cpf = :cpf, email = :email, telefone = :telefone,
                                cep = :cep, endereco = :endereco, numero = :numero, 
                                complemento = :complemento, bairro = :bairro, cidade = :cidade, estado = :estado,
                                atualizado_em = NOW()
                               WHERE id = :id";
                    $stmtCli = $this->pdo->prepare($sqlCli);
                    $stmtCli->execute([
                        ':nome' => $dados['nome'], ':cpf' => $dados['cpf'], ':email' => $dados['email'], 
                        ':telefone' => $dados['telefone'], ':cep' => $dados['cep'], ':endereco' => $dados['endereco'],
                        ':numero' => $dados['numero'], ':complemento' => $dados['complemento'] ?? null,
                        ':bairro' => $dados['bairro'], ':cidade' => $dados['cidade'], ':estado' => $dados['estado'],
                        ':id' => $cid
                    ]);
                }

            } else if ($clienteId > 0) {
                // NOVO ADMIN VINCULADO A CLIENTE EXISTENTE
                // 1. Verificar se o cliente já tem usuario_id
                $stmtCliData = $this->pdo->prepare("SELECT usuario_id FROM clientes WHERE id = ?");
                $stmtCliData->execute([$clienteId]);
                $existingUserId = $stmtCliData->fetchColumn();

                if (!$existingUserId) {
                    // Verifica se o e-mail já existe em usuarios
                    $stmtCheckMail = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
                    $stmtCheckMail->execute([$dados['email']]);
                    $existingUserId = $stmtCheckMail->fetchColumn();
                }

                if ($existingUserId) {
                    // Promover usuário existente
                    $sqlUp = "UPDATE usuarios SET nivel = 'admin', nome = :nome, email = :email, atualizado_em = NOW()";
                    $paramsUp = [':nome' => $dados['nome'], ':email' => $dados['email'], ':id' => $existingUserId];
                    
                    if (!empty($dados['senha'])) {
                        $sqlUp .= ", senha = :senha";
                        $paramsUp[':senha'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
                    }
                    
                    $sqlUp .= " WHERE id = :id";
                    $stmtUp = $this->pdo->prepare($sqlUp);
                    $stmtUp->execute($paramsUp);
                    
                    // Garantir vínculo no cliente
                    $stmtLink = $this->pdo->prepare("UPDATE clientes SET usuario_id = ? WHERE id = ?");
                    $stmtLink->execute([$existingUserId, $clienteId]);
                } else {
                    // Criar novo usuário e vincular
                    $sqlUser = "INSERT INTO usuarios (nome, email, senha, nivel, criado_em, atualizado_em) 
                                VALUES (:nome, :email, :senha, 'admin', NOW(), NOW())";
                    $stmtUser = $this->pdo->prepare($sqlUser);
                    $stmtUser->execute([
                        ':nome' => $dados['nome'],
                        ':email' => $dados['email'],
                        ':senha' => password_hash($dados['senha'] ?? '123456', PASSWORD_DEFAULT)
                    ]);
                    $newId = (int)$this->pdo->lastInsertId();
                    
                    $stmtLink = $this->pdo->prepare("UPDATE clientes SET usuario_id = ? WHERE id = ?");
                    $stmtLink->execute([$newId, $clienteId]);
                }

                // Sincronizar dados cadastrais no perfil
                $sqlCliSync = "UPDATE clientes SET 
                                nome = :nome, cpf = :cpf, email = :email, telefone = :telefone,
                                cep = :cep, endereco = :endereco, numero = :numero, 
                                complemento = :complemento, bairro = :bairro, cidade = :cidade, estado = :estado,
                                atualizado_em = NOW()
                               WHERE id = :id";
                $stmtSync = $this->pdo->prepare($sqlCliSync);
                $stmtSync->execute([
                    ':nome' => $dados['nome'], ':cpf' => $dados['cpf'], ':email' => $dados['email'], 
                    ':telefone' => $dados['telefone'], ':cep' => $dados['cep'], ':endereco' => $dados['endereco'],
                    ':numero' => $dados['numero'], ':complemento' => $dados['complemento'] ?? null,
                    ':bairro' => $dados['bairro'], ':cidade' => $dados['cidade'], ':estado' => $dados['estado'],
                    ':id' => $clienteId
                ]);

            } else {
                // Caso extremo: Nem User nem Cliente (Cria tudo novo)
                $sqlUser = "INSERT INTO usuarios (nome, email, senha, nivel, criado_em, atualizado_em) 
                            VALUES (:nome, :email, :senha, 'admin', NOW(), NOW())";
                $stmtUser = $this->pdo->prepare($sqlUser);
                $stmtUser->execute([
                    ':nome' => $dados['nome'],
                    ':email' => $dados['email'],
                    ':senha' => password_hash($dados['senha'] ?? '123456', PASSWORD_DEFAULT)
                ]);
                $newUserId = (int)$this->pdo->lastInsertId();
                $this->criarPerfilCliente($newUserId, $dados);
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("Erro no AdminUserModel (salvar): " . $e->getMessage());
            throw $e;
        }
    }

    private function criarPerfilCliente(int $usuarioId, array $dados): void {
        $sqlCli = "INSERT INTO clientes (nome, cpf, email, telefone, cep, endereco, numero, complemento, bairro, cidade, estado, usuario_id, criado_em, atualizado_em) 
                    VALUES (:nome, :cpf, :email, :telefone, :cep, :endereco, :numero, :complemento, :bairro, :cidade, :estado, :usuario_id, NOW(), NOW())";
        
        $stmtCli = $this->pdo->prepare($sqlCli);
        $stmtCli->execute([
            ':nome' => $dados['nome'],
            ':cpf' => $dados['cpf'],
            ':email' => $dados['email'],
            ':telefone' => $dados['telefone'],
            ':cep' => $dados['cep'],
            ':endereco' => $dados['endereco'],
            ':numero' => $dados['numero'],
            ':complemento' => $dados['complemento'] ?? null,
            ':bairro' => $dados['bairro'],
            ':cidade' => $dados['cidade'],
            ':estado' => $dados['estado'],
            ':usuario_id' => $usuarioId
        ]);
    }

    public function excluir(int $userId): bool {
        try {
            $this->pdo->beginTransaction();
            
            // Perfil primeiro
            $stmt1 = $this->pdo->prepare("DELETE FROM clientes WHERE usuario_id = ?");
            $stmt1->execute([$userId]);

            // Conta depois
            $stmt2 = $this->pdo->prepare("DELETE FROM usuarios WHERE id = ? AND nivel = 'admin'");
            $stmt2->execute([$userId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("Erro no AdminUserModel (excluir): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Retorna clientes (PF) que podem ser vinculados a uma conta admin
     */
    public function listarClientesDisponiveis(): array {
        try {
            // Simplificado para garantir a listagem inicial
            $sql = "SELECT id, nome, cpf FROM clientes ORDER BY nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro AdminUserModel::listarClientesDisponiveis: " . $e->getMessage());
            return [];
        }
    }
}
