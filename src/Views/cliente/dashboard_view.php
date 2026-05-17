<?php
$paginaAtual = 'index';
include dirname(__DIR__) . '/cliente/dashboard_layout.php';
?>
<div style="padding: 2rem;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 0.5rem; color: var(--brand-primary);">
        Bem-vinda, <span style="font-style: italic;"><?= e($_SESSION['user_nome']) ?></span>
    </h1>
    <p style="color: #666; margin-bottom: 2rem;">Acompanhe seus pedidos e agendamentos</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div style="background: var(--bg-cream); border-radius: 16px; padding: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 48px; height: 48px; background: var(--brand-primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i data-lucide="shopping-bag" style="width: 24px;"></i>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: #666; text-transform: uppercase; font-weight: 700;">Pedidos</div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: var(--brand-primary);"><?= count($pedidosRecentes) ?></div>
                </div>
            </div>
        </div>
        <div style="background: var(--bg-cream); border-radius: 16px; padding: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 48px; height: 48px; background: var(--brand-cta); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i data-lucide="calendar" style="width: 24px;"></i>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: #666; text-transform: uppercase; font-weight: 700;">Agendamentos</div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: var(--brand-cta);"><?= count($agendamentosRecentes) ?></div>
                </div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #333;">Pedidos Recentes</h2>
                <a href="<?= BASE_URL ?>cliente.php?acao=pedidos" style="color: var(--brand-primary); font-size: 0.875rem; font-weight: 600;">Ver todos</a>
            </div>
            <?php if (empty($pedidosRecentes)): ?>
                <div style="background: #f9f9f9; border-radius: 12px; padding: 2rem; text-align: center; color: #999;">
                    Nenhum pedido encontrado
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <?php foreach ($pedidosRecentes as $pd): ?>
                        <div class="btn-ver-detalhes" data-type="pedido" data-id="<?= $pd['id'] ?>" style="background: white; border: 1px solid #eee; border-radius: 12px; padding: 1rem; display: flex; justify-content: space-between; align-items: center; cursor: pointer; transition: all 0.2s;">
                            <div>
                                <div style="font-weight: 700; color: #333;">#<?= $pd['id'] ?></div>
                                <div style="font-size: 0.8rem; color: #666;"><?= date('d/m/Y', strtotime($pd['criado_em'])) ?></div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 700; color: var(--brand-primary);">R$ <?= number_format($pd['total'], 2, ',', '.') ?></div>
                                <div style="font-size: 0.75rem; color: var(--brand-cta); font-weight: 600; text-transform: uppercase;"><?= e($pd['status'] ?? 'Pago') ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #333;">Próximos Agendamentos</h2>
                <a href="<?= BASE_URL ?>cliente.php?acao=agendamentos" style="color: var(--brand-primary); font-size: 0.875rem; font-weight: 600;">Ver todos</a>
            </div>
            <?php if (empty($agendamentosRecentes)): ?>
                <div style="background: #f9f9f9; border-radius: 12px; padding: 2rem; text-align: center; color: #999;">
                    Nenhum agendamento encontrado
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <?php foreach ($agendamentosRecentes as $ag): ?>
                        <div class="btn-ver-detalhes" data-type="agendamento" data-id="<?= $ag['id'] ?>" style="background: white; border: 1px solid #eee; border-radius: 12px; padding: 1rem; display: flex; justify-content: space-between; align-items: center; cursor: pointer; transition: all 0.2s;">
                            <div>
                                <div style="font-weight: 700; color: #333;"><?= e($ag['nome_servico']) ?></div>
                                <div style="font-size: 0.8rem; color: #666;"><?= date('d/m/Y', strtotime($ag['data'])) ?> às <?= substr($ag['hora'], 0, 5) ?></div>
                            </div>
                            <div style="background: var(--brand-cta); color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase;">
                                <?= e($ag['status']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de Detalhes -->
<div class="modal-overlay" id="modalDetalhes" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; border-radius: 20px; padding: 2rem; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative;">
        <button onclick="document.getElementById('modalDetalhes').style.display='none'" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; cursor: pointer;">
            <i data-lucide="x"></i>
        </button>
        <div id="modalBody" style="text-align: center; padding: 2rem;">
            <div style="width: 40px; height: 40px; border: 3px solid #eee; border-top-color: var(--brand-primary); border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto;"></div>
        </div>
    </div>
</div>

<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
<script>
document.querySelectorAll('.btn-ver-detalhes').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const type = btn.dataset.type;
        document.getElementById('modalDetalhes').style.display = 'flex';
        
        fetch(`cliente.php?acao=get_${type}&id=${id}`)
            .then(r => r.json())
            .then(res => {
                const html = res.success ? (type === 'pedido' ? renderPedido(res.data) : renderAgendamento(res.data)) : `<p style="color: red;">${res.error}</p>`;
                document.getElementById('modalBody').innerHTML = html;
                lucide.createIcons();
            });
    });
});

function renderPedido(p) {
    return `
        <h3 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--brand-primary);">Pedido #${p.id}</h3>
        <p style="color: #666; font-size: 0.875rem; margin-bottom: 1.5rem;">${new Date(p.criado_em).toLocaleDateString('pt-BR')}</p>
        <div style="text-align: left; border-top: 1px solid #eee; padding-top: 1rem;">
            ${p.itens.map(item => `
                <div style="display: flex; justify-content: space-between; padding: 0.5rem 0;">
                    <span>${item.quantidade}x ${item.produto_nome}</span>
                    <span style="font-weight: 600;">R$ ${parseFloat(item.preco_unitario).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                </div>
            `).join('')}
        </div>
        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #eee; display: flex; justify-content: space-between; font-weight: 700; font-size: 1.1rem;">
            <span>Total</span>
            <span style="color: var(--brand-primary);">R$ ${parseFloat(p.total).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
        </div>
    `;
}

function renderAgendamento(a) {
    return `
        <h3 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--brand-primary);">${a.nome_servico}</h3>
        <p style="color: #666; font-size: 0.875rem; margin-bottom: 1.5rem;">Agendamento #${a.id}</p>
        <div style="text-align: left; background: #f9f9f9; padding: 1rem; border-radius: 12px;">
            <p><strong>Data:</strong> ${new Date(a.data).toLocaleDateString('pt-BR')}</p>
            <p><strong>Horário:</strong> ${a.hora.substring(0, 5)}</p>
            <p><strong>Status:</strong> <span style="color: var(--brand-cta); font-weight: 600;">${a.status}</span></p>
        </div>
    `;
}

document.getElementById('modalDetalhes').addEventListener('click', (e) => {
    if (e.target.id === 'modalDetalhes') e.target.style.display = 'none';
});
</script>

<?php include dirname(__DIR__, 2) . '/includes/footer.php'; ?>