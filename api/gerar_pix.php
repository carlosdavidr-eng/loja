<?php
/**
 * 🌿 gerar_pix.php - API para geração de Payload PIX em tempo real
 * SEGURANÇA: Exige contexto de pedido válido com validação server-side
 */
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../src/Models/PixModel.php';

use src\Models\PixModel;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!validarRateLimit('gerar_pix', 15, 60)) {
    echo json_encode(['success' => false, 'message' => 'Muitas solicitações. Aguarde.']);
    exit;
}

$pedido_id = (int)($_GET['pedido_id'] ?? 0);
$token_seguranca = $_GET['token'] ?? '';

if (!$pedido_id || empty($token_seguranca)) {
    echo json_encode(['success' => false, 'message' => 'Parâmetros insuficientes']);
    exit;
}

try {
    $stmtPedido = $pdo->prepare("SELECT token, total, status FROM pedidos WHERE id = ? LIMIT 1");
    $stmtPedido->execute([$pedido_id]);
    $pedido = $stmtPedido->fetch(PDO::FETCH_ASSOC);

    if (!$pedido) {
        echo json_encode(['success' => false, 'message' => 'Pedido não encontrado']);
        exit;
    }

    if (!hash_equals($pedido['token'], $token_seguranca)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Token de segurança inválido']);
        exit;
    }

    $chave = $_GET['chave'] ?? getenv('PIX_CHAVE') ?: '';
    $valor = (float)$pedido['total'];
    $nome = preg_replace('/[^a-zA-ZÀ-ÿ\s]/u', '', $_GET['nome'] ?? 'LOJA');
    $nome = mb_substr($nome, 0, 25);
    $cidade = preg_replace('/[^a-zA-ZÀ-ÿ\s]/u', '', $_GET['cidade'] ?? 'BARRA DO GARCAS');
    $cidade = mb_substr($cidade, 0, 15);
    $txid = preg_replace('/[^a-zA-Z0-9]/', '', $_GET['txid'] ?? 'ORDER' . $pedido_id);
    $txid = mb_substr($txid, 0, 25);

    if ($valor <= 0) {
        echo json_encode(['success' => false, 'message' => 'Valor inválido']);
        exit;
    }

    $pixModel = new PixModel();
    $payload = $pixModel->gerarPayload($chave, $valor, $nome, $cidade, $txid);

    echo json_encode([
        'success' => true,
        'payload' => $payload,
        'qr_code_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($payload)
    ]);
} catch (Exception $e) {
    error_log("Erro gerar_pix: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erro ao gerar PIX']);
}