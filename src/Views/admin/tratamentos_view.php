<?php
/**
 * 🎨 tratamentos_view.php - Gestão Elite de Serviços
 * Loja - Arquitetura MVC Master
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
    <title>Tratamentos - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="../public/css/dashboard-tailwind.css">
    <link rel="stylesheet" href="../public/css/themes.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@1,900&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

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
    <script>window.BASE_URL = '<?= BASE_URL ?>';</script>
    <meta name="csrf-token" content="<?php echo $_SESSION['token_csrf']; ?>">
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Conteúdo Principal -->
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">

            <!-- LISTAGEM -->
            <section id="viewListagem" class="space-y-12">
                <header class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2">Tipos de <span class="text-brand-primary">Tratamentos</span></h1>
                        <p class="text-muted text-[10px] font-black uppercase tracking-[.4em]">Gestão de Serviços e Terapias Capilares</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <?php include __DIR__ . '/partials/header_actions.php'; ?>
                        <button onclick="App.novo()" class="btn-studio-primary flex items-center gap-4 h-max">
                            <i data-lucide="plus" class="w-5 h-5"></i> 
                            <span>Novo Serviço</span>
                        </button>
                    </div>
                </header>

                <section class="glass-elite rounded-4xl p-8 flex flex-col lg:flex-row gap-6">
                    <div class="flex-1 relative">
                        <span class="premium-label">Buscar Serviço</span>
                        <div class="relative">
                            <input type="text" id="filtro-termo" placeholder="Digite o nome do tratamento..." class="premium-input pl-14 font-bold">
                            <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted/40"></i>
                        </div>
                    </div>
                    
                    <div class="w-full lg:w-48">
                        <span class="premium-label">Visibilidade</span>
                        <select id="filtro-status" class="premium-input text-brand-primary cursor-pointer font-black">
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
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest w-40">Preview</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest">Serviço / Descrição</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest text-center">Preço Pro</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest text-center">Status</th>
                                    <th class="p-8 text-[10px] font-black uppercase text-muted tracking-widest text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-tratamentos" class="divide-y divide-main/5">
                                <!-- JS AJAX -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile View (S21/iPhone 12) -->
                    <div id="lista-tratamentos-mobile" class="md:hidden space-y-4 p-4">
                        <!-- Cards injetados via JS -->
                    </div>
                    <div id="loader-lista" class="p-32 text-center text-muted/10">
                        <div class="w-12 h-12 border-4 border-brand-primary border-t-transparent rounded-full animate-spin mx-auto mb-6"></div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-muted">Sincronizando Catálogo...</p>
                    </div>
                </div>
            </section>

            <!-- FORMULÁRIO -->
            <section id="viewFormulario" class="hidden space-y-12 max-w-7xl mx-auto pb-20">
                <header class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
                    <div class="flex items-center gap-8">
                        <button onclick="App.voltarParaLista()" class="w-16 h-16 glass-elite rounded-2xl flex items-center justify-center text-muted hover:bg-brand-primary hover:text-brand-deep transition-all group">
                            <i data-lucide="arrow-left" class="w-6 h-6 transition-transform group-hover:-translate-x-1"></i>
                        </button>
                        <div>
                            <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2" id="form-titulo-header">Novo Tratamento</h1>
                            <p class="text-[10px] uppercase font-black tracking-[0.3em] text-brand-primary mt-2">Detalhamento Técnico do Serviço</p>
                        </div>
                    </div>
                </header>

                <form id="form-tratamento" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start h-full">
                    <input type="hidden" name="id" id="trat-id">
                    <input type="hidden" name="imagem_atual" id="trat-imagem-atual">

                    <!-- Coluna Col 1 -->
                    <div class="lg:col-span-8 space-y-10">
                        <div class="glass-elite p-12 rounded-4xl">
                            <div class="flex items-center gap-4 mb-10">
                                <i data-lucide="edit-3" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Informações Básicas</h3>
                            </div>

                            <div class="space-y-8">
                                <div>
                                    <span class="premium-label">Nome Comercial do Tratamento</span>
                                    <input type="text" name="nome" id="trat-nome" required class="premium-input text-xl font-bold" placeholder="Ex: Terapia de Ozônio Capilar">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div>
                                        <span class="premium-label">Preço Base (R$)</span>
                                        <div class="relative">
                                            <input type="text" name="preco" id="trat-preco" required class="premium-input font-bold pl-12" placeholder="0,00">
                                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-muted/20 font-black text-xs">R$</span>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="premium-label">Visibilidade do Serviço</span>
                                        <select name="ativo" id="trat-ativo" class="premium-input text-brand-primary font-black">
                                            <option value="1">Ativo para Agendamento</option>
                                            <option value="0">Ocupado/Inativo</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <span class="premium-label">Descrição das Etapas (Opcional)</span>
                                    <textarea name="descricao" id="trat-descricao" rows="6" class="premium-input resize-none leading-relaxed font-medium" placeholder="Explique os benefícios deste tratamento para o paciente..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Coluna Col 2 -->
                    <div class="lg:col-span-4 space-y-8">
                        <div class="glass-elite p-10 rounded-4xl">
                            <div class="flex items-center gap-4 mb-8">
                                <i data-lucide="image" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Foto de Referência</h3>
                            </div>
                            
                            <label class="img-preview-container cursor-pointer group" id="box-preview">
                                <img id="img-preview-el" src="" class="hidden">
                                <div id="placeholder-preview" class="flex flex-col items-center gap-4 text-muted/10 group-hover:text-brand-primary transition-all">
                                    <i data-lucide="upload-cloud" class="w-12 h-12"></i>
                                    <span class="text-[9px] font-black uppercase tracking-widest">Carregar Arte</span>
                                </div>
                                <input type="file" name="imagem" id="input-imagem" class="hidden" accept="image/*">
                            </label>

                            <input type="hidden" name="lib_imagem" id="trat-lib-imagem">
                            <button type="button" onclick="App.abrirBiblioteca()" class="w-full mt-4 py-3 bg-main/5 hover:bg-main/10 border border-main rounded-2xl text-[9px] font-black uppercase tracking-widest flex items-center justify-center gap-3 transition-all text-muted hover:text-main">
                                <i data-lucide="image" class="w-4 h-4"></i> Selecionar da Biblioteca
                            </button>

                            <p class="text-[9px] text-muted/20 mt-6 text-center font-bold uppercase tracking-widest">✦ Apenas Imagens Internas (Local)</p>
                        </div>

                        <button type="submit" id="btn-salvar" class="w-full h-16 btn-studio-primary text-xs flex items-center justify-center gap-4 mt-8">
                            <i data-lucide="save" class="w-5 h-5"></i>
                            <span>Salvar Tratamento</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <script>
        lucide.createIcons();

        // 🏥 Engine Tratamentos
        const App = {
            init() {
                this.carregarTratamentos();
                this.bindEvents();
            },

            bindEvents() {
                $('#filtro-termo, #filtro-status').on('change keyup', () => this.carregarTratamentos());
                $('#form-tratamento').on('submit', (e) => this.salvar(e));
                $('#input-imagem').on('change', (e) => {
                    this.previewImagem(e);
                    $('#trat-lib-imagem').val(''); // Limpa biblioteca se subiu novo
                });
            },

            abrirBiblioteca() {
                const url = 'midia.php?mode=select&pasta=tratamentos';
                $('#mediaIframe').attr('src', url);
                $('#mediaModalContainer').removeClass('hidden').addClass('flex');
            },

            async carregarTratamentos() {
                $('#loader-lista').show();
                $('#lista-tratamentos').hide();
                try {
                    const res = await $.post('tratamentos.php', {
                        acao: 'listar',
                        token_csrf: $('meta[name="csrf-token"]').attr('content'),
                        termo: $('#filtro-termo').val(),
                        ativo: $('#filtro-status').val()
                    });
                    if (res.sucesso) this.renderizarLista(res.dados);
                } finally {
                    $('#loader-lista').hide();
                    $('#lista-tratamentos').fadeIn();
                }
            },

            renderizarLista(dados) {
                let html = '', mobileHtml = '';
                
                if (!dados || dados.length === 0) {
                    html = '<tr><td colspan="5" class="py-20 text-center text-muted uppercase font-black tracking-widest text-xs">Nenhum serviço registrado</td></tr>';
                    mobileHtml = '<div class="py-12 text-center text-muted uppercase font-black tracking-widest text-[10px]">Nenhum serviço registrado</div>';
                } else {
                    dados.forEach(item => {
                        let imgUrl = '../public/img/placeholder.jpg';
                        if (item.imagem) {
                            imgUrl = item.imagem.startsWith('http') ? item.imagem : (window.BASE_URL + item.imagem);
                        }
                        const fallbackSvg = "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Crect width='100%25' height='100%25' fill='%23022c22'/%3E%3Cpath d='M30 40 L50 60 L70 40' stroke='%2310b981' stroke-width='4' fill='none'/%3E%3C/svg%3E";
                        const statusClass = item.ativo == 1 ? 'bg-brand-primary/5 text-brand-primary border-brand-primary/20' : 'bg-red-500/5 text-red-500 border-red-500/20';

                        // Desktop Row
                        html += `
                        <tr class="table-row-hover transition-all duration-300 group">
                            <td class="px-6 py-4">
                                <div class="w-12 h-14 rounded-lg border border-main overflow-hidden bg-main/20 shadow-xl group-hover:border-brand-primary/30 transition-all flex items-center justify-center">
                                    <img src="${imgUrl}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" onerror="this.onerror=null; this.src='${fallbackSvg}';">
                                </div>
                            </td>
                            <td class="p-6">
                                <h4 class="text-[10px] font-black uppercase tracking-widest text-main mb-1">${item.nome}</h4>
                                <p class="text-[8px] text-muted uppercase tracking-widest leading-relaxed line-clamp-1">${item.descricao || 'Sem descrição técnica'}</p>
                            </td>
                            <td class="p-6 text-center">
                                <div class="text-[11px] font-black text-main tracking-widest">R$ ${parseFloat(item.preco).toLocaleString('pt-BR', {minimumFractionDigits:2})}</div>
                            </td>
                            <td class="p-6 text-center">
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full font-black text-[8px] uppercase tracking-widest ${statusClass}">
                                    <div class="w-1.5 h-1.5 rounded-full ${item.ativo == 1 ? 'bg-brand-primary' : 'bg-red-500'} animate-pulse"></div>
                                    ${item.ativo == 1 ? 'Ativo' : 'Inativo'}
                                </div>
                            </td>
                            <td class="p-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="App.editar(${item.id})" class="w-10 h-10 rounded-xl bg-main/5 border border-main flex items-center justify-center text-muted hover:text-brand-primary hover:border-brand-primary/30 transition-all group/btn shadow-[0_0_15px_transparent] hover:shadow-brand-primary/10">
                                        <i data-lucide="edit-3" class="w-4 h-4 transition-transform group-hover/btn:scale-110"></i>
                                    </button>
                                    <button onclick="App.excluir(${item.id})" class="w-10 h-10 rounded-xl bg-main/5 border border-main flex items-center justify-center text-muted hover:text-red-500 hover:border-red-500/20 transition-all group/btn">
                                        <i data-lucide="trash-2" class="w-4 h-4 transition-transform group-hover/btn:scale-110"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;

                        // Mobile Card
                        mobileHtml += `
                        <div class="glass-elite p-5 rounded-3xl border border-main relative overflow-hidden group active:scale-[0.98] transition-transform">
                            <div class="flex gap-4 items-center mb-4">
                                <div class="w-16 h-16 rounded-2xl border border-main overflow-hidden bg-main/20 shrink-0">
                                    <img src="${imgUrl}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='${fallbackSvg}';">
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <h4 class="font-bold text-sm text-main">${item.nome}</h4>
                                        <span class="px-2 py-0.5 rounded-full font-black text-[7px] uppercase tracking-widest ${statusClass}">${item.ativo == 1 ? 'Ativo' : 'Inativo'}</span>
                                    </div>
                                    <div class="text-brand-primary font-black text-xs mt-1">R$ ${parseFloat(item.preco).toLocaleString('pt-BR', {minimumFractionDigits:2})}</div>
                                </div>
                            </div>
                            <p class="text-[9px] text-muted uppercase tracking-widest leading-relaxed mb-6 line-clamp-2">${item.descricao || 'Sem descrição'}</p>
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
                
                $('#lista-tratamentos').html(html);
                $('#lista-tratamentos-mobile').html(mobileHtml);
                lucide.createIcons();
            },

            async editar(id) {
                const res = await $.post('tratamentos.php', { 
                    acao: 'buscar', 
                    id: id,
                    token_csrf: $('meta[name="csrf-token"]').attr('content')
                });
                if (res.sucesso) {
                    const t = res.dados;
                    $('#trat-id').val(t.id);
                    $('#trat-nome').val(t.nome);
                    $('#trat-preco').val(parseFloat(t.preco).toLocaleString('pt-BR', {minimumFractionDigits:2}));
                    $('#trat-descricao').val(t.descricao);
                    $('#trat-ativo').val(t.ativo);
                    $('#trat-imagem-atual').val(t.imagem);
                    
                    if (t.imagem) {
                        const previewUrl = t.imagem.startsWith('http') ? t.imagem : (window.BASE_URL + t.imagem);
                        $('#img-preview-el').attr('src', previewUrl).show();
                        $('#placeholder-preview').hide();
                    } else {
                        $('#img-preview-el').hide(); $('#placeholder-preview').show();
                    }
                    this.exibirFormulario('Editar Serviço');
                }
            },

            novo() {
                $('#form-tratamento')[0].reset();
                $('#trat-id').val('');
                $('#trat-imagem-atual').val('');
                $('#trat-lib-imagem').val('');
                $('#img-preview-el').hide();
                $('#placeholder-preview').show();
                this.exibirFormulario('Novo Tratamento');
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
                    this.carregarTratamentos();
                    gsap.fromTo('#viewListagem', { x: -30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.5, ease: 'power2.out' });
                }});
            },

            async salvar(e) {
                e.preventDefault();
                const btn = $('#btn-salvar');
                const orig = btn.html();
                btn.prop('disabled', true).html('<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Processando...');
                lucide.createIcons();

                const formData = new FormData(e.target);
                formData.append('acao', 'salvar');
                formData.append('token_csrf', $('meta[name="csrf-token"]').attr('content'));
                
                try {
                    const res = await $.ajax({ url: 'tratamentos.php', type: 'POST', data: formData, processData: false, contentType: false });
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
                    lucide.createIcons();
                }
            },

            async excluir(id) {
                const res = await Swal.fire({ 
                    title: 'Segurança Studio', 
                    text: 'Deseja realmente remover este serviço do catálogo?', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonColor: '#D4AF37', 
                    cancelButtonColor: 'var(--bg-main)', 
                    confirmButtonText: 'Sim, remover!',
                    cancelButtonText: 'Manter',
                    background: 'var(--bg-main)', 
                    color: 'var(--text-main)' 
                });

                if (res.isConfirmed) {
                    const call = await $.post('tratamentos.php', { 
                        acao: 'excluir', 
                        id: id,
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    if (call.sucesso) { 
                        this.carregarTratamentos(); 
                        Swal.fire({
                            title: 'Removido!',
                            text: 'O serviço foi deletado.',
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

        // Callback da Biblioteca de Mídia
        window.onImageSelected = function(file) {
            $('#trat-lib-imagem').val(file.url);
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
