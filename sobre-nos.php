<?php
require_once 'includes/db.php';
$page_title = "Athos Artes | Quem Somos - Presentes Personalizados";
$page_description = "Conheça a história da Athos Artes. Somos especializados em presentes personalizados criativos: canecas, quadros, garrafas térmicas e lembranças que transformam momentos em memórias.";
include 'includes/header.php';
?>

<main class="pt-44 pb-32 bg-main relative overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[150px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-1/4 h-1/4 bg-blue-500 opacity-5 blur-[150px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 mb-12 text-[10px] uppercase font-bold tracking-[0.3em] text-muted">
            <a href="index.php" class="hover:text-brand-primary transition-colors">Início</a>
            <span>/</span>
            <span class="text-brand-primary">Sobre Nós</span>
        </nav>

        <!-- Hero Section -->
        <section class="mb-32">
            <div class="text-center max-w-4xl mx-auto mb-16">
                <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-brand-primary mb-6 italic">✨ Nossa História</span>
                <h1 class="text-5xl md:text-7xl font-heading text-main italic mb-8 leading-tight">
                    Presentes que <span class="text-brand-primary">Encantam</span> & Personalizam Momentos
                </h1>
                <p class="text-lg text-muted font-light leading-relaxed max-w-2xl mx-auto">
                    Transformamos emoções em arte. Cada peça que criamos carrega histórias, sentimentos e o carinho que você quer transmitir.
                </p>
            </div>

            <!-- Image Gallery -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal">
                <div class="aspect-[4/5] rounded-[3rem] overflow-hidden bg-card border border-main shadow-xl">
                    <img src="https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?w=400&h=500&fit=crop" alt="Artesanato personalizado" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
                <div class="aspect-[4/5] rounded-[3rem] overflow-hidden bg-card border border-main shadow-xl md:mt-16">
                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=400&h=500&fit=crop" alt="Processo de criação" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
                <div class="aspect-[4/5] rounded-[3rem] overflow-hidden bg-card border border-main shadow-xl">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&h=500&fit=crop" alt="Embalagem de presente" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="mb-32" id="sobre">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div class="reveal">
                    <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-brand-primary mb-6 italic">💎 Nossos Valores</span>
                    <h2 class="text-4xl md:text-5xl font-heading text-main italic mb-8 leading-tight">
                        Mais que Produtos, <span class="text-brand-primary">Conexões</span>
                    </h2>
                    <p class="text-muted leading-relaxed mb-8">
                        Acreditamos que cada presente é uma oportunidade de criar memórias. Por isso, dedicamos atenção aos detalhes em cada peça que produzimos.
                    </p>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4 p-6 bg-card rounded-2xl border border-main hover:border-brand-primary/30 transition-all">
                            <div class="w-12 h-12 bg-brand-primary/10 rounded-xl flex items-center justify-center text-brand-primary shrink-0">
                                <i data-lucide="heart" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-main mb-2">Feito com Amor</h4>
                                <p class="text-sm text-muted">Cada peça é cuidadosamente personalizada para transmitir carinho e afeto.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-6 bg-card rounded-2xl border border-main hover:border-brand-primary/30 transition-all">
                            <div class="w-12 h-12 bg-brand-primary/10 rounded-xl flex items-center justify-center text-brand-primary shrink-0">
                                <i data-lucide="sparkles" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-main mb-2">Exclusividade</h4>
                                <p class="text-sm text-muted">Transformamos suas ideias em peças únicas que não existem em nenhum outro lugar.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-6 bg-card rounded-2xl border border-main hover:border-brand-primary/30 transition-all">
                            <div class="w-12 h-12 bg-brand-primary/10 rounded-xl flex items-center justify-center text-brand-primary shrink-0">
                                <i data-lucide="package-check" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-main mb-2">Qualidade Garantida</h4>
                                <p class="text-sm text-muted">Trabalhamos com materiais premium e acabamento impecável em cada detalhe.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="reveal delay-150">
                    <div class="bg-glass backdrop-blur-xl border border-main rounded-[3rem] p-12 text-center">
                        <div class="w-24 h-24 bg-brand-primary/10 rounded-full flex items-center justify-center mx-auto mb-8">
                            <i data-lucide="trophy" class="w-12 h-12 text-brand-primary"></i>
                        </div>
                        <h3 class="text-3xl font-heading text-main italic mb-4">+5.000</h3>
                        <p class="text-muted mb-8">Clientes felizes que transformaram momentos em memórias</p>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="bg-subtle rounded-2xl p-6">
                                <h4 class="text-2xl font-bold text-brand-primary mb-2">61+</h4>
                                <p class="text-xs text-muted uppercase tracking-widest">Categorias</p>
                            </div>
                            <div class="bg-subtle rounded-2xl p-6">
                                <h4 class="text-2xl font-bold text-brand-primary mb-2">25+</h4>
                                <p class="text-xs text-muted uppercase tracking-widest">Produtos</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Timeline Section -->
        <section class="mb-32">
            <div class="text-center mb-16 reveal">
                <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-brand-primary mb-6 italic">📅 Nossa Jornada</span>
                <h2 class="text-4xl md:text-5xl font-heading text-main italic">
                    Como <span class="text-brand-primary">Começamos</span>
                </h2>
            </div>

            <div class="relative">
                <div class="absolute left-1/2 top-0 bottom-0 w-px bg-brand-primary/20 transform -translate-x-1/2 hidden md:block"></div>
                
                <div class="space-y-16">
                    <div class="flex flex-col md:flex-row items-center gap-8 reveal">
                        <div class="md:w-1/2 md:text-right md:pr-16">
                            <span class="text-brand-primary font-bold text-lg">Início</span>
                            <h4 class="text-xl font-heading text-main italic mt-2 mb-4">A Ideia Nasceu</h4>
                            <p class="text-muted text-sm">Tudo começou com a vontade de criar presentes únicos que transmitissem sentimentos genuínos. Cada peça conta uma história especial.</p>
                        </div>
                        <div class="w-12 h-12 bg-brand-primary rounded-full flex items-center justify-center text-white font-bold z-10 shrink-0">1</div>
                        <div class="md:w-1/2 md:pl-16">
                            <img src="https://images.unsplash.com/photo-1452860606245-08befc0ff44e?w=400&h=300&fit=crop" alt="Início" class="rounded-2xl shadow-xl w-full">
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row-reverse items-center gap-8 reveal">
                        <div class="md:w-1/2 md:text-left md:pl-16">
                            <span class="text-brand-primary font-bold text-lg">Crescimento</span>
                            <h4 class="text-xl font-heading text-main italic mt-2 mb-4">Expandindo Horizontes</h4>
                            <p class="text-muted text-sm">Com muita dedicação, ampliamos nosso catálogo para atender cada vez mais ocasiões especiais: nascimento, casamento, amizade e muito mais.</p>
                        </div>
                        <div class="w-12 h-12 bg-brand-primary rounded-full flex items-center justify-center text-white font-bold z-10 shrink-0">2</div>
                        <div class="md:w-1/2 md:pr-16">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop" alt="Crescimento" class="rounded-2xl shadow-xl w-full">
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center gap-8 reveal">
                        <div class="md:w-1/2 md:text-right md:pr-16">
                            <span class="text-brand-primary font-bold text-lg">Hoje</span>
                            <h4 class="text-xl font-heading text-main italic mt-2 mb-4">Referência em Personalização</h4>
                            <p class="text-muted text-sm">Hoje somos referência em presentes personalizados, unindo criatividade, qualidade e carinho em cada peça que enviamos.</p>
                        </div>
                        <div class="w-12 h-12 bg-brand-primary rounded-full flex items-center justify-center text-white font-bold z-10 shrink-0">3</div>
                        <div class="md:w-1/2 md:pl-16">
                            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop" alt="Hoje" class="rounded-2xl shadow-xl w-full">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="text-center reveal">
            <div class="bg-glass backdrop-blur-xl border border-main rounded-[3rem] p-16 max-w-3xl mx-auto">
                <h2 class="text-4xl font-heading text-main italic mb-6">
                    Pronto para criar <span class="text-brand-primary">memórias</span>?
                </h2>
                <p class="text-muted mb-10 max-w-xl mx-auto">
                    Explore nosso catálogo e encontre o presente perfeito para transformar momentos especiais em memórias inesquecíveis.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="loja.php" class="btn-studio-primary inline-flex items-center gap-3">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        Ver Catálogo
                    </a>
                    <a href="https://wa.me/5521966539999" target="_blank" class="btn-studio-ghost inline-flex items-center gap-3">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                        Falar no WhatsApp
                    </a>
                </div>
            </div>
        </section>

    </div>
</main>

<?php include 'includes/footer.php'; ?>