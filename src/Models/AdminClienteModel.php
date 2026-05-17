<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;

/**
 * 👥 AdminClienteModel - Loja
 * Gestão unificada de Clientes e Credenciais (Usuários).
 */
class AdminClienteModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lista clientes com filtros e e-mail vinculado da tabela usuários.
     */
    public function listar(array $filtros = []): array {
        try {
            // Tenta sincronizar antes de listar para garantir dados frescos
            $this->sincronizarContas();

            // COALESCE garante que o e-mail apareça mesmo que o JOIN falhe temporarily
            $sql = "SELECT c.*, COALESCE(u.email, c.email) as usuario_email, u.id as user_id 
                    FROM clientes c
                    LEFT JOIN usuarios u ON c.usuario_id = u.id
                    WHERE u.nivel = 'cliente' OR u.id IS NULL";
            $params = [];

            if (!empty($filtros['termo'])) {
                $sql .= " AND (c.nome LIKE :termo OR c.cpf LIKE :termo OR u.email LIKE :termo)";
                $params[':termo'] = "%" . $filtros['termo'] . "%";
            }

            $sql .= " ORDER BY c.nome ASC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no AdminClienteModel (listar): " . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca dados consolidados do cliente.
     */
    public function buscarPorId(int $id): ?array {
        try {
            // Tenta sincronizar antes de buscar para garantir vínculo correto
            $this->sincronizarContas();

            // COALESCE garante que o email seja sempre exibido, seja do usuário ou do perfil
            $sql = "SELECT c.*, COALESCE(u.email, c.email) as usuario_email, u.id as user_id
                    FROM clientes c
                    LEFT JOIN usuarios u ON c.usuario_id = u.id
                    WHERE c.id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            error_log("Erro no AdminClienteModel (buscarPorId): " . $e->getMessage());
            return null;
        }
    }

    /**
     * 🛡️ Verifica duplicidade de CPF e E-mail antes de salvar.
     * Retorna array com mensagem de erro ou null se ok.
     */
    public function verificarDuplicatas(string $cpf, string $email, int $excluirId = 0): ?string {
        // Verificar CPF único
        $sql = "SELECT id FROM clientes WHERE cpf = :cpf AND id != :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cpf' => $cpf, ':id' => $excluirId]);
        if ($stmt->fetchColumn()) {
            return "Este CPF já está cadastrado na plataforma. CPFs devem ser únicos por cliente.";
        }

        // Verificar Email único (em clientes E usuarios)
        $sqlCli = "SELECT id FROM clientes WHERE email = :email AND id != :id LIMIT 1";
        $stmtCli = $this->pdo->prepare($sqlCli);
        $stmtCli->execute([':email' => $email, ':id' => $excluirId]);
        if ($stmtCli->fetchColumn()) {
            return "Este e-mail já está cadastrado em outro perfil de cliente.";
        }

        $sqlUsr = "SELECT id FROM usuarios WHERE email = :email AND id != (SELECT COALESCE(usuario_id, 0) FROM clientes WHERE id = :id LIMIT 1) LIMIT 1";
        $stmtUsr = $this->pdo->prepare($sqlUsr);
        $stmtUsr->execute([':email' => $email, ':id' => $excluirId]);
        if ($stmtUsr->fetchColumn()) {
            return "Este e-mail já está vinculado a outra conta de acesso.";
        }

        return null;
    }

    /**
     * Salva ou atualiza um cliente, gerenciando também a tabela de usuários.
     */
    public function salvar(array $dados): bool {
        // 🛡️ REGRA DE NEGÓCIO: Validar unicidade de CPF e E-mail antes de qualquer operação
        $erroDup = $this->verificarDuplicatas(
            $dados['cpf'],
            $dados['email'],
            (int)($dados['id'] ?? 0)
        );
        if ($erroDup) {
            throw new Exception($erroDup);
        }

        try {
            $this->pdo->beginTransaction();

            $isEdit = !empty($dados['id']) && (int)$dados['id'] > 0;

            if ($isEdit) {
                // UPDATE
                $cli = $this->buscarPorId((int)$dados['id']);
                if (!$cli) throw new Exception("Cliente não localizado para edição.");

                // 1. Atualiza Usuário (Credenciais)
                $sqlUser = "UPDATE usuarios SET nome = :nome, email = :email, atualizado_em = NOW()";
                $paramsUser = [
                    ':nome' => $dados['nome'],
                    ':email' => $dados['email'],
                    ':id' => $cli['usuario_id']
                ];

                if (!empty($dados['senha'])) {
                    $sqlUser .= ", senha = :senha";
                    $paramsUser[':senha'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
                }

                $sqlUser .= " WHERE id = :id";
                $stmtUser = $this->pdo->prepare($sqlUser);
                $stmtUser->execute($paramsUser);

                // 2. Atualiza Perfil (Cliente)
                $sqlCli = "UPDATE clientes SET 
                            nome = :nome, 
                            cpf = :cpf, 
                            email = :email, 
                            telefone = :telefone,
                            cep = :cep,
                            endereco = :endereco,
                            numero = :numero,
                            complemento = :complemento,
                            bairro = :bairro,
                            cidade = :cidade,
                            estado = :estado,
                            atualizado_em = NOW()
                           WHERE id = :id";
                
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
                    ':id' => $dados['id']
                ]);

            } else {
                // INSERT
                // 1. Criar Usuário Primeiro
                $sqlUser = "INSERT INTO usuarios (nome, email, senha, nivel, criado_em, atualizado_em) 
                            VALUES (:nome, :email, :senha, 'cliente', NOW(), NOW())";
                $stmtUser = $this->pdo->prepare($sqlUser);
                $stmtUser->execute([
                    ':nome' => $dados['nome'],
                    ':email' => $dados['email'],
                    ':senha' => password_hash($dados['senha'] ?? '123456', PASSWORD_DEFAULT)
                ]);
                
                $usuarioId = (int)$this->pdo->lastInsertId();

                // 2. Criar Cliente vinculado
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

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("Erro no AdminClienteModel (salvar): " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Exclui o cliente e seu usuário vinculado.
     */
    public function excluir(int $id): bool {
        try {
            $cli = $this->buscarPorId($id);
            if (!$cli) return false;

            $this->pdo->beginTransaction();
            
            // Deleta Perfil
            $stmt1 = $this->pdo->prepare("DELETE FROM clientes WHERE id = ?");
            $stmt1->execute([$id]);

            // Deleta Credenciais
            $stmt2 = $this->pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt2->execute([$cli['usuario_id']]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log("Erro no AdminClienteModel (excluir): " . $e->getMessage());
            return false;
        }
    }

    /**
     * ⚡ Sincronizador Atômico: Vincula clientes sem usuario_id a contas existentes por e-mail.
     * Previne o erro de "Sem conta vinculada" para clientes que já possuem cadastro.
     */
    public function sincronizarContas(): int {
        try {
            // 1. Localizar clientes órfãos que possuem e-mail que existe na tabela de usuários
            $sql = "UPDATE clientes c
                    INNER JOIN usuarios u ON c.email = u.email
                    SET c.usuario_id = u.id
                    WHERE c.usuario_id IS NULL";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Erro no AdminClienteModel (sincronizarContas): " . $e->getMessage());
            return 0;
        }
    }
}
