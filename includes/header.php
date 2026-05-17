<?php 
require_once 'config.php';
require_once __DIR__ . '/db.php';

// Buscar categorias hierárquicas para o menu (sem usar Model para evitar problemas de namespace)
$categorias_menu = [];
if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT * FROM categorias WHERE ativo = 1 AND categoria_pai_id IS NULL ORDER BY ordem ASC LIMIT 5");
        $cats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($cats as $cat) {
            $cat['filhos'] = [];
            $stmt2 = $pdo->prepare("SELECT * FROM categorias WHERE ativo = 1 AND categoria_pai_id = ? ORDER BY ordem ASC");
            $stmt2->execute([$cat['id']]);
            $cat['filhos'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
            $categorias_menu[] = $cat;
        }
    } catch (Exception $e) {
        error_log("Erro ao carregar categorias no header: " . $e->getMessage());
    }
}

// Meta Pixel: Preparação de Dados para Advanced Matching
$pixel_user_info = [];
if (isset($_SESSION['user_id']) && isset($pdo)) {
    try {
        $stmt = $pdo->prepare("SELECT nome, email, telefone, cidade, estado, cep FROM clientes WHERE usuario_id = ? LIMIT 1");
        $stmt->execute([$_SESSION['user_id']]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($client) {
            $nome_partes = explode(' ', trim($client['nome']), 2);
            $pixel_user_info = [
                'em' => strtolower(trim($client['email'])),
                'ph' => preg_replace('/\D/', '', $client['telefone']),
                'fn' => strtolower(trim($nome_partes[0])),
                'ln' => isset($nome_partes[1]) ? strtolower(trim($nome_partes[1])) : '',
                'ct' => strtolower(trim($client['cidade'])),
                'st' => strtolower(trim($client['estado'])),
                'zp' => preg_replace('/\D/', '', $client['cep'])
            ];
        }
    } catch (Exception $e) { /* falha silenciosa */ }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" class="overflow-x-hidden h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="3o37i0w7ld7quo3j6fqy9ouf0to6v6" />
    <link rel="icon" type="image/svg+xml" href="<?php echo asset('public/favicon.png'); ?>">
    
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');

    fbq('init', '<?php echo META_PIXEL_ID; ?>', <?php echo !empty($pixel_user_info) ? json_encode($pixel_user_info) : '{}'; ?>);
    fbq('track', 'PageView');

    <?php if (isset($_SESSION['pixel_new_user']) && $_SESSION['pixel_new_user']): ?>
        fbq('track', 'CompleteRegistration', { content_name: 'Cadastro Athos Artes', status: true });
        <?php unset($_SESSION['pixel_new_user']); ?>
    <?php endif; ?>
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=<?php echo META_PIXEL_ID; ?>&ev=PageView&noscript=1"
    /></noscript>
    
    <!-- Meta Data Strategy -->
    <meta property="product:condition" content="new">
    <meta property="product:brand" content="Athos Artes">
    <meta property="product:price:currency" content="BRL">

    <!-- Schema.org (JSON-LD) - E-commerce -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Store",
      "name": "Athos Artes - Presentes Personalizados",
      "image": "<?php echo BASE_URL; ?>public/logo-athos-artes.svg",
      "url": "<?php echo BASE_URL; ?>",
      "telephone": "+5521966539999",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Rio de Janeiro",
        "addressRegion": "RJ",
        "addressCountry": "BR"
      },
      "priceRange": "$$"
    }
    </script>

    <meta name="csrf-token" content="<?php echo $_SESSION['token_csrf'] ?? ''; ?>">
    <title><?php echo isset($page_title) ? $page_title : SITE_NAME . " | Presentes Personalizados"; ?></title>
    <?php if (isset($page_description)): ?>
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <?php else: ?>
    <meta name="description" content="Athos Artes - Presentes personalizados criativos. Canecas, quadros, garrafas térmicas e lembranças especiais para transformar momentos em memórias.">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo BASE_URL . basename($_SERVER['SCRIPT_NAME']); ?><?php echo isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>">
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title : SITE_NAME; ?>">
    <meta property="og:description" content="<?php echo isset($page_description) ? htmlspecialchars($page_description) : "Presentes personalizados criativos."; ?>">
    <?php 
        $og_image = BASE_URL . "public/logo-athos-artes.svg";
        if (isset($produto['imagem'])) {
            $og_image = (strpos($produto['imagem'], 'http') === 0) ? $produto['imagem'] : BASE_URL . $produto['imagem'];
        }
    ?>
    <meta property="og:image" content="<?php echo $og_image; ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="<?php echo isset($page_title) ? $page_title : SITE_NAME; ?>">
    <meta property="twitter:description" content="<?php echo isset($page_description) ? htmlspecialchars($page_description) : "Presentes personalizados criativos."; ?>">
    <meta property="twitter:image" content="<?php echo $og_image; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>public/favicon.png">
    
    <!-- Design System -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/tailwind.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@700;800;900&family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/themes.css?v=1.0.2">
    
    <!-- Interatividade -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        #cart-count {
            box-shadow: 0 4px 12px rgba(75, 44, 32, 0.5);
            transform: translate(25%, -25%);
            border: 2px solid var(--header-bg) !important;
        }

        @media (max-width: 1023px) {
            .mobile-hide { display: none !important; }
            #main-nav { padding-left: 1rem !important; padding-right: 1rem !important; }
        }

        
        /* Categoria Badge */
        .cat-badge {
            background: var(--brand-accent);
            color: white;
            font-size: 8px;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 4px;
            font-weight: 700;
        }

        /* Mobile Nav */
        #mobile-menu-content .mobile-nav-link {
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-subtle);
        }
    </style>
