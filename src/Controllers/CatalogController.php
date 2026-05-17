<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\CatalogModel;
use PDO;

/**
 * 🚀 CatalogController - Loja
 * Gerencia a geração do Feed XML para o Facebook Catalog.
 */
class CatalogController {
    private CatalogModel $model;

    public function __construct(PDO $pdo) {
        $this->model = new CatalogModel($pdo);
    }

    /**
     * Renderiza o Feed XML formatado.
     */
    public function renderizarFeed(): void {
        $produtos = $this->model->obterProdutosParaFeed();
        $baseUrl = defined('BASE_URL') ? BASE_URL : 'https://' . $_SERVER['HTTP_HOST'] . '/';
        $siteName = defined('SITE_NAME') ? SITE_NAME : 'Loja';

        header('Content-Type: application/rss+xml; charset=utf-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">';
        echo '<channel>';
        echo '<title>' . htmlspecialchars($siteName) . ' - Catálogo de Produtos</title>';
        echo '<link>' . htmlspecialchars($baseUrl) . '</link>';
        echo '<description>Feed de produtos dinâmico para Facebook e Instagram Shopping.</description>';

        foreach ($produtos as $p) {
            $link = $baseUrl . 'produto.php?id=' . $p['id'];
            
            // Tratamento da Imagem: Se for relativa, torna absoluta
            $imagem = $p['imagem'];
            if (!filter_var($imagem, FILTER_VALIDATE_URL)) {
                $imagem = $baseUrl . $imagem;
            }

            $preco = number_format((float)$p['preco'], 2, '.', '') . ' BRL';
            $descricao = !empty($p['descricaoGeral']) ? $p['descricaoGeral'] : 'Produto premium Loja.';

            echo '<item>';
            echo '<g:id>' . $p['id'] . '_studio_vida</g:id>';
            echo '<g:title><![CDATA[' . $p['nome'] . ']]></g:title>';
            echo '<g:description><![CDATA[' . strip_tags($descricao) . ']]></g:description>';
            echo '<g:link>' . htmlspecialchars($link) . '</g:link>';
            echo '<g:image_link>' . htmlspecialchars($imagem) . '</g:image_link>';
            echo '<g:brand>Loja</g:brand>';
            echo '<g:condition>new</g:condition>';
            echo '<g:availability>in stock</g:availability>';
            echo '<g:price>' . $preco . '</g:price>';
            
            if (!empty($p['categoria_nome'])) {
                echo '<g:product_type><![CDATA[' . $p['categoria_nome'] . ']]></g:product_type>';
            }
            
            if (!empty($p['preco_antigo']) && $p['preco_antigo'] > $p['preco']) {
                $precoAntigo = number_format((float)$p['preco_antigo'], 2, '.', '') . ' BRL';
                echo '<g:sale_price>' . $preco . '</g:sale_price>';
                echo '<g:price>' . $precoAntigo . '</g:price>'; // O preço normal vai no g:price se houver sale
            }
            
            echo '</item>';
        }

        echo '</channel>';
        echo '</rss>';
    }
}
