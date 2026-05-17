<?php
declare(strict_types=1);

namespace src\Controllers;

use PDO;

/**
 * 🧑 ClienteController - Loja
 * Gerencia Dashboard, Pedidos, Perfil e Endereços do Cliente
 */
class ClienteController {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    private function verificarLogin(): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'login.php');
            exit;
        }
    }

    public function index(): void {
        $this->verificarLogin();
        $user_id = $_SESSION['user_id'];
        $user_email = $_SESSION['user_email'];
        $user_nome = $_SESSION['user_nome'];

        try {
            $stmtCli = $this->pdo->prepare("SELECT * FROM clientes WHERE usuario_id = ? LIMIT 1");
            $stmtCli->execute([$user_id]);
            $cliente = $stmtCli->fetch(PDO::FETCH_ASSOC);

            $cpfBusca = $cliente ? preg_replace('/\D/', '', $cliente['cpf'] ?? '') : '';
            $emailPerfil = $cliente ? trim(strtolower($cliente['email'] ?? '')) : '';
            $emailSessao = trim(strtolower($user_email));

            $stmtPd = $this->pdo->prepare("
                SELECT * FROM pedidos 
                WHERE TRIM(LOWER(cliente_email)) = ? 
                   OR TRIM(LOWER(cliente_email)) = ? 
                   OR (cliente_cpf != '' AND cliente_cpf = ?)
                ORDER BY criado_em DESC
                LIMIT 5
            ");
            $stmtPd->execute([$emailSessao, $emailPerfil, $cpfBusca]);
            $pedidosRecentes = $stmtPd->fetchAll();

            $stmtAg = $this->pdo->prepare("
                SELECT * FROM agendamentos 
                WHERE TRIM(LOWER(email)) = ? 
                   OR TRIM(LOWER(email)) = ? 
                   OR (cpf != '' AND cpf = ?)
                ORDER BY data DESC, hora DESC
                LIMIT 5
            ");
            $stmtAg->execute([$emailSessao, $emailPerfil, $cpfBusca]);
            $agendamentosRecentes = $stmtAg->fetchAll();

        } catch (\Exception $e) {
            error_log("Erro ClienteController index: " . $e->getMessage());
            $cliente = [];
            $pedidosRecentes = [];
            $agendamentosRecentes = [];
        }

        $page_title = "Minha Conta | Loja";
        $page_description = "Acompanhe seus pedidos, agendamentos e gerencie seu perfil.";
        include dirname(__DIR__, 2) . '/includes/header.php';
        include dirname(__DIR__, 2) . '/src/Views/cliente/dashboard_view.php';
        include dirname(__DIR__, 2) . '/includes/footer.php';
    }

    public function pedidos(): void {
        $this->verificarLogin();
        $user_id = $_SESSION['user_id'];
        $user_email = $_SESSION['user_email'];

        try {
            $stmtCli = $this->pdo->prepare("SELECT * FROM clientes WHERE usuario_id = ? LIMIT 1");
            $stmtCli->execute([$user_id]);
            $cliente = $stmtCli->fetch(PDO::FETCH_ASSOC);

            $cpfBusca = $cliente ? preg_replace('/\D/', '', $cliente['cpf'] ?? '') : '';
            $emailPerfil = $cliente ? trim(strtolower($cliente['email'] ?? '')) : '';
            $emailSessao = trim(strtolower($user_email));

            $stmtPd = $this->pdo->prepare("
                SELECT * FROM pedidos 
                WHERE TRIM(LOWER(cliente_email)) = ? 
                   OR TRIM(LOWER(cliente_email)) = ? 
                   OR (cliente_cpf != '' AND cliente_cpf = ?)
                ORDER BY criado_em DESC
            ");
            $stmtPd->execute([$emailSessao, $emailPerfil, $cpfBusca]);
            $pedidos = $stmtPd->fetchAll();

        } catch (\Exception $e) {
            error_log("Erro ClienteController pedidos: " . $e->getMessage());
            $pedidos = [];
        }

        $page_title = "Meus Pedidos | Loja";
        $page_description = "Histórico completo dos seus pedidos.";
        include dirname(__DIR__, 2) . '/includes/header.php';
        include dirname(__DIR__, 2) . '/src/Views/cliente/pedidos_view.php';
        include dirname(__DIR__, 2) . '/includes/footer.php';
    }

    public function perfil(): void {
        $this->verificarLogin();
        $user_id = $_SESSION['user_id'];

        try {
            $stmt = $this->pdo->prepare("SELECT u.*, c.cpf, c.telefone FROM usuarios u LEFT JOIN clientes c ON c.usuario_id = u.id WHERE u.id = ? LIMIT 1");
            $stmt->execute([$user_id]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("Erro ClienteController perfil: " . $e->getMessage());
            $usuario = [];
        }

        $page_title = "Meu Perfil | Loja";
        $page_description = "Edite suas informações pessoais.";
        include dirname(__DIR__, 2) . '/includes/header.php';
        include dirname(__DIR__, 2) . '/src/Views/cliente/perfil_view.php';
        include dirname(__DIR__, 2) . '/includes/footer.php';
    }

    public function enderecos(): void {
        $this->verificarLogin();
        $user_id = $_SESSION['user_id'];

        try {
            $stmt = $this->pdo->prepare("SELECT * FROM enderecos WHERE usuario_id = ? ORDER BY id DESC");
            $stmt->execute([$user_id]);
            $enderecos = $stmt->fetchAll();
        } catch (\Exception $e) {
            error_log("Erro ClienteController enderecos: " . $e->getMessage());
            $enderecos = [];
        }

        $page_title = "Meus Endereços | Loja";
        $page_description = "Gerencie seus endereços de entrega.";
        include dirname(__DIR__, 2) . '/includes/header.php';
        include dirname(__DIR__, 2) . '/src/Views/cliente/enderecos_view.php';
        include dirname(__DIR__, 2) . '/includes/footer.php';
    }

    public function ajaxPedido(): void {
        $this->verificarLogin();
        header('Content-Type: application/json');
        $id = (int)($_GET['id'] ?? 0);
        $user_email = $_SESSION['user_email'];
        $user_id = $_SESSION['user_id'] ?? 0;

        if ($id <= 0) {
            echo json_encode(['success' => false, 'error' => 'ID inválido.']);
            exit;
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT p.* FROM pedidos p
                LEFT JOIN clientes c ON c.email = p.cliente_email
                WHERE p.id = ? AND (p.cliente_email = ? OR c.usuario_id = ?)
                LIMIT 1
            ");
            $stmt->execute([$id, $user_email, $user_id]);
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($pedido) {
                $stmtItens = $this->pdo->prepare("
                    SELECT ip.*, COALESCE(p.imagem, ip.produto_imagem) as produto_img 
                    FROM itens_pedido ip 
                    LEFT JOIN produtos p ON ip.produto_id = p.id 
                    WHERE ip.pedido_id = ?
                ");
                $stmtItens->execute([$id]);
                $pedido['itens'] = $stmtItens->fetchAll();
                echo json_encode(['success' => true, 'data' => $pedido]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Pedido não encontrado.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    public function ajaxAgendamento(): void {
        $this->verificarLogin();
        header('Content-Type: application/json');
        $id = (int)($_GET['id'] ?? 0);
        $user_email = $_SESSION['user_email'];
        $user_id = $_SESSION['user_id'] ?? 0;

        if ($id <= 0) {
            echo json_encode(['success' => false, 'error' => 'ID inválido.']);
            exit;
        }

        try {
            $stmt = $this->pdo->prepare("
                SELECT a.*, t.imagem as servico_img
                FROM agendamentos a
                LEFT JOIN tratamentos t ON a.id_tratamento = t.id
                LEFT JOIN clientes c ON c.email = a.email
                WHERE a.id = ? AND (a.email = ? OR c.usuario_id = ?)
            ");
            $stmt->execute([$id, $user_email, $user_id]);
            $ag = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($ag) {
                echo json_encode(['success' => true, 'data' => $ag]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Agendamento não encontrado.']);
            }
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        exit;
    }

    public function atualizarPerfil(): void {
        $this->verificarLogin();
        header('Content-Type: application/json');

        $user_id = $_SESSION['user_id'];
        $nome = trim($_POST['nome'] ?? '');
        $telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');

        if (!$nome) {
            echo json_encode(['success' => false, 'error' => 'Nome é obrigatório.']);
            exit;
        }

        try {
            $this->pdo->beginTransaction();

            $this->pdo->prepare("UPDATE usuarios SET nome = ?, atualizado_em = NOW() WHERE id = ?")
                ->execute([$nome, $user_id]);

            $this->pdo->prepare("UPDATE clientes SET nome = ?, telefone = ?, atualizado_em = NOW() WHERE usuario_id = ?")
                ->execute([$nome, $telefone ?: null, $user_id]);

            $this->pdo->commit();

            $_SESSION['user_nome'] = $nome;
            echo json_encode(['success' => true, 'message' => 'Perfil atualizado com sucesso!']);
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'Erro ao atualizar perfil.']);
        }
        exit;
    }

    public function salvarEndereco(): void {
        $this->verificarLogin();
        header('Content-Type: application/json');

        $user_id = $_SESSION['user_id'];
        $rua = trim($_POST['rua'] ?? '');
        $numero = trim($_POST['numero'] ?? '');
        $bairro = trim($_POST['bairro'] ?? '');
        $cidade = trim($_POST['cidade'] ?? '');
        $estado = trim($_POST['estado'] ?? '');
        $cep = preg_replace('/\D/', '', $_POST['cep'] ?? '');
        $complemento = trim($_POST['complemento'] ?? '');

        if (!$rua || !$bairro || !$cidade || !$estado) {
            echo json_encode(['success' => false, 'error' => 'Preencha os campos obrigatórios.']);
            exit;
        }

        try {
            $this->pdo->prepare("
                INSERT INTO enderecos (usuario_id, rua, numero, bairro, cidade, estado, cep, complemento, padrao, criado_em)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, NOW())
            ")->execute([$user_id, $rua, $numero, $bairro, $cidade, $estado, $cep, $complemento]);

            echo json_encode(['success' => true, 'message' => 'Endereço adicionado com sucesso!']);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Erro ao salvar endereço.']);
        }
        exit;
    }

    public function excluirEndereco(): void {
        $this->verificarLogin();
        header('Content-Type: application/json');

        $user_id = $_SESSION['user_id'];
        $endereco_id = (int)$_POST['id'] ?? 0;

        if (!$endereco_id) {
            echo json_encode(['success' => false, 'error' => 'ID inválido.']);
            exit;
        }

        try {
            $this->pdo->prepare("DELETE FROM enderecos WHERE id = ? AND usuario_id = ?")
                ->execute([$endereco_id, $user_id]);

            echo json_encode(['success' => true, 'message' => 'Endereço removido.']);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Erro ao remover endereço.']);
        }
        exit;
    }
}