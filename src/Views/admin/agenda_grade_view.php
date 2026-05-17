<?php
/**
 * 📅 agenda_grade_view.php - Versão Ultra-Premium (Grade Dinâmica)
 * Loja - Arquitetura Elite
 */
require_once dirname(__DIR__, 3) . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Master - Loja</title>
    
    <!-- Estilos -->
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="../public/css/dashboard-tailwind.css">
    <link rel="stylesheet" href="../public/css/themes.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@1,900&display=swap" rel="stylesheet">
    
    <!-- Scripts Core -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales-all.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    
    <script>window.BASE_URL = '<?= BASE_URL ?>';</script>

    <style>
        :root {
            --fc-border-color: var(--border-main);
            --fc-page-bg-color: transparent;
            --fc-today-bg-color: var(--bg-main-05);
            --fc-now-indicator-color: var(--brand-primary);
        }

        .fc { 
            font-family: 'Inter', sans-serif;
            background: var(--bg-main-05);
            border-radius: 1.5rem;
            padding: 1.25rem;
            border: 1px solid var(--border-main);
            backdrop-filter: blur(10px);
        }

        /* Títulos e Tipografia */
        .fc .fc-toolbar-title {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-style: italic;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 1.15rem !important;
            color: var(--text-main);
            text-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Botões FullCalendar Customizados */
        .fc .fc-button-primary {
            background: var(--bg-main-10);
            border: 1px solid var(--border-main);
            font-size: 0.6rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            padding: 0.6rem 1.25rem;
            border-radius: 0.75rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: var(--text-muted);
        }

        .fc .fc-button-primary:hover {
            background: #D4AF37;
            color: #022c22;
            border-color: #D4AF37;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(212, 175, 55, 0.4);
        }

        .fc .fc-button-active {
            background: #D4AF37 !important;
            color: #022c22 !important;
            border-color: #D4AF37 !important;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
        }

        /* Headers da Tabela */
        .fc-theme-standard th {
            border: none;
            padding: 1rem 0;
            text-transform: uppercase;
            font-size: 0.55rem;
            letter-spacing: 0.2em;
            color: rgba(212, 175, 55, 0.6);
            font-weight: 900;
        }

        /* Estilo dos Eventos */
        .fc-v-event, .fc-h-event {
            border-radius: 0.75rem;
            padding: 6px 12px;
            font-size: 0.75rem;
            font-weight: 800;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .fc-event:hover {
            transform: scale(1.03) translateY(-2px);
            filter: brightness(1.2);
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
            z-index: 50;
        }

        .fc-event-main-frame { padding: 4px; }
        .fc-event-title { white-space: normal; line-height: 1.2; }

        /* Grid e Time Labels */
        .fc-timegrid-slot-label-cushion {
            font-size: 0.7rem;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.2);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .fc-timegrid-now-indicator-line {
            border-width: 2px 0 0;
            border-color: #D4AF37;
        }

        .fc-timegrid-now-indicator-arrow {
            border-color: #D4AF37;
            border-width: 5px 0 5px 6px;
            border-bottom-color: transparent;
            border-top-color: transparent;
        }

        /* Otimizações Google Calendar Style (Mobile & Desktop) */
        .fc .fc-view-harness {
            background: var(--bg-main);
        }
        
        .fc-theme-standard td, .fc-theme-standard th, .fc-theme-standard .fc-scrollgrid {
            border-color: var(--border-main);
        }

        .fc .fc-timegrid-axis-cushion, .fc .fc-timegrid-slot-label-cushion {
            font-size: 0.7rem;
            font-weight: 800;
            color: var(--text-main);
            opacity: 0.7;
        }

        .fc .fc-col-header-cell-cushion {
            padding: 12px 4px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 900;
            color: var(--brand-primary);
        }

        /* Scrollbar */
        .fc-scroller::-webkit-scrollbar { width: 6px; }
        .fc-scroller::-webkit-scrollbar-track { background: transparent; }
        .fc-scroller::-webkit-scrollbar-thumb { background: rgba(212, 175, 55, 0.3); border-radius: 10px; }

        /* Ajustes Mobile (Responsividade Extrema) */
        @media (max-width: 768px) {
            .fc {
                padding: 0 !important;
                border: none !important;
                background: transparent !important;
            }
            .fc .fc-toolbar {
                flex-direction: column;
                gap: 1rem;
                margin-bottom: 1.5rem !important;
            }
            .fc .fc-toolbar-title {
                font-size: 1.2rem !important;
                text-align: center;
            }
            /* Esconde botões de visualização no mobile para não poluir */
            .fc-toolbar-chunk:last-child {
                display: none !important;
            }
            /* Ajuste da margem principal no mobile */
            .calendar-container {
                margin: 0 -1.5rem; /* Faz a grade encostar nas bordas */
            }
        }

        /* Custom Filter Select */
        .filter-select {
            background: var(--bg-subtle);
            border: 1px solid var(--border-main);
            border-radius: 1rem;
            padding: 0.6rem 2.5rem 0.6rem 2.75rem;
            font-size: 0.65rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-main);
            appearance: none;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            min-width: 220px;
        }
        .filter-select option {
            background: var(--bg-main);
            color: var(--text-main);
            padding: 10px;
        }
        .filter-select:focus {
            border-color: #D4AF37;
            background: rgba(212, 175, 55, 0.05);
            outline: none;
        }
    </style>
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <!-- Conteúdo Principal -->
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">
            
            <header class="flex flex-col xl:flex-row xl:items-center justify-between gap-6 mb-10 animate-header">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-[1px] bg-brand-primary/40"></span>
                        <h2 class="text-[8px] font-black uppercase tracking-[0.4em] text-brand-primary">Gestão de Agendamentos</h2>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-black text-main tracking-tighter leading-none mb-2">
                        Agenda
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <?php include __DIR__ . '/partials/header_actions.php'; ?>
                    
                    <!-- Filtro por Profissional -->
                    <div class="relative group">
                        <i data-lucide="users" class="w-4 h-4 absolute left-5 top-1/2 -translate-y-1/2 text-brand-primary pointer-events-none group-hover:scale-110 transition-transform"></i>
                        <select id="filterProfissional" class="filter-select">
                            <option value="">Todos os Profissionais</option>
                            <?php foreach ($profissionais as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= e($p['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 absolute right-5 top-1/2 -translate-y-1/2 text-muted opacity-40 pointer-events-none"></i>
                    </div>

                    <a href="agendamentos.php" class="glass-elite px-6 py-3 rounded-xl text-[9px] font-black uppercase tracking-widest text-muted hover:text-main transition-all flex items-center gap-3 border border-main hover:border-brand-primary/30">
                        <i data-lucide="layout-list" class="w-3.5 h-3.5 text-brand-primary"></i>
                        Lista
                    </a>
                </div>
            </header>

            <div class="calendar-container opacity-0 translate-y-10">
                <div id="calendar"></div>
            </div>

            <!-- Rodapé Informativo -->
            <footer class="mt-12 flex flex-col md:flex-row items-center justify-between gap-6 border-t border-main pt-8">
                <div class="flex flex-wrap gap-8">
                    <div class="flex items-center gap-3 group">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#D4AF37] shadow-[0_0_10px_rgba(16,185,129,0.4)]"></div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-muted group-hover:text-main transition-colors">Confirmado</span>
                    </div>
                    <div class="flex items-center gap-3 group">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#f59e0b] shadow-[0_0_10px_rgba(245,158,11,0.4)]"></div>
                        <span class="text-[9px] font-black uppercase tracking-widest text-muted group-hover:text-main transition-colors">Pendente</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 text-[9px] font-black uppercase tracking-widest text-muted opacity-30">
                    <i data-lucide="mouse-pointer-2" class="w-3.5 h-3.5 text-brand-primary"></i>
                    Clique no horário para agendar
                </div>
            </footer>

        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();

            // Animações de Entrada
            gsap.to(".animate-header", { opacity: 1, y: 0, duration: 1, ease: "power4.out" });
            gsap.to(".calendar-container", { opacity: 1, y: 0, duration: 1, delay: 0.3, ease: "power4.out" });
            
            const isMobile = window.innerWidth < 768;
            
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: isMobile ? 'timeGridDay' : 'timeGridWeek', // Diário no mobile, Semanal no PC
                locale: 'pt-br',
                nowIndicator: true,
                slotMinTime: '07:00:00',
                slotMaxTime: '20:30:00',
                allDaySlot: false,
                height: isMobile ? 'auto' : 800, // Permite rolagem fluida no celular sem espremer as horas
                handleWindowResize: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                buttonText: {
                    today: 'Hoje',
                    month: 'Mês',
                    week: 'Semana',
                    day: 'Dia'
                },
                allDayText: 'Dia Inteiro',
                slotLabelFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
                eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
                
                windowResize: function(view) {
                    if (window.innerWidth < 768) {
                        calendar.changeView('timeGridDay');
                    } else {
                        calendar.changeView('timeGridWeek');
                    }
                },
                
                // Fonte de dados dinâmica
                events: function(info, successCallback, failureCallback) {
                    const proId = document.getElementById('filterProfissional').value;
                    $.ajax({
                        url: 'agendamentos.php',
                        type: 'GET',
                        data: {
                            acao: 'listar_calendario',
                            start: info.startStr,
                            end: info.endStr,
                            id_profissional: proId
                        },
                        dataType: 'json',
                        success: function(res) {
                            successCallback(res);
                        },
                        error: function() { failureCallback(); }
                    });
                },

                // Criar Novo Agendamento ao clicar na grade
                dateClick: function(info) {
                    const data = info.dateStr.split('T')[0];
                    const hora = info.dateStr.split('T')[1]?.substring(0, 5) || '08:00';
                    
                    Swal.fire({
                        title: 'Novo Agendamento?',
                        text: `Deseja abrir o formulário para ${new Date(data).toLocaleDateString('pt-BR')} às ${hora}?`,
                        icon: 'question',
                        background: 'var(--bg-card)',
                        color: 'var(--text-main)',
                        showCancelButton: true,
                        confirmButtonText: 'Sim, Criar',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#D4AF37'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Redireciona com parâmetros para auto-preenchimento
                            window.location.href = `agendamentos.php?action=novo&date=${data}&time=${hora}`;
                        }
                    });
                },

                eventClick: function(info) {
                    const event = info.event;
                    const props = event.extendedProps;
                    
                    Swal.fire({
                        title: `<span class="text-brand-primary uppercase font-black text-sm tracking-widest">${props.cliente}</span>`,
                        html: `
                            <div class="text-left space-y-6 p-4">
                                <div class="flex items-center gap-5">
                                    <div class="w-10 h-10 rounded-xl bg-main-05 flex items-center justify-center text-brand-primary">
                                        <i data-lucide="scissors" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[8px] font-black uppercase tracking-[0.2em] text-muted opacity-50 mb-1">Serviço Solicitado</p>
                                        <p class="text-xs font-bold text-main uppercase">${props.servico}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-5">
                                    <div class="w-10 h-10 rounded-xl bg-main-05 flex items-center justify-center text-brand-primary">
                                        <i data-lucide="clock" class="w-5 h-5"></i>
                                    </div>
                                    <div>
                                        <p class="text-[8px] font-black uppercase tracking-[0.2em] text-muted opacity-50 mb-1">Horário Marcado</p>
                                        <p class="text-xs font-bold text-main">${event.start.toLocaleTimeString('pt-BR', {hour: '2-digit', minute:'2-digit'})}</p>
                                    </div>
                                </div>
                                <div class="p-4 rounded-2xl bg-main-05 border border-main flex items-center justify-between">
                                    <span class="text-[9px] font-black uppercase tracking-widest text-muted opacity-50">Status do Atendimento</span>
                                    <span class="px-4 py-1 rounded-full text-[8px] font-black uppercase tracking-widest ${props.status === 'Confirmado' ? 'bg-emerald-500/20 text-emerald-500' : 'bg-amber-500/20 text-amber-500'}">
                                        ${props.status}
                                    </span>
                                </div>
                            </div>
                        `,
                        background: 'var(--bg-card)',
                        color: 'var(--text-main)',
                        showCancelButton: true,
                        confirmButtonText: 'Gerenciar Agendamento',
                        cancelButtonText: 'Fechar',
                        confirmButtonColor: '#D4AF37',
                        didOpen: () => lucide.createIcons()
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = `agendamentos.php?id=${event.id}`;
                        }
                    });
                }
            });

            calendar.render();

            // Recarregar calendário ao trocar profissional
            document.getElementById('filterProfissional').addEventListener('change', () => {
                calendar.refetchEvents();
            });
        });
    </script>
</body>
</html>
