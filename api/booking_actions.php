<?php
/**
 * 🚀 Loja - Ação de Agendamento (Controller / Salvar)
 * Versão Refatorada: PT-BR, Segurança Máxima e Arquitetura MVC.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

// ── Utilidades de Segurança ──────────────────────────────────
function base64UrlEncode($dados) {
    return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($dados));
}

function gerarJWT($payload) {
    $segredo = 'ztH59hpHYSJcpi0yQUsteTq5vEnnMZdi'; // Segredo Oficial do Projeto
    $cabecalho = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $base64Header = base64UrlEncode($cabecalho);
    $base64Payload = base64UrlEncode(json_encode($payload));
    $assinatura = hash_hmac('sha256', $base64Header . "." . $base64Payload, $segredo, true);
    $base64Signature = base64UrlEncode($assinatura);
    return $base64Header . "." . $base64Payload . "." . $base64Signature;
}

/**
 * 🇧🇷 Verifica se uma data é Feriado Nacional Brasileiro (Fixos e Móveis)
 */
function isFeriado($data_str) {
    if (empty($data_str)) return false;
    $timestamp = strtotime($data_str);
    $ano = (int)date('Y', $timestamp);
    $data_check = date('d/m', $timestamp);

    // Feriados Fixos
    $feriados_fixos = ['01/01', '21/04', '01/05', '07/09', '12/10', '02/11', '15/11', '20/11', '25/12'];
    if (in_array($data_check, $feriados_fixos)) return true;

    // Feriados Móveis (Cálculo preciso de Páscoa)
    $a = $ano % 19; $b = floor($ano / 100); $c = $ano % 100;
    $d = floor($b / 4); $e = $b % 4; $f = floor(($b + 8) / 25);
    $g = floor(($b - $f + 1) / 3); $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = floor($c / 4); $k = $c % 4; $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = floor(($a + 11 * $h + 22 * $l) / 451);
    $mes = floor(($h + $l - 7 * $m + 114) / 31);
    $dia = (($h + $l - 7 * $m + 114) % 31) + 1;
    
    $pascoa = new DateTime("$ano-$mes-$dia");
    
    $feriados_moveis = [
        $pascoa->format('d/m'), // Páscoa
        (clone $pascoa)->modify('-2 days')->format('d/m'), // Sexta Santa
        (clone $pascoa)->modify('-47 days')->format('d/m'), // Carnaval
        (clone $pascoa)->modify('+60 days')->format('d/m'), // Corpus Christi
    ];
    
    return in_array($data_check, $feriados_moveis);
}


