<?php 
/**
 * ✨ Loja - Página de Agradecimento (Agendamento)
 * Exibe os detalhes do serviço marcado e orientações de pagamento.
 */
require_once 'includes/db.php'; 
require_once 'src/Models/PixModel.php';
include 'includes/header.php'; 

use src\Models\PixModel;

// 1. Captura e Validação do Token de Segurança (Prioriza Sessão para URL Limpa)
$token = $_SESSION['ultimo_agendamento_token'] ?? $_GET['token'] ?? '';

// Limpa o token da sessão se desejar que o acesso seja ÚNICO (opcional)
// unset($_SESSION['ultimo_agendamento_token']);

if (empty($token)) {
    // Se não houver token, redireciona ou mostra erro amigável
    header('Location: index.php');
    exit;
}

$agendamento = null;

if ($token) {
    try {
        // 2. Busca os dados do agendamento via Token (Blindagem contra IDOR e URL Limpa)
        $sql = "SELECT a.*, t.imagem as servico_imagem, c.nome as nome_profissional 
                FROM agendamentos a 
                LEFT JOIN tratamentos t ON a.id_tratamento = t.id 
                LEFT JOIN profissionais p ON a.id_profissional = p.id
                LEFT JOIN clientes c ON p.cliente_id = c.id
                WHERE a.token_seguro = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$token]);
        $agendamento = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Define o título da reserva para exibição amigável
        $id_amigavel = $agendamento ? $agendamento['id'] : '---';

        // Busca detalhes dinâmicos da forma de pagamento
        if ($agendamento) {
            $stmtFp = $pdo->prepare("SELECT * FROM formas_pagamento WHERE nome = ? LIMIT 1");
            $stmtFp->execute([$agendamento['forma_pagamento']]);
            $detalhesFp = $stmtFp->fetch(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        // Silencioso
    }
}
?>

<?php if ($agendamento): ?>
<script>
// Meta Pixel: Schedule (Agendamento Concluído)
if (typeof fbq === 'function') {
    fbq('track', 'Schedule', {
        content_name: '<?php echo addslashes(e($agendamento['nome_servico'])); ?>',
        content_category: 'Tratamento Capilar Studio',
        content_ids: ['<?php echo $agendamento['id_tratamento']; ?>_service'],
        value: <?php echo (float)$agendamento['preco']; ?>,
        currency: 'BRL',
        content_type: 'product' // Meta recomenda product ou product_group para serviços em catálogos
    });
}
</script>
<?php endif; ?>

