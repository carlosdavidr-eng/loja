<?php
require_once 'includes/auto_install.php';
$page_title = "Athos Artes | Presentes Personalizados de Alta Qualidade";
$page_description = "Athos Artes - Presentes personalizados criativos. Canecas, quadros, garrafas térmicas e lembranças especiais para transformar momentos em memórias.";
require_once 'includes/db.php'; 
include 'includes/header.php'; 

// Buscar Produtos e Banners
try {
    $stmt = $pdo->query("SELECT * FROM produtos WHERE destaque = 1 AND ativo = 1 LIMIT 4");
    $produtosDestaque = $stmt->fetchAll();

    $stmtCat = $pdo->query("SELECT * FROM categorias WHERE ativo = 1 ORDER BY ordem ASC");
    $categorias = $stmtCat->fetchAll();

    $stmtBanners = $pdo->query("SELECT * FROM banners WHERE ativo = 1 ORDER BY ordem ASC");
    $banners = $stmtBanners->fetchAll();
} catch (Exception $e) {
    $produtosDestaque = [];
    $categorias = [];
    $banners = [];
}

// Fallback para banners
if (empty($banners)) {
    $banners[] = [
        'titulo' => 'Presentes Personalizados',
        'subtitulo' => 'Transforme momentos em memórias inesquecíveis.',
        'imagem_desktop' => 'public/uploads/banners/banner-hero-copos.jpg',
        'link_url' => 'loja.php',
        'ativo' => 1
    ];
}

if (count($banners) === 1) {
    $banners[] = [
        'titulo' => 'Arte em Cada Detalhe',
        'subtitulo' => 'Personalização exclusiva para qualquer ocasião.',
        'imagem_desktop' => $banners[0]['imagem_desktop'],
        'link_url' => 'loja.php',
        'ativo' => 1
    ];
}
?>

