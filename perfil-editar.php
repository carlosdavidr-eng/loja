<?php
/**
 * 🛠️ perfil-editar.php - Loja
 * Gestão de Perfil do Cliente com Estética Minimalista
 */
require_once 'includes/db.php';
require_once 'src/Models/AdminClienteModel.php';

use src\Models\AdminClienteModel;

// 1. Segurança: Somente usuários logados
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];
$model = new AdminClienteModel($pdo);

// 2. Busca & Sincronização de Dados
try {
    // A. Verificar se já existe vínculo
    $stmtCli = $pdo->prepare("SELECT id FROM clientes WHERE usuario_id = ? LIMIT 1");
    $stmtCli->execute([$user_id]);
    $cliRow = $stmtCli->fetch();
    
    if (!$cliRow) {
        // B. Tentar vincular registro órfão pelo e-mail
        $stmtOrphan = $pdo->prepare("SELECT id FROM clientes WHERE email = ? AND usuario_id IS NULL LIMIT 1");
        $stmtOrphan->execute([$user_email]);
        $orphan = $stmtOrphan->fetch();

        if ($orphan) {
            $pdo->prepare("UPDATE clientes SET usuario_id = ?, atualizado_em = NOW() WHERE id = ?")
                ->execute([$user_id, $orphan['id']]);
            $cliente_id = (int)$orphan['id'];
        } else {
            // C. Criar novo se não existir nada
            $pdo->prepare("INSERT INTO clientes (nome, email, usuario_id, criado_em, atualizado_em) VALUES (?, ?, ?, NOW(), NOW())")
                ->execute([$_SESSION['user_nome'], $user_email, $user_id]);
            $cliente_id = (int)$pdo->lastInsertId();
        }
    } else {
        $cliente_id = (int)$cliRow['id'];
    }

    $dados = $model->buscarPorId($cliente_id);

    // D. Inteligência de Preenchimento: Se campos críticos estiverem vazios, buscar no histórico
    if ($dados && (empty($dados['cpf']) || empty($dados['telefone']) || empty($dados['cep']))) {
        // Buscar no pedido mais recente (Nota: pedidos usa prefixo cliente_ em todas as colunas de contato/endereço)
        $stmtHist = $pdo->prepare("
            SELECT 
                cliente_cpf as cpf, 
                cliente_telefone as telefone, 
                cliente_cep as cep, 
                cliente_endereco as endereco, 
                cliente_numero as numero, 
                cliente_complemento as complemento, 
                cliente_bairro as bairro, 
                cliente_cidade as cidade, 
                cliente_estado as estado 
            FROM pedidos 
            WHERE cliente_email = ? 
            ORDER BY criado_em DESC LIMIT 1
        ");
        $stmtHist->execute([$user_email]);
        $hist = $stmtHist->fetch(PDO::FETCH_ASSOC);

        if (!$hist) {
            // Tentar nos agendamentos
            $stmtHist = $pdo->prepare("SELECT cpf, telefone, cep, endereco, numero, complemento, bairro, cidade, estado FROM agendamentos WHERE email = ? ORDER BY criado_em DESC LIMIT 1");
            $stmtHist->execute([$user_email]);
            $hist = $stmtHist->fetch(PDO::FETCH_ASSOC);
        }

        if ($hist) {
            // Mesclar dados faltantes sem sobrescrever o que o usuário já possa ter digitado (neste caso, na primeira carga)
            foreach ($hist as $k => $v) {
                if (empty($dados[$k]) && !empty($v)) {
                    $dados[$k] = $v;
                }
            }
        }
    }
} catch (Exception $e) {
    die("Erro ao carregar perfil: " . $e->getMessage());
}

// 3. Processar Salvamento (POST)
$feedback = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // CSRF Check
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['token_csrf'] ?? '')) {
            throw new Exception("Falha de segurança (CSRF). Tente novamente.");
        }

        $dadosUpdate = [
            'id' => $cliente_id,
            'nome' => $_POST['nome'] ?? '',
            'email' => $_POST['email'] ?? '',
            'cpf' => $_POST['cpf'] ?? '',
            'telefone' => $_POST['telefone'] ?? '',
            'cep' => $_POST['cep'] ?? '',
            'endereco' => $_POST['endereco'] ?? '',
            'numero' => $_POST['numero'] ?? '',
            'complemento' => $_POST['complemento'] ?? '',
            'bairro' => $_POST['bairro'] ?? '',
            'cidade' => $_POST['cidade'] ?? '',
            'estado' => $_POST['estado'] ?? '',
            'senha' => !empty($_POST['nova_senha']) ? $_POST['nova_senha'] : null
        ];

        // Validação de Senha Forte no Backend
        if (!empty($dadosUpdate['senha'])) {
            $senha = $dadosUpdate['senha'];
            $confirma = $_POST['confirma_senha'] ?? '';
            
            if ($senha !== $confirma) {
                throw new Exception("As senhas não coincidem.");
            }
            
            $forte = strlen($senha) >= 8 && 
                     preg_match('/[A-Z]/', $senha) && 
                     preg_match('/[0-9]/', $senha) && 
                     preg_match('/[^a-zA-Z0-9]/', $senha);
            
            if (!$forte) {
                throw new Exception("Segurança Insuficiente: A senha deve ser FORTE (8+ chars, Maiúscula, Número e Símbolo).");
            }
        }

        if ($model->salvar($dadosUpdate)) {
            // Atualizar Sessão se mudou nome/email
            $_SESSION['user_nome'] = $dadosUpdate['nome'];
            $_SESSION['user_email'] = $dadosUpdate['email'];
            
            $feedback = ['type' => 'success', 'msg' => 'Perfil atualizado com brilho! 🌿'];
            // Recarregar dados
            $dados = $model->buscarPorId($cliente_id);
        }
    } catch (Exception $e) {
        $feedback = ['type' => 'error', 'msg' => 'Erro ao salvar: ' . $e->getMessage()];
    }
}

