<?php 
require_once 'includes/db.php'; 
$page_title = "Athos Artes | Presentes Personalizados - Canecas, Quadros e Mais";
$page_description = "Explore nossa coleção de presentes personalizados: canecas, quadros decorativos, garrafas térmicas e muito mais. Encontre o presente perfeito para qualquer ocasião.";
include 'includes/header.php'; 

// Filtros recebidos
$catId = isset($_GET['cat']) && $_GET['cat'] !== '' ? (int)$_GET['cat'] : null;
$catSlug = isset($_GET['categoria']) ? trim($_GET['categoria']) : null;
$minPrice = isset($_GET['min']) && $_GET['min'] !== '' ? (float)$_GET['min'] : null;
$maxPrice = isset($_GET['max']) && $_GET['max'] !== '' ? (float)$_GET['max'] : 2500;
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';
$novo = isset($_GET['novo']) ? (bool)$_GET['novo'] : null;
$promo = isset($_GET['promo']) ? (bool)$_GET['promo'] : null;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;

// Construir query
try {
    $sql = "SELECT p.*, c.nome as categoriaNome FROM produtos p LEFT JOIN categorias c ON p.id_categoria = c.id WHERE p.ativo = 1";
    $countSql = "SELECT COUNT(*) FROM produtos p WHERE ativo = 1";
    $params = [];
    $countParams = [];

    // Busca
    if (!empty($search)) {
        $searchTerm = "%{$search}%";
        $sql .= " AND (p.nome LIKE :search OR p.descricaoGeral LIKE :search OR p.sku LIKE :search)";
        $countSql .= " AND (nome LIKE :search OR descricaoGeral LIKE :search OR sku LIKE :search)";
        $params[':search'] = $searchTerm;
        $countParams[':search'] = $searchTerm;
    }

    // Categoria
    if ($catId) {
        $sql .= " AND p.id_categoria = :catId";
        $countSql .= " AND id_categoria = :catId";
        $params[':catId'] = $catId;
        $countParams[':catId'] = $catId;
    } elseif ($catSlug) {
        $stmtSlug = $pdo->prepare("SELECT id FROM categorias WHERE slug = :slug AND ativo = 1 LIMIT 1");
        $stmtSlug->execute([':slug' => $catSlug]);
        $catBySlug = $stmtSlug->fetch();
        if ($catBySlug) {
            $sql .= " AND p.id_categoria = :catSlug";
            $countSql .= " AND id_categoria = :catSlug";
            $params[':catSlug'] = $catBySlug['id'];
            $countParams[':catSlug'] = $catBySlug['id'];
        }
    }
    
    // Faixa de preço
    if ($minPrice !== null && $minPrice > 0) {
        $sql .= " AND p.preco >= :minPrice";
        $countSql .= " AND preco >= :minPrice";
        $params[':minPrice'] = $minPrice;
        $countParams[':minPrice'] = $minPrice;
    }
    $sql .= " AND p.preco <= :maxPrice";
    $countSql .= " AND preco <= :maxPrice";
    $params[':maxPrice'] = $maxPrice;
    $countParams[':maxPrice'] = $maxPrice;
    
    // Apenas novos
    if ($novo) {
        $sql .= " AND p.lancamento = 1";
        $countSql .= " AND lancamento = 1";
    }
    
    // Apenas em promoção
    if ($promo) {
        $sql .= " AND p.preco_antigo > p.preco";
        $countSql .= " AND preco_antigo > preco";
    }

    // Contar total
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($countParams);
    $totalProdutos = (int)$countStmt->fetchColumn();
    $totalPages = max(1, ceil($totalProdutos / $perPage));
    $offset = ($page - 1) * $perPage;

    // Ordenação
    $orderBy = match ($sort) {
        'price_asc' => 'p.preco ASC',
        'price_desc' => 'p.preco DESC',
        'newest' => 'p.lancamento DESC, p.criado_em DESC',
        'name_desc' => 'p.nome DESC',
        'popular' => 'p.destaque DESC, p.criado_em DESC',
        default => 'p.nome ASC'
    };
    $sql .= " ORDER BY {$orderBy} LIMIT :limit OFFSET :offset";
    $params[':limit'] = $perPage;
    $params[':offset'] = $offset;

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        if (in_array($key, [':limit', ':offset'])) {
            $stmt->bindValue($key, $value, PDO::PARAM_INT);
        } else {
            $stmt->bindValue($key, $value);
        }
    }
    $stmt->execute();
    $produtos = $stmt->fetchAll();

    // Buscar categorias para filtro
    $stmtCat = $pdo->query("SELECT * FROM categorias WHERE ativo = 1 ORDER BY ordem ASC");
    $categorias = $stmtCat->fetchAll();
    
    // Buscar categorias principais para mostrar na sidebar
    $stmtMainCats = $pdo->query("SELECT * FROM categorias WHERE ativo = 1 AND categoria_pai_id IS NULL ORDER BY ordem ASC LIMIT 10");
    $mainCats = $stmtMainCats->fetchAll();

} catch (Exception $e) {
    $produtos = [];
    $categorias = [];
    $mainCats = [];
    $totalProdutos = 0;
    $totalPages = 1;
}
?>

