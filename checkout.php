<?php 
require_once 'includes/db.php'; 
require_once 'src/Models/ProdutoModel.php';
require_once 'src/Controllers/CheckoutController.php';

use src\Controllers\CheckoutController;

// Inicia controlador de checkout para tratar dados externos (Facebook/Instagram)
$controladorCheckout = new CheckoutController($pdo);
$dadosExternos = $controladorCheckout->processarCheckoutExterno($_GET['products'] ?? null, $_GET['coupon'] ?? null);

include 'includes/header.php'; 

// Busca formas de pagamento para o checkout
try {
    $stmtPag = $pdo->query("SELECT * FROM formas_pagamento WHERE ativo = 1 ORDER BY id ASC");
    $formasPagamento = $stmtPag->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $formasPagamento = [];
}
?>
<!-- Alertas e Máscaras -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/imask"></script>

<style>
    .shipping-card.active, .payment-card.active {
        border-color: var(--brand-primary) !important;
        background-color: var(--card-icon-bg) !important;
    }
    .shipping-card.active .radio-dot, .payment-card.active .radio-dot {
        border-color: var(--brand-primary) !important;
        background-color: var(--brand-primary) !important;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
    }
</style>

<main class="pt-44 pb-20 bg-main relative overflow-hidden min-h-screen">
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[120px] rounded-full"></div>
    
    <div class="max-w-6xl mx-auto px-6 md:px-20 relative z-10">
        
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-7xl font-heading text-main italic mb-4">Finalizar <span class="text-brand-primary">Experiência</span></h1>
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-muted italic">Sua jornada de saúde capilar termina aqui</p>
        </div>

        <form id="checkout-form" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <div class="lg:col-span-7 space-y-8">
                <!-- Identificação -->
                <div class="bg-white/5 backdrop-blur-3xl border border-main p-10 rounded-4xl shadow-2xl">
                    <h3 class="text-2xl font-heading text-main italic mb-8 flex items-center gap-4">
                        <i data-lucide="user-check" class="w-6 h-6 text-brand-primary"></i>
                        Identificação
                    </h3>
                    <div class="space-y-6">
                        <input type="text" name="cpf" id="cpf" placeholder="CPF (000.000.000-00)" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                        <div id="fields-container" class="space-y-6 opacity-30 pointer-events-none transition-all duration-500">
                            <input type="text" name="nome" id="nome" placeholder="Nome Completo" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <input type="email" name="email" id="email" placeholder="E-mail" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                                <input type="tel" name="telefone" id="telefone" placeholder="WhatsApp (DDD)" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Endereço -->
                <div id="address-container" class="bg-white/5 backdrop-blur-3xl border border-main p-10 rounded-4xl opacity-30 pointer-events-none transition-all duration-500">
                    <h3 class="text-2xl font-heading text-main italic mb-8 flex items-center gap-4">
                        <i data-lucide="map-pin" class="w-6 h-6 text-brand-primary"></i>
                        Endereço de Entrega
                    </h3>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <input type="text" name="cep" id="cep" placeholder="CEP (00000-000)" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                            <input type="text" name="bairro" id="bairro" placeholder="Bairro" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                            <div class="md:col-span-9">
                                <input type="text" name="endereco" id="endereco" placeholder="Rua / Logradouro" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                            </div>
                            <div class="md:col-span-3">
                                <input type="text" name="numero" id="numero" placeholder="Nº" class="w-full bg-subtle border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary transition-all text-sm font-bold text-main" required>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                            <div class="md:col-span-4"><input type="text" name="complemento" id="complemento" placeholder="Comp." class="w-full bg-white/5 border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main"></div>
                            <div class="md:col-span-6"><input type="text" name="cidade" id="cidade" placeholder="Cidade" class="w-full bg-white/5 border border-main px-4 py-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main" required></div>
                            <div class="md:col-span-2"><input type="text" name="estado" id="estado" placeholder="UF" maxlength="2" class="w-full bg-white/5 border border-main px-2 py-6 rounded-2xl outline-none focus:border-brand-primary text-sm font-bold text-main uppercase text-center" required></div>
                        </div>
                    </div>
                </div>

                <!-- Frete -->
                <div id="shipping-container" class="bg-white/5 backdrop-blur-3xl border border-main p-10 rounded-4xl hidden transition-all">
                    <h3 class="text-2xl font-heading text-main italic mb-8 flex items-center gap-4">
                        <i data-lucide="truck" class="w-6 h-6 text-brand-primary"></i>
                        Entrega
                    </h3>
                    <div id="shipping-options" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                </div>

                <!-- Pagamento (REGRAS REGIONAIS) -->
                <div id="payment-container" class="bg-white/5 backdrop-blur-3xl border border-main p-10 rounded-4xl hidden transition-all">
                    <h3 class="text-2xl font-heading text-main italic mb-4 flex items-center gap-4">
                        <i data-lucide="credit-card" class="w-6 h-6 text-brand-primary"></i>
                        Pagamento
                    </h3>
                    <p id="payment-notice" class="text-[10px] text-brand-primary font-bold uppercase tracking-widest mb-8 hidden italic">Somente PIX disponível para sua região</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8" id="lista-pagamento-checkout">
                        <?php 
                        $primeira = true; 
                        foreach ($formasPagamento as $fp): 
                            // Métodos diferentes de PIX são exclusivos para a região local
                            $ocultarClasse = ($fp['tipo'] !== 'pix') ? 'card-option' : '';
                        ?>
                            <div class="payment-card <?php echo $primeira ? 'active' : ''; ?> <?php echo $ocultarClasse; ?> relative flex items-center gap-4 p-6 rounded-2xl border border-main cursor-pointer hover:bg-subtle transition-all group" 
                                 data-pay="<?php echo htmlspecialchars($fp['nome']); ?>"
                                 data-tipo="<?php echo $fp['tipo']; ?>"
                                 data-chave="<?php echo htmlspecialchars((string)$fp['pix_chave']); ?>"
                                 data-pix-tipo="<?php echo htmlspecialchars((string)$fp['pix_tipo']); ?>"
                                 data-instrucoes="<?php echo htmlspecialchars((string)$fp['instrucoes']); ?>">
                                <input type="radio" name="pay" value="<?php echo htmlspecialchars($fp['nome']); ?>" class="sr-only" <?php echo $primeira ? 'checked' : ''; ?>>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-main uppercase tracking-widest"><?php echo htmlspecialchars($fp['nome']); ?></span>
                                    <?php if($fp['tipo'] === 'cartao'): ?>
                                        <span class="text-[10px] text-muted font-bold italic">Em até 12x</span>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-auto radio-dot w-4 h-4 rounded-full border-2 border-main transition-all"></div>
                            </div>
                        <?php 
                            $primeira = false;
                        endforeach; 
                        ?>
                    </div>

                    <!-- Informações do Pix (Gerado ao selecionar) -->
                    <div id="pix-details" class="bg-brand-primary/5 border border-brand-primary/20 p-8 rounded-3xl animate-fadeIn hidden">
                        <div class="flex items-center gap-6">
                            <div class="w-24 h-24 bg-white p-2 rounded-xl shrink-0 shadow-lg shadow-brand-primary/10">
                                <img id="pix-qr-img" src="" class="w-full h-full object-contain">
                            </div>
                            <div>
                                <p id="pix-label-tipo" class="text-[10px] font-black uppercase tracking-widest text-brand-primary mb-2 italic">Chave PIX:</p>
                                <p id="pix-chave-limpa" class="text-sm font-bold text-main mb-2">---</p>
                                <p class="text-[8px] uppercase tracking-widest text-muted font-black mb-1">Copia e Cola:</p>
                                <p id="pix-chave-val" class="text-[10px] font-mono opacity-60 truncate max-w-[200px]">---</p>
                                <p id="pix-instrucoes" class="text-[11px] text-muted italic font-medium mt-3"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumo -->
            <div class="lg:col-span-5 sticky top-44">
                <div class="bg-glass backdrop-blur-3xl border border-main p-10 rounded-4xl shadow-2xl">
                    <h3 class="text-2xl font-heading text-main mb-8 italic">Seu Pedido</h3>
                    <div id="checkout-summary" class="space-y-4 mb-8 pb-8 border-b border-main max-h-75 overflow-y-auto custom-scrollbar">
                        <?php 
                        $subPHP = 0;
                        if ($dadosExternos && !empty($dadosExternos['itens'])) {
                            foreach($dadosExternos['itens'] as $item) {
                                $subPHP += ($item['preco'] * $item['quantidade']);
                                echo '<div class="p-4 bg-card rounded-xl flex items-center gap-4 border border-main"><img src="'.htmlspecialchars($item['imagem']).'" class="w-10 h-10 object-cover rounded-lg"><div><p class="text-[11px] font-bold text-main line-clamp-1">'.$item['quantidade'].'x '.htmlspecialchars($item['nome']).'</p></div></div>';
                            }
                        }
                        ?>
                    </div>
                    <div class="space-y-4 mb-10">
                        <div class="flex justify-between items-center text-[10px] uppercase tracking-widest text-muted"><span>Subtotal</span> <span id="summary-subtotal" class="text-sm text-main font-bold">
                            <?php echo $subPHP > 0 ? "R$ " . number_format($subPHP, 2, ',', '.') : "R$ 0,00"; ?>
                        </span></div>
                        <div id="shipping-row" class="justify-between items-center text-[10px] uppercase tracking-widest text-muted hidden"><span id="shipping-name">Entrega</span> <span id="shipping-value" class="text-sm text-main font-bold">R$ 0,00</span></div>
                        <div class="pt-6 border-t border-main flex justify-between items-end">
                            <div><p class="text-[10px] font-black uppercase tracking-widest text-muted">Total Final</p></div>
                            <span id="checkout-total" class="text-4xl font-bold text-brand-primary tracking-tighter">
                                <?php echo $subPHP > 0 ? "R$ " . number_format($subPHP, 2, ',', '.') : "R$ 0,00"; ?>
                            </span>
                        </div>
                    </div>
                    <button type="submit" id="btn-finalizar" class="w-full h-20 bg-brand-primary text-white rounded-2xl font-black uppercase tracking-[0.2em] text-[12px] opacity-40 pointer-events-none transition-all shadow-lg flex items-center justify-center gap-4 border-none cursor-pointer">
                        <i data-lucide="shield-check" class="w-6 h-6"></i> FINALIZAR COMPRA
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
$(document).ready(function() {
    // Lógica de Integração com Catálogo Meta (Facebook/Instagram)
    let subtotal = 0, taxaEntrega = 0, tipoEntrega = '';
    const cidadesLocais = ['barra do garças', 'pontal do araguaia', 'aragarças'];
    
    let cart = [];
    <?php if ($dadosExternos && !empty($dadosExternos['itens'])): ?>
        cart = <?php echo json_encode($dadosExternos['itens']); ?>;
        try {
            localStorage.setItem('cart', JSON.stringify(cart));
            console.log('🌿 Carrinho atualizado via Catálogo Meta.');
        } catch(e) { console.warn('localStorage indisponível'); }
    <?php else: ?>
        try {
            cart = JSON.parse(localStorage.getItem('cart')) || [];
        } catch(e) {}
    <?php endif; ?>

    if (cart.length === 0) { window.location.href = 'loja.php'; return; }
    
    // Se NÃO veio do Meta (PHP já renderizou na tela a integração Meta), montamos via JS
    <?php if (empty($dadosExternos['itens'])): ?>
        $('#checkout-summary').empty();
        cart.forEach(item => { 
            subtotal += (item.preco * item.quantidade);
            $('#checkout-summary').append(`<div class="p-4 bg-card rounded-xl flex items-center gap-4 border border-main"><img src="${item.imagem}" class="w-10 h-10 object-cover rounded-lg"><div><p class="text-[11px] font-bold text-main line-clamp-1">${item.quantidade}x ${item.nome}</p></div></div>`);
        });
    <?php else: ?>
        // Somar apenas para reter o subtotal lógico no JS
        cart.forEach(item => { subtotal += (item.preco * item.quantidade); });
    <?php endif; ?>

    // Meta Pixel: InitiateCheckout (Enriched)
    if (typeof fbq === 'function') {
        fbq('track', 'InitiateCheckout', {
            content_ids: cart.map(item => item.id.toString() + "_studio_vida"),
            content_type: 'product',
            value: subtotal,
            currency: 'BRL',
            num_items: cart.length
        });
    }

    // Monitorar seleção de pagamento para AddPaymentInfo
    $(document).on('click', '.payment-card', function() {
        if (typeof fbq === 'function') {
            fbq('track', 'AddPaymentInfo', {
                payment_type: $(this).data('pay'),
                value: subtotal,
                currency: 'BRL'
            });
        }
    });

    updateTotals();
    lucide.createIcons();

    const cpfMask = IMask(document.getElementById('cpf'), { mask: '000.000.000-00' });
    IMask(document.getElementById('cep'), { mask: '00000-000' });
    IMask(document.getElementById('telefone'), { mask: '(00) 00000-0000' });

    $('#cpf').on('input', function() {
        const val = cpfMask.unmaskedValue;
        if (val.length === 11) {
            $.get('api/get_cliente.php', { cpf: val }, function(res) {
                if (res.sucesso) {
                    // Preenchimento de Dados Pessoais
                    $('#nome').val(res.dados.nome); 
                    $('#email').val(res.dados.email); 
                    $('#telefone').val(res.dados.telefone);
                    
                    // Liberação dos Contentores
                    $('#fields-container, #address-container').removeClass('opacity-30 pointer-events-none');
                    
                    // Preenchimento de Endereço (Snapshot do Banco)
                    $('#cep').val(res.dados.cep);
                    $('#endereco').val(res.dados.endereco);
                    $('#numero').val(res.dados.numero);
                    $('#complemento').val(res.dados.complemento);
                    $('#bairro').val(res.dados.bairro);
                    $('#cidade').val(res.dados.cidade);
                    $('#estado').val(res.dados.estado);

                    // Disparar busca de frete e região imediatamente
                    const rawCep = res.dados.cep.replace(/\D/g, '');
                    if (rawCep.length === 8) {
                        buscarFrete(rawCep);
                        validateRegion(res.dados.cidade);
                    }
                } else {
                    // Caso não exista, apenas libera os campos para preenchimento manual
                    $('#fields-container, #address-container').removeClass('opacity-30 pointer-events-none');
                }
            }, 'json');
        }
    });

    $('#cep').on('input blur change', function() {
        const val = $(this).val().replace(/\D/g, '');
        if (val.length === 8) {
            // Busca de endereço (Viacep)
            $.get(`https://viacep.com.br/ws/${val}/json/`, function(data) {
                if (!data.erro) {
                    $('#endereco').val(data.logradouro); 
                    $('#bairro').val(data.bairro); 
                    $('#cidade').val(data.localidade); 
                    $('#estado').val(data.uf);
                    validateRegion(data.localidade);
                }
            });
            // Busca de frete (Independente do Viacep para maior estabilidade)
            buscarFrete(val);
        }
    });

    function buscarFrete(val) {
        $.get('api/frete.php', { cep: val }, function(res) {
            if (res.sucesso) {
                $('#shipping-container, #payment-container').show().removeClass('hidden');
                $('#shipping-options').empty();
                res.opcoes.forEach((opt, i) => {
                    const isChecked = i === 0 ? 'checked' : '';
                    const active = i === 0 ? 'active' : '';
                    if(i === 0) { taxaEntrega = opt.preco; tipoEntrega = opt.nome; updateTotals(); }
                    $('#shipping-options').append(`
                        <div class="shipping-card ${active} p-5 bg-card border border-main rounded-2xl cursor-pointer hover:border-brand-primary/40 transition-all group flex items-center justify-between" data-preco="${opt.preco}" data-nome="${opt.nome}">
                            <input type="radio" name="tipo_entrega" value="${opt.preco}" class="sr-only" ${isChecked}>
                            <div class="flex flex-col gap-1">
                                <p class="text-[11px] font-black uppercase tracking-widest text-main">${opt.nome}</p>
                                <p class="text-[10px] text-muted italic font-bold">Entrega em ${opt.prazo}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <p class="text-sm font-bold text-brand-primary italic font-heading">${opt.preco > 0 ? new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(opt.preco) : 'Grátis'}</p>
                                <div class="radio-dot w-4 h-4 rounded-full border-2 border-main transition-all"></div>
                            </div>
                        </div>
                    `);
                });
                lucide.createIcons();
                $('#btn-finalizar').removeClass('opacity-40 pointer-events-none').prop('disabled', false);
            }
        }, 'json');
    }

    // Validar Região para Pagamento
    function validateRegion(cidade) {
        if (!cidade) return;
        const cid = cidade.toLowerCase().trim();
        if (cidadesLocais.includes(cid)) {
            $('.card-option').show();
            $('#payment-notice').addClass('hidden');
        } else {
            $('.card-option').hide();
            $('#payment-notice').removeClass('hidden');
            
            // Se o cartão estava selecionado e foi escondido, muda para o primeiro Pix disponível
            const selected = $('.payment-card.active');
            if (selected.hasClass('card-option')) {
                const firstPix = $('.payment-card:not(.card-option)').first();
                if(firstPix.length) {
                    selectPayment(firstPix.data('pay'));
                }
            }
        }
    }

    $('#cidade').on('change blur', function() { validateRegion($(this).val()); });

    $(document).on('click', '.shipping-card', function() {
        $('.shipping-card').removeClass('active').find('input').prop('checked', false);
        $(this).addClass('active').find('input').prop('checked', true);
        taxaEntrega = parseFloat($(this).data('preco')); tipoEntrega = $(this).data('nome'); updateTotals();
    });

    $(document).on('click', '.payment-card', function() {
        selectPayment($(this).data('pay'));
    });

    function selectPayment(metodo) {
        $('.payment-card').removeClass('active').find('input').prop('checked', false);
        const target = $(`.payment-card[data-pay="${metodo}"]`);
        target.addClass('active').find('input').prop('checked', true);
        
        const tipo = target.data('tipo');
        const chave = target.data('chave');
        const pixTipo = target.data('pix-tipo');
        const instrucoes = target.data('instrucoes');

        if (tipo === 'pix') { 
            const totalAtual = subtotal + taxaEntrega;
            
            $('#pix-label-tipo').text(`Chave PIX (${pixTipo.toUpperCase()}):`);
            $('#pix-chave-val').text('Gerando código...');
            $('#pix-instrucoes').text(instrucoes || 'O pedido será processado após a confirmação do pagamento.');
            
            $.get('api/gerar_pix.php', {
                chave: chave,
                valor: totalAtual,
                txid: 'CHECKOUT'
            }, function(res) {
                if (res.success) {
                    $('#pix-chave-limpa').text(chave); // Mostra a chave original (ex: e-mail)
                    $('#pix-chave-val').text(res.payload); // Código payload para o botão copiar
                    $('#pix-qr-img').attr('src', res.qr_code_url);
                } else {
                    $('#pix-chave-limpa').text(chave);
                    $('#pix-chave-val').text(chave);
                    $('#pix-qr-img').attr('src', `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(chave)}`);
                }
            });

            $('#pix-details').fadeIn(); 
        } else { 
            $('#pix-details').fadeOut(); 
        }
    }

    // Inicializar Seleção de Pagamento Ativa
    const initialPay = $('.payment-card.active');
    if(initialPay.length) selectPayment(initialPay.data('pay'));

    function updateTotals() {
        const total = subtotal + taxaEntrega;
        $('#summary-subtotal').text(new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(subtotal));
        
        if (tipoEntrega) { 
            $('#shipping-row').removeClass('hidden').addClass('flex'); 
            $('#shipping-name').text(tipoEntrega); 
            $('#shipping-value').text(new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(taxaEntrega)); 
        }
        
        $('#checkout-total').text(new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(total));

        // Se o PIX estiver selecionado, atualiza o QR Code com o novo total
        const activePay = $('.payment-card.active');
        if (activePay.length && activePay.data('tipo') === 'pix') {
            selectPayment(activePay.data('pay'));
        }
    }

    $('#checkout-form').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btn-finalizar');
        const originalContent = btn.html();
        
        const totalReal = subtotal + taxaEntrega;

        btn.prop('disabled', true).html('<div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>');

        const formData = {
            cliente: $(this).serializeArray().reduce((o, i) => { o[i.name] = i.value; return o; }, {}),
            itens: cart,
            total: totalReal,
            taxa_entrega: taxaEntrega,
            tipo_entrega: tipoEntrega
        };

        console.log('🌿 Enviando Pedido:', formData);

        $.ajax({
            url: 'api/order_actions.php',
            method: 'POST',
            data: formData,
            dataType: 'json',
            timeout: 15000,
            success: function(res) {
                if (res.success) {
                    localStorage.removeItem('cart');
                    Swal.fire({
                        title: 'Pedido Confirmado!',
                        text: 'Redirecionando para a página de agradecimento...',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        background: '#022c22',
                        color: '#fff'
                    }).then(() => {
                        // Redirecionamento Blindado via POST para evitar expor o Token na URL
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = 'obrigado.php';
                        
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 't';
                        input.value = res.token;
                        
                        form.appendChild(input);
                        document.body.appendChild(form);
                        form.submit();
                    });
                } else {
                    Swal.fire({ 
                        icon: 'error', 
                        title: 'Erro no Banco de Dados', 
                        text: res.message,
                        background: '#022c22',
                        color: '#fff'
                    });
                    btn.prop('disabled', false).html(originalContent);
                }
            },
            error: function(xhr, status, error) {
                console.error('❌ Erro AJAX:', status, error);
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Falha na Comunicação', 
                    text: 'O servidor não respondeu (Erro: ' + status + '). Verifique sua conexão ou contate o suporte.',
                    background: '#022c22',
                    color: '#fff'
                });
                btn.prop('disabled', false).html(originalContent);
            }
        });
    });

    // Ajuste Final de Rótulo (Força 'PIX' e remove 'TELEFONE')
    $('.payment-card span').each(function() {
        if($(this).text().toUpperCase().includes('TELEFONE')) {
            $(this).text('PIX');
        }
    });
});
</script>
<?php include 'includes/footer.php'; ?>
