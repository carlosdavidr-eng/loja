<?php
header('Content-Type: application/json');

// Permitir GET e POST para flexibilidade
$cep = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $cep = isset($input['cep']) ? preg_replace('/\D/', '', $input['cep']) : '';
} else {
    $cep = isset($_GET['cep']) ? preg_replace('/\D/', '', $_GET['cep']) : '';
}

if (strlen($cep) !== 8) {
    echo json_encode(['sucesso' => false, 'erro' => 'CEP inválido']);
    exit;
}

// Lógica de Regra de Negócio Regional (Conforme legado Node.js)
$regiao = (int)$cep[0];
$basePac = 28.50;
$baseSedex = 54.90;

// Verificação de Motoboy (Entrega Local: Barra do Garças, Aragarças e Pontal do Araguaia)
$isLocal = false;
$cepNum = (int)$cep;

// Faixas: BG (78600-78609) | Aragarças (76240-76242) | Pontal (78698)
// Nota: Usando faixas numéricas de 8 dígitos
if (($cepNum >= 78600000 && $cepNum <= 78609999) || 
    ($cepNum >= 76240000 && $cepNum <= 76242999) || 
    ($cepNum >= 78698000 && $cepNum <= 78698999)) {
    $isLocal = true;
}

// Ajuste Fictício de Distância (Base MT)
if ($regiao >= 7) { 
    $basePac -= 5.00;
    $baseSedex -= 10.00;
} else if ($regiao <= 3) {
    $basePac += 12.00;
    $baseSedex += 25.00;
}

$opcoes = [];

// Adicionar Opções Locais (Motoboy e Retirada)
if ($isLocal) {
    // Retirada (Primeira Opção - Grátis)
    $opcoes[] = [
        'id' => 'retirada',
        'nome' => 'Retirada no Studio (Grátis)',
        'prazo' => 'Pronto em até 1h',
        'preco' => 0.00,
        'preco_formatado' => 'Grátis'
    ];

    // Motoboy
    $opcoes[] = [
        'id' => 'motoboy',
        'nome' => 'Motoboy (Entrega Imediata)',
        'prazo' => 'Entrega em até 24h',
        'preco' => 10.00,
        'preco_formatado' => 'R$ 10,00'
    ];
}

$opcoes[] = [
    'id' => 'pac',
    'nome' => 'Correios PAC',
    'prazo' => '8 a 12 dias úteis',
    'preco' => $basePac,
    'preco_formatado' => 'R$ ' . number_format($basePac, 2, ',', '.')
];

$opcoes[] = [
    'id' => 'sedex',
    'nome' => 'Correios SEDEX',
    'prazo' => '2 a 4 dias úteis',
    'preco' => $baseSedex,
    'preco_formatado' => 'R$ ' . number_format($baseSedex, 2, ',', '.')
];

echo json_encode(['sucesso' => true, 'opcoes' => $opcoes]);
