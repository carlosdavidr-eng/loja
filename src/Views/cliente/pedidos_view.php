<?php
$paginaAtual = 'pedidos';
include dirname(__DIR__) . '/cliente/dashboard_layout.php';
?>
<div style="padding: 2rem;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 0.5rem; color: var(--brand-primary);">
        Meus <span style="font-style: italic;">Pedidos</span>
    </h1>
    <p style="color: #666; margin-bottom: 2rem;">Histórico completo dos seus pedidos</p>

    <?php if (empty($pedidos)): ?>
        <div style="background: #f9f9f9; border-radius: 16px; padding: 3rem; text-align: center;">
            <div style="width: 64px; height: 64px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i data-lucide="shopping-bag" style="width: 32px; color: #999;"></i>
            </div>
            <p style="color: #666;">Nenhum pedido encontrado</p>
            <a href="<?= BASE_URL ?>loja.php" style="display: inline-block; margin-top: 1rem; background: var(--brand-primary); color: white; padding: 0.75rem 1.5rem; border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 0.875rem;">Ver Produtos</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($pedidos as $pd): ?>
                <div class="btn-ver-detalhes" data-type="pedido" data-id="<?= $pd['id'] ?>" style="background: white; border: 1px solid #eee; border-radius: 16px; padding: 1.5rem; cursor: pointer; transition: all 0.2s;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                        <div>
                            <div style="font-weight: 700; font-size: 1.1rem; color: #333;">Pedido #<?= $pd['id'] ?></div>
                            <div style="font-size: 0.875rem; color: #666; margin-top: 0.25rem;"><?= date('d/m/Y à\s H:i', strtotime($pd['criado_em'])) ?></div>
                        </div>
                        <div style="background: var(--bg-cream); padding: 0.5rem 1rem; border-radius: 20px;">
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--brand-primary); text-transform: uppercase;"><?= e($pd['status'] ?? 'Pago') ?></span>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid #eee;">
                        <div style="font-size: 0.875rem; color: #666;">
                            <?= e($pd['cliente_email']) ?>
                        </div>
                        <div style="font-size: 1.25rem; font-weight: 700; color: var(--brand-primary);">
                            R$ <?= number_format($pd['total'], 2, ',', '.') ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal -->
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

<script>
document.querySelectorAll('.btn-ver-detalhes').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        const type = btn.dataset.type;
        document.getElementById('modalDetalhes').style.display = 'flex';
        
        fetch(`cliente.php?acao=get_${type}&id=${id}`)
            .then(r => r.json())
            .then(res => {
                const html = res.success ? renderPedido(res.data) : `<p style="color: red;">${res.error}</p>`;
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
</script>

<?php include dirname(__DIR__, 2) . '/includes/footer.php'; ?>