<?php
/**
 * 🔐 Loja - Ações de Autenticação
 * Processa login e gerencia sessões.
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método inválido']);
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$senha = $_POST['senha'] ?? '';

if (!$email || !$senha) {
    echo json_encode(['success' => false, 'message' => 'Preencha todos os campos']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        // Sucesso no login
        // session_start() já é chamado em includes/config.php via includes/db.php
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nome'] = $user['nome'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_level'] = $user['nivel'];

        $redirect = ($user['nivel'] === 'admin') ? 'admin/index.php' : 'painel-cliente.php';

        echo json_encode([
            'success' => true,
            'redirect' => $redirect,
            'message' => 'Login realizado com sucesso!'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'E-mail ou senha incorretos']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()]);
}
?>
