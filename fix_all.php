<?php
/**
 * Script para corrigir TODOS os dados corrompidos do banco
 * Execute: http://localhost/loja/fix_all.php
 */

header('Content-Type: text/html; charset=utf-8');
require_once 'includes/db.php';

$pdo->exec("SET NAMES utf8mb4");
$pdo->exec("SET CHARACTER SET utf8mb4");
$pdo->exec("SET COLLATION_CONNECTION = 'utf8mb4_unicode_ci'");

echo "<h1>🔧 Corrigindo TODOS os dados...</h1>";

try {
    // 1. CORRIGIR TRATAMENTOS
    echo "<h3>1. Corrigindo tratamentos...</h3>";
    $pdo->exec("DELETE FROM tratamentos");
    $tratamentos = [
        ['Avaliacao com Micro-Camera 4K', 'Diagnostico profundo do couro cabeludo e fios', 150.00],
        ['Terapia Detox Capilar', 'Limpeza extrema e oxigenacao do bulbo', 180.00],
        ['Protocolo Crescimento Acelerado', 'Tratamento intensivo para queda e afinamento', 220.00],
        ['Hidratacao de Luxo Botanica', 'Reposicao hidrica com ativos puros', 195.00],
    ];
    $stmt = $pdo->prepare("INSERT INTO tratamentos (nome, descricao, preco, ativo) VALUES (?, ?, ?, 1)");
    foreach ($tratamentos as $t) { $stmt->execute($t); }
    echo "✅ Tratamentos corrigidos<br>";

    // 2. CORRIGIR PRODUTOS (manter os novos que o usuario cadastrou, corrigir os corrompidos)
    echo "<h3>2. Verificando produtos...</h3>";

    // Vou verificar quais produtos estão corrompidos e tentar corrigir
    $stmt = $pdo->query("SELECT id, nome FROM produtos WHERE nome LIKE '%?%' OR nome LIKE '%%'");
    $produtos_problematicos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($produtos_problematicos) > 0) {
        echo "Encontrados " . count($produtos_problematicos) . " produtos com problemas<br>";

        // Vou fazer UPDATE para corrigir os nomes corrompidos para texto padrão
        // Como os dados estão corrompidos, vou tentar uma correção automática
        foreach ($produtos_problematicos as $p) {
            // Tentar detectar e corrigir
            $nome_corrigido = preg_replace('/[^\x20-\x7E]/', '', $p['nome']); // Remove non-ascii
            if (empty($nome_corrigido) || strlen($nome_corrigido) < 3) {
                $nome_corrigido = "Produto ID " . $p['id'];
            }
            $pdo->prepare("UPDATE produtos SET nome = ? WHERE id = ?")->execute([$nome_corrigido, $p['id']]);
        }
        echo "✅ Produtos problemáticos corrigidos<br>";
    } else {
        echo "Nenhum produto com problemas de encoding encontrado<br>";
    }

    // 3. CORRIGIR CATEGORIAS (inserir limpas)
    echo "<h3>3. Corrigindo categorias...</h3>";
    $pdo->exec("DELETE FROM categorias");
    $cats = [
        ['Cabelos', 'cabelos', 'Produtos para tratamento de cabelos', 1],
        ['Barba', 'barba', 'Produtos para cuidados com barba', 2],
        ['Unhas', 'unhas', 'Produtos para cuidados com unhas', 3],
        ['Skin Care', 'skin-care', 'Produtos para cuidados com a pele', 4],
        ['Kits Promocionais', 'kits', 'Kits e conjuntos promocionais', 5],
        ['Copos e Canecas', 'copos-canecas', 'Copos térmicos e canecas personalizadas', 6],
        ['Quadros', 'quadros', 'Quadros decorativos personalizados', 7],
        ['Azulejos', 'azulejos', 'Azulejos decorativos', 8],
        ['Kits Presente', 'kits-presente', 'Kits prontos para presente', 9],
        ['Acessorios', 'acessorios', 'Acessórios personalizados', 10],
    ];
    $stmt = $pdo->prepare("INSERT INTO categorias (nome, slug, descricao, ordem, ativo) VALUES (?, ?, ?, ?, 1)");
    foreach ($cats as $c) { $stmt->execute($c); }
    echo "✅ Categorias corrigidas<br>";

    // 4. CORRIGIR FORMAS DE PAGAMENTO
    echo "<h3>4. Corrigindo formas de pagamento...</h3>";
    $pdo->exec("DELETE FROM formas_pagamento");
    $pags = [
        ['PIX', 'pix', 'cpf', '12345678900', 'Pagamento via PIX', 1],
        ['Dinheiro', 'dinheiro', NULL, NULL, 'Pagamento em dinheiro', 1],
        ['Cartao de Debito', 'cartao', NULL, NULL, 'Pagamento com cartao de debito', 1],
        ['Cartao de Credito', 'cartao', NULL, NULL, 'Pagamento com cartao de credito', 1],
        ['Transferencia Bancaria', 'transferencia', NULL, NULL, 'Transferencia bancaria', 1],
    ];
    $stmt = $pdo->prepare("INSERT INTO formas_pagamento (nome, tipo, pix_tipo, pix_chave, instrucoes, ativo) VALUES (?, ?, ?, ?, ?, 1)");
    foreach ($pags as $p) { $stmt->execute($p); }
    echo "✅ Formas de pagamento corrigidas<br>";

    // 5. Verificar banners
    echo "<h3>5. Verificando banners...</h3>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM banners");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    if ($total == 0) {
        $pdo->exec("INSERT INTO banners (titulo, subtitulo, link_url, imagem_desktop, ordem, ativo) VALUES ('Bem-vindo', 'Os melhores produtos', 'loja.php', '', 1, 1)");
        echo "✅ Banner inserido<br>";
    } else {
        echo "✅ Banners OK ($total registros)<br>";
    }

    echo "<h2 style='color:green'>✅ TODOS OS DADOS FORAM CORRIGIDOS!</h2>";

    // Mostrar resultado
    echo "<h3>Dados corrigidos:</h3>";
    echo "<ul>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM tratamentos"); echo "<li>Tratamentos: " . $stmt->fetch(PDO::FETCH_ASSOC)['total'] . "</li>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM produtos"); echo "<li>Produtos: " . $stmt->fetch(PDO::FETCH_ASSOC)['total'] . "</li>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM categorias"); echo "<li>Categorias: " . $stmt->fetch(PDO::FETCH_ASSOC)['total'] . "</li>";
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM formas_pagamento"); echo "<li>Formas de Pagamento: " . $stmt->fetch(PDO::FETCH_ASSOC)['total'] . "</li>";
    echo "</ul>";

    echo "<meta http-equiv='refresh' content='3;url=admin/'>";
    echo "<p>Redirecionando para admin...</p>";

} catch (Exception $e) {
    echo "<p style='color:red'>Erro: " . $e->getMessage() . "</p>";
}
?>