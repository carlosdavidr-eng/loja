<?php
require_once 'env_loader.php';

define('WEBHOOK_URL', getenv('WEBHOOK_URL') ?: 'https://autowebhook.appsoftbrazil.app.br/webhook/pedidofeito');
define('WEBHOOK_SECRET', getenv('WEBHOOK_SECRET') ?: '');

function base64UrlEncode($data) {
    return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
}

function generateJWT($payload) {
    if (!isset($payload['iat'])) $payload['iat'] = time();
    $header = base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
    $base64UrlPayload = base64UrlEncode(json_encode($payload));
    $signature = hash_hmac('sha256', $header . "." . $base64UrlPayload, WEBHOOK_SECRET, true);
    return $header . "." . $base64UrlPayload . "." . base64UrlEncode($signature);
}

function formatarMoeda($valor) {
    return 'R$ ' . number_format((float)$valor, 2, ',', '.');
}

function normalizarTelefone($tel) {
    $numeros = preg_replace('/\D/', '', $tel);
    if (strlen($numeros) === 10 || strlen($numeros) === 11) return '55' . $numeros;
    return (strpos($numeros, '55') === 0) ? $numeros : '55' . $numeros;
}

function dispararWebhookPedido($pedidoId, $pdo) {
    $log = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'sistema_logs.log';
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
        $stmt->execute([$pedidoId]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$p) return false;

        $stmtI = $pdo->prepare("SELECT ip.*, COALESCE(p.nome, ip.produto_nome) as item_nome FROM itens_pedido ip LEFT JOIN produtos p ON ip.produto_id = p.id WHERE ip.pedido_id = ?");
        $stmtI->execute([$pedidoId]);
        $itensDB = $stmtI->fetchAll(PDO::FETCH_ASSOC);

        $itensDesc = ""; $itensJson = [];
        foreach ($itensDB as $i) {
            $nome = $i['item_nome'] ?? 'Produto';
            $quant = (int)$i['quantidade'];
            $preco = (float)$i['preco_unitario'];
            $itensDesc .= "{$quant}x {$nome} (" . formatarMoeda($preco) . ")\n";
            $itensJson[] = [
                'id' => (int)$i['id'],
                'pedido_id' => (int)$pedidoId,
                'produto_id' => (int)$i['produto_id'],
                'quantidade' => $quant,
                'preco_unitario' => number_format($preco, 2, '.', ''),
                'produto_nome' => $nome,
                'subtotal' => number_format($quant * $preco, 2, '.', '')
            ];
        }

        $taxa  = (float)($p['taxa_entrega'] ?? 0);
        $total = (float)$p['total'];
        $troco = (float)($p['troco_para'] ?? 0);

        // PAYLOAD EM FORMATO ESTRITO (Solicitado pelo Usuario)
        $payload = [
            'status'           => 'pendente',
            'nome_cliente'     => $p['cliente_nome'],
            'telefone'         => normalizarTelefone($p['cliente_telefone']),
            'email'            => $p['cliente_email'] ?? '',
            'endereco'         => $p['cliente_endereco'] . ($p['cliente_numero'] ? ", " . $p['cliente_numero'] : "") . ($p['cliente_complemento'] ? " - " . $p['cliente_complemento'] : ""),
            'bairro'           => $p['cliente_bairro'] ?? '',
            'cidade'           => $p['cliente_cidade'] ?? '',
            'referencia'       => $p['observacoes'] ?? '',
            'tipo_entrega'     => (stripos($p['tipo_entrega'] ?? '', 'Motoboy') !== false) ? 'entrega' : 'retirada',
            'forma_pagamento'  => $p['forma_pagamento'],
            'troco_para'       => formatarMoeda($troco),
            'subtotal'         => formatarMoeda($total - $taxa),
            'desconto'         => 'R$ 0,00',
            'taxa_entrega'     => formatarMoeda($taxa),
            'total'            => formatarMoeda($total),
            'observacoes'      => $p['observacoes'] ?? '',
            'itens_descritivo' => trim($itensDesc),
            'itens_json'       => $itensJson
        ];

        // Geração do JWT
        $jwt = generateJWT(['site' => 'loja', 'pedidoId' => (int)$pedidoId]);
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);

        $httpCode = 0;
        $response = "";
        $sslVerify = defined('AMBIENTE') && AMBIENTE === 'producao';

        if (function_exists('curl_init')) {
            $ch = curl_init(WEBHOOK_URL);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $json,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $jwt],
                CURLOPT_TIMEOUT => 15,
                CURLOPT_SSL_VERIFYPEER => $sslVerify,
                CURLOPT_SSL_VERIFYHOST => $sslVerify ? 2 : 0
            ]);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
        } else {
            $sslOpts = $sslVerify ? [
                'verify_peer' => true,
                'verify_peer_name' => true
            ] : [
                'verify_peer' => false,
                'verify_peer_name' => false
            ];
            $opts = [
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/json\r\nAuthorization: Bearer $jwt\r\n",
                    'content' => $json,
                    'timeout' => 15,
                    'ignore_errors' => true
                ],
                'ssl' => $sslOpts
            ];
            $context = stream_context_create($opts);
            $response = @file_get_contents(WEBHOOK_URL, false, $context);
            if (isset($http_response_header)) {
                preg_match('{HTTP\/\S*\s(\d+)}', $http_response_header[0], $matches);
                $httpCode = (int)$matches[1];
            }
        }

        $msg = "[".date('Y-m-d H:i:s')."] Webhook #{$pedidoId}: HTTP {$httpCode} | Sincronizado com Layout Cliente\n";
        error_log($msg, 3, $log);

        return ($httpCode >= 200 && $httpCode < 300);

    } catch (Throwable $t) {
        error_log("[".date('Y-m-d H:i:s')."] ❌ Erro Sincronização #{$pedidoId}: " . $t->getMessage() . "\n", 3, $log);
        return false;
    }
}

/**
 * 🔑 Dispara Webhook para Recuperação de Senha
 */
function dispararWebhookRecuperacao($email, $link, $pdo) {
    try {
        // Garantia: Registrar link no log local também
        if (function_exists('registrar_log')) {
            registrar_log("🔔 Webhook Recuperação disparado para [{$email}]");
        }

        $payload = [
            'acao' => 'recuperar_senha',
            'email' => $email,
            'link_recuperacao' => $link,
            'timestamp' => date('Y-m-d H:i:s'),
            'site' => 'loja'
        ];

        $jwt = generateJWT(['site' => 'loja', 'email' => $email, 'tipo' => 'auth']);
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $sslVerify = defined('AMBIENTE') && AMBIENTE === 'producao';

        if (function_exists('curl_init')) {
            $ch = curl_init(WEBHOOK_URL);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $json,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $jwt],
                CURLOPT_TIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => $sslVerify,
                CURLOPT_SSL_VERIFYHOST => $sslVerify ? 2 : 0
            ]);
            $res = curl_exec($ch);
            curl_close($ch);
        }
        return true; // Retornamos true para não travar o fluxo do usuário se o e-mail atrasar
    } catch (Throwable $t) {
        error_log("Erro Webhook Recuperação: " . $t->getMessage());
        return false;
    }
}
