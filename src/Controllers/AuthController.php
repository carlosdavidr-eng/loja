<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AuthModel;

/**
 * 🎮 AuthController - Loja
 * Gerencia autenticação tradicional e Google OAuth.
 * Usa file_get_contents (nativo) ao invés de curl para compatibilidade máxima.
 */
class AuthController {
    private AuthModel $model;
    private ?\PDO $pdo;

    public function __construct(AuthModel $model, ?\PDO $pdo = null) {
        $this->model = $model;
        $this->pdo = $pdo;
    }

    public function exibirLogin(): void {
        $page_title = "Entrar | Loja | Barra do Garças";
        $page_description = "Acesse sua conta no Loja em Barra do Garças - MT. Gerencie seus agendamentos e acompanhe seus pedidos de produtos capilares.";
        require_once dirname(__DIR__) . '/Views/login_view.php';
    }

    public function loginTradicional(): void {
        header('Content-Type: application/json');
        
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = $_POST['senha'] ?? '';

        if (!$email || !$senha) {
            echo json_encode(['sucesso' => false, 'erro' => 'Preencha todos os campos.']);
            exit;
        }

        $user = $this->model->validarCredenciais($email, $senha);

        if ($user) {
            $this->logarUsuario($user);
            echo json_encode(['sucesso' => true, 'redirect' => BASE_URL . $this->getRedirect($user['nivel'])]);
        } else {
            echo json_encode(['sucesso' => false, 'erro' => 'E-mail ou senha inválidos.']);
        }
        exit;
    }