include 'includes/header.php';
?>

<style>
    :root {
        --s-font-label: 8px;
        --s-font-small: 10px;
        --s-font-main: 12px;
        --p-emerald: #D4AF37;
    }

    [data-theme="light"] {
        --p-bg: #fdfffe;
        --p-card: #ffffff;
        --p-text: #01261d;
        --p-text-dim: #64748b;
        --p-input-bg: #f8fafc;
        --p-border: rgba(1, 38, 30, 0.08);
    }

    [data-theme="dark"] {
        --p-bg: #011d17;
        --p-card: rgba(1, 38, 30, 0.4);
        --p-text: #f8fafc;
        --p-text-dim: #94a3b8;
        --p-input-bg: rgba(255,255,255,0.02);
        --p-border: rgba(212, 175, 55, 0.15);
    }

    body { background-color: var(--p-bg); color: var(--p-text); font-size: var(--s-font-main); }

    .minimal-form-group {
        margin-bottom: 25px;
    }

    .minimal-form-group label {
        display: block;
        font-size: var(--s-font-label);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: var(--p-text-dim);
        margin-bottom: 10px;
        margin-left: 15px;
    }

    .minimal-input {
        width: 100%;
        background: var(--p-input-bg);
        border: 1px solid var(--p-border);
        border-radius: 20px;
        padding: 18px 25px;
        color: var(--p-text);
        font-size: var(--s-font-main);
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .minimal-input:focus {
        border-color: var(--p-emerald);
        outline: none;
        box-shadow: 0 0 0 5px rgba(212, 175, 55, 0.05);
    }

    .btn-save-premium {
        background: var(--p-text);
        color: var(--p-bg);
        border: none;
        padding: 20px 40px;
        border-radius: 20px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-size: var(--s-font-label);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-save-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        background: var(--p-emerald);
        color: white;
    }

    .feedback-toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 20px 40px;
        border-radius: 20px;
        font-weight: 900;
        text-transform: uppercase;
        font-size: var(--s-font-label);
        letter-spacing: 2px;
        z-index: 1000;
        animation: slideUp 0.5s ease;
    }

    .feedback-success { background: var(--p-emerald); color: white; }
    .feedback-error { background: #ef4444; color: white; }

    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .strength-meter {
        height: 4px;
        background: var(--p-border);
        border-radius: 2px;
        margin-top: 10px;
        overflow: hidden;
        position: relative;
    }

    .strength-bar {
        height: 100%;
        width: 0;
        transition: all 0.3s ease;
    }

    .strength-text {
        font-size: 8px;
        text-transform: uppercase;
        font-weight: 900;
        letter-spacing: 1px;
        margin-top: 5px;
        display: block;
        text-align: right;
    }

    .btn-save-premium:disabled {
        opacity: 0.3;
        cursor: not-allowed;
        filter: grayscale(1);
    }
</style>

<main style="padding-top: 180px; padding-bottom: 100px;">
    <div style="max-width: 900px; margin: 0 auto; padding: 0 40px;">
        
        <!-- Breadcrumbs Minimalistas -->
        <nav style="margin-bottom: 40px; font-size: var(--s-font-label); font-weight: 900; text-transform: uppercase; letter-spacing: 4px; opacity: 0.5;">
            <a href="painel-cliente.php" style="color: inherit; text-decoration: none;">Painel</a> / 
            <span style="color: var(--p-emerald);">Edição de Perfil</span>
        </nav>

        <header style="margin-bottom: 60px;">
            <h1 class="font-heading" style="font-size: clamp(2rem, 8vw, 4rem); line-height: 1; margin: 0; font-style: italic;">
                Configurações <span style="color: var(--p-emerald);">Pessoais</span>
            </h1>
            <p style="font-size: var(--s-font-small); text-transform: uppercase; margin-top: 15px; letter-spacing: 2px; opacity: 0.5;">
                ✦ Mantenha seu rastro digital atualizado
            </p>
        </header>

        <form method="POST" action="perfil-editar.php" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['token_csrf'] ?? '' ?>">

            <!-- Dados Básicos -->
            <div style="grid-column: span 2;">
                <h3 class="text-label" style="margin-bottom: 30px; border-bottom: 1px solid var(--p-border); padding-bottom: 15px;">Informações Essenciais</h3>
            </div>

            <div class="minimal-form-group">
                <label>Nome Completo</label>
                <input type="text" name="nome" value="<?= e($dados['nome'] ?? '') ?>" class="minimal-input" required>
            </div>

            <div class="minimal-form-group">
                <label>Endereço de E-mail</label>
                <input type="email" name="email" value="<?= e($dados['usuario_email'] ?? '') ?>" class="minimal-input" required>
            </div>

            <div class="minimal-form-group">
                <label>CPF (Identificação)</label>
                <input type="text" name="cpf" value="<?= e($dados['cpf'] ?? '') ?>" class="minimal-input" placeholder="000.000.000-00">
            </div>

            <div class="minimal-form-group">
                <label>Telefone / WhatsApp</label>
                <input type="text" name="telefone" value="<?= e($dados['telefone'] ?? '') ?>" class="minimal-input" placeholder="(00) 00000-0000">
            </div>

            <!-- Endereço -->
            <div style="grid-column: span 2; margin-top: 30px;">
                <h3 class="text-label" style="margin-bottom: 30px; border-bottom: 1px solid var(--p-border); padding-bottom: 15px;">Localização & Entrega</h3>
            </div>

            <div class="minimal-form-group">
                <label>CEP</label>
                <input type="text" name="cep" id="cep" value="<?= e($dados['cep'] ?? '') ?>" class="minimal-input" maxlength="9">
            </div>

            <div class="minimal-form-group">
                <label>Logradouro (Rua/Av)</label>
                <input type="text" name="endereco" id="endereco" value="<?= e($dados['endereco'] ?? '') ?>" class="minimal-input">
            </div>

            <div class="minimal-form-group">
                <label>Número</label>
                <input type="text" name="numero" id="numero" value="<?= e($dados['numero'] ?? '') ?>" class="minimal-input">
            </div>

            <div class="minimal-form-group">
                <label>Bairro</label>
                <input type="text" name="bairro" id="bairro" value="<?= e($dados['bairro'] ?? '') ?>" class="minimal-input">
            </div>

            <div class="minimal-form-group">
                <label>Cidade</label>
                <input type="text" name="cidade" id="cidade" value="<?= e($dados['cidade'] ?? '') ?>" class="minimal-input">
            </div>

            <div class="minimal-form-group">
                <label>Estado (UF)</label>
                <input type="text" name="estado" id="estado" value="<?= e($dados['estado'] ?? '') ?>" class="minimal-input" maxlength="2">
            </div>

            <!-- Segurança -->
            <div style="grid-column: span 2; margin-top: 30px;">
                <h3 class="text-label" style="margin-bottom: 30px; border-bottom: 1px solid var(--p-border); padding-bottom: 15px;">Segurança da Conta</h3>
            </div>

            <div class="minimal-form-group">
                <label>Nova Senha (8+ chars, A-Z, 0-9, @)</label>
                <input type="password" name="nova_senha" id="nova_senha" class="minimal-input" placeholder="••••••••">
                <div class="strength-meter">
                    <div id="strength-bar" class="strength-bar"></div>
                </div>
                <span id="strength-text" class="strength-text" style="color: var(--p-text-dim);">Aguardando...</span>
            </div>

            <div class="minimal-form-group">
                <label>Confirmar Nova Senha</label>
                <input type="password" name="confirma_senha" id="confirma_senha" class="minimal-input" placeholder="••••••••">
                <span id="match-text" class="strength-text" style="opacity: 0;">Senhas coincidem</span>
            </div>

            <div style="grid-column: span 2; display: flex; justify-content: flex-end; margin-top: 40px;">
                <button type="submit" id="btn-salvar" class="btn-save-premium">Salvar Alterações ✦</button>
            </div>
        </form>
    </div>

    <!-- Feedbacks -->
    <?php if ($feedback): ?>
        <div class="feedback-toast feedback-<?= $feedback['type'] ?>" id="toast">
            <?= $feedback['msg'] ?>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast');
                if (toast) {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 4000);
        </script>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            function limpa_formulário_cep() {
                $("#endereco").val("");
                $("#bairro").val("");
                $("#cidade").val("");
                $("#estado").val("");
            }
            
            $("#cep").blur(function() {
                var cep = $(this).val().replace(/\D/g, '');
                if (cep != "") {
                    var valida_cep = /^[0-9]{8}$/;
                    if(valida_cep.test(cep)) {
                        $("#endereco").val("...");
                        $("#bairro").val("...");
                        $("#cidade").val("...");
                        $("#estado").val("...");

                        $.getJSON("https://viacep.com.br/ws/"+ cep +"/json/?callback=?", function(dados) {
                            if (!("erro" in dados)) {
                                $("#endereco").val(dados.logradouro);
                                $("#bairro").val(dados.bairro);
                                $("#cidade").val(dados.localidade);
                                $("#estado").val(dados.uf);
                                $("#numero").focus();
                            } else {
                                limpa_formulário_cep();
                                alert("CEP não encontrado.");
                            }
                        });
                    } else {
                        limpa_formulário_cep();
                        alert("Formato de CEP inválido.");
                    }
                } else {
                    limpa_formulário_cep();
                }
            });

            // Lógica de Força de Senha
            const $pwd = $('#nova_senha');
            const $confirm = $('#confirma_senha');
            const $bar = $('#strength-bar');
            const $text = $('#strength-text');
            const $match = $('#match-text');
            const $btn = $('#btn-salvar');

            function checkStrength(p) {
                if (!p) return { score: 0, label: 'Aguardando...', color: 'var(--p-border)' };
                let score = 0;
                if (p.length >= 8) score++;
                if (/[A-Z]/.test(p)) score++;
                if (/[0-9]/.test(p)) score++;
                if (/[^a-zA-Z0-9]/.test(p)) score++;

                if (score <= 1) return { score: 25, label: 'Fraca', color: '#ef4444' };
                if (score < 4) return { score: 50, label: 'Média', color: '#f59e0b' };
                return { score: 100, label: 'Forte (Segura)', color: '#D4AF37' };
            }

            function validateForm() {
                const p = $pwd.val();
                const c = $confirm.val();
                const strength = checkStrength(p);
                
                // Mudar barra
                $bar.css({ 'width': strength.score + '%', 'background': strength.color });
                $text.text(strength.label).css('color', strength.color);

                // Check match
                if (p && c) {
                    $match.css('opacity', '1');
                    if (p === c) {
                        $match.text('Senhas coincidem').css('color', '#D4AF37');
                    } else {
                        $match.text('Senhas não coincidem').css('color', '#ef4444');
                    }
                } else {
                    $match.css('opacity', '0');
                }

                // Bloqueio do Botão
                const isStrong = strength.score === 100;
                const matches = p === c;
                
                if (p.length > 0) {
                    if (isStrong && matches) {
                        $btn.prop('disabled', false);
                    } else {
                        $btn.prop('disabled', true);
                    }
                } else {
                    $btn.prop('disabled', false); // Permite salvar outros dados se não mexer na senha
                }
            }

            $pwd.add($confirm).on('keyup input', validateForm);
        });
    </script>
</main>

<?php include 'includes/footer.php'; ?>
