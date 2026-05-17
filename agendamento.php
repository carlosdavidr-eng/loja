<?php 
/**
 * 🎨 Loja - Agendamento Premium (View)
 * Interface local em PHP com fluxo de 3 passos, baseada na versão original Next.js.
 */
require_once 'includes/db.php'; 
$page_title = "Agendamento Online | Loja | Barra do Garças - MT";
$page_description = "Reserve seu horário para Terapia Capilar e Tratamentos de Saúde dos Fios em Barra do Garças no Loja. Agende sua avaliação exclusiva em minutos.";
include 'includes/header.php'; 

// Captura serviço pré-selecionado (Skill de Navegação POST)
$preSelectedServiceId = isset($_POST['serviceId']) ? (int)$_POST['serviceId'] : 
                      (isset($_GET['serviceId']) ? (int)$_GET['serviceId'] : 0);

// Busca formas de pagamento ativas para o agendamento
try {
    $stmtPag = $pdo->query("SELECT * FROM formas_pagamento WHERE ativo = 1 ORDER BY id ASC");
    $formasPagamento = $stmtPag->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $formasPagamento = [];
}
?>

<!-- Estilos Customizados para a Página de Agendamento -->
<style>
    .glass-wizard {
        background: var(--bg-card);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--border-main);
        box-shadow: var(--shadow-soft);
        color: var(--text-main);
    }
    .step-node {
        width: 40px;
        height: 40px;
        background: var(--bg-subtle);
        border: 1px solid var(--border-subtle);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: 700;
        color: var(--text-muted);
        transition: var(--transition-slow);
        position: relative;
        z-index: 10;
        font-size: 10px;
        letter-spacing: 1px;
    }
    .step-node.active {
        background: var(--brand-primary);
        border-color: var(--brand-primary);
        color: white;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
    }
    .step-line {
        position: absolute;
        top: 20px;
        left: 0;
        width: 100%;
        height: 1px;
        background: var(--border-subtle);
        z-index: 1;
    }
    .step-line-progress {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        background: var(--brand-primary);
        width: 0%;
        transition: width 0.6s ease;
    }
    .service-card {
        transition: var(--transition-fast);
        border: 1px solid var(--border-subtle);
        background: var(--bg-card);
        cursor: pointer;
        padding: 1.5rem;
        border-radius: 1.5rem;
        color: var(--text-main);
    }
    .service-card:hover {
        border-color: var(--brand-primary);
        background: var(--card-icon-bg);
        transform: translateY(-3px);
    }
    .service-card.selected {
        border-color: var(--brand-primary);
        background: var(--card-icon-bg);
        box-shadow: var(--shadow-soft);
        transform: scale(1.02);
    }
    .time-slot {
        padding: 0.85rem;
        border-radius: 1rem;
        background: var(--bg-subtle);
        border: 1px solid var(--border-subtle);
        text-align: center;
        font-weight: 700;
        font-size: 10px;
        letter-spacing: 1px;
        color: var(--text-main);
        transition: var(--transition-fast);
        cursor: pointer;
    }
    .time-slot:hover:not(.disabled) {
        border-color: var(--brand-primary);
        color: var(--brand-primary);
    }
    .time-slot.selected {
        background: var(--brand-primary) !important;
        color: white !important;
        border-color: var(--brand-primary) !important;
        transform: scale(1.05);
        box-shadow: 0 10px 15px -3px rgba(212, 175, 55, 0.4);
        z-index: 10;
    }
    .time-slot.disabled {
        opacity: 0.1;
        cursor: not-allowed;
    }

    /* Ajuste para o Ícone do Calendário Nativo */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(1) brightness(1.5) sepia(1) saturate(5) hue-rotate(100deg);
        cursor: pointer;
        opacity: 0.8;
        transition: var(--transition-fast);
    }
    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
        transform: scale(1.1);
    }
    
    .fade-step { display: none; }
    .fade-step.active { display: block; animation: fadeInStep 0.4s ease-out; }
    @keyframes fadeInStep {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Estilos Formas de Pagamento Refinados */
    .cartao-pagamento {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 1.5rem;
        padding: 2rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: var(--transition-fast);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        position: relative;
    }
    .cartao-pagamento:hover {
        border-color: var(--brand-primary);
        background: var(--card-icon-bg);
        color: var(--text-main);
    }
    .cartao-pagamento.ativo {
        background: var(--card-icon-bg) !important;
        border-color: var(--brand-primary) !important;
        color: var(--brand-primary) !important;
        box-shadow: var(--shadow-soft);
    }
    
    .cartao-pagamento .check-indicador {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: var(--brand-primary);
        color: white;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: scale(0.5);
        transition: var(--transition-fast);
    }
    .cartao-pagamento.ativo .check-indicador {
        opacity: 1;
        transform: scale(1);
    }

    /* Botões Finos e Proporcionais */
    .btn-studio-primary {
        background: linear-gradient(135deg, var(--brand-primary) 0%, #0d9488 100%);
        color: white;
        padding: 18px 32px;
        border-radius: 9999px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        font-size: 10px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        box-shadow: 0 10px 20px -5px rgba(212, 175, 55, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.1);
        cursor: pointer;
    }
    .btn-studio-primary:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 15px 30px -5px rgba(212, 175, 55, 0.4);
        filter: brightness(1.1);
    }
    .btn-studio-primary:active {
        transform: scale(0.95);
    }
    .btn-studio-primary:disabled {
        background: var(--bg-subtle);
        color: var(--text-muted);
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .btn-studio-ghost {
        background: transparent;
        color: var(--text-main);
        padding: 18px 32px;
        border-radius: 9999px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        font-size: 10px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: 1px solid var(--border-main);
        cursor: pointer;
    }
    .btn-studio-ghost:hover {
        background: var(--brand-primary);
        color: white;
        border-color: var(--brand-primary);
        box-shadow: 0 10px 20px -5px rgba(212, 175, 55, 0.2);
    }

    @media (max-width: 640px) {
        .btn-confirmar-mobile {
            width: 100%;
        }
        .grid-pagamento-mobile {
            grid-template-columns: 1fr !important;
        }
        .glass-wizard {
            padding: 1.5rem !important;
            border-radius: 2rem !important;
        }
    }

    /* Relógio Deluxe Glassmorphism */
    .luxury-clock {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(30px);
        -webkit-backdrop-filter: blur(30px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 2rem;
        padding: 1.5rem 2.5rem;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        gap: 0.25rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        animation: clockPulse 4s infinite ease-in-out;
    }
    @keyframes clockPulse {
        0%, 100% { transform: scale(1); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); }
        50% { transform: scale(1.02); box-shadow: 0 25px 50px rgba(212, 175, 55, 0.1); }
    }
    .clock-time {
        font-family: 'Outfit', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        letter-spacing: -1px;
        color: var(--text-main);
        line-height: 1;
    }
    .clock-date {
        font-size: 9px;
        font-weight: 700;
        color: var(--brand-primary);
        text-transform: uppercase;
        letter-spacing: 3px;
    }
    .clock-timezone {
        font-size: 7px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 2px;
    @media (max-width: 640px) {
        #whatsapp-widget {
            right: auto !important;
            left: 1.5rem !important;
        }
        #whatsapp-popup {
            left: 0 !important;
            right: auto !important;
            transform-origin: bottom left !important;
        }
    }
</style>

<main class="min-h-screen bg-main relative overflow-hidden pt-40 pb-32">
    <div class="absolute top-0 right-0 w-125 h-125 bg-brand-primary opacity-5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-100 h-100 bg-brand-primary opacity-5 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <!-- Hero Header Totalmente Expandido -->
        <div class="w-full mb-16 animate-in fade-in slide-in-from-top duration-1000">
            <!-- Badge Superior (Sempre Centralizada ou Alinhada à Esquerda conforme o novo fluxo) -->
            <div class="flex justify-start mb-8">
                <div class="inline-flex items-center gap-3 bg-card border border-main px-4 py-2 rounded-full">
                    <i data-lucide="calendar" class="w-3 h-3 text-brand-primary"></i>
                    <span class="text-[9px] uppercase font-black tracking-[0.2em] text-brand-primary">Agendamento Online</span>
                </div>
            </div>
            
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-left">
                    <h1 class="text-4xl sm:text-4xl md:text-7xl font-heading text-main italic leading-tight whitespace-nowrap">
                        Cuidado <span class="text-brand-primary">Superior</span>
                    </h1>
                    <p class="text-[11px] text-muted uppercase tracking-[0.3em] font-medium mt-3">
                        Sua jornada de saúde capilar em apenas 3 passos simples.
                    </p>
                </div>
                
                <!-- Mini Relógio de Luxo Integrado (Extremidade Direita) -->
                <div class="glass-wizard px-8 py-5 rounded-[2rem] border border-main shadow-2xl flex items-center gap-8 group hover:border-brand-primary/30 transition-all duration-500">
                    <div class="text-right border-r border-main pr-8">
                        <p id="txt-data" class="text-[8px] uppercase font-black tracking-[0.2em] text-brand-primary mb-1">---</p>
                        <p class="text-[7px] uppercase font-bold tracking-widest text-muted opacity-60">Horário Oficial de Brasília</p>
                    </div>
                    <div class="text-5xl font-bold text-main tracking-tighter tabular-nums" id="txt-hora">
                        00:00
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-md mx-auto mb-20 relative px-4">
            <div class="step-line">
                <div id="progress-bar" class="step-line-progress"></div>
            </div>
            <div class="flex justify-between relative">
                <div class="step-node active" data-step="1">1</div>
                <div class="step-node" data-step="2">2</div>
                <div class="step-node" data-step="3">3</div>
                <div class="step-node" data-step="4">4</div>
            </div>
            <div class="flex justify-between mt-4 text-[8px] font-black uppercase tracking-widest text-muted">
                <span>Serviço</span>
                <span>Especialista</span>
                <span>Agenda</span>
                <span>Confirmar</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-8">
                <form id="agendamento-form" method="POST" action="api/booking_actions.php" novalidate>
                    <input type="hidden" name="token_csrf" value="<?php echo $_SESSION['token_csrf']; ?>">
                    <input type="hidden" name="id_tratamento" id="input-servico-id">
                    <input type="hidden" name="id_profissional" id="input-profissional-id">
                    <input type="hidden" name="horario" id="input-hora">

                    <div class="fade-step active" id="step-1">
                        <div class="mb-10">
                            <h3 class="text-2xl font-heading text-main mb-2 italic">Escolha o Tratamento</h3>
                            <p class="text-xs text-subtle uppercase tracking-widest font-bold">Selecione uma de nossas especialidades clínicas.</p>
                        </div>
                        <div id="servicos-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-full py-20 text-center text-muted uppercase tracking-widest text-[9px] font-black italic">Sincronizando tratamentos...</div>
                        </div>
                    </div>

                    <!-- PASSO 2: Seleção de Profissional -->
                    <div class="fade-step" id="step-2">
                        <div class="mb-10">
                            <h3 class="text-2xl font-heading text-main mb-2 italic">Escolha o Especialista</h3>
                            <p class="text-xs text-subtle uppercase tracking-widest font-bold">Cada profissional possui sua própria agenda dedicada.</p>
                        </div>
                        <div id="profissionais-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Carregado via JS -->
                        </div>
                        <div class="mt-12 flex gap-4">
                            <button type="button" class="btn-prev btn-studio-ghost flex-1">Voltar</button>
                            <button type="button" id="btn-to-step-3" class="btn-studio-primary flex-2" disabled>
                                Próximo Passo <i data-lucide="arrow-right" class="w-4 h-4 ml-2 inline"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PASSO 3: Data e Horário -->
                    <div class="fade-step" id="step-3">
                        <div class="mb-10">
                            <h3 class="text-2xl font-heading text-main mb-2 italic">Data e Horário</h3>
                            <p class="text-xs text-subtle uppercase tracking-widest font-bold">Verifique nossa agenda disponível em tempo real.</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="glass-wizard p-8 rounded-4xl">
                                <label class="text-[9px] uppercase font-black tracking-widest text-muted block mb-6">Selecione o Dia</label>
                                <input type="date" name="data" id="input-data" 
                                    min="<?php echo date('Y-m-d'); ?>" 
                                    class="w-full bg-subtle border border-main p-5 rounded-2xl outline-none focus:border-brand-primary text-xs font-bold text-main" required>
                            </div>
                            <div class="glass-wizard p-8 rounded-4xl" id="horarios-box">
                                <label class="text-[9px] uppercase font-black tracking-widest text-muted block mb-6">Horários Livres</label>
                                <div id="horarios-grid" class="grid grid-cols-2 gap-4">
                                    <p class="col-span-full text-center text-[9px] text-muted py-8 font-black uppercase tracking-widest italic opacity-50">Selecione uma data primeiro.</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-12 flex gap-4">
                            <button type="button" class="btn-prev btn-studio-ghost flex-1">Voltar</button>
                            <button type="button" id="btn-to-step-4" class="btn-studio-primary flex-2" disabled>
                                Prosseguir para Identificação <i data-lucide="arrow-right" class="w-4 h-4 ml-2 inline"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PASSO 4: Identificação Final -->
                    <div class="fade-step" id="step-4">
                        <div class="mb-10">
                            <h3 class="text-2xl font-heading text-main mb-2 italic">Sua Ficha Clínica</h3>
                            <p class="text-xs text-subtle uppercase tracking-widest font-bold">Preencha seus dados para garantir seu atendimento exclusivo.</p>
                        </div>
                        
                        <!-- Resumo Colapsável (Mobile Only - Estilo Checkout) -->
                        <div class="lg:hidden mb-8 animate-in fade-in slide-in-from-top-4 duration-500">
                            <div class="glass-wizard p-6 rounded-3xl border border-brand-primary/20" id="accordion-resumo-trigger">
                                <div class="flex justify-between items-center cursor-pointer">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-brand-primary/10 flex items-center justify-center text-brand-primary border border-brand-primary/20">
                                            <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-black uppercase tracking-widest text-main">Resumo da Reserva</p>
                                            <p id="acc-resumo-valor" class="text-[9px] font-bold text-brand-primary tracking-wider"></p>
                                        </div>
                                    </div>
                                    <i data-lucide="chevron-down" class="w-5 h-5 text-muted transition-transform duration-300" id="acc-chevron"></i>
                                </div>
                                <div id="accordion-resumo-content" class="hidden mt-6 pt-6 border-t border-main space-y-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl border border-main overflow-hidden bg-card">
                                            <img id="acc-resumo-img" src="" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <p id="acc-resumo-nome" class="text-xs font-bold text-main italic"></p>
                                            <p id="acc-resumo-pro" class="text-[8px] uppercase tracking-widest text-muted font-black"></p>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="p-3 bg-subtle rounded-xl border border-main">
                                            <p class="text-[7px] uppercase font-black text-muted mb-1">Data</p>
                                            <p id="acc-resumo-data" class="text-[10px] font-bold text-main"></p>
                                        </div>
                                        <div class="p-3 bg-subtle rounded-xl border border-main">
                                            <p class="text-[7px] uppercase font-black text-muted mb-1">Horário</p>
                                            <p id="acc-resumo-hora" class="text-[10px] font-bold text-main"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-8 glass-wizard p-10 rounded-[3rem]">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-4">
                                    <label class="text-[10px] uppercase font-black tracking-widest text-muted">CPF (Busca Automática)</label>
                                    <input type="text" name="cpf" id="campo-cpf" placeholder="000.000.000-00" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                </div>
                                <div class="space-y-4">
                                    <label class="text-[10px] uppercase font-black tracking-widest text-muted">Nome Completo</label>
                                    <input type="text" name="nome" id="campo-nome" required class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                </div>
                                <div class="space-y-4">
                                    <label class="text-[10px] uppercase font-black tracking-widest text-muted">WhatsApp</label>
                                    <input type="tel" name="whatsapp" id="campo-whatsapp" placeholder="(00) 00000-0000" required class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                </div>
                                <div class="space-y-4">
                                    <label class="text-[10px] uppercase font-black tracking-widest text-muted">E-mail</label>
                                    <input type="email" name="email" id="campo-email" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                </div>
                            </div>
                            
                            <!-- Endereço Opcional -->
                            <div class="border-t border-main pt-8">
                                <h4 class="text-[10px] uppercase font-black tracking-[0.3em] text-brand mb-8">Localização (Opcional)</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div class="space-y-4">
                                        <label class="text-[10px] uppercase font-black tracking-widest text-muted">CEP</label>
                                        <input type="text" name="cep" id="campo-cep" placeholder="00000-000" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                    </div>
                                    <div class="space-y-4">
                                        <label class="text-[10px] uppercase font-black tracking-widest text-muted">Cidade</label>
                                        <input type="text" name="cidade" id="campo-cidade" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                    </div>
                                    <div class="space-y-4">
                                        <label class="text-[10px] uppercase font-black tracking-widest text-muted">Estado</label>
                                        <input type="text" name="estado" id="campo-estado" placeholder="UF" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                    </div>
                                    
                                    <div class="md:col-span-2 space-y-4">
                                        <label class="text-[10px] uppercase font-black tracking-widest text-muted">Endereço</label>
                                        <input type="text" name="endereco" id="campo-endereco" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                    </div>
                                    <div class="space-y-4">
                                        <label class="text-[10px] uppercase font-black tracking-widest text-muted">Número</label>
                                        <input type="text" name="numero" id="campo-numero" placeholder="Nº" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                    </div>
                                    <div class="space-y-4">
                                        <label class="text-[10px] uppercase font-black tracking-widest text-muted">Bairro</label>
                                        <input type="text" name="bairro" id="campo-bairro" class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                    </div>
                                    <div class="md:col-span-2 space-y-4">
                                        <label class="text-[10px] uppercase font-black tracking-widest text-muted">Complemento</label>
                                        <input type="text" name="complemento" id="campo-complemento" placeholder="Apto, Bloco, etc." class="w-full bg-subtle border border-main p-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main">
                                    </div>
                                </div>
                            </div>

                            <!-- Forma de Pagamento -->
                            <div class="border-t border-main pt-8">
                                <h4 class="text-[10px] uppercase font-black tracking-[0.3em] text-brand mb-8">Forma de Pagamento</h4>
                                <input type="hidden" name="forma_pagamento" id="input-forma-pagamento" value="Pagamento no Local">
                                
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 grid-pagamento-mobile">
                                    <?php 
                                    $primeira = true;
                                    foreach ($formasPagamento as $fp): 
                                        $icone = 'wallet';
                                        if ($fp['tipo'] === 'pix') $icone = 'qr-code';
                                        if ($fp['tipo'] === 'cartao') $icone = 'credit-card';
                                        if ($fp['tipo'] === 'dinheiro') $icone = 'hand-coins';
                                    ?>
                                        <div class="cartao-pagamento <?php echo $primeira ? 'ativo' : ''; ?>" 
                                             data-valor="<?php echo e($fp['nome']); ?>"
                                             data-tipo="<?php echo e($fp['tipo']); ?>"
                                             data-chave="<?php echo e((string)$fp['pix_chave']); ?>"
                                             data-pix-tipo="<?php echo e((string)$fp['pix_tipo']); ?>"
                                             data-instrucoes="<?php echo e((string)$fp['instrucoes']); ?>">
                                            <div class="check-indicador"><i data-lucide="check" class="w-3 h-3"></i></div>
                                            <i data-lucide="<?php echo $icone; ?>" class="w-8 h-8 mb-4"></i>
                                            <span class="text-[12px] font-black uppercase tracking-widest mb-1"><?php echo e($fp['nome']); ?></span>
                                            <?php if ($primeira) echo '<script>$("#input-forma-pagamento").val("'.addslashes($fp['nome']).'");</script>'; ?>
                                        </div>
                                    <?php 
                                        $primeira = false;
                                    endforeach; 
                                    ?>
                                </div>

                                <!-- Informações do Pix (Gerado ao selecionar) -->
                                <div id="pix-details-ag" class="mt-8 bg-brand-primary/5 border border-brand-primary/20 p-8 rounded-3xl animate-in fade-in duration-500 hidden">
                                    <div class="flex flex-col md:flex-row items-center gap-8">
                                        <div class="w-32 h-32 bg-white p-3 rounded-2xl shrink-0 shadow-xl shadow-brand-primary/10">
                                            <img id="pix-qr-img-ag" src="" class="w-full h-full object-contain">
                                        </div>
                                        <div class="text-center md:text-left flex-1">
                                            <p id="pix-label-tipo-ag" class="text-[9px] font-black uppercase tracking-widest text-brand-primary mb-2 italic">Chave PIX:</p>
                                            <p id="pix-chave-limpa-ag" class="text-[12px] font-bold text-main mb-2">---</p>
                                            <p class="text-[8px] uppercase tracking-widest text-muted font-black mb-1">Copia e Cola:</p>
                                            <p id="pix-chave-val-ag" class="text-[10px] font-mono opacity-60 truncate max-w-[200px]">---</p>
                                            <p id="pix-instrucoes-ag" class="text-[10px] text-muted italic font-medium mt-3 leading-relaxed"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Botão de Ação -->
                            <div class="text-center mt-12 pb-12">
                                <button type="submit" class="btn-studio-primary btn-confirmar-mobile group">
                                    <span class="text-sm font-black uppercase tracking-widest">Confirmar Agendamento</span>
                                    <i data-lucide="check-circle" class="w-6 h-6 ml-4 group-hover:scale-110 transition-transform"></i>
                                </button>
                                
                                <button type="button" class="btn-prev mt-8 block mx-auto text-[10px] font-black uppercase tracking-[0.3em] text-muted hover:text-brand transition-colors">
                                    Corrigir Dados de Data
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Coluna Direita: Resumo Premium -->
            <div class="lg:col-span-4 lg:sticky lg:top-32" id="resumo-container">
                <!-- Mobile Bottom Sheet Toggle -->
                <div class="lg:hidden fixed bottom-0 left-0 right-0 z-over bg-card border-t border-main p-4 backdrop-blur-3xl shadow-2xl hidden" id="mobile-summary-bar">
                    <div class="max-w-7xl mx-auto flex justify-between items-center px-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-card flex items-center justify-center border border-main">
                                <i data-lucide="shopping-bag" class="w-5 h-5 text-brand"></i>
                            </div>
                            <div>
                                <p id="m-resumo-nome" class="text-[10px] font-black uppercase tracking-widest text-main"></p>
                                <p id="m-resumo-preco" class="text-[9px] font-bold text-brand"></p>
                            </div>
                        </div>
                        <button type="button" id="toggle-summary" class="btn-studio-primary py-3! px-6! text-[9px]!">Ver Detalhes</button>
                    </div>
                </div>

                <!-- Card de Resumo (Desktop fixo / Mobile Bottom Sheet) -->
                <div id="resumo-card" class="glass-wizard p-8 md:p-12 rounded-[3rem] border-brand-primary/20 transition-all duration-500 overflow-hidden group fixed lg:relative bottom-0 left-0 right-0 z-over lg:z-10 bg-subtle lg:bg-transparent lg:translate-y-0 translate-y-full opacity-0 lg:opacity-100">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-primary/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                    
                    <div class="flex justify-between items-center mb-10">
                        <h4 class="text-[11px] font-black uppercase tracking-[0.5em] text-brand italic">Resumo Premium</h4>
                        <button type="button" id="close-summary" class="lg:hidden text-muted hover:text-brand p-4 -mr-4 relative z-[100002] pointer-events-auto" aria-label="Fechar Resumo">
                            <i data-lucide="x" class="w-8 h-8"></i>
                        </button>
                    </div>
                    
                    <div id="resumo-placeholder" class="text-center py-10 space-y-4">
                        <i data-lucide="shopping-bag" class="w-10 h-10 text-muted mx-auto opacity-10"></i>
                        <p class="text-[9px] font-black uppercase tracking-widest text-muted leading-relaxed">Selecione um tratamento para<br>começar sua evolução.</p>
                    </div>

                    <div id="resumo-final" class="hidden animate-in fade-in slide-in-from-bottom-5 duration-500">
                        <div class="flex items-center gap-6 mb-10 pb-8 border-b border-main">
                            <div class="w-16 h-16 rounded-2xl bg-card overflow-hidden flex items-center justify-center border border-main relative shadow-inner">
                                <img id="resumo-img" src="" alt="" class="w-full h-full object-cover">
                                <div id="resumo-icon" class="hidden"><i data-lucide="image" class="text-muted w-6 h-6"></i></div>
                            </div>
                            <div class="flex-1">
                                <p id="resumo-nome" class="font-heading text-main text-lg leading-tight mb-2 uppercase italic"></p>
                                <span id="resumo-preco" class="text-brand font-black text-[10px] tracking-[0.2em]"></span>
                            </div>
                        </div>
                        
                        <ul class="space-y-6">
                            <li class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-lg bg-brand-primary/5 flex items-center justify-center border border-brand-primary/10">
                                    <i data-lucide="user" class="w-4 h-4 text-brand"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-[8px] uppercase tracking-widest text-muted font-black mb-1">Especialista</p>
                                    <p id="resumo-profissional-val" class="text-xs font-bold text-main italic">Selecione no Passo 2</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-lg bg-brand-primary/5 flex items-center justify-center border border-brand-primary/10">
                                    <i data-lucide="calendar" class="w-4 h-4 text-brand"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-[8px] uppercase tracking-widest text-muted font-black mb-1">Data Agendada</p>
                                    <p id="resumo-data-extenso" class="text-xs font-bold text-main italic">Passo 3 não concluído</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-lg bg-brand-primary/5 flex items-center justify-center border border-brand-primary/10">
                                    <i data-lucide="clock" class="w-4 h-4 text-brand"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-[8px] uppercase tracking-widest text-muted font-black mb-1">Horário</p>
                                    <p id="resumo-hora-val" class="text-xs font-bold text-main italic">Passo 2 não concluído</p>
                                </div>
                            </li>
                        </ul>

                        <div class="mt-12 p-6 bg-brand-primary/5 rounded-2xl border border-brand-primary/10">
                            <p class="text-[8px] uppercase tracking-widest text-brand font-black mb-2">Aviso Exclusivo</p>
                            <p class="text-[9px] text-subtle leading-loose font-medium italic">Seu horário será reservado provisoriamente. Aguarde o contato da nossa equipe via WhatsApp para confirmação em até 1h.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        const preSelectedId = <?php echo $preSelectedServiceId; ?>;
        // Função de Proteção para Ícones (Evita travamentos)
        function refreshIcons() {
            try {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            } catch (e) {
                console.warn("Aviso: Falha ao carregar ícones - mas o agendamento continua!");
            }
        }

        let currentStep = 1;
        const totalSteps = 4;
        
        // --- 1. CARREGAMENTO INICIAL DOS SERVIÇOS (CONTROLLER) ---
        $.get('api/agendamento_controller.php?acao=buscar_tratamentos', function(res) {
            if(res.sucesso) {
                const grid = $('#servicos-grid');
                grid.empty();
                
                res.dados.forEach(item => {
                    const preco = parseFloat(item.preco);
                    const precoFormatado = preco > 0 
                        ? new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(preco)
                        : "Sob Avaliação";
                    
                    // Validação de imagem para o card
                    const temImg = (item.imagem && item.imagem !== "null" && item.imagem !== "undefined" && item.imagem !== "");
                    const imgHtml = temImg 
                        ? `<img src="${item.imagem}" class="w-full h-full object-cover">`
                        : `<div class="w-full h-full flex items-center justify-center bg-brand-primary/5 text-brand-primary opacity-30"><i data-lucide="image" class="w-8 h-8"></i></div>`;
                        
                    const card = `
                        <div class="service-card glass-wizard p-8 rounded-3xl flex items-center gap-6 group" data-id="${item.id}" data-nome="${item.nome}" data-preco="${precoFormatado}" data-img="${item.imagem}">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden shrink-0 border border-main group-hover:border-brand transition-all relative">
                                ${imgHtml}
                            </div>
                            <div class="flex-1">
                                <h4 class="font-heading text-main text-sm uppercase tracking-wide group-hover:text-brand transition-colors italic">${item.nome}</h4>
                                <p class="text-brand font-black text-[9px] tracking-widest mt-2 uppercase">${precoFormatado}</p>
                            </div>
                            <div class="w-10 h-10 rounded-full border border-main flex items-center justify-center text-muted group-hover:text-brand group-hover:border-brand transition-all">
                                <i data-lucide="chevron-right" class="w-5 h-5"></i>
                            </div>
                        </div>
                    `;
                    grid.append(card);
                });
                refreshIcons();

                // Lógica de Pré-seleção Automática
                if(preSelectedId > 0) {
                    console.log("🌿 Loja: Auto-selecionando serviço ID:", preSelectedId);
                    setTimeout(() => {
                        const targetCard = $(`.service-card[data-id="${preSelectedId}"]`);
                        if(targetCard.length) {
                            targetCard.click();
                        } else {
                            console.warn("⚠️ Loja: Card de serviço não encontrado para ID:", preSelectedId);
                        }
                    }, 300);
                }
            }
        });

        // --- 2. SELEÇÃO DE SERVIÇO ---
        $(document).on('click', '.service-card', function() {
            $('.service-card').removeClass('selected');
            $(this).addClass('selected');
            
            const id = $(this).data('id');
            const nome = $(this).data('nome');
            const preco = $(this).data('preco');
            const img = $(this).data('img');
            
            $('#input-servico-id').val(id);
            
            // Atualiza Resumo Lateral & Mobile
            $('#resumo-placeholder').hide();
            $('#resumo-final').show();
            $('#resumo-nome, #m-resumo-nome, #acc-resumo-nome').text(nome);
            $('#resumo-preco, #m-resumo-preco, #acc-resumo-valor').text(preco);
            $('#mobile-summary-bar').removeClass('hidden').addClass('flex');

            const imgValida = (img && img !== "null" && img !== "undefined" && img !== "");
            if(imgValida) {
                $('#resumo-img, #acc-resumo-img').attr('src', img).show();
                $('#resumo-icon').hide();
            } else {
                $('#resumo-img, #acc-resumo-img').hide();
                $('#resumo-icon').show();
            }

            // Meta Pixel: ViewContent (Service Selection)
            if (typeof fbq === 'function') {
                fbq('track', 'ViewContent', {
                    content_name: nome,
                    content_ids: [id],
                    content_type: 'product',
                    value: parseFloat(preco.replace(/[^\d,]/g, '').replace(',', '.')),
                    currency: 'BRL'
                });
            }
            
            moveStep(2);
            carregarProfissionais(id);
        });

        // --- 3. SELEÇÃO DE PROFISSIONAL ---
        function carregarProfissionais(idTratamento) {
            const grid = $('#profissionais-grid');
            grid.html('<div class="col-span-full py-10 text-center animate-pulse text-[9px] uppercase font-black tracking-widest text-muted">Buscando especialistas disponíveis...</div>');
            
            $.get('api/agendamento_controller.php?acao=buscar_profissionais', { id_tratamento: idTratamento }, function(res) {
                if(res.sucesso) {
                    grid.empty();
                    if(res.dados.length === 0) {
                        grid.append('<p class="col-span-full text-center py-10 text-muted">Nenhum profissional disponível para este serviço no momento.</p>');
                        return;
                    }

                    res.dados.forEach(pro => {
                        const img = pro.foto || 'public/img/placeholder-pro.jpg';
                        grid.append(`
                            <div class="profissional-card glass-wizard p-8 rounded-3xl flex items-center gap-6 group cursor-pointer" data-id="${pro.id}" data-nome="${pro.nome}">
                                <div class="w-16 h-16 rounded-full overflow-hidden border border-main group-hover:border-brand transition-all">
                                    <img src="${img}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-black text-main text-xs uppercase tracking-widest group-hover:text-brand transition-colors">${pro.nome}</h4>
                                    <p class="text-[8px] text-muted uppercase tracking-widest mt-1">${pro.especialidade || 'Especialista'}</p>
                                </div>
                                <div class="check-indicador opacity-0 scale-50 transition-all group-hover:opacity-100 group-hover:scale-100">
                                    <div class="w-8 h-8 rounded-full bg-brand-primary text-white flex items-center justify-center">
                                        <i data-lucide="check" class="w-4 h-4"></i>
                                    </div>
                                </div>
                            </div>
                        `);
                    });
                    refreshIcons();
                }
            });
        }

        $(document).on('click', '.profissional-card', function() {
            $('.profissional-card').removeClass('selected border-brand-primary bg-brand-primary/5');
            $(this).addClass('selected border-brand-primary bg-brand-primary/5');
            
            const id = $(this).data('id');
            const nome = $(this).data('nome');
            
            $('#input-profissional-id').val(id);
            $('#resumo-profissional-val, #acc-resumo-pro').text(nome);
            $('#btn-to-step-3').prop('disabled', false);
            
            moveStep(3);
        });

        // Controle do Bottom Sheet (Mobile)
        $('#toggle-summary').on('click', function() {
            $('#resumo-card').removeClass('translate-y-full opacity-0').addClass('translate-y-0 opacity-100');
        });

        $('#close-summary').on('click', function(e) {
            e.preventDefault();
            console.log("🛠️ Loja: Fechando resumo móvel...");
            $('#resumo-card').addClass('translate-y-full opacity-0').removeClass('translate-y-0 opacity-100');
        });

        // --- 3. SELEÇÃO DE DATA E HORÁRIOS ---
        $('#input-data').on('change', function() {
            const data = $(this).val();
            if (!data) return;
            const grid = $('#horarios-grid');
            
            // Front-end pre-validation for Sunday em Tempo Real UTC
            const dt = new Date(data + 'T12:00:00Z');
            if (dt.getUTCDay() === 0) { // 0 = Domingo
                alert("O Studio não atende aos Domingos. Por favor, escolha um dia útil ou sábado.");
                $(this).val('');
                $('#resumo-data-extenso').text('Passo 2 não concluído');
                $('#input-hora').val('');
                grid.empty().append('<p class="col-span-full text-center text-[9px] text-muted py-8 font-black uppercase tracking-widest italic opacity-50">Selecione uma data à esquerda.</p>');
                $('#btn-to-step-3').prop('disabled', true);
                return;
            }

            // Formata data por extenso no resumo
            if(data) {
                const options = { day: '2-digit', month: 'long' };
                const dataFormatada = new Date(data + "T12:00:00Z").toLocaleDateString('pt-BR', options);
                $('#resumo-data-extenso, #acc-resumo-data').text(dataFormatada);
            }

            grid.html('<div class="col-span-full py-4 text-center animate-pulse"><i data-lucide="loader" class="w-4 h-4 mx-auto spin"></i></div>');
            refreshIcons();
            
            const profissionalId = $('#input-profissional-id').val();
            
            $.get('api/agendamento_controller.php?acao=verificar_disponibilidade', { 
                data: data,
                profissional_id: profissionalId
            }, function(res) {
                if(res.sucesso) {
                    grid.empty();
                    
                    if (res.dados.length === 0) {
                        grid.append(`
                            <div class="col-span-full py-12 text-center animate-in fade-in duration-500">
                                <i data-lucide="calendar-x" class="w-10 h-10 text-brand-primary mx-auto mb-4 opacity-50"></i>
                                <p class="text-[10px] text-brand-primary font-black uppercase tracking-widest leading-relaxed">
                                    ${res.mensagem || 'Data bloqueada (Feriado).'}
                                </p>
                            </div>
                        `);
                        refreshIcons();
                        // HARD BLOCK: limpa a data
                        setTimeout(() => {
                            alert(res.mensagem || "Data bloqueada por ser Feriado ou indisponível. Selecione outra.");
                            $('#input-data').val('');
                            $('#input-hora').val('');
                            $('#resumo-data-extenso').text('Passo 2 não concluído');
                            $('#btn-to-step-4').prop('disabled', true);
                        }, 50);
                        return;
                    }

                    res.dados.forEach(h => {
                        grid.append(`
                            <div class="time-slot ${h.disponivel ? '' : 'disabled'}" data-hora="${h.hora}">
                                ${h.hora}
                            </div>
                        `);
                    });
                } else {
                    alert('Erro: ' + res.mensagem);
                }
            });
        });

        $(document).on('click', '.time-slot:not(.disabled)', function() {
            $('.time-slot').removeClass('selected');
            $(this).addClass('selected');
            const hora = $(this).data('hora');
            $('#input-hora').val(hora);
            $('#resumo-hora-val, #acc-resumo-hora').text(hora + ' Horas');
            $('#btn-to-step-4').prop('disabled', false);
        });

        $('#btn-to-step-4').on('click', function() {
            // Meta Pixel: InitiateCheckout (Beginning Identification)
            if (typeof fbq === 'function') {
                const serviceName = $('#resumo-nome').text();
                const servicePrice = $('#resumo-preco').text();
                
                fbq('track', 'InitiateCheckout', {
                    content_name: serviceName,
                    content_category: 'Agendamento de Serviço',
                    value: parseFloat(servicePrice.replace(/[^\d,]/g, '').replace(',', '.')),
                    currency: 'BRL',
                    content_type: 'product'
                });
            }
            moveStep(4);
        });

        $('.btn-prev').on('click', function() {
            moveStep(currentStep - 1);
        });

        // --- 4. FLUXO DE PASSOS (UI) ---
        function moveStep(next) {
            if(next < 1 || next > totalSteps) return;
            
            $('.fade-step').removeClass('active');
            $(`#step-${next}`).addClass('active');
            
            $('.step-node').removeClass('active');
            $(`.step-node[data-step="${next}"]`).addClass('active');
            
            // Barra de Progresso
            const progress = ((next - 1) / (totalSteps - 1)) * 100;
            $('#progress-bar').css('width', progress + '%');
            
            // Controle do Resumo Mobile (Oculta no passo 4)
            if(next === 4) {
                $('#mobile-summary-bar').addClass('hidden');
                $('#resumo-card').addClass('translate-y-full opacity-0').removeClass('translate-y-0 opacity-100');
            } else if($('#input-servico-id').val()) {
                $('#mobile-summary-bar').removeClass('hidden').addClass('flex');
            }

            currentStep = next;
            window.scrollTo({ top: $('#progress-bar').offset().top - 200, behavior: 'smooth' });
        }

        // Lógica do Acordeão de Resumo (Step 4)
        $('#accordion-resumo-trigger').on('click', function() {
            const content = $('#accordion-resumo-content');
            const chevron = $('#acc-chevron');
            
            if(content.is(':visible')) {
                content.slideUp();
                chevron.css('transform', 'rotate(0deg)');
            } else {
                content.slideDown();
                chevron.css('transform', 'rotate(180deg)');
            }
        });

        // --- 5. BUSCAS AUTOMÁTICAS (CPF/CEP) ---
        $('#campo-cpf').on('blur', function() {
            const cpf = $(this).val().replace(/\D/g, '');
            console.log("🔍 Loja: Iniciando busca para CPF:", cpf);
            
            if(cpf.length === 11) {
                $.get('api/get_cliente.php', { cpf: cpf }, function(res) {
                    console.log("✅ Loja: Resposta recebida:", res);
                    if(res.sucesso) {
                        $('#campo-nome').val(res.dados.nome);
                        $('#campo-whatsapp').val(res.dados.telefone);
                        $('#campo-email').val(res.dados.email);
                        $('#campo-cep').val(res.dados.cep);
                        $('#campo-endereco').val(res.dados.endereco);
                        $('#campo-numero').val(res.dados.numero);
                        $('#campo-complemento').val(res.dados.complemento);
                        $('#campo-cidade').val(res.dados.cidade);
                        $('#campo-estado').val(res.dados.estado);
                        $('#campo-bairro').val(res.dados.bairro);
                        console.log("✨ Loja: Dados preenchidos com sucesso.");
                    } else {
                        console.warn("⚠️ Loja: " + res.mensagem);
                    }
                }).fail(function(err) {
                    console.error("❌ Loja: Erro na requisição AJAX:", err);
                });
            }
        });

        $('#campo-cep').on('blur', function() {
            const cep = $(this).val().replace(/\D/g, '');
            if(cep.length === 8) {
                $.getJSON(`https://viacep.com.br/ws/${cep}/json/`, function(data) {
                    if(!data.erro) {
                        $('#campo-endereco').val(data.logradouro);
                        $('#campo-cidade').val(data.localidade);
                        $('#campo-estado').val(data.uf);
                    }
                });
            }
        });

        // Seleção de Forma de Pagamento (PT-BR)
        $(document).on('click', '.cartao-pagamento', function() {
            const valor = $(this).data('valor');
            $('.cartao-pagamento').removeClass('ativo');
            $(this).addClass('ativo');
            $('#input-forma-pagamento').val(valor);
            
            const tipo = $(this).data('tipo');
            const chave = $(this).data('chave');
            const pixTipo = $(this).data('pix-tipo');
            const instrucoes = $(this).data('instrucoes');

            if (tipo === 'pix') {
                const servicePriceStr = $('#resumo-preco').text();
                const valorNumerico = parseFloat(servicePriceStr.replace(/[^\d,]/g, '').replace(',', '.')) || 0;
                
                $('#pix-label-tipo-ag').text(`Chave PIX (${pixTipo.toUpperCase()}):`);
                $('#pix-chave-val-ag').text('Gerando código...');
                $('#pix-instrucoes-ag').text(instrucoes || 'O agendamento será confirmado após a recepção do PIX.');
                
                $.get('api/gerar_pix.php', {
                    chave: chave,
                    valor: valorNumerico,
                    txid: 'AG-PREVIEW'
                }, function(res) {
                    if (res.success) {
                        $('#pix-chave-limpa-ag').text(chave);
                        $('#pix-chave-val-ag').text(res.payload);
                        $('#pix-qr-img-ag').attr('src', res.qr_code_url);
                    } else {
                        $('#pix-chave-limpa-ag').text(chave);
                        $('#pix-chave-val-ag').text(chave);
                        $('#pix-qr-img-ag').attr('src', `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(chave)}`);
                    }
                });
                $('#pix-details-ag').fadeIn().removeClass('hidden');
            } else {
                $('#pix-details-ag').fadeOut();
            }

            refreshIcons(); // Recarrega os ícones de check
        });

        // MÁSCARAS (PT-BR)
        $('#campo-cpf').on('input', function() {
            let v = $(this).val().replace(/\D/g, "");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            $(this).val(v);
        });

        $('#campo-whatsapp').on('input', function() {
            let v = $(this).val().replace(/\D/g, "");
            v = v.replace(/^(\d{2})(\d)/g, "($1) $2");
            v = v.replace(/(\d)(\d{4})$/, "$1-$2");
            $(this).val(v);
        });

        // --- 6. SUBMISSÃO FINAL (AJAX MVC) ---
        $('#agendamento-form').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            const btn = form.find('button[type="submit"]');
            
            btn.prop('disabled', true).html('Processando... <i data-lucide="loader" class="w-4 h-4 ml-4 spin"></i>');
            refreshIcons();

            $.post(form.attr('action'), form.serialize(), function(res) {
                if(res.sucesso) {
                    // Feedback Visual Extra Premium
                    form.html(`
                        <div class="text-center py-20 animate-in zoom-in duration-500">
                            <i data-lucide="check-circle" class="w-20 h-20 text-brand mx-auto mb-8"></i>
                            <h3 class="text-3xl font-heading text-main mb-4">Agendamento Realizado!</h3>
                            <p class="text-subtle italic">Sua reserva foi confirmada com sucesso. Redirecionando...</p>
                        </div>
                    `);
                    refreshIcons();
                    setTimeout(() => {
                        window.location.href = res.redirect;
                    }, 2000);
                } else {
                    alert('Aviso: ' + res.mensagem);
                    btn.prop('disabled', false).html('Confirmar Agendamento <i data-lucide="check-circle" class="w-5 h-5 ml-4"></i>');
                    refreshIcons();
                }
            }).fail(function(xhr) {
                console.error("Erro Crítico PHP:", xhr.responseText);
                alert('Erro de Conexão: Não foi possível salvar o agendamento. Verifique sua conexão ou tente novamente mais tarde.');
                btn.prop('disabled', false).html('Confirmar Agendamento <i data-lucide="check-circle" class="w-5 h-5 ml-4"></i>');
                refreshIcons();
            });
        });

        // --- 7. RELÓGIO EM TEMPO REAL (PT-BR) ---
        function updateClock() {
            const agora = new Date();
            
            // Opções para data formatada (PT-BR)
            const opcoesData = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            let dataFormatada = agora.toLocaleDateString('pt-BR', opcoesData);
            
            // Formata hora e minutos
            let horas = agora.getHours().toString().padStart(2, '0');
            let minutos = agora.getMinutes().toString().padStart(2, '0');
            
            $('#txt-data').text(dataFormatada);
            $('#txt-hora').text(`${horas}:${minutos}`);
        }

        setInterval(updateClock, 1000);
        updateClock();

        // Ajuste Final de Rótulo (Força 'PIX' e remove 'TELEFONE')
        $('.cartao-pagamento span').each(function() {
            if($(this).text().toUpperCase().includes('TELEFONE')) {
                $(this).text('PIX');
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
