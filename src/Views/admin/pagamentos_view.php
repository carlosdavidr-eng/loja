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
    <title>Gestão de Pagamentos - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <meta name="csrf-token" content="<?php echo $_SESSION['token_csrf']; ?>">
    <link rel="stylesheet" href="../public/css/dashboard-tailwind.css">
    <link rel="stylesheet" href="../public/css/themes.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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

            
            <!-- Header Dinâmico -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12 animate-in fade-in slide-in-from-top-4 duration-700">
                <div>
                    <h1 class="text-4xl font-bold uppercase tracking-widest text-main">Gestão de <span class="text-brand-primary">Pagamentos</span></h1>
                    <p class="text-muted text-[10px] uppercase font-black tracking-[0.4em] mt-3">Configuração Atômica e Fluxo de Recebimento</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <?php include __DIR__ . '/partials/header_actions.php'; ?>
                    <button id="btn-novo" class="btn-studio-primary h-14 px-8">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">Novo Método</span>
                    </button>
                </div>
            </div>

            <!-- Filtros e Busca -->
            <div class="bg-main/5 border border-main p-2 rounded-3xl flex items-center gap-4 mb-12 shadow-2xl focus-within:border-brand-primary/50 transition-all">
                <div class="w-12 h-12 flex items-center justify-center text-muted/40">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
                <input type="text" id="busca-pagamento" placeholder="FILTRAR MÉTODOS POR NOME, TIPO OU CHAVE..." class="flex-1 bg-transparent border-none outline-none text-main text-[11px] font-black uppercase tracking-widest h-12">
            </div>

            <!-- Container da Listagem -->
            <div id="lista-pagamentos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="col-span-full py-32 text-center text-muted/10 uppercase font-black text-[10px] tracking-[0.5em] animate-pulse">
                    Sincronizando métodos de pagamento...
                </div>
            </div>
        </div>

        <!-- Drawer Lateral -->
        <div id="drawer-pagamento" class="fixed inset-0 z-[100] invisible transition-all duration-500">
            <div class="absolute inset-0 bg-overlay backdrop-blur-sm opacity-0" id="close-drawer-bg"></div>
            <div class="absolute top-0 right-0 w-full md:w-[550px] h-full bg-subtle border-l border-main p-12 overflow-y-auto shadow-2xl translate-x-full">
                
                <div class="flex items-center justify-between mb-16">
                    <h3 id="drawer-title" class="text-2xl font-bold uppercase tracking-widest text-main">Nova <span class="text-brand-primary">Forma</span></h3>
                    <button id="btn-fechar" class="w-12 h-12 rounded-2xl bg-main/5 flex items-center justify-center text-muted hover:text-main hover:bg-main/10 transition-all">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <form id="form-pagamento" class="space-y-10">
                    <input type="hidden" name="id" id="f-id">
                    
                    <div class="space-y-4">
                        <label class="premium-label">Nome de Exibição (Ex: Pix Studio)</label>
                        <input type="text" name="nome" id="f-nome" required placeholder="Digite o nome que o cliente verá..." class="premium-input">
                    </div>

                    <div class="space-y-4">
                        <label class="premium-label">Categoria de Pagamento</label>
                        <select name="tipo" id="f-tipo" required class="premium-input appearance-none cursor-pointer">
                            <option value="pix">Pix (Gera QR Code)</option>
                            <option value="cartao">Cartão (Presencial / Site)</option>
                            <option value="dinheiro">Dinheiro / Espécie</option>
                            <option value="outros">Outros Métodos</option>
                        </select>
                    </div>

                    <!-- Campos PIX -->
                    <div id="sessao-pix" class="hidden space-y-10 p-8 bg-emerald-500/5 border border-emerald-500/10 rounded-3xl">
                        <div class="space-y-4">
                            <label class="text-[10px] uppercase font-black tracking-widest text-brand-primary/40 ml-2">Tipo de Chave Pix</label>
                            <select name="pix_tipo" id="f-pix-tipo" class="w-full h-14 bg-main/40 border border-main rounded-2xl px-6 outline-none focus:border-brand-primary text-main font-bold transition-all appearance-none cursor-pointer">
                                <option value="cnpj" class="bg-main">CNPJ</option>
                                <option value="email" class="bg-main">E-mail</option>
                                <option value="telefone" class="bg-main">Telefone</option>
                                <option value="aleatoria" class="bg-main">Aleatória</option>
                            </select>
                        </div>
                        <div class="space-y-4">
                            <label class="text-[10px] uppercase font-black tracking-widest text-brand-primary/40 ml-2">Chave Pix (Destino)</label>
                            <input type="text" name="pix_chave" id="f-pix-chave" placeholder="000.000... ou email@..." class="w-full h-14 bg-main/40 border border-main rounded-2xl px-6 outline-none focus:border-brand-primary text-main font-bold font-mono transition-all">
                        </div>
                    </div>

                    <div class="space-y-4 lg:col-span-2">
                        <label class="premium-label">Instruções Auxiliares</label>
                        <textarea name="instrucoes" id="f-instrucoes" rows="3" placeholder="Instruções para o cliente..." class="premium-input"></textarea>
                    </div>

                    <div class="flex items-center gap-6 bg-main/5 p-6 rounded-3xl border border-main">
                        <div class="flex-1">
                            <p class="text-[10px] uppercase font-black tracking-widest text-muted/60 mb-1">Status de Operação</p>
                            <p class="text-[9px] text-muted/20 font-bold uppercase tracking-widest">Habilitar no Site/Checkout</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="ativo" id="f-ativo" value="1" checked class="sr-only peer">
                            <div class="w-14 h-7 bg-main/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-main after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-main after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-primary shadow-inner"></div>
                        </label>
                    </div>

                    <div class="pt-8 flex gap-4">
                        <button type="submit" class="flex-1 btn-studio-primary h-18 text-[11px]">
                            Gravar Configurações
                        </button>
                    </div>
                    
                    <button type="button" id="btn-excluir" class="hidden w-full py-4 text-[9px] font-black uppercase tracking-[0.4em] text-red-500/30 hover:text-red-500 hover:bg-red-500/5 rounded-2xl transition-all">
                        Remover Permanentemente
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
    lucide.createIcons();

    $(document).ready(function() {
        let pagamentosRaw = [];

        function carregarPagamentos() {
            $.get('pagamentos.php?acao=listar', function(res) {
                if (res.sucesso) {
                    pagamentosRaw = res.dados;
                    renderizarLista(res.dados);
                }
            });
        }

        function renderizarLista(itens) {
            const container = $('#lista-pagamentos');
            container.empty();

            if (itens.length === 0) {
                container.html(`<div class="col-span-full py-24 text-center text-muted/10 uppercase font-black text-[10px] tracking-[0.5em]">Nenhum método ativo na base.</div>`);
                return;
            }

            itens.forEach(item => {
                const statusColor = item.ativo == 1 ? 'emerald' : 'red';
                const statusText = item.ativo == 1 ? 'ATIVO' : 'DESATIVADO';
                const typeText = item.tipo === 'pix' ? 'PIX' : (item.tipo === 'cartao' ? 'CARTÃO' : (item.tipo === 'dinheiro' ? 'DINHEIRO' : 'OUTROS'));
                const icon = item.tipo === 'pix' ? 'qr-code' : (item.tipo === 'cartao' ? 'credit-card' : 'banknote');
                
                const card = `
                    <div class="group bg-main/5 border border-main p-8 rounded-[2.5rem] hover:border-brand-primary/20 transition-all duration-500 cursor-pointer animate-in fade-in zoom-in duration-700" onclick="editarPagamento(${item.id})">
                        <div class="flex items-start justify-between mb-10">
                            <div class="w-16 h-16 bg-main/5 rounded-3xl flex items-center justify-center text-brand-primary border border-main group-hover:bg-brand-primary group-hover:text-brand-deep transition-all shadow-xl">
                                <i data-lucide="${icon}" class="w-7 h-7"></i>
                            </div>
                            <div class="bg-${statusColor}-500/10 px-4 py-1.5 rounded-full border border-${statusColor}-500/20">
                                <span class="text-[8px] font-black uppercase tracking-[0.2em] text-${statusColor}-500">${statusText}</span>
                            </div>
                        </div>
                        
                        <div>
                            <p class="text-[9px] uppercase font-black tracking-[0.25em] text-muted mb-3">${typeText}</p>
                            <h4 class="text-xl font-bold uppercase text-main mb-2">${item.nome}</h4>
                            <p class="text-muted text-[9px] font-bold uppercase leading-relaxed tracking-widest line-clamp-2">${item.instrucoes || 'Sem instruções auxiliares'}</p>
                        </div>

                        ${item.tipo === 'pix' ? `
                            <div class="mt-8 pt-8 border-t border-main flex flex-col gap-1">
                                <span class="text-[7px] uppercase font-black tracking-[0.3em] text-muted">Destino ${item.pix_tipo}</span>
                                <span class="text-[10px] font-bold text-main/40 font-mono tracking-wider truncate">${item.pix_chave}</span>
                            </div>
                        ` : ''}
                    </div>
                `;
                container.append(card);
            });
            lucide.createIcons();
        }

        $('#busca-pagamento').on('input', function() {
            const query = $(this).val().toLowerCase();
            const filtrados = pagamentosRaw.filter(p => 
                p.nome.toLowerCase().includes(query) || 
                p.tipo.toLowerCase().includes(query)
            );
            renderizarLista(filtrados);
        });

        $('#f-tipo').on('change', function() {
            if ($(this).val() === 'pix') {
                $('#sessao-pix').slideDown();
            } else {
                $('#sessao-pix').slideUp();
            }
        });

        $('#btn-novo').click(function() {
            $('#form-pagamento')[0].reset();
            $('#f-id').val('');
            $('#drawer-title').html('Nova <span class="text-brand-primary">Forma</span>');
            $('#btn-excluir').hide();
            $('#sessao-pix').hide();
            abrirDrawer();
        });

        window.editarPagamento = function(id) {
            const p = pagamentosRaw.find(x => x.id == id);
            if (!p) return;

            $('#f-id').val(p.id);
            $('#f-nome').val(p.nome);
            $('#f-tipo').val(p.tipo).trigger('change');
            if(p.tipo === 'pix') {
                $('#f-pix-tipo').val(p.pix_tipo);
                $('#f-pix-chave').val(p.pix_chave);
            }
            $('#f-instrucoes').val(p.instrucoes);
            $('#f-ativo').prop('checked', p.ativo == 1);

            $('#drawer-title').html('Editar <span class="text-emerald-400">Método</span>');
            $('#btn-excluir').show();
            abrirDrawer();
        };

        function abrirDrawer() {
            $('#drawer-pagamento').removeClass('invisible');
            gsap.to('#drawer-pagamento > div:last-child', { x: 0, duration: 0.6, ease: 'power4.out' });
            gsap.to('#drawer-pagamento > div:first-child', { opacity: 1, duration: 0.4 });
        }

        function fecharDrawer() {
            gsap.to('#drawer-pagamento > div:last-child', { x: '100%', duration: 0.5, ease: 'power4.in' });
            gsap.to('#drawer-pagamento > div:first-child', { opacity: 0, duration: 0.5, onComplete: () => {
                $('#drawer-pagamento').addClass('invisible');
            }});
        }

        $('#btn-fechar, #close-drawer-bg').click(fecharDrawer);

        $('#form-pagamento').submit(function(e) {
            e.preventDefault();
            const data = $(this).serialize() + '&token_csrf=' + $('meta[name="csrf-token"]').attr('content');
            
            $.post('pagamentos.php?acao=salvar', data, function(res) {
                if (res.sucesso) {
                    Swal.fire({ 
                        title: 'ATUALIZADO', text: res.mensagem, icon: 'success', 
                        background: 'var(--bg-card)', color: 'var(--text-main)', confirmButtonColor: 'var(--brand-primary)' 
                    });
                    fecharDrawer();
                    carregarPagamentos();
                } else {
                    Swal.fire({ title: 'OPS!', text: res.mensagem, icon: 'warning', background: 'var(--bg-card)', color: 'var(--text-main)', confirmButtonColor: 'var(--brand-primary)' });
                }
            });
        });

        $('#btn-excluir').click(function() {
            const id = $('#f-id').val();
            Swal.fire({
                title: 'Confirmar Remoção?',
                text: "Esta ação é irreversível!",
                icon: 'warning',
                background: 'var(--bg-card)',
                color: 'var(--text-main)',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: 'var(--bg-main-10)',
                confirmButtonText: 'Sim, Excluir',
                cancelButtonText: 'Manter'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('pagamentos.php', { acao: 'excluir', id: id, token_csrf: $('meta[name="csrf-token"]').attr('content') }, function(res) {
                        if (res.sucesso) {
                            carregarPagamentos();
                            Swal.fire({
                                title: 'Deletado!',
                                text: 'Método removido.',
                                icon: 'success',
                                background: 'var(--bg-card)',
                                color: 'var(--text-main)'
                            });
                            fecharDrawer();
                        }
                    }, 'json');
                }
            });
        });

        carregarPagamentos();
    });
    </script>
</body>
</html>