// 1. Validação de Segurança (CSRF)
$token_recebido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['token_csrf'] ?? '';
if (empty($token_recebido) || $token_recebido !== ($_SESSION['token_csrf'] ?? '')) {
    http_response_code(403);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Falha na validação de segurança (CSRF).']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

// 2. Captura e Sanitização (PT-BR) usando filter_var
$cpf           = filter_var($_POST['cpf'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$id_profissional = filter_var($_POST['id_profissional'] ?? '', FILTER_SANITIZE_NUMBER_INT);
$id_tratamento = filter_var($_POST['id_tratamento'] ?? '', FILTER_SANITIZE_NUMBER_INT);
$nome          = filter_var($_POST['nome'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$telefone      = filter_var($_POST['whatsapp'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$email         = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$data          = filter_var($_POST['data'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$hora          = filter_var($_POST['horario'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$cep           = filter_var($_POST['cep'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$endereco      = filter_var($_POST['endereco'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$numero        = filter_var($_POST['numero'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$complemento   = filter_var($_POST['complemento'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$bairro        = filter_var($_POST['bairro'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$cidade        = filter_var($_POST['cidade'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$estado        = filter_var($_POST['estado'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
$forma_pag     = filter_var($_POST['forma_pagamento'] ?? 'Pagamento no Local', FILTER_SANITIZE_SPECIAL_CHARS);

// Validação de campos obrigatórios
if (!$id_tratamento || !$nome || !$telefone || !$data || !$hora) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Por favor, preencha todos os campos obrigatórios.']);
    exit;
}

// ── 3. Validações de Inteligência de Negócio (PT-BR) ──────────
try {
    $data_agendamento = new DateTime($data . ' ' . $hora);
    $agora = new DateTime();

    // a) Bloqueio de Domingos
    if ($data_agendamento->format('N') == 7) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'O Studio não realiza atendimentos aos domingos.']);
        exit;
    }

    // b) Bloqueio de Feriados Nacionais
    if (isFeriado($data)) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'A data selecionada é um feriado nacional. O Studio estará fechado.']);
        exit;
    }

    // c) Bloqueio Retroativo e Margem de Preparação (Flexível para 1h)
    // Reduzimos 5 minutos da margem para evitar que 15:01 bloqueie o horário das 16:00 por detalhe.
    $limite_minimo = clone $agora;
    $limite_minimo->modify('+55 minutes'); 

    if ($data_agendamento < $limite_minimo) {
        $msg = ($data_agendamento->format('Y-m-d') === $agora->format('Y-m-d')) 
            ? 'Para agendamentos hoje, é necessário antecedência de aproximadamente 1 hora.' 
            : 'Não é possível realizar agendamentos para datas ou horários passados.';
            
        echo json_encode(['sucesso' => false, 'mensagem' => $msg]);
        exit;
    }

    // d) Limite de 30 dias futuros
    $limite_futuro = clone $agora;
    $limite_futuro->modify('+30 days');
    if ($data_agendamento > $limite_futuro) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'A agenda do Studio aceita reservas apenas para os próximos 30 dias.']);
        exit;
    }

    // e) Verificação de Disponibilidade (Impede Horários Duplicados)
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM agendamentos WHERE data = ? AND hora = ? AND status != 'Cancelado'");
    $stmtCheck->execute([$data, $hora]);
    if ($stmtCheck->fetchColumn() > 0) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Este horário já foi reservado por outro cliente. Por favor, escolha outra opção na nossa agenda.']);
        exit;
    }

} catch (Exception $e_valida) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro na validação da data: ' . $e_valida->getMessage()]);
    exit;
}

try {
    // 3. Busca detalhes do tratamento (Campos Traduzidos)
    $stmtT = $pdo->prepare("SELECT nome, preco FROM tratamentos WHERE id = ?");
    $stmtT->execute([$id_tratamento]);
    $tratamento = $stmtT->fetch();

    if (!$tratamento) {
        throw new Exception("Tratamento selecionado é inválido.");
    }

    $nome_servico = $tratamento['nome'];
    $preco        = $tratamento['preco'];
    $agora        = date('Y-m-d H:i:s');
    $token_seguro = bin2hex(random_bytes(16)); // Token de Segurança Único

    // Busca nome do profissional
    $nome_profissional = "Não Informado";
    if ($id_profissional) {
        $stmtP = $pdo->prepare("SELECT c.nome FROM profissionais p JOIN clientes c ON p.cliente_id = c.id WHERE p.id = ?");
        $stmtP->execute([$id_profissional]);
        $nome_profissional = $stmtP->fetchColumn() ?: "Não Informado";
    }


    // 4. Persistência no Banco de Dados (Colunas em PT-BR)
    $sql = "INSERT INTO agendamentos 
            (nome, telefone, email, cpf, data, hora, status, criado_em, atualizado_em, nome_servico, preco, id_tratamento, id_profissional, cep, endereco, numero, complemento, bairro, cidade, estado, forma_pagamento, token_seguro) 
            VALUES 
            (:nome, :telefone, :email, :cpf, :data, :hora, :status, :criado, :atualizado, :servico, :preco, :id_t, :id_p, :cep, :endereco, :num, :comp, :bairro, :cidade, :estado, :forma_pag, :token_s)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'       => $nome,
        ':telefone'   => $telefone,
        ':email'      => $email,
        ':cpf'        => $cpf,
        ':data'       => $data,
        ':hora'       => $hora,
        ':status'     => 'Pendente',
        ':criado'     => $agora,
        ':atualizado' => $agora,
        ':servico'    => $nome_servico,
        ':preco'      => $preco,
        ':id_t'       => $id_tratamento,
        ':id_p'       => $id_profissional,
        ':cep'        => $cep,
        ':endereco'   => $endereco,
        ':num'        => $numero,
        ':comp'       => $complemento,
        ':bairro'     => $bairro,
        ':cidade'     => $cidade,
        ':estado'     => $estado,
        ':forma_pag'  => $forma_pag,
        ':token_s'    => $token_seguro
    ]);

    $id_agendamento = $pdo->lastInsertId();

    // 5. Integração Webhook Oficial (Padrão Altamente Robusto - Sem cURL)
    try {
        $url_webhook = "https://autowebhook.appsoftbrazil.app.br/webhook/agendamento-feito";
        
        // Formata telefone (apenas números e prefixo 55)
        $telefone_limpo = preg_replace('/\D/', '', $telefone);
        if (strlen($telefone_limpo) <= 11) {
            $telefone_limpo = "55" . $telefone_limpo;
        }

        // 4. Montar Payload Completo (Padrão Loja - PT-BR)
        $data_formatada_webhook = date('d/m/Y', strtotime($data)) . ' às ' . $hora;
        $endereco_texto = $endereco . ", " . $numero;
        if (!empty($complemento)) $endereco_texto .= " - " . $complemento;

        $dados_post = json_encode([
            'id_agendamento'    => $id_agendamento,
            'nome_cliente'      => $nome,
            'cpf_cliente'       => $cpf,
            'telefone'          => $telefone_limpo,
            'email_cliente'     => $email,
            'data'              => $data_formatada_webhook,
            'servico'           => $nome_servico,
            'profissional'      => $nome_profissional,
            'valor'             => 'R$ ' . number_format((float)$preco, 2, ',', '.'),
            'forma_pagamento'   => $forma_pag,
            'endereco'          => $endereco_texto,
            'bairro'            => $bairro,
            'cidade_estado'     => $cidade . " / " . $estado,
            'cep'               => $cep,
            'status'            => 'Pendente de Confirmação',
            'criado_em'         => date('d/m/Y H:i:s')
        ], JSON_UNESCAPED_UNICODE);

        // Geração do Token de Autorização (JWT)
        $token_jwt = gerarJWT([
            'site' => 'loja',
            'agendamentoId' => (int)$id_agendamento
        ]);

        // Configuração de Contexto (Máxima Resiliência com Autenticação JWT)
        $opcoes_fluxo = [
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/json\r\n" .
                             "Accept: application/json\r\n" .
                             "Authorization: Bearer " . $token_jwt . "\r\n",
                'content' => $dados_post,
                'timeout' => 15,
                'ignore_errors' => true 
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ];

        $contexto = stream_context_create($opcoes_fluxo);
        $resultado_webhook = @file_get_contents($url_webhook, false, $contexto);
        
        if ($resultado_webhook === false) {
            registrar_log("Falha Crítica na Conexão com Webhook (PT-BR).");
        } else {
            registrar_log("Resposta do Webhook: " . $resultado_webhook);
        }

    } catch (Exception $erro_webhook) {
        registrar_log("Erro no Webhook Oficial (PT-BR): " . $erro_webhook->getMessage());
    }

    // 6. Resposta Final (Sucesso MVC)
    // Armazena o token na sessão para visualização segura sem expor na URL
    $_SESSION['ultimo_agendamento_token'] = $token_seguro;

    echo json_encode([
        'sucesso' => true, 
        'mensagem' => 'Agendamento realizado com sucesso!',
        'id' => $id_agendamento,
        'redirect' => 'obrigado_agendamento.php'
    ]);
    exit;
} catch (Exception $e) {
    registrar_log("Erro Técnico Agendamento: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Houve um erro técnico. Tente novamente mais tarde.']);
}