<main class="min-h-screen flex flex-col items-center pt-32 pb-20 overflow-x-hidden relative">
    
    <!-- Background Gradient Decorativo -->
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-brand-primary opacity-10 blur-[120px] rounded-full animate-pulse"></div>
        <div class="absolute top-[40%] -right-[15%] w-[50%] h-[50%] bg-brand-primary opacity-5 blur-[150px] rounded-full"></div>
    </div>

    <div class="max-w-5xl w-full mx-auto px-6 relative z-10">
        
        <div class="text-left mb-10 animate-in fade-in slide-in-from-top-10 duration-700">
            <!-- Ícone de Sucesso Minimalista -->
            <div class="mb-6 relative inline-block">
                <div class="w-16 h-16 bg-subtle rounded-2xl flex items-center justify-center text-brand-primary relative z-10 border border-main">
                    <i data-lucide="check" class="w-8 h-8"></i>
                </div>
            </div>

            <h1 class="text-3xl md:text-4xl font-heading text-main italic mb-2 leading-tight">Agendamento <span class="text-brand-primary font-bold">Confirmado.</span></h1>
            <p class="text-[8px] font-bold uppercase tracking-[0.4em] text-muted italic">Reserva #<?php echo $id_amigavel; ?> finalizada com sucesso</p>
        </div>


        <?php if ($agendamento): ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- Coluna da Esquerda: Resumo do Agendamento -->
            <div class="lg:col-span-12 xl:col-span-7 space-y-6 animate-in fade-in slide-in-from-left-10 duration-1000">
                <!-- Detalhes do Serviço -->
                <div class="bg-glass backdrop-blur-3xl border border-main p-8 md:p-10 rounded-[2.5rem] shadow-2xl relative overflow-hidden group">
                    <h3 class="text-sm font-heading text-muted italic mb-8 flex items-center gap-3">
                        <i data-lucide="sparkles" class="w-4 h-4 text-brand-primary opacity-50"></i> Detalhes da Experiência
                    </h3>
                    
                    <div class="space-y-8">
                        <div class="flex flex-row items-start gap-6">
                            <!-- Imagem do Tratamento (Suavizada) -->
                            <div class="w-24 h-24 md:w-32 md:h-32 rounded-[2rem] overflow-hidden shrink-0 border border-main shadow-lg relative">
                                <?php 
                                    $hasImg = (!empty($agendamento['servico_imagem']) && $agendamento['servico_imagem'] !== 'null');
                                    if ($hasImg): 
                                ?>
                                    <img src="<?php echo $agendamento['servico_imagem']; ?>" class="w-full h-full object-cover grayscale-[20%] hover:grayscale-0 transition-all duration-700">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center bg-subtle text-brand-primary opacity-30">
                                        <i data-lucide="image" class="w-8 h-8"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="flex-1 text-left">
                                <p class="text-[8px] font-black uppercase tracking-[0.2em] text-brand-primary opacity-60 mb-1">Tratamento</p>
                                <h2 class="text-lg md:text-xl font-bold text-main italic leading-tight mb-4"><?php echo htmlspecialchars($agendamento['nome_servico']); ?></h2>
                                <div class="inline-flex px-4 py-1.5 bg-subtle rounded-xl border border-main">
                                    <span class="text-brand-primary font-bold text-sm">R$ <?php echo number_format($agendamento['preco'], 2, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="flex items-center gap-3 p-4 bg-white/[0.02] rounded-2xl border border-white/5">
                                <div class="w-10 h-10 rounded-xl bg-brand-primary/5 flex items-center justify-center border border-brand-primary/10 shrink-0">
                                    <i data-lucide="calendar" class="w-5 h-5 text-brand-primary/70"></i>
                                </div>
                                <div class="text-left">
                                    <p class="text-[7px] uppercase tracking-widest text-muted font-black mb-0.5">Data</p>
                                    <p class="text-sm font-bold text-main"><?php echo date('d/m/Y', strtotime($agendamento['data'])); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-white/[0.02] rounded-2xl border border-white/5">
                                <div class="w-10 h-10 rounded-xl bg-brand-primary/5 flex items-center justify-center border border-brand-primary/10 shrink-0">
                                    <i data-lucide="clock" class="w-5 h-5 text-brand-primary/70"></i>
                                </div>
                                <div class="text-left">
                                    <p class="text-[7px] uppercase tracking-widest text-muted font-black mb-0.5">Horário</p>
                                    <p class="text-sm font-bold text-main"><?php echo date('H:i', strtotime($agendamento['hora'])); ?> Horas</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 p-4 bg-white/[0.02] rounded-2xl border border-white/5">
                                <div class="w-10 h-10 rounded-xl bg-brand-primary/5 flex items-center justify-center border border-brand-primary/10 shrink-0">
                                    <i data-lucide="user" class="w-5 h-5 text-brand-primary/70"></i>
                                </div>
                                <div class="text-left">
                                    <p class="text-[7px] uppercase tracking-widest text-muted font-black mb-0.5">Especialista</p>
                                    <p class="text-sm font-bold text-main"><?php echo htmlspecialchars($agendamento['nome_profissional'] ?: 'Padrão Studio'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detalhes Adicionais e Endereço -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-glass backdrop-blur-3xl border border-main p-8 rounded-[2rem] shadow-xl text-left">
                         <h4 class="text-[9px] uppercase font-black tracking-widest text-brand-primary opacity-60 mb-6 flex items-center gap-2">
                             <i data-lucide="home" class="w-3 h-3"></i> Dados de Endereço do Cliente
                         </h4>
                         <div class="space-y-4 text-xs">
                            <p class="flex flex-col gap-0.5 border-b border-main pb-2"><span class="text-muted text-[8px] uppercase font-bold tracking-tighter">Cliente</span> <span class="text-main font-bold text-sm"><?php echo htmlspecialchars($agendamento['nome']); ?></span></p>
                            <p class="flex flex-col gap-0.5 border-b border-main pb-2"><span class="text-muted text-[8px] uppercase font-bold tracking-tighter text-brand-primary opacity-80">WhatsApp / Telefone</span> <span class="text-brand-primary font-bold text-sm tracking-widest"><?php echo htmlspecialchars($agendamento['telefone']); ?></span></p>
                            <p class="flex flex-col gap-0.5 border-b border-main pb-2"><span class="text-muted text-[8px] uppercase font-bold tracking-tighter">Endereço de Destino</span> <span class="text-main font-bold text-sm"><?php echo htmlspecialchars($agendamento['endereco']); ?>, <?php echo htmlspecialchars($agendamento['numero']); ?></span></p>
                            <p class="flex flex-col gap-0.5"><span class="text-muted text-[8px] uppercase font-bold tracking-tighter">Cidade</span> <span class="text-main font-bold text-sm"><?php echo htmlspecialchars($agendamento['cidade']); ?> / <?php echo htmlspecialchars($agendamento['estado']); ?></span></p>
                         </div>
                    </div>

                    <div class="bg-glass backdrop-blur-3xl border border-main p-8 rounded-[2rem] shadow-xl flex flex-col justify-center text-left">
                        <div class="p-6 bg-subtle rounded-2xl border border-main">
                            <p class="text-[8px] font-black uppercase tracking-[0.2em] text-brand-primary opacity-60 mb-2 italic">Pagamento</p>
                            <p class="text-sm font-bold text-main"><?php echo htmlspecialchars($agendamento['forma_pagamento']); ?></p>
                        </div>
                    </div>
                </div>
            </div>

             <!-- Coluna da Direita: PIX e Ações -->
            <div class="lg:col-span-12 xl:col-span-5 space-y-6 animate-in fade-in slide-in-from-right-10 duration-1000">
                
                <?php 
                $metodoNome = strtolower($agendamento['forma_pagamento']);
                $isPix = ($metodoNome === 'pix' || (isset($detalhesFp) && $detalhesFp['tipo'] === 'pix'));
                
                if ($isPix && isset($detalhesFp)): 
                    $chavePix = $detalhesFp['pix_chave'];
                    $instr = $detalhesFp['instrucoes'] ?: 'O pedido será processado após a confirmação do pagamento.';
                    
                    // Gera o Payload Real (Pix Copia e Cola)
                    $pixModel = new PixModel();
                    $payloadPix = $pixModel->gerarPayload(
                        $chavePix, 
                        (float)$agendamento['preco'], 
                        'LOJA', 
                        'BARRA DO GARCAS', 
                        'AG' . (string)$agendamento['id']
                    );
                ?>
                <div class="bg-glass border border-main p-8 rounded-[2rem] shadow-xl text-left relative overflow-hidden group">
                    <div class="relative z-10">
                        <h3 class="text-sm font-heading text-muted italic mb-6">Investimento Profissional</h3>
                        
                        <div class="flex flex-row items-center gap-6 mb-8">
                            <div class="bg-white p-3 rounded-2xl shadow-lg border border-main shrink-0">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?php echo urlencode($payloadPix); ?>" alt="QR Code PIX" class="w-24 h-24 object-contain">
                            </div>
                            <div>
                                <p class="text-[7px] text-muted uppercase font-black tracking-widest mb-1">Total a Pagar</p>
                                <p class="text-xl font-bold text-main">R$ <?php echo number_format($agendamento['preco'], 2, ',', '.'); ?></p>
                                <p class="text-[8px] text-brand-primary font-medium mt-1 italic"><?php echo htmlspecialchars($instr); ?></p>
                            </div>
                        </div>

                        <div class="w-full bg-subtle border border-main rounded-2xl p-4 flex items-center justify-between gap-4">
                            <div class="text-left overflow-hidden">
                                <p class="text-[7px] uppercase tracking-widest text-muted font-black mb-0.5">Copia e Cola</p>
                                <p class="text-[9px] text-main font-mono opacity-60 truncate"><?php echo htmlspecialchars($payloadPix); ?></p>
                            </div>
                            <button onclick="copiarPix()" class="w-10 h-10 bg-card text-brand-primary rounded-xl flex items-center justify-center shrink-0 hover:bg-brand-primary hover:text-white transition-all border border-main" title="Copiar Chave">
                                <i data-lucide="copy" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <input type="hidden" id="pix-key" value="<?php echo htmlspecialchars($payloadPix); ?>">
                    </div>
                </div>
                <?php endif; ?>

                <!-- Ações do Cliente -->
                <div class="bg-glass border border-main p-8 rounded-[2rem] shadow-xl">
                    <div class="space-y-3">
                        <a href="painel-cliente.php" class="w-full h-14 bg-card text-brand-primary border border-main rounded-xl font-bold uppercase tracking-[0.1em] text-[10px] hover:bg-brand-primary hover:text-white transition-all flex items-center justify-center gap-3 active:scale-95 group">
                            Minha Área <i data-lucide="chevron-right" class="w-3 h-3 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="index.php" class="w-full h-14 bg-card border border-main text-muted rounded-xl font-bold uppercase tracking-[0.1em] text-[10px] transition-all flex items-center justify-center gap-3 active:scale-95">
                            Página Inicial <i data-lucide="home" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>
        <?php else: ?>
        <div class="bg-white/[0.03] border border-white/5 p-12 rounded-[2rem] shadow-2xl max-w-lg mx-auto mb-12 text-left animate-in zoom-in duration-500">
            <h3 class="text-xl font-heading text-main mb-2 italic">Dados não localizados</h3>
            <p class="text-xs text-muted mb-8 italic">Não conseguimos carregar o resumo agora. Consulte sua Área do Cliente.</p>
            <a href="index.php" class="h-14 bg-brand-primary/10 text-brand-primary rounded-xl font-bold uppercase tracking-[0.1em] text-[10px] hover:bg-brand-primary hover:text-brand-dark transition-all flex items-center justify-center gap-3 active:scale-95 max-w-[180px]">
                Voltar ao Início <i data-lucide="home" class="w-3 h-3"></i>
            </a>
        </div>
        <?php endif; ?>

    </div>
</main>

<script>
function copiarPix() {
    var copyText = document.getElementById("pix-key");
    navigator.clipboard.writeText(copyText.value).then(() => {
        if(typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Código PIX copiado!',
                showConfirmButton: false,
                timer: 3000,
                background: '#022c22',
                color: '#fff',
                iconColor: '#D4AF37'
            });
        } else {
            alert("Código PIX copiado com sucesso!");
        }
    });
}

document.addEventListener("DOMContentLoaded", () => {
    if(typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
