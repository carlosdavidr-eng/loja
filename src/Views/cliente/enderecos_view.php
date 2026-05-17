<?php
$paginaAtual = 'enderecos';
include dirname(__DIR__) . '/cliente/dashboard_layout.php';
?>
<div style="padding: 2rem;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 0.5rem; color: var(--brand-primary);">
        Meus <span style="font-style: italic;">Endereços</span>
    </h1>
    <p style="color: #666; margin-bottom: 2rem;">Gerencie seus endereços de entrega</p>

    <!-- Formulário de novo endereço -->
    <div style="background: white; border: 1px solid #eee; border-radius: 16px; padding: 1.5rem; margin-bottom: 2rem; max-width: 600px;">
        <h3 style="font-size: 1rem; font-weight: 700; color: #333; margin-bottom: 1rem;">Adicionar Novo Endereço</h3>
        <form id="enderecoForm">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <input type="text" name="rua" placeholder="Rua/Avenida" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 12px;" required>
                </div>
                <div>
                    <input type="text" name="numero" placeholder="Número" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 12px;" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <input type="text" name="bairro" placeholder="Bairro" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 12px;" required>
                </div>
                <div>
                    <input type="text" name="cep" placeholder="CEP" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 12px;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <input type="text" name="cidade" placeholder="Cidade" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 12px;" required>
                </div>
                <div>
                    <input type="text" name="estado" placeholder="Estado" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 12px;" required>
                </div>
            </div>
            <div style="margin-bottom: 1rem;">
                <input type="text" name="complemento" placeholder="Complemento (opcional)" class="form-input" style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 12px;">
            </div>
            <button type="submit" style="background: var(--brand-primary); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 30px; font-weight: 700; font-size: 0.875rem; cursor: pointer;">
                Adicionar Endereço
            </button>
        </form>
    </div>

    <!-- Lista de endereços -->
    <?php if (empty($enderecos)): ?>
        <div style="background: #f9f9f9; border-radius: 16px; padding: 3rem; text-align: center; max-width: 600px;">
            <div style="width: 64px; height: 64px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i data-lucide="map-pin" style="width: 32px; color: #999;"></i>
            </div>
            <p style="color: #666;">Nenhum endereço cadastrado</p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem;">
            <?php foreach ($enderecos as $end): ?>
                <div style="background: white; border: 1px solid #eee; border-radius: 16px; padding: 1.5rem; position: relative;">
                    <button onclick="excluirEndereco(<?= $end['id'] ?>)" style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; cursor: pointer; color: #999;">
                        <i data-lucide="trash-2" style="width: 18px;"></i>
                    </button>
                    <div style="font-weight: 700; color: #333; margin-bottom: 0.5rem;">
                        <?= e($end['rua']) ?>, <?= e($end['numero']) ?>
                    </div>
                    <div style="color: #666; font-size: 0.9rem;">
                        <?= e($end['bairro']) ?><br>
                        <?= e($end['cidade']) ?> - <?= e($end['estado']) ?><br>
                        <?= e($end['cep']) ?>
                        <?php if ($end['complemento']): ?>
                            <br><?= e($end['complemento']) ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('enderecoForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.set('acao', 'salvar_endereco');

    try {
        const res = await fetch('cliente.php', { method: 'POST', body: formData });
        const json = await res.json();
        if (json.success) {
            alert('Endereço adicionado com sucesso!');
            location.reload();
        } else {
            alert(json.error || 'Erro ao adicionar');
        }
    } catch (err) {
        alert('Erro de comunicação');
    }
});

function excluirEndereco(id) {
    if (!confirm('Tem certeza que deseja excluir este endereço?')) return;
    
    const formData = new FormData();
    formData.set('acao', 'excluir_endereco');
    formData.set('id', id);

    fetch('cliente.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(json => {
            if (json.success) {
                location.reload();
            } else {
                alert(json.error || 'Erro ao excluir');
            }
        });
}
</script>

<?php include dirname(__DIR__, 2) . '/includes/footer.php'; ?>