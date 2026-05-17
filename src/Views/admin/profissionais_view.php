<?php
/**
 * 🎨 profissionais_view.php - Gestão de Equipe Elite
 * Loja - Arquitetura MVC Master
 */
require_once dirname(__DIR__, 3) . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Profissionais - Loja</title>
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
    <style>
        .service-tag {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .service-tag.selected {
            background: rgba(212, 175, 55, 0.1);
            border-color: rgba(212, 175, 55, 0.4);
            color: #D4AF37;
        }
        .pro-photo-circle {
            box-shadow: 0 0 30px rgba(0,0,0,0.5), 0 0 1px 1px rgba(255,255,255,0.05);
        }
    </style>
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
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2">Equipe <span class="text-brand-primary">Especialista</span></h1>
                        <p class="text-muted text-[10px] font-black uppercase tracking-[.4em]">Gestão de Profissionais e Atribuições</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <?php include __DIR__ . '/partials/header_actions.php'; ?>
                        <button onclick="App.novo()" class="btn-studio-primary flex items-center gap-4 h-max">
                            <i data-lucide="user-plus" class="w-5 h-5"></i> 
                            <span>Novo Profissional</span>
                        </button>
                    </div>
                </header>

                <section class="glass-elite rounded-4xl p-8 flex flex-col lg:flex-row gap-6">
                    <div class="flex-1 relative">
                        <span class="premium-label">Buscar Membro</span>
                        <div class="relative">
                            <input type="text" id="filtro-termo" placeholder="Nome, e-mail ou especialidade..." class="premium-input pl-14 font-bold">
                            <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted/40"></i>
                        </div>
                    </div>
                    
                    <div class="w-full lg:w-48">
                        <span class="premium-label">Status</span>
                        <select id="filtro-status" class="premium-input text-brand-primary cursor-pointer font-black">
                            <option value="">Tudo</option>
                            <option value="1">Ativos</option>
                            <option value="0">Inativos</option>
                        </select>
                    </div>
                </section>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8" id="lista-profissionais">
                    <!-- JS AJAX -->
                </div>

                <div id="loader-lista" class="p-32 text-center text-muted/10">
                    <div class="w-12 h-12 border-4 border-brand-primary border-t-transparent rounded-full animate-spin mx-auto mb-6"></div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-muted">Sincronizando Equipe...</p>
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
                            <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2" id="form-titulo-header">Novo Profissional</h1>
                            <p class="text-[10px] uppercase font-black tracking-[0.3em] text-brand-primary mt-2">Vínculo de Pessoa Física e Atribuições</p>
                        </div>
                    </div>
                </header>

                <form id="form-profissional" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start h-full">
                    <input type="hidden" name="id" id="pro-id">
                    <input type="hidden" name="foto_atual" id="pro-foto-atual">

                    <!-- Coluna Col 1 -->
                    <div class="lg:col-span-8 space-y-10">
                        <div class="glass-elite p-12 rounded-4xl">
                            <div class="flex items-center gap-4 mb-10">
                                <i data-lucide="user" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Perfil Profissional</h3>
                            </div>

                            <div class="space-y-8">
                                <div id="container-cliente">
                                    <span class="premium-label">Selecionar Pessoa Física (Base de Clientes)</span>
                                    <select name="cliente_id" id="pro-cliente-id" required class="premium-input text-brand-primary font-black">
                                        <option value="">Selecione na lista...</option>
                                        <?php foreach ($clientesDisponiveis as $c): ?>
                                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?> (<?= $c['cpf'] ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                    <p class="text-[8px] text-muted mt-3 uppercase tracking-widest italic">A pessoa deve estar cadastrada em "Clientes / PF" primeiro.</p>
                                </div>

                                <div>
                                    <span class="premium-label">Especialidade / Título Profissional</span>
                                    <input type="text" name="especialidade" id="pro-especialidade" required class="premium-input font-bold" placeholder="Ex: Terapeuta Capilar Especialista">
                                </div>

                                <div class="grid grid-cols-1 gap-8">
                                    <div>
                                        <span class="premium-label">Status de Atividade</span>
                                        <select name="ativo" id="pro-ativo" class="premium-input text-brand-primary font-black">
                                            <option value="1">Ativo na Agenda</option>
                                            <option value="0">Inativo / Férias</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <span class="premium-label">Breve Biografia (Exibida no Agendamento)</span>
                                    <textarea name="bio" id="pro-bio" rows="4" class="premium-input resize-none leading-relaxed font-medium" placeholder="Conte um pouco sobre a experiência deste profissional..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Vínculo de Serviços -->
                        <div class="glass-elite p-12 rounded-4xl">
                            <div class="flex items-center gap-4 mb-10">
                                <i data-lucide="scissors" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Serviços Prestados</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach ($todosTratamentos as $t): ?>
                                    <label class="service-tag glass-wizard p-4 rounded-2xl flex items-center gap-4 cursor-pointer border border-main hover:border-brand-primary/30 group">
                                        <input type="checkbox" name="servicos[]" value="<?= $t['id'] ?>" class="hidden pro-servico-check">
                                        <div class="w-5 h-5 rounded-md border border-main flex items-center justify-center group-hover:border-brand-primary transition-all check-box">
                                            <i data-lucide="check" class="w-3 h-3 text-brand-primary hidden"></i>
                                        </div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-muted group-hover:text-main transition-colors"><?= htmlspecialchars($t['nome']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Coluna Col 2 -->
                    <div class="lg:col-span-4 space-y-8">
                        <div class="glass-elite p-10 rounded-4xl text-center">
                            <div class="flex items-center gap-4 mb-8 text-left">
                                <i data-lucide="camera" class="w-5 h-5 text-brand-primary"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-muted">Foto de Perfil</h3>
                            </div>
                            
                            <label class="relative inline-block cursor-pointer group" id="box-preview">
                                <div class="w-48 h-48 rounded-full overflow-hidden pro-photo-circle border-4 border-main group-hover:border-brand-primary transition-all relative">
                                    <img id="img-preview-el" src="" class="hidden w-full h-full object-cover">
                                    <div id="placeholder-preview" class="absolute inset-0 flex flex-col items-center justify-center gap-4 text-muted/10 group-hover:text-brand-primary transition-all">
                                        <i data-lucide="user" class="w-16 h-16"></i>
                                    </div>
                                </div>
                                <div class="absolute bottom-2 right-2 w-12 h-12 bg-brand-primary rounded-full flex items-center justify-center text-brand-deep shadow-2xl scale-0 group-hover:scale-100 transition-transform">
                                    <i data-lucide="upload" class="w-5 h-5"></i>
                                </div>
                                <input type="file" name="foto" id="input-foto" class="hidden" accept="image/*">
                            </label>

                            <input type="hidden" name="lib_foto" id="pro-lib-foto">
                            <button type="button" onclick="App.abrirBiblioteca()" class="w-full mt-4 py-3 bg-main/5 hover:bg-main/10 border border-main rounded-2xl text-[9px] font-black uppercase tracking-widest flex items-center justify-center gap-3 transition-all text-muted hover:text-main">
                                <i data-lucide="image" class="w-4 h-4"></i> Selecionar da Biblioteca
                            </button>

                            <p class="text-[9px] text-muted/20 mt-8 font-bold uppercase tracking-widest">✦ Recomendado: 400x400px (Avatar)</p>
                        </div>

                        <button type="submit" id="btn-salvar" class="w-full h-16 btn-studio-primary text-xs flex items-center justify-center gap-4 mt-8">
                            <i data-lucide="save" class="w-5 h-5"></i>
                            <span>Salvar Profissional</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <script>
        lucide.createIcons();

        const App = {
            init() {
                this.carregarProfissionais();
                this.bindEvents();
            },

            bindEvents() {
                $('#filtro-termo, #filtro-status').on('change keyup', () => this.carregarProfissionais());
                $('#form-profissional').on('submit', (e) => this.salvar(e));
                $('#input-foto').on('change', (e) => {
                    this.previewFoto(e);
                    $('#pro-lib-foto').val(''); // Limpa se subiu novo
                });

                $(document).on('change', '.pro-servico-check', function() {
                    const label = $(this).closest('.service-tag');
                    const icon = label.find('[data-lucide="check"]');
                    if($(this).is(':checked')) {
                        label.addClass('selected');
                        icon.removeClass('hidden');
                    } else {
                        label.removeClass('selected');
                        icon.addClass('hidden');
                    }
                });
            },

            abrirBiblioteca() {
                const url = 'midia.php?mode=select&pasta=profissionais';
                $('#mediaIframe').attr('src', url);
                $('#mediaModalContainer').removeClass('hidden').addClass('flex');
            },

            async carregarProfissionais() {
                $('#loader-lista').show();
                $('#lista-profissionais').empty();
                try {
                    const res = await $.post('profissionais.php', {
                        acao: 'listar',
                        token_csrf: $('meta[name="csrf-token"]').attr('content'),
                        termo: $('#filtro-termo').val(),
                        ativo: $('#filtro-status').val()
                    });
                    if (res.sucesso) this.renderizarCards(res.dados);
                } finally {
                    $('#loader-lista').hide();
                }
            },

            renderizarCards(dados) {
                const html = dados.map(item => {
                    const imgUrl = item.foto ? (window.BASE_URL + item.foto) : '../public/img/placeholder-pro.jpg';
                    const fallbackSvg = "data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Crect width='100%25' height='100%25' fill='%23022c22'/%3E%3Cpath d='M50 35 A15 15 0 1 1 50 65 A15 15 0 1 1 50 35 M30 85 Q50 65 70 85' stroke='%2310b981' stroke-width='4' fill='none'/%3E%3C/svg%3E";

                    return `
                    <div class="glass-elite p-8 rounded-4xl group hover:border-brand-primary/30 transition-all duration-500 relative overflow-hidden border border-main">
                        <div class="flex items-center gap-6 mb-8 relative z-10">
                            <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-main group-hover:border-brand-primary transition-all shrink-0">
                                <img src="${imgUrl}" class="w-full h-full object-cover" onerror="this.src='${fallbackSvg}'">
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h3 class="text-xs font-black uppercase tracking-widest text-main truncate mb-1">${item.nome}</h3>
                                <p class="text-[9px] text-brand-primary font-bold uppercase tracking-widest truncate">${item.especialidade || 'Geral'}</p>
                            </div>
                        </div>

                        <div class="space-y-4 mb-8 relative z-10">
                            <div class="flex items-center gap-3 text-[8px] uppercase font-black tracking-widest text-muted">
                                <i data-lucide="mail" class="w-3 h-3 text-brand-primary/50"></i>
                                <span class="truncate">${item.email}</span>
                            </div>
                            <div class="flex items-center gap-3 text-[8px] uppercase font-black tracking-widest text-muted">
                                <i data-lucide="hash" class="w-3 h-3 text-brand-primary/50"></i>
                                <span>CPF: ${item.cpf || '---'}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between relative z-10 pt-6 border-t border-main">
                            <div class="flex items-center gap-2 px-3 py-1 rounded-full font-black text-[7px] uppercase tracking-widest ${item.ativo == 1 ? 'bg-brand-primary/5 text-brand-primary' : 'bg-red-500/5 text-red-500'}">
                                <div class="w-1 h-1 rounded-full ${item.ativo == 1 ? 'bg-brand-primary' : 'bg-red-500'} animate-pulse"></div>
                                ${item.ativo == 1 ? 'Na Agenda' : 'Ausente'}
                            </div>
                            <div class="flex gap-2">
                                <button onclick="App.editar(${item.id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center text-muted hover:text-brand-primary transition-all">
                                    <i data-lucide="edit-3" class="w-3 h-3"></i>
                                </button>
                                <button onclick="App.excluir(${item.id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center text-muted hover:text-red-500 transition-all">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `; }).join('');
                $('#lista-profissionais').html(html || '<div class="col-span-full py-20 text-center text-muted/10 uppercase font-black tracking-widest text-xs italic">Nenhum profissional na equipe</div>');
                lucide.createIcons();
            },

            async editar(id) {
                const res = await $.post('profissionais.php', { 
                    acao: 'buscar', 
                    id: id,
                    token_csrf: $('meta[name="csrf-token"]').attr('content')
                });
                if (res.sucesso) {
                    const p = res.dados;
                    $('#pro-id').val(p.id);
                    $('#pro-cliente-id').val(p.cliente_id).parent().hide();
                    $('#pro-especialidade').val(p.especialidade);
                    $('#pro-bio').val(p.bio);
                    $('#pro-ativo').val(p.ativo);
                    $('#pro-foto-atual').val(p.foto);
                    
                    // Reset checks
                    $('.pro-servico-check').prop('checked', false).closest('.service-tag').removeClass('selected');
                    $('.check-box i').addClass('hidden');
                    
                    if(p.servicos) {
                        p.servicos.forEach(s_id => {
                            $(`.pro-servico-check[value="${s_id}"]`).prop('checked', true).closest('.service-tag').addClass('selected').find('i').removeClass('hidden');
                        });
                    }

                    if (p.foto) {
                        $('#img-preview-el').attr('src', window.BASE_URL + p.foto).show();
                        $('#placeholder-preview').hide();
                    } else {
                        $('#img-preview-el').hide(); $('#placeholder-preview').show();
                    }
                    this.exibirFormulario('Editar Profissional');
                }
            },

            novo() {
                $('#pro-id').val('');
                $('#pro-cliente-id').parent().show();
                $('#pro-foto-atual').val('');
                $('#pro-lib-foto').val('');
                $('#img-preview-el').hide();
                $('#placeholder-preview').show();
                $('.pro-servico-check').prop('checked', false).closest('.service-tag').removeClass('selected').find('i').addClass('hidden');
                this.exibirFormulario('Novo Profissional');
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
                    this.carregarProfissionais();
                    gsap.fromTo('#viewListagem', { x: -30, opacity: 0 }, { x: 0, opacity: 1, duration: 0.5, ease: 'power2.out' });
                }});
            },

            async salvar(e) {
                e.preventDefault();
                const btn = $('#btn-salvar');
                const orig = btn.html();
                btn.prop('disabled', true).html('<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i>');
                lucide.createIcons();

                const formData = new FormData(e.target);
                formData.append('acao', 'salvar');
                formData.append('token_csrf', $('meta[name="csrf-token"]').attr('content'));
                
                try {
                    const res = await $.ajax({ url: 'profissionais.php', type: 'POST', data: formData, processData: false, contentType: false });
                    if (res.sucesso) {
                        Swal.fire({ 
                            title: 'Sucesso!', 
                            text: res.mensagem, 
                            icon: 'success', 
                            background: 'var(--bg-main)', 
                            color: 'var(--text-main)' 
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
                        text: 'Falha técnica.',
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
                    title: 'Remover Profissional?', 
                    text: 'Esta ação não apaga o usuário, apenas seu perfil na equipe.', 
                    icon: 'warning', 
                    showCancelButton: true, 
                    confirmButtonColor: '#D4AF37', 
                    background: 'var(--bg-main)', 
                    color: 'var(--text-main)' 
                });

                if (res.isConfirmed) {
                    const call = await $.post('profissionais.php', { acao: 'excluir', id: id, token_csrf: $('meta[name="csrf-token"]').attr('content') });
                    if (call.sucesso) { 
                        this.carregarProfissionais(); 
                        Swal.fire({
                            title: 'Deletado!',
                            icon: 'success',
                            background: 'var(--bg-main)',
                            color: 'var(--text-main)'
                        }); 
                    }
                }
            },

            previewFoto(e) {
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
            $('#pro-lib-foto').val(file.url);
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
