<?php
declare(strict_types=1);

namespace src\Models;

use PDO;
use Exception;

class AdminPagamentoModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lista todas as formas de pagamento
     */
    public function listarTodas() {
        $sql = "SELECT * FROM formas_pagamento ORDER BY nome ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtém uma forma de pagamento por ID
     */
    public function obterPorId($id) {
        $sql = "SELECT * FROM formas_pagamento WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Salva ou atualiza uma forma de pagamento
     */
    public function salvar($dados) {
        if (isset($dados['id']) && !empty($dados['id'])) {
            // Update
            $sql = "UPDATE formas_pagamento SET 
                    nome = :nome, 
                    tipo = :tipo, 
                    pix_tipo = :pix_tipo, 
                    pix_chave = :pix_chave, 
                    instrucoes = :instrucoes, 
                    ativo = :ativo,
                    atualizado_em = NOW()
                    WHERE id = :id";
        } else {
            // Insert
            $sql = "INSERT INTO formas_pagamento (nome, tipo, pix_tipo, pix_chave, instrucoes, ativo, criado_em, atualizado_em) 
                    VALUES (:nome, :tipo, :pix_tipo, :pix_chave, :instrucoes, :ativo, NOW(), NOW())";
        }

        $stmt = $this->pdo->prepare($sql);
        
        $params = [
            ':nome'      => $dados['nome'],
            ':tipo'      => $dados['tipo'],
            ':pix_tipo'  => $dados['tipo'] === 'pix' ? $dados['pix_tipo'] : null,
            ':pix_chave' => $dados['tipo'] === 'pix' ? $dados['pix_chave'] : null,
            ':instrucoes'=> $dados['instrucoes'] ?? null,
            ':ativo'     => $dados['ativo'] ?? 1
        ];

        if (isset($dados['id']) && !empty($dados['id'])) {
            $params[':id'] = $dados['id'];
        }

        return $stmt->execute($params);
    }

    /**
     * Exclui uma forma de pagamento
     */
    public function excluir($id) {
        $sql = "DELETE FROM formas_pagamento WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Alterna o status (Ativo/Inativo)
     */
    public function alternarStatus($id) {
        $sql = "UPDATE formas_pagamento SET ativo = NOT ativo WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
