<?php
/**
 * Script para corrigir dados corrompidos do banco de dados
 * Execute via navegador: http://localhost/loja/fix_db.php
 */

require_once 'includes/db.php';

echo "<h1>🔧 Correção de Dados do Banco de Dados</h1>";
echo "<pre style='background:#f0f0f0;padding:20px;max-height:500px;overflow:auto'>";

try {
    // Mostrar todas as tabelas
    $stmt = $pdo->query("SHOW TABLES");
    $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "📋 Tabelas encontradas: " . count($tabelas) . "\n\n";

    foreach ($tabelas as $tabela) {
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "📌 Tabela: $tabela\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

        try {
            $stmtDados = $pdo->query("SELECT * FROM $tabela");
            $dados = $stmtDados->fetchAll(PDO::FETCH_ASSOC);

            if (empty($dados)) {
                echo "  ➡️ Vazia\n\n";
                continue;
            }

            echo "  Registros: " . count($dados) . "\n";

            foreach ($dados as $linha => $row) {
                echo "\n  [Registro $linha - ID: " . ($row['id'] ?? 'N/A') . "]\n";
                foreach ($row as $campo => $valor) {
                    if ($valor && strlen($valor) > 2 && !is_numeric($valor)) {
                        $valorCortado = strlen($valor) > 60 ? substr($valor, 0, 60) . '...' : $valor;
                        echo "    $campo: $valorCortado\n";
                    }
                }
            }
            echo "\n";

        } catch (Exception $e) {
            echo "  Erro: " . $e->getMessage() . "\n";
        }
    }

} catch (Exception $e) {
    echo "Erro geral: " . $e->getMessage();
}

echo "</pre>";
?>

<hr>

<h2>🛠️ Corrigir Dados Corrompidos</h2>
<p style="color:#e74c3c;font-weight:bold;">⚠️ AVISO: Este processo IRÁ SUBSTITUIR os dados existentes!</p>

<form method="post">
    <button type="submit" name="corrigir" style="padding:15px 30px;font-size:16px;background:#27ae60;color:white;border:none;cursor:pointer;border-radius:5px;">
        ✅ Corrigir Todos os Dados para Português Brasileiro
    </button>
</form>

