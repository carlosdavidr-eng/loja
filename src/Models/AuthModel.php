<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;

/**
 * 🔒 AuthModel - Loja
 * Responsável pela validação de credenciais e integração Google.
 */
class AuthModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Valida login tradicional por e-mail e senha.
     */
    public function validarCredenciais(string $email, string $senha): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($senha, $user['senha'])) {
                return $user;
            }
            return null;
        } catch (Exception $e) {
            error_log("Erro no AuthModel (validarCredenciais): " . $e->getMessage());
            return null;
        }
    }

    /**
     * 🔐 Google Login: Acessa conta existente OU cria nova — JAMAIS duplica.
     * Regra: Um e-mail = Uma conta. Sempre.
     */
    public function buscarOuCriarUsuarioGoogle(array $dadosGoogle): ?array {
        try {
            $email = strtolower(trim($dadosGoogle['email'] ?? ''));
            $nome  = $dadosGoogle['name'] ?? $dadosGoogle['given_name'] ?? 'Usuário Google';

            if (!$email) return null;

            // ═══ PASSO 1: Buscar conta existente (case-insensitive) ══════════════
            $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE LOWER(email) = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $userExistente = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($userExistente) {
                // Conta já existe → apenas conceder acesso
                // Aproveitar para corrigir vínculo de perfil órfão silenciosamente
                $this->pdo->prepare(
                    "UPDATE clientes SET usuario_id = :uid, atualizado_em = NOW() 
                     WHERE LOWER(email) = :email AND (usuario_id IS NULL OR usuario_id != :uid2)"
                )->execute([':uid' => $userExistente['id'], ':email' => $email, ':uid2' => $userExistente['id']]);
                return $userExistente;
            }

            // ═══ PASSO 2: Buscar perfil de cliente existente sem conta de login ═══
            $stmtCli = $this->pdo->prepare("SELECT id, nome FROM clientes WHERE LOWER(email) = :email LIMIT 1");
            $stmtCli->execute([':email' => $email]);
            $clienteExistente = $stmtCli->fetch(PDO::FETCH_ASSOC);

            // Priorizar nome do perfil de cliente existente (mais completo)
            $nomeDefinitivo = $clienteExistente ? $clienteExistente['nome'] : $nome;

            // ═══ PASSO 3: Criar conta com proteção contra race condition ═════════
            $this->pdo->beginTransaction();

            // INSERT IGNORE evita duplicata mesmo em requisições simultâneas
            $sqlUser = "INSERT INTO usuarios (nome, email, senha, nivel, criado_em, atualizado_em)
                        VALUES (:nome, :email, :senha, 'cliente', NOW(), NOW())
                        ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)";
            $stmtUser = $this->pdo->prepare($sqlUser);
            $stmtUser->execute([
                ':nome'  => $nomeDefinitivo,
                ':email' => $email,
                ':senha' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)
            ]);
            $userId = (int)$this->pdo->lastInsertId();

            // Garantia dupla: buscar o ID real caso ON DUPLICATE KEY tenha ativado
            if (!$userId) {
                $stmtFetch = $this->pdo->prepare("SELECT id FROM usuarios WHERE LOWER(email) = :email LIMIT 1");
                $stmtFetch->execute([':email' => $email]);
                $userId = (int)$stmtFetch->fetchColumn();
            }

            // ═══ PASSO 4: Vincular perfil — SEM criar duplicatas de clientes ════
            if ($clienteExistente) {
                // Vínculo com perfil PRÉ-EXISTENTE
                $this->pdo->prepare(
                    "UPDATE clientes SET usuario_id = :uid, atualizado_em = NOW() WHERE id = :id"
                )->execute([':uid' => $userId, ':id' => $clienteExistente['id']]);
            } else {
                // Criar perfil básico apenas se não houver nenhum
                $this->pdo->prepare(
                    "INSERT INTO clientes (nome, email, usuario_id, criado_em, atualizado_em)
                     VALUES (:nome, :email, :usuario_id, NOW(), NOW())"
                )->execute([':nome' => $nomeDefinitivo, ':email' => $email, ':usuario_id' => $userId]);
            }

            $this->pdo->commit();

            // Meta Pixel: Flag de Novo Cadastro
            if ($userId && !$userExistente) {
                $_SESSION['pixel_new_user'] = true;
            }

            // Retornar dados completos do usuário
            $stmtReturn = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
            $stmtReturn->execute([':id' => $userId]);
            return $stmtReturn->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("Erro no AuthModel (buscarOuCriarUsuarioGoogle): " . $e->getMessage());
            return null;
        }
    }

    /**
     * 🔑 Gera um token de recuperação para o e-mail solicitado.
     */
    public function gerarTokenRecuperacao(string $email): ?string {
        try {
            // Verificar se usuário existe
            $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $userId = $stmt->fetchColumn();

            if (!$userId) return null;

            // Gerar token seguro
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Salvar no banco
            $sql = "UPDATE usuarios SET reset_token = :token, reset_expires_at = :expires WHERE id = :id";
            $stmtUpdate = $this->pdo->prepare($sql);
            $stmtUpdate->execute([':token' => $token, ':expires' => $expires, ':id' => $userId]);

            return $token;
        } catch (Exception $e) {
            error_log("Erro AuthModel (gerarToken): " . $e->getMessage());
            return null;
        }
    }

    /**
     * ✅ Valida se um token é existente e não expirou.
     */
    public function validarTokenRecuperacao(string $token): ?array {
        try {
            $sql = "SELECT id, email, nome FROM usuarios 
                    WHERE reset_token = :token 
                    AND reset_expires_at > NOW() 
                    LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':token' => $token]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("Erro AuthModel (validarToken): " . $e->getMessage());
            return null;
        }
    }

    /**
     * 💾 Atualiza a senha definitivamente e limpa o token.
     * @return int|false Retorna user_id se sucesso, false se falhar
     */
    public function atualizarSenhaPorToken(string $token, string $novaSenha) {
        try {
            $stmtUser = $this->pdo->prepare("SELECT id FROM usuarios WHERE reset_token = :token AND reset_expires_at > NOW() LIMIT 1");
            $stmtUser->execute([':token' => $token]);
            $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                return false;
            }

            $hash = password_hash($novaSenha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET
                        senha = :senha,
                        reset_token = NULL,
                        reset_expires_at = NULL,
                        atualizado_em = NOW()
                    WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':senha' => $hash, ':id' => $user['id']]);

            return (int)$user['id'];
        } catch (Exception $e) {
            error_log("Erro AuthModel (atualizarSenhaPorToken): " . $e->getMessage());
            return false;
        }
    }

    /**
     * 👤 Cria novo usuário tradicional (não Google).
     */
    public function criarUsuarioTradicional(string $nome, string $email, string $senha, ?string $cpf = null, ?string $telefone = null): ?array {
        try {
            $emailLower = strtolower(trim($email));

            $stmtCheck = $this->pdo->prepare("SELECT id FROM usuarios WHERE LOWER(email) = :email LIMIT 1");
            $stmtCheck->execute([':email' => $emailLower]);
            if ($stmtCheck->fetch()) {
                return null;
            }

            $this->pdo->beginTransaction();

            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $sqlUser = "INSERT INTO usuarios (nome, email, senha, nivel, criado_em, atualizado_em)
                        VALUES (:nome, :email, :senha, 'cliente', NOW(), NOW())";
            $stmtUser = $this->pdo->prepare($sqlUser);
            $stmtUser->execute([
                ':nome'  => trim($nome),
                ':email' => $emailLower,
                ':senha' => $hash
            ]);
            $userId = (int)$this->pdo->lastInsertId();

            $sqlCliente = "INSERT INTO clientes (nome, email, cpf, telefone, usuario_id, criado_em, atualizado_em)
                           VALUES (:nome, :email, :cpf, :telefone, :usuario_id, NOW(), NOW())";
            $stmtCliente = $this->pdo->prepare($sqlCliente);
            $stmtCliente->execute([
                ':nome' => trim($nome),
                ':email' => $emailLower,
                ':cpf' => $cpf ? preg_replace('/\D/', '', $cpf) : null,
                ':telefone' => $telefone ? preg_replace('/\D/', '', $telefone) : null,
                ':usuario_id' => $userId
            ]);

            $this->pdo->commit();

            $stmtReturn = $this->pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
            $stmtReturn->execute([':id' => $userId]);
            return $stmtReturn->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("Erro AuthModel (criarUsuarioTradicional): " . $e->getMessage());
            return null;
        }
    }
}
