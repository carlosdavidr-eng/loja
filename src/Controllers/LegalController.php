<?php
/**
 * 🌿 Loja - LegalController
 * Controlador para processar e exibir páginas jurídicas (MVC)
 */
declare(strict_types=1);

namespace App\Controllers;

require_once __DIR__ . '/../Models/LegalModel.php';
use App\Models\LegalModel;

class LegalController {

    private function renderizar(string $view, array $dados): void {
        // Extrai dados para a view (ex: $titulo, $secoes)
        extract($dados);
        
        // Carrega o header
        include __DIR__ . '/../../includes/header.php';
        
        // Carrega a view específica
        $caminhoView = __DIR__ . "/../Views/legal/{$view}.php";
        if (file_exists($caminhoView)) {
            include $caminhoView;
        } else {
            echo "<div class='pt-40 text-center text-white'>Erro: View '{$view}' não encontrada.</div>";
        }
        
        // Carrega o footer
        include __DIR__ . '/../../includes/footer.php';
    }

    /**
     * Processa a página de Política de Privacidade
     */
    public function exibirPolitica(): void {
        $dados = LegalModel::obterPolitica();
        $this->renderizar('politica', $dados);
    }

    /**
     * Processa a página de Termos de Uso
     */
    public function exibirTermos(): void {
        $dados = LegalModel::obterTermos();
        $this->renderizar('termos', $dados);
    }
}
