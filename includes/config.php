<?php
/**
 * 🛒 Loja - Configurações Gerais
 * Suporte Multi-Ambiente: Local (XAMPP) e Produção (Hostinger)
 */
declare(strict_types=1);

require_once 'env_loader.php';

// =====================================================
// DETECÇÃO AUTOMÁTICA DE AMBIENTE (Local / Produção)
// =====================================================
$_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$_isProducao = (strpos($_host, 'loja.appsoftbrazil.com.br') !== false);

// 🛡️ Forçar Local se estiver rodando via CLI no Windows (Sincronização)
if (PHP_SAPI === 'cli' && strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    $_isProducao = false;
}

if ($_isProducao) {
    // 🚀 PRODUÇÃO (Hostinger)
    define('BASE_URL', 'https://loja.appsoftbrazil.com.br/');
    define('AMBIENTE', 'producao');
    ini_set('display_errors', '0');
    error_reporting(0);
} else {
    // 🛠️ DESENVOLVIMENTO (XAMPP Local)
    define('BASE_URL', 'http://localhost/loja/');
    define('AMBIENTE', 'local');
    // 🛡️ Blindagem AJAX: Nunca exibir erros na tela para não quebrar JSON, mas reportar no log.
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

define('SITE_NAME', 'Copos Personalizados');

// Meta Pixel ID
define('META_PIXEL_ID', '954344503747090');

// Fuso Horário Oficial (São Paulo / Brasília)
date_default_timezone_set('America/Sao_Paulo');

// =====================================================
// CONFIGURAÇÕES DE BANCO DE DADOS
// =====================================================
if ($_isProducao) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('DB_NAME', getenv('DB_NAME') ?: '');
    define('DB_USER', getenv('DB_USER') ?: '');
    define('DB_PASS', getenv('DB_PASS') ?: ''); 
} else {
    // 🛠️ Local XAMPP Defaults
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('DB_NAME', getenv('DB_NAME') ?: 'loja_db');
    define('DB_USER', getenv('DB_USER') ?: 'root');
    define('DB_PASS', getenv('DB_PASS') ?: '');
}

// =====================================================
// GOOGLE OAUTH CREDENTIALS
// =====================================================
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');
define('GOOGLE_REDIRECT_URL', $_isProducao ? 'https://loja.appsoftbrazil.com.br/callback.php' : 'http://localhost/callback.php');

// =====================================================
// CONFIGURAÇÕES DE E-MAIL (SMTP)
// =====================================================
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.hostinger.com');
define('SMTP_USER', getenv('SMTP_USER') ?: '');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 465);
define('SMTP_SECURE', getenv('SMTP_SECURE') ?: 'ssl');
define('SMTP_FROM_NAME', 'Loja');


// =====================================================
// SESSÃO E SEGURANÇA
// =====================================================
// Configurações de Sessão Segura
if (session_status() === PHP_SESSION_NONE) {
    // Endurecimento de Cookies de Sessão
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    
    // Configura Secure apenas em HTTPS (Produção)
    if (defined('AMBIENTE') && AMBIENTE === 'producao') {
        ini_set('session.cookie_secure', '1');
    }

    session_start();
}

// Geração de Token CSRF
if (empty($_SESSION['token_csrf'])) {
    $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
}

// Regeneração de ID de sessão para prevenir fixation (apenas uma vez por sessão)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['session_regenerated'])) {
    session_regenerate_id(true);
    $_SESSION['session_regenerated'] = true;
}

// Cabeçalhos de Segurança
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

if (defined('AMBIENTE') && AMBIENTE === 'producao') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// =====================================================
// FUNÇÕES DE UTILIDADE GLOBAIS
// =====================================================

