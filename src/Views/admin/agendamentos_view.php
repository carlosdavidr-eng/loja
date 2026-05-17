<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos Elite - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/dashboard-tailwind.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/themes.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@1,900&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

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
    <meta name="csrf-token" content="<?php echo $_SESSION['token_csrf']; ?>">
    <style>
        :root { --brand-primary: #D4AF37; --brand-dark: #064e3b; --brand-deep: #022c22; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-main); color: var(--text-main); margin: 0; min-height: 100vh; transition: background-color 0.4s ease; }
        .glass-elite { background: var(--bg-glass); backdrop-filter: blur(10px); border: 1px solid var(--border-main); }
        
        .premium-input { background: var(--input-bg) !important; border: 1px solid var(--input-border) !important; border-radius: 1rem !important; padding: 0.8rem 1.2rem !important; color: var(--text-main) !important; font-size: 16px !important; transition: all 0.3s; outline: none !important; width: 100%; min-height: 48px; }
        .premium-input:focus { border-color: var(--brand-primary) !important; background: var(--bg-main-05) !important; }
        .premium-label { font-size: 9px; text-transform: uppercase; font-weight: 800; letter-spacing: 0.15em; color: var(--text-muted); margin-left: 0.2rem; margin-bottom: 0.5rem; display: block; opacity: 0.6; }
        
        .btn-elite-primary { background: var(--brand-primary); color: var(--text-on-accent); font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; font-size: 10px; padding: 0.8rem 1.8rem; border-radius: 0.75rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(16,185,129,0.2); border: none; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-elite-primary:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(16,185,129,0.3); }
        .btn-minimal { background: var(--bg-main-05); color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 10px; padding: 0.8rem 1.5rem; border-radius: 0.75rem; border: 1px solid var(--border-main); transition: all 0.3s; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-minimal:hover { background: var(--bg-main-10); color: var(--text-main); }

        .status-badge { padding: 3px 10px; border-radius: 6px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; font-size: 8px; display: inline-block; }
        .status-pendente { background: rgba(234, 179, 8, 0.1); color: #eab308; border: 1px solid rgba(234, 179, 8, 0.2); }
        .status-confirmado { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.2); }
        .status-concluido { background: rgba(212, 175, 55, 0.1); color: #D4AF37; border: 1px solid rgba(212, 175, 55, 0.2); }
        .status-cancelado { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); }

        .time-slot { border: 1px solid var(--border-main); border-radius: 0.75rem; text-align: center; padding: 0.8rem; cursor: pointer; transition: all 0.2s; background: var(--bg-main-05); font-size: 10px; font-weight: 700; }
        .time-slot:hover:not(.disabled) { border-color: var(--brand-primary); background: rgba(16,185,129,0.05); }
        .time-slot.selected { background: var(--brand-primary); color: var(--text-on-accent); border-color: var(--brand-primary); }
        .time-slot.disabled { opacity: 0.1; cursor: not-allowed; }

        #toast-container { position: fixed; bottom: 2rem; right: 2rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.75rem; }
        .toast { min-width: 280px; padding: 1rem 1.5rem; border-radius: 1rem; background: var(--bg-glass); border: 1px solid var(--border-main); color: var(--text-main); font-size: 11px; font-weight: 700; display: flex; align-items: center; gap: 0.75rem; transform: translateY(20px); opacity: 0; transition: all 0.3s; }
        .toast.show { transform: translateY(0); opacity: 1; }

        .custom-dropdown-container { position: relative; }
        .dropdown-menu { position: absolute; top: 110%; left: 0; right: 0; background: var(--bg-subtle); border: 1px solid var(--border-main); border-radius: 1rem; padding: 0.5rem; z-index: 100; display: none; }
        .dropdown-menu.active { display: block; }
        .dropdown-option { padding: 0.75rem 1rem; border-radius: 0.75rem; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); }
        .dropdown-option:hover { background: var(--bg-main-05); color: var(--text-main); }
    </style>
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Conteúdo Principal -->
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">
            <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[120px] pointer-events-none"></div>

            <!-- PREMIUM HEADER -->
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-16">
                <div id="headerTitleArea">
                    <div class="flex items-center gap-3 mb-2">
                        <span id="greeting-icon" class="text-brand-primary">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                        </span>
                        <h1 class="text-base font-bold uppercase tracking-widest">Gestão de <span class="text-brand-primary">Agendamentos</span></h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <p class="text-muted text-[10px] uppercase tracking-[0.3em] font-bold">Fluxo de Terapias e Atendimento</p>
                        <span class="w-[1px] h-3 bg-main/10"></span>
                        <p id="digital-clock" class="text-brand-primary/60 text-[10px] font-mono tracking-widest font-black uppercase">00:00:00</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4" id="headerActionArea">
                    <?php include __DIR__ . '/partials/header_actions.php'; ?>


                    <a href="agendamentos.php?view=grade" class="btn-minimal">
                        <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i> Ver Grade
                    </a>

                    <button onclick="App.novo()" class="btn-elite-primary" id="btnNovoHeader">
                        <i data-lucide="calendar-plus" class="w-3.5 h-3.5"></i> Novo Agendamento
                    </button>
                </div>
            </header>
            
            <!-- LISTAGEM -->
            <div id="viewListagem" class="space-y-8 max-w-7xl mx-auto">
                <!-- Filtros Elite -->
                <div class="glass-elite p-6 rounded-[2rem] grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-3">
                        <select id="filtroStatus" class="premium-input appearance-none">
                            <option value="">Status: Todos</option>
                            <option value="Pendente">Amarelo: Pendente</option>
                            <option value="Confirmado">Azul: Confirmado</option>
                            <option value="Concluido">Verde: Concluido</option>
                            <option value="Cancelado">Vermelho: Cancelado</option>
                        </select>
                    </div>
                    <div class="md:col-span-3"><input type="date" id="filtroDataInicio" class="premium-input"></div>
                    <div class="md:col-span-3"><input type="date" id="filtroDataFim" class="premium-input"></div>
                    <div class="md:col-span-3"><button onclick="carregarAgendamentos()" class="btn-elite-primary w-full !py-3">Filtrar Base</button></div>
                </div>

                <!-- Tabela Clean -->
                <div class="glass-elite rounded-[2.5rem] overflow-hidden shadow-2xl border border-main">
                    <div class="overflow-x-auto lg:overflow-visible">
                        <table class="w-full text-left border-collapse hidden md:table">
                            <thead class="bg-main/5 border-b border-main">
                                <tr class="text-[9px] uppercase font-black tracking-widest text-muted/30">
                                    <th class="px-8 py-6">Horário</th>
                                    <th class="px-8 py-6">Paciente</th>
                                    <th class="px-8 py-6">Serviço</th>
                                    <th class="px-8 py-6 text-center">Status</th>
                                    <th class="px-8 py-6 text-right">Ação</th>
                                </tr>
                            </thead>
                            <tbody id="agendamentosTbody" class="divide-y divide-main/5">
                                <tr><td colspan="5" class="p-16 text-center text-[10px] opacity-20 uppercase font-black tracking-widest">Sincronizando registros...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile Cards List (Responsive Shielding) -->
                    <div id="agendamentosMobile" class="md:hidden space-y-4 p-4">
                        <!-- Cards will be injected here -->
                        <div class="text-center p-8 opacity-20 text-[10px] uppercase font-black tracking-widest">Sincronizando registros...</div>
                    </div>
                </div>
            </div>

            <!-- FORMULÁRIO -->
            <div id="viewFormulario" class="hidden space-y-8 max-w-5xl mx-auto">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-5">
                        <button onclick="App.voltarParaLista()" class="w-10 h-10 glass-elite rounded-xl flex items-center justify-center text-muted hover:text-main transition-all">
                            <i data-lucide="chevron-left" class="w-5 h-5"></i>
                        </button>
                        <h1 class="text-sm font-black uppercase tracking-widest text-main" id="formTitle">Carregando...</h1>
                    </div>
                    <span id="f_display_id" class="text-[10px] font-black text-brand-primary tracking-widest opacity-40">#--</span>
                </div>

                <form id="formAgendamentoInline" class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-20">
                    <input type="hidden" name="id_agendamento" id="f_id_agendamento">
                    
                    <div class="lg:col-span-7 space-y-8">
                        <div class="glass-elite p-8 rounded-3xl space-y-6">
                            <h3 class="text-[10px] uppercase font-black text-muted/40 tracking-widest border-b border-main pb-4">Dados do Paciente</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div><label class="premium-label">CPF *</label><input type="text" name="cpf" id="f_cpf" placeholder="000.000.000-00" required class="premium-input font-bold"></div>
                                <div><label class="premium-label">Nome Completo *</label><input type="text" name="nome" id="f_nome" required class="premium-input"></div>
                                <div><label class="premium-label">WhatsApp *</label><input type="text" name="telefone" id="f_telefone" required class="premium-input"></div>
                                <div><label class="premium-label">E-mail</label><input type="email" name="email" id="f_email" class="premium-input"></div>
                            </div>
                        </div>

                        <div class="glass-elite p-8 rounded-3xl space-y-6">
                            <h3 class="text-[10px] uppercase font-black text-muted/40 tracking-widest border-b border-main pb-4">Endereço & Detalhes</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div><label class="premium-label">CEP</label><input type="text" name="cep" id="f_cep" class="premium-input"></div>
                                <div class="md:col-span-2"><label class="premium-label">Logradouro</label><input type="text" name="endereco" id="f_endereco" class="premium-input"></div>
                                <div><label class="premium-label">Número</label><input type="text" name="numero" id="f_numero" class="premium-input"></div>
                                <div><label class="premium-label">Bairro</label><input type="text" name="bairro" id="f_bairro" class="premium-input"></div>
                                <div><label class="premium-label">Cidade</label><input type="text" name="cidade" id="f_cidade" class="premium-input"></div>
                            </div>
                        </div>

                        <div class="glass-elite p-8 rounded-3xl space-y-6">
                            <h3 class="text-[10px] uppercase font-black text-muted/40 tracking-widest border-b border-main pb-4">Agenda Master</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                <div class="md:col-span-1"><label class="premium-label">Data *</label><input type="date" name="data" id="f_data" required class="premium-input"></div>
                                <div class="md:col-span-2">
                                    <label class="premium-label">Horários Disponíveis</label>
                                    <input type="hidden" name="hora" id="f_hora" required>
                                    <div class="horariosGrid grid grid-cols-4 gap-2"><div class="col-span-full py-4 text-center text-[10px] opacity-20 uppercase font-black">---</div></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-5 space-y-8">
                        <div class="glass-elite p-8 rounded-3xl space-y-8 sticky top-10">
                            <div><label class="premium-label">Serviço *</label><select name="id_tratamento" id="f_id_tratamento" required class="premium-input"><option value="">Aguarde...</option></select></div>
                            <div><label class="premium-label">Pagamento *</label><select name="forma_pagamento" id="f_forma_pagamento" required class="premium-input"><option value="">Aguarde...</option></select></div>
                            <div>
                                <label class="premium-label">Status Operacional</label>
                                <div class="custom-dropdown-container" id="status-dropdown">
                                    <div onclick="toggleStatusDropdown()" class="premium-input dropdown-trigger flex items-center justify-between cursor-pointer" id="dropdown-trigger-box"><span id="current-status-text" class="text-[11px] font-black uppercase text-brand-primary">Pendente</span><i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-30"></i></div>
                                    <div class="dropdown-menu" id="dropdown-options">
                                        <div class="dropdown-option" onclick="selectStatusOption('Pendente')">Pendente</div>
                                        <div class="dropdown-option" onclick="selectStatusOption('Confirmado')">Confirmado</div>
                                        <div class="dropdown-option" onclick="selectStatusOption('Concluido')">Concluido</div>
                                        <div class="dropdown-option" onclick="selectStatusOption('Cancelado')">Cancelado</div>
                                    </div>
                                </div>
                                <input type="hidden" name="status" id="f_status">
                            </div>
                            <div class="pt-4 space-y-3">
                                <button type="submit" id="btnSalvar" class="btn-elite-primary w-full py-4">Sincronizar Reserva</button>
                                <button type="button" onclick="App.voltarParaLista()" class="btn-minimal w-full py-2">Descartar Operação</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <div id="toast-container"></div>

    <script>
        lucide.createIcons();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        function toast(msj, type = 'success') {
            const id = 't-' + Date.now();
            $('#toast-container').append(`<div id="${id}" class="toast"><i data-lucide="${type === 'success' ? 'check' : 'alert-circle'}" class="w-4 h-4 ${type === 'success' ? 'text-brand-primary' : 'text-red-500'}"></i><span class="text-main">${msj}</span></div>`);
            lucide.createIcons();
            setTimeout(() => $(`#${id}`).addClass('show'), 50);
            setTimeout(() => { $(`#${id}`).removeClass('show'); setTimeout(() => $(`#${id}`).remove(), 500); }, 3000);
        }

        const App = {
            modoView: 'criar',
            init() { 
                this.updateClock(); 
                setInterval(() => this.updateClock(), 1000); 
                this.bindEvents(); 
                carregarAgendamentos(); 
                this.checkDeepLinking(); 
            },
            bindEvents() {
                $('#formAgendamentoInline').on('submit', (e) => this.salvar(e));
                $('input[name="data"]').on('change', function() { App.buscarDisponibilidadeData($(this).val()); });
                $(document).on('click', '.time-slot:not(.disabled)', function() { $('.time-slot').removeClass('selected'); $(this).addClass('selected'); $('input[name="hora"]').val($(this).data('hora')); });
                $('input[name="cpf"]').on('blur', function() {
                    const c = $(this).val().replace(/\D/g, '');
                    if(c.length === 11) {
                        $.get('../api/get_cliente.php', { cpf: c }, (res) => {
                            if(res.sucesso) { ['nome','telefone','email'].forEach(f => { if(res.dados[f]) $(`#f_${f}`).val(res.dados[f]); }); toast("Ficha encontrada"); }
                        });
                    }
                });
                $('input[name="cpf"]').on('input', function() { let v = $(this).val().replace(/\D/g, "").substring(0,11); v = v.replace(/(\d{3})(\d)/, "$1.$2").replace(/(\d{3})(\d)/, "$1.$2").replace(/(\d{3})(\d{1,2})$/, "$1-$2"); $(this).val(v); });
                $('input[name="telefone"]').on('input', function() { let v = $(this).val().replace(/\D/g, "").substring(0,11); v = v.replace(/^(\d{2})(\d)/g, "($1) $2").replace(/(\d)(\d{4})$/, "$1-$2"); $(this).val(v); });
            },
            updateClock() { 
                const n = new Date(); 
                $('#digital-clock').text(n.toLocaleTimeString('pt-BR')); 
            },
            exibirFormulario(t) { 
                $('#formTitle').html(t); 
                $('#viewListagem').hide(); 
                $('#viewFormulario').removeClass('hidden').show(); 
                
                // Reset de Scroll para garantir visibilidade do formulário
                window.scrollTo({ top: 0, behavior: 'smooth' });
                
                gsap.fromTo('#viewFormulario', { opacity: 0, y: 15 }, { opacity: 1, y: 0, duration: 0.4, ease: "power2.out" });
                $('#headerActionArea').hide();
                lucide.createIcons();
            },
            voltarParaLista() { 
                $('#viewFormulario').hide(); 
                $('#viewListagem').show(); 
                carregarAgendamentos(); 
                gsap.fromTo('#viewListagem', { opacity: 0, y: 15 }, { opacity: 1, y: 0, duration: 0.4, ease: "power2.out" });
                $('#headerActionArea').show();
            },
            async novo() {
                this.modoView = 'criar'; $('#formAgendamentoInline')[0].reset(); $('#f_id_agendamento').val(''); $('#f_display_id').text('#NOVO');
                this.exibirFormulario('Novo Agendamento');
                await Promise.all([this.carregarTratamentos(), this.carregarPagamentos()]);
                $('.horariosGrid').html('<div class="col-span-full py-4 text-center text-[9px] opacity-20 uppercase font-black">Escolha uma data</div>');
                lucide.createIcons();
            },
            async carregarTratamentos() {
                try {
                    const res = await $.ajax({ url: 'agendamentos.php', data: { acao: 'buscar_tratamentos' }, dataType: 'json' });
                    if (res.sucesso) {
                        let o = '<option value="">Selecione o Serviço...</option>';
                        res.dados.forEach(t => o += `<option value="${t.id}">${t.nome}</option>`);
                        $('#f_id_tratamento').html(o);
                    }
                } catch (e) { console.error("Erro Tratamentos:", e); }
            },
            async carregarPagamentos() {
                try {
                    const res = await $.ajax({ url: 'agendamentos.php', data: { acao: 'buscar_pagamentos' }, dataType: 'json' });
                    if (res.sucesso) {
                        let o = '<option value="">Forma de Pagamento...</option>';
                        res.dados.forEach(p => o += `<option value="${p.nome}">${p.nome}</option>`);
                        $('#f_forma_pagamento').html(o);
                    }
                } catch (e) { console.error("Erro Pagamentos:", e); }
            },
            async editar(id) {
                try {
                    this.modoView = 'editar';
                    $('#f_display_id').text('#' + id);
                    this.exibirFormulario('Editar Agendamento');
                    
                    // Garante que os catálogos estão carregados (com resiliência)
                    try {
                        await Promise.all([this.carregarTratamentos(), this.carregarPagamentos()]);
                    } catch (err) {
                        console.warn("Falha parcial no carregamento de catálogos:", err);
                    }
                    
                    const res = await $.ajax({ url: 'agendamentos.php', data: { acao: 'buscar_por_id', id: id }, dataType: 'json' });
                    if(res.sucesso) {
                        const d = res.dados;
                        $('#f_id_agendamento').val(d.id);
                        
                        // Seta os dropdowns com resiliência
                        // 1. Tratamento (Tenta por ID, senão por Nome se existir na lista)
                        let targetTratId = d.id_tratamento;
                        if (!$(`#f_id_tratamento option[value="${targetTratId}"]`).length && d.nome_servico) {
                            $(`#f_id_tratamento option`).each(function() {
                                if ($(this).text().trim() === d.nome_servico.trim()) {
                                    targetTratId = $(this).val();
                                }
                            });
                        }
                        $('#f_id_tratamento').val(targetTratId);

                        // 2. Pagamento (Case-insensitive matching)
                        let targetPag = d.forma_pagamento;
                        $(`#f_forma_pagamento option`).each(function() {
                            if ($(this).val().toUpperCase() === String(d.forma_pagamento).toUpperCase()) {
                                targetPag = $(this).val();
                            }
                        });
                        $('#f_forma_pagamento').val(targetPag);
                        
                        // Status Customizado
                        const sVal = d.status === 'Concluído' ? 'Concluido' : d.status;
                        $('#f_status').val(sVal); 
                        $('#current-status-text').text(sVal);
                        
                        // Campos de Texto
                        const flds = ['cpf','nome','telefone','email','data','cep','endereco','numero','bairro','cidade'];
                        flds.forEach(f => { if(d[f]) $(`#f_${f}`).val(d[f]); });
                        
                        // Agenda
                        this.buscarDisponibilidadeData(d.data, d.hora.substring(0, 5), true);
                        
                        // Reforço visual de ícones
                        setTimeout(() => lucide.createIcons(), 100);
                    }
                } catch (e) { 
                    console.error("Erro Editar:", e);
                    toast('Erro ao buscar dados do servidor', 'error'); 
                }
            },
            async salvar(e) {
                e.preventDefault(); if (!$('#f_hora').val()) { toast('Escolha a hora', 'error'); return; }
                const b = $('#btnSalvar'), o = b.html(); b.prop('disabled', true).html('Sincronizando...');
                const f = $('#formAgendamentoInline').serializeArray();
                f.push({name: "acao", value: this.modoView}, {name: "token_csrf", value: csrfToken});
                try { const r = await $.post('agendamentos.php', f); if(r.sucesso) { toast('Salvo!'); this.voltarParaLista(); } else toast(r.erro || r.mensagem, 'error'); } 
                finally { b.prop('disabled', false).html(o); }
            },
            buscarDisponibilidadeData(d, sel = null, isEdit = false) {
                const g = $('.horariosGrid'); g.html('<div class="col-span-full py-4 text-center opacity-20">...</div>');
                $.ajax({
                    url: 'agendamentos.php',
                    data: { acao: 'verificar_disponibilidade', data: d },
                    dataType: 'json',
                    success: (res) => {
                        if(res.sucesso) {
                            let s = res.dados;
                            if(isEdit && sel && !s.find(x => x.hora === sel)) s.unshift({ hora: sel, disponivel: true });
                            if(!s.length) { g.html('<div class="col-span-full py-4 text-[9px] text-red-500 font-black text-center">Sem agenda</div>'); return; }
                            let h = ''; s.forEach(i => { let x = (sel === i.hora) ? 'selected' : ''; h += `<div class="time-slot ${i.disponivel || x ? '' : 'disabled'} ${x}" data-hora="${i.hora}">${i.hora}</div>`; });
                            g.html(h);
                        }
                    }
                });
            },
            checkDeepLinking() { const p = new URLSearchParams(window.location.search); if (p.get('action') === 'novo') this.novo(); if (p.get('id')) this.editar(parseInt(p.get('id'))); }
        };

        function carregarAgendamentos() {
            const s = $('#filtroStatus').val(), i = $('#filtroDataInicio').val(), f = $('#filtroDataFim').val();
            const $tbody = $('#agendamentosTbody'), $mobile = $('#agendamentosMobile');
            
            $tbody.html('<tr><td colspan="5" class="p-12 text-center opacity-20 text-[10px]">Sincronizando...</td></tr>');
            $mobile.html('<div class="text-center p-12 opacity-20 text-[10px]">Sincronizando...</div>');

            $.get('agendamentos.php', { acao: 'listar', status: s, data_inicio: i, data_fim: f }, function(res) {
                if (res.sucesso) {
                    let h = '', m = '';
                    if (!res.dados.length) {
                        h = '<tr><td colspan="5" class="p-12 text-center text-muted text-[10px]">Agenda Vazia</td></tr>';
                        m = '<div class="text-center p-12 text-muted text-[10px]">Agenda Vazia</div>';
                    } else {
                        res.dados.forEach(ag => {
                            const sVal = ag.status === 'Concluído' ? 'Concluido' : ag.status;
                            const sC = `status-${sVal.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "")}`;
                            
                            // Desktop Row
                            h += `<tr class="hover:bg-brand-primary/5 border-b border-main transition-all group">
                                <td class="px-8 py-5"><div class="text-main font-bold text-[11px]">${formatarData(ag.data)}</div><div class="text-[9px] text-muted font-bold mt-0.5">${ag.hora}</div></td>
                                <td class="px-8 py-5"><div class="font-bold text-[11px] text-main group-hover:text-brand-primary transition-colors">${ag.nome}</div><div class="text-[9px] text-muted font-bold mt-0.5">${ag.telefone}</div></td>
                                <td class="px-8 py-5 text-main/60 text-[10px] font-bold">${ag.nome_servico}</td>
                                <td class="px-8 py-5 text-center"><span class="status-badge ${sC}">${sVal}</span></td>
                                <td class="px-8 py-5 text-right"><div class="flex items-center justify-end gap-2"><button onclick="App.editar(${ag.id})" class="w-8 h-8 rounded-lg bg-main/5 flex items-center justify-center hover:bg-brand-primary hover:text-brand-deep border border-main transition-all"><i data-lucide="edit-2" class="w-3.5 h-3.5"></i></button><button onclick="deletarAgendamento(${ag.id})" class="w-8 h-8 rounded-lg bg-main/5 flex items-center justify-center hover:bg-red-500/20 hover:text-red-500 border border-main transition-all"><i data-lucide="trash" class="w-3.5 h-3.5"></i></button></div></td>
                            </tr>`;

                            // Mobile Card (S21/iPhone 12 Optimized)
                            m += `
                            <div class="glass-elite p-5 rounded-3xl border border-main relative overflow-hidden group active:scale-[0.98] transition-transform">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <div class="text-[9px] text-muted font-black uppercase tracking-widest mb-1">${formatarData(ag.data)} • ${ag.hora}</div>
                                        <h4 class="font-bold text-sm text-main">${ag.nome}</h4>
                                    </div>
                                    <span class="status-badge ${sC} !text-[8px]">${sVal}</span>
                                </div>
                                <div class="flex items-center gap-3 mb-6 p-3 bg-main/5 rounded-2xl border border-main">
                                    <div class="w-8 h-8 rounded-xl bg-brand-primary/10 flex items-center justify-center text-brand-primary shrink-0">
                                        <i data-lucide="scissors" class="w-4 h-4"></i>
                                    </div>
                                    <div class="text-[10px] font-bold text-main/70 uppercase tracking-wider truncate">${ag.nome_servico}</div>
                                </div>
                                <div class="flex gap-2">
                                    <button onclick="App.editar(${ag.id})" class="flex-1 py-3 rounded-2xl bg-brand-primary/10 text-brand-primary border border-brand-primary/20 text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2">
                                        <i data-lucide="edit-2" class="w-3 h-3"></i> Detalhes
                                    </button>
                                    <a href="tel:${ag.telefone}" class="w-12 h-12 rounded-2xl bg-main/5 border border-main flex items-center justify-center text-muted hover:text-brand-primary transition-colors">
                                        <i data-lucide="phone" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </div>`;
                        });
                    }
                    $tbody.html(h); 
                    $mobile.html(m);
                    lucide.createIcons();
                }
            }, 'json');
        }

        function toggleStatusDropdown() { $('#dropdown-options').toggle(); }
        function selectStatusOption(v) { $('#f_status').val(v); $('#current-status-text').text(v); $('#dropdown-options').hide(); toast(`Status: ${v}`); }
        function deletarAgendamento(id) { if(confirm("Excluir?")) $.post('agendamentos.php', { acao: 'deletar', id: id, token_csrf: csrfToken }, function(res) { if (res.sucesso) { toast('Removido'); carregarAgendamentos(); } }, 'json'); }
        function formatarData(d) { if(!d) return '---'; const [y, m, d_] = d.split('-'); return `${d_}/${m}/${y}`; }
        $(document).ready(() => App.init());
    </script>
</body>
</html>
