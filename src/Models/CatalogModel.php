<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;

/**
 * 📊 CatalogModel - Loja
 * Responsável pela exportação de dados para o Catálogo do Facebook.
 */
class CatalogModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca todos os produtos ativos para o Feed do Facebook.
     */
    public function obterProdutosParaFeed(): array {
        try {
            $sql = "SELECT p.*, c.nome as categoria_nome 
                    FROM produtos p 
                    LEFT JOIN categorias c ON p.id_categoria = c.id 
                    WHERE p.ativo = 1 AND p.imagem IS NOT NULL AND p.imagem != '' 
                    ORDER BY p.id DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro no CatalogModel: " . $e->getMessage());
            return [];
        }
    }
}
