<?php
$paginaAtual = 'perfil';
include dirname(__DIR__) . '/cliente/dashboard_layout.php';
?>
<div style="padding: 2rem;">
    <h1 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 0.5rem; color: var(--brand-primary);">
        Meu <span style="font-style: italic;">Perfil</span>
    </h1>
    <p style="color: #666; margin-bottom: 2rem;">Atualize suas informações pessoais</p>

    <div style="background: white; border: 1px solid #eee; border-radius: 16px; padding: 2rem; max-width: 600px;">
        <form id="perfilForm">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #666; text-transform: uppercase; margin-bottom: 0.5rem;">Nome Completo</label>
                <input type="text" name="nome" value="<?= e($usuario['nome'] ?? '') ?>" class="form-input" style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #ddd; border-radius: 12px; font-size: 1rem;" required>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #666; text-transform: uppercase; margin-bottom: 0.5rem;">E-mail</label>
                <input type="email" value="<?= e($usuario['email'] ?? '') ?>" class="form-input" style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #ddd; border-radius: 12px; font-size: 1rem; background: #f5f5f5;" disabled>
                <p style="font-size: 0.75rem; color: #999; margin-top: 0.5rem;">O e-mail não pode ser alterado</p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #666; text-transform: uppercase; margin-bottom: 0.5rem;">CPF</label>
                <input type="text" value="<?= e($usuario['cpf'] ?? '') ?>" class="form-input" style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #ddd; border-radius: 12px; font-size: 1rem; background: #f5f5f5;" disabled>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-size: 0.8rem; font-weight: 700; color: #666; text-transform: uppercase; margin-bottom: 0.5rem;">Telefone</label>
                <input type="tel" name="telefone" value="<?= e($usuario['telefone'] ?? '') ?>" class="form-input" placeholder="(00) 00000-0000" style="width: 100%; padding: 0.875rem 1rem; border: 1px solid #ddd; border-radius: 12px; font-size: 1rem;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 1rem; background: var(--brand-cta); color: white; border: none; border-radius: 30px; font-weight: 700; font-size: 0.875rem; text-transform: uppercase; cursor: pointer;">
                <span>Salvar Alterações</span>
                <i data-lucide="save" style="width: 18px;"></i>
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('perfilForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.set('acao', 'atualizar_perfil');

    const btn = e.target.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<span>Salvando...</span>';

    try {
        const res = await fetch('cliente.php', { method: 'POST', body: formData });
        const json = await res.json();
        if (json.success) {
            alert('Perfil atualizado com sucesso!');
        } else {
            alert(json.error || 'Erro ao atualizar');
        }
    } catch (err) {
        alert('Erro de comunicação');
    }

    btn.disabled = false;
    btn.innerHTML = '<span>Salvar Alterações</span><i data-lucide="save" style="width: 18px;"></i>';
    lucide.createIcons();
});
</script>

<?php include dirname(__DIR__, 2) . '/includes/footer.php'; ?>