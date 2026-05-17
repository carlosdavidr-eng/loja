<?php
/**
 * 🎨 Produto View - Loja
 * Template limpo e moderno para exibição do produto sob o padrão MVC.
 */
include 'includes/header.php'; 
?>
<!-- 🛒 Microdados de Produto (JSON-LD) para Catálogo Automático -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "<?php echo addslashes(e($produto['nome'])); ?>",
  "image": ["<?php echo BASE_URL . $produto['imagem']; ?>"],
  "description": "<?php echo addslashes(strip_tags($produto['descricaoGeral'] ?? '')); ?>",
  "sku": "<?php echo $produto['id']; ?>_studio_vida",
  "brand": {
    "@type": "Brand",
    "name": "Loja"
  },
  "offers": {
    "@type": "Offer",
    "url": "<?php echo BASE_URL . 'produto.php?id=' . $produto['id']; ?>",
    "priceCurrency": "BRL",
    "price": "<?php echo (float)$produto['preco']; ?>",
    "availability": "https://schema.org/InStock",
    "itemCondition": "https://schema.org/NewCondition"
  }
}
</script>

<!-- Open Graph Product Tags (Overriding header defaults for this item) -->
<meta property="og:type" content="product">
<meta property="product:retailer_item_id" content="<?php echo $produto['id']; ?>_studio_vida">
<meta property="product:price:amount" content="<?php echo (float)$produto['preco']; ?>">
<meta property="product:price:currency" content="BRL">
<meta property="product:availability" content="instock">

