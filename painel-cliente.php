<?php
/**
 * 🌿 painel-cliente.php - Loja
 * Redireciona para o novo ClienteController (MVC)
 */
header('Location: ' . BASE_URL . 'cliente.php');
exit;

<style>
    /* 💎 Loja - Design Tokens Minimalistas */
    :root {
        --s-font-label: 8px;
        --s-font-small: 10px;
        --s-font-main: 12px;
        --s-font-sub: 22px;
        --s-font-title: clamp(2rem, 8vw, 5rem);
        --s-letter-wide: 3px;
        --s-radius: 30px;
    }

    [data-theme="light"] {
        --p-bg: #fdfffe;
        --p-bg-sub: #f1f5f9;
        --p-card: #ffffff;
        --p-text: #01261d;
        --p-text-dim: #64748b;
        --p-border: rgba(1, 38, 30, 0.08);
        --p-emerald: #D4AF37;
    }

    [data-theme="dark"] {
        --p-bg: #011d17;
        --p-bg-sub: #01261d;
        --p-card: rgba(1, 38, 30, 0.4);
        --p-text: #f8fafc;
        --p-text-dim: #94a3b8;
        --p-border: rgba(212, 175, 55, 0.15);
        --p-emerald: #D4AF37;
    }

    body {
        background-color: var(--p-bg);
        color: var(--p-text);
        font-size: var(--s-font-main);
        transition: background 0.5s ease;
    }

    .minimal-card {
        background: var(--p-card);
        border: 1px solid var(--p-border);
        border-radius: var(--s-radius);
        padding: 30px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .minimal-list-item {
        background: var(--p-card);
        border: 1px solid var(--p-border);
        border-radius: 20px;
        padding: 15px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 10px;
    }

    .minimal-list-item:hover {
        transform: translateY(-3px) scale(1.01);
        border-color: var(--p-emerald);
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .text-label {
        font-size: var(--s-font-label);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: var(--s-letter-wide);
        color: var(--p-text-dim);
    }

    /* Modal System */
    .s-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.85);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 999999;
        backdrop-filter: blur(20px);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .s-modal-content {
        background: var(--p-bg);
        width: 90%;
        max-width: 600px;
        max-height: 85vh;
        border-radius: 40px;
        padding: 50px;
        position: relative;
        overflow-y: auto;
        transform: translateY(30px);
        transition: transform 0.4s ease;
        border: 1px solid var(--p-border);
    }

    .s-modal-overlay.active { display: flex; opacity: 1; }
    .s-modal-overlay.active .s-modal-content { transform: translateY(0); }

    .btn-close-modal {
        position: absolute;
        top: 25px;
        right: 25px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--p-bg-sub);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-close-modal:hover { transform: rotate(90deg); background: var(--p-text); color: var(--p-bg); }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--p-emerald); border-radius: 10px; }

    /* Nível Diamante - Refinado */
    .diamond-card {
        background: linear-gradient(135deg, #01261d, #044d3b);
        padding: 30px;
        border-radius: 35px;
        color: white;
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        position: relative;
        overflow: hidden;
    }
    .diamond-card::after {
        content: '';
        position: absolute;
        top: -20%; right: -20%;
        width: 150px; height: 150px;
        background: var(--p-emerald);
        filter: blur(80px);
        opacity: 0.3;
    }

    /* Responsividade Blindada */
    @media (max-width: 1024px) {
        main { padding-top: 140px !important; }
        .grid-layout { 
            grid-template-columns: 1fr !important; 
            gap: 40px !important; 
        }
        aside { position: relative !important; top: 0 !important; }
        header h1 { font-size: 3rem !important; }
        .minimal-card { padding: 20px; }
        .minimal-list-item { padding: 15px; flex-direction: column; align-items: flex-start; gap: 15px; }
        .minimal-list-item > div:last-child { text-align: left !important; width: 100%; border-left: none !important; border-top: 1px solid var(--p-border); pt: 15px; }
        main > div { padding: 0 20px !important; }
    }
</style>

<main style="padding-top: 180px; padding-bottom: 100px;">
    <div style="max-width: 1300px; margin: 0 auto; padding: 0 40px;">
        
        <!-- Minimal Header -->
        <header style="margin-bottom: 60px;">
            <div class="text-label" style="margin-bottom: 20px;">
                Home / Painel Particular
            </div>
            <h1 class="font-heading" style="font-size: var(--s-font-title); line-height: 0.9; margin: 0; font-style: italic;">
                Minha <span style="color: var(--p-emerald);">Escolha</span>
            </h1>
            <p style="font-size: var(--s-font-small); text-transform: uppercase; margin-top: 15px; letter-spacing: 2px;">
                🌿 <span style="opacity: 0.5;">Acompanhando o rastro de</span> <?= e($user_nome) ?>
            </p>
        </header>

        <div class="grid-layout" style="display: grid; grid-template-columns: 350px 1fr; gap: 60px;">
            
            <!-- Perfil Minimalista (Sem Foto) -->
            <aside>
                <div class="minimal-card" style="position: sticky; top: 120px;">
                    <div style="margin-bottom: 40px; border-bottom: 1px solid var(--p-border); padding-bottom: 20px;">
                        <h3 class="font-heading" style="font-size: 28px; margin: 0; line-height: 1.1; color: var(--p-text);"><?= e($user_nome) ?></h3>
                        <div class="text-label" style="color: var(--p-emerald); margin-top: 8px;">Membro Verificado ✦</div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 20px; font-size: var(--s-font-small);">
                        <div>
                            <span class="text-label">Identificação</span>
                            <div style="margin-top: 5px; opacity: 0.8;"><?= ($cliente && $cliente['cpf']) ? e($cliente['cpf']) : 'Pendente' ?></div>
                        </div>
                        <div>
                            <span class="text-label">Endereço de E-mail</span>
                            <div style="margin-top: 5px; opacity: 0.8; word-break: break-all;"><?= e($user_email) ?></div>
                        </div>
                        <a href="perfil-editar.php" style="margin-top: 20px; display: block; border-bottom: 1px solid var(--p-emerald); color: var(--p-emerald); padding-bottom: 8px; text-decoration: none; font-weight: 900; text-transform: uppercase; letter-spacing: 2px;">
                            Configurações ✦
                        </a>
                        <form action="logout.php" method="POST" style="margin-top: 12px;">
                            <input type="hidden" name="csrf" value="logout">
                            <button type="submit" style="
                                width: 100%;
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                background: none;
                                border: none;
                                border-bottom: 1px solid rgba(239,68,68,0.3);
                                color: rgba(239,68,68,0.7);
                                padding-bottom: 8px;
                                cursor: pointer;
                                font-size: 9px;
                                font-weight: 900;
                                text-transform: uppercase;
                                letter-spacing: 2px;
                                font-family: inherit;
                                transition: color 0.3s, border-color 0.3s;
                            "
                            onmouseover="this.style.color='#ef4444'; this.style.borderColor='rgba(239,68,68,0.6)'"
                            onmouseout="this.style.color='rgba(239,68,68,0.7)'; this.style.borderColor='rgba(239,68,68,0.3)'">
                                <i data-lucide="log-out" style="width: 12px; height: 12px;"></i>
                                Encerrar Sessão
                            </button>
                        </form>
                    </div>

                    <div class="diamond-card" style="margin-top: 40px;">
                        <span class="text-label" style="color: white; opacity: 0.6;">Sua Assinatura</span>
                        <div class="font-heading" style="font-size: 24px; margin: 10px 0;">Elite <span style="opacity: 0.5;">Emerald</span></div>
                        <div style="height: 4px; background: rgba(255,255,255,0.1); border-radius: 10px; margin-top: 20px;">
                            <div style="width: 85%; height: 100%; background: white; border-radius: 10px;"></div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Listas Minimalistas -->
            <section>
                
                <!-- Pedidos -->
                <div style="margin-bottom: 80px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; border-bottom: 2px solid var(--p-border); padding-bottom: 15px;">
                        <h2 class="font-heading" style="font-size: 32px; margin: 0; color: var(--p-text);">Pedidos <span style="opacity: 0.3;">Recentes</span></h2>
                        <div class="text-label" style="padding-bottom: 5px; color: var(--p-text);">Total: <?= count($pedidos) ?></div>
                    </div>

                    <div class="pedidos-list">
                        <?php if (empty($pedidos)): ?>
                            <div style="opacity: 0.3; font-style: italic; padding: 40px; border: 1px dashed var(--p-border); border-radius: 20px; text-align: center;">Nenhum registro encontrado.</div>
                        <?php else: ?>
                            <?php foreach ($pedidos as $pd): ?>
                            <div class="minimal-list-item btn-ver-detalhes" data-type="pedido" data-id="<?= $pd['id'] ?>">
                                <div style="display: flex; align-items: center; gap: 20px;">
                                    <div style="font-size: 14px; font-weight: 300; opacity: 0.4;">#<?= $pd['id'] ?></div>
                                    <div style="font-weight: 800; font-size: 14px;"><?= formatarPreco((float)$pd['total']) ?></div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 40px;">
                                    <div style="text-align: right;">
                                        <div class="text-label">Data</div>
                                        <div style="font-weight: 700; font-size: 11px;"><?= date('d/m/Y', strtotime($pd['criado_em'])) ?></div>
                                    </div>
                                    <div style="width: 100px; text-align: center; border-left: 1px solid var(--p-border);">
                                        <span style="font-size: 8px; font-weight: 900; text-transform: uppercase; color: var(--p-emerald);"><?= e($pd['status'] ?? 'Faturado') ?></span>
                                    </div>
                                    <i data-lucide="chevron-right" style="width: 16px; opacity: 0.2;"></i>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Agendamentos -->
                <div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; border-bottom: 2px solid var(--p-border); padding-bottom: 15px;">
                        <h2 class="font-heading" style="font-size: 32px; margin: 0; color: var(--p-text);">Sessões <span style="opacity: 0.3;">Marcadas</span></h2>
                    </div>

                    <div class="agendamentos-list">
                        <?php if (empty($agendamentos)): ?>
                            <div style="opacity: 0.3; font-style: italic; padding: 40px; border: 1px dashed var(--p-border); border-radius: 20px; text-align: center;">Agenda livre por enquanto.</div>
                        <?php else: ?>
                            <?php foreach ($agendamentos as $ag): ?>
                            <div class="minimal-list-item btn-ver-detalhes" data-type="agendamento" data-id="<?= $ag['id'] ?>">
                                <div style="display: flex; align-items: center; gap: 20px;">
                                    <div style="width: 40px; height: 40px; background: var(--p-bg-sub); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--p-emerald);">
                                        <i data-lucide="sparkles" style="width: 18px;"></i>
                                    </div>
                                    <div>
                                        <div class="text-label" style="color: var(--p-emerald);"><?= e($ag['nome_servico']) ?></div>
                                        <div style="font-weight: 800; font-size: 13px;"><?= date('d M', strtotime($ag['data'])) ?> às <?= substr((string)$ag['hora'], 0, 5) ?></div>
                                    </div>
                                </div>
                                <div style="display: flex; align-items: center; gap: 30px;">
                                    <div style="text-align: right; background: var(--p-text); color: var(--p-bg); padding: 5px 12px; border-radius: 8px; font-size: 8px; font-weight: 900;"><?= e($ag['status']) ?></div>
                                    <i data-lucide="chevron-right" style="width: 16px; opacity: 0.2;"></i>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            </section>
        </div>
    </div>
</main>

<!-- Modal Premium de Detalhes -->
<div class="s-modal-overlay" id="modalDetalhes">
    <div class="s-modal-content">
        <div class="btn-close-modal" id="closeModal"><i data-lucide="x" style="width: 16px;"></i></div>
        <div id="modalBody">
            <div style="text-align: center; padding: 40px;">
                <div class="animate-spin" style="width: 30px; height: 30px; border: 2px solid var(--p-border); border-top-color: var(--p-emerald); border-radius: 50%; margin: 0 auto;"></div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();

        // Lógica de Detalhes via AJAX
        $('.btn-ver-detalhes').on('click', function() {
            const id = $(this).data('id');
            const type = $(this).data('type');
            
            $('#modalBody').html(`
                <div style="text-align: center; padding: 60px;">
                    <div class="loading-spinner" style="width: 40px; height: 40px; border: 3px solid rgba(16,185,129,0.1); border-top-color: var(--p-emerald); border-radius: 50%; margin: 0 auto; animation: spin 0.8s linear infinite;"></div>
                    <p class="text-label" style="margin-top: 20px;">Lendo rastro digital...</p>
                </div>
            `);
            $('#modalDetalhes').addClass('active');

            const endpoint = `painel-cliente.php?acao=get_${type}&id=${id}`;
            
            $.getJSON(endpoint, (res) => {
                if (res.success) {
                    let html = '';
                    if (type === 'pedido') {
                        html = renderPedido(res.data);
                    } else {
                        html = renderAgendamento(res.data);
                    }
                    $('#modalBody').hide().html(html).fadeIn(500);
                    lucide.createIcons();
                } else {
                    $('#modalBody').html(`<div style="padding: 40px; text-align: center; color: red;">${res.error}</div>`);
                }
            });
        });

        $('#closeModal').on('click', () => {
            $('#modalDetalhes').removeClass('active');
        });

        // Clique fora para fechar tbm
        $('#modalDetalhes').on('click', function(e) {
            if (e.target === this) $('#modalDetalhes').removeClass('active');
        });

        function renderPedido(p) {
            return `
                <div class="text-label" style="margin-bottom: 40px;">Rastro de Compra #${p.id}</div>
                <h2 class="font-heading" style="font-size: 32px; margin-bottom: 10px;">Dossiê do <span style="color: var(--p-emerald)">Pedido</span></h2>
                <div style="font-size: 11px; color: var(--p-text-dim); margin-bottom: 40px;">Efetuado em ${moment(p.criado_em).format('DD/MM/YYYY [às] HH:mm')}</div>
                
                <div style="display: flex; flex-direction: column; gap: 20px; border-top: 1px solid var(--p-border); padding-top: 30px;">
                    ${p.itens.map(item => `
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="width: 45px; height: 45px; background: var(--p-bg-sub); border-radius: 12px; overflow: hidden;">
                                    <img src="${item.produto_img ? item.produto_img : 'public/img/placeholder.png'}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div style="font-weight: 700;">${item.quantidade}x ${item.produto_nome}</div>
                            </div>
                            <div style="font-weight: 800; opacity: 0.6;">R$ ${parseFloat(item.preco_unitario).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</div>
                        </div>
                    `).join('')}
                </div>

                <div style="margin-top: 50px; background: var(--p-bg-sub); padding: 30px; border-radius: 25px; display: flex; justify-content: space-between; align-items: center;">
                    <div class="text-label">Valor do Investimento</div>
                    <div style="font-size: 24px; font-weight: 900; color: var(--p-emerald);">R$ ${parseFloat(p.total).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</div>
                </div>
            `;
        }

        function renderAgendamento(a) {
            return `
                <div class="text-label" style="margin-bottom: 40px;">Rastro de Reserva</div>
                <h2 class="font-heading" style="font-size: 32px; margin-bottom: 10px;">Detalhes do <span style="color: var(--p-emerald)">Ritual</span></h2>
                <div style="font-size: 11px; opacity: 0.5; margin-bottom: 40px;">ID do Encontro: #${a.id}</div>

                <div style="background: var(--p-bg-sub); padding: 30px; border-radius: 25px; margin-bottom: 30px; display: flex; align-items: center; gap: 20px;">
                    <div style="width: 60px; height: 60px; background: var(--p-card); border-radius: 15px; overflow: hidden; display: flex; align-items: center; justify-content: center; border: 1px solid var(--p-border);">
                        ${a.servico_img ? `<img src="${a.servico_img}" style="width: 100%; height: 100%; object-fit: cover;">` : `<i data-lucide="sparkles" style="color: var(--p-emerald); width: 30px; height: 30px;"></i>`}
                    </div>
                    <div>
                        <div class="text-label" style="color: var(--p-emerald);">Tratamento Escolhido</div>
                        <div style="font-weight: 800; font-size: 18px;">${a.nome_servico}</div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="minimal-card" style="padding: 20px;">
                        <div class="text-label">Agendado Para</div>
                        <div style="font-weight: 800; font-size: 14px; margin-top: 5px;">${moment(a.data).format('DD/MM/YYYY')}</div>
                    </div>
                    <div class="minimal-card" style="padding: 20px;">
                        <div class="text-label">Horário</div>
                        <div style="font-weight: 800; font-size: 14px; margin-top: 5px;">${a.hora.substring(0, 5)} h</div>
                    </div>
                </div>

                <div style="margin-top: 40px; padding: 20px; border: 1px dashed var(--p-border); border-radius: 20px; text-align: center;">
                    <div class="text-label" style="margin-bottom: 10px;">Status Atual</div>
                    <div style="color: var(--p-emerald); font-weight: 900; letter-spacing: 2px;">● ${a.status}</div>
                </div>
            `;
        }
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

<?php include 'includes/footer.php'; ?>
