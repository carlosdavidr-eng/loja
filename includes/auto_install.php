<?php
/**
 * 🛡️ Guard de Auto-Instalação — Loja
 *
 * Inclua este arquivo NO TOPO de qualquer ponto de entrada público
 * (index.php, loja.php, agendamento.php, etc.) para garantir que
 * o banco de dados esteja migrado antes de servir qualquer página.
 *
 * Lógica:
 *  - Se storage/install.lock existir → banco já migrado, continua normal.
 *  - Se NÃO existir → redireciona para install.php automaticamente.
 */

$_lockPath = __DIR__ . '/../storage/install.lock';

if (!file_exists($_lockPath)) {
    // Calcula o caminho correto para install.php relativo ao document root
    $installUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
                . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
                . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/install.php';

    // Para subdiretórios como /admin/, sobe um nível
    $installUrl = preg_replace('#/admin(/.*)?$#', '/install.php', $installUrl);

    header('Location: ' . $installUrl);
    exit;
}

unset($_lockPath);
