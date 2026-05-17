<?php
/**
 * 🌿 recuperar_senha_view - Loja
 * Redefinição final de senha com força obrigatória.
 */
require_once dirname(__DIR__, 2) . '/includes/config.php';
$token = $_GET['token'] ?? '';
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

    <title>Nova Senha - Loja</title>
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

        .login-header { text-align: center; margin-bottom: 2rem; }
        .login-logo { height: 60px; margin-bottom: 1.5rem; }
        .login-title { font-family: 'Playfair Display', serif; font-style: italic; font-size: 1.8rem; color: var(--text-main); }
        .login-title span { color: var(--brand-primary); }

        .error-box { display: none; background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.25); border-left: 4px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 1rem; font-size: 0.85rem; font-weight: 600; margin-bottom: 1.5rem; }
        .success-box { display: none; background: rgba(212, 175, 55, 0.08); border: 1px solid rgba(212, 175, 55, 0.25); border-left: 4px solid var(--brand-primary); color: var(--brand-primary); padding: 1.5rem; border-radius: 1rem; font-size: 0.85rem; font-weight: 600; margin-bottom: 1.5rem; text-align: center; }

        .field-group { margin-bottom: 1.25rem; }
        .field-label { font-size: 9px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.2em; color: var(--text-muted); margin-bottom: 0.5rem; display: block; }
        
        .premium-input {
            width: 100%; padding: 0.9rem 1.25rem; background: var(--input-bg); border: 1px solid var(--input-border); border-radius: 1.25rem; color: var(--text-main); font-family: 'Outfit', sans-serif; font-size: 0.875rem; transition: all 0.3s; outline: none;
        }
        .premium-input:focus { border-color: var(--brand-primary); background: var(--bg-card); box-shadow: 0 0 0 3px rgba(16,185,129,0.08); }

        /* Strength Meter */
        .strength-meter { height: 4px; background: var(--border-main); border-radius: 2px; margin-top: 8px; overflow: hidden; }
        .strength-bar { height: 100%; width: 0; transition: all 0.3s ease; }
        .strength-text { font-size: 8px; text-transform: uppercase; font-weight: 900; letter-spacing: 1px; margin-top: 5px; display: block; text-align: right; }

        /* Checklist */
        .pwd-requirements { margin-top: 15px; display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .req-item { font-size: 10px; font-weight: 700; color: var(--text-muted); display: flex; align-items: center; gap: 6px; transition: all 0.3s; }
        .req-item.met { color: var(--brand-primary); }
        .req-item i { width: 12px; height: 12px; }

        .btn-primary {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.75rem; padding: 1.1rem; background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-dark)); color: white; border: none; border-radius: 9999px; font-size: 11px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.2em; cursor: pointer; transition: all 0.3s; box-shadow: 0 8px 24px rgba(16,185,129,0.2); margin-top: 1rem;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 16px 40px rgba(16,185,129,0.3); }
        .btn-primary:disabled { opacity: 0.3; cursor: not-allowed; filter: grayscale(1); }
    </style>
