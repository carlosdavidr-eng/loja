<?php
/**
 * 🎯 Entrypoint Área do Cliente - Loja
 * MVC Pattern com ClienteController
 */

require_once 'includes/db.php';
require_once 'src/Controllers/ClienteController.php';

use src\Controllers\ClienteController;

$controller = new ClienteController($pdo);

$acao = $_GET['acao'] ?? 'index';

switch ($acao) {
    case 'index':
        $controller->index();
        break;
    case 'pedidos':
        $controller->pedidos();
        break;
    case 'agendamentos':
        $controller->index(); // Mostra agendamentos no dashboard
        break;
    case 'perfil':
        $controller->perfil();
        break;
    case 'enderecos':
        $controller->enderecos();
        break;
    case 'get_pedido':
        $controller->ajaxPedido();
        break;
    case 'get_agendamento':
        $controller->ajaxAgendamento();
        break;
    case 'atualizar_perfil':
        $controller->atualizarPerfil();
        break;
    case 'salvar_endereco':
        $controller->salvarEndereco();
        break;
    case 'excluir_endereco':
        $controller->excluirEndereco();
        break;
    default:
        $controller->index();
        break;
}