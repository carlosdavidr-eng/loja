<?php
/**
 * 🎨 produtos_view.php - Arquitetura Master-Detail (Paridade com Pedidos)
 * Loja - Gestão Pro de Produtos
 */
require_once dirname(__DIR__, 3) . '/includes/config.php';
?>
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
    <title>Gestão de Produtos - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="../public/css/dashboard-tailwind.css">
    <link rel="stylesheet" href="../public/css/themes.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@1,900&display=swap" rel="stylesheet">
    
    <!-- Theme Optimization & Flash Prevention -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'dark';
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.BASE_URL = '<?= BASE_URL ?>';</script>
    <meta name="csrf-token" content="<?php echo $_SESSION['token_csrf']; ?>">
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Conteúdo Principal -->
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">

        <!-- VIEW 1: LISTAGEM ELITE  -->
        <!-- ======================= -->
        <section id="viewListagem" class="space-y-12">
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
                <div>
                    <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2">Acervo de <span class="text-brand-primary">Produtos</span></h1>
                    <p class="text-muted text-[10px] font-black uppercase tracking-[.4em]">Gestão completa da vitrine biotecnológica</p>
                </div>
                <div class="flex items-center gap-4">
                    <?php include __DIR__ . '/partials/header_actions.php'; ?>
                    <button onclick="App.novo()" class="btn-studio-primary flex items-center gap-4 h-max">
                        <i data-lucide="plus" class="w-5 h-5"></i> 
                        <span>Novo Produto</span>
                    </button>
                </div>
            </header>

            <section class="glass-elite rounded-4xl p-8 flex flex-col lg:flex-row gap-6">
                <div class="flex-1 relative">
                    <span class="premium-label">Buscar Produto</span>
                    <div class="relative">
                        <input type="text" id="filtro-termo" placeholder="Digite o nome do item..." class="premium-input pl-14">
                        <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted/40"></i>
                    </div>
                </div>
                
                <div class="w-full lg:w-64">
                    <span class="premium-label">Categoria</span>
                    <select id="filtro-categoria" class="premium-input cursor-pointer">
                        <option value="">Todas as Categorias</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="w-full lg:w-48">
                    <span class="premium-label">Visualização</span>
                    <select id="filtro-status" class="premium-input text-brand-primary cursor-pointer">
                        <option value="">Tudo</option>
                        <option value="1">Ativos</option>
                        <option value="0">Inativos</option>
                    </select>
                </div>
            </section>

                <div class="glass-elite rounded-4xl overflow-hidden shadow-2xl border border-main">
                    <div class="overflow-x-auto lg:overflow-visible">
                        <table class="w-full text-left hidden md:table">
                            <thead>
                                <tr class="border-b border-main bg-main/5">
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest w-28">Preview</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest">Identificação / Categoria</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest text-center">Valor Pro</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest text-center">Visibilidade</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-produtos" class="divide-y divide-main/5">
                                <!-- JS AJAX -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile List (Responsive Shielding) -->
                    <div id="lista-produtos-mobile" class="md:hidden space-y-4 p-4">
                        <!-- Cards injetados via JS -->
                    </div>
                <div id="loader-lista" class="p-32 text-center text-muted/10">
                    <div class="w-12 h-12 border-4 border-brand-primary border-t-transparent rounded-full animate-spin mx-auto mb-6"></div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-muted">Sincronizando Banco de Dados...</p>
                </div>
            </div>
        </section>

        <!-- ======================= -->
        <!-- VIEW 2: FORMULÁRIO ELITE -->
        <!-- ======================= -->
        <section id="viewFormulario" class="hidden space-y-12 max-w-7xl mx-auto">
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
                <div class="flex items-center gap-8">
                    <button onclick="App.voltarParaLista()" class="w-16 h-16 glass-elite rounded-2xl flex items-center justify-center text-muted hover:bg-brand-primary hover:text-brand-deep transition-all group">
                        <i data-lucide="arrow-left" class="w-6 h-6 transition-transform group-hover:-translate-x-1"></i>
                    </button>
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2" id="form-titulo-header">Novo Produto</h1>
                        <p class="text-[10px] uppercase font-black tracking-[0.3em] text-brand-primary mt-2">Detalhamento Técnico do Acervo</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="App.voltarParaLista()" class="glass-elite px-8 py-5 rounded-2xl flex items-center gap-3 text-[10px] font-black uppercase text-muted hover:text-main transition-all">
                        Cancelar
                    </button>
                </div>
            </header>

            <form id="form-produto" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start h-full pb-20">
                <input type="hidden" name="id" id="prod-id">
                <input type="hidden" name="imagem_atual" id="prod-imagem-atual">

                <!-- Coluna Lateral: Imagem -->
                <div class="lg:col-span-4 space-y-8">
                    <div class="glass-elite p-10 rounded-4xl">
                        <div class="flex items-center gap-4 mb-8">
                            <i data-lucide="image" class="w-5 h-5 text-brand-primary"></i>
                            <h3 class="text-xs font-black uppercase tracking-widest text-muted">Ativo Visual</h3>
                        </div>
                        
                        <label class="img-preview-container cursor-pointer group" id="box-preview">
                            <img id="img-preview-el" src="" class="hidden">
                            <div id="placeholder-preview" class="flex flex-col items-center gap-4 text-muted/10 group-hover:text-brand-primary transition-all">
                                <i data-lucide="upload-cloud" class="w-12 h-12"></i>
                                <span class="text-[9px] font-black uppercase tracking-widest">Carregar Arquivo</span>
                            </div>
                            <input type="file" name="imagem" id="input-imagem" class="hidden" accept="image/*">
                            <input type="hidden" name="imagem_url" id="prod-imagem-url">
                        </label>
                        
                        <button type="button" onclick="App.abrirBiblioteca()" class="w-full py-4 mt-6 bg-main/5 border border-main rounded-2xl text-[9px] font-black uppercase tracking-widest text-muted hover:text-brand-primary hover:border-brand-primary/30 transition-all flex items-center justify-center gap-3">
                            <i data-lucide="image" class="w-4 h-4"></i> Selecionar da Biblioteca
                        </button>
                    </div>
                </div>

                <!-- Coluna Principal: Dados -->
                <div class="lg:col-span-8 space-y-10">
                    <div class="glass-elite p-12 rounded-4xl">
                        <div class="flex items-center gap-4 mb-10">
                            <i data-lucide="edit-3" class="w-5 h-5 text-brand-primary"></i>
                            <h3 class="text-xs font-black uppercase tracking-widest text-muted">Dados Cadastrais</h3>
                        </div>

                        <div class="space-y-8">
                            <div>
                                <span class="premium-label">Nome Comercial do Produto</span>
                                <input type="text" name="nome" id="prod-nome" required class="premium-input text-xl font-playfair italic" placeholder="Ex: Shampoo Vinext Biotecnológico">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <span class="premium-label">Preço de Venda (R$)</span>
                                    <div class="relative">
                                        <input type="text" name="preco" id="prod-preco" required class="premium-input font-bold" placeholder="0,00">
                                        <span class="absolute left-6 top-1/2 -translate-y-1/2 text-muted/20 font-black text-xs">R$</span>
                                    </div>
                                </div>
                                <div>
                                    <span class="premium-label">Preço de Oferta (Opcional)</span>
                                    <input type="text" name="preco_antigo" id="prod-preco-antigo" class="premium-input text-muted" placeholder="0,00">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <span class="premium-label">Categoria Estratégica</span>
                                    <select name="id_categoria" id="prod-categoria" required class="premium-input">
                                        <option value="">Selecionar Categoria...</option>
                                        <?php foreach ($categorias as $cat): ?>
                                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nome']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <span class="premium-label">Status de Visibilidade</span>
                                    <select name="ativo" id="prod-ativo" class="premium-input text-brand-primary font-bold">
                                        <option value="1">Ativo na Vitrine</option>
                                        <option value="0">Ocultar Produto</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <span class="premium-label">Descrição Geral do Produto</span>
                                <textarea name="descricaoGeral" id="prod-descricao" rows="6" class="premium-input resize-none leading-relaxed" placeholder="Descreva os benefícios e tecnologia do produto..."></textarea>
                            </div>

                            <div class="pt-6">
                                <label class="flex items-center gap-5 p-6 rounded-3xl bg-main/5 border border-main cursor-pointer group hover:border-brand-primary/30 transition-all">
                                    <div class="w-10 h-10 border-2 border-main rounded-xl flex items-center justify-center transition-all group-hover:border-brand-primary">
                                        <input type="checkbox" name="destaque" id="prod-destaque" value="1" class="w-6 h-6 accent-brand-primary opacity-0 absolute">
                                        <i data-lucide="star" class="w-5 h-5 text-muted/10 group-hover:text-brand-primary transition-all check-star"></i>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black uppercase text-muted block group-hover:text-main transition-colors">Exibir em Destaque</span>
                                        <p class="text-[9px] text-muted/10 uppercase tracking-widest mt-1">Aparecerá na Home e topo da Loja</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btn-salvar" class="w-full h-16 btn-studio-primary text-xs flex items-center justify-center gap-4 mt-8 hover:scale-[1.02]">
                        <i data-lucide="save" class="w-5 h-5"></i>
                        <span>Confirmar e Salvar Alterações</span>
                    </button>
                </div>
            </form>
        </section>
    </main>

    <script>
        lucide.createIcons();

        function toggleSidebar() {
            $('#sidebar').toggleClass('active');
        }

        // 🧠 App Engine - Loja
        const App = {
            init() {
                this.carregarProdutos();
                this.bindEvents();
            },

            bindEvents() {
                $('#filtro-termo, #filtro-categoria, #filtro-status').on('change keyup', () => this.carregarProdutos());
                $('#form-produto').on('submit', (e) => this.salvar(e));
                $('#input-imagem').on('change', (e) => this.previewImagem(e));
                
                // Toggle visual do destaque
                $('#prod-destaque').on('change', function() {
                    $('.check-star').toggleClass('text-brand-primary', this.checked).toggleClass('text-muted/10', !this.checked);
                });
            },

            async carregarProdutos() {
                $('#loader-lista').show();
                $('#lista-produtos').hide();
                try {
                    const res = await $.post('produtos.php', {
                        acao: 'listar',
                        token_csrf: $('meta[name="csrf-token"]').attr('content'),
                        termo: $('#filtro-termo').val(),
                        id_categoria: $('#filtro-categoria').val(),
                        ativo: $('#filtro-status').val()
                    });
                    if (res.sucesso) this.renderizarLista(res.dados);
                } finally {
                    $('#loader-lista').hide();
                    $('#lista-produtos').fadeIn();
                }
            },

            renderizarLista(dados) {
                let h = '', m = '';
                
                if (!dados || dados.length === 0) {
                    h = '<tr><td colspan="5" class="p-32 text-center text-muted uppercase font-black tracking-widest text-xs">Nenhum produto em estoque</td></tr>';
                    m = '<div class="py-12 text-center text-muted uppercase font-black tracking-widest text-[10px]">Nenhum produto em estoque</div>';
                } else {
                    dados.forEach(item => {
                        let imgUrl = '../public/img/placeholder.jpg';
                        if (item.imagem) {
                            imgUrl = item.imagem.startsWith('http') ? item.imagem : (window.BASE_URL + item.imagem);
                        }
                        const fallbackSvg = "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Crect width='100%25' height='100%25' fill='%23022c22'/%3E%3Cpath d='M30 40 L50 60 L70 40' stroke='%2310b981' stroke-width='4' fill='none'/%3E%3C/svg%3E";
                        const statusClass = item.ativo == 1 ? 'bg-brand-primary/5 text-brand-primary border-brand-primary/20' : 'bg-red-500/5 text-red-500 border-red-500/20';
                        const preco = parseFloat(item.preco).toLocaleString('pt-BR', {minimumFractionDigits:2});
                        const precoAntigo = item.preco_antigo > 0 ? parseFloat(item.preco_antigo).toLocaleString('pt-BR', {minimumFractionDigits:2}) : null;

                        // Desktop
                        h += `
                        <tr class="table-row-hover transition-all duration-300 group border-b border-main">
                            <td class="px-6 py-4">
                                <div class="w-12 h-14 rounded-lg border border-main overflow-hidden bg-main/20 shadow-xl group-hover:border-brand-primary/30 transition-all flex items-center justify-center">
                                    <img src="${imgUrl}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" onerror="this.onerror=null; this.src='${fallbackSvg}';">
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <h4 class="text-[10px] font-black uppercase tracking-widest text-main mb-1">${item.nome}</h4>
                                <div class="flex items-center gap-2">
                                    <span class="bg-main/5 text-muted text-[8px] font-black uppercase tracking-widest px-2 py-0.5 rounded-md">#${item.id}</span>
                                    <span class="text-[8px] uppercase tracking-widest text-brand-primary font-black">${item.categoria_nome || 'Home Care'}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="text-[11px] font-black text-main tracking-widest">R$ ${preco}</div>
                                ${precoAntigo ? `<div class="text-[8px] text-muted line-through mt-0.5">R$ ${precoAntigo}</div>` : ''}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full font-black text-[8px] uppercase tracking-widest ${statusClass}">
                                    <div class="w-1.5 h-1.5 rounded-full ${item.ativo == 1 ? 'bg-brand-primary' : 'bg-red-500'} animate-pulse"></div>
                                    ${item.ativo == 1 ? 'Ativo' : 'Inativo'}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="App.editar(${item.id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center text-muted hover:text-brand-primary hover:border-brand-primary/30 transition-all group/btn shadow-[0_0_15px_transparent] hover:shadow-brand-primary/10">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <button onclick="App.excluir(${item.id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center text-muted hover:text-red-500 hover:border-red-500/20 transition-all group/btn">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;

                        // Mobile
                        m += `
                        <div class="glass-elite p-5 rounded-3xl border border-main relative overflow-hidden group active:scale-[0.98] transition-transform">
                            <div class="flex gap-4 items-center mb-4">
                                <div class="w-20 h-20 rounded-2xl border border-main overflow-hidden bg-main/20 shrink-0">
                                    <img src="${imgUrl}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='${fallbackSvg}';">
                                </div>
                                <div class="flex-1">
                                    <div class="text-[8px] text-muted font-black uppercase tracking-widest mb-1">#${item.id} • ${item.categoria_nome || 'Home Care'}</div>
                                    <h4 class="font-bold text-sm text-main line-clamp-2">${item.nome}</h4>
                                    <div class="flex items-center gap-3 mt-2">
                                        <span class="text-brand-primary font-black text-xs">R$ ${preco}</span>
                                        ${precoAntigo ? `<span class="text-[8px] text-muted line-through">R$ ${precoAntigo}</span>` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="App.editar(${item.id})" class="flex-1 py-3 rounded-2xl bg-brand-primary/10 text-brand-primary border border-brand-primary/20 text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2">
                                    <i data-lucide="edit-3" class="w-3 h-3"></i> Editar
                                </button>
                                <button onclick="App.excluir(${item.id})" class="w-12 h-12 rounded-2xl bg-red-500/5 border border-red-500/10 flex items-center justify-center text-red-500/40 hover:text-red-500 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>`;
                    });
                }
                
                $('#lista-produtos').html(h);
                $('#lista-produtos-mobile').html(m);
                lucide.createIcons();
            },

            async editar(id) {
                const res = await $.post('produtos.php', { 
                    acao: 'buscar', 
                    id: id,
                    token_csrf: $('meta[name="csrf-token"]').attr('content')
                });
                if (res.sucesso) {
                    const p = res.dados;
                    $('#prod-id').val(p.id);
                    $('#prod-nome').val(p.nome);
                    $('#prod-preco').val(parseFloat(p.preco).toLocaleString('pt-BR', {minimumFractionDigits:2}));
                    $('#prod-preco-antigo').val(p.preco_antigo ? parseFloat(p.preco_antigo).toLocaleString('pt-BR', {minimumFractionDigits:2}) : '');
                    $('#prod-categoria').val(p.id_categoria);
                    $('#prod-descricao').val(p.descricaoGeral);
                    $('#prod-ativo').val(p.ativo);
                    $('#prod-destaque').prop('checked', p.destaque == 1).trigger('change');
                    $('#prod-imagem-atual').val(p.imagem);
                    
                    if (p.imagem) {
                        const previewUrl = p.imagem.startsWith('http') ? p.imagem : (window.BASE_URL + p.imagem);
                        $('#img-preview-el').attr('src', previewUrl).show();
                        $('#placeholder-preview').hide();
                    }
                    this.exibirFormulario('Editar Produto');
                }
            },

            novo() {
                $('#form-produto')[0].reset();
                $('#prod-id').val('');
                $('#prod-imagem-atual').val('');
                $('#prod-destaque').prop('checked', false).trigger('change');
                $('#img-preview-el').hide();
                $('#placeholder-preview').show();
                this.exibirFormulario('Novo Produto');
            },

            exibirFormulario(titulo) {
                $('#form-titulo-header').text(titulo);
                
                gsap.to('#viewListagem', { x: -30, opacity: 0, duration: 0.4, ease: 'power2.in', onComplete: () => {
                    $('#viewListagem').addClass('hidden');
                    $('#viewFormulario').removeClass('hidden');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    gsap.fromTo('#viewFormulario', { x: 30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.5, ease: 'power2.out' });
                }});
            },

            voltarParaLista() {
                gsap.to('#viewFormulario', { x: 30, opacity: 0, duration: 0.4, ease: 'power2.in', onComplete: () => {
                    $('#viewFormulario').addClass('hidden');
                    $('#viewListagem').removeClass('hidden');
                    this.carregarProdutos();
                    gsap.fromTo('#viewListagem', { x: -30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.5, ease: 'power2.out' });
                }});
            },

            async salvar(e) {
                e.preventDefault();
                const btn = $('#btn-salvar');
                const orig = btn.html();
                btn.prop('disabled', true).html('<div class="w-6 h-6 border-2 border-brand-deep border-t-transparent rounded-full animate-spin"></div> Gravando...');

                const formData = new FormData(e.target);
                formData.append('acao', 'salvar');
                formData.append('token_csrf', $('meta[name="csrf-token"]').attr('content'));
                
                try {
                    const res = await $.ajax({ url: 'produtos.php', type: 'POST', data: formData, processData: false, contentType: false });
                    if (res.sucesso) {
                        Swal.fire({ 
                            title: 'Sucesso!', 
                            text: res.mensagem, 
                            icon: 'success', 
                            background: 'var(--bg-main)', 
                            color: 'var(--text-main)', 
                            confirmButtonColor: '#D4AF37' 
                        });
                        this.voltarParaLista();
                    } else {
                        Swal.fire({
                            title: 'Erro',
                            text: res.erro,
                            icon: 'error',
                            background: 'var(--bg-main)',
                            color: 'var(--text-main)',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                } catch (e) {
                    Swal.fire({
                        title: 'Erro',
                        text: 'Falha na comunicação com o servidor.',
                        icon: 'error',
                        background: 'var(--bg-main)',
                        color: 'var(--text-main)',
                        confirmButtonColor: '#ef4444'
                    });
                } finally {
                    btn.prop('disabled', false).html(orig);
                }
            },

            async excluir(id) {
                const res = await Swal.fire({ 
                    title: 'Segurança Studio', 
                    text: 'Deseja realmente remover este item do acervo?', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonColor: '#D4AF37', 
                    cancelButtonColor: 'var(--bg-main)', 
                    confirmButtonText: 'Sim, remover!',
                    cancelButtonText: 'Manter item',
                    background: 'var(--bg-main)', 
                    color: 'var(--text-main)' 
                });

                if (res.isConfirmed) {
                    const call = await $.post('produtos.php', { 
                        acao: 'excluir', 
                        id: id,
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    if (call.sucesso) { 
                        this.carregarProdutos(); 
                        Swal.fire({
                            title: 'Removido!',
                            text: 'O item não consta mais no acervo.',
                            icon: 'success',
                            background: 'var(--bg-main)',
                            color: 'var(--text-main)',
                            confirmButtonColor: '#D4AF37'
                        }); 
                    }
                }
            },

            previewImagem(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = ex => { $('#img-preview-el').attr('src', ex.target.result).show(); $('#placeholder-preview').hide(); }
                    reader.readAsDataURL(file);
                }
            }
        };

        $(document).ready(() => App.init());

        // Callbacks Globais para a Biblioteca de Mídia
        window.onImageSelected = function(file) {
            App.onImageSelected(file);
        };

        window.closeMediaModal = function() {
            $('#mediaModalContainer').removeClass('flex').addClass('hidden');
            $('#mediaIframe').attr('src', '');
        };

        // Extensão do App para Mídia
        App.abrirBiblioteca = function() {
            const url = 'midia.php?mode=select&pasta=produtos';
            $('#mediaIframe').attr('src', url);
            $('#mediaModalContainer').removeClass('hidden').addClass('flex');
        };

        App.onImageSelected = function(file) {
            // Atualizar o preview
            $('#img-preview-el').attr('src', '../' + file.url).show();
            $('#placeholder-preview').hide();
            
            // Definir o valor no campo oculto
            $('#prod-imagem-url').val(file.url);
            
            // Limpar o input de arquivo para não sobrescrever
            $('#input-imagem').val('');
            
            window.closeMediaModal();
        };

        // Hook no preview original para limpar seleção da biblioteca
        const originalPreview = App.previewImagem;
        App.previewImagem = function(e) {
            originalPreview.call(this, e);
            $('#prod-imagem-url').val(''); // Limpa seleção se houver novo upload
        };
    </script>

    <!-- Modal de Mídia (Iframe) -->
    <div id="mediaModalContainer" class="fixed inset-0 bg-overlay backdrop-blur-2xl z-[100] hidden items-center justify-center p-4 md:p-12">
        <div class="glass-elite w-full max-w-6xl rounded-[3rem] overflow-hidden border border-main shadow-[0_50px_100px_-20px_rgba(0,0,0,0.5)] relative" style="height: 90vh !important;">
            <button onclick="window.closeMediaModal()" class="absolute top-8 right-8 w-12 h-12 glass-elite rounded-2xl flex items-center justify-center text-muted hover:text-main hover:bg-red-500/10 hover:border-red-500/30 transition-all z-[110]">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <div class="w-full h-full relative z-[100]">
                <iframe id="mediaIframe" src="" class="w-full h-full border-none bg-transparent"></iframe>
            </div>
        </div>
    </div>
</body>
</html>