</head>
<body>
    <div class="bg-orb bg-orb-1"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-header">
                <img src="<?= BASE_URL ?>public/logo-athos-artes.svg" alt="Copos Personalizados" class="login-logo" style="height: 70px; width: auto;">
                <h1 class="login-title">Nova <span>Senha</span></h1>
            </div>

            <div id="msg-erro" class="error-box"></div>
            <div id="msg-sucesso" class="success-box"></div>

            <form id="resetForm">
                <input type="hidden" name="token_csrf" value="<?= $_SESSION['token_csrf'] ?>">
                <input type="hidden" name="acao" value="reset_senha">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                <div class="field-group">
                    <label class="field-label">Nova Senha (8+ caracteres)</label>
                    <input type="password" name="nova_senha" id="nova_senha" class="premium-input" placeholder="••••••••" required>
                    <div class="strength-meter"><div id="strength-bar" class="strength-bar"></div></div>
                    <span id="strength-text" class="strength-text">Aguardando...</span>
                    
                    <div class="pwd-requirements">
                        <div class="req-item" id="req-len"><i data-lucide="circle-dashed"></i> 8+ Caracteres</div>
                        <div class="req-item" id="req-cap"><i data-lucide="circle-dashed"></i> Maiúscula</div>
                        <div class="req-item" id="req-num"><i data-lucide="circle-dashed"></i> Número</div>
                        <div class="req-item" id="req-sym"><i data-lucide="circle-dashed"></i> Símbolo</div>
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label">Confirmar Senha</label>
                    <input type="password" name="confirma_senha" id="confirma_senha" class="premium-input" placeholder="••••••••" required>
                    <span id="match-text" class="strength-text" style="opacity:0">Senhas coincidem</span>
                </div>

                <button type="submit" id="btn-salvar" class="btn-primary" disabled>
                    <span id="btn-texto">Redefinir Senha ✦</span>
                    <i data-lucide="shield-check"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            lucide.createIcons();

            const $pwd = $('#nova_senha'), $confirm = $('#confirma_senha'), $bar = $('#strength-bar'), $text = $('#strength-text'), $match = $('#match-text'), $btn = $('#btn-salvar');

            function checkStrength(p) {
                if (!p) return { score: 0, label: 'Aguardando...', color: 'rgba(255,255,255,0.1)', reqs: {} };
                
                let reqs = {
                    len: p.length >= 8,
                    cap: /[A-Z]/.test(p),
                    num: /[0-9]/.test(p),
                    sym: /[^a-zA-Z0-9]/.test(p)
                };

                let count = Object.values(reqs).filter(Boolean).length;
                
                if (count <= 1) return { score: 25, label: 'Fraca', color: '#ef4444', reqs };
                if (count < 4) return { score: 50, label: 'Média', color: '#f59e0b', reqs };
                return { score: 100, label: 'Forte (Segura)', color: '#D4AF37', reqs };
            }

            function validate() {
                const p = $pwd.val(), c = $confirm.val(), s = checkStrength(p);
                
                // Update Progress Bar
                $bar.css({ 'width': s.score + '%', 'background': s.color });
                $text.text(s.label).css('color', s.color);
                
                // Update Checklist UI
                Object.keys(s.reqs).forEach(key => {
                    const $item = $(`#req-${key}`);
                    if (s.reqs[key]) {
                        $item.addClass('met').find('i').attr('data-lucide', 'check-circle');
                    } else {
                        $item.removeClass('met').find('i').attr('data-lucide', 'circle-dashed');
                    }
                });
                lucide.createIcons();
                
                // Match validation
                if (p && c) {
                    $match.css('opacity', '1').text(p === c ? 'Senhas coincidem' : 'Senhas não coincidem').css('color', p === c ? '#D4AF37' : '#ef4444');
                } else $match.css('opacity', '0');

                // Button state: Allow Medium (score >= 50) and matching
                $btn.prop('disabled', !(s.score >= 50 && p === c));
            }

            $pwd.add($confirm).on('keyup input', validate);

            $('#resetForm').on('submit', async function(e) {
                e.preventDefault();
                $('#msg-erro').hide();
                $('#btn-texto').text('Salvando...');
                $btn.prop('disabled', true);

                try {
                    const res = await fetch('recuperar-senha.php', { method: 'POST', body: new FormData(this) });
                    const json = await res.json();
                    if (json.sucesso) {
                        $('#resetForm').hide();
                        $('#msg-sucesso').text(json.msg + ' Redirecionando...').fadeIn();
                        setTimeout(() => window.location.href = 'login.php', 3000);
                    } else {
                        $('#msg-erro').text(json.erro).fadeIn();
                        $btn.prop('disabled', false);
                        $('#btn-texto').text('Redefinir Senha ✦');
                    }
                } catch (err) { alert('Erro na conexão.'); }
            });
        });
    </script>
</body>
</html>