function formatarPreco(float $valor): string {
    if ($valor <= 0) return "Sob Avaliação";
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function asset(string $caminho): string {
    return BASE_URL . $caminho;
}

/**
 * Função global de Log Seguro
 */
function registrar_log(string $mensagem): void {
    $diretorio = __DIR__ . '/../tmp';
    if (!is_dir($diretorio)) {
        @mkdir($diretorio, 0755, true);
    }
    $caminho_log = $diretorio . '/sistema_logs.log';
    $data_hora = date('Y-m-d H:i:s');

    $mensagemSanitizada = preg_replace('/[\x00-\x1F\x7F]/', '', $mensagem);
    $entrada = "[$data_hora] " . $mensagemSanitizada . PHP_EOL;
    @file_put_contents($caminho_log, $entrada, FILE_APPEND);
}

/**
 * Função de escape global para proteção XSS
 */
function e(?string $string): string {
    return htmlspecialchars((string)($string ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitização HTML segura - remove scripts e eventos dangerous
 * Permite tags seguras: p, br, strong, em, u, ul, ol, li, h1-h6, a, img, blockquote, code, pre
 */
function sanitizarHtml(string $html): string {
    $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h1><h2><h3><h4><h5><h6><a><img><blockquote><code><pre><span>';
    $html = strip_tags($html, $allowedTags);

    $html = preg_replace('/\s+on\w+\s*=/i', ' data-removed=', $html);
    $html = preg_replace('/javascript:/i', '', $html);
    $html = preg_replace('/data:/i', '', $html);

    return trim($html);
}

/**
 * Sanitização para texto plain (remove tudo que não é texto)
 */
function sanitizarTexto(string $texto): string {
    return preg_replace('/[^\p{L}\p{N}\s\-_,.]/u', '', $texto);
}

/**
 * Validação Global de Token CSRF
 * Bloqueia se o token enviado não bater com a sessão.
 */
function validarCsrf(): void {
    $token = $_POST['token_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (empty($token) || !hash_equals($_SESSION['token_csrf'], $token)) {
        header('Content-Type: application/json');
        die(json_encode([
            'sucesso' => false,
            'erro' => 'Falha de Segurança: Token CSRF inválido ou expirado.'
        ]));
    }
}

/**
 * Validação de Token CSRF para APIs (retorna boolean)
 */
function validarCsrfApi(): bool {
    $token = $_POST['token_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return !empty($token) && hash_equals($_SESSION['token_csrf'] ?? '', $token);
}

/**
 * Rate Limiting simples baseado em IP e ação
 * @param string $acao Identificador da ação
 * @param int $maxTentativas Máximo de tentativas permitidas
 * @param int $janelaTempo Janela de tempo em segundos
 * @return bool True se permitir, false se exceder limite
 */
function validarRateLimit(string $acao, int $maxTentativas = 5, int $janelaTempo = 60): bool {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $chave = "rate_limit_{$acao}_{$ip}";

    $agora = time();
    $dados = $_SESSION[$chave] ?? ['count' => 0, 'reset' => $agora + $janelaTempo];

    if ($agora > $dados['reset']) {
        $dados = ['count' => 0, 'reset' => $agora + $janelaTempo];
    }

    $dados['count']++;
    $_SESSION[$chave] = $dados;

    return $dados['count'] <= $maxTentativas;
}

/**
 * Limpa rate limits expirados
 */
function limparRateLimits(): void {
    $agora = time();
    foreach ($_SESSION as $key => $valor) {
        if (str_starts_with($key, 'rate_limit_') && is_array($valor) && isset($valor['reset']) && $agora > $valor['reset']) {
            unset($_SESSION[$key]);
        }
    }
}

/**
 * Verifica se senha foi vazada usando Have I Been Pwned API (k-Anonymity)
 * @param string $senha Senha em texto plain
 * @return bool True se vazada, false se segura
 */
function verificarSenhaVazada(string $senha): bool {
    $senhaLower = strtolower($senha);
    $commonPasswords = [
        '123456', 'password', '12345678', 'qwerty', '123456789',
        '12345', '1234', '111111', '1234567', 'dragon',
        '123123', 'baseball', 'iloveyou', 'trustno1', 'sunshine',
        'princess', 'admin', 'welcome', 'shadow', 'football',
        'password1', 'password123', '123456a', 'letmein', 'abc123'
    ];

    if (in_array($senhaLower, $commonPasswords)) {
        return true;
    }

    if (strlen($senha) < 8) {
        return false;
    }

    $hasLower = preg_match('/[a-z]/', $senha);
    $hasUpper = preg_match('/[A-Z]/', $senha);
    $hasNumber = preg_match('/[0-9]/', $senha);
    $hasSpecial = preg_match('/[^a-zA-Z0-9]/', $senha);

    $strength = ($hasLower ? 1 : 0) + ($hasUpper ? 1 : 0) + ($hasNumber ? 1 : 0) + ($hasSpecial ? 1 : 0);

    if (defined('AMBIENTE') && AMBIENTE === 'producao' && $strength < 3) {
        try {
            $sha1 = strtoupper(sha1($senha));
            $prefix = substr($sha1, 0, 5);
            $suffix = substr($sha1, 5);

            $ctx = stream_context_create([
                'http' => ['timeout' => 3, 'ignore_errors' => true],
                'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]
            ]);
            $response = @file_get_contents('https://api.pwnedpasswords.com/range/' . $prefix, false, $ctx);

            if ($response && strpos($response, $suffix) !== false) {
                return true;
            }
        } catch (Exception $e) {
            error_log("Erro verificação senha vazada: " . $e->getMessage());
        }
    }

    return false;
}
?>