<main>
    <!-- Swiper Hero Section -->
    <section class="relative bg-subtle overflow-hidden">
        <div class="swiper main-hero-swiper">
            <div class="swiper-wrapper">
                <?php if (!empty($banners)): ?>
                    <?php foreach ($banners as $b): ?>
                    <div class="swiper-slide min-h-[85vh] flex items-center pt-32 sm:pt-40 lg:pt-52 pb-24 md:pb-40">
                        <div class="max-w-360 mx-auto px-6 md:px-12 relative z-10 w-full">
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                                <!-- Hero Content Left -->
                                <div class="hero-content overflow-hidden">
                                    <div class="hero-badge reveal">
                                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                                        Athos Artes
                                    </div>
                                    <h1 class="text-2xl sm:text-5xl lg:text-6xl font-heading font-black leading-tight mb-8 text-main reveal slide-title">
                                        <?php 
                                            $tit = !empty($b['titulo']) ? $b['titulo'] : 'Presentes Personalizados de Luxo';
                                            echo $tit;
                                        ?>
                                    </h1>
                                    <p class="text-lg text-subtle mb-10 max-w-lg leading-relaxed reveal slide-desc">
                                        <?php echo $b['subtitulo'] ?: 'Personalização exclusiva para presentes que encantam.'; ?>
                                    </p>
                                    <div class="flex flex-col sm:flex-row gap-5 reveal">
                                        <a href="<?php echo $b['link_url'] ?: 'agendamento.php'; ?>" class="btn-studio-primary text-center">Saiba Mais ✦</a>
                                        <a href="loja.php" class="btn-studio-ghost text-center">Ver Catálogo</a>
                                    </div>
                                </div>

                                <!-- Hero Image Right (Dojo Tilt) -->
                                <div class="relative reveal lg:h-150">
                                    <div class="relative z-10 h-full">
                                        <picture>
                                            <source media="(max-width: 768px)" srcset="<?php echo BASE_URL . (!empty($b['imagem_mobile']) ? $b['imagem_mobile'] : (!empty($b['imagem_desktop']) ? $b['imagem_desktop'] : 'public/img/logo-studio-fallback.jpg')); ?>">
                                            <img src="<?php echo BASE_URL . (!empty($b['imagem_desktop']) ? $b['imagem_desktop'] : 'public/img/logo-studio-fallback.jpg'); ?>" alt="Banner Studio" class="hero-img-dojo w-full h-full object-cover rounded-[3rem]">
                                        </picture>
                                    </div>

                                    <!-- Floating Badges Dojo-Style -->
                                    <div class="studio-badge top-[10%] -left-[10%] animate-bounce-slow hidden md:flex">
                                        <div class="w-10 h-10 bg-brand-primary rounded-xl flex items-center justify-center text-white shadow-lg">
                                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-black uppercase tracking-widest text-muted">Saúde</span>
                                            <span class="block text-xs font-bold text-main">Personalização</span>
                                        </div>
                                    </div>

                                    <div class="studio-badge bottom-[15%] -right-[5%] animate-bounce-slow hidden md:flex" style="animation-delay: 1.5s;">
                                        <div class="w-10 h-10 bg-brand-primary rounded-xl flex items-center justify-center text-on-accent shadow-lg">
                                            <i data-lucide="microscope" class="w-6 h-6"></i>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-black uppercase tracking-widest text-muted">Biotecnologia</span>
                                            <span class="block text-xs font-bold text-main">Exclusiva</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Pagination -->
            <div class="swiper-pagination bottom-12!"></div>
            
            <!-- Navigation -->
            <div class="hidden lg:flex swiper-button-next text-brand-primary! after:text-2xl! mr-8"></div>
            <div class="hidden lg:flex swiper-button-prev text-brand-primary! after:text-2xl! ml-8"></div>
        </div>

        <!-- Wave Divider Dojo Style -->
        <div class="absolute bottom-0 left-0 w-full leading-none overflow-hidden h-24 pointer-events-none z-20">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-full fill-main">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="opacity-10 fill-brand"></path>
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5,73.84-4.36,147.54,16.88,218.2,35.26,69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" class="fill-main"></path>
            </svg>
        </div>
    </section>

    <!-- Tratamentos e Diferenciais Section -->
    <section class="py-32 bg-main border-b border-main">
        <div class="max-w-360 mx-auto px-6 md:px-12">
            <div class="text-center mb-24 reveal">
                <h2 class="text-3xl md:text-4xl font-heading font-bold mb-6 text-main">Tratamentos de <span class="text-brand">Alta Performance</span></h2>
                <div class="w-20 h-1 bg-brand-primary mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Card 1 -->
                <div class="card-studio reveal">
                    <div class="card-icon">
                        <i data-lucide="thermometer" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-main">Terapia Capilar</h3>
                    <p class="text-subtle text-sm leading-relaxed">
                        Diagnóstico completo e tratamento de patologias do couro cabeludo e haste, focando em saúde e crescimento capilar.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="card-studio reveal delay-150">
                    <div class="card-icon">
                        <i data-lucide="zap" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-main">Acabamento Premium</h3>
                    <p class="text-subtle text-sm leading-relaxed">
                        Materiais selecionados e processos de gravação de alta tecnologia para um resultado impecável.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="card-studio reveal delay-300">
                    <div class="card-icon">
                        <i data-lucide="droplets" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-main">Entrega Ágil</h3>
                    <p class="text-subtle text-sm leading-relaxed">
                        Logística eficiente para garantir que seus pedidos cheguem no prazo combinado, com segurança total.
                    </p>
                </div>
            </div>
        </div>
    </section>
          <!-- Seção Sobre Nós -->
    <section class="py-32 lg:py-48 bg-main relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-brand-primary/5 -skew-x-12 transform origin-right opacity-30"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-brand-primary/10 blur-[120px] rounded-full opacity-20"></div>

        <div class="max-w-360 mx-auto px-6 md:px-12 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-24 items-start">
                
                <!-- Coluna da Imagem -->
                <div class="lg:col-span-5 relative reveal-left">
                    <div class="relative z-10 rounded-[10rem_3rem_10rem_3rem] overflow-hidden border-2 border-brand-primary/80 shadow-[0_45px_90px_-25px_rgba(75,44,32,0.85)] group aspect-4/5">
                        <?php 
                        $physicalPath = __DIR__ . '/public/logo-athos-artes.svg';
                        $urlPath = BASE_URL . 'public/logo-athos-artes.svg';
                        ?>
                        <img src="<?php echo $urlPath; ?>?v=<?php echo time(); ?>" 
                             alt="Athos Artes" 
                             class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-105 p-12 bg-white">
                        <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/20 to-transparent pointer-events-none"></div>
                        <div class="absolute bottom-6 left-6 right-6 z-20">
                            <div class="flex flex-col gap-2">
                                <h3 class="text-white font-serif italic text-3xl md:text-4xl tracking-tight [text-shadow:0_4px_20px_rgba(75,44,32,1)]">
                                    Arte & Personalização
                                </h3>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-px bg-[var(--brand-copper)]"></div>
                                    <p class="text-[var(--brand-copper)] text-[10px] uppercase font-bold tracking-[0.3em]">Desde 2020</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -top-10 -right-10 w-32 h-32 border-t-2 border-r-2 border-[#d4af37]/30 rounded-tr-[4rem] pointer-events-none"></div>
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 border-b-2 border-l-2 border-[#d4af37]/30 rounded-bl-[4rem] pointer-events-none"></div>
                </div>

                <!-- Coluna de Texto -->
                <div class="lg:col-span-7 space-y-12">
                    <div class="reveal-right">
                        <span class="inline-block px-4 py-1.5 rounded-full bg-brand-primary/10 border border-brand-primary/20 text-brand-primary text-[10px] uppercase font-bold tracking-[0.4em] mb-6">Sobre a Athos Artes</span>
                        <h2 class="text-3xl md:text-5xl font-heading font-bold text-main leading-tight mb-10">Paixão por criar <br><span class="text-brand-primary italic font-serif font-normal">momentos especiais.</span></h2>
                        
                        <div class="space-y-6 text-subtle text-base leading-relaxed font-light">
                            <p class="border-l-4 border-brand-primary/30 pl-8 italic text-main/90 bg-brand-primary/5 py-4 rounded-r-3xl">
                                "Transformamos objetos comuns em memórias inesquecíveis. Cada presente carrega emoção, história e afeto."
                            </p>
                            <p class="pl-8">
                                Somos especializados em presentes personalizados: canecas, quadros, garrafas térmicas e muito mais. Cada peça é criada com carinho para transformar momentos em memórias cheias de significado.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-16">
                            <div class="p-8 rounded-4xl bg-card border border-main hover:border-brand-primary/30 transition-all group">
                                <div class="w-14 h-14 rounded-3xl bg-brand-primary/10 flex items-center justify-center mb-6 border border-brand-primary/20 group-hover:scale-110 transition-transform">
                                    <i data-lucide="palette" class="w-7 h-7 text-brand-primary"></i>
                                </div>
                                <h4 class="text-main font-bold text-xl mb-3">Design Exclusivo</h4>
                                <p class="text-subtle text-sm leading-relaxed">Artes personalizadas que capturam a essência da sua celebração.</p>
                            </div>
                            <div class="p-8 rounded-4xl bg-card border border-main hover:border-brand-primary/30 transition-all group">
                                <div class="w-14 h-14 rounded-3xl bg-brand-primary/10 flex items-center justify-center mb-6 border border-brand-primary/20 group-hover:scale-110 transition-transform">
                                    <i data-lucide="award" class="w-7 h-7 text-brand-primary"></i>
                                </div>
                                <h4 class="text-main font-bold text-xl mb-3">Qualidade Premium</h4>
                                <p class="text-subtle text-sm leading-relaxed">Materiais selecionados e duráveis para presentes que marcam.</p>
                            </div>
                        </div>

                        <div class="pt-12">
                            <a href="https://wa.me/5521966539999" target="_blank" class="btn-studio-primary px-12 py-6 text-sm!">
                                Solicitar Orçamento
                                <i data-lucide="arrow-right" class="w-6 h-6 ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção Vitrines -->
    <section class="py-16 bg-subtle">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12 reveal">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-main mb-4">Explore Nossas <span class="text-brand">Categorias</span></h2>
                <p class="text-subtle text-sm">Presentes para todos os momentos especiais</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php
                $vitrines = array_slice($banners, 3, 7); // Pega as vitrines (do id 4 em diante)
                foreach ($vitrines as $v):
                ?>
                <a href="<?php echo $v['link_url'] ?: 'loja.php'; ?>" class="group relative rounded-3xl overflow-hidden aspect-square reveal">
                    <img src="<?php echo BASE_URL . ltrim($v['imagem_desktop'], '/'); ?>" alt="<?php echo $v['titulo']; ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4">
                        <h3 class="text-white font-bold text-lg"><?php echo $v['titulo']; ?></h3>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Seção Produtos em Destaque -->
    <section class="py-32 bg-main relative overflow-hidden">
        <div class="max-w-360 mx-auto px-6 md:px-12 relative z-10">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-8 reveal">
                <div>
                    <h2 class="text-4xl md:text-5xl font-heading font-bold text-main leading-tight mb-4">Mais <span class="text-brand italic">Vendidos</span></h2>
                    <p class="text-subtle text-[10px] font-bold uppercase tracking-[0.4em]">Escolhas que encantam</p>
                </div>
                <div class="flex gap-4">
                    <a href="loja.php" class="btn-studio-ghost px-8 py-3 text-[10px] uppercase tracking-widest">Ver Todos ✦</a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                <?php if (!empty($produtosDestaque)): ?>
                    <?php foreach ($produtosDestaque as $produto): ?>
                    <div class="card-product-luxe reveal group/card">
                        <!-- Imagem com Botão de Detalhes -->
                        <div class="product-img-wrapper">
                            <!-- Badge de Destaque Premium -->
                            <div class="absolute top-4 left-4 z-20 bg-glass backdrop-blur-md border border-main text-[10px] font-black uppercase tracking-[0.2em] px-3 py-1 rounded-full shadow-sm" style="color: var(--brand-accent);">
                                <i data-lucide="award" class="w-2.5 h-2.5 inline mr-1"></i> Destaque
                            </div>
                            
                            <img src="<?php echo $produto['imagem']; ?>" alt="<?php echo $produto['nome']; ?>" class="w-full h-full object-cover">
                            <a href="javascript:void(0)" onclick="window.verProduto(<?php echo $produto['id']; ?>)" class="btn-details-glass border-none cursor-pointer flex items-center justify-center no-underline">
                                <i data-lucide="eye" class="w-4 h-4 mr-2 inline"></i>
                                Ver Detalhes
                            </a>
                        </div>
                        
                        <!-- Conteúdo do Card -->
                        <div class="flex flex-col flex-1 gap-4 px-2">
                            <h3 class="product-name cursor-pointer hover:text-brand-primary transition-colors">
                                <a href="javascript:void(0)" onclick="window.verProduto(<?php echo $produto['id']; ?>)" class="no-underline text-inherit"><?php echo $produto['nome']; ?></a>
                            </h3>
                            
                            <div class="mt-auto">
                                <div class="flex items-center justify-between mb-4">
                                    <span class="price-tag"><?php echo formatarPreco($produto['preco']); ?></span>
                                    <div class="text-[10px] text-muted uppercase font-bold tracking-tighter">Em até 10x</div>
                                </div>

                                <!-- Botão de Compra Direta -->
                                <button onclick="adicionarAoCarrinho(<?php echo $produto['id']; ?>, '<?php echo addslashes($produto['nome']); ?>', <?php echo $produto['preco']; ?>, '<?php echo $produto['imagem']; ?>')" class="btn-buy-luxe group/btn">
                                    <i data-lucide="shopping-bag" class="w-4 h-4 transition-transform group-hover/btn:scale-125"></i>
                                    Adicionar à Sacola
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-full py-20 text-center border-2 border-dashed border-main/10 rounded-[4rem]">
                        <i data-lucide="package" class="w-12 h-12 text-main/10 mx-auto mb-4"></i>
                        <p class="text-main/20 text-sm italic">Consulte nossos produtos no catálogo geral.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Seção CTA -->
    <section class="py-32 px-6 relative overflow-hidden">
        <div class="max-w-360 mx-auto cta-glass-card reveal text-center">
            <div class="relative z-10 max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-4 mb-8">
                    <div class="w-12 h-px bg-brand-primary/30"></div>
                    <i data-lucide="gift" class="w-8 h-8 text-brand-primary"></i>
                    <div class="w-12 h-px bg-brand-primary/30"></div>
                </div>

                <h2 class="text-4xl md:text-6xl font-heading mb-10 leading-tight text-main italic">
                    Transforme momentos em <br /> 
                    <span class="text-brand-primary font-bold not-italic">Memórias</span> <br />
                    inesquecíveis.
                </h2>
                
                <p class="text-subtle text-lg md:text-xl mb-16 font-light leading-relaxed">
                    Cada presente personalizado carrega emoção, história e afeto. <br class="hidden md:block">
                    Surpreenda quem você ama com algo único e especial.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-8">
                    <a href="loja.php" class="btn-luxe-glow group">
                        Explorar Catálogo
                        <i data-lucide="arrow-right" class="w-5 h-5 transition-transform group-hover:translate-x-2"></i>
                    </a>
                    
                    <a href="https://wa.me/5521966539999" target="_blank" class="text-[10px] font-black uppercase tracking-[0.3em] text-muted hover:text-brand-primary transition-colors flex items-center gap-3 group">
                        Falar no WhatsApp
                        <span class="w-6 h-px bg-muted group-hover:w-10 group-hover:bg-brand-primary transition-all"></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

<script>
$(document).ready(function() {
        // --- SWIPER INITIALIZATION ---
        const heroSwiper = new Swiper('.main-hero-swiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            on: {
                init: function () {
                    animateSlide(this.slides[this.activeIndex]);
                },
                slideChangeTransitionStart: function () {
                    animateSlide(this.slides[this.activeIndex]);
                }
            }
        });

        function animateSlide(slide) {
            // Reset existing animations
            gsap.set($(slide).find('.reveal'), { y: 40, opacity: 0 });
            
            // Trigger new animations
            gsap.to($(slide).find('.reveal'), {
                y: 0,
                opacity: 1,
                duration: 1,
                stagger: 0.15,
                ease: "power3.out",
                overwrite: true
            });
            
            gsap.from($(slide).find('.hero-img-dojo'), {
                scale: 1.1,
                duration: 2,
                ease: "power2.out",
                overwrite: true
            });
        }

        // --- MICRO-INTERAÇÕES DE PRODUTOS ---
        $(document).on('mouseenter', '.card-product-luxe', function() {
            gsap.to($(this), { 
                y: -10, 
                boxShadow: "0 30px 60px rgba(16, 185, 129, 0.15)", 
                duration: 0.4, 
                ease: "power2.out" 
            });
        }).on('mouseleave', '.card-product-luxe', function() {
            gsap.to($(this), { 
                y: 0, 
                boxShadow: "0 10px 40px rgba(0, 0, 0, 0.5)", 
                duration: 0.4, 
                ease: "power2.out" 
            });
        });

        // --- GLOBAL REVEAL ON SCROLL ---
        const reveals = document.querySelectorAll('.reveal:not(.swiper-slide .reveal)');
        reveals.forEach(el => {
            let delay = 0;
            if (el.classList.contains('delay-150')) delay = 0.15;
            if (el.classList.contains('delay-300')) delay = 0.3;
            if (el.classList.contains('delay-450')) delay = 0.45;

            gsap.from(el, {
                scrollTrigger: {
                    trigger: el,
                    start: "top 90%",
                    toggleActions: "play none none none"
                },
                y: 40,
                opacity: 0,
                duration: 1,
                delay: delay,
                ease: "power2.out"
            });
        });

        // --- ANIMAÇÃO ELEMENTOS FLUTUANTES (CTA) ---
        gsap.to('.floating-icon', {
            y: "random(-20, 20)",
            x: "random(-10, 10)",
            rotation: "random(-15, 15)",
            duration: "random(2, 4)",
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut",
            stagger: {
                amount: 1,
                from: "random"
            }
        });
    });
</script>

</main>

<?php include 'includes/footer.php'; ?>
