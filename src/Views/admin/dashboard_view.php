<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="3o37i0w7ld7quo3j6fqy9ouf0to6v6" />
    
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
    fbq('init', '<?php echo META_PIXEL_ID; ?>');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=<?php echo META_PIXEL_ID; ?>&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
    <!-- Meta tag obrigatória para o Token CSRF (Simulação) conforme skill -->
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['token_csrf'] ?? '') ?>">
    <title>Admin - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="../public/css/dashboard-tailwind.css">
    <link rel="stylesheet" href="../public/css/themes.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <!-- Theme Optimization & Flash Prevention -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'dark'; // Admin padrão dark
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.classList.add('no-transitions');
            window.addEventListener('DOMContentLoaded', () => {
                document.body.setAttribute('data-theme', theme);
                setTimeout(() => {
                    document.documentElement.classList.remove('no-transitions');
                }, 100);
            });
        })();
    </script>
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Conteúdo Principal -->
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-16">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span id="greeting-icon" class="text-brand-primary">
                            <i data-lucide="sun" class="w-5 h-5"></i>
                        </span>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main"><span id="dynamic-greeting">Bom Dia</span>, <span class="text-brand-primary">Especialista</span></h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <p class="text-muted text-[10px] uppercase tracking-[0.3em] font-black">Gestão Loja</p>
                        <span class="w-[1px] h-3 bg-main/10"></span>
                        <p id="digital-clock" class="text-brand-primary/60 text-[10px] font-mono tracking-widest font-black uppercase">00:00:00</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <!-- Privacy Toggle -->
                    <button onclick="togglePrivacyMode()" id="btn-privacy" class="glass-elite w-12 h-12 rounded-2xl flex items-center justify-center text-muted hover:text-brand-primary border border-main transition-all" title="Alternar Modo Silencioso">
                        <i data-lucide="eye" class="w-5 h-5"></i>
                    </button>

                    <?php include __DIR__ . '/partials/header_actions.php'; ?>


                    <div class="glass-elite px-6 py-3 rounded-2xl flex items-center gap-3 border border-main">
                        <div class="w-2 h-2 rounded-full bg-brand-primary animate-pulse"></div>
                        <span class="text-[10px] uppercase font-bold tracking-widest text-muted">Sistema Online</span>
                    </div>
                </div>
            </header>
            
            <!-- Quick Actions Bar (Efficiency) -->
            <div class="mb-12 gs-reveal" id="quick-actions">
                <h3 class="text-[10px] font-black uppercase tracking-[0.4em] text-muted mb-6 flex items-center gap-4">
                    Ações Rápidas <span class="h-[1px] flex-1 bg-main/5"></span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="agendamentos.php?action=novo" class="glass-elite px-6 py-4 rounded-2xl flex items-center gap-4 border border-main transition-all w-full" style="display: flex !important; background-color: rgba(212, 175, 55, 0.1) !important; visibility: visible !important; opacity: 1 !important;">
                        <div class="w-10 h-10 rounded-xl bg-brand-primary/10 flex items-center justify-center text-brand-primary shrink-0">
                            <i data-lucide="calendar-plus" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black uppercase tracking-widest text-main/80">Novo Agendamento</span>
                            <span class="text-[8px] text-muted uppercase tracking-widest">Reserva Imediata</span>
                        </div>
                    </a>

                    <a href="produtos.php?action=novo" class="glass-elite px-6 py-4 rounded-2xl flex items-center gap-4 border border-main transition-all w-full" style="display: flex !important; background-color: rgba(212, 175, 55, 0.1) !important; visibility: visible !important; opacity: 1 !important;">
                        <div class="w-10 h-10 rounded-xl bg-brand-primary/10 flex items-center justify-center text-brand-primary shrink-0">
                            <i data-lucide="package-plus" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black uppercase tracking-widest text-main/80">Novo Produto</span>
                            <span class="text-[8px] text-muted uppercase tracking-widest">Adicionar ao Estoque</span>
                        </div>
                    </a>

                    <a href="clientes.php?action=novo" class="glass-elite px-6 py-4 rounded-2xl flex items-center gap-4 border border-main transition-all w-full" style="display: flex !important; background-color: rgba(212, 175, 55, 0.1) !important; visibility: visible !important; opacity: 1 !important;">
                        <div class="w-10 h-10 rounded-xl bg-brand-primary/10 flex items-center justify-center text-brand-primary shrink-0">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black uppercase tracking-widest text-main/80">Novo Cliente</span>
                            <span class="text-[8px] text-muted uppercase tracking-widest">Cadastro Rápido</span>
                        </div>
                    </a>

                    <a href="agendamentos.php?view=grade" class="glass-elite px-6 py-4 rounded-2xl flex items-center gap-4 border border-main transition-all w-full" style="display: flex !important; background-color: rgba(212, 175, 55, 0.1) !important; visibility: visible !important; opacity: 1 !important;">
                        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 flex items-center justify-center text-cyan-400 shrink-0">
                            <i data-lucide="calendar-range" class="w-5 h-5"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black uppercase tracking-widest text-main/80">Ver Grade</span>
                            <span class="text-[8px] text-muted uppercase tracking-widest">Calendário Master</span>
                        </div>
                    </a>
                </div>
            </div>

        <!-- Filtro de Data -->
        <form action="index.php" method="GET" class="glass-elite p-4 lg:p-6 rounded-3xl mb-8 flex flex-col md:flex-row items-center justify-between gap-4 w-full">
            <div class="flex items-center gap-3 w-full md:w-auto">
                <i data-lucide="calendar" class="text-brand-primary w-5 h-5"></i>
                <span class="text-xs font-bold uppercase tracking-widest text-muted whitespace-nowrap">Filtro de Período</span>
            </div>
            <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                <input type="date" name="data_inicio" id="filtroDataInicio" value="<?= htmlspecialchars((string)($dataInicio ?? '')); ?>" class="premium-input font-bold text-[10px] w-full flex-1">
                <input type="date" name="data_fim" id="filtroDataFim" value="<?= htmlspecialchars((string)($dataFim ?? '')); ?>" class="premium-input font-bold text-[10px] w-full flex-1">
                <button type="submit" class="btn-studio-primary !py-3 !px-8 sm:!py-2 sm:!px-6 text-[10px] w-full sm:w-auto">Filtrar</button>
            </div>
        </form>

        <!-- Stats Grid (Skill Dashboard-Admin: Async Loading) -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 mb-16" id="dashboard-kpis">
            
            <div class="cartao-kpi kpi-border relative overflow-hidden kpi-bg">
                <div class="absolute inset-0 bg-gradient-to-br from-brand-primary/20 to-transparent opacity-50"></div>
                <div class="absolute top-0 right-0 w-32 h-32 bg-brand-primary/20 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <h3 class="texto-esmeralda-suave flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-3 h-3"></i> Faturamento Total
                </h3>
                <div class="flex-alinhado-fim relative z-10">
                    <span class="valor-destaque-bold text-main kpi-faturamento valor-carregando">...</span>
                    <span class="status-crescimento kpi-var-faturamento">...</span>
                </div>
            </div>

            <div class="cartao-kpi kpi-bg border kpi-border">
                <div class="absolute top-0 right-0 w-32 h-32 bg-brand-primary/10 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <h3 class="texto-esmeralda-suave">Total de Pedidos</h3>
                <div class="flex-alinhado-fim">
                    <span class="valor-destaque-bold text-main kpi-pedidos valor-carregando">...</span>
                    <span class="status-crescimento kpi-var-pedidos">...</span>
                </div>
            </div>

            <div class="cartao-kpi kpi-border kpi-bg">
                <div class="absolute top-0 right-0 w-32 h-32 bg-brand-primary/20 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <h3 class="texto-esmeralda-suave">Agendamentos Fixos</h3>
                <div class="flex-alinhado-fim">
                    <span class="valor-destaque-bold text-main kpi-agendamentos valor-carregando">...</span>
                    <span class="status-crescimento kpi-var-agendamentos">...</span>
                </div>
            </div>

            <div class="cartao-kpi kpi-bg border kpi-border">
                <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-500/10 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <h3 class="texto-esmeralda-suave text-yellow-500/50">Aguardando Confirmação</h3>
                <div class="flex-alinhado-fim">
                    <span class="valor-destaque-bold text-main kpi-pendentes valor-carregando">...</span>
                    <span class="status-crescimento text-yellow-500 bg-yellow-500/10" style="color: #eab308; background: rgba(234,179,8,0.1);">Atenção</span>
                </div>
            </div>

        </div>

        <!-- Chart Suite (Ultra Modern) -->
        <div class="mb-16">
            <!-- Gráfico Master (Área) -->
            <div class="glass-elite p-4 md:p-8 rounded-[2.5rem] relative overflow-hidden group gs-reveal mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 relative z-10">
                    <h3 class="texto-esmeralda-suave m-0">Performance Estratégica</h3>
                    <div class="flex gap-2">
                        <button onclick="setModoGrafico('diario')" class="btn-modo-grafico active px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest transition-all">Diário</button>
                        <button onclick="setModoGrafico('mensal')" class="btn-modo-grafico px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest transition-all">Mensal</button>
                    </div>
                </div>
                <div class="chart-scroll-wrapper overflow-x-auto overflow-y-hidden w-full">
                    <div class="relative min-w-[600px] h-64 w-full">
                        <canvas id="kpiChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Gráficos Menores -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Polar Area (Top Serviços) -->
                <div class="glass-elite p-4 md:p-8 rounded-[2.5rem] relative overflow-hidden group gs-reveal chart-glow">
                    <h3 class="text-lg md:text-xl flex items-center gap-3 mb-6 text-main">
                        <i data-lucide="award" class="w-5 h-5 text-brand-primary"></i> Tratamentos Queridinhos
                    </h3>
                    <div class="relative h-64 w-full flex justify-center">
                        <canvas id="servicosChart"></canvas>
                    </div>
                </div>

                <!-- Doughnut 3D-Like (Top Produtos) -->
                <div class="glass-elite p-4 md:p-8 rounded-[2.5rem] relative overflow-hidden group gs-reveal chart-glow">
                    <h3 class="text-lg md:text-xl flex items-center gap-3 mb-6 text-main">
                        <i data-lucide="package" class="w-5 h-5 text-cyan-400"></i> Produtos Mais Vendidos
                    </h3>
                    <div class="relative h-64 w-full flex justify-center">
                        <canvas id="produtosChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ranking & Lists Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">

            <!-- Agendamentos Recentes -->
            <div class="lg:col-span-1 space-y-6">
                <h3 class="text-xl  flex items-center gap-3">
                    <i data-lucide="clock" class="w-5 h-5 text-brand-primary"></i> Agendamentos Recentes
                </h3>
                <div class="space-y-4">
                    <?php if (empty($recentesAgendamentos)): ?>
                        <p class="text-muted text-xs">Nenhum agendamento encontrado.</p>
                    <?php else: ?>
                        <?php foreach ($recentesAgendamentos as $ag): ?>
                        <div class="glass-elite p-6 rounded-3xl flex justify-between items-center hover:bg-brand-primary/5 transition-all border border-main">
                            <div>
                                <h4 class="font-bold text-xs mb-1 text-main"><?= htmlspecialchars((string)($ag['nome'] ?? '')); ?></h4>
                                <p class="text-[10px] uppercase tracking-widest text-brand-primary font-bold"><?= htmlspecialchars((string)($ag['nome_servico'] ?? '')); ?></p>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-bold text-muted">
                                    <?= date('d/m', strtotime($ag['data'] ?? 'now')); ?> às <?= htmlspecialchars((string)($ag['hora'] ?? '')); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pedidos Recentes -->
            <div class="lg:col-span-1 space-y-6">
                <h3 class="text-xl  flex items-center gap-3">
                    <i data-lucide="shopping-cart" class="w-5 h-5 text-brand-primary"></i> Pedidos Recentes
                </h3>
                <div class="space-y-4">
                <?php if (empty($recentesPedidos)): ?>
                        <p class="text-muted text-xs">Nenhum pedido encontrado.</p>
                    <?php else: ?>
                        <?php foreach ($recentesPedidos as $pd): ?>
                        <div class="glass-elite p-6 rounded-3xl flex justify-between items-center hover:bg-brand-primary/5 transition-all border border-main">
                            <div>
                                <h4 class="font-bold text-xs mb-1 text-main"><?= htmlspecialchars((string)($pd['cliente_nome'] ?? '')); ?></h4>
                                <p class="text-[10px] uppercase tracking-widest text-muted font-bold"><?= htmlspecialchars((string)($pd['forma_pagamento'] ?? '')); ?></p>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-bold text-brand-primary currency-value">R$ <?= number_format((float)($pd['total'] ?? 0), 2, ',', '.'); ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Marketing & Integração -->
        <div class="mt-16 mb-12">
            <h3 class="text-xl flex items-center gap-3 mb-8">
                <i data-lucide="share-2" class="w-5 h-5 text-brand-primary"></i> Ferramentas de Marketing
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Facebook Catalog Card -->
                <div class="glass-elite p-8 rounded-[2.5rem] relative overflow-hidden group border-brand-primary/10">
                    <div class="flex items-start justify-between mb-6">
                        <div class="p-4 bg-brand-primary/10 rounded-2xl text-brand-primary">
                            <!-- SVG Facebook (Corrigindo Lucide name not found) -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-8 h-8 text-brand-primary">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                            </svg>
                        </div>
                        <span class="px-3 py-1 bg-brand-primary/20 text-brand-primary text-[8px] font-bold uppercase tracking-widest rounded-full">Sincronização Ativa</span>
                    </div>
                    
                    <h4 class="text-lg font-bold mb-2">Catálogo do Facebook</h4>
                    <p class="text-xs text-muted mb-6 leading-relaxed">
                        Seus produtos são sincronizados automaticamente com o Facebook Commerce Manager através do Feed XML dinâmico.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="bg-main/20 p-4 rounded-2xl border border-main">
                            <p class="text-[8px] uppercase tracking-widest text-muted font-bold mb-2">URL do Feed para o Facebook</p>
                            <div class="flex items-center justify-between gap-3">
                                <code class="text-[9px] text-brand-primary font-mono truncate"><?= defined('BASE_URL') ? BASE_URL : '/' ?>feed.php</code>
                                <button onclick="copiarLinkFeed()" class="shrink-0 p-2 bg-brand-primary/10 text-brand-primary rounded-lg hover:bg-brand-primary hover:text-brand-deep transition-all">
                                    <i data-lucide="copy" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                        <a href="https://business.facebook.com/commerce" target="_blank" class="block w-full text-center py-3 bg-main/5 hover:bg-main/10 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all">
                            Gerenciar no Facebook
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </main>

    <script>
        lucide.createIcons();

        function copiarLinkFeed() {
            const feedUrl = '<?= defined("BASE_URL") ? BASE_URL : "/" ?>feed.php';
            navigator.clipboard.writeText(feedUrl).then(() => {
                const btn = event.currentTarget;
                const orig = $(btn).html();
                $(btn).html('<i data-lucide="check" class="w-4 h-4"></i>');
                lucide.createIcons();
                setTimeout(() => { $(btn).html(orig); lucide.createIcons(); }, 2000);
            });
        }

        let kpiChartAtual = null;
        let servicosChartAtual = null;
        let produtosChartAtual = null;

        function getThemeColors() {
            const isLight = document.documentElement.getAttribute('data-theme') === 'light';
            return {
                text: isLight ? '#52716a' : '#cbd5e1', // text-subtle
                grid: isLight ? 'rgba(212, 175, 55, 0.1)' : 'rgba(255, 255, 255, 0.05)',
                border: isLight ? '#ffffff' : '#022c22',
                tooltipBg: isLight ? 'rgba(1, 45, 34, 0.9)' : 'rgba(2, 44, 34, 0.9)'
            };
        }

        function renderizarGrafico(labels, dadosPedidos, dadosAgendamentos, rankingServicos, rankingProdutos) {
            const ctxKpi = document.getElementById('kpiChart').getContext('2d');
            const cores = getThemeColors();
            
            // Gradientes para Área
            const gradEsmeralda = ctxKpi.createLinearGradient(0, 0, 0, 400);
            gradEsmeralda.addColorStop(0, 'rgba(212, 175, 55, 0.4)');
            gradEsmeralda.addColorStop(1, 'rgba(212, 175, 55, 0)');

            const gradCiano = ctxKpi.createLinearGradient(0, 0, 0, 400);
            gradCiano.addColorStop(0, 'rgba(6, 182, 212, 0.4)');
            gradCiano.addColorStop(1, 'rgba(6, 182, 212, 0)');

            if (kpiChartAtual) kpiChartAtual.destroy();
            kpiChartAtual = new Chart(ctxKpi, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Pedidos',
                            data: dadosPedidos,
                            borderColor: '#D4AF37',
                            backgroundColor: gradEsmeralda,
                            borderWidth: 3,
                            tension: 0.5,
                            fill: true,
                            pointBackgroundColor: '#D4AF37',
                            pointBorderColor: cores.border,
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Agendamentos',
                            data: dadosAgendamentos,
                            borderColor: '#06b6d4',
                            backgroundColor: gradCiano,
                            borderWidth: 3,
                            tension: 0.5,
                            fill: true,
                            pointBackgroundColor: '#06b6d4',
                            pointBorderColor: cores.border,
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: { labels: { color: cores.text, font: { family: 'Inter', weight: 'bold' } } },
                        tooltip: {
                            backgroundColor: cores.tooltipBg,
                            titleFont: { family: 'Inter', size: 14 },
                            bodyFont: { family: 'Inter', size: 13 },
                            padding: 12,
                            cornerRadius: 12,
                            borderColor: 'rgba(212, 175, 55, 0.2)',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: cores.grid, drawBorder: false },
                            ticks: { color: cores.text, font: { family: 'Inter' } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: cores.text, font: { family: 'Inter' } }
                        }
                    }
                }
            });

            // Gráfico Polar (Serviços)
            if (rankingServicos && rankingServicos.length > 0) {
                const ctxServicos = document.getElementById('servicosChart').getContext('2d');
                if (servicosChartAtual) servicosChartAtual.destroy();
                
                servicosChartAtual = new Chart(ctxServicos, {
                    type: 'polarArea',
                    data: {
                        labels: rankingServicos.map(s => s.nome_servico),
                        datasets: [{
                            data: rankingServicos.map(s => s.total),
                            backgroundColor: [
                                'rgba(212, 175, 55, 0.7)',  // Esmeralda
                                'rgba(6, 182, 212, 0.7)',   // Ciano
                                'rgba(234, 179, 8, 0.7)',   // Amarelo
                                'rgba(139, 92, 246, 0.7)',  // Roxo
                                'rgba(239, 68, 68, 0.7)'    // Vermelho
                            ],
                            borderColor: cores.border,
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'right', labels: { color: cores.text, font: { family: 'Inter', size: 10 } } },
                            tooltip: {
                                backgroundColor: cores.tooltipBg,
                                cornerRadius: 12,
                                padding: 12
                            }
                        },
                        scales: {
                            r: {
                                ticks: { display: false },
                                grid: { color: cores.grid }
                            }
                        }
                    }
                });
            }

            // Gráfico Doughnut (Produtos)
            if (rankingProdutos && rankingProdutos.length > 0) {
                const ctxProdutos = document.getElementById('produtosChart').getContext('2d');
                if (produtosChartAtual) produtosChartAtual.destroy();
                
                produtosChartAtual = new Chart(ctxProdutos, {
                    type: 'doughnut',
                    data: {
                        labels: rankingProdutos.map(p => p.nome),
                        datasets: [{
                            data: rankingProdutos.map(p => p.total),
                            backgroundColor: [
                                'rgba(6, 182, 212, 0.8)',   // Ciano principal
                                'rgba(212, 175, 55, 0.8)',  // Esmeralda
                                'rgba(234, 179, 8, 0.8)',
                                'rgba(168, 85, 247, 0.8)',
                                'rgba(244, 63, 94, 0.8)'
                            ],
                            borderColor: cores.border,
                            borderWidth: 2,
                            hoverOffset: 15 // Efeito Exploded 3D-Like
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%', // Anel mais fino/elegante
                        plugins: {
                            legend: { position: 'right', labels: { color: cores.text, font: { family: 'Inter', size: 10 } } },
                            tooltip: {
                                backgroundColor: cores.tooltipBg,
                                cornerRadius: 12,
                                padding: 12
                            }
                        }
                    }
                });
            }
        }

        // Skill: dashboard-admin => Busca de dados assíncrona para o Dashboard
        let modoGraficoGlobal = 'diario';

        function setModoGrafico(modo) {
            modoGraficoGlobal = modo;
            $('.btn-modo-grafico').removeClass('active');
            $(`.btn-modo-grafico[onclick*="${modo}"]`).addClass('active');
            atualizarPainel();
        }

        function atualizarPainel() {
            const dataInicio = $('#filtroDataInicio').val();
            const dataFim = $('#filtroDataFim').val();
            
            // Adiciona feedback visual caso recarregando após aplicar filtro
            $('.kpi-pedidos, .kpi-agendamentos, .kpi-pendentes, .kpi-faturamento').addClass('valor-carregando');

            // Usa POST para maior segurança corporativa + Header CSRF (Simulação com jQuery)
            $.ajax({
                url: 'controllers/DashboardController.php',
                method: 'POST',
                data: { 
                    acao: 'carregar_estatisticas', 
                    data_inicio: dataInicio, 
                    data_fim: dataFim,
                    modo_grafico: modoGraficoGlobal
                },
                dataType: 'json',
                headers: { 
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                },
                success: function(resposta) {
                    if(resposta.sucesso) {
                        const dados = resposta.dados;
                        
                        // Atualiza valores e remove animação de loading
                        $('.kpi-pedidos').text(dados.total_pedidos).removeClass('valor-carregando');
                        $('.kpi-agendamentos').text(dados.total_agendamentos).removeClass('valor-carregando');
                        $('.kpi-pendentes').text(dados.agendamentos_pendentes).removeClass('valor-carregando');
                        
                        // Faturamento com formatação de moeda
                        const faturamentoFormatado = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(dados.total_faturamento);
                        $('.kpi-faturamento').html(`<span class="currency-value">${faturamentoFormatado}</span>`).removeClass('valor-carregando');

                        $('.kpi-var-pedidos').text(dados.crescimento_pedidos + '%');
                        $('.kpi-var-agendamentos').text(dados.crescimento_agendamentos + '%');
                        $('.kpi-var-faturamento').text(dados.crescimento_faturamento + '%');
                        
                        // Renderização do Chart.js + GSAP Anim Counters
                        if(dados.grafico_labels) {
                            renderizarGrafico(dados.grafico_labels, dados.grafico_dados_pedidos, dados.grafico_dados_agendamentos, dados.ranking_servicos, dados.ranking_produtos);
                        }
                    }
                },
                error: function(err) {
                    console.error('Falha ao carregar KPI', err);
                    $('.valor-carregando').text('Error').removeClass('valor-carregando');
                }
            });
        }

        function atualizarRelogio() {
            const agora = new Date();
            const horas = agora.getHours();
            const strTime = agora.toLocaleTimeString('pt-BR', { hour12: false });
            $('#digital-clock').text(strTime);

            let saudacao = "Boa noite";
            let icone = "moon";

            if (horas >= 5 && horas < 12) {
                saudacao = "Bom dia";
                icone = "sun";
            } else if (horas >= 12 && horas < 18) {
                saudacao = "Boa tarde";
                icone = "sun-medium";
            }

            $('#dynamic-greeting').text(saudacao);
            const iconHtml = `<i data-lucide="${icone}" class="w-4 h-4"></i>`;
            if ($('#greeting-icon').html() !== iconHtml) {
                $('#greeting-icon').html(iconHtml);
                lucide.createIcons();
            }
        }

        function togglePrivacyMode() {
            $('body').toggleClass('privacy-mode');
            const isPrivate = $('body').hasClass('privacy-mode');
            const icon = isPrivate ? 'eye-off' : 'eye';
            $('#btn-privacy').html(`<i data-lucide="${icon}" class="w-5 h-5"></i>`);
            lucide.createIcons();
            
            localStorage.setItem('admin_privacy_mode', isPrivate ? '1' : '0');
        }

        // Init
        $(document).ready(function() {
            if (localStorage.getItem('admin_privacy_mode') === '1') {
                togglePrivacyMode();
            }
            atualizarPainel();
            atualizarRelogio();
            setInterval(atualizarRelogio, 1000);
            
            // GSAP Animations (O WOW Factor)
            if (typeof gsap !== 'undefined') {
                const tl = gsap.timeline();
                
                // Animação do cabeçalho
                tl.from("header", { y: -50, opacity: 0, duration: 0.8, ease: "power3.out" })
                // Animação das Ações Rápidas (Stagger)
                  .from("a.glass-elite", { y: 30, opacity: 0, duration: 0.5, stagger: 0.1, ease: "back.out(1.7)" }, "-=0.4")
                // Animação dos Cartões KPI
                  .from(".cartao-kpi", { scale: 0.9, opacity: 0, duration: 0.5, stagger: 0.1, ease: "power2.out" }, "-=0.3")
                // Animação da Suíte de Gráficos (Desabrochar)
                  .from(".gs-reveal", { y: 40, opacity: 0, duration: 0.7, stagger: 0.2, ease: "power3.out" }, "-=0.2");
            }
        });
    </script>
</body>
</html>