<main class="pt-44 pb-32 bg-main relative min-h-screen">
    <!-- Decoração de Fundo -->
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[150px] rounded-full pointer-events-none z-0"></div>
    <div class="absolute bottom-0 left-0 w-1/4 h-1/4 bg-blue-500 opacity-5 blur-[150px] rounded-full pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        
        <!-- Cabeçalho Editorial -->
        <div class="mb-12 border-b border-main pb-8">
            <nav class="flex items-center gap-2 mb-4 text-[9px] uppercase font-bold tracking-[0.3em] text-muted">
                <a href="index.php" class="hover:text-brand-primary transition-colors">Início</a>
                <span>/</span>
                <span class="text-brand-primary">Produtos</span>
            </nav>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h1 class="text-4xl md:text-6xl font-heading text-main italic leading-tight mb-2">Nossos <span class="text-brand-primary">Produtos</span></h1>
                    <p class="text-muted text-sm font-light max-w-xl"><?php echo $totalProdutos; ?> presentes esperando por você</p>
                </div>
                
                <!-- Busca Integrada -->
                <form action="loja.php" method="GET" id="search-form" class="w-full md:w-auto md:min-w-[400px]">
                    <div class="relative group">
                        <input type="text" name="q" id="search-input" value="<?php echo htmlspecialchars($search); ?>" 
                            placeholder="Buscar produtos, categorias..." 
                            class="w-full h-14 pl-14 pr-6 bg-card border-2 border-main rounded-2xl text-main placeholder:text-muted/50 focus:border-brand-primary focus:outline-none transition-all group-hover:border-brand-primary/50"
                            autocomplete="off">
                        <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-muted group-focus-within:text-brand-primary transition-colors"></i>
                        <?php if (!empty($search)): ?>
                        <a href="loja.php?<?php echo $catId ? "cat={$catId}" : ''; ?>" class="absolute right-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-subtle rounded-full flex items-center justify-center text-muted hover:text-red-500 hover:bg-red-50 transition-all">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </a>
                        <?php endif; ?>
                        
                        <!-- Autocomplete Dropdown -->
                        <div id="search-suggestions" class="absolute top-full left-0 right-0 mt-2 bg-card border border-main rounded-2xl shadow-2xl overflow-hidden hidden z-50">
                            <div class="p-4 text-sm text-muted text-center">Digite pelo menos 2 caracteres...</div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Filtros Rápidos (Tags) -->
        <div class="flex flex-wrap gap-2 mb-8 overflow-x-auto pb-2">
            <a href="loja.php" class="px-4 py-2 bg-card border border-main rounded-full text-xs font-bold uppercase tracking-widest text-main hover:bg-brand-primary hover:text-white hover:border-brand-primary transition-all whitespace-nowrap <?php echo !$novo && !$promo && !$search ? 'bg-brand-primary text-white border-brand-primary' : ''; ?>">
                Todos
            </a>
            <a href="loja.php?novo=1<?php echo $catId ? "&cat={$catId}" : ''; ?>" class="px-4 py-2 bg-card border border-main rounded-full text-xs font-bold uppercase tracking-widest text-main hover:bg-brand-primary hover:text-white hover:border-brand-primary transition-all whitespace-nowrap <?php echo $novo ? 'bg-brand-primary text-white border-brand-primary' : ''; ?>">
                <i data-lucide="sparkles" class="w-3 h-3 inline mr-1"></i> Lançamentos
            </a>
            <a href="loja.php?promo=1<?php echo $catId ? "&cat={$catId}" : ''; ?>" class="px-4 py-2 bg-card border border-main rounded-full text-xs font-bold uppercase tracking-widest text-main hover:bg-brand-primary hover:text-white hover:border-brand-primary transition-all whitespace-nowrap <?php echo $promo ? 'bg-brand-primary text-white border-brand-primary' : ''; ?>">
                <i data-lucide="percent" class="w-3 h-3 inline mr-1"></i> Em Promoção
            </a>
            
            <?php if ($search || $catId || $novo || $promo): ?>
            <a href="loja.php" class="px-4 py-2 bg-red-50 border border-red-200 rounded-full text-xs font-bold uppercase tracking-widest text-red-600 hover:bg-red-100 transition-all whitespace-nowrap">
                <i data-lucide="x" class="w-3 h-3 inline mr-1"></i> Limpar
            </a>
            <?php endif; ?>
        </div>
        
        <!-- Layout Principal -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar de Filtros (Esquerda) -->
            <aside class="lg:w-64 xl:w-72 shrink-0">
                
                <!-- Botão Filtros Mobile -->
                <button id="toggle-filters" class="lg:hidden w-full btn-studio-primary h-12 flex items-center justify-center gap-2 text-xs mb-4">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    Filtros
                </button>
                
                <div id="filters-panel" class="space-y-6 lg:block <?php echo isset($_GET['mobile_filters']) ? 'block' : 'hidden lg:block'; ?>">
                    
                    <!-- Ordenação -->
                    <form action="loja.php" method="GET" class="bg-card border border-main rounded-2xl p-5">
                        <h3 class="text-xs font-black uppercase tracking-widest text-brand-primary mb-3 flex items-center gap-2">
                            <i data-lucide="arrow-up-down" class="w-4 h-4"></i> Ordenar
                        </h3>
                        <select name="sort" onchange="this.form.submit()" class="w-full h-10 px-3 bg-subtle border border-main rounded-xl text-sm text-main cursor-pointer focus:border-brand-primary focus:outline-none">
                            <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Nome (A-Z)</option>
                            <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>>Nome (Z-A)</option>
                            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Menor Preço</option>
                            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Maior Preço</option>
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Mais Recentes</option>
                        </select>
                        <input type="hidden" name="q" value="<?php echo htmlspecialchars($search); ?>">
                        <?php if ($catId): ?><input type="hidden" name="cat" value="<?php echo $catId; ?>"><?php endif; ?>
                    </form>

                    <!-- Faixa de Preço -->
                    <div class="bg-card border border-main rounded-2xl p-5">
                        <h3 class="text-xs font-black uppercase tracking-widest text-brand-primary mb-3 flex items-center gap-2">
                            <i data-lucide="tag" class="w-4 h-4"></i> Preço
                        </h3>
                        <form action="loja.php" method="GET" class="space-y-3">
                            <div class="flex items-center gap-2">
                                <div class="flex-1">
                                    <label class="text-[10px] text-muted uppercase mb-1 block">Min</label>
                                    <input type="number" name="min" value="<?php echo $minPrice ?? 0; ?>" min="0" max="2500" step="10" 
                                        class="w-full h-9 px-3 bg-subtle border border-main rounded-lg text-sm text-main focus:border-brand-primary focus:outline-none">
                                </div>
                                <span class="text-muted pt-4">—</span>
                                <div class="flex-1">
                                    <label class="text-[10px] text-muted uppercase mb-1 block">Max</label>
                                    <input type="number" name="max" value="<?php echo $maxPrice; ?>" min="0" max="2500" step="10" 
                                        class="w-full h-9 px-3 bg-subtle border border-main rounded-lg text-sm text-main focus:border-brand-primary focus:outline-none">
                                </div>
                            </div>
                            <button type="submit" class="w-full h-9 bg-brand-primary text-white rounded-lg font-bold text-[10px] uppercase tracking-widest hover:bg-brand-primary/90 transition-colors">
                                Aplicar
                            </button>
                            <input type="hidden" name="q" value="<?php echo htmlspecialchars($search); ?>">
                            <?php if ($catId): ?><input type="hidden" name="cat" value="<?php echo $catId; ?>"><?php endif; ?>
                        </form>
                    </div>

                    <!-- Categorias -->
                    <div class="bg-card border border-main rounded-2xl p-5">
                        <h3 class="text-xs font-black uppercase tracking-widest text-brand-primary mb-3 flex items-center gap-2">
                            <i data-lucide="grid-3x3" class="w-4 h-4"></i> Categorias
                        </h3>
                        <div class="space-y-1 max-h-64 overflow-y-auto custom-scrollbar">
                            <a href="loja.php?q=<?php echo urlencode($search); ?>" 
                               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-all <?php echo !$catId ? 'bg-brand-primary text-white' : 'text-muted hover:bg-subtle hover:text-main'; ?>">
                                <span>Todas</span>
                                <span class="text-[10px] opacity-60"><?php echo $totalProdutos; ?></span>
                            </a>
                            <?php foreach ($mainCats as $cat): ?>
                            <?php 
                            $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM produtos WHERE id_categoria = ? AND ativo = 1");
                            $stmtCount->execute([$cat['id']]);
                            $count = $stmtCount->fetchColumn();
                            ?>
                            <a href="loja.php?cat=<?php echo $cat['id']; ?>&q=<?php echo urlencode($search); ?>" 
                               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition-all <?php echo $catId == $cat['id'] ? 'bg-brand-primary text-white' : 'text-muted hover:bg-subtle hover:text-main'; ?>">
                                <span class="truncate"><?php echo htmlspecialchars($cat['nome']); ?></span>
                                <span class="text-[10px] opacity-60 shrink-0"><?php echo $count; ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Área de Produtos (Direita) -->
            <div class="flex-1 min-w-0">
            <div class="flex-1">
                <?php if (!empty($produtos)): ?>
                <!-- Header com contador e controles de visualização -->
                <div class="flex items-center justify-between mb-8">
                    <p class="text-sm text-muted">
                        Mostrando <span class="font-bold text-main"><?php echo min($offset + 1, $totalProdutos); ?> - <?php echo min($offset + $perPage, $totalProdutos); ?></span> 
                        de <span class="font-bold text-brand-primary"><?php echo $totalProdutos; ?></span> produtos
                        <?php if ($search): ?> for "<?php echo htmlspecialchars($search); ?>"<?php endif; ?>
                    </p>
                    
                    <div class="flex items-center gap-3">
                        <button onclick="gridView('grid')" id="btn-grid" class="p-2 rounded-lg bg-card border border-main text-brand-primary" title="Grid">
                            <i data-lucide="layout-grid" class="w-5 h-5"></i>
                        </button>
                        <button onclick="gridView('list')" id="btn-list" class="p-2 rounded-lg border border-transparent text-muted hover:bg-card hover:border-main" title="Lista">
                            <i data-lucide="list" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Grid de Produtos -->
                <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php foreach ($produtos as $produto): ?>
                    <div class="product-card group bg-transparent border border-main rounded-3xl overflow-hidden transition-all duration-500 hover:border-brand-primary/30 hover:shadow-2xl hover:shadow-brand-primary/10">
                        
                        <!-- Imagem -->
                        <div class="relative aspect-[4/5] overflow-hidden bg-card">
                            <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            
                            <!-- Badges -->
                            <div class="absolute top-4 left-4 flex flex-col gap-2">
                                <?php if (!empty($produto['lancamento'])): ?>
                                <span class="bg-brand-primary text-white px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest shadow-lg">Novo</span>
                                <?php endif; ?>
                                <?php if (!empty($produto['preco_antigo']) && $produto['preco_antigo'] > $produto['preco']): ?>
                                <?php $desconto = round((1 - $produto['preco'] / $produto['preco_antigo']) * 100); ?>
                                <span class="bg-red-500 text-white px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest shadow-lg">-<?php echo $desconto; ?>%</span>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Wishlist -->
                            <button onclick="event.stopPropagation(); toggleWishlist(<?php echo $produto['id']; ?>, '<?php echo addslashes($produto['nome']); ?>', <?php echo $produto['preco']; ?>, '<?php echo addslashes($produto['imagem']); ?>', '')" 
                                    class="wishlist-btn absolute top-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-muted hover:text-pink-500 transition-all shadow-lg hover:scale-110">
                                <i data-lucide="heart" class="w-5 h-5"></i>
                            </button>
                            
                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <button onclick="verProduto(<?php echo $produto['id']; ?>)" class="w-14 h-14 bg-white/90 backdrop-blur-md rounded-2xl flex items-center justify-center text-main shadow-xl scale-75 group-hover:scale-100 transition-all duration-500">
                                    <i data-lucide="eye" class="w-6 h-6"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Info -->
                        <div class="p-6">
                            <p class="text-[9px] font-black uppercase tracking-widest text-brand-primary mb-2"><?php echo htmlspecialchars($produto['categoriaNome'] ?? 'Linha Home'); ?></p>
                            <h3 onclick="verProduto(<?php echo $produto['id']; ?>)" class="text-lg font-heading text-main italic mb-3 line-clamp-2 cursor-pointer hover:text-brand-primary transition-colors"><?php echo htmlspecialchars($produto['nome']); ?></h3>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-baseline gap-2">
                                    <?php if (!empty($produto['preco_antigo']) && $produto['preco_antigo'] > $produto['preco']): ?>
                                    <span class="text-sm text-muted line-through">R$ <?php echo number_format($produto['preco_antigo'], 2, ',', '.'); ?></span>
                                    <?php endif; ?>
                                    <span class="text-2xl font-bold text-brand-primary tracking-tight">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                                </div>
                                <?php if ($produto['parcelas'] > 1): ?>
                                <span class="text-[10px] text-muted">ou 3x de R$ <?php echo number_format($produto['preco'] / 3, 2, ',', '.'); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <button onclick="adicionarAoCarrinho(<?php echo $produto['id']; ?>, '<?php echo addslashes($produto['nome']); ?>', <?php echo $produto['preco']; ?>, '<?php echo addslashes($produto['imagem']); ?>', '')" 
                                    class="w-full btn-studio-primary h-12 text-[10px] flex items-center justify-center gap-2">
                                <i data-lucide="shopping-cart" class="w-4 h-4"></i> Adicionar à Sacola
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Paginação -->
                <?php if ($totalPages > 1): ?>
                <div class="flex items-center justify-center gap-2 mt-16">
                    <?php if ($page > 1): ?>
                    <a href="loja.php?page=<?php echo $page - 1; ?>&q=<?php echo urlencode($search); ?>&cat=<?php echo $catId; ?>&sort=<?php echo $sort; ?>&max=<?php echo $maxPrice; ?><?php echo $novo ? '&novo=1' : ''; ?><?php echo $promo ? '&promo=1' : ''; ?>" 
                       class="w-12 h-12 bg-card border border-main rounded-xl flex items-center justify-center text-muted hover:bg-brand-primary hover:text-white hover:border-brand-primary transition-all">
                        <i data-lucide="chevron-left" class="w-5 h-5"></i>
                    </a>
                    <?php endif; ?>
                    
                    <?php
                    $start = max(1, $page - 2);
                    $end = min($totalPages, $page + 2);
                    if ($start > 1): ?>
                    <a href="loja.php?page=1&q=<?php echo urlencode($search); ?>&cat=<?php echo $catId; ?>&sort=<?php echo $sort; ?>&max=<?php echo $maxPrice; ?>" class="w-12 h-12 bg-card border border-main rounded-xl flex items-center justify-center text-main hover:bg-brand-primary hover:text-white transition-all">1</a>
                    <?php if ($start > 2): ?><span class="px-2 text-muted">...</span><?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $start; $i <= $end; $i++): ?>
                    <a href="loja.php?page=<?php echo $i; ?>&q=<?php echo urlencode($search); ?>&cat=<?php echo $catId; ?>&sort=<?php echo $sort; ?>&max=<?php echo $maxPrice; ?><?php echo $novo ? '&novo=1' : ''; ?><?php echo $promo ? '&promo=1' : ''; ?>" 
                       class="w-12 h-12 rounded-xl flex items-center justify-center text-sm font-bold transition-all <?php echo $i === $page ? 'bg-brand-primary text-white border-brand-primary' : 'bg-card border border-main text-muted hover:bg-brand-primary hover:text-white hover:border-brand-primary'; ?>">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>
                    
                    <?php if ($end < $totalPages): ?>
                    <?php if ($end < $totalPages - 1): ?><span class="px-2 text-muted">...</span><?php endif; ?>
                    <a href="loja.php?page=<?php echo $totalPages; ?>&q=<?php echo urlencode($search); ?>&cat=<?php echo $catId; ?>&sort=<?php echo $sort; ?>&max=<?php echo $maxPrice; ?>" class="w-12 h-12 bg-card border border-main rounded-xl flex items-center justify-center text-main hover:bg-brand-primary hover:text-white transition-all"><?php echo $totalPages; ?></a>
                    <?php endif; ?>
                    
                    <?php if ($page < $totalPages): ?>
                    <a href="loja.php?page=<?php echo $page + 1; ?>&q=<?php echo urlencode($search); ?>&cat=<?php echo $catId; ?>&sort=<?php echo $sort; ?>&max=<?php echo $maxPrice; ?><?php echo $novo ? '&novo=1' : ''; ?><?php echo $promo ? '&promo=1' : ''; ?>" 
                       class="w-12 h-12 bg-card border border-main rounded-xl flex items-center justify-center text-muted hover:bg-brand-primary hover:text-white hover:border-brand-primary transition-all">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <?php else: ?>
                <!-- Estado Vazio -->
                <div class="py-24 text-center border border-dashed border-main rounded-4xl bg-card">
                    <div class="w-24 h-24 bg-subtle rounded-full flex items-center justify-center mx-auto mb-8">
                        <i data-lucide="search-x" class="w-12 h-12 text-brand-primary"></i>
                    </div>
                    <h2 class="text-4xl font-heading text-main italic mb-4">Nenhum produto encontrado</h2>
                    <p class="text-muted mb-10 max-w-md mx-auto">Tente buscar com outros termos ou ajustar os filtros para encontrar o presente perfeito.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="loja.php" class="btn-studio-primary px-10 py-5">Ver Todos os Produtos</a>
                        <a href="contato.php" class="btn-studio-ghost px-10 py-5">
                            <i data-lucide="message-circle" class="w-5 h-5"></i> Falar com Equipe
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
// Price range display
function updatePriceDisplay(value) {
    document.getElementById('price-display').textContent = parseInt(value).toLocaleString('pt-BR');
}

