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
    <title>Gestão de Administradores - Loja</title>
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

            <!-- VIEW 1: LISTAGEM -->
            <section id="viewListagem" class="space-y-12 max-w-7xl mx-auto">
                <header class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2">Equipe <span class="text-brand-primary">Administrativa</span></h1>
                        <p class="text-muted text-[10px] font-black uppercase tracking-[0.5em]">Gestão de Acesso e Perfis Master</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <?php include __DIR__ . '/partials/header_actions.php'; ?>
                        <button onclick="App.novoUsuario()" class="btn-studio-primary px-10 py-4 text-[10px] flex items-center gap-4">
                            <i data-lucide="shield-plus" class="w-4 h-4"></i> Novo Administrador
                        </button>
                    </div>
                </header>

                <!-- Filtros -->
                <div class="glass-elite p-8 rounded-4xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6 items-center shadow-2xl">
                    <div class="lg:col-span-9 relative">
                        <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted/20"></i>
                        <input type="text" id="filtroTermo" placeholder="Buscar por Nome, E-mail ou CPF..." class="w-full bg-main/10 border border-main pl-16 pr-6 py-4 rounded-2xl text-xs focus:border-brand-primary transition-all outline-none text-main font-bold">
                    </div>
                    <div class="lg:col-span-3">
                        <button onclick="App.carregarDados()" class="w-full bg-main/5 border border-main text-main px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-brand-primary hover:text-brand-deep transition-all">Sincronizar</button>
                    </div>
                </div>

                <div class="glass-elite rounded-4xl overflow-hidden shadow-2xl border border-main">
                    <div class="overflow-x-auto lg:overflow-visible">
                        <table class="w-full text-left hidden md:table">
                            <thead class="bg-main/5 border-b border-main text-[9px] uppercase font-black text-muted tracking-widest">
                                <tr>
                                    <th class="px-8 py-6">Nome / ID</th>
                                    <th class="px-8 py-6">Credenciais</th>
                                    <th class="px-8 py-6">Perfil Vinculado</th>
                                    <th class="px-8 py-6 text-right">Controle</th>
                                </tr>
                            </thead>
                            <tbody id="lista-usuarios" class="divide-y divide-main/5 text-main">
                                <!-- JS Ajax -->
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile List -->
                    <div id="lista-usuarios-mobile" class="md:hidden space-y-4 p-4">
                        <!-- Cards injetados via JS -->
                    </div>
                </div>
            </section>

            <!-- VIEW 2: FORMULÁRIO -->
            <section id="viewFormulario" class="hidden space-y-12 max-w-7xl mx-auto">
                <header class="flex items-center gap-8 mb-12">
                    <button onclick="App.voltarParaLista()" class="w-16 h-16 glass-elite rounded-2xl flex items-center justify-center text-muted hover:bg-brand-primary hover:text-brand-deep transition-all group">
                        <i data-lucide="arrow-left" class="w-6 h-6 transition-transform group-hover:-translate-x-1"></i>
                    </button>
                    <div>
                        <h1 class="text-base font-bold uppercase tracking-widest text-main mb-2" id="form-titulo">Perfil Administrador</h1>
                        <p class="text-[10px] uppercase font-black tracking-widest text-brand-primary mt-2">Dados de Acesso e Perfil Pessoal</p>
                    </div>
                </header>

                <form id="formUsuario" class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                    <input type="hidden" name="acao" value="salvar">
                    <input type="hidden" name="user_id" id="user-id" value="0">

                    <!-- Coluna 1: Dados Pessoais e Acesso -->
                    <div class="lg:col-span-7 space-y-10">
                        <div class="glass-elite p-10 rounded-4xl space-y-8">
                            <div class="flex items-center gap-4 mb-4">
                                <i data-lucide="shield-check" class="w-6 h-6 text-brand-primary"></i>
                                <h3 class="text-xl font-bold text-main">Identidade e Acesso</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="md:col-span-2" id="box-selecao-cliente">
                                    <label class="premium-label">Vincular Pessoa Física (Cliente)</label>
                                    <select name="cliente_id" id="u-cliente-id" class="premium-input font-bold text-brand-primary cursor-pointer">
                                        <option value="" class="bg-main">-- Selecione na base de clientes --</option>
                                        <?php foreach ($clientesDisponiveis as $cl): ?>
                                            <option value="<?= $cl['id'] ?>" class="bg-main"><?= e($cl['nome']) ?> (<?= e($cl['cpf']) ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                    <p class="text-[8px] text-muted mt-3 uppercase tracking-widest italic">O administrador deve ser primeiramente um Cliente (PF) cadastrado.</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="premium-label">Nome Completo</label>
                                    <input type="text" name="nome" id="u-nome" required class="premium-input font-bold" readonly>
                                </div>
                                <div>
                                    <label class="premium-label">CPF (Pessoal)</label>
                                    <input type="text" name="cpf" id="u-cpf" placeholder="000.000.000-00" required class="premium-input" maxlength="14" readonly>
                                </div>
                                <div>
                                    <label class="premium-label">Telefone Direto</label>
                                    <input type="text" name="telefone" id="u-telefone" placeholder="(00) 00000-0000" required class="premium-input" maxlength="15" readonly>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="premium-label">E-mail Administrativo</label>
                                    <input type="email" name="email" id="u-email" required class="premium-input">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="premium-label">Senha de Acesso</label>
                                    <input type="password" name="senha" id="u-senha" placeholder="Preencha apenas para alterar" class="premium-input border-brand-primary/20">
                                    <p class="text-[8px] text-muted uppercase mt-2 tracking-widest font-black">Mínimo de 6 caracteres recomendados</p>
                                </div>
                            </div>
                        </div>

                        <!-- Seção Logística -->
                        <div class="glass-elite p-10 rounded-4xl space-y-8">
                            <div class="flex items-center gap-4 mb-4">
                                <i data-lucide="map-pin" class="w-6 h-6 text-brand-primary"></i>
                                <h3 class="text-xl font-bold text-main">Localização Pessoal</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                                <div class="md:col-span-4">
                                    <label class="premium-label">CEP / Postal</label>
                                    <input type="text" name="cep" id="u-cep" placeholder="00000-000" required class="premium-input font-bold text-brand-primary" maxlength="9" readonly>
                                </div>
                                <div class="md:col-span-8">
                                    <label class="premium-label">Bairro</label>
                                    <input type="text" name="bairro" id="u-bairro" required class="premium-input" readonly>
                                </div>
                                <div class="md:col-span-9">
                                    <label class="premium-label">Logradouro / Rua</label>
                                    <input type="text" name="endereco" id="u-endereco" required class="premium-input" readonly>
                                </div>
                                <div class="md:col-span-3">
                                    <label class="premium-label">Número</label>
                                    <input type="text" name="numero" id="u-numero" required class="premium-input" readonly>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="premium-label">Complemento</label>
                                    <input type="text" name="complemento" id="u-complemento" class="premium-input" readonly>
                                </div>
                                <div class="md:col-span-6">
                                    <label class="premium-label">Cidade</label>
                                    <input type="text" name="cidade" id="u-cidade" required class="premium-input" readonly>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="premium-label">UF</label>
                                    <input type="text" name="estado" id="u-estado" required class="premium-input text-center text-[10px]" maxlength="2" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Coluna 2: Ações -->
                    <div class="lg:col-span-5 space-y-10">
                        <div class="glass-elite p-10 rounded-4xl sticky top-8">
                            <h3 class="text-lg font-bold text-main mb-8 border-b border-main pb-6">Finalização Admin</h3>
                            
                            <div class="space-y-6">
                                <button type="submit" class="w-full h-20 btn-studio-primary flex items-center justify-center gap-4 hover:scale-[1.02] shadow-2xl">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                    <span class="text-[11px] uppercase tracking-widest font-black">Sincronizar Acesso</span>
                                </button>
                                
                                <button type="button" onclick="App.voltarParaLista()" class="w-full h-16 bg-main/5 border border-main rounded-2xl flex items-center justify-center gap-3 text-[9px] uppercase font-black text-muted hover:text-main transition-all">
                                    Cancelar
                                </button>
                            </div>

                            <div class="mt-12 p-6 bg-brand-primary/5 rounded-3xl border border-brand-primary/10">
                                <div class="flex items-center gap-3 mb-3 text-brand-primary">
                                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                                    <span class="text-[9px] uppercase font-black tracking-widest">Aviso Crítico</span>
                                </div>
                                <p class="text-[10px] text-muted leading-relaxed font-bold">
                                    Contas Administrativas possuem acesso total ao ecossistema. Certifique-se de que o CPF e E-mail pertencem a uma pessoa real da equipe.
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
                $('#formUsuario').on('submit', (e) => { e.preventDefault(); this.salvar(); });
                $('#u-cliente-id').on('change', (e) => this.buscarDadosCliente(e.target.value));
            },

            async carregarDados() {
                const res = await $.post('usuarios.php', { 
                    acao: 'listar', 
                    token_csrf: $('meta[name="csrf-token"]').attr('content'),
                    termo: $('#filtroTermo').val() 
                });
                if (res.sucesso) this.renderizarTabela(res.dados);
            },

            renderizarTabela(dados) {
                let h = '', m = '';
                
                if (!dados || dados.length === 0) {
                    const empty = '<tr><td colspan="4" class="px-8 py-12 text-center text-muted text-[10px] font-black uppercase tracking-widest">Nenhum administrador localizado.</td></tr>';
                    h = empty;
                    m = '<div class="py-12 text-center text-muted uppercase font-black tracking-widest text-[10px]">Nenhum admin localizado</div>';
                } else {
                    dados.forEach(u => {
                        const name = u.usuario_nome || u.nome;
                        // Desktop Row
                        h += `
                        <tr class="hover:bg-main/5 transition-colors group">
                            <td class="px-8 py-6">
                                <h4 class="text-[11px] font-bold text-main group-hover:text-brand-primary transition-colors">${name}</h4>
                                <div class="text-[8px] text-muted uppercase mt-1 tracking-widest">UID: #${u.user_id}</div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-[10px] font-black text-brand-primary tracking-widest">${u.usuario_email}</div>
                                <div class="text-[8px] text-muted uppercase mt-1">Nível: Master Admin</div>
                            </td>
                            <td class="px-8 py-6">
                                ${u.cpf ? `
                                    <div class="text-[10px] text-main/60 font-bold">${u.cpf}</div>
                                    <div class="text-[8px] text-muted uppercase mt-1">${u.cidade || '---'}</div>
                                ` : '<span class="text-orange-500/50 italic text-[9px] font-black uppercase">Perfil PF não vinculado</span>'}
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <button onclick="App.editar(${u.user_id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center hover:bg-brand-primary hover:text-brand-deep transition-all">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <button onclick="App.excluir(${u.user_id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main flex items-center justify-center hover:bg-red-500/10 hover:text-red-500 transition-all">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;

                        // Mobile Card
                        m += `
                        <div class="glass-elite p-5 rounded-3xl border border-main relative overflow-hidden group">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="font-bold text-main">${name}</h4>
                                    <div class="text-[8px] text-muted uppercase mt-1 tracking-widest">UID: #${u.user_id}</div>
                                </div>
                                <div class="bg-brand-primary/10 px-3 py-1 rounded-full">
                                    <span class="text-[7px] font-black text-brand-primary uppercase">Master</span>
                                </div>
                            </div>
                            <div class="space-y-3 mb-5 py-3 border-y border-main/5">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="mail" class="w-3 h-3 text-brand-primary"></i>
                                    <span class="text-[10px] font-bold text-main">${u.usuario_email}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <i data-lucide="shield" class="w-3 h-3 text-brand-primary"></i>
                                    <span class="text-[9px] text-muted uppercase font-black">${u.cpf || 'PF não vinculado'}</span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button onclick="App.editar(${u.user_id})" class="flex-1 py-3 rounded-2xl bg-brand-primary/10 text-brand-primary border border-brand-primary/20 text-[10px] font-black uppercase flex items-center justify-center gap-2">
                                    <i data-lucide="edit-3" class="w-3 h-3"></i> Editar
                                </button>
                                <button onclick="App.excluir(${u.user_id})" class="w-12 h-12 rounded-2xl bg-red-500/5 border border-red-500/10 flex items-center justify-center text-red-500/40">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>`;
                    });
                }
                
                $('#lista-usuarios').html(h);
                $('#lista-usuarios-mobile').html(m);
                lucide.createIcons();
            },

            novoUsuario() {
                $('#formUsuario')[0].reset();
                $('#user-id').val('0');
                $('#box-selecao-cliente').show();
                $('#form-titulo').html('Novo <span class="text-brand-primary">Administrador</span>');
                window.scrollTo({ top: 0, behavior: 'smooth' });
                $('#viewListagem').fadeOut(200, () => $('#viewFormulario').fadeIn(300));
            },

            voltarParaLista() {
                $('#viewFormulario').fadeOut(200, () => $('#viewListagem').fadeIn(300));
            },

            async editar(id) {
                Swal.fire({ 
                    title: 'Acessando Cofre...', 
                    didOpen: () => Swal.showLoading(), 
                    background: 'var(--bg-card)', 
                    color: 'var(--text-main)' 
                });
                const res = await $.post('usuarios.php', { 
                    acao: 'buscar', 
                    id: id,
                    token_csrf: $('meta[name="csrf-token"]').attr('content')
                });
                Swal.close();

                if (res.sucesso) {
                    const u = res.dados;
                    $('#user-id').val(u.user_id);
                    $('#box-selecao-cliente').hide();
                    $('#u-nome').val(u.usuario_nome || u.nome);
                    $('#u-email').val(u.usuario_email);
                    $('#u-cpf').val(u.cpf || '');
                    $('#u-telefone').val(u.telefone || '');
                    $('#u-cep').val(u.cep || '');
                    $('#u-endereco').val(u.endereco || '');
                    $('#u-numero').val(u.numero || '');
                    $('#u-complemento').val(u.complemento || '');
                    $('#u-bairro').val(u.bairro || '');
                    $('#u-cidade').val(u.cidade || '');
                    $('#u-estado').val(u.estado || '');
                    $('#u-senha').val('');

                    $('#form-titulo').html(`Administrador <span class="text-brand-primary">#${u.user_id}</span>`);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    $('#viewListagem').fadeOut(200, () => $('#viewFormulario').fadeIn(300));
                }
            },

            async salvar() {
                const formData = new FormData(document.getElementById('formUsuario'));
                formData.append('token_csrf', $('meta[name="csrf-token"]').attr('content'));
                Swal.fire({ 
                    title: 'Sincronizando...', 
                    didOpen: () => Swal.showLoading(), 
                    background: 'var(--bg-card)', 
                    color: 'var(--text-main)' 
                });

                try {
                    const res = await fetch('usuarios.php', { method: 'POST', body: formData });
                    const json = await res.json();
                    
                    if (json.sucesso) {
                        Swal.fire({ 
                            title: 'Sucesso!', 
                            text: json.mensagem, 
                            icon: 'success', 
                            background: 'var(--bg-card)', 
                            color: 'var(--text-main)',
                            confirmButtonColor: 'var(--brand-primary)'
                        });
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
                        text: 'Erro de comunicação.',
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
                    text: 'Deseja remover este administrador e seu perfil vinculado?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Sim, remover',
                    background: 'var(--bg-card)', 
                    color: 'var(--text-main)'
                });

                if (confirm.isConfirmed) {
                    const res = await $.post('usuarios.php', { 
                        acao: 'excluir', 
                        id: id,
                        token_csrf: $('meta[name="csrf-token"]').attr('content')
                    });
                    if (res.sucesso) {
                        Swal.fire({
                            title: 'Removido!',
                            text: 'Acesso revogado com sucesso.',
                            icon: 'success',
                            background: 'var(--bg-card)',
                            color: 'var(--text-main)',
                            confirmButtonColor: 'var(--brand-primary)'
                        });
                        this.carregarDados();
                    }
                }
            },

            async buscarDadosCliente(clienteId) {
                if (!clienteId) return;
                
                Swal.fire({ 
                    title: 'Buscando Dados...', 
                    didOpen: () => Swal.showLoading(), 
                    background: 'var(--bg-card)', 
                    color: 'var(--text-main)' 
                });
                
                try {
                    // Reutilizamos o get_cliente.php mas agora passando o ID ou CPF? 
                    // Melhor criar uma busca por ID se necessário, mas get_cliente usa CPF.
                    // Vamos pegar o CPF do texto do select ou ajustar get_cliente.
                    const text = $("#u-cliente-id option:selected").text();
                    const cpfMatch = text.match(/\(([^)]+)\)/);
                    const cpf = cpfMatch ? cpfMatch[1] : '';

                    const res = await $.get(`${window.BASE_URL}api/get_cliente.php`, { cpf: cpf });
                    if (res.sucesso) {
                        const d = res.dados;
                        $('#u-nome').val(d.nome);
                        $('#u-cpf').val(d.cpf);
                        $('#u-telefone').val(d.telefone);
                        $('#u-email').val(d.email);
                        $('#u-cep').val(d.cep);
                        $('#u-endereco').val(d.endereco);
                        $('#u-numero').val(d.numero);
                        $('#u-complemento').val(d.complemento);
                        $('#u-bairro').val(d.bairro);
                        $('#u-cidade').val(d.cidade);
                        $('#u-estado').val(d.estado);
                    }
                } finally {
                    Swal.close();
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
