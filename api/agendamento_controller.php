<?php
/**
 * 🎮 Loja - Controlador de Agendamento (Controller)
 * Gerencia a busca de tratamentos, disponibilidade de horários e regras de negócio.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$acao = $_GET['acao'] ?? '';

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
        $pascoa->format('d/m'),
        (clone $pascoa)->modify('-2 days')->format('d/m'), // Sexta Santa
        (clone $pascoa)->modify('-47 days')->format('d/m'), // Carnaval
        (clone $pascoa)->modify('+60 days')->format('d/m'), // Corpus Christi
    ];
    
    return in_array($data_check, $feriados_moveis);
}


switch ($acao) {
    case 'buscar_tratamentos':
        try {
            $stmt = $pdo->query("SELECT id, nome, preco, imagem FROM tratamentos WHERE ativo = 1 ORDER BY nome ASC");
            $tratamentos = $stmt->fetchAll();
            echo json_encode(['sucesso' => true, 'dados' => $tratamentos]);
        } catch (Exception $e) {
            registrar_log("Erro buscar_tratamentos: " . $e->getMessage());
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao carregar especialidades.']);
        }
        break;

    case 'buscar_profissionais':
        $id_tratamento = (int)($_GET['id_tratamento'] ?? 0);
        if (!$id_tratamento) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Tratamento não informado.']);
            exit;
        }

        try {
            $sql = "SELECT p.id, c.nome, p.especialidade, p.foto 
                    FROM profissionais p
                    JOIN clientes c ON p.cliente_id = c.id
                    JOIN profissional_tratamento pt ON pt.profissional_id = p.id
                    WHERE pt.tratamento_id = ? AND p.ativo = 1
                    ORDER BY c.nome ASC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_tratamento]);
            $profissionais = $stmt->fetchAll();
            echo json_encode(['sucesso' => true, 'dados' => $profissionais]);
        } catch (Exception $e) {
            registrar_log("Erro buscar_profissionais: " . $e->getMessage());
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao carregar profissionais.']);
        }
        break;

    case 'verificar_disponibilidade':
        $data = $_GET['data'] ?? '';
        if (empty($data)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Data não informada']);
            exit;
        }

        // 1. Verificação de Domingo ou Feriado (Bloqueio Total)
        $dia_semana = (int)date('N', strtotime($data));
        if ($dia_semana === 7 || isFeriado($data)) {
            echo json_encode(['sucesso' => true, 'dados' => [], 'mensagem' => 'O Studio não opera em domingos ou feriados.']);
            exit;
        }

        // Definindo Horários de Atendimento (07:00 às 19:00)
        $horarios_atendimento = [];
        $inicio = 7;
        $fim = 19;
        
        for ($hora = $inicio; $hora <= $fim; $hora++) {
            $hora_formatada = str_pad((string)$hora, 2, '0', STR_PAD_LEFT);
            $horarios_atendimento[] = "$hora_formatada:00";
            if ($hora < $fim) {
                $horarios_atendimento[] = "$hora_formatada:30";
            }
        }
        
        try {
            $id_profissional = (int)($_GET['profissional_id'] ?? 0);
            
            // Busca horários já ocupados para esta data e profissional
            $sql_ocupados = "SELECT hora FROM agendamentos WHERE data = ? AND status != 'Cancelado'";
            $params_ocupados = [$data];
            
            if ($id_profissional > 0) {
                $sql_ocupados .= " AND id_profissional = ?";
                $params_ocupados[] = $id_profissional;
            }

            $stmt = $pdo->prepare($sql_ocupados);
            $stmt->execute($params_ocupados);
            $ocupados = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // Variáveis para trava de tempo (Margem flexível de 55min para 1h)
            $hoje = date('Y-m-d');
            $agora_timestamp = time();
            $limite_preparacao = $agora_timestamp + 3300; // 55 minutos em segundos

            $resultado = [];
            foreach ($horarios_atendimento as $h) {
                $disponivel = true;

                // 1. Verifica se já está ocupado no banco (Exato ou similar)
                foreach ($ocupados as $o) {
                    if (substr($o, 0, 5) === $h) {
                        $disponivel = false;
                        break;
                    }
                }

                // 2. Se for hoje, aplica a trava de 1 hora de antecedência
                if ($disponivel && $data === $hoje) {
                    $horario_item_timestamp = strtotime("$data $h");
                    if ($horario_item_timestamp < $limite_preparacao) {
                        $disponivel = false;
                    }
                }

                $resultado[] = [
                    'hora' => $h,
                    'disponivel' => $disponivel
                ];
            }

            echo json_encode(['sucesso' => true, 'dados' => $resultado]);
        } catch (Exception $e) {
            registrar_log("Erro verificar_disponibilidade: " . $e->getMessage());
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao verificar agenda.']);
        }
        break;

    default:
        echo json_encode(['sucesso' => false, 'mensagem' => 'Ação inválida']);
        break;
}
