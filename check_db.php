<?php
/**
 * Verificação completa de todas as tabelas do banco de dados
 * Execute via navegador: http://localhost/loja/check_db.php
 */

header('Content-Type: text/html; charset=utf-8');
require_once 'includes/db.php';

$pdo->exec("SET NAMES utf8mb4");
$pdo->exec("SET CHARACTER SET utf8mb4");

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Verificação do Banco de Dados</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        h1 { color: #2c3e50; }
        h2 { color: #27ae60; border-bottom: 2px solid #27ae60; padding-bottom: 5px; }
        h3 { color: #e67e22; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; background: white; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #3498db; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .ok { color: #27ae60; }
        .erro { color: #e74c3c; }
        .aviso { color: #f39c12; }
        pre { background: #2c3e50; color: #ecf0f1; padding: 15px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
<h1>🔍 Verificação do Banco de Dados</h1>";

try {
    // Listar todas as tabelas
    $stmt = $pdo->query("SHOW TABLES");
    $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<p>Total de tabelas: <b>" . count($tabelas) . "</b></p>";

    $problemas = 0;
    $tabelas_verificadas = 0;

    foreach ($tabelas as $tabela) {
        $tabelas_verificadas++;

        echo "<h2>📋 $tabela</h2>";

        try {
            $stmtDados = $pdo->query("SELECT * FROM $tabela");
            $dados = $stmtDados->fetchAll(PDO::FETCH_ASSOC);

            if (empty($dados)) {
                echo "<p class='aviso'>Tabela vazia</p>";
                continue;
            }

            echo "<p>Registros: " . count($dados) . "</p>";

            // Verificar problemas de encoding em cada registro
            $temProblema = false;

            echo "<table><tr>";
            // Cabeçalho
            $campos = array_keys($dados[0]);
            foreach ($campos as $campo) {
                echo "<th>$campo</th>";
            }
            echo "</tr>";

            // Dados
            foreach ($dados as $linha) {
                echo "<tr>";
                foreach ($linha as $campo => $valor) {
                    if ($valor === null || $valor === '') {
                        echo "<td><span class='aviso'>NULL/vazio</span></td>";
                    } else {
                        // Verificar se tem caracteres estranhos (encoding ruim)
                        $valorStr = strval($valor);
                        // Verificar se contém caracteres de controle ou encoding errado
                        if (preg_match('/[\x00-\x1F\x7F]/', $valorStr) || preg_match('/\?/', $valorStr) && strlen($valorStr) > 5) {
                            echo "<td class='erro'>" . htmlspecialchars(substr($valorStr, 0, 50)) . " ⚠️</td>";
                            $temProblema = true;
                        } else {
                            $exibir = strlen($valorStr) > 60 ? substr($valorStr, 0, 60) . '...' : $valorStr;
                            echo "<td>" . htmlspecialchars($exibir) . "</td>";
                        }
                    }
                }
                echo "</tr>";
            }
            echo "</table>";

            if ($temProblema) {
                echo "<p class='erro'>⚠️ POSSÍVEIS PROBLEMAS ENCONTRADOS</p>";
                $problemas++;
            } else {
                echo "<p class='ok'>✅ OK</p>";
            }

        } catch (Exception $e) {
            echo "<p class='erro'>Erro ao acessar: " . $e->getMessage() . "</p>";
            $problemas++;
        }

        echo "<hr>";
    }

    echo "<h2>📊 Resumo da Verificação</h2>";
    echo "<ul>";
    echo "<li>Tabelas verificadas: $tabelas_verificadas</li>";
    echo "<li>Problemas encontrados: <b class='" . ($problemas > 0 ? "erro" : "ok") . "'>$problemas</b></li>";
    echo "</ul>";

    if ($problemas == 0) {
        echo "<h2 class='ok'>✅ Banco de dados OK! Nenhum problema encontrado.</h2>";
    } else {
        echo "<h2 class='erro'>❌ Foram encontrados $problemas problemas no banco de dados.</h2>";
    }

} catch (Exception $e) {
    echo "<p class='erro'>Erro geral: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>