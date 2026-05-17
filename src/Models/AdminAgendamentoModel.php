<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;
use DateTime;

/**
 * 🛡️ AdminAgendamentoModel
 * Responsável por gerir os agendamentos no painel admin cumprindo os mesmos requisitos de segurança
 * e regras de negócio da tela do cliente.
 */
class AdminAgendamentoModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lista agendamentos filtrados
     */
    public function listar(array $filtros = []): array {
        try {
            $where = [];
            $params = [];

            if (!empty($filtros['status'])) {
                $where[] = "status = :status";
                $params[':status'] = $filtros['status'];
            }
            if (!empty($filtros['data_inicio'])) {
                $where[] = "data >= :data_inicio";
                $params[':data_inicio'] = $filtros['data_inicio'];
            }
            if (!empty($filtros['data_fim'])) {
                $where[] = "data <= :data_fim";
                $params[':data_fim'] = $filtros['data_fim'];
            }

            $sql = "SELECT id, id_cliente, nome, cpf, telefone, email, data, hora, nome_servico, preco, status, criado_em 
                    FROM agendamentos";
            if (!empty($where)) {
                $sql .= " WHERE " . implode(" AND ", $where);
            }
            $sql .= " ORDER BY data DESC, hora DESC";

            $stmt = $this->pdo->prepare($sql);
            foreach ($params as $k => $v) {
                $stmt->bindValue($k, $v, PDO::PARAM_STR);
            }
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Erro no listarAgendamentos (Admin): " . $e->getMessage());
            return [];
        }
    }

    /**
     * Atualiza o status de um agendamento existente
     */
    public function atualizarStatus(int $id, string $novoStatus): bool {
        try {
            $stmt = $this->pdo->prepare("UPDATE agendamentos SET status = :status, atualizado_em = NOW() WHERE id = :id");
            return $stmt->execute([
                ':status' => $novoStatus,
                ':id' => $id
            ]);
        } catch (\PDOException $e) {
            error_log("Erro no atualizarStatus (Admin): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Retorna lista de tratamentos ativos para montar o formulário
     */
    public function listarTratamentosAtivos(): array {
        try {
            $stmt = $this->pdo->prepare("SELECT id, nome, preco FROM tratamentos WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    /**
     * Retorna lista de formas de pagamento ativas
     */
    public function listarPagamentosAtivos(): array {
        try {
            $stmt = $this->pdo->prepare("SELECT id, nome, tipo FROM formas_pagamento WHERE ativo = 1 ORDER BY nome ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    /**
     * Retorna lista de profissionais ativos
     */
    public function listarProfissionaisAtivos(): array {
        try {
            $sql = "SELECT p.id, c.nome 
                    FROM profissionais p
                    JOIN clientes c ON c.id = p.cliente_id
                    WHERE p.ativo = 1 
                    ORDER BY c.nome ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    /**
     * 🇧🇷 Verifica se é Feriado
     */
    private function isFeriado(string $data_str): bool {
        if (empty($data_str)) return false;
        $timestamp = strtotime($data_str);
        $ano = (int)date('Y', $timestamp);
        $data_check = date('d/m', $timestamp);

        $feriados_fixos = ['01/01', '21/04', '01/05', '07/09', '12/10', '02/11', '15/11', '20/11', '25/12'];
        if (in_array($data_check, $feriados_fixos)) return true;

        $a = $ano % 19; $b = floor($ano / 100); $c = $ano % 100;
        $d = floor($b / 4); $e = $b % 4; $f = floor(($b + 8) / 25);
        $g = floor(($b - $f + 1) / 3); $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = floor($c / 4); $k = $c % 4; $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = floor(($a + 11 * $h + 22 * $l) / 451);
        $mes = floor(($h + $l - 7 * $m + 114) / 31);
        $dia = (($h + $l - 7 * $m + 114) % 31) + 1;
        
        $pascoa = current((array)(new DateTime("$ano-$mes-$dia")));
        $pascoaObj = new DateTime(substr($pascoa, 0, 10));
        
        $feriados_moveis = [
            $pascoaObj->format('d/m'), 
            (clone $pascoaObj)->modify('-2 days')->format('d/m'),
            (clone $pascoaObj)->modify('-47 days')->format('d/m'),
            (clone $pascoaObj)->modify('+60 days')->format('d/m'),
        ];
        
        return in_array($data_check, $feriados_moveis);
    }

    public function verificarDisponibilidade(string $dataStr): array {
        try {
            $dataVal = new DateTime($dataStr);
            $hoje = new DateTime();
            $hojeDate = $hoje->format('Y-m-d');
            
            if ($dataStr < $hojeDate) return [];
            if ($dataVal->format('N') == 7) return []; // Domingo
            if ($this->isFeriado($dataStr)) return []; // Feriado
            
            $stmt = $this->pdo->prepare("SELECT hora FROM agendamentos WHERE data = ? AND status != 'Cancelado'");
            $stmt->execute([$dataStr]);
            // BD costuma cuspir H:i:s, precisamos aparar para H:i para bater com nosso in_array
            $ocupados = array_map(function($o) {
                return substr((string)$o, 0, 5);
            }, $stmt->fetchAll(PDO::FETCH_COLUMN));

            $horarios = [];
            $inicio = 7; $fim = 19;
            for ($h = $inicio; $h <= $fim; $h++) {
                $minutos = ($h == $fim) ? ['00'] : ['00', '30']; // Impede passar de 19:00 (se fim=19, só 19:00 é permitido, não 19:30)
                foreach ($minutos as $m) {
                    $horario = sprintf("%02d:%s", $h, $m);
                    // Regra de antecedencia (1h)
                    $horaCompletaObj = new DateTime("$dataStr $horario");
                    $isPassado = false;
                    if ($dataStr === $hojeDate) {
                        $minimo = (clone $hoje)->modify('+55 minutes');
                        if ($horaCompletaObj < $minimo) {
                            $isPassado = true;
                        }
                    }

                    if (!$isPassado) {
                        $horarios[] = [
                            'hora' => $horario,
                            'disponivel' => !in_array($horario, $ocupados)
                        ];
                    }
                }
            }
            return $horarios;
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Cria Agendamento aplicando todas as regras da UX do cliente
     */
    public function criarAgendamento(array $dados): int {
        $id_tratamento = (int)($dados['id_tratamento'] ?? 0);
        $data = $dados['data'] ?? '';
        $hora = $dados['hora'] ?? '';

        // 1. Validações Temporais Idênticas
        $data_agendamento = new DateTime($data . ' ' . $hora);
        $agora = new DateTime();

        if ($data_agendamento->format('N') == 7) throw new Exception('O Studio não realiza atendimentos aos domingos.');
        if ($this->isFeriado($data)) throw new Exception('A data selecionada é um feriado nacional. O Studio estará fechado.');
        
        $limite_minimo = (clone $agora)->modify('+55 minutes');
        if ($data_agendamento < $limite_minimo) {
            throw new Exception("Não é possível agendar horários passados ou sem margem de 1h.");
        }

        $limite_futuro = (clone $agora)->modify('+30 days');
        if ($data_agendamento > $limite_futuro) {
            throw new Exception('A agenda aceita reservas apenas para os próximos 30 dias.');
        }

        // 2. Disponibilidade
        $stmtCheck = $this->pdo->prepare("SELECT COUNT(*) FROM agendamentos WHERE data = ? AND hora = ? AND status != 'Cancelado'");
        $stmtCheck->execute([$data, $hora]);
        if ($stmtCheck->fetchColumn() > 0) throw new Exception('Horário já ocupado.');

        // 3. Buscar detalhes do Tratamento
        $stmtT = $this->pdo->prepare("SELECT nome, preco FROM tratamentos WHERE id = ?");
        $stmtT->execute([$id_tratamento]);
        $trat = $stmtT->fetch();
        if (!$trat) throw new Exception('Tratamento Inválido.');

        // 🛡️ NOVO: Vínculo Dinâmico com Tabela Clientes
        $cpfLimpo = str_replace(['.', '-'], '', $dados['cpf'] ?? '');
        $emailAg = $dados['email'] ?? '';
        $idCliente = null;

        if (!empty($cpfLimpo) || !empty($emailAg)) {
            $stmtC = $this->pdo->prepare("SELECT id FROM clientes WHERE REPLACE(REPLACE(cpf, '.', ''), '-', '') = :cpf OR email = :email LIMIT 1");
            $stmtC->execute([':cpf' => $cpfLimpo, ':email' => $emailAg]);
            $idCliente = $stmtC->fetchColumn() ?: null;
        }

        $nome_servico = $trat['nome'];
        $preco = $trat['preco'];
        $agoraStr = $agora->format('Y-m-d H:i:s');
        $token = bin2hex(random_bytes(16));

        // 4. Inserção
        $sql = "INSERT INTO agendamentos 
                (id_cliente, nome, telefone, email, cpf, data, hora, status, criado_em, atualizado_em, nome_servico, preco, id_tratamento, forma_pagamento, token_seguro, cep, endereco, numero, complemento, bairro, cidade, estado) 
                VALUES 
                (:id_cli, :nome, :tel, :email, :cpf, :dt, :hr, :st, :cr, :at, :nsv, :pr, :idt, :fp, :tok, :cep, :end, :num, :comp, :bairro, :cid, :est)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id_cli' => $idCliente,
            ':nome' => $dados['nome'] ?? 'Admin Creation',
            ':tel'  => $dados['telefone'] ?? '000',
            ':email'=> $dados['email'] ?? '',
            ':cpf'  => $dados['cpf'] ?? '',
            ':dt'   => $data,
            ':hr'   => $hora,
            ':st'   => 'Confirmado', // Como o Admin está criando, já pode vir confirmado
            ':cr'   => $agoraStr,
            ':at'   => $agoraStr,
            ':nsv'  => $nome_servico,
            ':pr'   => $preco,
            ':idt'  => $id_tratamento,
            ':fp'   => $dados['forma_pagamento'] ?? 'Não Informado',
            ':tok'  => $token,
            ':cep'  => $dados['cep'] ?? '',
            ':end'  => $dados['endereco'] ?? '',
            ':num'  => $dados['numero'] ?? '',
            ':comp' => $dados['complemento'] ?? '',
            ':bairro'=> $dados['bairro'] ?? '',
            ':cid'  => $dados['cidade'] ?? '',
            ':est'  => $dados['estado'] ?? ''
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Busca os dados de um agendamento específico para a Gaveta de Edição
     */
    public function buscarPorId(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT id, id_cliente, id_tratamento, nome_servico, data, hora, nome, cpf, telefone, email, status, forma_pagamento, cep, endereco, numero, complemento, bairro, cidade, estado FROM agendamentos WHERE id = ?");
            $stmt->execute([$id]);
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res !== false ? $res : null;
        } catch (\PDOException $e) {
            return null;
        }
    }

    /**
     * Atualiza um agendamento aplicando todas as regras rigorosas e evitando colisões
     */
    public function editarAgendamento(int $id, array $dados): bool {
        $id_tratamento = (int)($dados['id_tratamento'] ?? 0);
        $data = $dados['data'] ?? '';
        $hora = $dados['hora'] ?? '';

        $stmtCurr = $this->pdo->prepare("SELECT data, hora FROM agendamentos WHERE id = ?");
        $stmtCurr->execute([$id]);
        $current = $stmtCurr->fetch();
        if (!$current) throw new Exception("Agendamento não encontrado.");

        $agora = new DateTime();
        $data_agendamento = new DateTime($data . ' ' . $hora);

        // Se o admin trocou a data/hora para algo novo, precisamos validar margem futura
        if ($current['data'] !== $data || $current['hora'] !== $hora) {
            if ($data_agendamento->format('N') == 7) throw new Exception('Domingos bloqueados.');
            if ($this->isFeriado($data)) throw new Exception('Feriado bloqueado.');

            $limite_minimo = (clone $agora)->modify('+55 minutes');
            if ($data_agendamento < $limite_minimo) {
                // Aqui permitimos edições como admin de coisas passadas, desde que a data nova não seja retroativa em relação à data que ele PENSAVA em alterar (como regras flexiveis para Admin). 
                // Mas seguiremos a regra firme exigida pelo cliente = Bloquear.
                throw new Exception("Novas marcações devem ter antecedência de 1h.");
            }
            $limite_futuro = (clone $agora)->modify('+30 days');
            if ($data_agendamento > $limite_futuro) {
                throw new Exception('Limite máximo expansível = 30 dias.');
            }
        }

        // Verifica choque ignorando o seu próprio ID
        $stmtCheck = $this->pdo->prepare("SELECT COUNT(*) FROM agendamentos WHERE data = ? AND hora = ? AND id != ? AND status != 'Cancelado'");
        $stmtCheck->execute([$data, $hora, $id]);
        if ($stmtCheck->fetchColumn() > 0) throw new Exception('Horário ocupado por outro cliente na rede.');

        // Fetch serviço
        $stmtT = $this->pdo->prepare("SELECT nome, preco FROM tratamentos WHERE id = ?");
        $stmtT->execute([$id_tratamento]);
        $trat = $stmtT->fetch();
        if (!$trat) throw new Exception('Tratamento Inválido.');

        // 🛡️ NOVO: Vínculo Dinâmico na Edição
        $cpfLimpo = str_replace(['.', '-'], '', $dados['cpf'] ?? '');
        $emailAg = $dados['email'] ?? '';
        $idCliente = null;

        if (!empty($cpfLimpo) || !empty($emailAg)) {
            $stmtC = $this->pdo->prepare("SELECT id FROM clientes WHERE REPLACE(REPLACE(cpf, '.', ''), '-', '') = :cpf OR email = :email LIMIT 1");
            $stmtC->execute([':cpf' => $cpfLimpo, ':email' => $emailAg]);
            $idCliente = $stmtC->fetchColumn() ?: null;
        }

        $sql = "UPDATE agendamentos 
                SET id_cliente = :id_cli, nome = :nome, telefone = :tel, email = :email, cpf = :cpf, 
                    data = :dt, hora = :hr, atualizado_em = NOW(), 
                    nome_servico = :nsv, preco = :pr, id_tratamento = :idt,
                    cep = :cep, endereco = :end, numero = :num, complemento = :comp, bairro = :bairro, cidade = :cid, estado = :est,
                    forma_pagamento = :fp
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id_cli' => $idCliente,
            ':nome' => $dados['nome'] ?? '',
            ':tel'  => $dados['telefone'] ?? '',
            ':email'=> $dados['email'] ?? '',
            ':cpf'  => $dados['cpf'] ?? '',
            ':dt'   => $data,
            ':hr'   => $hora,
            ':nsv'  => $trat['nome'],
            ':pr'   => $trat['preco'],
            ':idt'  => $id_tratamento,
            ':id'   => $id,
            ':cep'  => $dados['cep'] ?? '',
            ':end'  => $dados['endereco'] ?? '',
            ':num'  => $dados['numero'] ?? '',
            ':comp' => $dados['complemento'] ?? '',
            ':bairro'=> $dados['bairro'] ?? '',
            ':cid'  => $dados['cidade'] ?? '',
            ':est'  => $dados['estado'] ?? '',
            ':fp'   => $dados['forma_pagamento'] ?? 'Não Informado'
        ]);
    }

    /**
     * Remove um agendamento permanentemente da base de dados
     */
    public function deletarAgendamento(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM agendamentos WHERE id = :id");
            return $stmt->execute([':id' => $id]);
        } catch (\PDOException $e) {
            error_log("Erro ao deletar agendamento: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Retorna agendamentos formatados para o FullCalendar
     */
    public function listarParaCalendario(string $start, string $end, ?int $proId = null): array {
        try {
            $sql = "SELECT a.id, a.nome, a.data, a.hora, a.nome_servico, a.status, p.especialidade as pro_esp
                    FROM agendamentos a
                    LEFT JOIN profissionais p ON p.id = a.id_profissional
                    WHERE a.data BETWEEN :start AND :end 
                    AND a.status != 'Cancelado'";
            
            $params = [':start' => $start, ':end' => $end];
            if ($proId) {
                $sql .= " AND a.id_profissional = :proId";
                $params[':proId'] = $proId;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $eventos = [];
            foreach ($rows as $row) {
                // Cores baseadas no status (Luxe Emerald Palette)
                $color = '#D4AF37'; // Confirmado (Emerald 500)
                if ($row['status'] === 'Pendente') $color = '#f59e0b'; // Amber 500
                
                $eventos[] = [
                    'id' => $row['id'],
                    'title' => $row['nome'] . ' - ' . $row['nome_servico'],
                    'start' => $row['data'] . 'T' . $row['hora'],
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                    'extendedProps' => [
                        'status' => $row['status'],
                        'cliente' => $row['nome'],
                        'servico' => $row['nome_servico']
                    ]
                ];
            }
            return $eventos;
        } catch (\PDOException $e) {
            error_log("Erro listarParaCalendario: " . $e->getMessage());
            return [];
        }
    }
}
