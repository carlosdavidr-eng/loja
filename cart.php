<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<main class="pt-44 pb-20 bg-main relative overflow-hidden min-h-screen">
    <!-- Efeito de Fundo -->
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[120px] rounded-full"></div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-20 relative z-10">
        
        <!-- Cabeçalho Editorial -->
        <div class="mb-12">
            <h1 class="text-5xl md:text-7xl font-heading text-main italic mb-3">Sua <span class="text-brand-primary">Sacola</span></h1>
            <div class="flex items-center gap-4">
                <div class="h-px w-12 bg-brand-primary opacity-30"></div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-muted italic">Confira seus itens antes de finalizar a experiência</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Listagem de Itens (Dinâmica via JS) -->
            <div class="lg:col-span-8 space-y-6" id="cart-items-container">
                <!-- Skeleton de Carregamento Luxe -->
                <div class="bg-card border border-main p-8 rounded-3xl animate-pulse flex gap-8">
                    <div class="w-10 h-32 md:w-32 bg-subtle rounded-2xl"></div>
                    <div class="flex-1 space-y-4 py-2">
                        <div class="h-4 bg-subtle w-1/2 rounded"></div>
                        <div class="h-2 bg-subtle w-1/4 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Resumo do Pedido (Sticky Sidebar) -->
            <div class="lg:col-span-4 sticky top-32">
                <div class="bg-glass backdrop-blur-3xl border border-main rounded-4xl p-10 shadow-2xl">
                    <h3 class="text-2xl font-heading text-main mb-8 italic">Resumo do Pedido</h3>
                    
                    <div class="space-y-6 pb-8 border-b border-main mb-8">
                        <div class="flex justify-between items-center text-[10px] uppercase tracking-widest font-black text-muted">
                            <span>Subtotal</span>
                            <span id="cart-subtotal" class="text-sm text-main font-bold">R$ 0,00</span>
                        </div>
                        <div class="flex justify-between items-center text-[10px] uppercase tracking-widest font-black text-muted">
                            <span>Estimativa de Entrega</span>
                            <span class="text-[9px] text-brand-primary italic">Calculado no Checkout</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-end mb-10">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-muted mb-1">Total Estimado</p>
                            <p class="text-[11px] text-muted italic font-bold">ou em até 3x sem juros</p>
                        </div>
                        <span id="cart-total" class="text-4xl font-bold text-brand-primary tracking-tighter">R$ 0,00</span>
                    </div>

                    <div class="space-y-4">
                        <a href="checkout.php" class="w-full h-16 bg-[#25D366] text-white rounded-2xl font-black uppercase tracking-[0.2em] text-[11px] hover:bg-[#128C7E] transition-all shadow-[0_20px_50px_-12px_rgba(37,211,102,0.5)] flex items-center justify-center gap-3 hover:-translate-y-1 active:scale-95 group">
                            <i data-lucide="shield-check" class="w-5 h-5"></i>
                            Finalizar Pedido
                        </a>
                        
                        <a href="loja.php" class="w-full h-14 bg-card border border-main hover:bg-subtle text-main rounded-2xl font-black uppercase tracking-[0.2em] text-[9px] transition-all flex items-center justify-center gap-2">
                             Explorar Mais Produtos
                        </a>
                    </div>

                    <!-- Selos de Segurança -->
                    <div class="mt-8 flex items-center justify-center gap-6 opacity-30 grayscale hover:grayscale-0 transition-all">
                        <i data-lucide="lock" class="w-4 h-4 text-main"></i>
                        <i data-lucide="credit-card" class="w-4 h-4 text-main"></i>
                        <i data-lucide="truck" class="w-4 h-4 text-main"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
$(document).ready(function() {
    renderCart();

    function renderCart() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const container = $('#cart-items-container');
        container.empty();

        if (cart.length === 0) {
            container.html(`
                <div class="py-24 text-center bg-card border border-dashed border-main rounded-4xl backdrop-blur-sm">
                    <div class="w-20 h-20 bg-subtle rounded-full flex items-center justify-center mx-auto mb-8 text-brand-primary">
                        <i data-lucide="shopping-bag" class="w-10 h-10"></i>
                    </div>
                    <h2 class="text-3xl font-heading text-main mb-3 italic">Sua sacola está vazia</h2>
                    <p class="text-muted text-sm mb-10 font-light max-w-sm mx-auto">Parece que você ainda não escolheu seus aliados para uma saúde capilar extraordinária.</p>
                    <a href="loja.php" class="inline-flex items-center gap-3 bg-brand-primary text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:scale-105 transition-all shadow-xl shadow-brand-primary/20">
                        Descobrir Produtos
                    </a>
                </div>
            `);
            lucide.createIcons();
            $('#cart-subtotal, #cart-total').text('R$ 0,00');
            return;
        }

        let total = 0;
        cart.forEach((item, index) => {
            const itemTotal = item.preco * item.quantidade;
            total += itemTotal;
            
            container.append(`
                <div class="group relative bg-card backdrop-blur-2xl border border-main p-8 rounded-3xl flex flex-col md:flex-row items-center gap-8 transition-all hover:bg-subtle hover:border-brand-primary/30">
                    <!-- Imagem Editorial -->
                    <div class="w-32 h-32 rounded-2xl overflow-hidden shrink-0 border border-main shadow-xl group-hover:scale-105 transition-transform duration-700">
                        <img src="${item.imagem}" class="w-full h-full object-cover">
                    </div>

                    <!-- Detalhes -->
                    <div class="flex-1 text-center md:text-left">
                        <p class="text-[9px] uppercase font-black tracking-[0.3em] text-brand-primary mb-2 italic">${item.categoria || 'Linha Home'}</p>
                        <h4 class="text-lg font-heading text-main italic mb-1">${item.nome}</h4>
                        <p class="text-[11px] text-muted font-bold">${new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(item.preco)} / un</p>
                    </div>

                    <!-- Controles de Quantidade Luxe -->
                    <div class="flex items-center gap-6 bg-subtle px-6 py-3 rounded-2xl border border-main">
                        <button onclick="changeQty(${index}, -1)" class="text-muted hover:text-brand-primary transition-colors">
                            <i data-lucide="minus" class="w-4 h-4"></i>
                        </button>
                        <span class="text-sm font-black text-main w-6 text-center">${item.quantidade}</span>
                        <button onclick="changeQty(${index}, 1)" class="text-muted hover:text-brand-primary transition-colors">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Preço Total do Item -->
                    <div class="text-right min-w-[120px]">
                        <p class="text-[9px] font-black uppercase tracking-widest text-muted mb-1">Total</p>
                        <div class="text-xl font-bold text-brand-primary tracking-tighter italic font-heading">
                            ${new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(itemTotal)}
                        </div>
                    </div>

                    <!-- Botão Remover -->
                    <button onclick="removeFromCart(${index})" class="absolute top-6 right-6 text-muted hover:text-red-500 transition-colors p-2 hover:bg-red-50 rounded-full" title="Remover Item">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </div>
            `);
        });

        $('#cart-subtotal, #cart-total').text(new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(total));
        lucide.createIcons();
    }

    window.changeQty = function(index, delta) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        if (cart[index]) {
            cart[index].quantidade += delta;
            if (cart[index].quantidade < 1) cart[index].quantidade = 1;
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
            if (typeof updateCartBadge === 'function') updateCartBadge();
        }
    };

    window.removeFromCart = function(index) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        if (typeof updateCartBadge === 'function') updateCartBadge();
    };
});
</script>

<?php include 'includes/footer.php'; ?>
