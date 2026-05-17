<?php
/**
 * Layout base para área do cliente
 * Sidebar fixa com navegação
 */
$paginaAtual = $paginaAtual ?? 'index';
?>
<style>
    :root {
        --brand-primary: #3D2B1F;
        --brand-cta: #CD7F32;
        --bg-cream: #FAF7F2;
        --bg-off-white: #F9F9F9;
        --sidebar-width: 280px;
    }
    .cliente-layout {
        display: flex;
        min-height: 100vh;
        padding-top: 100px;
    }
    .sidebar {
        width: var(--sidebar-width);
        background: white;
        border-right: 1px solid #eee;
        position: fixed;
        top: 100px;
        left: 0;
        bottom: 0;
        padding: 2rem 1.5rem;
        overflow-y: auto;
    }
    .sidebar-logo {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #eee;
    }
    .sidebar-logo img {
        height: 40px;
    }
    .sidebar-user {
        text-align: center;
        margin-bottom: 2rem;
    }
    .sidebar-user-name {
        font-weight: 700;
        font-size: 1.1rem;
        color: #333;
    }
    .sidebar-user-email {
        font-size: 0.8rem;
        color: #666;
        margin-top: 0.25rem;
    }
    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1rem;
        border-radius: 12px;
        text-decoration: none;
        color: #666;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
    }
    .sidebar-link:hover {
        background: var(--bg-cream);
        color: var(--brand-primary);
    }
    .sidebar-link.active {
        background: var(--brand-primary);
        color: white;
    }
    .sidebar-link svg {
        width: 20px;
        height: 20px;
    }
    .sidebar-divider {
        height: 1px;
        background: #eee;
        margin: 1rem 0;
    }
    .content-area {
        flex: 1;
        margin-left: var(--sidebar-width);
        padding: 2rem 3rem;
        min-height: calc(100vh - 100px);
    }
    @media (max-width: 1024px) {
        .sidebar {
            display: none;
        }
        .content-area {
            margin-left: 0;
            padding: 1.5rem;
        }
    }
    .cliente-header-mobile {
        display: none;
        background: white;
        padding: 1rem;
        border-bottom: 1px solid #eee;
        position: fixed;
        top: 60px;
        left: 0;
        right: 0;
        z-index: 100;
    }
    @media (max-width: 1024px) {
        .cliente-header-mobile {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cliente-layout {
            padding-top: 140px;
        }
    }
</style>

<div class="cliente-layout">
    <!-- Sidebar Desktop -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <a href="<?= BASE_URL ?>">
                <img src="<?= BASE_URL ?>public/logo-athos-artes.svg" alt="Loja">
            </a>
        </div>
        <div class="sidebar-user">
            <div class="sidebar-user-name"><?= e($_SESSION['user_nome']) ?></div>
            <div class="sidebar-user-email"><?= e($_SESSION['user_email']) ?></div>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>cliente.php" class="sidebar-link <?= $paginaAtual === 'index' ? 'active' : '' ?>">
                <i data-lucide="layout-dashboard"></i>
                Dashboard
            </a>
            <a href="<?= BASE_URL ?>cliente.php?acao=pedidos" class="sidebar-link <?= $paginaAtual === 'pedidos' ? 'active' : '' ?>">
                <i data-lucide="shopping-bag"></i>
                Meus Pedidos
            </a>
            <a href="<?= BASE_URL ?>cliente.php?acao=agendamentos" class="sidebar-link <?= $paginaAtual === 'agendamentos' ? 'active' : '' ?>">
                <i data-lucide="calendar"></i>
                Agendamentos
            </a>
            <a href="<?= BASE_URL ?>cliente.php?acao=enderecos" class="sidebar-link <?= $paginaAtual === 'enderecos' ? 'active' : '' ?>">
                <i data-lucide="map-pin"></i>
                Endereços
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>perfil-editar.php" class="sidebar-link <?= $paginaAtual === 'perfil' ? 'active' : '' ?>">
                <i data-lucide="user"></i>
                Meu Perfil
            </a>
            <form action="<?= BASE_URL ?>logout.php" method="POST" style="margin: 0;">
                <input type="hidden" name="csrf" value="logout">
                <button type="submit" class="sidebar-link" style="width: 100%; border: none; background: none; cursor: pointer; text-align: left;">
                    <i data-lucide="log-out"></i>
                    Sair
                </button>
            </form>
        </nav>
    </aside>

    <!-- Header Mobile -->
    <div class="cliente-header-mobile">
        <span style="font-weight: 700; color: var(--brand-primary);">Olá, <?= e($_SESSION['user_nome']) ?></span>
        <a href="<?= BASE_URL ?>cliente.php" style="color: var(--brand-primary);">
            <i data-lucide="home" style="width: 24px;"></i>
        </a>
    </div>

    <!-- Área de Conteúdo -->
    <main class="content-area">