<main class="pt-44 pb-20 bg-main relative overflow-hidden">
    <!-- Overlay de Respiro -->
    <div class="absolute top-0 right-0 w-1/4 h-64 bg-brand-primary opacity-5 blur-[100px] rounded-full"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-20 relative z-10">
        
        <!-- Breadcrumb Profissional -->
        <nav class="flex items-center gap-2 mb-12 text-[10px] uppercase font-bold tracking-[0.2em] text-muted overflow-x-auto whitespace-nowrap pb-2 custom-scrollbar">
            <a href="index.php" class="hover:text-brand-primary transition-colors">Home</a>
            <span class="opacity-30">/</span>
            <a href="loja.php" class="hover:text-brand-primary transition-colors">Produtos</a>
            <span class="opacity-30">/</span>
            <span class="text-brand-primary italic font-heading truncate max-w-[150px] sm:max-w-none"><?php echo e($produto['nome']); ?></span>
        </nav>

        <!-- Bloco Principal: Foco na Venda -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-24 items-start mb-32">
            
            <div class="lg:col-span-5">
                <div class="relative bg-card rounded-3xl overflow-hidden shadow-2xl shadow-black/20 group border border-main h-[450px] lg:h-150">
                    <img src="<?php echo e($produto['imagem']); ?>" alt="<?php echo e($produto['nome']); ?>" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                    <?php if (isset($produto['novo']) && $produto['novo']): ?>
                        <span class="absolute top-6 left-6 bg-brand-primary text-white px-6 py-2 rounded-full text-[10px] font-black uppercase tracking-widest shadow-2xl z-20">Lançamento</span>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-60"></div>
                </div>
            </div>

            <!-- Coluna: Bloco de Compra -->
            <div class="lg:col-span-7 flex flex-col items-start pt-2">
                
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-brand-primary mb-4 flex items-center gap-2 italic">
                    <span class="w-8 h-px bg-brand-primary opacity-30"></span> 
                    Linha: <?php echo e($produto['categoriaNome'] ?? 'Exclusiva'); ?>
                </p>

                <h1 class="text-4xl md:text-5xl font-heading font-bold text-main leading-tight mb-4 tracking-tight">
                    <?php echo e($produto['nome']); ?>
                </h1>

                <!-- Avaliação -->
                <div class="flex items-center gap-4 mb-10">
                    <div class="flex gap-1 text-brand-primary">
                        <?php 
                        $rating = $produto['avaliacao'] ?? 5;
                        for($i=1; $i<=5; $i++): 
                        ?>
                        <i data-lucide="star" class="w-3.5 h-3.5 <?php echo ($i <= $rating) ? 'fill-current' : 'opacity-30'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="text-[10px] font-bold text-muted uppercase tracking-widest opacity-60"><?php echo e($rating); ?>.0 / 5 — <?php echo rand(8, 24); ?> Avaliações Clientes</span>
                </div>

                <div class="w-full h-px bg-main opacity-5 mb-10"></div>

                <!-- Preço e Oferta -->
                <div class="mb-10 w-full">
                    <div class="flex items-baseline gap-4 mb-2">
                        <span class="text-4xl font-bold text-brand-primary tracking-tighter">
                            <?php echo formatarPreco((float)$produto['preco']); ?>
                        </span>
                    </div>
                    <div class="flex flex-col gap-2 p-6 rounded-2xl bg-subtle border border-main">
                        <p class="text-[11px] text-muted italic">
                            Parcele em até <span class="text-main font-bold">3x de <?php echo formatarPreco((float)$produto['preco'] / 3); ?></span> sem juros no cartão
                        </p>
                    </div>
                </div>

                <!-- Ações -->
                <div class="flex flex-col sm:flex-row gap-5 w-full mb-10">
                    <div class="w-full sm:w-24 h-16 bg-card border border-main rounded-2xl flex items-center justify-center p-2 shrink-0">
                         <input type="number" id="qty" value="1" min="1" class="w-full text-center font-bold text-main outline-none bg-transparent text-lg">
                    </div>
                    <button onclick="adicionarAoCarrinho(<?php echo (int)$produto['id']; ?>, '<?php echo addslashes(e($produto['nome'])); ?>', <?php echo (float)$produto['preco']; ?>, '<?php echo e($produto['imagem']); ?>', '<?php echo e($produto['categoriaNome'] ?? ''); ?>', document.getElementById('qty').value)" class="flex-1 btn-studio-primary min-h-16 text-xs sm:text-[11px] group">
                         <i data-lucide="shopping-cart" class="w-5 h-5 transition-transform group-hover:scale-125"></i>
                         Comprar Produto
                    </button>
                    <button onclick="toggleWishlist(<?php echo (int)$produto['id']; ?>, '<?php echo addslashes(e($produto['nome'])); ?>', <?php echo (float)$produto['preco']; ?>, '<?php echo e($produto['imagem']); ?>', '<?php echo e($produto['categoriaNome'] ?? ''); ?>')" class="wishlist-btn w-16 h-16 bg-card border border-main rounded-2xl flex items-center justify-center text-muted hover:text-pink-500 hover:border-pink-500 transition-all shrink-0">
                         <i data-lucide="heart" class="w-6 h-6"></i>
                    </button>
                </div>

                <div class="w-full flex flex-wrap items-center justify-between gap-6 p-4 px-6 border-y border-main opacity-50 mb-10">
                    <div class="flex items-center gap-3 shrink-0">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                        <span class="text-[9px] font-bold uppercase tracking-widest leading-none">Compra 100% Segura</span>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        <span class="text-[9px] font-bold uppercase tracking-widest leading-none">Envio Nacional</span>
                    </div>
                </div>

                <!-- Frete -->
                <div class="w-full">
                    <p class="text-[10px] font-black uppercase tracking-widest text-muted mb-4 italic">Cálculo de Frete:</p>
                    <div class="flex flex-wrap gap-4">
                        <input type="text" id="cep-input" placeholder="Seu CEP" class="bg-card border border-main rounded-2xl px-5 h-14 text-xs text-main outline-none focus:border-brand-primary flex-1 min-w-37.5 max-w-50">
                        <button id="btn-frete" onclick="calcularFrete()" class="px-8 h-14 bg-main border border-main hover:bg-brand-primary hover:text-brand-dark rounded-2xl text-[10px] font-black uppercase tracking-widest text-main transition-all shrink-0 flex items-center justify-center gap-2">
                            <span id="btn-frete-text">Calcular</span>
                        </button>
                    </div>
                    <div id="frete-resultado" class="mt-8 space-y-3 hidden animate-fadeIn"></div>
                </div>
            </div>
        </div>

        <!-- Seção Técnica -->
        <section class="max-w-4xl border-t border-white/5 pt-16">
            <div class="flex items-center gap-10 md:gap-16 mb-16 overflow-x-auto pb-4 custom-scrollbar">
                <button onclick="switchTab('descricao', this)" class="product-tab-btn active whitespace-nowrap pb-4 text-[11px] font-black uppercase tracking-[0.2em] text-brand-primary border-b-2 border-brand-primary transition-all">Descrição Geral</button>
                <?php if(!empty($produto['fichaTecnica'])): ?>
                <button onclick="switchTab('ficha', this)" class="product-tab-btn whitespace-nowrap pb-4 text-[11px] font-black uppercase tracking-[0.2em] text-muted hover:text-main border-b-2 border-transparent transition-all">Ficha Técnica</button>
                <?php endif; ?>
                <?php if(!empty($produto['modosUso'])): ?>
                <button onclick="switchTab('uso', this)" class="product-tab-btn whitespace-nowrap pb-4 text-[11px] font-black uppercase tracking-[0.2em] text-muted hover:text-main border-b-2 border-transparent transition-all">Modos de Uso</button>
                <?php endif; ?>
                <?php if(!empty($produto['composicao'])): ?>
                <button onclick="switchTab('composicao', this)" class="product-tab-btn whitespace-nowrap pb-4 text-[11px] font-black uppercase tracking-[0.2em] text-muted hover:text-main border-b-2 border-transparent transition-all">Composição</button>
                <?php endif; ?>
            </div>

            <div class="min-h-50">
                <div id="tab-descricao" class="product-tab-content block animate-fadeIn">
                    <div class="text-subtle text-lg leading-relaxed font-light italic opacity-80 max-w-3xl">
                        <?php echo nl2br(e($produto['descricaoGeral'] ?? 'Fórmula exclusiva para resultados extraordinários.')); ?>
                    </div>
                </div>

                <?php if(!empty($produto['fichaTecnica'])): ?>
                <div id="tab-ficha" class="product-tab-content hidden animate-fadeIn">
                    <div class="max-w-2xl">
                        <table class="w-full text-left">
                            <tbody class="divide-y border-main border-opacity-5">
                                <?php 
                                $linhas = explode("\n", $produto['fichaTecnica']);
                                foreach ($linhas as $linha) {
                                    if (trim($linha) == '') continue;
                                    $partes = explode(":", $linha);
                                    $label = isset($partes[1]) ? trim($partes[0]) : 'Item';
                                    $valor = isset($partes[1]) ? trim($partes[1]) : trim($partes[0]);
                                    echo "<tr><td class='py-4 text-[10px] uppercase font-black tracking-widest text-brand-primary w-1/3'>".e($label)."</td><td class='py-4 text-subtle italic text-sm'>".e($valor)."</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(!empty($produto['modosUso'])): ?>
                <div id="tab-uso" class="product-tab-content hidden animate-fadeIn">
                    <div class="text-subtle text-lg leading-relaxed font-light italic opacity-80 max-w-3xl">
                        <?php echo nl2br(e($produto['modosUso'])); ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if(!empty($produto['composicao'])): ?>
                <div id="tab-composicao" class="product-tab-content hidden animate-fadeIn">
                    <div class="text-subtle leading-loose text-xs font-mono opacity-60 max-w-3xl">
                        <?php echo e($produto['composicao']); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Relacionados -->
        <section class="mt-40 border-t border-white/5 pt-24 reveal">
            <h2 class="text-3xl font-heading font-black text-main mb-12 italic">Quem leva este, também <span class="text-brand-primary">ama</span>...</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                <?php foreach ($relacionados as $rel): ?>
                <div class="card-product-luxe group/card">
                    <div class="product-img-wrapper">
                        <img src="<?php echo e($rel['imagem']); ?>" alt="<?php echo e($rel['nome']); ?>" class="w-full h-full object-cover">
                        <!-- Botão de Ver Detalhes convertido para POST via JS helper -->
                        <button onclick="verProduto(<?php echo (int)$rel['id']; ?>)" class="btn-details-glass border-none cursor-pointer">
                            <i data-lucide="eye" class="w-4 h-4 mr-2 inline"></i>
                            Detalhes
                        </button>
                    </div>
                    <div class="flex flex-col flex-1 gap-4 px-2">
                        <h3 class="product-name text-xs font-bold text-main line-clamp-1"><?php echo e($rel['nome']); ?></h3>
                        <div class="mt-auto">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-brand-primary font-bold italic text-sm"><?php echo formatarPreco((float)($rel['preco'] ?? 0)); ?></span>
                            </div>
                            <button onclick="adicionarAoCarrinho(<?php echo (int)$rel['id']; ?>, '<?php echo addslashes(e($rel['nome'])); ?>', <?php echo (float)($rel['preco'] ?? 0); ?>, '<?php echo e($rel['imagem']); ?>')" class="btn-buy-luxe group/btn w-full text-[9px]!">
                                <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
                                Adicionar
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<!-- Script de Suporte Local -->
<script>
// Meta Pixel: ViewContent (Exatamente conforme exigido pelo Catálogo)
if (typeof fbq === 'function') {
    fbq('track', 'ViewContent', {
        content_name: '<?php echo addslashes(e($produto['nome'])); ?>',
        content_category: '<?php echo addslashes(e($produto['categoriaNome'] ?? 'Produto Studio')); ?>',
        content_ids: ['<?php echo $produto['id']; ?>_studio_vida'], // Mantendo sufixo único
        content_type: 'product',
        value: <?php echo (float)$produto['preco']; ?>,
        currency: 'BRL'
    });
}

function switchTab(tabId, btn) {
    document.querySelectorAll('.product-tab-content').forEach(content => {
        content.classList.add('hidden');
        content.classList.remove('block');
    });
    document.getElementById('tab-' + tabId).classList.remove('hidden');
    document.getElementById('tab-' + tabId).classList.add('block');
    
    document.querySelectorAll('.product-tab-btn').forEach(b => {
        b.classList.remove('active', 'text-brand-primary', 'border-brand-primary', 'font-black');
        b.classList.add('text-muted', 'border-transparent', 'font-bold');
    });
    btn.classList.add('active', 'text-brand-primary', 'border-brand-primary', 'font-black');
    btn.classList.remove('text-muted', 'border-transparent', 'font-bold');
    lucide.createIcons();
}

async function calcularFrete() {
    const cepInput = document.getElementById('cep-input');
    const btnText = document.getElementById('btn-frete-text');
    const resultadoContainer = document.getElementById('frete-resultado');
    const cep = cepInput.value.replace(/\D/g, '');

    if (cep.length !== 8) {
        alert("Por favor, digite um CEP válido.");
        return;
    }

    btnText.innerText = "Calculando...";
    btnText.parentElement.disabled = true;

    try {
        const response = await fetch('api/frete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ cep: cep, token_csrf: '<?php echo $_SESSION['token_csrf']; ?>' })
        });

        const data = await response.json();
        if (data.erro) { alert(data.erro); return; }

        resultadoContainer.innerHTML = '';
        resultadoContainer.classList.remove('hidden');

        data.opcoes.forEach(opcao => {
            resultadoContainer.innerHTML += `
                <div class="flex items-center justify-between p-5 bg-card border border-main rounded-2xl hover:border-brand-primary/40 transition-all group shadow-sm">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-brand-primary/10 flex items-center justify-center text-brand-primary">
                            <i data-lucide="${opcao.id === 'sedex' ? 'zap' : (opcao.id === 'motoboy' ? 'bike' : (opcao.id === 'retirada' ? 'map-pin' : 'package'))}" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-main mb-1">${opcao.nome}</p>
                            <p class="text-[10px] text-muted italic font-bold">Entrega em ${opcao.prazo}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-base font-bold text-brand-primary italic font-heading">${opcao.preco_formatado}</p>
                    </div>
                </div>
            `;
        });
        lucide.createIcons();
    } catch (error) {
        alert("Erro ao calcular frete.");
    } finally {
        btnText.innerText = "Calcular";
        btnText.parentElement.disabled = false;
    }
}
</script>

<?php include 'includes/footer.php'; ?>
