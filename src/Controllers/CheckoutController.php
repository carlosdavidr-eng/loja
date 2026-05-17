<?php
namespace src\Controllers;

use src\Models\ProdutoModel;
use PDO;

/**
 * 🌿 CheckoutController - Loja
 * Responsável por gerenciar a lógica de checkout, incluindo integrações externas (Facebook/Instagram).
 */
class CheckoutController {
    private $banco;
    private $modeloProduto;

    public function __construct(PDO $banco) {
        $this->banco = $banco;
        $this->modeloProduto = new ProdutoModel($banco);
    }

    /**
     * Processa produtos e cupons vindos de fontes externas (Meta Commerce).
     * 
     * @param string|null $produtosRaw String no formato "id:quantidade,id:quantidade"
     * @param string|null $cupom Código do cupom (opcional)
     * @return array|null Dados formatados para o carrinho ou null se inválido
     */
    public function processarCheckoutExterno(?string $produtosRaw, ?string $cupom = null): ?array {
        if (!$produtosRaw) {
            return null;
        }

        $itensCarrinho = [];
        $entradasProdutos = explode(',', $produtosRaw);

        foreach ($entradasProdutos as $entrada) {
            $partes = explode(':', $entrada);
            
            if (count($partes) !== 2) {
                continue;
            }

            // Remove o sufixo Meta (ex: _studio_vida) e qualquer outro caractere não numérico
            $idProduto = (int)preg_replace('/\D/', '', $partes[0]);
            $quantidade = (int)preg_replace('/\D/', '', $partes[1]);

            if ($idProduto <= 0 || $quantidade <= 0) {
                continue;
            }

            // Busca detalhes do produto no banco via Model
            $dadosProduto = $this->modeloProduto->obterPorId($idProduto);

            if ($dadosProduto) {
                $itensCarrinho[] = [
                    'id' => (int)$dadosProduto['id'],
                    'nome' => $dadosProduto['nome'],
                    'preco' => (float)$dadosProduto['preco'],
                    'imagem' => $dadosProduto['imagem'],
                    'quantidade' => $quantidade
                ];
            }
        }

        if (empty($itensCarrinho)) {
            return null;
        }

        return [
            'itens' => $itensCarrinho,
            'cupom' => $cupom ?: 'Nenhum cupom aplicado'
        ];
    }
}