<?php
if (isset($_POST['corrigir'])) {
    require_once 'includes/db.php';

    echo "<h3>🔄 Correção em andamento...</h3>";
    echo "<pre style='background:#d4edda;padding:20px;'>";

    try {
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");

        // 1. Corrigir categorias
        echo "1. Corrigindo categorias...\n";
        $pdo->exec("TRUNCATE TABLE categorias");
        $categorias = [
            ['nome' => 'Cabelos', 'slug' => 'cabelos', 'descricao' => 'Produtos para tratamento de cabelos', 'ordem' => 1],
            ['nome' => 'Barba', 'slug' => 'barba', 'descricao' => 'Produtos para cuidados com barba', 'ordem' => 2],
            ['nome' => 'Unhas', 'slug' => 'unhas', 'descricao' => 'Produtos para cuidados com unhas', 'ordem' => 3],
            ['nome' => 'Skin Care', 'slug' => 'skin-care', 'descricao' => 'Produtos para cuidados com a pele', 'ordem' => 4],
            ['nome' => 'Kits Promocionais', 'slug' => 'kits', 'descricao' => 'Kits e conjuntos promocionais', 'ordem' => 5],
        ];
        $stmtCat = $pdo->prepare("INSERT INTO categorias (nome, slug, descricao, ordem, ativo) VALUES (?, ?, ?, ?, 1)");
        foreach ($categorias as $cat) {
            $stmtCat->execute([$cat['nome'], $cat['slug'], $cat['descricao'], $cat['ordem']]);
        }
        echo "   ✅ OK - {$categorias[0]['nome']}, {$categorias[1]['nome']}, {$categorias[2]['nome']}, {$categorias[3]['nome']}, {$categorias[4]['nome']}\n";

        // 2. Corrigir produtos
        echo "2. Corrigindo produtos...\n";
        $pdo->exec("TRUNCATE TABLE produtos");
        $produtos = [
            ['nome' => 'Shampoo Reconstrutor', 'descricao' => 'Shampoo com queratina para reconstrucao intensiva dos fios danificados. Indicado para cabelos fragilizados.', 'preco' => 89.90, 'id_categoria' => 1, 'destaque' => 1],
            ['nome' => 'Mascara de Hidratacao', 'descricao' => 'Mascara intensiva de hidratacao comoleos naturais. Nutre e devolve brilho aos cabelos.', 'preco' => 129.90, 'id_categoria' => 1, 'destaque' => 1],
            ['nome' => 'Serum Reparador', 'descricao' => 'Serum Leave-In com acao reparadora. Protege contra calor e UV.', 'preco' => 79.90, 'id_categoria' => 1, 'destaque' => 0],
            ['nome' => 'Gel Modelador para Barba', 'descricao' => 'Gel fixador para modelar a barba. Nao deixa residuos.', 'preco' => 45.90, 'id_categoria' => 2, 'destaque' => 1],
            ['nome' => 'Balsamo After Shave', 'descricao' => 'Balsamo pos-barba com aloe vera. Hidrata e calma a pele.', 'preco' => 39.90, 'id_categoria' => 2, 'destaque' => 0],
            ['nome' => 'Esfoliante Labial', 'descricao' => 'Esfoliante natural para labios. Remove celulas mortas.', 'preco' => 29.90, 'id_categoria' => 4, 'destaque' => 0],
            ['nome' => 'Kit Cabelos Premium', 'descricao' => 'Kit completo com shampoo, condicionador e mascara. Para todos os tipos de cabelo.', 'preco' => 199.90, 'id_categoria' => 5, 'destaque' => 1],
        ];
        $stmtProd = $pdo->prepare("INSERT INTO produtos (nome, descricaoGeral, preco, precoPromocional, id_categoria, ativo, destaque) VALUES (?, ?, ?, ?, ?, 1, ?)");
        foreach ($produtos as $prod) {
            $stmtProd->execute([$prod['nome'], $prod['descricao'], $prod['preco'], null, $prod['id_categoria'], $prod['destaque']]);
        }
        echo "   ✅ OK - " . count($produtos) . " produtos inseridos\n";

        // 3. Corrigir tratamentos
        echo "3. Corrigindo tratamentos...\n";
        $pdo->exec("TRUNCATE TABLE tratamentos");
        $tratamentos = [
            ['nome' => 'Hidratação Profunda', 'descricao' => 'Hidratação com produtos de alta qualidade para todos os tipos de cabelo.', 'preco' => 150.00, 'duracao' => 60],
            ['nome' => 'Reconstrução Capilar', 'descricao' => 'Tratamento de reconstrução com queratina e proteinas.', 'preco' => 250.00, 'duracao' => 90],
            ['nome' => 'Botox Capilar', 'descricao' => 'Tratamento de botox para alinhamento e brilho intenso.', 'preco' => 300.00, 'duracao' => 120],
            ['nome' => 'Coloração', 'descricao' => 'Aplicação de coloração profissional com produtos de alta qualidade.', 'preco' => 180.00, 'duracao' => 120],
            ['nome' => 'Corte e Styling', 'descricao' => 'Corte profissional com finalização e styling.', 'preco' => 80.00, 'duracao' => 45],
        ];
        $stmtTrat = $pdo->prepare("INSERT INTO tratamentos (nome, descricao, preco, duracao_minutos, ativo) VALUES (?, ?, ?, ?, 1)");
        foreach ($tratamentos as $trat) {
            $stmtTrat->execute([$trat['nome'], $trat['descricao'], $trat['preco'], $trat['duracao']]);
        }
        echo "   ✅ OK - " . count($tratamentos) . " tratamentos inseridos\n";

        // 4. Corrigir profissionais
        echo "4. Corrigindo profissionais...\n";
        $pdo->exec("TRUNCATE TABLE profissionais");
        $profissionais = [
            ['nome' => 'Maria Silva', 'especialidade' => 'Cabeleireira Especialista', 'telefone' => '(66) 99999-9999'],
            ['nome' => 'João Santos', 'especialidade' => 'Barbeiro Profissional', 'telefone' => '(66) 99999-9998'],
            ['nome' => 'Ana Oliveira', 'especialidade' => 'Esteticista', 'telefone' => '(66) 99999-9997'],
        ];
        $stmtProf = $pdo->prepare("INSERT INTO profissionais (nome, especialidade, telefone, ativo) VALUES (?, ?, ?, 1)");
        foreach ($profissionais as $prof) {
            $stmtProf->execute([$prof['nome'], $prof['especialidade'], $prof['telefone']]);
        }
        echo "   ✅ OK - " . count($profissionais) . " profissionais inseridos\n";

        // 5. Corrigir banners
        echo "5. Corrigindo banners...\n";
        $pdo->exec("TRUNCATE TABLE banners");
        $banners = [
            ['titulo' => 'Bem-vindo à Nossa Loja', 'subtitulo' => 'Os melhores produtos para seus cabelos', 'link' => 'loja.php', 'ordem' => 1, 'ativo' => 1],
            ['titulo' => 'Agende seu Horário', 'subtitulo' => 'Tratamentos profissionais com qualidade', 'link' => 'agendamento.php', 'ordem' => 2, 'ativo' => 1],
        ];
        $stmtBanner = $pdo->prepare("INSERT INTO banners (titulo, subtitulo, link_url, imagem_desktop, ordem, ativo) VALUES (?, ?, ?, 'public/uploads/banners/banner_default.jpg', ?, ?)");
        foreach ($banners as $ban) {
            $stmtBanner->execute([$ban['titulo'], $ban['subtitulo'], $ban['link'], $ban['ordem'], $ban['ativo']]);
        }
        echo "   ✅ OK - " . count($banners) . " banners inseridos\n";

        // 6. Corrigir formas de pagamento
        echo "6. Corrigindo formas de pagamento...\n";
        $pdo->exec("TRUNCATE TABLE formas_pagamento");
        $pagamentos = [
            ['nome' => 'PIX', 'tipo' => 'pix', 'pix_tipo' => 'cpf', 'pix_chave' => '12345678900', 'instrucoes' => 'Pagamento via PIX. Use a chave CPF para transferencia.', 'ativo' => 1],
            ['nome' => 'Dinheiro', 'tipo' => 'dinheiro', 'pix_tipo' => null, 'pix_chave' => null, 'instrucoes' => 'Pagamento em dinheiro no local.', 'ativo' => 1],
            ['nome' => 'Cartão de Débito', 'tipo' => 'cartao', 'pix_tipo' => null, 'pix_chave' => null, 'instrucoes' => 'Pagamento com cartão de débito.', 'ativo' => 1],
            ['nome' => 'Cartão de Crédito', 'tipo' => 'cartao', 'pix_tipo' => null, 'pix_chave' => null, 'instrucoes' => 'Pagamento com cartão de crédito.', 'ativo' => 1],
            ['nome' => 'Transferência Bancária', 'tipo' => 'transferencia', 'pix_tipo' => null, 'pix_chave' => null, 'instrucoes' => 'Transferência para conta bancária.', 'ativo' => 1],
        ];
        $stmtPag = $pdo->prepare("INSERT INTO formas_pagamento (nome, tipo, pix_tipo, pix_chave, instrucoes, ativo, criado_em, atualizado_em) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
        foreach ($pagamentos as $pag) {
            $stmtPag->execute([$pag['nome'], $pag['tipo'], $pag['pix_tipo'], $pag['pix_chave'], $pag['instrucoes'], $pag['ativo']]);
        }
        echo "   ✅ OK - " . count($pagamentos) . " formas de pagamento inseridas\n";

        echo "\n═══════════════════════════════════════\n";
        echo "✅ TODOS OS DADOS FORAM CORRIGIDOS!\n";
        echo "═══════════════════════════════════════\n";
        echo "📝 Resumo:\n";
        echo "   - Categorias: " . count($categorias) . "\n";
        echo "   - Produtos: " . count($produtos) . "\n";
        echo "   - Tratamentos: " . count($tratamentos) . "\n";
        echo "   - Profissionais: " . count($profissionais) . "\n";
        echo "   - Banners: " . count($banners) . "\n";
        echo "   - Formas de Pagamento: " . count($pagamentos) . "\n";

    } catch (Exception $e) {
        echo "❌ Erro: " . $e->getMessage();
    }

    echo "</pre>";
}
?>

<p style="margin-top:20px;">
    <a href="admin/produtos.php">➡️ Ver Produtos no Admin</a> |
    <a href="admin/tratamentos.php">➡️ Ver Tratamentos no Admin</a> |
    <a href="admin/profissionais.php">➡️ Ver Profissionais no Admin</a>
</p>