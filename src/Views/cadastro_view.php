<?php
/**
 * 🌿 cadastro_view - Autenticação Loja
 * Formulário completo de cadastro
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
    <title>Criar Conta - Loja</title>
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
        :root {
            --brand-primary: #4B2C20;
            --brand-cta: #CD7F32;
            --brand-copper: #C5A021;
            --bg-cream: #FAF7F2;
            --bg-off-white: #F9F6F2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            height: 100%;
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-off-white);
            color: #333;
            -webkit-font-smoothing: antialiased;
        }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }
        .bg-decoration {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(120px);
        }
        .bg-1 { width: 600px; height: 600px; top: -20%; right: -10%; background: var(--brand-primary); opacity: 0.08; }
        .bg-2 { width: 400px; height: 400px; bottom: -15%; left: -5%; background: var(--brand-cta); opacity: 0.06; }

        .container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            z-index: 10;
        }

        .register-card {
            width: 100%;
            max-width: 520px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(24px);
            border-radius: 2.5rem;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
            border: 1px solid rgba(107, 79, 59, 0.1);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo-img {
            height: 50px;
            margin-bottom: 1.5rem;
        }

        .auth-title {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 2rem;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }
        .auth-title span { color: var(--brand-primary); }

        .auth-subtitle {
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.3em;
            color: #666;
        }

        .success-box {
            display: none;
            background: rgba(197, 160, 33, 0.1);
            border: 1px solid rgba(197, 160, 33, 0.3);
            border-left: 4px solid #C5A021;
            color: #C5A021;
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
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

        .form-row { display: flex; gap: 1rem; }
        .form-row .form-group { flex: 1; }

        .form-group { margin-bottom: 1.25rem; }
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

        .input-wrapper { position: relative; }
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

        .password-strength {
            height: 4px;
            background: #eee;
            border-radius: 2px;
            margin-top: 0.5rem;
            overflow: hidden;
        }
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: all 0.3s;
        }
        .strength-weak { width: 33%; background: #ef4444; }
        .strength-medium { width: 66%; background: #f59e0b; }
        .strength-strong { width: 100%; background: #CD7F32; }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .checkbox-group input {
            width: 18px;
            height: 18px;
            accent-color: var(--brand-primary);
            margin-top: 2px;
        }
        .checkbox-group label {
            font-size: 0.8rem;
            color: #666;
            line-height: 1.5;
        }
        .checkbox-group a {
            color: var(--brand-primary);
            text-decoration: none;
        }
        .checkbox-group a:hover { text-decoration: underline; }

        .btn-primary {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1.1rem 2rem;
            background: linear-gradient(135deg, var(--brand-cta) 0%, var(--brand-copper) 100%);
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
        .btn-primary:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

        .auth-footer {
            text-align: center;
            margin-top: 2rem;
            font-size: 11px;
            color: #666;
            font-weight: 600;
        }
        .auth-footer a { color: var(--brand-primary); text-decoration: none; font-weight: 800; }
        .auth-footer a:hover { text-decoration: underline; }

        .google-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 2rem 0;
            opacity: 0.3;
        }
        .google-divider-line { flex: 1; height: 1px; background: #333; }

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
        }
        .btn-google:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-color: var(--brand-primary);
        }
        .btn-google svg { width: 22px; height: 22px; }
    </style>
</head>
<body>
    <div class="bg-decoration bg-1"></div>
    <div class="bg-decoration bg-2"></div>

    <div class="container">
        <div class="register-card">
            <div class="auth-header">
                <img src="<?= BASE_URL ?>public/logo-athos-artes.svg" alt="Loja" class="logo-img">
                <h1 class="auth-title">Criar <span>Nova Conta</span></h1>
                <p class="auth-subtitle">Junte-se a Nós</p>
            </div>

            <div id="msg-sucesso" class="success-box"></div>
            <div id="msg-erro" class="error-box"></div>

            <a href="cadastro.php?acao=google" class="btn-google">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Cadastrar com o Google
            </a>

            <div class="google-divider">
                <div class="google-divider-line"></div>
                <span style="font-size: 9px; font-weight: 900; text-transform: uppercase;">Ou preencha</span>
                <div class="google-divider-line"></div>
            </div>

            <form id="cadastroForm">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="nome">Nome Completo</label>
                        <input type="text" id="nome" name="nome" class="form-input" placeholder="Seu nome completo" required autocomplete="name">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">E-mail</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="seu@email.com" required autocomplete="email">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="cpf">CPF</label>
                        <input type="text" id="cpf" name="cpf" class="form-input" placeholder="000.000.000-00" maxlength="14" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="telefone">Telefone</label>
                        <input type="tel" id="telefone" name="telefone" class="form-input" placeholder="(00) 00000-0000" maxlength="15" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="senha">Senha</label>
                    <div class="input-wrapper">
                        <input type="password" id="senha" name="senha" class="form-input" placeholder="••••••••" required minlength="8" oninput="verificarForcaSenha()">
                        <button type="button" class="toggle-pass" id="toggle-pass">
                            <i data-lucide="eye" id="pass-icon"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="senha-forca"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirma_senha">Confirmar Senha</label>
                    <div class="input-wrapper">
                        <input type="password" id="confirma_senha" name="confirma_senha" class="form-input" placeholder="••••••••" required>
                        <button type="button" class="toggle-pass" id="toggle-pass-confirm">
                            <i data-lucide="eye" id="pass-icon-confirm"></i>
                        </button>
                    </div>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="termos" name="termos" required>
                    <label for="termos">Eu aceito os <a href="termos.php" target="_blank">Termos de Uso</a> e <a href="politica-privacidade.php" target="_blank">Política de Privacidade</a></label>
                </div>

                <button type="submit" id="btn-cadastrar" class="btn-primary">
                    <span id="btn-texto">Criar Minha Conta</span>
                    <i data-lucide="user-plus"></i>
                </button>
            </form>

            <div class="auth-footer">
                Já tem conta? <a href="login.php">Entre aqui</a>
            </div>
        </div>
    </div>

    <script>
        const App = {
            init() {
                lucide.createIcons();
                this.bindEvents();
                this.checkURLParams();
                this.maskInputs();
            },
            bindEvents() {
                document.getElementById('cadastroForm').addEventListener('submit', (e) => this.handleCadastro(e));
                document.getElementById('toggle-pass').addEventListener('click', () => this.toggleSenha('senha', 'pass-icon'));
                document.getElementById('toggle-pass-confirm').addEventListener('click', () => this.toggleSenha('confirma_senha', 'pass-icon-confirm'));
            },
            checkURLParams() {
                const params = new URLSearchParams(window.location.search);
                if (params.has('sucesso')) {
                    this.mostrarSucesso('Conta criada com sucesso! Você já pode fazer login.');
                }
                if (params.has('erro')) {
                    this.mostrarErro(decodeURIComponent(params.get('erro')));
                }
            },
            maskInputs() {
                const cpfInput = document.getElementById('cpf');
                cpfInput.addEventListener('input', (e) => {
                    let v = e.target.value.replace(/\D/g, '');
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d)/, '$1.$2');
                    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                    e.target.value = v;
                });

                const telInput = document.getElementById('telefone');
                telInput.addEventListener('input', (e) => {
                    let v = e.target.value.replace(/\D/g, '');
                    v = v.replace(/(\d{2})(\d)/, '($1) $2');
                    v = v.replace(/(\d{5})(\d)/, '$1-$2');
                    e.target.value = v;
                });
            },
            toggleSenha(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                const tipo = input.type === 'password' ? 'text' : 'password';
                input.type = tipo;
                icon.setAttribute('data-lucide', tipo === 'password' ? 'eye' : 'eye-off');
                lucide.createIcons();
            },
            verificarForcaSenha() {
                const senha = document.getElementById('senha').value;
                const bar = document.getElementById('senha-forca');
                bar.className = 'password-strength-bar';
                
                if (senha.length >= 8 && /\d/.test(senha) && /[A-Z]/.test(senha)) {
                    bar.classList.add('strength-strong');
                } else if (senha.length >= 6) {
                    bar.classList.add('strength-medium');
                } else if (senha.length > 0) {
                    bar.classList.add('strength-weak');
                }
            },
            async handleCadastro(e) {
                e.preventDefault();
                const $btn = document.getElementById('btn-cadastrar');
                const $texto = document.getElementById('btn-texto');
                document.getElementById('msg-erro').style.display = 'none';
                document.getElementById('msg-sucesso').style.display = 'none';

                const senha = document.getElementById('senha').value;
                const confirma = document.getElementById('confirma_senha').value;

                if (senha !== confirma) {
                    this.mostrarErro('As senhas não coincidem.');
                    return;
                }

                if (senha.length < 8) {
                    this.mostrarErro('A senha deve ter pelo menos 8 caracteres.');
                    return;
                }

                $btn.disabled = true;
                $texto.textContent = 'Criando conta...';

                const formData = new FormData(e.target);
                formData.set('acao', 'cadastrar');

                try {
                    const res = await fetch('cadastro.php', { method: 'POST', body: formData });
                    const json = await res.json();
                    if (json.sucesso) {
                        window.location.href = 'login.php?sucesso=1';
                    } else {
                        this.mostrarErro(json.erro);
                        $btn.disabled = false;
                        $texto.textContent = 'Criar Minha Conta';
                    }
                } catch (err) {
                    this.mostrarErro('Falha na comunicação com o servidor.');
                    $btn.disabled = false;
                    $texto.textContent = 'Criar Minha Conta';
                }
            },
            mostrarErro(msg) {
                const box = document.getElementById('msg-erro');
                box.textContent = msg;
                box.style.display = 'block';
                box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            },
            mostrarSucesso(msg) {
                const box = document.getElementById('msg-sucesso');
                box.textContent = msg;
                box.style.display = 'block';
            }
        };
        document.addEventListener('DOMContentLoaded', () => App.init());
    </script>
</body>
</html>