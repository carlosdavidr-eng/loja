<?php
declare(strict_types=1);

namespace src\Controllers;

use src\Models\AdminDashboardModel;

/**
 * 🎮 AdminDashboardController - Loja
 * Orquestra a área administrativa com separação MVc e respostas JSON protegidas.
 */
class AdminDashboardController {
    private AdminDashboardModel $model;

    public function __construct(AdminDashboardModel $model) {
        $this->model = $model;
    }

    /**
     * Exibe a página principal do dashboard.
     * Os números de KPIs não são passados aqui, serão carregados via AJAX.
     */
    public function exibir(): void {
        try {
            $dataInicio = $_GET['data_inicio'] ?? null;
            $dataFim = $_GET['data_fim'] ?? null;

            // Validação simples
            if ($dataInicio && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataInicio)) $dataInicio = null;
            if ($dataFim && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataFim)) $dataFim = null;

            // Buscamos apenas os dados de listas com os filtros aplicados
            $recentesAgendamentos = $this->model->obterAgendamentosRecentes(5, $dataInicio, $dataFim);
            $recentesPedidos = $this->model->obterPedidosRecentes(5, $dataInicio, $dataFim);

            // Carregar a View passando os dados extraídos
            $this->renderizarView($recentesAgendamentos, $recentesPedidos, $dataInicio, $dataFim);

        } catch (\Exception $e) {
            error_log("Erro no AdminDashboardController (exibir): " . $e->getMessage());
            die("Erro crítico ao carregar a interface do painel.");
        }
    }

    /**
     * Endpoint API (AJAX) para estatísticas assíncronas do Dashboard
     */
    public function carregarEstatisticasAjax(): void {
        ob_start();
        header('Content-Type: application/json');
        
        try {
            $dataInicio = $_POST['data_inicio'] ?? null;
            $dataFim = $_POST['data_fim'] ?? null;
            $modo = $_POST['modo_grafico'] ?? 'diario';
            
            // Validação simples individual
            if ($dataInicio && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataInicio)) $dataInicio = null;
            if ($dataFim && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataFim)) $dataFim = null;

            $estatisticas = $this->model->obterEstatisticasGerais($dataInicio, $dataFim, $modo);
            
            ob_clean();
            echo json_encode([
                'sucesso' => true,
                'dados' => $estatisticas
            ]);
        } catch (\Exception $e) {
            error_log("Erro Ajax AdminDashboardController: " . $e->getMessage());
            ob_clean();
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Falha ao carregar estatísticas'
            ]);
        }
        exit;
    }

    /**
     * Renderiza o template da View.
     */
    private function renderizarView(array $recentesAgendamentos, array $recentesPedidos, ?string $dataInicio = null, ?string $dataFim = null): void {
        // Caminho da View
        include __DIR__ . '/../Views/admin/dashboard_view.php';
    }
}