// Mobile filters toggle
document.getElementById('toggle-filters')?.addEventListener('click', function() {
    const panel = document.getElementById('filters-panel');
    panel.classList.toggle('hidden');
    panel.classList.toggle('lg:block');
});

// Search autocomplete
let searchTimeout;
document.getElementById('search-input')?.addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    const value = e.target.value.trim();
    const suggestions = document.getElementById('search-suggestions');
    
    if (value.length < 2) {
        suggestions.classList.add('hidden');
        return;
    }
    
    searchTimeout = setTimeout(() => {
        // Simular sugestões (em produção faria chamada AJAX)
        const suggestions_list = [
            'Caneca personalizada',
            'Quadro decorativo',
            'Garrafa térmica',
            'Presente dia das mães',
            'Presente aniversário'
        ].filter(s => s.toLowerCase().includes(value.toLowerCase()));
        
        if (suggestions_list.length > 0) {
            suggestions.innerHTML = suggestions_list.map(s => 
                `<a href="loja.php?q=${encodeURIComponent(s)}" class="block px-6 py-3 text-main hover:bg-subtle transition-colors flex items-center gap-3">
                    <i data-lucide="search" class="w-4 h-4 text-muted"></i>
                    ${s}
                </a>`
            ).join('');
            suggestions.classList.remove('hidden');
        } else {
            suggestions.innerHTML = '<div class="p-4 text-sm text-muted text-center">Nenhuma sugestão encontrada</div>';
            suggestions.classList.remove('hidden');
        }
        lucide.createIcons();
    }, 300);
});

