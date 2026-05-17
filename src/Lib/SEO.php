<?php
/**
 * SEO Helper - Gera meta tags e structured data
 */

namespace src\Lib;

class SEO {
    public static function generateProductSchema(array $produto): string {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $produto['nome'] ?? '',
            'image' => [$produto['imagem'] ?? ''],
            'description' => strip_tags($produto['descricaoGeral'] ?? ''),
            'sku' => $produto['sku'] ?? $produto['id'] . '_athos',
            'brand' => [
                '@type' => 'Brand',
                'name' => 'Athos Artes'
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => BASE_URL . 'produto.php?id=' . $produto['id'],
                'priceCurrency' => 'BRL',
                'price' => (float)($produto['preco'] ?? 0),
                'availability' => 'https://schema.org/InStock',
                'itemCondition' => 'https://schema.org/NewCondition'
            ]
        ];

        if (!empty($produto['preco_antigo']) && $produto['preco_antigo'] > $produto['preco']) {
            $schema['offers']['priceSpecification'] = [
                '@type' => 'UnitPriceSpecification',
                'price' => (float)$produto['preco_antigo'],
                'priceCurrency' => 'BRL',
                'valueAddedTaxIncluded' => false
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES);
    }

    public static function generateBreadcrumbSchema(array $items): string {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => []
        ];

        foreach ($items as $index => $item) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'] ?? ''
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES);
    }

    public static function generateOrganizationSchema(): string {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Store',
            'name' => 'Athos Artes - Presentes Personalizados',
            'description' => 'Especialistas em presentes personalizados criativos. Canecas, quadros, garrafas térmicas e lembranças especiais.',
            'url' => BASE_URL,
            'logo' => BASE_URL . 'public/logo-athos-artes.svg',
            'telephone' => '+5521966539999',
            'email' => 'meupedido@aquitemcaneca.com',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Rio de Janeiro',
                'addressRegion' => 'RJ',
                'addressCountry' => 'BR'
            ],
            'priceRange' => '$$',
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '18:00'
            ],
            'sameAs' => [
                'https://www.instagram.com/aquitemcaneca'
            ]
        ];

        return json_encode($schema, JSON_UNESCAPED_SLASHES);
    }

    public static function generateArticleSchema(string $title, string $description, string $url, ?string $image = null): string {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $title,
            'description' => $description,
            'url' => $url,
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Athos Artes',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => BASE_URL . 'public/logo-athos-artes.svg'
                ]
            ]
        ];

        if ($image) {
            $schema['image'] = $image;
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES);
    }

    public static function generateFAQSchema(array $faqs): string {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => []
        ];

        foreach ($faqs as $faq) {
            $schema['mainEntity'][] = [
                '@type' => 'Question',
                'name' => $faq['pergunta'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['resposta']
                ]
            ];
        }

        return json_encode($schema, JSON_UNESCAPED_SLASHES);
    }

    public static function openGraphTags(string $title, string $description, string $url, ?string $image = null, string $type = 'website'): string {
        $html = '<meta property="og:type" content="' . $type . '">' . PHP_EOL;
        $html .= '<meta property="og:title" content="' . htmlspecialchars($title) . '">' . PHP_EOL;
        $html .= '<meta property="og:description" content="' . htmlspecialchars($description) . '">' . PHP_EOL;
        $html .= '<meta property="og:url" content="' . $url . '">' . PHP_EOL;
        $html .= '<meta property="og:site_name" content="Athos Artes">' . PHP_EOL;
        
        if ($image) {
            $html .= '<meta property="og:image" content="' . $image . '">' . PHP_EOL;
            $html .= '<meta property="og:image:width" content="1200">' . PHP_EOL;
            $html .= '<meta property="og:image:height" content="630">' . PHP_EOL;
            $html .= '<meta property="og:image:alt" content="' . htmlspecialchars($title) . '">' . PHP_EOL;
        }

        return $html;
    }

    public static function twitterCard(string $title, string $description, ?string $image = null): string {
        $html = '<meta name="twitter:card" content="summary_large_image">' . PHP_EOL;
        $html .= '<meta name="twitter:title" content="' . htmlspecialchars($title) . '">' . PHP_EOL;
        $html .= '<meta name="twitter:description" content="' . htmlspecialchars($description) . '">' . PHP_EOL;
        $html .= '<meta name="twitter:site" content="@aquitemcaneca">' . PHP_EOL;
        
        if ($image) {
            $html .= '<meta name="twitter:image" content="' . $image . '">' . PHP_EOL;
        }

        return $html;
    }

    public static function canonicalTag(string $url): string {
        return '<link rel="canonical" href="' . $url . '">' . PHP_EOL;
    }

    public static function metaRobots(bool $index = true, bool $follow = true): string {
        $content = '';
        if (!$index) $content .= 'noindex';
        if (!$follow) $content .= ($content ? ', ' : '') . 'nofollow';
        if (!$index || !$follow) {
            return '<meta name="robots" content="' . $content . '">' . PHP_EOL;
        }
        return '';
    }
}