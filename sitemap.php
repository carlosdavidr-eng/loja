<?php
/**
 * Sitemap Generator
 * Cria sitemap.xml para SEO
 */

require_once 'includes/config.php';
require_once 'includes/db.php';

header('Content-Type: application/xml; charset=utf-8');

$xml = '<?xml version="1.0" encoding="UTF-8"?>';
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

// Homepage
$xml .= '<url>';
$xml .= '<loc>' . BASE_URL . '</loc>';
$xml .= '<changefreq>daily</changefreq>';
$xml .= '<priority>1.0</priority>';
$xml .= '</url>';

// Static pages
$staticPages = [
    ['url' => 'loja.php', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['url' => 'sobre-nos.php', 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['url' => 'contato.php', 'priority' => '0.6', 'changefreq' => 'monthly'],
    ['url' => 'faq.php', 'priority' => '0.6', 'changefreq' => 'monthly'],
    ['url' => 'wishlist.php', 'priority' => '0.5', 'changefreq' => 'weekly'],
    ['url' => 'cart.php', 'priority' => '0.5', 'changefreq' => 'weekly'],
    ['url' => 'politica-privacidade.php', 'priority' => '0.4', 'changefreq' => 'yearly'],
    ['url' => 'termos.php', 'priority' => '0.4', 'changefreq' => 'yearly'],
];

foreach ($staticPages as $page) {
    $xml .= '<url>';
    $xml .= '<loc>' . rtrim(BASE_URL, '/') . '/' . $page['url'] . '</loc>';
    $xml .= '<changefreq>' . $page['changefreq'] . '</changefreq>';
    $xml .= '<priority>' . $page['priority'] . '</priority>';
    $xml .= '</url>';
}

// Categories
try {
    $stmt = $pdo->query("SELECT slug, atualizado_em FROM categorias WHERE ativo = 1 ORDER BY id");
    while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $xml .= '<url>';
        $xml .= '<loc>' . rtrim(BASE_URL, '/') . '/loja.php?categoria=' . urlencode($cat['slug']) . '</loc>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.8</priority>';
        if ($cat['atualizado_em']) {
            $xml .= '<lastmod>' . date('Y-m-d', strtotime($cat['atualizado_em'])) . '</lastmod>';
        }
        $xml .= '</url>';
    }
} catch (Exception $e) {}

// Products
try {
    $stmt = $pdo->query("SELECT id, criado_em, atualizado_em FROM produtos WHERE ativo = 1 ORDER BY id DESC LIMIT 1000");
    while ($prod = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $xml .= '<url>';
        $xml .= '<loc>' . rtrim(BASE_URL, '/') . '/produto.php?id=' . $prod['id'] . '</loc>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.7</priority>';
        $updated = $prod['atualizado_em'] ?: $prod['criado_em'];
        if ($updated) {
            $xml .= '<lastmod>' . date('Y-m-d', strtotime($updated)) . '</lastmod>';
        }
        $xml .= '</url>';
    }
} catch (Exception $e) {}

$xml .= '</urlset>';

echo $xml;