<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!validarRateLimit('search', 30, 60)) {
    echo json_encode(['erro' => 'Muitas requisições. Aguarde.']);
    exit;
}

$term = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($term) < 2) {
    echo json_encode([]);
    exit;
}

$pdo = database();
$searchTerm = "%{$term}%";

$stmt = $pdo->prepare("
    SELECT p.id, p.nome, p.preco, p.precoPromocional, p.id_categoria,
           c.nome as categoria_nome, f.caminho as imagem
    FROM produtos p
    LEFT JOIN categorias c ON p.id_categoria = c.id
    LEFT JOIN (
        SELECT produto_id, MIN(caminho) as caminho
        FROM produto_imagens
        GROUP BY produto_id
    ) f ON p.id = f.produto_id
    WHERE p.ativo = 1 
      AND (p.nome LIKE :search 
           OR p.descricaoGeral LIKE :search 
           OR p.sku LIKE :search
           OR c.nome LIKE :search)
    ORDER BY 
        CASE WHEN p.nome LIKE :exact THEN 0 ELSE 1 END,
        p.nome ASC
    LIMIT 8
");

$stmt->execute([
    ':search' => $searchTerm,
    ':exact' => $searchTerm
]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(array_map(function($p) {
    return [
        'id' => (int)$p['id'],
        'nome' => $p['nome'],
        'preco' => (float)($p['precoPromocional'] ?: $p['preco']),
        'categoria' => $p['categoria_nome'] ?: '',
        'imagem' => $p['imagem'] ?: ''
    ];
}, $results));