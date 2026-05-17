<?php 
require_once 'includes/db.php'; 
$page_title = "Tratamentos e Terapia Capilar | Especialista Irivalda Bezerra em Barra do Garças";
$page_description = "Ozonioterapia, Bio-Avaliação e Cronograma Capilar Personalizado. Descubra os tratamentos de elite para saúde capilar do Loja em Barra do Garças - MT.";
include 'includes/header.php'; 

// Filtro de busca
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

try {
    $sql = "SELECT * FROM tratamentos WHERE ativo = 1";
    $params = [];

    if ($search !== '') {
        // Sanitização básica já é feita pelo Prepared Statement
        $sql .= " AND (nome LIKE ? OR descricao LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $sql .= " ORDER BY nome ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $servicos = $stmt->fetchAll();
} catch (Exception $e) {
    $servicos = [];
}

function formatarPrecoTratamento($valor) {
    return formatarPreco((float)$valor);
}
?>

<main class="pt-44 pb-32 bg-main relative min-h-screen overflow-hidden">
    <!-- Decoração de Fundo (Padrão Studio) -->
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary/10 blur-[150px] rounded-full pointer-events-none z-0"></div>
    <div class="absolute bottom-0 left-0 w-1/4 h-1/4 bg-blue-500/5 blur-[150px] rounded-full pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        
        <!-- Cabeçalho Editorial -->
        <div class="mb-16 border-b border-black/5 dark:border-white/5 pb-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8">
                <div class="max-w-2xl">
                    <nav class="flex items-center gap-2 mb-6 text-[9px] uppercase font-bold tracking-[0.3em] text-muted">
                        <a href="index.php" class="hover:text-brand-primary transition-colors">Início</a>
                        <span>/</span>
                        <span class="text-brand-primary">Tratamentos</span>
                    </nav>
                    <div class="inline-flex items-center gap-2 bg-brand-primary/10 text-brand-primary px-4 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest mb-6 border border-brand-primary/20">
                        <i data-lucide="sparkles" class="w-3 h-3"></i> Alta Performance Capilar
                    </div>
                    <h1 class="text-5xl md:text-7xl font-heading text-main italic leading-tight mb-4">Terapias e <span class="text-brand-primary">Tratamentos</span></h1>
                    <p class="text-muted text-lg font-light max-w-xl leading-relaxed">Descubra soluções biotecnológicas aliadas ao poder da botânica para transformar a saúde dos seus fios e couro cabeludo.</p>
                </div>

                <!-- Barra de Busca -->
                <div class="relative w-full md:w-96">
                    <form action="servicos.php" method="GET">
                        <div class="flex items-center bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 rounded-2xl px-6 py-4 gap-4 focus-within:border-brand-primary/50 transition-all backdrop-blur-md">
                            <i data-lucide="search" class="w-5 h-5 text-muted"></i>
                            <input 
                                type="text" 
                                name="q"
                                placeholder="Buscar tratamento..."
                                value="<?php echo htmlspecialchars($search); ?>"
                                class="bg-transparent text-sm outline-none flex-1 text-main placeholder:text-muted" 
                            />
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="flex flex-col lg:flex-row gap-16">
            <!-- Sidebar Informativa -->
            <aside class="w-full lg:w-1/4 shrink-0 space-y-8">
                
                <!-- Card Consulta -->
                <div class="p-8 rounded-[2.5rem] bg-black/5 dark:bg-white/[0.02] border border-black/5 dark:border-white/5 backdrop-blur-xl relative overflow-hidden group">
                    <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-primary/10 blur-3xl rounded-full group-hover:w-32 group-hover:h-32 transition-all"></div>
                    <i data-lucide="shield-check" class="w-10 h-10 text-brand-primary mb-6"></i>
                    <h3 class="text-xl font-heading text-main mb-4 italic">Consulta Clínica</h3>
                    <p class="text-muted text-sm leading-relaxed mb-6 font-light">
                        Nossos tratamentos começam com uma avaliação detalhada para identificar as necessidades específicas do seu cabelo.
                    </p>
                    <a href="agendamento.php" class="inline-flex items-center gap-2 text-brand-primary text-[10px] font-bold uppercase tracking-widest hover:gap-4 transition-all">
                        Agendar Avaliação <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <!-- Card Info -->
                <div class="p-8 rounded-[2.5rem] bg-brand-primary/5 border border-brand-primary/10 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="w-12 h-12 bg-brand-primary/20 rounded-2xl flex items-center justify-center mb-6">
                            <i data-lucide="clock" class="w-6 h-6 text-brand-primary"></i>
                        </div>
                        <h4 class="text-lg font-heading text-main mb-2 italic">Horários VIP</h4>
                        <p class="text-muted text-xs leading-relaxed mb-6 font-light">
                            Atendimento exclusivo com hora marcada em ambiente privativo.
                        </p>
                        <div class="h-[1px] w-full bg-brand-primary/20"></div>
                    </div>
                </div>

                <!-- Selo de Garantia -->
                <div class="flex items-center gap-4 px-6">
                    <div class="w-12 h-12 rounded-full border border-dashed border-brand-primary/30 flex items-center justify-center shrink-0">
                        <i data-lucide="award" class="w-6 h-6 text-brand-primary"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-main">Exclusividade</p>
                        <p class="text-[9px] text-muted">Aprovado por especialistas</p>
                    </div>
                </div>

            </aside>

            <!-- Grade de Serviços -->
            <div class="flex-1">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php if (!empty($servicos)): ?>
                <?php foreach ($servicos as $servico): ?>
                <div class="group relative bg-black/5 dark:bg-white/[0.03] border border-black/5 dark:border-white/5 rounded-[3rem] p-6 flex flex-col h-full hover:bg-white/[0.06] transition-all duration-500 reveal">
                    
                    <!-- Imagem do Serviço -->
                    <div class="relative aspect-[16/9] rounded-[2rem] overflow-hidden mb-8 bg-black/10 dark:bg-white/5 border border-black/5 dark:border-white/10">
                        <img 
                            src="<?php echo htmlspecialchars($servico['imagem'] ?: 'https://images.unsplash.com/photo-1562322140-8baeececf3df?q=80&w=800'); ?>" 
                            alt="<?php echo htmlspecialchars($servico['nome']); ?>" 
                            class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                        >
                        <div class="absolute inset-0 bg-brand-dark/20 group-hover:bg-transparent transition-colors duration-500"></div>
                        
                        <!-- Badge Hover -->
                        <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center text-white border border-white/30">
                                <i data-lucide="info" class="w-5 h-5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Info do Serviço -->
                    <div class="flex-1 space-y-4 px-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] uppercase tracking-[0.3em] text-brand-primary font-black italic">
                                Terapia Especializada
                            </span>
                            <div class="flex items-center gap-1">
                                <i data-lucide="star" class="w-3 h-3 text-brand-primary fill-brand-primary"></i>
                                <span class="text-[10px] text-muted font-bold">4.9</span>
                            </div>
                        </div>
                        
                        <h3 class="text-2xl font-heading text-main group-hover:text-brand-primary transition-colors italic">
                            <?php echo htmlspecialchars($servico['nome']); ?>
                        </h3>

                        <p class="text-muted text-sm leading-relaxed line-clamp-3 font-light">
                            <?php echo htmlspecialchars($servico['descricao'] ?: 'Tratamento clínico especializado com protocolos exclusivos da linha Grandha Profissional.'); ?>
                        </p>
                    </div>

                    <!-- Rodapé do Card -->
                    <div class="px-2 pt-8 mt-8 flex items-center justify-between border-t border-black/5 dark:border-white/5">
                        <div class="flex flex-col">
                            <span class="text-[9px] uppercase tracking-widest text-muted font-bold mb-1">Investimento</span>
                            <span class="text-xl font-bold text-main">
                                <?php echo formatarPreco($servico['preco']); ?>
                            </span>
                        </div>
                        
                        <button 
                            onclick="if(typeof fbq === 'function') { fbq('track', 'ViewContent', { content_name: '<?php echo addslashes($servico['nome']); ?>', content_ids: ['<?php echo $servico['id']; ?>_service'], content_type: 'product', value: <?php echo (float)$servico['preco']; ?>, currency: 'BRL' }); } window.verProduto(<?php echo $servico['id']; ?>)"
                            class="btn-studio-primary text-[10px]!"
                        >
                            Agendar <i data-lucide="calendar" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Estado Vazio -->
                <div class="col-span-full py-32 text-center border px-12 border-dashed border-black/10 dark:border-white/10 rounded-[4rem] bg-black/5 dark:bg-white/5">
                    <div class="w-24 h-24 bg-black/10 dark:bg-white/10 rounded-full flex items-center justify-center mx-auto mb-8 text-muted">
                        <i data-lucide="package-search" class="w-12 h-12"></i>
                    </div>
                    <h2 class="text-3xl font-heading text-main mb-4 italic leading-tight">Nenhum serviço <span class="text-brand-primary">encontrado</span></h2>
                    <p class="text-muted text-base max-w-sm mx-auto font-light mb-10">Tente buscar por outro termo ou navegue por todas as nossas terapias capilares exclusivas.</p>
                    <a href="servicos.php" class="inline-block bg-brand-primary text-brand-dark px-12 py-6 rounded-3xl font-black uppercase tracking-widest text-[11px] hover:scale-105 transition-all shadow-2xl shadow-brand-primary/25">
                        Ver Todos os Tratamentos
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div> <!-- / flex-1 -->
    </div> <!-- / flex row layout -->
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Inicializa ícones Lucide
        if(typeof lucide !== 'undefined') lucide.createIcons();
        
        // Efeito Reveal Suave nos Cards
        gsap.from(".reveal", {
            duration: 1.2,
            y: 50,
            opacity: 0,
            stagger: 0.15,
            ease: "power4.out",
            scrollTrigger: {
                trigger: ".reveal",
                start: "top 85%"
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
