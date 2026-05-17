<?php
declare(strict_types=1);

namespace src\Models;

use PDO;

/**
 * 🎮 AdminDashboardModel - Loja
 * Lida com a persistência e relatórios do painel administrativo de forma segura.
 */
class AdminDashboardModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Obtém as estatísticas gerais do painel, com cálculo real de variação e dados para gráficos.
     */
    public function obterEstatisticasGerais(?string $dataInicio = null, ?string $dataFim = null, string $modoGrafico = 'diario'): array {
        try {
            // 1. Definir Período Atual e Anterior para cálculo de variação
            $dtFim = $dataFim ? new \DateTime($dataFim) : new \DateTime();
            $dtInicio = $dataInicio ? new \DateTime($dataInicio) : (clone $dtFim)->modify('-30 days');
            
            $diff = $dtInicio->diff($dtFim)->days + 1;
            $dtInicioAnterior = (clone $dtInicio)->modify("-{$diff} days");
            $dtFimAnterior = (clone $dtInicio)->modify("-1 day");

            $atualRange = ['inicio' => $dtInicio->format('Y-m-d'), 'fim' => $dtFim->format('Y-m-d')];
            $anteriorRange = ['inicio' => $dtInicioAnterior->format('Y-m-d'), 'fim' => $dtFimAnterior->format('Y-m-d')];

            // 2. Coletar Totais (Atual vs Anterior)
            $statsPedidos = $this->calcularVariacao('pedidos', 'criado_em', $atualRange, $anteriorRange);
            $statsAgendamentos = $this->calcularVariacao('agendamentos', 'data', $atualRange, $anteriorRange);
            $statsFinanceiro = $this->calcularVariacaoFinanceira($atualRange, $anteriorRange);

            // 3. Agendamentos Pendentes (Apenas período atual)
            $stmtPend = $this->pdo->prepare("SELECT COUNT(*) FROM agendamentos WHERE data BETWEEN ? AND ? AND status = 'Pendente'");
            $stmtPend->execute([$atualRange['inicio'], $atualRange['fim']]);
            $pendentes = (int)$stmtPend->fetchColumn();

            // 4. Dados do Gráfico (Diário ou Mensal)
            $dadosGrafico = ($modoGrafico === 'mensal') 
                ? $this->obterDadosGraficoMensal() 
                : $this->obterDadosGraficoDiario($atualRange['inicio'], $atualRange['fim']);

            return [
                'total_pedidos' => $statsPedidos['atual'],
                'crescimento_pedidos' => $statsPedidos['variacao'],
                'total_agendamentos' => $statsAgendamentos['atual'],
                'crescimento_agendamentos' => $statsAgendamentos['variacao'],
                'total_faturamento' => $statsFinanceiro['atual'],
                'crescimento_faturamento' => $statsFinanceiro['variacao'],
                'agendamentos_pendentes' => $pendentes,
                'grafico_labels' => $dadosGrafico['labels'],
                'grafico_dados_pedidos' => $dadosGrafico['pedidos'],
                'grafico_dados_agendamentos' => $dadosGrafico['agendamentos'],
                'ranking_servicos' => $this->obterRankingServicos(5, $dataInicio, $dataFim),
                'ranking_produtos' => $this->obterRankingProdutos(5, $dataInicio, $dataFim)
            ];
        } catch (\Exception $e) {
            error_log("Erro no AdminDashboardModel: " . $e->getMessage());
            return [
                'total_pedidos' => 0, 
                'crescimento_pedidos' => '0',
                'total_agendamentos' => 0, 
                'crescimento_agendamentos' => '0',
                'agendamentos_pendentes' => 0,
                'grafico_labels' => [],
                'grafico_dados_pedidos' => [],
                'grafico_dados_agendamentos' => [],
                'ranking_servicos' => []
            ];
        }
    }

    private function calcularVariacaoFinanceira(array $atual, array $anterior): array {
        $sql = "SELECT 
                    SUM(CASE WHEN criado_em BETWEEN :iniA AND :fimA THEN total ELSE 0 END) as total_atual,
                    SUM(CASE WHEN criado_em BETWEEN :iniP AND :fimP THEN total ELSE 0 END) as total_anterior
                FROM pedidos WHERE status != 'Cancelado'";
        
        $params = [
            ':iniA' => $atual['inicio'] . ' 00:00:00',
            ':fimA' => $atual['fim'] . ' 23:59:59',
            ':iniP' => $anterior['inicio'] . ' 00:00:00',
            ':fimP' => $anterior['fim'] . ' 23:59:59'
        ];

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);

        $atualVal = (float)($res['total_atual'] ?? 0);
        $anteriorVal = (float)($res['total_anterior'] ?? 0);

        if ($anteriorVal == 0) {
            $variacao = $atualVal > 0 ? '+100' : '0';
        } else {
            $calc = (($atualVal - $anteriorVal) / $anteriorVal) * 100;
            $variacao = ($calc > 0 ? '+' : '') . number_format($calc, 1);
        }

        return ['atual' => $atualVal, 'variacao' => $variacao];
    }

    private function calcularVariacao(string $tabela, string $colunaData, array $atual, array $anterior): array {
        $sql = "SELECT 
                    SUM(CASE WHEN $colunaData BETWEEN :iniA AND :fimA THEN 1 ELSE 0 END) as total_atual,
                    SUM(CASE WHEN $colunaData BETWEEN :iniP AND :fimP THEN 1 ELSE 0 END) as total_anterior
                FROM $tabela";
        
        $params = [
            ':iniA' => ($tabela === 'pedidos') ? $atual['inicio'] . ' 00:00:00' : $atual['inicio'],
            ':fimA' => ($tabela === 'pedidos') ? $atual['fim'] . ' 23:59:59' : $atual['fim'],
            ':iniP' => ($tabela === 'pedidos') ? $anterior['inicio'] . ' 00:00:00' : $anterior['inicio'],
            ':fimP' => ($tabela === 'pedidos') ? $anterior['fim'] . ' 23:59:59' : $anterior['fim']
        ];

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);

        $atualVal = (int)($res['total_atual'] ?? 0);
        $anteriorVal = (int)($res['total_anterior'] ?? 0);

        if ($anteriorVal == 0) {
            $variacao = $atualVal > 0 ? '+100' : '0';
        } else {
            $calc = (($atualVal - $anteriorVal) / $anteriorVal) * 100;
            $variacao = ($calc > 0 ? '+' : '') . number_format($calc, 1);
        }

        return ['atual' => $atualVal, 'variacao' => $variacao];
    }

    private function obterDadosGraficoDiario(string $inicio, string $fim): array {
        $labels = []; $pedidos = []; $agendamentos = [];
        
        $periodo = new \DatePeriod(new \DateTime($inicio), new \DateInterval('P1D'), (new \DateTime($fim))->modify('+1 day'));
        foreach ($periodo as $data) {
            $d = $data->format('Y-m-d');
            $labels[] = $data->format('d/m');
            
            $stmtP = $this->pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE criado_em LIKE ?");
            $stmtP->execute([$d . '%']);
            $pedidos[] = (int)$stmtP->fetchColumn();

            $stmtA = $this->pdo->prepare("SELECT COUNT(*) FROM agendamentos WHERE data = ?");
            $stmtA->execute([$d]);
            $agendamentos[] = (int)$stmtA->fetchColumn();
        }

        return ['labels' => $labels, 'pedidos' => $pedidos, 'agendamentos' => $agendamentos];
    }

    private function obterDadosGraficoMensal(): array {
        $labels = []; $pedidos = []; $agendamentos = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $mesObj = (new \DateTime())->modify("-{$i} months");
            $mesAno = $mesObj->format('Y-m');
            $labels[] = $mesObj->format('M/y');

            $stmtP = $this->pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE criado_em LIKE ?");
            $stmtP->execute([$mesAno . '%']);
            $pedidos[] = (int)$stmtP->fetchColumn();

            $stmtA = $this->pdo->prepare("SELECT COUNT(*) FROM agendamentos WHERE data BETWEEN ? AND ?");
            $stmtA->execute([$mesAno . '-01', $mesAno . '-31']);
            $agendamentos[] = (int)$stmtA->fetchColumn();
        }

        return ['labels' => $labels, 'pedidos' => $pedidos, 'agendamentos' => $agendamentos];
    }

    public function obterAgendamentosRecentes(int $limite = 5, ?string $dataInicio = null, ?string $dataFim = null): array {
        try {
            $where = "";
            $params = [];
            if ($dataInicio || $dataFim) {
                $condicoes = [];
                if ($dataInicio) { $condicoes[] = "data >= :inicio"; $params[':inicio'] = $dataInicio; }
                if ($dataFim) { $condicoes[] = "data <= :fim"; $params[':fim'] = $dataFim; }
                $where = "WHERE " . implode(' AND ', $condicoes);
            }

            $stmt = $this->pdo->prepare("SELECT * FROM agendamentos $where ORDER BY id DESC LIMIT :limite");
            foreach ($params as $key => $val) { $stmt->bindValue($key, $val, PDO::PARAM_STR); }
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    public function obterPedidosRecentes(int $limite = 5, ?string $dataInicio = null, ?string $dataFim = null): array {
        try {
            $where = "";
            $params = [];
            if ($dataInicio || $dataFim) {
                $condicoes = [];
                if ($dataInicio) { $condicoes[] = "criado_em >= :inicio"; $params[':inicio'] = $dataInicio . ' 00:00:00'; }
                if ($dataFim) { $condicoes[] = "criado_em <= :fim"; $params[':fim'] = $dataFim . ' 23:59:59'; }
                $where = "WHERE " . implode(' AND ', $condicoes);
            }

            $stmt = $this->pdo->prepare("SELECT * FROM pedidos $where ORDER BY id DESC LIMIT :limite");
            foreach ($params as $key => $val) { $stmt->bindValue($key, $val, PDO::PARAM_STR); }
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    public function obterRankingServicos(int $limite = 5, ?string $dataInicio = null, ?string $dataFim = null): array {
        try {
            $where = "WHERE status != 'Cancelado'";
            $params = [];
            if ($dataInicio) { $where .= " AND data >= ?"; $params[] = $dataInicio; }
            if ($dataFim) { $where .= " AND data <= ?"; $params[] = $dataFim; }

            $sql = "SELECT nome_servico, COUNT(*) as total 
                    FROM agendamentos 
                    $where 
                    GROUP BY nome_servico 
                    ORDER BY total DESC 
                    LIMIT $limite";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    public function obterRankingProdutos(int $limite = 5, ?string $dataInicio = null, ?string $dataFim = null): array {
        try {
            $where = "WHERE p.status != 'Cancelado'";
            $params = [];
            if ($dataInicio) { $where .= " AND p.criado_em >= ?"; $params[] = $dataInicio . ' 00:00:00'; }
            if ($dataFim) { $where .= " AND p.criado_em <= ?"; $params[] = $dataFim . ' 23:59:59'; }

            // Junta itens_pedido com produtos para contar a quantidade real vendida
            $sql = "SELECT pr.nome, SUM(ip.quantidade) as total 
                    FROM pedidos p 
                    JOIN itens_pedido ip ON p.id = ip.pedido_id 
                    JOIN produtos pr ON ip.produto_id = pr.id 
                    $where 
                    GROUP BY pr.id 
                    ORDER BY total DESC 
                    LIMIT $limite";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            // Caso as tabelas pedidos_itens ou pedidos tenham um alias/nome diferente, ou ocorra erro
            return [];
        }
    }
}
