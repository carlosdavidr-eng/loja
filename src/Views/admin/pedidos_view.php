<?php
header('Content-Type: text/html; charset=UTF-8');
?>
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
    <title>Gestão Pro - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/dashboard-tailwind.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/themes.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script>window.BASE_URL = '<?php echo BASE_URL; ?>';</script>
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
    
    <style>
        :root {
            --brand-primary: #D4AF37;
            --brand-deep: #022c22;
        }
        
        .glass-elite { background: var(--bg-glass); backdrop-filter: blur(12px); border: 1px solid var(--border-main); }
        
        .premium-input { background: var(--bg-main) !important; border: 1px solid var(--border-main) !important; border-radius: 1.25rem !important; padding: 1.25rem 1.5rem !important; color: var(--text-main) !important; font-size: 13px !important; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important; outline: none !important; width: 100%; }
        .premium-input:focus { border-color: var(--brand-primary) !important; box-shadow: 0 0 20px rgba(16,185,129,0.15) !important; background: var(--bg-card) !important; }
        .premium-input option { background: var(--bg-main) !important; color: var(--text-main) !important; }
        
        .premium-label { font-size: 10px; text-transform: uppercase; font-weight: 900; letter-spacing: 0.25em; color: var(--brand-primary); margin-left: 0.5rem; margin-bottom: 0.75rem; display: block; }
        
        .btn-elite-primary { background: linear-gradient(135deg, #D4AF37 0%, #059669 100%); color: #022c22; font-weight: 900; text-transform: uppercase; letter-spacing: 0.25em; font-size: 11px; padding: 1.5rem 3rem; border-radius: 9999px; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 10px 30px rgba(16,185,129,0.3); border: 1px solid var(--border-main); }
        .btn-elite-primary:hover { transform: scale(1.05) translateY(-2px); box-shadow: 0 15px 40px rgba(16,185,129,0.5); filter: brightness(1.1); }
        
        .btn-elite-secondary { color: var(--text-muted); font-weight: 800; text-transform: uppercase; letter-spacing: 0.2em; font-size: 10px; padding: 1rem 2rem; transition: all 0.3s; border-bottom: 2px solid transparent; }
        .btn-elite-secondary:hover { color: var(--text-main); border-bottom-color: var(--brand-primary); }

        /* Status Colors Elite */
        .status-pendente { background: rgba(234, 179, 8, 0.1) !important; color: #eab308 !important; border: 1px solid rgba(234, 179, 8, 0.2) !important; }
        .status-pago { background: rgba(212, 175, 55, 0.1) !important; color: #D4AF37 !important; border: 1px solid rgba(212, 175, 55, 0.2) !important; }
        .status-enviado { background: rgba(59, 130, 246, 0.1) !important; color: #3b82f6 !important; border: 1px solid rgba(59, 130, 246, 0.2) !important; }
        .status-concluido { background: rgba(168, 85, 247, 0.1) !important; color: #a855f7 !important; border: 1px solid rgba(168, 85, 247, 0.2) !important; }
        .status-cancelado { background: rgba(239, 68, 68, 0.1) !important; color: #ef4444 !important; border: 1px solid rgba(239, 68, 68, 0.2) !important; }
        
        .status-badge { padding: 4px 12px; border-radius: 9999px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; font-size: 8px; }
        
        .custom-dropdown-container { position: relative; }
        .dropdown-trigger { display: flex; items-center justify-between; cursor: pointer; }
        .dropdown-menu { position: absolute; top: 110%; left: 0; right: 0; background: var(--bg-subtle); border: 1px solid var(--border-main); border-radius: 1.5rem; padding: 1rem; z-index: 100; opacity: 0; transform: translateY(10px); pointer-events: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
        .dropdown-menu.active { opacity: 1; transform: translateY(0); pointer-events: all; }
        .dropdown-option { padding: 1rem 1.5rem; border-radius: 1rem; cursor: pointer; transition: all 0.2s; display: flex; items-center gap-4; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: var(--text-muted); }
        .dropdown-option:hover { background: var(--bg-main-05); color: var(--text-main); }

        /* Toast Elite System - Blindado contra deslocamento */
        #toast-container { position: fixed !important; top: 2rem !important; right: 2rem !important; z-index: 99999 !important; display: flex !important; flex-direction: column !important; gap: 1rem !important; pointer-events: none !important; width: auto !important; height: auto !important; }
        .toast { pointer-events: all !important; min-width: 320px; padding: 1.25rem 2rem; border-radius: 1.5rem; background: var(--bg-glass); backdrop-filter: blur(16px); border: 1px solid var(--brand-primary); color: var(--text-main); font-size: 11px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.15em; display: flex; align-items: center; gap: 1.25rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); transform: translateX(120%); transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1); opacity: 0; }
        .toast.show { transform: translateX(0); opacity: 1; }
        .toast.error { border-color: rgba(239, 68, 68, 0.5); background: rgba(69, 10, 10, 0.95); }
        .toast i { shrink-0; }
    </style>
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php include __DIR__ . '/partials/sidebar.php'; ?>
 
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">
        <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-brand-primary opacity-5 blur-[150px] rounded-full pointer-events-none"></div>

        <!-- ======================= -->
        <!-- VIEW 1: LISTAGEM        -->
        <!-- ======================= -->
        <section id="viewListagem" class="space-y-12 max-w-7xl mx-auto animate-in">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
                <div>
                    <h1 class="text-base font-bold uppercase tracking-widest  text-main mb-2">Gestão de <span class="text-brand-primary">Pedidos</span></h1>
                    <p class="text-[10px] font-black uppercase tracking-[0.5em] text-muted">Fluxo de Vendas e E-commerce</p>
                </div>
                <div class="flex items-center gap-4">
                    <?php include __DIR__ . '/partials/header_actions.php'; ?>
                    <div class="glass-elite px-6 py-3 rounded-2xl flex items-center gap-4">
                        <div class="w-2 h-2 rounded-full bg-brand-primary animate-ping"></div>
                        <span id="total-contagem" class="text-[10px] font-black uppercase text-muted tracking-widest">Sincronizando...</span>
                    </div>
                </div>
            </div>

            <!-- Filtros Pro -->
            <div class="glass-elite p-8 rounded-4xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-6 items-center">
                <div class="relative group">
                    <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted opacity-20"></i>
                    <input type="text" id="filtroTermo" placeholder="Buscar por Nome, ID ou CPF..." class="w-full bg-main-05 border border-main pl-16 pr-6 py-4 rounded-2xl text-xs focus:border-brand-primary transition-all outline-none text-main font-bold">
                </div>
                <div class="lg:col-span-3">
                    <select id="filtroStatus" class="w-full bg-main/5 border border-main px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] text-main outline-none cursor-pointer hover:bg-main/10 hover:border-brand-primary/50 transition-all appearance-none">
                        <option value="" class="bg-main">Status Geral</option>
                        <option value="Pendente" class="bg-main">🟡 Pendentes</option>
                        <option value="Pago" class="bg-main">🟢 Pagos</option>
                        <option value="Enviado" class="bg-main">🔵 Enviados</option>
                        <option value="Concluido" class="bg-main">🟣 Concluidos</option>
                        <option value="Cancelado" class="bg-main">🔴 Cancelados</option>
                    </select>
                </div>
                <div class="lg:col-span-4 flex justify-end">
                    <button onclick="carregarPedidos()" class="bg-brand-primary text-brand-deep px-10 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:scale-105 transition-all shadow-lg shadow-brand-primary/20">Filtrar Base</button>
                </div>
            </div>

            <div class="glass-elite rounded-4xl overflow-hidden shadow-2xl border border-main">
                <div class="overflow-x-auto lg:overflow-visible">
                    <table class="w-full text-left hidden md:table">
                        <thead class="bg-main/5 border-b border-main">
                            <tr class="text-[9px] uppercase font-black tracking-widest text-muted">
                                <th class="px-8 py-6">Ordem</th>
                                <th class="px-8 py-6">Cliente</th>
                                <th class="px-8 py-6">Processamento</th>
                                <th class="px-8 py-6">Transação</th>
                                <th class="px-8 py-6">Status</th>
                                <th class="px-8 py-6 text-right">Ação</th>
                            </tr>
                        </thead>
                        <tbody id="tabela-pedidos" class="divide-y divide-main/5">
                            <!-- JS AJAX -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Mobile List (Responsive Shielding) -->
                <div id="lista-pedidos-mobile" class="md:hidden space-y-4 p-4">
                    <!-- Cards injetados via JS -->
                </div>
                <div id="loading-state" class="py-24 flex flex-col items-center justify-center gap-4 text-muted/10 text-xs">
                    <div class="w-10 h-10 border-4 border-current border-t-transparent rounded-full animate-spin"></div>
                    Buscando transações...
                </div>
            </div>
        </section>

        <!-- ======================= -->
        <!-- VIEW 2: DETALHES ELITE  -->
        <!-- ======================= -->
        <section id="viewDetalhes" class="hidden space-y-12 max-w-7xl mx-auto">
            <header class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-12">
                <div class="flex items-center gap-8">
                    <button onclick="voltarParaLista()" class="w-16 h-16 glass-elite rounded-2xl flex items-center justify-center text-muted hover:bg-brand-primary hover:text-brand-deep transition-all group">
                        <i data-lucide="arrow-left" class="w-6 h-6 transition-transform group-hover:-translate-x-1"></i>
                    </button>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-4">
                            <h1 class="text-base font-black uppercase tracking-widest text-main mb-1" id="m-titulo">Pedido #---</h1>
                            <span id="f_display_id" class="px-3 py-1 bg-main/5 border border-main rounded-full text-[9px] font-black text-brand-primary tracking-widest">REF: #--</span>
                        </div>
                        <p id="m-data-header" class="text-[10px] uppercase font-black tracking-[0.3em] text-brand-primary/60">Sincronizando fluxo logístico...</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <button onclick="window.print()" class="btn-elite-secondary flex items-center gap-3">
                        <i data-lucide="printer" class="w-4 h-4"></i> Imprimir Guia
                    </button>
                </div>
            </header>

            <form id="formPedido" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <input type="hidden" name="id" id="m-input-id">
                <input type="hidden" name="acao" value="editar">

                <!-- Left Column: User & Shipping -->
                <div class="lg:col-span-8 space-y-10">
                    
                    <!-- Dados Pessoais -->
                    <div class="glass-elite p-10 rounded-4xl relative overflow-hidden">
                        <div class="flex items-center gap-5 mb-10">
                            <div class="w-12 h-12 rounded-2xl bg-brand-primary/10 flex items-center justify-center text-brand-primary">
                                <i data-lucide="user" class="w-6 h-6"></i>
                            </div>
                            <h3 class="text-xl  text-main">Identificação do Cliente</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="md:col-span-2">
                                <label class="premium-label">Nome Completo</label>
                                <input type="text" name="nome" id="m-nome" class="premium-input">
                            </div>
                            <div>
                                <label class="premium-label">CPF (ID Único)</label>
                                <input type="text" name="cpf" id="m-cpf" class="premium-input text-brand-primary" maxlength="14" oninput="maskCPF(this)">
                            </div>
                            <div>
                                <label class="premium-label">WhatsApp de Contato</label>
                                <input type="text" name="telefone" id="m-telefone" class="premium-input" maxlength="15" oninput="maskPhone(this)">
                            </div>
                            <div class="md:col-span-2">
                                <label class="premium-label">E-mail</label>
                                <input type="email" name="email" id="m-email" class="premium-input">
                            </div>
                        </div>
                    </div>

                    <!-- Dados Logísticos -->
                    <div class="glass-elite p-10 rounded-4xl">
                        <div class="flex items-center gap-4 mb-8">
                            <i data-lucide="truck" class="w-6 h-6 text-brand-primary"></i>
                            <h3 class="text-xl text-main">Logística de Entrega</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-6 gap-6">
                            <!-- Linha 1: CEP e Bairro -->
                            <div class="md:col-span-2 lg:col-span-2">
                                <label class="premium-label">CEP</label>
                                <input type="text" name="cep" id="m-cep" class="premium-input" maxlength="9" oninput="maskCEP(this)" onblur="buscarEndereco(this.value)">
                            </div>
                            <div class="md:col-span-2 lg:col-span-4">
                                <label class="premium-label">Bairro</label>
                                <input type="text" name="bairro" id="m-bairro" class="premium-input">
                            </div>

                            <!-- Linha 2: Endereço e Número -->
                            <div class="md:col-span-3 lg:col-span-4">
                                <label class="premium-label">Rua / Logradouro</label>
                                <input type="text" name="endereco" id="m-endereco" class="premium-input">
                            </div>
                            <div class="md:col-span-1 lg:col-span-2">
                                <label class="premium-label">Número</label>
                                <input type="text" name="numero" id="m-numero" class="premium-input">
                            </div>

                            <!-- Linha 3: Complemento, Cidade e UF -->
                            <div class="md:col-span-2 lg:col-span-2">
                                <label class="premium-label">Comp.</label>
                                <input type="text" name="complemento" id="m-complemento" class="premium-input">
                            </div>
                            <div class="md:col-span-2 lg:col-span-3">
                                <label class="premium-label">Cidade</label>
                                <input type="text" name="cidade" id="m-cidade" class="premium-input">
                            </div>
                            <div class="md:col-span-2 lg:col-span-1">
                                <label class="premium-label">UF</label>
                                <input type="text" name="estado" id="m-estado" class="premium-input text-center uppercase" maxlength="2">
                            </div>
                        </div>
                    </div>

                    <!-- Forma de Pagamento Admin -->
                    <div class="glass-elite p-10 rounded-4xl">
                        <div class="flex items-center gap-4 mb-8">
                            <i data-lucide="credit-card" class="w-6 h-6 text-brand-primary"></i>
                            <h3 class="text-xl text-main">Forma de Pagamento</h3>
                        </div>
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="premium-label">Selecione o Método de Pagamento</label>
                                <select name="forma_pagamento" id="m-forma-pagamento" class="premium-input bg-main-05 cursor-pointer">
                                    <option value="">Carregando métodos...</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Summary & Actions -->
                <div class="lg:col-span-4 space-y-10">
                    
                    <!-- Resumo do Pedido -->
                    <div class="lg:col-span-12 glass-elite p-12 rounded-[3rem] border border-main">
                        <h3 class="text-lg  text-main mb-8">Itens Comprados</h3>
                        
                        <div class="flex-1 space-y-4 pr-2 overflow-y-auto max-h-[350px]" id="m-itens-list">
                            <!-- JS AJAX -->
                        </div>

                        <div class="mt-8 pt-6 border-t border-main space-y-4">
                            <div class="flex justify-between items-center text-[10px] uppercase font-black text-muted tracking-widest">
                                <span>Total a Receber</span>
                                <span class="bg-brand-primary/10 px-3 py-1 rounded-full text-brand-primary" id="m-metodo-pag">PIX</span>
                            </div>
                            <div class="text-base font-bold uppercase tracking-widest font-bold text-brand-primary tracking-tighter" id="m-total">R$ 0,00</div>
                        </div>
                    </div>

                    <!-- Ações Transacionais -->
                    <div class="glass-elite p-8 rounded-4xl space-y-8 border-brand-primary/20">
                        <div>
                            <label class="premium-label text-brand-primary">Status Operacional</label>
                            <div class="custom-dropdown-container" id="status-dropdown">
                                <!-- Gatilho (Trigger) -->
                                <div onclick="toggleStatusDropdown()" class="premium-input dropdown-trigger !bg-brand-primary/5 border-brand-primary/20" id="dropdown-trigger-box">
                                    <span id="current-status-text" class="text-[10px] font-black uppercase tracking-widest">Pendente</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-muted"></i>
                                </div>
                                
                                <!-- Menu de Opções -->
                                <div class="dropdown-menu" id="dropdown-options">
                                    <div class="dropdown-option" onclick="selectStatusOption('Pendente')">
                                        <div class="w-2 h-2 rounded-full bg-yellow-500 shadow-[0_0_10px_rgba(234,179,8,0.5)]"></div>
                                        Pendente
                                    </div>
                                    <div class="dropdown-option" onclick="selectStatusOption('Pago')">
                                        <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                                        Pago
                                    </div>
                                    <div class="dropdown-option" onclick="selectStatusOption('Enviado')">
                                        <div class="w-2 h-2 rounded-full bg-blue-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]"></div>
                                        Enviado
                                    </div>
                                    <div class="dropdown-option" onclick="selectStatusOption('Concluido')">
                                        <div class="w-2 h-2 rounded-full bg-purple-500 shadow-[0_0_10px_rgba(139,92,246,0.5)]"></div>
                                        Concluido
                                    </div>
                                    <div class="dropdown-option" onclick="selectStatusOption('Cancelado')">
                                        <div class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_10px_rgba(239,68,68,0.5)]"></div>
                                        Cancelado
                                    </div>
                                </div>
                            </div>
                            <!-- Input Oculto para o Form se necessário -->
                            <input type="hidden" name="status" id="m-status-hidden">
                        </div>
                        <button type="button" onclick="salvarAlteracoes()" class="btn-elite-primary w-full flex items-center justify-center gap-6">
                            <i data-lucide="check-circle" class="w-6 h-6"></i>
                            Sincronizar Ficha
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </div>

    <script>
        lucide.createIcons();

        // Máscaras Seniores
        function maskCPF(i) {
            let v = i.value.replace(/\D/g, '').substring(0, 11);
            v = v.replace(/(\d{3})(\d)/, '$1.$2'); v = v.replace(/(\d{3})(\d)/, '$1.$2'); v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            i.value = v;
        }
        function maskPhone(i) {
            let v = i.value.replace(/\D/g, '').substring(0, 11);
            v = v.replace(/^(\d{2})(\d)/g, '($1) $2'); v = v.replace(/(\d)(\d{4})$/, '$1-$2');
            i.value = v;
        }
        function maskCEP(i) {
            let v = i.value.replace(/\D/g, '').substring(0, 8);
            v = v.replace(/(\d{5})(\d)/, '$1-$2');
            i.value = v;
        }

        function buscarEndereco(cep) {
            const val = cep.replace(/\D/g, '');
            if (val.length === 8) {
                toast("Buscando endereço...");
                $.get(`https://viacep.com.br/ws/${val}/json/`, (data) => {
                    if (!data.erro) {
                        $('#m-endereco').val(data.logradouro);
                        $('#m-bairro').val(data.bairro);
                        $('#m-cidade').val(data.localidade);
                        $('#m-estado').val(data.uf);
                        toast("Endereço localizado");
                    }
                });
            }
        }

        // Sistema de Notificações Toast Elite
        function toast(msj, type = 'success') {
            const container = $('#toast-container');
            const id = 't-' + Date.now();
            const icon = type === 'success' ? 'check-circle' : 'alert-circle';
            
            container.append(`
                <div id="${id}" class="toast ${type === 'success' ? '' : 'error'}">
                    <i data-lucide="${icon}" class="w-5 h-5 ${type === 'success' ? 'text-brand-primary' : 'text-red-500'}"></i>
                    <span>${msj}</span>
                </div>
            `);
            
            lucide.createIcons();
            setTimeout(() => $(`#${id}`).addClass('show'), 100);
            
            setTimeout(() => {
                $(`#${id}`).removeClass('show');
                setTimeout(() => $(`#${id}`).remove(), 600);
            }, 4000);
        }

        function carregarPedidos() {
            $('#loading-state').show();
            const $tbody = $('#tabela-pedidos'), $mobile = $('#lista-pedidos-mobile');
            $tbody.empty(); $mobile.empty();

            $.post('pedidos.php', {
                acao: 'listar',
                token_csrf: '<?php echo $_SESSION['token_csrf']; ?>',
                status: $('#filtroStatus').val(),
                termo: $('#filtroTermo').val()
            }, (res) => {
                $('#loading-state').hide();
                if(res.sucesso) {
                    $('#total-contagem').text(`${res.dados.length} Transações`);
                    let h = '', m = '';
                    
                    if (!res.dados.length) {
                        h = '<tr><td colspan="6" class="p-12 text-center text-muted text-[10px]">Nenhum pedido encontrado</td></tr>';
                        m = '<div class="text-center p-12 text-muted text-[10px]">Nenhum pedido encontrado</div>';
                    } else {
                        res.dados.forEach(p => {
                            const statusRaw = p.status || 'Pendente';
                            const sClass = `status-${statusRaw.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "")}`;
                            const dt = p.criado_em ? new Date(p.criado_em.replace(' ', 'T')).toLocaleDateString('pt-BR') : '---';
                            const valor = parseFloat(p.total).toLocaleString('pt-BR', {minimumFractionDigits: 2});

                            // Desktop
                            h += `
                            <tr class="hover:bg-brand-primary/5 transition-colors group border-b border-main">
                                <td class="px-8 py-6 text-[10px] text-muted font-bold">#${p.id}</td>
                                <td class="px-8 py-6">
                                    <div class="font-bold text-[10px] text-main group-hover:text-brand-primary transition-colors">${p.cliente_nome}</div>
                                    <div class="text-[8px] uppercase font-black text-muted tracking-widest mt-0.5">${p.cliente_cpf || 'CPF Não Inf.'}</div>
                                </td>
                                <td class="px-8 py-6 text-[9px] font-bold text-muted uppercase">${dt}</td>
                                <td class="px-8 py-6 font-black text-[11px] text-brand-primary tracking-widest">R$ ${valor}</td>
                                <td class="px-8 py-6"><span class="status-badge ${sClass} !text-[8px] !px-2 !py-0.5">${p.status}</span></td>
                                <td class="px-8 py-6 text-right">
                                    <button onclick="abrirFichaPedido(${p.id})" class="w-8 h-8 rounded-lg bg-main/5 border border-main inline-flex items-center justify-center hover:bg-brand-primary hover:text-brand-deep transition-all group/btn"><i data-lucide="edit-3" class="w-3.5 h-3.5"></i></button>
                                </td>
                            </tr>`;

                            // Mobile
                            m += `
                            <div class="glass-elite p-5 rounded-3xl border border-main relative overflow-hidden group active:scale-[0.98] transition-transform">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <div class="text-[9px] text-muted font-black uppercase tracking-widest mb-1">#${p.id} • ${dt}</div>
                                        <h4 class="font-bold text-sm text-main">${p.cliente_nome}</h4>
                                    </div>
                                    <span class="status-badge ${sClass} !text-[8px]">${p.status}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-main/5 rounded-2xl border border-main mb-6">
                                    <span class="text-[9px] text-muted uppercase font-black tracking-widest">Total do Pedido</span>
                                    <span class="text-brand-primary font-black text-xs">R$ ${valor}</span>
                                </div>
                                <button onclick="abrirFichaPedido(${p.id})" class="w-full py-4 rounded-2xl bg-brand-primary/10 text-brand-primary border border-brand-primary/20 text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2">
                                    <i data-lucide="eye" class="w-4 h-4"></i> Ver Detalhes
                                </button>
                            </div>`;
                        });
                    }
                    $tbody.html(h);
                    $mobile.html(m);
                    lucide.createIcons();
                }
            }, 'json');
        }

        function carregarPagamentos(callback = null) {
            $.post('pedidos.php', { 
                acao: 'buscar_pagamentos',
                token_csrf: '<?php echo $_SESSION['token_csrf']; ?>'
            }, function(res) {
                if(res.sucesso) {
                    let opts = '<option value="">Selecione o Método...</option>';
                    res.dados.forEach(p => {
                        opts += `<option value="${p.nome}">${p.nome}</option>`;
                    });
                    $('#m-forma-pagamento').html(opts);
                    if (callback) callback();
                }
            }, 'json');
        }

        function abrirFichaPedido(id) {
            $.post('pedidos.php', { 
                acao: 'buscar_por_id', 
                id: id,
                token_csrf: '<?php echo $_SESSION['token_csrf']; ?>'
            }, (res) => {
                if(res.sucesso) {
                    const p = res.dados;
                    $('#m-titulo').text(`Pedido #${p.id}`);
                    $('#f_display_id').text(`REF: #${p.id}`);
                    $('#m-data-header').text(`Processado em ${p.criado_em} via ${p.forma_pagamento}`);
                    $('#m-input-id').val(p.id);
                    $('#m-nome').val(p.cliente_nome); $('#m-telefone').val(p.cliente_telefone); $('#m-cpf').val(p.cliente_cpf); $('#m-email').val(p.cliente_email);
                    $('#m-endereco').val(p.cliente_endereco); 
                    $('#m-numero').val(p.cliente_numero); 
                    $('#m-complemento').val(p.cliente_complemento);
                    $('#m-bairro').val(p.cliente_bairro); $('#m-cidade').val(p.cliente_cidade); $('#m-estado').val(p.cliente_estado); $('#m-cep').val(p.cliente_cep);
                    
                    carregarPagamentos(() => {
                        $('#m-forma-pagamento').val(p.forma_pagamento);
                    });

                    // Aplicar máscaras
                    maskCPF(document.getElementById('m-cpf'));
                    maskPhone(document.getElementById('m-telefone'));
                    maskCEP(document.getElementById('m-cep'));

                    $('#m-total').text(`R$ ${parseFloat(p.total).toLocaleString('pt-BR', {minimumFractionDigits: 2})}`);
                    $('#m-metodo-pag').text(p.forma_pagamento);
                    
                    // Sincronizar Dropdown Customizado
                    $('#m-status-hidden').val(p.status);
                    $('#current-status-text').text(p.status);
                    applyStatusColor($('#dropdown-trigger-box'), p.status);

                    const itemsDiv = $('#m-itens-list').empty();
                    p.itens.forEach(it => {
                        // Resiliência de Path: Garante que a imagem use a BASE_URL correta ou o caminho absoluto da raiz
                        let imgRaw = it.produto_imagem || '';
                        let imgUrl = null;
                        
                        if (imgRaw) {
                            // Se já tiver http, usa direto. Senão, concatena com a BASE_URL do sistema
                            imgUrl = imgRaw.startsWith('http') ? imgRaw : (window.BASE_URL + imgRaw);
                        }
                        
                        const name = it.produto_nome || `Produto #${it.produto_id}`;
                        const hasImage = imgUrl !== null && imgRaw !== '';
                        const fallbackClass = !hasImage ? 'bg-brand-primary/10 flex items-center justify-center' : '';
                        
                        itemsDiv.append(`
                            <div class="glass-elite !bg-main/5 p-4 rounded-3xl flex items-center gap-4 group hover:border-brand-primary/20 transition-all">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden border border-main shrink-0 ${fallbackClass}">
                                    ${hasImage ? 
                                        `<img src="${imgUrl}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='../public/img/placeholder.png';">` : 
                                        `<i data-lucide="archive" class="w-6 h-6 text-brand-primary/40"></i>`
                                    }
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-bold text-main truncate">${name}</h4>
                                    <p class="text-[9px] uppercase font-black text-muted tracking-widest mt-1">${it.quantidade}x | R$ ${parseFloat(it.preco_unitario).toFixed(2)}</p>
                                </div>
                            </div>
                        `);
                    });
                    lucide.createIcons();

                    gsap.to('#viewListagem', { opacity: 0, scale: 0.98, duration: 0.3, onComplete: () => {
                        $('#viewListagem').addClass('hidden');
                        $('#viewDetalhes').removeClass('hidden').css({opacity: 0, scale: 1.02});
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                        gsap.to('#viewDetalhes', { opacity: 1, scale: 1, duration: 0.4 });
                    }});
                }
            }, 'json');
        }

        function voltarParaLista() {
            gsap.to('#viewDetalhes', { opacity: 0, scale: 1.02, duration: 0.3, onComplete: () => {
                $('#viewDetalhes').addClass('hidden');
                $('#viewListagem').removeClass('hidden').css({opacity: 0, scale: 0.98});
                gsap.to('#viewListagem', { opacity: 1, scale: 1, duration: 0.4 });
                carregarPedidos();
            }});
        }

        function salvarAlteracoes() {
            const formData = $('#formPedido').serialize() + '&token_csrf=<?php echo $_SESSION['token_csrf']; ?>';
            $.post('pedidos.php', formData, (res) => {
                if(res.sucesso) { 
                    toast("Sincronização concluída"); 
                    voltarParaLista(); 
                } else { 
                    // Mostra o erro real (ex: CPF não encontrado)
                    let msg = (res.erro || res.mensagem || "Falha ao gravar dados").toString();
                    
                    // Tradução Inteligente de Erros de Banco (Case Insensitive)
                    if (msg.toLowerCase().includes('foreign key constraint fails')) {
                        msg = "Erro de Sincronização: O CPF informado não foi encontrado na base de clientes. Cadastre o cliente primeiro ou corrija o CPF.";
                    }
                    
                    toast(msg, "error"); 
                }
            }, 'json');
        }

        function updateStatus(val) {
            const id = $('#m-input-id').val();
            if(!id) return;
            
            // Feedback Visual e Sincronização de Estado
            applyStatusColor($('#dropdown-trigger-box'), val);
            $('#current-status-text').text(val);
            $('#m-status-hidden').val(val); // Sincroniza com o formulário principal

            $.post('pedidos.php', { 
                acao: 'atualizar_status', 
                id: id, 
                status: val,
                token_csrf: '<?php echo $_SESSION['token_csrf']; ?>'
            }, (res) => {
                if (res.sucesso) toast(`Status alterado para ${val}`);
            }, 'json');
        }

        // Lógica de Dropdown Customizado (Bye Bye Select Nativo Branco)
        function toggleStatusDropdown() {
            const menu = $('#dropdown-options');
            if (menu.hasClass('active')) {
                menu.removeClass('active');
            } else {
                menu.addClass('active');
                // Fecha ao clicar fora
                $(document).one('click', function(e) {
                    if(!$(e.target).closest('#status-dropdown').length) {
                        menu.removeClass('active');
                    }
                });
            }
        }

        function selectStatusOption(val) {
            updateStatus(val);
            $('#dropdown-options').removeClass('active');
        }

        function applyStatusColor(el, status) {
            const colors = ['pendente', 'pago', 'enviado', 'concluido', 'cancelado'];
            colors.forEach(c => el.removeClass('status-' + c));
            
            const normalized = status.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            el.addClass('status-' + normalized);
        }

        $(document).ready(() => carregarPedidos());
    </script>
    
    <!-- Container moved to end for zero layout impact -->
    <div id="toast-container"></div>
</body>
</html>



