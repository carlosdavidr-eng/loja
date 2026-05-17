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
    <title>Gestão de Clientes - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="../public/css/dashboard-tailwind.css">
    <link rel="stylesheet" href="../public/css/themes.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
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
            <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-brand-primary opacity-5 blur-[150px] rounded-full pointer-events-none"></div>

            <!-- VIEW 1: LISTAGEM ELITE -->
            <section id="viewListagem" class="space-y-12 max-w-7xl mx-auto">
                <header class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2">Base de <span class="text-brand-primary">Clientes</span></h1>
                        <p class="text-muted text-[10px] font-black uppercase tracking-[0.5em]">Ecossistema Loja</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <?php include __DIR__ . '/partials/header_actions.php'; ?>
                        <button onclick="App.novoCliente()" class="btn-studio-primary px-10 py-4 text-[10px] flex items-center gap-4">
                            <i data-lucide="user-plus" class="w-4 h-4"></i> Cadastrar Cliente
                        </button>
                    </div>
                </header>

                <!-- Filtros -->
                <div class="glass-elite p-8 rounded-4xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6 items-center shadow-2xl">
                    <div class="relative group">
                    <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted opacity-20"></i>
                    <input type="text" id="filtroTermo" placeholder="Buscar por Nome, CPF ou E-mail..." class="w-full bg-main-05 border border-main pl-16 pr-6 py-4 rounded-2xl text-xs focus:border-brand-primary transition-all outline-none text-main font-bold">
                </div>
                    <div class="lg:col-span-3">
                        <button onclick="App.sincronizar()" class="w-full bg-main/5 border border-main text-main px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-brand-primary hover:text-brand-deep transition-all">Sincronizar</button>
                    </div>
                </div>

                <div class="glass-elite rounded-4xl overflow-hidden shadow-2xl border border-main">
                    <div class="overflow-x-auto lg:overflow-visible">
                        <table class="w-full text-left hidden md:table">
                            <thead class="bg-main/5 border-b border-main text-[9px] uppercase font-black text-muted tracking-widest">
                                <tr>
                                    <th class="px-8 py-6">CPF / ID</th>
                                    <th class="px-8 py-6">Nome do Cliente</th>
                                    <th class="px-8 py-6">Contato / Localidade</th>
                                    <th class="px-8 py-6 text-right">Controle</th>
                                </tr>
                            </thead>
                            <tbody id="lista-clientes" class="divide-y divide-main/5 text-main">
                                <!-- JS Ajax -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile List (Responsive Shielding) -->
                    <div id="lista-clientes-mobile" class="md:hidden space-y-4 p-4">
                        <!-- Cards injetados via JS -->
                    </div>
                </div>
            </section>

            <!-- VIEW 2: FORMULÁRIO (MASTER-DETAIL) -->
            <section id="viewFormulario" class="hidden space-y-12 max-w-7xl mx-auto">
                <header class="flex items-center gap-8 mb-12">
                    <button onclick="App.voltarParaLista()" class="w-16 h-16 glass-elite rounded-2xl flex items-center justify-center text-muted hover:bg-brand-primary hover:text-brand-deep transition-all group">
                        <i data-lucide="arrow-left" class="w-6 h-6 transition-transform group-hover:-translate-x-1"></i>
                    </button>
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2" id="form-titulo">Ficha do Cliente</h1>
                        <p class="text-[10px] uppercase font-black tracking-widest text-brand-primary mt-2">Dados Cadastrais e Localização</p>
                    </div>
                </header>

                <form id="formCliente" class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                    <input type="hidden" name="acao" value="salvar">
                    <input type="hidden" name="id" id="cliente-id" value="0">

                    <!-- Coluna 1: Perfil e Acesso -->
                    <div class="lg:col-span-7 space-y-10">
                        <div class="glass-elite p-10 rounded-4xl space-y-8">
                            <div class="flex items-center gap-4 mb-4">
                                <i data-lucide="user" class="w-6 h-6 text-brand-primary"></i>
                                <h3 class="text-xl font-bold text-main">Perfil e Acesso</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-1">
                                    <label class="premium-label">CPF (Obrigatório)</label>
                                    <input type="text" name="cpf" id="cli-cpf" placeholder="000.000.000-00" required class="premium-input font-bold text-brand-primary" maxlength="14" oninput="App.maskCPF(this)">
                                </div>
                                <div class="md:col-span-1">
                                    <label class="premium-label">Nome Completo</label>
                                    <input type="text" name="nome" id="cli-nome" placeholder="Nome do Cliente" required class="premium-input">
                                </div>
                                <div>
                                    <label class="premium-label">Telefone / WhatsApp</label>
                                    <input type="text" name="telefone" id="cli-telefone" placeholder="(00) 00000-0000" required class="premium-input" maxlength="15" oninput="App.maskPhone(this)">
                                </div>
                                <div>
                                    <label class="premium-label">E-mail de Login</label>
                                    <input type="email" name="email" id="cli-email" placeholder="email@exemplo.com" required class="premium-input">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="premium-label">Senha de Acesso (Mín. 6 carecteres)</label>
                                    <input type="password" name="senha" id="cli-senha" placeholder="Preencha apenas para alterar" class="premium-input border-brand-primary/20">
                                    <p class="text-[8px] text-muted/30 uppercase mt-2 tracking-widest px-2 font-black italic">Deixe em branco para manter a senha atual</p>
                                </div>
                            </div>
                        </div>

                        <!-- Dados Logísticos -->
                        <div class="glass-elite p-10 rounded-4xl space-y-8">
                            <div class="flex items-center gap-4 mb-4">
                                <i data-lucide="map-pin" class="w-6 h-6 text-brand-primary"></i>
                                <h3 class="text-xl font-bold text-main">Logística de Entrega</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                                <div class="md:col-span-4">
                                    <label class="premium-label">CEP / Postal</label>
                                    <input type="text" name="cep" id="cli-cep" placeholder="00000-000" required class="premium-input font-bold text-brand-primary" maxlength="9" oninput="App.maskCEP(this)" onblur="App.buscarCEP(this.value)">
                                </div>
                                <div class="md:col-span-8">
                                    <label class="premium-label">Bairro</label>
                                    <input type="text" name="bairro" id="cli-bairro" required class="premium-input">
                                </div>
                                <div class="md:col-span-9">
                                    <label class="premium-label">Logradouro / Rua</label>
                                    <input type="text" name="endereco" id="cli-endereco" required class="premium-input">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="premium-label">Número</label>
                                    <input type="text" name="numero" id="cli-numero" required class="premium-input">
                                </div>
                                <div class="md:col-span-4">
                                    <label class="premium-label">Complemento</label>
                                    <input type="text" name="complemento" id="cli-complemento" class="premium-input">
                                </div>
                                <div class="md:col-span-6">
                                    <label class="premium-label">Cidade</label>
                                    <input type="text" name="cidade" id="cli-cidade" required class="premium-input">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="premium-label">UF</label>
                                    <input type="text" name="estado" id="cli-estado" required class="premium-input text-center text-[10px]" maxlength="2">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Coluna 2: Status e Ações -->
                    <div class="lg:col-span-5 space-y-10">
                        <div class="glass-elite p-10 rounded-4xl sticky top-8">
                            <h3 class="text-lg font-bold text-main mb-8 border-b border-main pb-6">Finalização</h3>
                            
                            <div class="space-y-6">
                                <button type="submit" class="w-full h-20 btn-studio-primary flex items-center justify-center gap-4 hover:scale-[1.02] shadow-2xl">
                                    <i data-lucide="save" class="w-6 h-6"></i>
                                    <span class="text-[11px] uppercase tracking-widest font-black">Sincronizar Cliente</span>
                                </button>
                                
                                <button type="button" onclick="App.voltarParaLista()" class="w-full h-16 bg-main/5 border border-main rounded-2xl flex items-center justify-center gap-3 text-[9px] uppercase font-black text-muted hover:text-main transition-all">
                                    Descartar Alterações
                                </button>
                            </div>

                            <div class="mt-12 p-6 bg-brand-primary/5 rounded-3xl border border-brand-primary/10">
                                <div class="flex items-center gap-3 mb-3 text-brand-primary">
                                    <i data-lucide="info" class="w-4 h-4"></i>
                                    <span class="text-[9px] uppercase font-black tracking-widest">Atenção Admin</span>
                                </div>
                                <p class="text-[10px] text-main opacity-40 leading-relaxed font-bold">
                                    Ao atualizar os dados, o cliente terá acesso imediato com o novo e-mail/senha. O CPF deve ser único por indivíduo na plataforma.
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </main>

    <script>
        const App = {
            init() {
                lucide.createIcons();
                this.carregarDados();
                this.bindEvents();
            },

            bindEvents() {
                $('#filtroTermo').on('input', () => this.carregarDados());
                
                $('#formCliente').on('submit', async (e) => {
                    e.preventDefault();
                    this.salvar();
                });
            },

            async carregarDados() {
                const res = await $.post('clientes.php', {
                    acao: 'listar', 
                    token_csrf: $('meta[name="csrf-token"]').attr('content'),
                    termo: $('#filtroTermo').val()
                });
                
                if (res && res.sucesso) {
                    this.renderizarTabela(res.dados);
                } else {
                    $('#lista-clientes').html('<tr><td colspan="4" class="px-8 py-12 text-center text-red-500/50 text-[10px] font-black uppercase tracking-widest">Falha na sincronização de base.</td></tr>');
                }
            },

            async sincronizar() {
                Swal.fire({ title: 'Reparando Vínculos...', didOpen: () => Swal.showLoading(), background: 'var(--bg-card)', color: 'var(--text-main)' });
                
                try {
                    const res = await $.post('clientes.php', { 
                        acao: 'sincronizar',
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    if (res.sucesso) {
                        Swal.fire({
                            title: 'Sincronizado!',
                            text: res.mensagem,
                            icon: 'success',
                            background: 'var(--bg-card)',
                            color: 'var(--text-main)',
                            confirmButtonColor: 'var(--brand-primary)'
                        });
                        this.carregarDados();
                    }
                } catch (e) {
                    Swal.fire({
                        title: 'Erro',
                        text: 'Falha na comunicação.',
                        icon: 'error',
                        background: 'var(--bg-card)',
                        color: 'var(--text-main)',
                        confirmButtonColor: 'var(--brand-primary)'
                    });
                }
            },

            renderizarTabela(dados) {
                let h = '', m = '';
                
                if (!dados || dados.length === 0) {
                    h = '<tr><td colspan="4" class="px-8 py-12 text-center text-muted text-[10px] font-black uppercase tracking-widest">Nenhum cliente localizado nesta base.</td></tr>';
                    m = '<div class="py-12 text-center text-muted uppercase font-black tracking-widest text-[10px]">Nenhum cliente localizado</div>';
                } else {
                    dados.forEach(c => {
                        // Desktop Row
                        h += `
                        <tr class="hover:bg-main/5 transition-colors group">
                            <td class="px-8 py-6">
                                <span class="text-[10px] font-black text-brand-primary tracking-widest">${c.cpf}</span>
                                <div class="text-[8px] text-muted uppercase mt-1">Ref: #${c.id}</div>
                            </td>
                            <td class="px-8 py-6">
                                <h4 class="text-[11px] font-bold text-main group-hover:text-brand-primary transition-colors">${c.nome}</h4>
                                <div class="text-[9px] text-muted truncate max-w-[200px] mt-1">${c.usuario_email || '<span class="text-orange-500/50 italic">Sem conta vinculada</span>'}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-[10px] font-bold text-main/80">${c.telefone}</div>
                                <div class="text-[8px] text-muted uppercase tracking-widest mt-1">${c.cidade} - ${c.estado}</div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button onclick="App.editar(${c.id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center hover:bg-brand-primary hover:text-brand-deep transition-all">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <button onclick="App.excluir(${c.id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center hover:bg-red-500/10 hover:text-red-500 transition-all">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;

                        // Mobile Card
                        m += `
                        <div class="glass-elite p-5 rounded-3xl border border-main relative overflow-hidden group active:scale-[0.98] transition-transform">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-[8px] font-black text-brand-primary tracking-widest uppercase">CPF: ${c.cpf}</span>
                                    <h4 class="font-bold text-main mt-1">${c.nome}</h4>
                                    <div class="text-[9px] text-muted mt-1">${c.usuario_email || 'Sem e-mail'}</div>
                                </div>
                                <div class="text-[8px] text-muted font-black uppercase bg-main/5 px-2 py-1 rounded-md">ID: #${c.id}</div>
                            </div>
                            <div class="flex items-center gap-3 mb-5 py-3 border-y border-main/5">
                                <div class="text-brand-primary"><i data-lucide="phone" class="w-3 h-3"></i></div>
                                <div class="text-[10px] font-bold text-main">${c.telefone}</div>
                                <div class="ml-auto text-[8px] text-muted uppercase">${c.cidade} - ${c.estado}</div>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="App.editar(${c.id})" class="flex-1 py-3 rounded-2xl bg-brand-primary/10 text-brand-primary border border-brand-primary/20 text-[10px] font-black uppercase flex items-center justify-center gap-2">
                                    <i data-lucide="edit-3" class="w-3 h-3"></i> Editar
                                </button>
                                <button onclick="App.excluir(${c.id})" class="w-12 h-12 rounded-2xl bg-red-500/5 border border-red-500/10 flex items-center justify-center text-red-500/40 hover:text-red-500 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>`;
                    });
                }
                
                $('#lista-clientes').html(h);
                $('#lista-clientes-mobile').html(m);
                lucide.createIcons();
            },

            novoCliente() {
                $('#formCliente')[0].reset();
                $('#cliente-id').val('0');
                $('#form-titulo').html('Nova <span class="text-brand-primary">Ficha Cliente</span>');
                window.scrollTo({ top: 0, behavior: 'smooth' });
                $('#viewListagem').fadeOut(200, () => $('#viewFormulario').fadeIn(300));
            },

            voltarParaLista() {
                $('#viewFormulario').fadeOut(200, () => $('#viewListagem').fadeIn(300));
            },

            async editar(id) {
                Swal.fire({ title: 'Acessando Base...', didOpen: () => Swal.showLoading(), background: 'var(--bg-card)', color: 'var(--text-main)' });
                
                const res = await $.post('clientes.php', { 
                    acao: 'buscar', 
                    id: id,
                    token_csrf: $('meta[name="csrf-token"]').attr('content')
                });
                Swal.close();

                if (res.sucesso) {
                    const c = res.dados;
                    $('#cliente-id').val(c.id);
                    $('#cli-cpf').val(c.cpf);
                    $('#cli-nome').val(c.nome);
                    $('#cli-email').val(c.usuario_email);
                    $('#cli-telefone').val(c.telefone);
                    $('#cli-cep').val(c.cep);
                    $('#cli-endereco').val(c.endereco);
                    $('#cli-numero').val(c.numero);
                    $('#cli-complemento').val(c.complemento);
                    $('#cli-bairro').val(c.bairro);
                    $('#cli-cidade').val(c.cidade);
                    $('#cli-estado').val(c.estado);
                    $('#cli-senha').val('');

                    $('#form-titulo').html(`Ficha <span class="text-brand-primary">#${c.id}</span>`);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    $('#viewListagem').fadeOut(200, () => $('#viewFormulario').fadeIn(300));
                }
            },

            async salvar() {
                const formData = new FormData(document.getElementById('formCliente'));
                formData.append('token_csrf', $('meta[name="csrf-token"]').attr('content'));
                
                Swal.fire({ title: 'Sincronizando...', didOpen: () => Swal.showLoading(), background: 'var(--bg-card)', color: 'var(--text-main)' });

                try {
                    const res = await fetch('clientes.php', { method: 'POST', body: formData });
                    const json = await res.json();
                    
                    if (json.sucesso) {
                        Swal.fire({ title: 'Sucesso!', text: json.mensagem, icon: 'success', background: 'var(--bg-card)', color: 'var(--text-main)', confirmButtonColor: 'var(--brand-primary)' });
                        this.carregarDados();
                        this.voltarParaLista();
                    } else {
                        Swal.fire({
                            title: 'Erro',
                            text: json.erro,
                            icon: 'error',
                            background: 'var(--bg-card)',
                            color: 'var(--text-main)',
                            confirmButtonColor: 'var(--brand-primary)'
                        });
                    }
                } catch (e) {
                    Swal.fire({
                        title: 'Falha Crítica',
                        text: 'Erro de comunicação com o servidor.',
                        icon: 'error',
                        background: 'var(--bg-card)',
                        color: 'var(--text-main)',
                        confirmButtonColor: 'var(--brand-primary)'
                    });
                }
            },

            async excluir(id) {
                const confirm = await Swal.fire({
                    title: 'Segurança Studio',
                    text: 'Deseja remover este cliente e todas as suas credenciais?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: 'var(--bg-main)',
                    confirmButtonText: 'Sim, excluir permanentemente',
                    background: 'var(--bg-card)',
                    color: 'var(--text-main)'
                });

                if (confirm.isConfirmed) {
                    const res = await $.post('clientes.php', { 
                        acao: 'excluir', 
                        id: id,
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    if (res.sucesso) {
                        Swal.fire({
                            title: 'Excluído!',
                            text: 'O cliente foi removido da base.',
                            icon: 'success',
                            background: 'var(--bg-card)',
                            color: 'var(--text-main)',
                            confirmButtonColor: 'var(--brand-primary)'
                        });
                        this.carregarDados();
                    }
                }
            },

            buscarCEP(cep) {
                const c = cep.replace(/\D/g, '');
                if (c.length === 8) {
                    $.get(`https://viacep.com.br/ws/${c}/json/`, (data) => {
                        if (!data.erro) {
                            $('#cli-endereco').val(data.logradouro);
                            $('#cli-bairro').val(data.bairro);
                            $('#cli-cidade').val(data.localidade);
                            $('#cli-estado').val(data.uf);
                            $('#cli-numero').focus();
                        }
                    });
                }
            },

            maskCPF(i) {
                let v = i.value.replace(/\D/g, '').substring(0, 11);
                v = v.replace(/(\d{3})(\d)/, '$1.$2'); v = v.replace(/(\d{3})(\d)/, '$1.$2'); v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                i.value = v;
            },
            maskPhone(i) {
                let v = i.value.replace(/\D/g, '').substring(0, 11);
                v = v.replace(/^(\d{2})(\d)/g, '($1) $2'); v = v.replace(/(\d)(\d{4})$/, '$1-$2');
                i.value = v;
            },
            maskCEP(i) {
                let v = i.value.replace(/\D/g, '').substring(0, 8);
                v = v.replace(/(\d{5})(\d)/, '$1-$2');
                i.value = v;
            }
        };

        $(document).ready(() => App.init());
    </script>
</body>
</html>
