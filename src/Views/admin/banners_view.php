<?php
/**
 * 🎨 banners_view.php - Vitrine de Campanhas Elite (SPA Grid)
 * Loja - Arquitetura Master
 */
require_once dirname(__DIR__, 3) . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrine Elite - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/dashboard-tailwind.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/themes.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@1,900&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script>window.BASE_URL = '<?= BASE_URL ?>';</script>
    <meta name="csrf-token" content="<?php echo $_SESSION['token_csrf']; ?>">
    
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
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Conteúdo Principal -->
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">
            
            <!-- VIEW: LISTAGEM (GRID) -->
            <section id="viewListagem" class="space-y-12">
                <header class="flex flex-col md:flex-row md:items-center justify-between gap-10 mb-16 animate__animated animate__fadeInDown">
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2">Vitrine de <span class="text-brand-primary">Campanhas</span></h1>
                        <p class="text-muted text-[10px] font-black uppercase tracking-[0.4em]">Design Visual e Comunicação Estratégica</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <?php include __DIR__ . '/partials/header_actions.php'; ?>
                        <button onclick="App.novo()" class="btn-studio-primary flex items-center gap-4 h-max shadow-2xl">
                            <i data-lucide="plus" class="w-5 h-5"></i> 
                            <span>Nova Campanha</span>
                        </button>
                    </div>
                </header>

                <!-- Grid de Banners -->
                <div id="grid-banners" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    <!-- Injetado via AJAX -->
                </div>

                <!-- Loader -->
                <div id="loader-lista" class="p-32 text-center text-muted/10">
                    <div class="w-12 h-12 border-4 border-brand-primary border-t-transparent rounded-full animate-spin mx-auto mb-6"></div>
                    <p class="text-[10px] font-black uppercase tracking-[.2em] text-muted">Sincronizando Vitrine...</p>
                </div>
            </section>

            <!-- VIEW: FORMULÁRIO (SPA) -->
            <section id="viewFormulario" class="hidden space-y-12 max-w-6xl mx-auto pb-32">
                <header class="flex items-center gap-10 mb-16">
                    <button onclick="App.voltarParaLista()" class="w-16 h-16 rounded-[1.5rem] glass-elite flex items-center justify-center text-muted hover:text-brand-primary hover:bg-brand-primary/10 transition-all group border border-main">
                        <i data-lucide="arrow-left" class="w-6 h-6 transition-transform group-hover:-translate-x-1"></i>
                    </button>
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2" id="form-titulo-header">Nova Campanha</h1>
                        <p class="text-[10px] uppercase font-black tracking-[0.4em] text-muted mt-1">Refinamento de Arte e Redirecionamento</p>
                    </div>
                </header>

                <form id="form-banner" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                    <input type="hidden" name="id" id="banner-id">
                    <input type="hidden" name="ajax" value="1">
                    
                    <!-- Coluna Conteúdo -->
                    <div class="lg:col-span-8 space-y-12">
                        <div class="glass-elite p-12 rounded-[3.5rem] border border-main space-y-12 shadow-2xl relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-64 h-64 bg-brand-primary/5 blur-[100px] -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

                            <div class="space-y-10">
                                <div class="space-y-4">
                                    <span class="premium-label ml-2">Título de Impacto (H1)</span>
                                    <input type="text" name="titulo" id="banner-titulo" required class="premium-input w-full text-2xl font-playfair italic" placeholder="Ex: Luxo Capilar">
                                </div>
                                <div class="space-y-4">
                                    <span class="premium-label ml-2">Subtítulo de Apoio</span>
                                    <textarea name="subtitulo" id="banner-subtitulo" rows="3" class="premium-input w-full resize-none leading-relaxed" placeholder="Ex: Tecnologia de regeneração profunda..."></textarea>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                    <div class="space-y-4">
                                        <span class="premium-label ml-2">Link de Ação (CTA)</span>
                                        <div class="relative">
                                            <i data-lucide="link" class="absolute left-6 top-1/2 -translate-y-1/2 w-4 h-4 text-muted/20"></i>
                                            <input type="text" name="link_url" id="banner-link" class="premium-input w-full pl-14 font-bold" placeholder="agendamento.php">
                                        </div>
                                    </div>
                                    <div class="space-y-4">
                                        <span class="premium-label ml-2">Ordem na Vitrine</span>
                                        <div class="relative">
                                            <i data-lucide="layers" class="absolute left-6 top-1/2 -translate-y-1/2 w-4 h-4 text-muted/20"></i>
                                            <input type="number" name="ordem" id="banner-ordem" class="premium-input w-full pl-14 font-black">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ativo Visual Desktop -->
                        <div class="glass-elite p-12 rounded-[3.5rem] border border-main space-y-10 shadow-2xl">
                            <div class="flex items-center gap-4 mb-4">
                                <i data-lucide="monitor" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Versão Desktop (1920x800)</h3>
                            </div>
                            <div class="space-y-6">
                                <div class="relative w-full aspect-[21/9] rounded-[2rem] bg-main/5 border-2 border-dashed border-main overflow-hidden group hover:border-brand-primary/30 transition-all duration-700 cursor-pointer shadow-inner">
                                    <input type="file" name="imagem_desktop" id="inp-desk" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">
                                    <input type="hidden" name="lib_imagem_desktop" id="lib-desk" value="">
                                    <img id="prev-desk" src="" class="absolute inset-0 w-full h-full object-cover z-10 hidden">
                                    <div id="ph-desk" class="absolute inset-0 flex flex-col items-center justify-center text-muted/10 gap-4 z-10">
                                        <i data-lucide="image-plus" class="w-12 h-12"></i>
                                        <span class="text-[9px] font-black uppercase tracking-[0.4em]">Banner Horizontal</span>
                                    </div>
                                </div>
                                <button type="button" onclick="App.abrirBiblioteca('desk')" class="w-full py-4 bg-main/5 border border-main rounded-2xl text-[9px] font-black uppercase tracking-[0.2em] text-muted hover:text-main hover:bg-brand-primary/10 hover:border-brand-primary/20 transition-all flex items-center justify-center gap-4">
                                    <i data-lucide="search" class="w-4 h-4"></i> Buscar da Biblioteca de Elite
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Coluna Lateral -->
                    <div class="lg:col-span-4 space-y-12">
                        <div class="glass-elite p-10 rounded-[3rem] border border-main space-y-8 shadow-2xl">
                            <div class="flex items-center gap-4">
                                <i data-lucide="power" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Controle</h3>
                            </div>
                            <label class="flex items-center justify-between p-6 bg-main/5 rounded-3xl border border-main cursor-pointer group hover:border-brand-primary/20 transition-all">
                                <span class="text-[9px] font-black uppercase tracking-widest text-muted group-hover:text-main transition-colors">Visível na Home</span>
                                <div class="relative">
                                    <input type="checkbox" name="ativo" id="banner-ativo" class="sr-only peer">
                                    <div class="w-14 h-8 bg-main/10 rounded-full peer peer-checked:bg-brand-primary/20 transition-all border border-main peer-checked:border-brand-primary"></div>
                                    <div class="absolute left-1.5 top-1.5 w-5 h-5 bg-main/40 rounded-full peer-checked:bg-brand-primary peer-checked:translate-x-6 transition-all shadow-xl shadow-black/50"></div>
                                </div>
                            </label>
                        </div>

                        <!-- Arte Mobile -->
                        <div class="glass-elite p-10 rounded-[3.5rem] border border-main space-y-8 shadow-2xl text-center">
                            <div class="flex items-center gap-4 text-left">
                                <i data-lucide="smartphone" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Versão Mobile</h3>
                            </div>
                            <div class="relative w-48 aspect-[9/16] mx-auto rounded-[2.5rem] bg-main/5 border-2 border-dashed border-main overflow-hidden group hover:border-brand-primary/30 transition-all duration-700 cursor-pointer shadow-2xl">
                                <input type="file" name="imagem_mobile" id="inp-mob" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">
                                <input type="hidden" name="lib_imagem_mobile" id="lib-mob" value="">
                                <img id="prev-mob" src="" class="absolute inset-0 w-full h-full object-cover z-10 hidden">
                                <div id="ph-mob" class="absolute inset-0 flex flex-col items-center justify-center text-muted/10 gap-4 z-10 p-8">
                                    <i data-lucide="upload" class="w-8 h-8"></i>
                                    <span class="text-[8px] font-black uppercase tracking-widest">Arte Vertical</span>
                                </div>
                            </div>
                            <button type="button" onclick="App.abrirBiblioteca('mob')" class="w-full py-4 bg-main/5 border border-main rounded-2xl text-[9px] font-black uppercase tracking-widest text-muted hover:text-main hover:bg-brand-primary/10 hover:border-brand-primary/20 transition-all flex items-center justify-center gap-4">
                                <i data-lucide="image" class="w-4 h-4"></i> Biblioteca Mobile
                            </button>
                        </div>

                        <!-- Botão Mestre -->
                        <button type="submit" id="btn-salvar" class="w-full h-24 bg-brand-primary text-brand-deep rounded-[2.5rem] shadow-[0_20px_50px_rgba(16,185,129,0.15)] hover:scale-[1.02] active:scale-[0.98] transition-all flex flex-col items-center justify-center gap-1 group relative overflow-hidden">
                            <div class="absolute inset-0 bg-white/10 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                            <div class="relative z-10 flex items-center gap-4">
                                <i data-lucide="save" class="w-6 h-6"></i>
                                <span class="text-[11px] font-black uppercase tracking-[0.5em]">Sincronizar Vitrine</span>
                            </div>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <style>
        .premium-input {
            background: rgba(255, 255, 255, 0.02);
            border-color: var(--border-main) !important;
            border-radius: 1.5rem !important;
            padding: 1.25rem 1.5rem !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            color: var(--text-main) !important;
            outline: none !important;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .premium-input:focus {
            border-color: rgba(212, 175, 55, 0.4) !important;
            background: var(--input-bg);
            box-shadow: 0 15px 40px -15px rgba(212, 175, 55, 0.3);
            transform: translateY(-2px);
        }
        .premium-label {
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: rgba(212, 175, 55, 0.8);
            display: block;
        }
    </style>

    <!-- Modal de Mídia (Iframe) -->
    <div id="mediaModalContainer" class="fixed inset-0 bg-overlay backdrop-blur-2xl z-[100] hidden items-center justify-center p-4 md:p-12">
        <div class="glass-elite w-full max-w-6xl rounded-[3rem] overflow-hidden border border-main shadow-[0_50px_100px_-20px_rgba(0,0,0,0.5)] relative" style="height: 90vh !important;">
            <button onclick="App.fecharBiblioteca()" class="absolute top-8 right-8 w-12 h-12 glass-elite rounded-2xl flex items-center justify-center text-muted hover:text-main hover:bg-red-500/10 hover:border-red-500/30 transition-all z-[110]">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <div class="w-full h-full relative z-[100]">
                <iframe id="mediaIframe" src="" class="w-full h-full border-none bg-transparent"></iframe>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // 🧠 Engine Master Banners
        const App = {
            init() {
                this.carregarBanners();
                this.bindEvents();
            },

            bindEvents() {
                $('#form-banner').on('submit', (e) => this.salvar(e));
                
                // Previews dinâmicos
                this.setupPreview('#inp-desk', '#prev-desk', '#ph-desk', '#lib-desk');
                this.setupPreview('#inp-mob', '#prev-mob', '#ph-mob', '#lib-mob');
            },

            async carregarBanners() {
                $('#loader-lista').show();
                $('#grid-banners').hide().empty();
                
                try {
                    const res = await $.post('banners.php', { 
                        acao: 'listar',
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    
                    if (res.sucesso) {
                        this.renderizarGrid(res.dados);
                    }
                } finally {
                    $('#loader-lista').hide();
                    $('#grid-banners').fadeIn();
                }
            },

            renderizarGrid(dados) {
                const html = dados.map((item, idx) => {
                    const imgUrl = item.imagem_desktop ? (window.BASE_URL + item.imagem_desktop.replace(/^\/+/, '')) : '';
                    return `
                    <div class="glass-elite rounded-[2.5rem] border border-main overflow-hidden group hover:border-brand-primary/30 transition-all duration-500 shadow-2xl animate__animated animate__fadeInUp" style="animation-delay: ${idx * 0.1}s">
                        <div class="relative aspect-[16/9] overflow-hidden">
                            <img src="${imgUrl}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-60"></div>
                            
                            <!-- Ordem Badge -->
                            <div class="absolute top-4 left-4 w-8 h-8 rounded-full glass-elite flex items-center justify-center text-[10px] font-black border border-main text-main">
                                ${item.ordem}
                            </div>

                            <!-- Status Badge -->
                            <div class="absolute top-4 right-4 px-3 py-1 rounded-full text-[7px] font-black uppercase tracking-widest border ${item.ativo == 1 ? 'border-brand-primary/30 text-brand-primary bg-brand-primary/10' : 'border-main text-muted bg-main/5'}">
                                ${item.ativo == 1 ? 'Ativo na Vitrine' : 'Oculto'}
                            </div>
                        </div>

                        <div class="p-8 space-y-4">
                            <h3 class="text-lg font-playfair italic text-main line-clamp-1 group-hover:text-brand-primary transition-colors">${item.titulo || 'Sem Título'}</h3>
                            <p class="text-[9px] text-muted font-medium uppercase tracking-widest line-clamp-2 leading-relaxed h-8">${item.subtitulo || 'Nenhuma descrição secundária definida.'}</p>
                            
                            <div class="pt-6 flex items-center justify-between border-t border-main">
                                <button onclick="App.editar(${item.id})" class="flex items-center gap-2 text-[9px] font-black uppercase tracking-widest text-muted hover:text-brand-primary transition-colors group/btn">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i> Personalizar
                                </button>
                                <button onclick="App.excluir(${item.id})" class="w-10 h-10 rounded-xl bg-main/5 flex items-center justify-center text-muted hover:text-red-500 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                }).join('');
                
                $('#grid-banners').html(html || `
                    <div class="col-span-full py-40 flex flex-col items-center justify-center text-center">
                        <div class="w-32 h-32 bg-main/5 rounded-[3rem] flex items-center justify-center mb-10 text-muted/5 border border-main shadow-2xl">
                            <i data-lucide="image-off" class="w-16 h-16 opacity-20"></i>
                        </div>
                        <h3 class="text-xl font-bold uppercase tracking-[0.2em] text-muted/20 mb-4 italic font-playfair italic">Vitrine Silenciosa</h3>
                        <p class="text-[10px] text-muted/10 uppercase font-black tracking-[.3em]">Nenhuma campanha ativa no momento</p>
                        <button onclick="App.novo()" class="mt-12 px-10 py-5 bg-brand-primary/10 border border-brand-primary/20 rounded-2xl text-[10px] font-black uppercase tracking-widest text-brand-primary hover:bg-brand-primary hover:text-brand-deep transition-all">
                            Começar Nova Campanha
                        </button>
                    </div>
                `);
                lucide.createIcons();
            },

            novo() {
                $('#form-banner')[0].reset();
                $('#banner-id').val('0');
                $('#prev-desk, #prev-mob').hide().attr('src', '');
                $('#ph-desk, #ph-mob').show();
                $('#lib-desk, #lib-mob').val('');
                this.exibirFormulario('Nova Campanha');
            },

            async editar(id) {
                try {
                    const res = await $.post('banners.php', { 
                        acao: 'buscar', 
                        id: id,
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    
                    if (res.sucesso) {
                        const b = res.dados;
                        $('#banner-id').val(b.id);
                        $('#banner-titulo').val(b.titulo);
                        $('#banner-subtitulo').val(b.subtitulo);
                        $('#banner-link').val(b.link_url);
                        $('#banner-ordem').val(b.ordem);
                        $('#banner-ativo').prop('checked', b.ativo == 1);
                        
                        // Previews
                        if (b.imagem_desktop) {
                            $('#prev-desk').attr('src', window.BASE_URL + b.imagem_desktop.replace(/^\/+/, '')).show();
                            $('#ph-desk').hide();
                        } else {
                            $('#prev-desk').hide(); $('#ph-desk').show();
                        }

                        if (b.imagem_mobile) {
                            $('#prev-mob').attr('src', window.BASE_URL + b.imagem_mobile.replace(/^\/+/, '')).show();
                            $('#ph-mob').hide();
                        } else {
                            $('#prev-mob').hide(); $('#ph-mob').show();
                        }

                        this.exibirFormulario('Refinar Campanha');
                    }
                } catch (e) {
                    Swal.fire({
                        title: 'Erro',
                        text: 'Falha ao buscar dados do banner.',
                        icon: 'error',
                        background: 'var(--bg-main)',
                        color: 'var(--text-main)',
                        confirmButtonColor: '#ef4444'
                    });
                }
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
                    this.carregarBanners();
                    gsap.fromTo('#viewListagem', { x: -30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.5, ease: 'power2.out' });
                }});
            },

            async salvar(e) {
                e.preventDefault();
                const btn = $('#btn-salvar');
                const orig = btn.html();
                btn.prop('disabled', true).addClass('opacity-50');
                
                const formData = new FormData(e.target);
                formData.append('acao', 'salvar');
                formData.append('token_csrf', $('meta[name="csrf-token"]').attr('content'));

                try {
                    const res = await $.ajax({ 
                        url: 'banners.php', 
                        type: 'POST', 
                        data: formData, 
                        processData: false, 
                        contentType: false 
                    });
                    
                    if (res.sucesso) {
                        Swal.fire({ 
                            title: 'Vitrine Atualizada!', 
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
                    btn.prop('disabled', false).removeClass('opacity-50').html(orig);
                }
            },

            async excluir(id) {
                const res = await Swal.fire({ 
                    title: 'Segurança Studio', 
                    text: 'Deseja realmente remover esta campanha da vitrine?', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonColor: '#D4AF37', 
                    cancelButtonColor: 'var(--bg-main)', 
                    confirmButtonText: 'Sim, remover!',
                    background: 'var(--bg-main)', 
                    color: 'var(--text-main)' 
                });

                if (res.isConfirmed) {
                    const call = await $.post('banners.php', { 
                        acao: 'excluir', 
                        id: id,
                        ajax: 1,
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    if (call.sucesso) { 
                        this.carregarBanners(); 
                        Swal.fire({
                            title: 'Removido!',
                            text: call.mensagem,
                            icon: 'success',
                            background: 'var(--bg-main)',
                            color: 'var(--text-main)'
                        }); 
                    }
                }
            },

            // Biblioteca de Mídia
            currentPrefix: '',
            abrirBiblioteca(prefix) {
                this.currentPrefix = prefix;
                const url = 'midia.php?mode=select&pasta=banners';
                $('#mediaIframe').attr('src', url);
                $('#mediaModalContainer').removeClass('hidden').addClass('flex');
            },

            fecharBiblioteca() {
                $('#mediaModalContainer').removeClass('flex').addClass('hidden');
                $('#mediaIframe').attr('src', '');
            },

            setupPreview(inputSelector, imgSelector, placeholderSelector, libSelector) {
                $(inputSelector).on('change', function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            $(imgSelector).attr('src', e.target.result).fadeIn().removeClass('hidden');
                            if (placeholderSelector) $(placeholderSelector).hide();
                            if (libSelector) $(libSelector).val('');
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        };

        $(document).ready(() => App.init());

        // Callback Global da Mídia
        window.onImageSelected = function(file) {
            const prefix = App.currentPrefix;
            $(`#prev-${prefix}`).attr('src', window.BASE_URL + file.url).fadeIn().removeClass('hidden');
            $(`#ph-${prefix}`).hide();
            $(`#lib-${prefix}`).val(file.url);
            $(`#inp-${prefix}`).val('');
            App.fecharBiblioteca();
        };

        function toggleSidebar() {
            $('#sidebar').toggleClass('-translate-x-full');
            $('#backdrop').toggleClass('hidden');
        }
    </script>
</body>
</html>


