<?php
/**
 * 🛒 Loja - API de Processamento de Pedidos
 * Versão Blindada e Sincronizada com o Banco de Dados.
 */

// 1. Silenciar avisos e garantir JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

function finalizarComErro($mensagem, $detalhes = null) {
    if (ob_get_length()) ob_clean();
    $debug = (defined('AMBIENTE') && AMBIENTE === 'local') ? $detalhes : null;
    echo json_encode([
        'success' => false,
        'message' => $mensagem,
        'debug' => $debug
    ]);
    exit;
}

ob_start();

try {
    require_once '../includes/config.php';
    require_once '../includes/db.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $tokenRecaptcha = $_POST['g_recaptcha_response'] ?? '';

    if (!validarRateLimit('checkout', 10, 60)) {
        finalizarComErro('Muitas tentativas. Aguarde um momento.');
    }

    if (!validarCsrfApi()) {
        finalizarComErro('Token de segurança inválido.');
    }

    $cliente = $_POST['cliente'] ?? null;
    $itens = $_POST['itens'] ?? null;
    $total = (float)$_POST['total'] ?? 0;
    $taxa_entrega = (float)$_POST['taxa_entrega'] ?? 0;
    $tipo_entrega = $_POST['tipo_entrega'] ?? 'Não especificado';

    if (!$cliente || !$itens || !is_array($itens)) {
        finalizarComErro('Dados do pedido incompletos no servidor.');
    }

    if ($total <= 0 || $total > 999999.99) {
        finalizarComErro('Valor do pedido inválido.');
    }

    $cpfLimpo = preg_replace('/\D/', '', $cliente['cpf'] ?? '');

    $pdo->beginTransaction();
    $agora = date('Y-m-d H:i:s');
    $tokenPedido = bin2hex(random_bytes(16)); // Token de segurança contra adivinhação

    // 1. Upsert Cliente
    $sqlUpsert = "INSERT INTO clientes (nome, cpf, email, telefone, cep, endereco, numero, complemento, bairro, cidade, estado, criado_em, atualizado_em) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                  ON DUPLICATE KEY UPDATE 
                  nome = VALUES(nome), email = VALUES(email), telefone = VALUES(telefone), atualizado_em = VALUES(atualizado_em)";
    
    $stmtUpsert = $pdo->prepare($sqlUpsert);
    $stmtUpsert->execute([
        $cliente['nome'] ?? 'Cliente',
        $cpfLimpo,
        $cliente['email'] ?? '',
        $cliente['telefone'] ?? '',
        $cliente['cep'] ?? '',
        $cliente['endereco'] ?? '',
        $cliente['numero'] ?? '',
        $cliente['complemento'] ?? '',
        $cliente['bairro'] ?? '',
        $cliente['cidade'] ?? '',
        $cliente['estado'] ?? '',
        $agora,
        $agora
    ]);

    // 2. Criar Pedido com Snapshot Completo de Logística
    $sqlPedido = "INSERT INTO pedidos 
        (token, cliente_nome, cliente_telefone, cliente_email, cliente_endereco, cliente_numero, cliente_complemento, cliente_bairro, cliente_cidade, cliente_cep, total, forma_pagamento, status, criado_em, atualizado_em, cliente_cpf, cliente_estado, tipo_entrega, taxa_entrega) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pendente', ?, ?, ?, ?, ?, ?)";
    
    $stmtPedido = $pdo->prepare($sqlPedido);
    $stmtPedido->execute([
        $tokenPedido,
        $cliente['nome'] ?? 'Cliente',
        $cliente['telefone'] ?? '',
        $cliente['email'] ?? '',
        $cliente['endereco'] ?? '',
        $cliente['numero'] ?? '',
        $cliente['complemento'] ?? '',
        $cliente['bairro'] ?? '',
        $cliente['cidade'] ?? '',
        $cliente['cep'] ?? '',
        $total,
        $cliente['pay'] ?? 'Pix',
        $agora,
        $agora,
        $cpfLimpo,
        $cliente['estado'] ?? '',
        $tipo_entrega,
        $taxa_entrega
    ]);

    $pedidoId = $pdo->lastInsertId();

    // 3. Inserir Itens (Com Snapshot de Nome e Imagem para Histórico Blindado)
    $sqlItem = "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario, produto_nome, produto_imagem) VALUES (?, ?, ?, ?, ?, ?)";
    $stmtItem = $pdo->prepare($sqlItem);

    foreach ($itens as $item) {
        $stmtItem->execute([
            $pedidoId,
            $item['id'] ?? 0,
            $item['quantidade'] ?? 1,
            $item['preco'] ?? 0,
            $item['nome'] ?? 'Produto Indisponível',
            $item['imagem'] ?? ''
        ]);
    }

    $pdo->commit();

    // 4. Webhooks (Caminho Absoluto para Robustez)
    try {
        $webhookPath = __DIR__ . '/../includes/webhooks_v2.php';
        if (file_exists($webhookPath)) {
            require_once $webhookPath;
            if (function_exists('dispararWebhookPedido')) {
                dispararWebhookPedido($pedidoId, $pdo);
            }
        }
    } catch (Throwable $e_hook) {
        $msgErr = "[" . date('Y-m-d H:i:s') . "] ❌ Erro de Invocação do Webhook: " . $e_hook->getMessage() . "\n";
        file_put_contents(__DIR__ . '/../tmp/sistema_logs.log', $msgErr, FILE_APPEND);
    }

    ob_end_clean();
    echo json_encode(['success' => true, 'message' => 'Sucesso', 'orderId' => $pedidoId, 'token' => $tokenPedido]);

} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log("❌ Erro Checkout: " . $e->getMessage());
    finalizarComErro('Erro ao salvar no banco de dados', $e->getMessage());
}
