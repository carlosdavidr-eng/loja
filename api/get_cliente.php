<?php
/**
 * 🔍 Loja - Busca de Cliente por CPF
 * Retorna os dados cadastrais para auto-preenchimento.
 * SEGURANÇA: Exige autenticação ou token de contexto de checkout.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cpf = $_GET['cpf'] ?? '';
$token_contexto = $_GET['token_contexto'] ?? '';

if (empty($cpf)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'CPF não informado']);
    exit;
}

if (!validarRateLimit('busca_cliente', 10, 60)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Muitas tentativas. Aguarde.']);
    exit;
}

$cpf_limpo = preg_replace('/\D/', '', $cpf);

if (strlen($cpf_limpo) < 11 || strlen($cpf_limpo) > 14) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'CPF inválido']);
    exit;
}

$temSessao = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$temTokenContexto = !empty($token_contexto) && hash_equals($_SESSION['token_csrf'] ?? '', $token_contexto);

if (!$temSessao && !$temTokenContexto) {
    http_response_code(401);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Autenticação necessária']);
    exit;
}

try {
    $sql = "SELECT id, nome, cpf, email, telefone, cep, endereco, numero, complemento, bairro, cidade, estado
            FROM clientes
            WHERE REPLACE(REPLACE(REPLACE(cpf, '.', ''), '-', ''), ' ', '') = ?
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cpf_limpo]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cliente) {
        if (!$temSessao) {
            unset($cliente['email']);
            unset($cliente['telefone']);
            unset($cliente['cep']);
            unset($cliente['endereco']);
            unset($cliente['numero']);
            unset($cliente['complemento']);
            unset($cliente['bairro']);
            unset($cliente['cidade']);
            unset($cliente['estado']);
        }

        if (isset($cliente['cpf'])) {
            $cliente['cpf_mascarado'] = substr($cliente['cpf'], 0, 3) . '***' . substr($cliente['cpf'], -2);
            unset($cliente['cpf']);
        }

        echo json_encode([
            'sucesso' => true,
            'dados' => $cliente
        ]);
    } else {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Cliente não encontrado'
        ]);
    }

} catch (Exception $e) {
    error_log("Erro buscar_cliente: " . $e->getMessage());
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao consultar banco de dados'
    ]);
}