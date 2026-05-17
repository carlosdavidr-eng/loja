<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'includes/db.php';

$pdo->exec("SET NAMES utf8mb4");

$tabelas = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

echo "RESUMO DO BANCO DE DADOS\n";
echo "=======================\n\n";

foreach ($tabelas as $tabela) {
    $total = $pdo->query("SELECT COUNT(*) FROM $tabela")->fetchColumn();
    echo "$tabela: $total registros\n";
}

echo "\n=======================\n";
echo "Tabela tratamentos (verificação):\n";
$trat = $pdo->query("SELECT nome, descricao, preco FROM tratamentos")->fetchAll(PDO::FETCH_ASSOC);
foreach ($trat as $t) {
    echo "- {$t['nome']}: R\$ {$t['preco']}\n";
}

echo "\nTabela categorias (verificação):\n";
$cats = $pdo->query("SELECT nome FROM categorias")->fetchAll(PDO::FETCH_ASSOC);
foreach ($cats as $c) {
    echo "- {$c['nome']}\n";
}

echo "\nTabela formas_pagamento (verificação):\n";
$pags = $pdo->query("SELECT nome, tipo FROM formas_pagamento")->fetchAll(PDO::FETCH_ASSOC);
foreach ($pags as $p) {
    echo "- {$p['nome']} ({$p['tipo']})\n";
}
?>