</head>
<body class="selection:bg-brand-primary selection:text-white overflow-x-hidden min-h-full">

<div class="grain-overlay"></div>
<div id="cursor-glow" class="hidden lg:block"></div>

<!-- Navbar Athos Artes -->
<nav id="main-nav" class="fixed top-0 left-0 right-0 bg-header/95 backdrop-blur-md border-b border-main/20 py-3 px-6 transition-all duration-500 z-nav">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <!-- Logo -->
        <a href="<?php echo BASE_URL; ?>" class="flex items-center">
            <img src="<?php echo BASE_URL; ?>public/logo-athos-artes.svg" alt="Athos Artes" class="h-10 md:h-12 w-auto">
        </a>

        <!-- Desktop Nav - Menu Simplificado -->
        <div class="hidden lg:flex items-center gap-8">
            <a href="<?php echo BASE_URL; ?>" class="text-sm font-semibold text-main hover:text-brand-primary transition-colors">Início</a>
            <a href="<?php echo BASE_URL; ?>loja.php" class="text-sm font-semibold text-main hover:text-brand-primary transition-colors">Produtos</a>
            
            <?php 
            // Mostrar apenas as primeiras 5 categorias principais
            $menuCats = array_slice($categorias_menu, 0, 5);
            foreach ($menuCats as $cat): 
            ?>
                <?php if (!empty($cat['filhos'])): ?>
                <div class="relative group">
                    <a href="<?php echo BASE_URL; ?>loja.php?categoria=<?php echo $cat['slug'] ?? $cat['id']; ?>" 
                       class="text-sm font-semibold text-main hover:text-brand-primary transition-colors flex items-center gap-1">
                        <?php echo htmlspecialchars($cat['nome']); ?>
                        <i data-lucide="chevron-down" class="w-3 h-3"></i>
                    </a>
                    <div class="absolute top-full left-0 mt-2 min-w-[200px] bg-card/95 backdrop-blur-md border border-main/20 rounded-xl shadow-2xl p-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-2 group-hover:translate-y-0">
                        <?php foreach ($cat['filhos'] as $sub): ?>
                            <a href="<?php echo BASE_URL; ?>loja.php?categoria=<?php echo $sub['slug'] ?? $sub['id']; ?>" 
                               class="block px-4 py-2 text-sm text-main hover:text-brand-primary hover:bg-main/5 rounded-lg transition-all">
                                <?php echo htmlspecialchars($sub['nome']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?php echo BASE_URL; ?>loja.php?categoria=<?php echo $cat['slug'] ?? $cat['id']; ?>" 
                   class="text-sm font-semibold text-main hover:text-brand-primary transition-colors">
                    <?php echo htmlspecialchars($cat['nome']); ?>
                </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Actions Right -->
        <div class="flex items-center gap-3">
            <!-- Search Toggle -->
            <button id="search-toggle" class="p-2 text-main hover:text-brand-primary transition-colors" title="Buscar">
                <i data-lucide="search" class="w-5 h-5"></i>
            </button>

            <!-- Wishlist -->
            <a href="<?php echo htmlspecialchars(BASE_URL); ?>wishlist.php" title="Lista de Desejos" class="relative p-2 text-main hover:text-brand-primary transition-colors">
                <i data-lucide="heart" class="w-5 h-5"></i>
                <span id="wishlist-count" class="absolute -top-1 -right-1 bg-pink-500 text-white text-[9px] font-bold w-5 h-5 rounded-full flex items-center justify-center">0</span>
            </a>

            <!-- Cart -->
            <a href="<?php echo htmlspecialchars(BASE_URL); ?>cart.php" title="Sacola" class="relative p-2 text-main hover:text-brand-primary transition-colors">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                <span id="cart-count" class="absolute -top-1 -right-1 bg-brand-primary text-white text-[9px] font-bold w-5 h-5 rounded-full flex items-center justify-center">0</span>
            </a>

            <!-- User -->
            <a href="<?php echo BASE_URL; ?>login.php" title="Conta" class="p-2 text-main hover:text-brand-primary transition-colors">
                <i data-lucide="user" class="w-5 h-5"></i>
            </a>

            <!-- Mobile Toggle -->
            <button id="mobile-menu-btn" class="lg:hidden p-2 text-main hover:text-brand-primary">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Barra de Sacola Flutuante -->
<div id="floating-cart-bar" class="fixed bottom-8 left-4 right-4 z-[999999] transition-all duration-700 translate-y-[200%] opacity-0 pointer-events-none" style="display: none;">
    <div class="max-w-md mx-auto">
        <div class="bg-card backdrop-blur-3xl border border-brand-primary/30 p-2.5 md:p-3 rounded-full shadow-[0_20px_50px_rgba(0,0,0,0.3)] flex items-center justify-between gap-2 px-4">
            <a href="<?php echo BASE_URL; ?>cart.php" class="flex items-center gap-3 overflow-hidden">
                <div class="relative w-11 h-11 bg-brand-primary rounded-full flex items-center justify-center text-white shrink-0 shadow-lg">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span id="floating-cart-count" class="absolute -top-1 -right-1 bg-white text-brand-primary text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center shadow-md border border-brand-primary">0</span>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <p class="text-[8px] font-black text-brand-primary uppercase tracking-widest truncate">Sua Sacola</p>
                    <p id="floating-cart-total" class="text-base font-bold text-main tracking-tighter leading-none truncate">R$ 0,00</p>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>checkout.php" class="h-11 px-6 bg-brand-primary text-white rounded-full font-black uppercase tracking-widest text-[9px] shadow-lg flex items-center justify-center gap-2 whitespace-nowrap shrink-0">
                FINALIZAR <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</div>

<!-- Mobile Menu -->
<div id="mobile-menu" class="fixed inset-0 invisible z-over flex justify-end">
    <div id="mobile-menu-overlay" class="absolute inset-0 bg-black/80 opacity-0 transition-opacity duration-500 pointer-events-none"></div>
    <div id="mobile-menu-content" class="relative w-[85%] h-full bg-card backdrop-blur-md translate-x-full transition-transform duration-500 p-6 flex flex-col z-10 overflow-y-auto">
        <div class="flex justify-between items-center pb-4">
            <img src="<?php echo BASE_URL; ?>public/logo-athos-artes.svg" alt="Athos Artes" class="h-8">
            <button id="mobile-menu-close" class="text-main hover:text-brand-primary">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        
        <nav class="flex-1">
            <a href="<?php echo BASE_URL; ?>" class="mobile-nav-link block text-base font-semibold text-main hover:text-brand-primary">Início</a>
            <a href="<?php echo BASE_URL; ?>loja.php" class="mobile-nav-link block text-base font-semibold text-main hover:text-brand-primary">Produtos</a>
            
            <?php foreach (array_slice($categorias_menu, 0, 5) as $cat): ?>
                <div class="mobile-nav-link">
                    <a href="<?php echo BASE_URL; ?>loja.php?categoria=<?php echo $cat['slug'] ?? $cat['id']; ?>" class="text-base font-semibold text-main hover:text-brand-primary">
                        <?php echo htmlspecialchars($cat['nome']); ?>
                    </a>
                    <?php if (!empty($cat['filhos'])): ?>
                        <div class="ml-4 mt-2 flex flex-col gap-2">
                            <?php foreach ($cat['filhos'] as $sub): ?>
                                <a href="<?php echo BASE_URL; ?>loja.php?categoria=<?php echo $sub['slug'] ?? $sub['id']; ?>" 
                                   class="text-sm text-muted hover:text-brand-primary">
                                    <?php echo htmlspecialchars($sub['nome']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="pt-4 border-t border-main/20 flex flex-col gap-3">
            <a href="<?php echo BASE_URL; ?>cart.php" class="flex items-center gap-3 text-main hover:text-brand-primary">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                Sacola
            </a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?php echo BASE_URL; ?>cliente.php" class="btn-studio-primary text-center">Minha Conta</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>login.php" class="btn-studio-primary text-center">Entrar</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Global Search Modal -->
<div id="search-modal" class="fixed inset-0 invisible z-[200] flex items-start justify-center pt-20 md:pt-32 px-4">
    <div id="search-overlay" class="absolute inset-0 bg-black/80 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>
    <div class="relative w-full max-w-2xl bg-card border border-main rounded-3xl shadow-2xl overflow-hidden transform scale-95 opacity-0 transition-all duration-300" id="search-container">
        <div class="p-6 border-b border-main">
            <div class="relative">
                <input type="text" id="global-search-input" placeholder="Buscar produtos..." 
                    class="w-full h-14 pl-14 pr-6 bg-subtle border-2 border-main rounded-2xl text-lg text-main placeholder:text-muted/50 focus:border-brand-primary focus:outline-none transition-all">
                <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-muted"></i>
                <button id="close-search" class="absolute right-4 top-1/2 -translate-y-1/2 p-2 text-muted hover:text-main transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
        <div id="search-results" class="max-h-[60vh] overflow-y-auto p-4">
            <div class="text-center py-12 text-muted">
                <i data-lucide="search" class="w-12 h-12 mx-auto mb-4 opacity-30"></i>
                <p class="text-sm">Digite pelo menos 2 caracteres para buscar</p>
            </div>
        </div>
        <div class="p-4 border-t border-main bg-subtle/30">
            <div class="flex flex-wrap gap-2">
                <span class="text-[10px] text-muted uppercase tracking-widest">Buscar por:</span>
                <button onclick="setSearchTerm('caneca')" class="px-3 py-1 bg-card border border-main rounded-full text-xs text-muted hover:text-main hover:border-brand-primary transition-all">Caneca</button>
                <button onclick="setSearchTerm('quadro')" class="px-3 py-1 bg-card border border-main rounded-full text-xs text-muted hover:text-main hover:border-brand-primary transition-all">Quadro</button>
                <button onclick="setSearchTerm('garrafa')" class="px-3 py-1 bg-card border border-main rounded-full text-xs text-muted hover:text-main hover:border-brand-primary transition-all">Garrafa</button>
                <button onclick="setSearchTerm('presente')" class="px-3 py-1 bg-card border border-main rounded-full text-xs text-muted hover:text-main hover:border-brand-primary transition-all">Presente</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Theme Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const htmlBody = document.body;
        const currentTheme = localStorage.getItem('theme') || 'light';
        applyTheme(currentTheme);

        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            document.body.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const newTheme = (current === 'dark') ? 'light' : 'dark';
            document.documentElement.classList.remove('no-transitions');
            applyTheme(newTheme);
        });

        // Mobile Menu
        const $menu = $('#mobile-menu');
        const $overlay = $('#mobile-menu-overlay');
        const $content = $('#mobile-menu-content');

        function openMenu() {
            $menu.removeClass('invisible');
            setTimeout(() => {
                $overlay.addClass('opacity-100 pointer-events-auto').removeClass('pointer-events-none');
                $content.removeClass('translate-x-full');
            }, 10);
        }

        function closeMenu() {
            $overlay.removeClass('opacity-100 pointer-events-auto').addClass('pointer-events-none');
            $content.addClass('translate-x-full');
            setTimeout(() => { $menu.addClass('invisible'); }, 500);
        }

        $('#mobile-menu-btn').on('click', openMenu);
        $('#mobile-menu-close, #mobile-menu-overlay').on('click', closeMenu);
        $('#mobile-menu-content a').on('click', closeMenu);

        // Cart Logic
        updateCartBadge();
        updateWishlistBadge();
        lucide.createIcons();
    });

    function updateWishlistBadge() {
        const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        $('#wishlist-count').text(wishlist.length);
    }

    function toggleWishlist(id, nome, preco, imagem, categoria) {
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        const index = wishlist.findIndex(item => item.id == id);
        
        if (index > -1) {
            wishlist.splice(index, 1);
            showToast(nome + ' removido dos favoritos', 'info');
        } else {
            wishlist.push({ id, nome, preco, imagem, categoria });
            showToast(nome + ' adicionado aos favoritos!', 'success');
        }
        
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        updateWishlistBadge();
        
        // Update heart icon visual
        $('.wishlist-btn[data-id="' + id + '"]').each(function() {
            if (index > -1) {
                $(this).removeClass('text-pink-500').addClass('text-muted');
                $(this).find('svg').attr('fill', 'none');
            } else {
                $(this).removeClass('text-muted').addClass('text-pink-500');
                $(this).find('svg').attr('fill', 'currentColor');
            }
        });
    }

    function showToast(message, type = 'success') {
        const bgColor = type === 'success' ? 'bg-brand-primary' : 'bg-gray-800';
        const toast = $('<div class="fixed bottom-20 left-6 right-6 md:left-auto md:right-10 z-[300] ' + bgColor + ' text-white px-8 py-4 rounded-2xl shadow-2xl font-bold text-[10px] uppercase tracking-widest translate-y-20 opacity-0 transition-all duration-500 text-center">' + message + '</div>');
        $('body').append(toast);
        setTimeout(() => toast.removeClass('translate-y-20 opacity-0'), 100);
        setTimeout(() => {
            toast.addClass('translate-y-20 opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    function updateCartBadge() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const count = cart.reduce((total, item) => total + (item.quantidade || 1), 0);
        const total = cart.reduce((total, item) => total + (item.preco * (item.quantidade || 1)), 0);
        
        $('#cart-count, #floating-cart-count').text(count);
        $('#floating-cart-total').text(new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(total));

        if (window.location.pathname.includes('checkout.php')) {
            $('#floating-cart-bar').hide();
            return;
        }

        const $bar = $('#floating-cart-bar');
        if (count > 0) {
            $bar.show().removeClass('translate-y-[200%] opacity-0 pointer-events-none').addClass('translate-y-0 opacity-100 pointer-events-auto');
        } else {
            $bar.addClass('translate-y-[200%] opacity-0 pointer-events-none').removeClass('translate-y-0 opacity-100 pointer-events-auto');
            setTimeout(() => { if ($bar.hasClass('opacity-0')) $bar.hide(); }, 700);
        }
    }

    function adicionarAoCarrinho(id, nome, preco, imagem, categoria, qtd = 1) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        const index = cart.findIndex(item => item.id == id);
        const quantidade = parseInt(qtd) || 1;

        if (typeof fbq === 'function') {
            fbq('track', 'AddToCart', {
                content_name: nome,
                content_category: categoria || 'Produto',
                content_ids: [id.toString()],
                content_type: 'product',
                value: preco * quantidade,
                currency: 'BRL'
            });
        }
        
        if (index > -1) {
            cart[index].quantidade = (cart[index].quantidade || 1) + quantidade;
        } else {
            cart.push({ id, nome, preco, imagem, categoria, quantidade: quantidade });
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartBadge();
        
        showToast(nome + ' adicionado!', 'success');
    }

    // Global Search Modal
    const searchToggle = document.getElementById('search-toggle');
    const searchModal = document.getElementById('search-modal');
    const searchOverlay = document.getElementById('search-overlay');
    const searchContainer = document.getElementById('search-container');
    const closeSearch = document.getElementById('close-search');
    const globalSearchInput = document.getElementById('global-search-input');

    function openSearch() {
        searchModal.classList.remove('invisible');
        setTimeout(() => {
            searchOverlay.classList.add('opacity-100');
            searchContainer.classList.remove('scale-95', 'opacity-0');
        }, 10);
        setTimeout(() => globalSearchInput?.focus(), 100);
    }

    function closeSearchModal() {
        searchOverlay.classList.remove('opacity-100');
        searchContainer.classList.add('scale-95', 'opacity-0');
        setTimeout(() => searchModal.classList.add('invisible'), 300);
    }

    searchToggle?.addEventListener('click', openSearch);
    closeSearch?.addEventListener('click', closeSearchModal);
    searchOverlay?.addEventListener('click', closeSearchModal);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !searchModal.classList.contains('invisible')) {
            closeSearchModal();
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            openSearch();
        }
    });

    // Global search functionality
    let searchTimeoutGlobal;
    globalSearchInput?.addEventListener('input', function(e) {
        clearTimeout(searchTimeoutGlobal);
        const value = e.target.value.trim();
        const results = document.getElementById('search-results');

        if (value.length < 2) {
            results.innerHTML = '<div class="text-center py-12 text-muted"><i data-lucide="search" class="w-12 h-12 mx-auto mb-4 opacity-30"></i><p class="text-sm">Digite pelo menos 2 caracteres para buscar</p></div>';
            lucide.createIcons();
            return;
        }

        searchTimeoutGlobal = setTimeout(() => {
            results.innerHTML = '<div class="text-center py-8"><div class="w-8 h-8 border-2 border-brand-primary border-t-transparent rounded-full animate-spin mx-auto"></div><p class="text-sm text-muted mt-3">Buscando...</p></div>';
            lucide.createIcons();

            fetch('api/search.php?q=' + encodeURIComponent(value))
                .then(r => r.json())
                .then(produtos => {
                    if (produtos.length > 0) {
                        results.innerHTML = produtos.map(p => `
                            <a href="produto.php?id=${p.id}" class="flex items-center gap-4 p-4 rounded-2xl hover:bg-subtle transition-all group">
                                ${p.imagem ? `<img src="${p.imagem}" class="w-16 h-16 object-cover rounded-xl">` : `<div class="w-16 h-16 bg-subtle rounded-xl flex items-center justify-center text-muted group-hover:bg-brand-primary/10 group-hover:text-brand-primary"><i data-lucide="package" class="w-6 h-6"></i></div>`}
                                <div class="flex-1">
                                    <h4 class="font-bold text-main group-hover:text-brand-primary transition-colors">${p.nome}</h4>
                                    <p class="text-sm text-muted">${p.categoria || ''} • R$ ${p.preco.toFixed(2).replace('.', ',')}</p>
                                </div>
                                <i data-lucide="arrow-right" class="w-5 h-5 text-muted group-hover:text-brand-primary transition-colors"></i>
                            </a>
                        `).join('');
                    } else {
                        results.innerHTML = '<div class="text-center py-12 text-muted"><i data-lucide="search-x" class="w-12 h-12 mx-auto mb-4 opacity-30"></i><p class="text-sm">Nenhum resultado encontrado</p><a href="loja.php?q=' + encodeURIComponent(value) + '" class="inline-block mt-4 text-brand-primary hover:underline">Ver todos os resultados →</a></div>';
                    }
                    lucide.createIcons();
                })
                .catch(() => {
                    results.innerHTML = '<div class="text-center py-12 text-muted"><i data-lucide="alert-circle" class="w-12 h-12 mx-auto mb-4 opacity-30"></i><p class="text-sm">Erro ao buscar. Tente novamente.</p></div>';
                    lucide.createIcons();
                });
        }, 300);
    });

    window.setSearchTerm = function(term) {
        globalSearchInput.value = term;
        globalSearchInput.dispatchEvent(new Event('input'));
    };
</script>