// Fechar sugestões ao clicar fora
document.addEventListener('click', function(e) {
    if (!e.target.closest('#search-form')) {
        document.getElementById('search-suggestions')?.classList.add('hidden');
    }
});

// Grid view toggle
function gridView(view) {
    const grid = document.getElementById('products-grid');
    const btnGrid = document.getElementById('btn-grid');
    const btnList = document.getElementById('btn-list');
    
    if (view === 'list') {
        grid.className = 'flex flex-col gap-4';
        btnGrid.className = 'p-2 rounded-lg border border-transparent text-muted hover:bg-card hover:border-main';
        btnList.className = 'p-2 rounded-lg bg-card border border-main text-brand-primary';
    } else {
        grid.className = 'grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6';
        btnGrid.className = 'p-2 rounded-lg bg-card border border-main text-brand-primary';
        btnList.className = 'p-2 rounded-lg border border-transparent text-muted hover:bg-card hover:border-main';
    }
}

// Count active filters
document.addEventListener('DOMContentLoaded', function() {
    let count = 0;
    if (<?php echo $catId ? 'true' : 'false'; ?>) count++;
    if (<?php echo $novo ? 'true' : 'false'; ?>) count++;
    if (<?php echo $promo ? 'true' : 'false'; ?>) count++;
    if (<?php echo $maxPrice < 2500 ? 'true' : 'false'; ?>) count++;
    document.getElementById('active-filters-count').textContent = count;
});
</script>

<?php include 'includes/footer.php'; ?>