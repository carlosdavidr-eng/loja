<?php 
require_once 'includes/db.php'; 
require_once 'src/Models/PixModel.php';
include 'includes/header.php'; 

use src\Models\PixModel;

// Captura o Token do Pedido via POST (Blindado) ou GET (Legado)
$token = $_POST['t'] ?? $_GET['t'] ?? null;
$pedido = null;
$itens = [];

if ($token) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE token = ?");
        $stmt->execute([$token]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($pedido) {
            $orderId = $pedido['id'];
            $stmtItens = $pdo->prepare("
                SELECT ip.*, 
                       COALESCE(p.nome, ip.produto_nome) as nome, 
                       COALESCE(p.imagem, ip.produto_imagem) as imagem 
                FROM itens_pedido ip 
                LEFT JOIN produtos p ON ip.produto_id = p.id 
                WHERE ip.pedido_id = ?
            ");
            $stmtItens->execute([$orderId]);
            $itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

            // Busca detalhes dinâmicos da forma de pagamento
            $stmtFp = $pdo->prepare("SELECT * FROM formas_pagamento WHERE nome = ? LIMIT 1");
            $stmtFp->execute([$pedido['forma_pagamento']]);
            $detalhesFp = $stmtFp->fetch(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        // Ignora erros para não quebrar a tela
    }
}
?>

<?php if ($pedido): ?>
<script>
// Meta Pixel: Purchase (Conversão Final)
if (typeof fbq === 'function') {
    fbq('track', 'Purchase', {
        content_ids: [<?php 
            echo implode(',', array_map(function($i){ 
                return "'" . ($i['produto_id'] ?? '0') . "_studio_vida'"; 
            }, $itens)); 
        ?>],
        content_type: 'product',
        value: <?php echo (float)$pedido['total']; ?>,
        currency: 'BRL',
        num_items: <?php echo count($itens); ?>,
        order_id: '<?php echo $pedido['id']; ?>' // Para desduplicação no Facebook
    });
}
</script>
<?php endif; ?>

<!-- Inclui SweetAlert se não estiver no header -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<main class="pt-44 pb-20 bg-main relative overflow-hidden min-h-screen">
    <!-- Efeito de Fundo Celebração -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-brand-primary opacity-5 blur-[150px] rounded-full z-0 pointer-events-none"></div>
    
    <div class="max-w-5xl w-full mx-auto px-6 relative z-10">
        
        <div class="text-center mb-12">
            <!-- Ícone de Sucesso Luxe -->
            <div class="mb-8 relative inline-block">
                <div class="w-24 h-24 bg-card rounded-full flex items-center justify-center text-brand-primary mx-auto relative z-10 border border-main">
                    <i data-lucide="check-circle-2" class="w-12 h-12"></i>
                </div>
                <div class="absolute inset-0 bg-brand-primary opacity-20 blur-3xl rounded-full scale-150 animate-pulse"></div>
            </div>

            <h1 class="text-4xl md:text-6xl font-heading text-main italic mb-4">Gratidão pela <span class="text-brand-primary">Confiança!</span></h1>
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-muted italic">Seu pedido <?php if($orderId) echo "#" . $orderId; ?> foi recebido com sucesso</p>
        </div>

        <?php if ($pedido): ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Coluna da Esquerda: Resumo do Pedido -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Itens -->
                <div class="bg-glass backdrop-blur-3xl border border-main p-8 rounded-4xl shadow-2xl">
                    <h3 class="text-xl font-heading text-main italic mb-6">Itens do Pedido</h3>
                    
                    <div class="space-y-4 mb-6 max-h-80 overflow-y-auto custom-scrollbar pr-2">
                        <?php foreach ($itens as $item): ?>
                        <div class="flex items-center gap-4 bg-card p-4 rounded-2xl border border-main">
                            <?php if (!empty($item['imagem'])): ?>
                            <img src="<?php echo htmlspecialchars($item['imagem']); ?>" class="w-16 h-16 object-cover rounded-xl border border-main">
                            <?php else: ?>
                            <div class="w-16 h-16 bg-subtle rounded-xl flex items-center justify-center text-muted">
                                <i data-lucide="package" class="w-6 h-6"></i>
                            </div>
                            <?php endif; ?>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-main line-clamp-1 italic"><?php echo htmlspecialchars($item['nome'] ?: 'Produto'); ?></p>
                                <p class="text-[10px] text-muted uppercase tracking-widest font-black">Qtd: <?php echo $item['quantidade']; ?></p>
                            </div>
                            <div class="text-brand-primary font-bold">
                                R$ <?php echo number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.'); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-t border-main pt-6 space-y-3">
                        <div class="flex justify-between text-sm text-muted">
                            <span>Subtotal Itens</span>
                            <span>R$ <?php echo number_format($pedido['total'] - ($pedido['taxa_entrega'] ?? 0), 2, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between text-sm text-muted">
                            <span>Frete / Entrega (<?php echo htmlspecialchars($pedido['tipo_entrega'] ?? 'Padrão'); ?>)</span>
                            <span>R$ <?php echo number_format($pedido['taxa_entrega'] ?? 0, 2, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-main mt-3">
                            <span class="text-[11px] font-black uppercase tracking-widest text-main">Total a Pagar</span>
                            <span class="text-2xl font-bold text-brand-primary">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Detalhes do Envio -->
                <div class="bg-glass backdrop-blur-3xl border border-main p-8 rounded-4xl shadow-2xl">
                     <h3 class="text-xl font-heading text-main italic mb-4 flex items-center gap-2">
                         <i data-lucide="map-pin" class="w-5 h-5 text-brand-primary"></i> Detalhes do Envio
                     </h3>
                     <div class="text-sm text-muted space-y-2">
                        <p><strong class="text-main">Destinatário:</strong> <?php echo htmlspecialchars($pedido['cliente_nome']); ?></p>
                        <p><strong class="text-main">Endereço:</strong> <?php echo htmlspecialchars($pedido['cliente_endereco']); ?> - <?php echo htmlspecialchars($pedido['cliente_bairro']); ?></p>
                        <p><strong class="text-main">Cidade:</strong> <?php echo htmlspecialchars($pedido['cliente_cidade']); ?> / <?php echo htmlspecialchars($pedido['cliente_estado']); ?></p>
                        <p><strong class="text-main">Forma de Pagamento:</strong> <?php echo htmlspecialchars($pedido['forma_pagamento']); ?></p>
                     </div>
                </div>
            </div>

            <!-- Coluna da Direita: Ações e PIX -->
            <div class="lg:col-span-5 space-y-6">
                
                <?php 
                $metodoNome = strtolower($pedido['forma_pagamento']);
                $isPix = ($metodoNome === 'pix' || (isset($detalhesFp) && $detalhesFp['tipo'] === 'pix'));
                
                if ($isPix && isset($detalhesFp)): 
                    $chavePix = $detalhesFp['pix_chave'];
                    $instr = $detalhesFp['instrucoes'] ?: 'Escaneie o QR Code ou copie o código abaixo para finalizar o pagamento. O pedido começará a ser preparado após a confirmação.';
                    
                    // Gera o Payload Real (Pix Copia e Cola)
                    $pixModel = new PixModel();
                    $payloadPix = $pixModel->gerarPayload(
                        $chavePix, 
                        (float)$pedido['total'], 
                        'LOJA', 
                        'BARRA DO GARCAS', 
                        (string)$pedido['id']
                    );
                ?>
                <div class="bg-glass border border-brand-primary/20 p-8 rounded-4xl shadow-2xl text-center relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-brand-primary opacity-10 blur-3xl rounded-full"></div>
                    <h3 class="text-xl font-heading text-main italic mb-2 relative z-10">Pagamento via Pix</h3>
                    <p class="text-[11px] text-muted mb-6 relative z-10"><?php echo htmlspecialchars($instr); ?></p>
                    
                    <div class="bg-white p-4 rounded-2xl inline-block mx-auto mb-6 shadow-[0_10px_40px_-10px_rgba(25,255,160,0.4)] relative z-10">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?php echo urlencode($payloadPix); ?>" alt="QR Code PIX" class="w-48 h-48 object-contain">
                    </div>

                    <div class="w-full bg-main/50 border border-white/10 rounded-xl p-4 flex flex-col gap-3 relative z-10">
                        <p class="text-[8px] font-black uppercase tracking-widest text-brand-primary text-left">Pix Copia e Cola</p>
                        <div class="flex items-center justify-between gap-4">
                            <input type="text" id="pix-key" class="bg-transparent text-[9px] text-main font-mono outline-none w-full cursor-text" value="<?php echo htmlspecialchars($payloadPix); ?>" readonly>
                            <button onclick="copiarPix()" class="w-10 h-10 bg-brand-primary text-brand-dark rounded-lg flex items-center justify-center shrink-0 hover:scale-105 active:scale-95 transition-all shadow-lg" title="Copiar Código">
                                <i data-lucide="copy" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="bg-glass backdrop-blur-3xl border border-main p-8 rounded-4xl shadow-2xl">
                    <div class="space-y-4">
                        <a href="painel-cliente.php" class="w-full h-14 bg-brand-primary text-white rounded-2xl font-black uppercase tracking-[0.2em] text-[10px] hover:scale-105 transition-all shadow-lg shadow-brand-primary/20 flex items-center justify-center gap-3 active:scale-95 border-none cursor-pointer">
                            Acompanhar Pedido <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="loja.php" class="w-full h-14 bg-card border border-main hover:bg-subtle text-main rounded-2xl font-black uppercase tracking-[0.2em] text-[10px] transition-all flex items-center justify-center gap-3 active:scale-95">
                            Voltar para a Loja
                        </a>
                    </div>
                </div>

                <div class="inline-flex w-full flex-col items-center gap-2 px-6 py-6 bg-subtle rounded-3xl border border-main text-center">
                    <i data-lucide="mail" class="w-5 h-5 text-brand-primary mb-2"></i>
                    <p class="text-[9px] uppercase tracking-widest font-black text-muted">Um resumo detalhado será enviado<br>para o e-mail: <span class="text-main"><?php echo htmlspecialchars($pedido['cliente_email'] ?? 'seu e-mail'); ?></span></p>
                </div>

            </div>

        </div>
        <?php else: ?>
        <!-- Tela Fallback (sem OrderId ou Pedido não encontrado) -->
        <div class="bg-white/5 backdrop-blur-3xl border border-main p-12 rounded-4xl shadow-2xl max-w-2xl mx-auto mb-12">
            <p class="text-lg text-main font-light leading-relaxed mb-8">
                Sua jornada capilar extraordinária começou. O pedido já está em nosso radar.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="loja.php" class="h-16 bg-white/5 border border-main hover:bg-white/10 text-main rounded-2xl font-black uppercase tracking-[0.2em] text-[10px] transition-all flex items-center justify-center gap-3 active:scale-95">
                    Continuar Explorando
                </a>
                <a href="painel-cliente.php" class="h-16 bg-brand-primary text-brand-dark rounded-2xl font-black uppercase tracking-[0.2em] text-[10px] hover:scale-105 transition-all shadow-xl shadow-brand-primary/20 flex items-center justify-center gap-3 active:scale-95">
                    Ir para o Painel <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</main>

<script>
function copiarPix() {
    var copyText = document.getElementById("pix-key");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    
    // Fallback pra navegador mobile
    try {
        navigator.clipboard.writeText(copyText.value).then(() => {
            mostrarToastPix();
        }).catch(err => {
            document.execCommand('copy');
            mostrarToastPix();
        });
    } catch(e) {
        document.execCommand('copy');
        mostrarToastPix();
    }
}

function mostrarToastPix() {
    if(typeof Swal !== 'undefined') {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Chave PIX copiada!',
            showConfirmButton: false,
            timer: 3000,
            background: '#022c22',
            color: '#fff',
            iconColor: '#D4AF37'
        });
    } else {
        alert("Chave PIX copiada!");
    }
}

document.addEventListener("DOMContentLoaded", () => {
    if(typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
