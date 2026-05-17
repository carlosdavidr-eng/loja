<?php
$current_page = basename($_SERVER['SCRIPT_NAME']);
$nav_items = [
    'index.php' => ['icon' => 'layout-dashboard', 'label' => 'DASHBOARD'],
    'agendamentos.php' => ['icon' => 'calendar', 'label' => 'AGENDAMENTOS'],
    'tratamentos.php' => ['icon' => 'activity', 'label' => 'TRATAMENTOS'],
    'pagamentos.php' => ['icon' => 'banknote', 'label' => 'PAGAMENTOS'],
    'pedidos.php' => ['icon' => 'shopping-bag', 'label' => 'PEDIDOS'],
    'clientes.php' => ['icon' => 'users-round', 'label' => 'CLIENTES / PF'],
    'profissionais.php' => ['icon' => 'user-square-2', 'label' => 'EQUIPE'],
    'usuarios.php' => ['icon' => 'shield-check', 'label' => 'ADMINISTRADORES'],
    'produtos.php' => ['icon' => 'package', 'label' => 'PRODUTOS'],
    'midia.php' => ['icon' => 'images', 'label' => 'BIBLIOTECA'],
    'categorias.php' => ['icon' => 'tags', 'label' => 'CATEGORIAS'],
    'banners.php' => ['icon' => 'image', 'label' => 'BANNERS']
];
?>
<!-- Global Mobile Header -->
<header class="lg:hidden h-20 bg-header backdrop-blur-md border-b border-main px-6 flex items-center justify-between sticky top-0 z-[40]">
    <span class="font-bold text-[13px] uppercase tracking-widest text-main">Área <span class="text-brand-primary">Administrativa</span></span>
    
    <div class="flex items-center gap-3">
        <!-- Theme Toggle Mobile -->
        <button id="theme-toggle-mobile" class="btn-theme-toggle w-12 h-12 glass-elite rounded-xl flex items-center justify-center text-muted hover:text-brand-primary transition-all">
            <span class="relative w-5 h-5 flex items-center justify-center">
                <i data-lucide="moon" class="w-5 h-5 theme-icon-moon absolute"></i>
                <i data-lucide="sun" class="w-5 h-5 theme-icon-sun absolute"></i>
            </span>
        </button>

        <button onclick="toggleSidebar()" class="w-12 h-12 glass-elite rounded-xl flex items-center justify-center">
            <i data-lucide="menu" class="w-6 h-6 text-brand-primary"></i>
        </button>
    </div>
</header>

<div id="backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-overlay backdrop-blur-sm z-[45] hidden lg:hidden"></div>

<aside id="sidebar" class="sidebar p-8 flex flex-col gap-10 fixed lg:sticky top-0 h-screen overflow-y-auto sidebar-bg backdrop-blur-xl border-r sidebar-border w-[280px] z-[50] transition-transform duration-500 cubic-bezier(0.4, 0, 0.2, 1) -translate-x-full lg:translate-x-0">
    <!-- Glow Effect Background -->
    <div class="absolute top-0 left-0 w-full h-64 bg-brand-primary/5 blur-[100px] -z-10 pointer-events-none"></div>
        <div class="flex items-center justify-between mb-2">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-brand-primary rounded-xl flex items-center justify-center text-brand-dark shrink-0 shadow-lg shadow-brand-primary/20">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
            <div class="flex flex-col">
                <div class="flex flex-col mb-1">
                    <span class="font-bold sidebar-text text-base uppercase tracking-widest leading-tight">Área</span>
                    <span class="font-black sidebar-text opacity-90 text-[10px] uppercase tracking-[0.2em] leading-tight">Administrativa</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[6px] text-brand-primary tracking-[0.3em] uppercase font-black opacity-60">Especialista:</span>
                    <span class="text-[8px] text-brand-primary tracking-[0.1em] uppercase font-black truncate max-w-[130px]">
                        <?php echo isset($_SESSION['user_nome']) ? htmlspecialchars($_SESSION['user_nome']) : 'Administradora'; ?>
                    </span>
                </div>
            </div>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden text-muted hover:text-brand-primary transition-colors"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>

    <!-- Theme Toggle (Top Position for Visibility) -->
    <button class="btn-theme-toggle flex items-center gap-4 px-6 py-4 rounded-2xl border border-main bg-main/5 hover:bg-brand-primary/5 sidebar-text hover:text-brand-primary transition-all text-[9px] font-black uppercase tracking-[0.2em] group">
        <span class="relative w-4 h-4 flex items-center justify-center shrink-0">
            <i data-lucide="moon" class="w-4 h-4 theme-icon-moon absolute group-hover:text-brand-primary transition-colors"></i>
            <i data-lucide="sun" class="w-4 h-4 theme-icon-sun absolute group-hover:text-brand-primary transition-colors"></i>
        </span>
        <span>Alternar Tema</span>
    </button>

    <nav class="flex flex-col gap-2 text-[9px] font-black uppercase tracking-[0.2em] text-muted">
        <?php foreach ($nav_items as $url => $item): ?>
            <?php 
            $isActive = ($current_page === $url); 
            $activeClass = $isActive 
                ? 'bg-brand-primary/10 text-brand-primary border-brand-primary/20 shadow-[0_0_20px_rgba(16,185,129,0.1)]' 
                : 'hover:bg-brand-primary/5 sidebar-text hover:text-brand-primary transition-all group border-transparent';
            $iconColor = $isActive ? 'text-brand-primary' : 'sidebar-text group-hover:text-brand-primary transition-colors';
            ?>
            <a href="<?php echo $url; ?>" class="flex items-center gap-4 px-6 py-4 rounded-2xl border <?php echo $activeClass; ?> relative overflow-hidden">
                <?php if ($isActive): ?>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-brand-primary rounded-r-full"></div>
                <?php endif; ?>
                <i data-lucide="<?php echo $item['icon']; ?>" class="w-4 h-4 <?php echo $iconColor; ?> group-hover:scale-110 transition-transform"></i> 
                <span class="relative z-10"><?php echo $item['label']; ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    
    <div class="mt-auto flex flex-col gap-2">
        <a href="../logout.php" class="flex items-center justify-center gap-3 w-full py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-red-500/10 text-red-500 transition-all">
            <i data-lucide="log-out" class="w-4 h-4"></i> Encerrar Sessão
        </a>
    </div>
</aside>

<script>
/**
 * 🌿 Loja - Central Admin Scripts
 * Sidebar Toggle & Theme Control
 */
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    
    if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    }
}

// Theme Toggle Logic for Admin
document.addEventListener('DOMContentLoaded', () => {
    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        document.body.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    // Toggle event for all theme buttons
    $(document).on('click', '.btn-theme-toggle', function() {
        const current = document.documentElement.getAttribute('data-theme') || 'light';
        const newTheme = (current === 'dark') ? 'light' : 'dark';
        
        document.documentElement.classList.remove('no-transitions');
        applyTheme(newTheme);

        // Se estivermos no dashboard, atualiza os gráficos para aplicar o novo contraste
        if (typeof atualizarPainel === 'function') {
            atualizarPainel();
        }
    });

    // Inicialização do Lucide para os novos ícones injetados
    if (typeof lucide !== 'undefined') lucide.createIcons();
});
</script>
