<?php
/**
 * 🌿 esqueceu_senha_view - Loja
 */
// config.php já foi carregado pelo ponto de entrada (esqueceu-senha.php)
if (!defined('BASE_URL')) {
    require_once dirname(__DIR__, 2) . '/includes/config.php';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="3o37i0w7ld7quo3j6fqy9ouf0to6v6" />
    
    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '<?php echo META_PIXEL_ID; ?>');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=<?php echo META_PIXEL_ID; ?>&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->

    <title>Recuperar Senha - Loja</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>public/favicon.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/themes.css?v=1.0.2">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700&family=Outfit:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        (function() {
            var t = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; font-family: 'Outfit', sans-serif; background-color: var(--bg-main); color: var(--text-main); transition: background-color 0.4s; overflow: hidden; }
        body { display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
        
        .bg-orb { position: fixed; border-radius: 50%; pointer-events: none; filter: blur(100px); background: var(--brand-primary); }
        .bg-orb-1 { width: 500px; height: 500px; top: -15%; right: -10%; opacity: 0.07; }

        .login-wrapper { width: 100%; max-width: 480px; position: relative; z-index: 10; }
        
        .login-card { 
            width: 100%; 
            background: var(--bg-glass); 
            backdrop-filter: blur(24px); 
            border: 1px solid var(--border-main); 
            border-radius: 2.5rem; 
            padding: 3rem 2.5rem; 
            box-shadow: var(--shadow-soft); 
        }

        .login-header { text-align: center; margin-bottom: 2.5rem; }
        .login-logo { height: 60px; margin-bottom: 1.5rem; }
        .login-title { font-family: 'Playfair Display', serif; font-style: italic; font-size: 1.8rem; color: var(--text-main); }
        .login-title span { color: var(--brand-primary); }
        .login-subtitle { font-size: 9px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.3em; color: var(--text-muted); margin-top: 0.5rem; }

        .error-box { display: none; background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.25); border-left: 4px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 1rem; font-size: 0.85rem; font-weight: 600; margin-bottom: 1.5rem; }
        .success-box { display: none; background: rgba(212, 175, 55, 0.08); border: 1px solid rgba(212, 175, 55, 0.25); border-left: 4px solid var(--brand-primary); color: var(--brand-primary); padding: 1.5rem; border-radius: 1rem; font-size: 0.85rem; font-weight: 600; margin-bottom: 1.5rem; text-align: center; }

        .field-group { margin-bottom: 1.5rem; }
        .field-label { font-size: 9px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.2em; color: var(--text-muted); margin-bottom: 0.5rem; display: block; }
        
        .premium-input {
            width: 100%; padding: 0.9rem 1.25rem; background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 1.25rem; color: var(--text-main); font-family: 'Outfit', sans-serif; font-size: 0.875rem; transition: all 0.3s; outline: none;
        }
        .premium-input:focus { border-color: var(--brand-accent); background: var(--bg-card); box-shadow: 0 0 0 3px rgba(205, 127, 50, 0.12); }

        .btn-primary {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 1.1rem; background: linear-gradient(135deg, var(--brand-accent) 0%, var(--brand-copper) 100%); color: white; border: 1px solid rgba(197, 160, 33, 0.3); border-radius: 9999px; font-size: 11px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.2em; cursor: pointer; transition: all 0.3s; box-shadow: 0 8px 24px rgba(75, 44, 32, 0.35);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 16px 40px rgba(75, 44, 32, 0.5), 0 0 20px rgba(197, 160, 33, 0.25); filter: brightness(1.08); }
        .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

        .login-footer { text-align: center; margin-top: 2rem; font-size: 11px; font-weight: 600; }
        .login-footer a { color: var(--brand-primary); text-decoration: none; font-weight: 800; }
    </style>
</head>
<body>
    <div class="bg-orb bg-orb-1"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <img src="<?= BASE_URL ?>public/logo-athos-artes.svg" alt="Copos Personalizados" class="login-logo" style="height: 70px; width: auto;">
                <h1 class="login-title">Recuperar <span>Senha</span></h1>
                <p class="login-subtitle">Loja</p>
            </div>

            <div id="msg-erro" class="error-box"></div>
            <div id="msg-sucesso" class="success-box"></div>

            <form id="recoverForm">
                <input type="hidden" name="token_csrf" value="<?= $_SESSION['token_csrf'] ?>">
                <input type="hidden" name="acao" value="pedir_recuperacao">

                <div class="field-group">
                    <label class="field-label">Seu E-mail Cadastrado</label>
                    <input type="email" name="email" class="premium-input" placeholder="seu@email.com" required>
                </div>

                <button type="submit" id="btn-enviar" class="btn-primary">
                    <span id="btn-texto">Enviar Link de Acesso</span>
                    <i data-lucide="send"></i>
                </button>
            </form>

            <div class="login-footer">
                Lembrou a senha? <a href="login.php">Voltar ao Login</a>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            lucide.createIcons();

            $('#recoverForm').on('submit', async function(e) {
                e.preventDefault();
                const $btn = $('#btn-enviar');
                const $texto = $('#btn-texto');
                $('#msg-erro, #msg-sucesso').hide();

                $btn.prop('disabled', true);
                $texto.text('Processando...');

                const formData = new FormData(this);

                try {
                    const res = await fetch('esqueceu-senha.php', { method: 'POST', body: formData });
                    const json = await res.json();

                    if (json.sucesso) {
                        $('#recoverForm').hide();
                        $('#msg-sucesso').text(json.msg).fadeIn();
                    } else {
                        $('#msg-erro').text(json.erro).fadeIn();
                        $btn.prop('disabled', false);
                        $texto.text('Enviar Link de Acesso');
                    }
                } catch (err) {
                    $('#msg-erro').text('Falha na conexão.').fadeIn();
                    $btn.prop('disabled', false);
                    $texto.text('Enviar Link de Acesso');
                }
            });
        });
    </script>
</body>
</html>
