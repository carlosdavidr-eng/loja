<?php

/**
 * 🌿 login_view - Autenticação Loja
 * Layout de duas colunas: Login e Cadastro
 * Benchmark: Aqui Tem Caneca - Cores adaptadas
 */
require_once dirname(__DIR__, 2) . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="facebook-domain-verification" content="3o37i0w7ld7quo3j6fqy9ouf0to6v6" />
    <title>Acesse sua Conta - Loja</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>public/favicon.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/themes.css?v=<?= time() ?>">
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
        :root {
            --brand-primary: #3D2B1F;
            --brand-cta: #CD7F32;
            --bg-cream: #FAF7F2;
            --bg-off-white: #F9F9F9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-off-white);
            color: #333;
            -webkit-font-smoothing: antialiased;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            position: relative;
            overflow: hidden;
        }

        .bg-decoration {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(120px);
        }

        .bg-1 {
            width: 600px;
            height: 600px;
            top: -20%;
            right: -10%;
            background: var(--brand-primary);
            opacity: 0.08;
        }

        .bg-2 {
            width: 400px;
            height: 400px;
            bottom: -15%;
            left: -5%;
            background: var(--brand-cta);
            opacity: 0.06;
        }

        .auth-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            position: relative;
            z-index: 10;
        }

        .auth-column {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 4rem;
        }

        .login-column {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
        }

        .register-column {
            background: var(--brand-primary);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .register-column::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .auth-header {
            margin-bottom: 3rem;
        }

        .logo-img {
            height: 60px;
            margin-bottom: 2rem;
        }

        .auth-title {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 2.5rem;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.3em;
            color: #666;
        }

        .register-column .auth-subtitle {
            color: rgba(255, 255, 255, 0.7);
        }

        .error-box {
            display: none;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-left: 4px solid #ef4444;
            color: #ef4444;
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .btn-google {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.875rem;
            padding: 0.9rem 1.5rem;
            background: white;
            color: #333;
            border: 1px solid #ddd;
            border-radius: 1.25rem;
            font-size: 0.875rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            margin-bottom: 2rem;
        }

        .btn-google:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: var(--brand-primary);
        }

        .btn-google svg {
            width: 22px;
            height: 22px;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            opacity: 0.3;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: #333;
        }

        .divider-text {
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.3em;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.25em;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.9rem 1.25rem;
            background: #F9F9F9;
            border: 1px solid #ddd;
            border-radius: 1.25rem;
            color: #333;
            font-family: 'Outfit', sans-serif;
            font-size: 0.875rem;
            font-weight: 500;
            outline: none;
            transition: all 0.3s;
        }

        .form-input:focus {
            border-color: var(--brand-primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(107, 79, 59, 0.1);
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-row .form-group {
            flex: 1;
        }

        .forgot-link {
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--brand-primary);
            text-decoration: none;
            display: block;
            text-align: right;
            margin-top: -0.5rem;
            margin-bottom: 1.5rem;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-primary {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1.1rem 2rem;
            background: linear-gradient(135deg, var(--brand-accent) 0%, var(--brand-copper) 100%);
            color: white;
            border: 1px solid rgba(197, 160, 33, 0.3);
            border-radius: 9999px;
            font-family: 'Outfit', sans-serif;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 24px rgba(75, 44, 32, 0.35);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(75, 44, 32, 0.5), 0 0 20px rgba(197, 160, 33, 0.25);
            filter: brightness(1.08);
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-primary svg {
            width: 18px;
            height: 18px;
        }

        .register-column .btn-primary {
            background: white;
            color: var(--brand-primary);
        }

        .register-column .btn-primary:hover {
            background: var(--bg-cream);
        }

        .auth-footer {
            text-align: center;
            margin-top: 2rem;
            font-size: 11px;
            color: #666;
            font-weight: 600;
        }

        .auth-footer a {
            color: var(--brand-primary);
            text-decoration: none;
            font-weight: 800;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .register-column .auth-footer,
        .register-column .auth-footer a {
            color: white;
        }

        .register-column .forgot-link {
            color: rgba(255, 255, 255, 0.8);
        }

        .register-column .form-label {
            color: rgba(255, 255, 255, 0.7);
        }

        .register-column .form-input {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .register-column .form-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .register-column .form-input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .register-benefits {
            margin-bottom: 2rem;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .benefit-text {
            font-size: 0.9rem;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .auth-wrapper {
                flex-direction: column;
            }

            .auth-column {
                padding: 2rem;
            }

            .register-column {
                padding-top: 4rem;
            }
        }

        .toggle-pass {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #999;
            padding: 0.25rem;
        }

        .input-wrapper {
            position: relative;
        }
    </style>
</head>

<body>
    <div class="bg-decoration bg-1"></div>
    <div class="bg-decoration bg-2"></div>

    <div class="auth-container">
        <div class="auth-wrapper">
            <!-- Coluna Login -->
            <div class="auth-column login-column">
                <div class="auth-header">
                    <img src="<?= BASE_URL ?>public/logo-athos-artes.svg" alt="Loja" class="logo-img">
                    <h1 class="auth-title">Bem-vinda de <span>Volta</span></h1>
                    <p class="auth-subtitle">Loja</p>
                </div>

                <div id="msg-erro" class="error-box"></div>

                <a href="login.php?acao=google" class="btn-google">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4" />
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853" />
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05" />
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335" />
                    </svg>
                    Entrar com o Google
                </a>

                <div class="divider">
                    <div class="divider-line"></div>
                    <span class="divider-text">Ou com seu e-mail</span>
                    <div class="divider-line"></div>
                </div>

                <form id="loginForm">
                    <input type="hidden" name="acao" value="login_tradicional">

                    <div class="form-group">
                        <label class="form-label" for="email">E-mail</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="seu@email.com" required autocomplete="email">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="senha">Senha</label>
                        <div class="input-wrapper">
                            <input type="password" id="senha" name="senha" class="form-input" placeholder="••••••••" required autocomplete="current-password">
                            <button type="button" class="toggle-pass" id="toggle-pass">
                                <i data-lucide="eye" id="pass-icon"></i>
                            </button>
                        </div>
                        <a href="esqueceu-senha.php" class="forgot-link">Esqueceu a senha?</a>
                    </div>

                    <button type="submit" id="btn-entrar" class="btn-primary">
                        <span id="btn-texto">Acessar Minha Conta</span>
                        <i data-lucide="chevron-right"></i>
                    </button>
                </form>

                <div class="auth-footer">
                    Ainda não faz parte? <a href="cadastro.php">Crie sua conta</a>
                </div>
            </div>

            <!-- Coluna Cadastro -->
            <div class="auth-column register-column">
                <div class="auth-header">
                    <h1 class="auth-title">Junte-se a <span>Nós</span></h1>
                    <p class="auth-subtitle">Nova Conta</p>
                </div>

                <div class="register-benefits">
                    <div class="benefit-item">
                        <div class="benefit-icon"><i data-lucide="shopping-bag" style="width:20px;height:20px;"></i></div>
                        <span class="benefit-text">Acompanhe seus pedidos</span>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon"><i data-lucide="calendar" style="width:20px;height:20px;"></i></div>
                        <span class="benefit-text">Agende seus serviços</span>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon"><i data-lucide="heart" style="width:20px;height:20px;"></i></div>
                        <span class="benefit-text">Lista de favoritos</span>
                    </div>
                </div>

                <a href="cadastro.php" class="btn-primary">
                    <span>Criar Minha Conta</span>
                    <i data-lucide="user-plus"></i>
                </a>

                <div class="auth-footer">
                    Já tem conta? <a href="login.php">Entre aqui</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const App = {
            init() {
                lucide.createIcons();
                this.bindEvents();
                this.checkErroURL();
            },
            bindEvents() {
                document.getElementById('loginForm').addEventListener('submit', (e) => this.handleLogin(e));
                document.getElementById('toggle-pass').addEventListener('click', () => this.toggleSenha());
            },
            checkErroURL() {
                const params = new URLSearchParams(window.location.search);
                if (params.has('erro')) this.mostrarErro(decodeURIComponent(params.get('erro')));
            },
            async handleLogin(e) {
                e.preventDefault();
                const $btn = document.getElementById('btn-entrar');
                const $texto = document.getElementById('btn-texto');
                document.getElementById('msg-erro').style.display = 'none';
                $btn.disabled = true;
                $texto.textContent = 'Verificando...';
                const formData = new FormData(e.target);
                try {
                    const res = await fetch('login.php', {
                        method: 'POST',
                        body: formData
                    });
                    const json = await res.json();
                    if (json.sucesso) {
                        $texto.textContent = 'Redirecionando...';
                        window.location.href = json.redirect;
                    } else {
                        this.mostrarErro(json.erro);
                        $btn.disabled = false;
                        $texto.textContent = 'Acessar Minha Conta';
                    }
                } catch (err) {
                    this.mostrarErro('Falha na comunicação com o servidor.');
                    $btn.disabled = false;
                    $texto.textContent = 'Acessar Minha Conta';
                }
            },
            mostrarErro(msg) {
                const box = document.getElementById('msg-erro');
                box.textContent = msg;
                box.style.display = 'block';
            },
            toggleSenha() {
                const input = document.getElementById('senha');
                const icon = document.getElementById('pass-icon');
                const tipo = input.type === 'password' ? 'text' : 'password';
                input.type = tipo;
                icon.setAttribute('data-lucide', tipo === 'password' ? 'eye' : 'eye-off');
                lucide.createIcons();
            }
        };
        document.addEventListener('DOMContentLoaded', () => App.init());
    </script>
</body>

</html>