    public function loginGoogle(): void {
        $url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
            'client_id'     => GOOGLE_CLIENT_ID,
            'redirect_uri'  => GOOGLE_REDIRECT_URL,
            'response_type' => 'code',
            'scope'         => 'email profile',
            'access_type'   => 'online'
        ]);

        header("Location: $url");
        exit;
    }

    public function callbackGoogle(string $code): void {
        try {
            // 1. Trocar código por Token (file_get_contents nativo — sem extensão curl)
            $tokenPayload = http_build_query([
                'client_id'     => GOOGLE_CLIENT_ID,
                'client_secret' => GOOGLE_CLIENT_SECRET,
                'redirect_uri'  => GOOGLE_REDIRECT_URL,
                'grant_type'    => 'authorization_code',
                'code'          => $code
            ]);

            $caCertPath = __DIR__ . '/../../includes/cacert.pem';
            $sslOptions = (defined('AMBIENTE') && AMBIENTE === 'producao') ? [
                'verify_peer'      => true,
                'verify_peer_name' => true
            ] + (file_exists($caCertPath) ? ['cafile' => $caCertPath] : []) : [
                'verify_peer'      => false,
                'verify_peer_name' => false
            ];

            $ctxToken = stream_context_create([
                'http' => [
                    'method'        => 'POST',
                    'header'        => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'content'       => $tokenPayload,
                    'ignore_errors' => true
                ],
                'ssl' => $sslOptions
            ]);

            $response  = file_get_contents('https://oauth2.googleapis.com/token', false, $ctxToken);
            $tokenData = json_decode((string)$response, true);

            if (empty($tokenData['access_token'])) {
                throw new \Exception("Falha ao obter token. Resposta: " . (string)$response);
            }

            // 2. Buscar Perfil do Usuário
            $ctxPerfil = stream_context_create([
                'http' => [
                    'method'        => 'GET',
                    'header'        => "Authorization: Bearer " . $tokenData['access_token'] . "\r\n",
                    'ignore_errors' => true
                ],
                'ssl' => $sslOptions
            ]);

            $profileResponse = file_get_contents('https://www.googleapis.com/oauth2/v3/userinfo', false, $ctxPerfil);
            $profile = json_decode((string)$profileResponse, true);

            if (empty($profile['email'])) {
                throw new \Exception("Falha ao obter perfil. Resposta: " . (string)$profileResponse);
            }

            // 3. Autenticar ou Criar Usuário
            $user = $this->model->buscarOuCriarUsuarioGoogle($profile);

            if ($user) {
                $this->logarUsuario($user);
                header("Location: " . BASE_URL . $this->getRedirect($user['nivel']));
                exit;
            }

            throw new \Exception("Erro interno ao processar conta Google.");

        } catch (\Exception $e) {
            header("Location: " . BASE_URL . "login.php?erro=" . urlencode($e->getMessage()));
            exit;
        }
    }

    public function logout(): void {
        session_destroy();
        header("Location: " . BASE_URL . "login.php");
        exit;
    }

    private function logarUsuario(array $user): void {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_nome']  = $user['nome'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_level'] = $user['nivel'];
    }

    /**
     * 🖥️ Exibe formulário de solicitação de recuperação.
     */
     public function exibirEsqueceuSenha(): void {
        $page_title = "Recuperar Senha | Loja";
        require_once dirname(__DIR__) . '/Views/esqueceu_senha_view.php';
    }

    /**
     * 📧 Processa o pedido de recuperação e dispara E-mail/Webhook.
     */
    public function processarPedidoRecuperacao(): void {
        // 🛡️ Blindagem Total: Inicia captura de output para descartar lixos
        ob_start();
        header('Content-Type: application/json; charset=utf-8');

        // Blindagem CSRF
        validarCsrf();

        // Usar $_POST diretamente para maior consistência entre ambientes
        $emailRaw = $_POST['email'] ?? '';
        $email = filter_var($emailRaw, FILTER_SANITIZE_EMAIL);

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            ob_clean();
            echo json_encode(['sucesso' => false, 'erro' => 'E-mail inválido.']);
            exit;
        }

        try {
            $token = $this->model->gerarTokenRecuperacao($email);

            if ($token) {
                $link = BASE_URL . "recuperar-senha.php?token=" . $token;

                // 📝 1. SEMPRE registrar no log local (sem expor o token)
                registrar_log("🔑 Solicitação de recuperação de senha para [{$email}]");

                // 📧 2. Enviar via SMTP (PHPMailer)
                require_once dirname(__DIR__) . '/lib/EmailService.php';
                \src\lib\EmailService::enviarRecuperacao($email, $link);

                // ⚡ 3. Fallback Webhook (Opcional/Legado)
                $webhooksFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'webhooks_v2.php';
                if (file_exists($webhooksFile)) {
                    require_once $webhooksFile;
                    dispararWebhookRecuperacao($email, $link, $this->pdo);
                }
            }

            // 🛡️ Limpar qualquer warning/output que tenha ocorrido até aqui
            ob_clean();
            echo json_encode(['sucesso' => true, 'msg' => 'Se o e-mail estiver cadastrado, você receberá um link em breve. Verifique sua caixa de spam e promoções.']);
        } catch (\Throwable $e) {
            error_log("Erro [processarPedidoRecuperacao]: " . $e->getMessage());
            ob_clean();
            echo json_encode(['sucesso' => true, 'msg' => 'Se o e-mail estiver cadastrado, você receberá um link em breve.']);
        }
        exit;
    }

    /**
     * 🛡️ Exibe formulário de nova senha se o token for válido.
     */
    public function exibirRecuperarSenha(string $token): void {
        $user = $this->model->validarTokenRecuperacao($token);
        if (!$user) {
            header("Location: login.php?erro=" . urlencode("Token inválido ou expirado."));
            exit;
        }
        $page_title = "Redefinir Senha | Loja";
        require_once dirname(__DIR__) . '/Views/recuperar_senha_view.php';
    }

    /**
     * 💾 Processa a redefinição final da senha.
     */
    public function processarResetSenha(): void {
        ob_start();
        header('Content-Type: application/json');

        // Blindagem CSRF
        validarCsrf();

        $token    = $_POST['token'] ?? '';
        $senha    = $_POST['nova_senha'] ?? '';
        $confirma = $_POST['confirma_senha'] ?? '';

        if (empty($token) || empty($senha)) {
            ob_clean();
            echo json_encode(['sucesso' => false, 'erro' => 'Dados incompletos.']);
            exit;
        }

        if ($senha !== $confirma) {
            ob_clean();
            echo json_encode(['sucesso' => false, 'erro' => 'As senhas não coincidem.']);
            exit;
        }

        // 🛡️ Validação Flexível (Mínimo MÉDIA: 8+ chars e pelo menos 1 fator extra)
        $pontos = 0;
        if (strlen($senha) >= 8) $pontos++;
        if (preg_match('/[A-Z]/', $senha)) $pontos++;
        if (preg_match('/[0-9]/', $senha)) $pontos++;
        if (preg_match('/[^a-zA-Z0-9]/', $senha)) $pontos++;

        if (strlen($senha) < 8 || $pontos < 2) {
            ob_clean();
            echo json_encode(['sucesso' => false, 'erro' => 'Senha muito fraca. Use pelo menos 8 caracteres e uma letra maiúscula, número ou símbolo.']);
            exit;
        }

        $userId = $this->model->atualizarSenhaPorToken($token, $senha);
        if ($userId) {
            if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['user_id'])) {
                session_unset();
                session_destroy();
                session_start();
                $_SESSION['senha_alterada'] = true;
            }
            ob_clean();
            echo json_encode(['sucesso' => true, 'msg' => 'Senha alterada com sucesso!']);
        } else {
            ob_clean();
            echo json_encode(['sucesso' => false, 'erro' => 'Link de recuperação inválido ou expirado.']);
        }
        exit;
    }

    private function getRedirect(string $nivel): string {
        return ($nivel === 'admin') ? 'admin/index.php' : 'painel-cliente.php';
    }

    public function exibirCadastro(): void {
        $page_title = "Criar Conta | Loja | Barra do Garças";
        $page_description = "Crie sua conta no Loja em Barra do Garças - MT. Cadastre-se para acompanhar pedidos e agendamentos.";
        require_once dirname(__DIR__) . '/Views/cadastro_view.php';
    }

    public function cadastrarTradicional(): void {
        header('Content-Type: application/json');

        $nome = trim($_POST['nome'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $senha = $_POST['senha'] ?? '';
        $cpf = $_POST['cpf'] ?? '';
        $telefone = $_POST['telefone'] ?? '';

        if (!$nome || !$email || !$senha) {
            echo json_encode(['sucesso' => false, 'erro' => 'Preencha todos os campos obrigatórios.']);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['sucesso' => false, 'erro' => 'E-mail inválido.']);
            exit;
        }

        if (strlen($senha) < 8) {
            echo json_encode(['sucesso' => false, 'erro' => 'A senha deve ter pelo menos 8 caracteres.']);
            exit;
        }

        $user = $this->model->criarUsuarioTradicional($nome, $email, $senha, $cpf, $telefone);

        if ($user) {
            $this->logarUsuario($user);
            echo json_encode(['sucesso' => true, 'redirect' => BASE_URL . $this->getRedirect($user['nivel'])]);
        } else {
            echo json_encode(['sucesso' => false, 'erro' => 'Este e-mail já está cadastrado.']);
        }
        exit;
    }
}
