<?php
/**
 * Correção forçada do banco de dados - AUTO EXECUTE
 */

// Executar automaticamente ao acessar
header('Content-Type: text/html; charset=utf-8');

$base_dir = dirname(__FILE__);
require_once $base_dir . '/includes/db.php';

echo "<h2>🔧 Corrigindo banco de dados...</h2>";
echo "<p style='color:gray'>Aguarde... executando correção automática.</p>";

try {
    // Forçar charset na conexão
    $pdo->exec("SET NAMES utf8mb4");
    $pdo->exec("SET CHARACTER SET utf8mb4");
    $pdo->exec("SET COLLATION_CONNECTION = 'utf8mb4_unicode_ci'");

    // DELETAR e REINSERIR com dados corretos
    $pdo->exec("DELETE FROM formas_pagamento");

    $inserir = $pdo->prepare("INSERT INTO formas_pagamento (nome, tipo, pix_tipo, pix_chave, instrucoes, ativo, criado_em, atualizado_em) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");

    $dados_pt = [
        ['PIX', 'pix', 'cpf', '12345678900', 'Pagamento via PIX. Use a chave CPF para transferencia.', 1],
        ['Dinheiro', 'dinheiro', NULL, NULL, 'Pagamento em dinheiro no local.', 1],
        ['Cartao de Debito', 'cartao', NULL, NULL, 'Pagamento com cartao de debito.', 1],
        ['Cartao de Credito', 'cartao', NULL, NULL, 'Pagamento com cartao de credito.', 1],
        ['Transferencia Bancaria', 'transferencia', NULL, NULL, 'Transferencia para conta bancaria.', 1],
    ];

    foreach ($dados_pt as $d) {
        $inserir->execute($d);
    }

    echo "<h3>✅ Formas de Pagamento corrigidas:</h3>";
    $stmt2 = $pdo->query("SELECT id, nome, tipo FROM formas_pagamento");
    $dados2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

    echo "<ul>";
    foreach ($dados2 as $row) {
        echo "<li><b>" . $row['nome'] . "</b> (" . $row['tipo'] . ")</li>";
    }
    echo "</ul>";

    echo "<meta http-equiv='refresh' content='2;url=admin/pagamentos.php'>";
    echo "<p style='color:green'>✅ <b>CORRIGIDO!</b> Redirecionando para-admin/pagamentos.php...</p>";

} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erro: " . $e->getMessage() . "</p>";
}
?>