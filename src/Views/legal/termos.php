<?php 
/**
 * 🌿 Loja - View: Termos de Uso
 * Estilo: Dark Emerald Premium
 */
?>

<main class="pt-44 pb-32 bg-main relative overflow-hidden min-h-screen">
    <!-- Decorações de Fundo (Simetria Visual) -->
    <div class="absolute top-0 left-0 w-[50%] h-[50%] bg-blue-500/5 blur-[150px] rounded-full -translate-x-1/3 -translate-y-1/4 pointer-events-none z-0"></div>
    <div class="absolute bottom-0 right-0 w-[40%] h-[40%] bg-brand-primary/10 blur-[120px] rounded-full translate-x-1/4 translate-y-1/4 pointer-events-none z-0"></div>

    <div class="max-w-4xl mx-auto px-6 relative z-10">
        
        <!-- Botão Voltar (SafeNav) -->
        <button 
            onclick="window.history.back()"
            class="flex items-center gap-3 text-brand-primary/60 hover:text-brand-primary transition-all mb-16 group outline-none border-none bg-transparent cursor-pointer"
        >
            <div class="w-8 h-8 rounded-full bg-brand-primary/5 flex items-center justify-center border border-brand-primary/10 group-hover:scale-110 transition-transform">
                <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            </div>
            <span class="text-[10px] uppercase tracking-[0.3em] font-black">Voltar</span>
        </button>

        <header class="mb-24 text-center md:text-left reveal">
            <div class="inline-flex items-center gap-3 mb-8 bg-brand-primary/10 border border-brand-primary/20 px-6 py-2 rounded-full">
                <i data-lucide="gavel" class="w-4 h-4 text-brand-primary"></i>
                <span class="text-[10px] uppercase tracking-[0.4em] font-black text-brand-primary/90"><?php echo e($subtitulo); ?></span>
            </div>
            <h1 class="text-5xl md:text-8xl font-heading text-main leading-tight mb-8">
                <?php 
                    $partes = explode(' ', $titulo);
                    $ultima_palavra = array_pop($partes);
                    echo implode(' ', $partes) . ' <span class="italic text-brand-primary">' . e($ultima_palavra) . '</span>';
                ?>
            </h1>
            <p class="text-muted text-xs md:text-sm uppercase tracking-[0.5em] font-bold"><?php echo e($descricao_curta); ?></p>
        </header>

        <div class="space-y-24 text-subtle leading-loose font-light reveal">
            <?php foreach ($secoes as $secao): ?>
                <section class="space-y-8">
                    <div class="flex items-center gap-6 mb-8 group">
                        <div class="w-14 h-14 rounded-2xl bg-glass border border-main flex items-center justify-center transition-all group-hover:border-brand-primary/40 group-hover:shadow-[0_0_30px_rgba(16,185,129,0.1)]">
                            <i data-lucide="<?php echo $secao['icone']; ?>" class="w-6 h-6 text-brand-primary"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-heading text-main"><?php echo e($secao['titulo']); ?></h2>
                    </div>
                    
                    <div class="pl-0 md:pl-20">
                        <p class="text-base md:text-lg mb-8"><?php echo e($secao['conteudo']); ?></p>
                        
                        <?php if (isset($secao['proibicoes'])): ?>
                            <div class="bg-glass border-l-4 border-brand-primary border-y border-r border-main p-8 rounded-r-3xl space-y-4">
                                <p class="text-[10px] uppercase tracking-widest font-black text-brand-primary mb-4 italic">Diretrizes de Segurança:</p>
                                <?php foreach ($secao['proibicoes'] as $item): ?>
                                    <div class="flex items-center gap-4 text-sm text-main/80">
                                        <i data-lucide="shield-alert" class="w-4 h-4 text-red-500"></i>
                                        <span><?php echo e($item); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endforeach; ?>

            <!-- Seção de Acordo LUXE -->
            <section class="bg-glass border border-main p-10 md:p-20 rounded-[4rem] text-center space-y-8 relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-64 h-64 bg-brand-primary/10 blur-[100px] rounded-full -translate-y-1/2 -translate-x-1/2 group-hover:scale-125 transition-transform duration-1000"></div>
                
                <h3 class="text-3xl font-heading text-main italic">Acordo Integral</h3>
                <p class="text-muted text-sm max-w-lg mx-auto leading-relaxed">Ao navegar em nossa plataforma ou clicar em "Aceito os Termos" nos formulários de cadastro, você confirma a leitura e aceitação integral destas diretrizes.</p>
                
                <div class="pt-10 flex flex-col items-center gap-2">
                    <p class="text-[10px] uppercase tracking-[0.5em] text-muted font-black">Versão Vigente</p>
                    <p class="text-xs font-bold text-brand-primary"><?php echo e($ultima_atualizacao); ?></p>
                </div>
            </section>
        </div>
    </div>
</main>
