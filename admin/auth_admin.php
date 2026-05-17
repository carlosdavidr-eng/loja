<?php
/**
 * 🔐 Loja - Middleware de Segurança Administrativa
 * Este arquivo BLOQUEIA qualquer acesso de usuários que não sejam admins.
 * Deve ser incluído no topo de todos os entrypoints da pasta /admin.
 */

// 1. Garantir que a sessão e configurações básicas estejam carregadas
// O inclusive via db.php -> config.php já inicia a sessão, mas por segurança reforçamos
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Trava de Segurança: Somente Nível 'admin' passa
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_level']) || $_SESSION['user_level'] !== 'admin') {
    
    // Registrar tentativa de acesso não autorizado para auditoria
    $user_info = isset($_SESSION['user_nome']) ? $_SESSION['user_nome'] . " (ID: " . $_SESSION['user_id'] . ")" : "Usuário Anônimo";
    $url_tentativa = $_SERVER['REQUEST_URI'] ?? 'URL Desconhecida';
    
    if (function_exists('registrar_log')) {
        registrar_log("🚨 TENTATIVA DE ACESSO NEGADA: $user_info tentou acessar $url_tentativa");
    }
    
    // Expulsar para o login
    header('Location: ' . (defined('BASE_URL') ? BASE_URL : '../') . 'login.php?error=acesso_negado');
    exit;
}

// Sucesso: O usuário passou na verificação.
