<?php
/**
 * 🎨 categorias_view.php - Técnica Elite (Paridade com Produtos)
 * Loja - Gestão Pro de Categorias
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
    <title>Gestão de Categorias - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/dashboard-tailwind.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/themes.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        <!-- VIEW 1: LISTAGEM ELITE -->
        <section id="viewListagem" class="space-y-12">
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
                <div>
                    <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2">Estrutura de <span class="text-brand-primary">Categorias</span></h1>
                    <p class="text-muted text-[10px] font-black uppercase tracking-[.4em]">Organização estratégica do acervo</p>
                </div>
                <div class="flex items-center gap-4">
                    <?php include __DIR__ . '/partials/header_actions.php'; ?>
                    <button onclick="App.novo()" class="btn-studio-primary flex items-center gap-4 h-max">
                        <i data-lucide="plus" class="w-5 h-5"></i> 
                        <span>Nova Categoria</span>
                    </button>
                </div>
            </header>

            <section class="glass-elite rounded-4xl p-8 flex flex-col lg:flex-row gap-6">
                <div class="flex-1 relative">
                    <span class="premium-label">Buscar Categoria</span>
                    <div class="relative">
                        <input type="text" id="filtro-termo" placeholder="Digite o nome..." class="premium-input pl-14 font-bold">
                        <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted/30"></i>
                    </div>
                </div>
                
                <div class="w-full lg:w-48">
                    <span class="premium-label">Status</span>
                    <select id="filtro-status" class="premium-input text-brand-primary cursor-pointer">
                        <option value="">Tudo</option>
                        <option value="1">Ativas</option>
                        <option value="0">Inativas</option>
                    </select>
                </div>
            </section>

                <div class="glass-elite rounded-4xl overflow-hidden shadow-2xl border border-main">
                    <div class="overflow-x-auto lg:overflow-visible">
                        <table class="w-full text-left hidden md:table">
                            <thead>
                                <tr class="border-b border-main bg-main/5 text-muted">
                                    <th class="p-8 text-[10px] font-black uppercase tracking-widest w-28">Ícone</th>
                                    <th class="p-8 text-[10px] font-black uppercase tracking-widest">Identificação / Descrição</th>
                                    <th class="p-8 text-[10px] font-black uppercase tracking-widest text-center">Ordem</th>
                                    <th class="p-8 text-[10px] font-black uppercase tracking-widest text-center">Status</th>
                                    <th class="p-8 text-[10px] font-black uppercase tracking-widest text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-categorias" class="divide-y divide-main/5 text-main">
                                <!-- JS AJAX -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile List -->
                    <div id="lista-categorias-mobile" class="md:hidden space-y-4 p-4">
                        <!-- Cards injetados via JS -->
                    </div>
                <div id="loader-lista" class="p-32 text-center text-muted/10">
                    <div class="w-12 h-12 border-4 border-brand-primary border-t-transparent rounded-full animate-spin mx-auto mb-6"></div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-muted">Sincronizando Organização...</p>
                </div>
            </div>
        </section>

        <!-- VIEW 2: FORMULÁRIO ELITE -->
        <section id="viewFormulario" class="hidden space-y-12 max-w-7xl mx-auto">
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
                <div class="flex items-center gap-8">
                    <button onclick="App.voltarParaLista()" class="w-16 h-16 glass-elite rounded-2xl flex items-center justify-center text-muted/20 hover:bg-brand-primary hover:text-brand-deep transition-all group">
                        <i data-lucide="arrow-left" class="w-6 h-6 transition-transform group-hover:-translate-x-1"></i>
                    </button>
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest  text-main mb-2" id="form-titulo-header">Nova Categoria</h1>
                        <p class="text-[10px] uppercase font-black tracking-[0.3em] text-brand-primary mt-2">Configuração de Divisão de Produtos</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="App.voltarParaLista()" class="glass-elite px-8 py-5 rounded-2xl flex items-center gap-3 text-[10px] font-black uppercase text-muted hover:text-main transition-all">
                        Cancelar
                    </button>
                </div>
            </header>

            <form id="form-categoria" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start h-full pb-20">
                <input type="hidden" name="id" id="cat-id">
                <input type="hidden" name="imagem_atual" id="cat-imagem-atual">

                <!-- Coluna Lateral: Ícone de Capa -->
                <div class="lg:col-span-4 space-y-8">
                    <div class="glass-elite p-10 rounded-4xl">
                        <div class="flex items-center gap-4 mb-8">
                            <i data-lucide="image" class="w-5 h-5 text-brand-primary"></i>
                            <h3 class="text-xs font-black uppercase tracking-widest text-muted">Identidade Visual</h3>
                        </div>
                        
                        <label class="img-preview-container cursor-pointer group h-48 flex items-center justify-center border-2 border-dashed border-main bg-main/5 rounded-3xl overflow-hidden relative" id="box-preview">
                            <img id="img-preview-el" src="" class="absolute inset-0 w-full h-full object-cover hidden">
                            <div id="placeholder-preview" class="flex flex-col items-center gap-4 text-muted/10 group-hover:text-brand-primary transition-all">
                                <i data-lucide="upload-cloud" class="w-12 h-12"></i>
                                <span class="text-[9px] font-black uppercase tracking-widest text-center">SVG ou Imagem 1:1</span>
                            </div>
                            <input type="file" name="imagem" id="input-imagem" class="hidden" accept="image/*">
                        </label>

                        <input type="hidden" name="lib_imagem" id="cat-lib-imagem">
                        <button type="button" onclick="App.abrirBiblioteca()" class="w-full mt-4 py-3 bg-main/5 hover:bg-main/10 border border-main rounded-2xl text-[9px] font-black uppercase tracking-widest flex items-center justify-center gap-3 transition-all text-muted hover:text-main">
                            <i data-lucide="image" class="w-4 h-4"></i> Selecionar da Biblioteca
                        </button>

                        <p class="text-[9px] text-muted/20 mt-6 text-center font-bold uppercase tracking-widest">✦ Melhor visibilidade em escala 1:1</p>
                    </div>
                </div>

                <!-- Coluna Principal: Dados -->
                <div class="lg:col-span-8 space-y-10">
                    <div class="glass-elite p-12 rounded-4xl">
                        <div class="flex items-center gap-4 mb-10">
                            <i data-lucide="tags" class="w-5 h-5 text-brand-primary"></i>
                            <h3 class="text-xs font-black uppercase tracking-widest text-muted">Configuração de Divisão</h3>
                        </div>

                        <div class="space-y-8">
                            <div>
                                <span class="premium-label">Nome da Categoria</span>
                                <input type="text" name="nome" id="cat-nome" required class="premium-input text-xl " placeholder="Ex: Kits Especiais">
                            </div>

                            <div>
                                <span class="premium-label">Descrição Rápida (Opcional)</span>
                                <input type="text" name="descricao" id="cat-descricao" class="premium-input" placeholder="Ex: Tratamentos completos em um só combo">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <span class="premium-label">Ordem de Exibição</span>
                                    <input type="number" name="ordem" id="cat-ordem" value="0" class="premium-input font-bold text-center">
                                </div>
                                <div>
                                    <span class="premium-label">Status de Atividade</span>
                                    <select name="ativo" id="cat-ativo" class="premium-input text-brand-primary font-bold">
                                        <option value="1">Ativo na Loja</option>
                                        <option value="0">Ocultar Categoria</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" id="btn-salvar" class="w-full h-16 btn-studio-primary text-xs flex items-center justify-center gap-4 mt-8 hover:scale-[1.02]">
                        <i data-lucide="save" class="w-5 h-5"></i>
                        <span>Confirmar e Sincronizar Categoria</span>
                    </button>
                </div>
            </form>
        </section>
    </main>

    <script>
        lucide.createIcons();

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        // 🧠 App Engine - Loja (Módulo Categoria Elite)
        const App = {
            init() {
                this.carregarCategorias();
                this.bindEvents();
            },

            bindEvents() {
                $('#filtro-termo, #filtro-status').on('change keyup', () => this.carregarCategorias());
                $('#form-categoria').on('submit', (e) => this.salvar(e));
                $('#input-imagem').on('change', (e) => {
                    this.previewImagem(e);
                    $('#cat-lib-imagem').val(''); // Limpa biblioteca se subiu novo
                });
            },

            abrirBiblioteca() {
                const url = 'midia.php?mode=select&pasta=categorias';
                $('#mediaIframe').attr('src', url);
                $('#mediaModalContainer').removeClass('hidden').addClass('flex');
            },

            async carregarCategorias() {
                $('#loader-lista').show();
                $('#lista-categorias').hide();
                try {
                    const res = await $.post('categorias.php', {
                        acao: 'listar',
                        token_csrf: $('meta[name="csrf-token"]').attr('content'),
                        termo: $('#filtro-termo').val(),
                        ativo: $('#filtro-status').val()
                    });
                    if (res.sucesso) this.renderizarTabela(res.dados);
                } finally {
                    $('#loader-lista').hide();
                    $('#lista-categorias').fadeIn();
                }
            },

            renderizarTabela(dados) {
                let h = '', m = '';
                
                if (!dados || dados.length === 0) {
                    const empty = '<tr><td colspan="5" class="p-16 text-center text-muted uppercase font-black tracking-widest text-[10px]">Nenhuma categoria localizada</td></tr>';
                    h = empty;
                    m = '<div class="p-16 text-center text-muted uppercase font-black tracking-widest text-[10px]">Sem categorias</div>';
                } else {
                    dados.forEach((item, idx) => {
                        let imgUrl = '../public/img/placeholder.jpg';
                        if (item.imagem) {
                            imgUrl = item.imagem.startsWith('http') ? item.imagem : (window.BASE_URL + item.imagem);
                        }
                        
                        const fallbackSvg = "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Crect width='100%25' height='100%25' fill='%23022c22'/%3E%3C/svg%3E";
                        
                        // Desktop Row
                        h += `
                        <tr class="hover:bg-main/5 transition-colors group">
                            <td class="p-8">
                                <div class="w-16 h-16 rounded-2xl bg-main/5 border border-main flex items-center justify-center p-2 group-hover:border-brand-primary/30 transition-all overflow-hidden shadow-xl">
                                    <img src="${imgUrl}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" onerror="this.src='${fallbackSvg}'">
                                </div>
                            </td>
                            <td class="p-8">
                                <h3 class="text-xs font-black uppercase tracking-widest text-main mb-1 group-hover:text-brand-primary transition-all">${item.nome}</h3>
                                <p class="text-[9px] text-muted font-bold line-clamp-1">${item.descricao || 'Sem descrição'}</p>
                            </td>
                            <td class="p-8 text-center text-[10px] font-black text-main">${item.ordem || 0}</td>
                            <td class="p-8">
                                <div class="flex justify-center">
                                    <span class="px-4 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest ${item.ativo == 1 ? 'bg-brand-primary/10 text-brand-primary' : 'bg-red-500/10 text-red-500'}">
                                        ${item.ativo == 1 ? 'Ativa' : 'Inativa'}
                                    </span>
                                </div>
                            </td>
                            <td class="p-8 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button onclick="App.editar(${item.id})" class="w-10 h-10 rounded-xl bg-main/5 border border-main flex items-center justify-center text-muted hover:text-brand-primary hover:border-brand-primary transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    <button onclick="App.excluir(${item.id})" class="w-10 h-10 rounded-xl bg-main/5 border border-main flex items-center justify-center text-muted hover:text-red-500 hover:border-red-500 transition-all">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;

                        // Mobile Card
                        m += `
                        <div class="glass-elite p-5 rounded-3xl border border-main relative overflow-hidden group">
                            <div class="flex items-center gap-5 mb-5">
                                <div class="w-14 h-14 rounded-2xl bg-main/5 border border-main flex items-center justify-center p-2 shrink-0">
                                    <img src="${imgUrl}" class="w-full h-full object-cover rounded-xl" onerror="this.src='${fallbackSvg}'">
                                </div>
                                <div class="flex-1 overflow-hidden">
                                    <h3 class="font-bold text-main truncate">${item.nome}</h3>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="text-[8px] font-black uppercase tracking-widest text-muted">Ordem: ${item.ordem}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[7px] font-black uppercase tracking-widest ${item.ativo == 1 ? 'bg-brand-primary/10 text-brand-primary' : 'bg-red-500/10 text-red-500'}">
                                            ${item.ativo == 1 ? 'Ativa' : 'Inativa'}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="App.editar(${item.id})" class="flex-1 py-3 rounded-2xl bg-brand-primary/10 text-brand-primary border border-brand-primary/20 text-[10px] font-black uppercase flex items-center justify-center gap-2">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i> Editar
                                </button>
                                <button onclick="App.excluir(${item.id})" class="w-12 h-12 rounded-2xl bg-red-500/5 border border-red-500/10 flex items-center justify-center text-red-500/40">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>`;
                    });
                }
                
                $('#lista-categorias').html(h);
                $('#lista-categorias-mobile').html(m);
                lucide.createIcons();
            },

            async editar(id) {
                const res = await $.post('categorias.php', { 
                    acao: 'buscar', 
                    id: id,
                    token_csrf: $('meta[name="csrf-token"]').attr('content')
                });
                if (res.sucesso) {
                    const p = res.dados;
                    $('#cat-id').val(p.id);
                    $('#cat-nome').val(p.nome);
                    $('#cat-descricao').val(p.descricao);
                    $('#cat-ordem').val(p.ordem);
                    $('#cat-ativo').val(p.ativo);
                    $('#cat-imagem-atual').val(p.imagem);
                    
                    if (p.imagem) {
                        const previewUrl = p.imagem.startsWith('http') ? p.imagem : (window.BASE_URL + p.imagem);
                        $('#img-preview-el').attr('src', previewUrl).show();
                        $('#placeholder-preview').hide();
                    } else {
                        $('#img-preview-el').hide();
                        $('#placeholder-preview').show();
                    }
                    this.exibirFormulario('Editar Categoria');
                }
            },

            novo() {
                $('#cat-id').val('');
                $('#cat-imagem-atual').val('');
                $('#cat-lib-imagem').val('');
                $('#img-preview-el').hide();
                $('#placeholder-preview').show();
                this.exibirFormulario('Nova Categoria');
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
                    this.carregarCategorias();
                    gsap.fromTo('#viewListagem', { x: -30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.5, ease: 'power2.out' });
                }});
            },

            async salvar(e) {
                e.preventDefault();
                const btn = $('#btn-salvar');
                const orig = btn.html();
                btn.prop('disabled', true).html('<div class="w-6 h-6 border-2 border-brand-deep border-t-transparent rounded-full animate-spin"></div> Sincronizando...');

                const formData = new FormData(e.target);
                formData.append('acao', 'salvar');
                formData.append('token_csrf', $('meta[name="csrf-token"]').attr('content'));
                
                try {
                    const res = await $.ajax({ url: 'categorias.php', type: 'POST', data: formData, processData: false, contentType: false });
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
                            title: 'Atenção', 
                            text: res.erro, 
                            icon: 'error', 
                            background: 'var(--bg-main)', 
                            color: 'var(--text-main)', 
                            confirmButtonColor: '#D4AF37' 
                        });
                    }
                } catch (e) {
                    Swal.fire({ 
                        title: 'Erro', 
                        text: 'Falha técnica na gravação.', 
                        icon: 'error', 
                        background: 'var(--bg-main)', 
                        color: 'var(--text-main)', 
                        confirmButtonColor: '#D4AF37' 
                    });
                } finally {
                    btn.prop('disabled', false).html(orig);
                }
            },

            async excluir(id) {
                const res = await Swal.fire({ 
                    title: 'Segurança Studio', 
                    text: 'Deseja remover esta divisão? (Apenas se não houver produtos nela)', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonColor: '#D4AF37', 
                    cancelButtonColor: 'var(--bg-main)', 
                    confirmButtonText: 'Confirmar Remoção',
                    cancelButtonText: 'Manter Categoria',
                    background: 'var(--bg-main)', 
                    color: 'var(--text-main)' 
                });

                if (res.isConfirmed) {
                    const call = await $.post('categorias.php', { 
                        acao: 'excluir', 
                        id: id,
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    if (call.sucesso) { 
                        this.carregarCategorias(); 
                        Swal.fire({ 
                            title: 'Removido!', 
                            text: call.mensagem, 
                            icon: 'success', 
                            background: 'var(--bg-main)', 
                            color: 'var(--text-main)', 
                            confirmButtonColor: '#D4AF37' 
                        }); 
                    } else {
                        Swal.fire({ 
                            title: 'Bloqueado', 
                            text: call.erro, 
                            icon: 'error', 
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

        // Callback da Biblioteca de Mídia
        window.onImageSelected = function(file) {
            $('#cat-lib-imagem').val(file.url);
            $('#img-preview-el').attr('src', window.BASE_URL + file.url).show();
            $('#placeholder-preview').hide();
            window.closeMediaModal();
        };

        window.closeMediaModal = function() {
            $('#mediaModalContainer').removeClass('flex').addClass('hidden');
            $('#mediaIframe').attr('src', '');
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
