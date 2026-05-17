<?php 
require_once 'includes/db.php'; 
$page_title = "Athos Artes | Minha Lista de Desejos";
$page_description = "Sua lista de produtos favoritos. Guarde os presentes perfeitos para depois!";
include 'includes/header.php'; 
?>

<main class="pt-44 pb-20 bg-main relative overflow-hidden min-h-screen">
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[120px] rounded-full"></div>
    
    <div class="max-w-7xl mx-auto px-6 md:px-20 relative z-10">
        
        <!-- Cabeçalho -->
        <div class="mb-12">
            <h1 class="text-5xl md:text-7xl font-heading text-main italic mb-3">Minha <span class="text-brand-primary">Lista de Desejos</span></h1>
            <div class="flex items-center gap-4">
                <div class="h-px w-12 bg-brand-primary opacity-30"></div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-muted italic">Seus produtos guardados para mais tarde</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Listagem de Favoritos -->
            <div class="lg:col-span-8 space-y-6" id="wishlist-container">
                <div class="py-24 text-center bg-card border border-dashed border-main rounded-4xl backdrop-blur-sm">
                    <div class="w-20 h-20 bg-subtle rounded-full flex items-center justify-center mx-auto mb-8 text-brand-primary">
                        <i data-lucide="heart" class="w-10 h-10"></i>
                    </div>
                    <h2 class="text-3xl font-heading text-main mb-3 italic">Sua lista está vazia</h2>
                    <p class="text-muted text-sm mb-10 font-light max-w-sm mx-auto">Clique no coração dos produtos que você ama para salvá-los aqui.</p>
                    <a href="loja.php" class="inline-flex items-center gap-3 bg-brand-primary text-white px-10 py-5 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:scale-105 transition-all shadow-xl shadow-brand-primary/20">
                        Explorar Produtos
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-4 sticky top-32">
                <div class="bg-glass backdrop-blur-3xl border border-main rounded-4xl p-10 shadow-2xl">
                    <h3 class="text-2xl font-heading text-main mb-6 italic">Dicas</h3>
                    <div class="space-y-4 text-sm text-muted">
                        <div class="flex items-start gap-3">
                            <i data-lucide="heart" class="w-5 h-5 text-brand-primary shrink-0 mt-0.5"></i>
                            <p>Clique no ícone de coração nos produtos para adicioná-los à sua lista.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="share-2" class="w-5 h-5 text-brand-primary shrink-0 mt-0.5"></i>
                            <p>Compartilhe sua lista com amigos e família via WhatsApp.</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="shopping-cart" class="w-5 h-5 text-brand-primary shrink-0 mt-0.5"></i>
                            <p>Adicione à sacola quando estiver pronto para comprar.</p>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-main">
                        <a href="loja.php" class="btn-studio-primary w-full justify-center">Ver Todos os Produtos</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
$(document).ready(function() {
    renderWishlist();
    
    function renderWishlist() {
        const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        const container = $('#wishlist-container');
        
        if (wishlist.length === 0) {
            lucide.createIcons();
            return;
        }
        
        container.empty();
        
        wishlist.forEach((item, index) => {
            container.append(`
                <div class="group relative bg-card backdrop-blur-2xl border border-main p-6 rounded-3xl flex flex-col md:flex-row items-center gap-6 transition-all hover:bg-subtle hover:border-brand-primary/30">
                    <div class="w-24 h-24 rounded-2xl overflow-hidden shrink-0 border border-main shadow-xl group-hover:scale-105 transition-transform duration-700">
                        <img src="${item.imagem}" alt="${item.nome}" class="w-full h-full object-cover">
                    </div>
                    
                    <div class="flex-1 text-center md:text-left">
                        <p class="text-[9px] uppercase font-black tracking-[0.3em] text-brand-primary mb-2 italic">${item.categoria || 'Linha Home'}</p>
                        <h4 class="text-lg font-heading text-main italic mb-1">${item.nome}</h4>
                        <div class="text-xl font-bold text-brand-primary tracking-tighter italic font-heading">
                            ${new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(item.preco)}
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <button onclick="addToCartFromWishlist(${index})" class="btn-studio-primary h-12 px-6 text-[9px]">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            Adicionar à Sacola
                        </button>
                        <button onclick="removeFromWishlist(${index})" class="p-3 text-muted hover:text-red-500 hover:bg-red-50 rounded-full transition-all" title="Remover">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            `);
        });
        
        lucide.createIcons();
    }
    
    window.removeFromWishlist = function(index) {
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        wishlist.splice(index, 1);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        renderWishlist();
        if (typeof updateWishlistBadge === 'function') updateWishlistBadge();
    };
    
    window.addToCartFromWishlist = function(index) {
        const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
        const item = wishlist[index];
        if (item) {
            adicionarAoCarrinho(item.id, item.nome, item.preco, item.imagem, item.categoria, 1);
            removeFromWishlist(index);
        }
    };
});
</script>

<?php include 'includes/footer.php'; ?>