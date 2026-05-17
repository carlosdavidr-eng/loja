<?php
require_once 'includes/db.php';
$page_title = "Athos Artes | FAQ - Perguntas Frequentes";
$page_description = "Encontre respostas para as perguntas mais frequentes sobre presentes personalizados, prazos de entrega, personalização e muito mais.";
include 'includes/header.php';

$faqItems = [
    [
        'categoria' => 'Produtos',
        'pergunta' => 'Como funciona a personalização?',
        'resposta' => 'Após fazer seu pedido, você pode nos enviar os dados para personalização via WhatsApp ou e-mail. Podemos incluir nomes, datas, mensagens especiais e muito mais! Cada produto tem instruções específicas que enviamos após a compra.'
    ],
    [
        'categoria' => 'Produtos',
        'pergunta' => 'Posso ver o produto antes de comprar?',
        'resposta' => 'Trabalhamos sob encomenda, então cada peça é personalizada especialmente para você. Após confirmar o pedido, enviamos uma prévia digital para sua aprovação antes da produção final.'
    ],
    [
        'categoria' => 'Entrega',
        'pergunta' => 'Qual o prazo de entrega?',
        'resposta' => 'O prazo varia conforme o produto e a complexidade da personalização. Em média, produzimos em 5 a 10 dias úteis, mais o prazo de envio dos Correios. Para prazos urgentes, consulte-nos via WhatsApp.'
    ],
    [
        'categoria' => 'Entrega',
        'pergunta' => 'Vocês entregam para todo o Brasil?',
        'resposta' => 'Sim! Realizamos entregas para todo o Brasil via Correios. Oferecemos diferentes opções de envio (PAC, Sedex, etc.) para melhor atender sua necessidade de prazo e orçamento.'
    ],
    [
        'categoria' => 'Pagamento',
        'pergunta' => 'Quais formas de pagamento são aceitas?',
        'resposta' => 'Aceitamos Pix, cartão de crédito (parcelamento em até 3x sem juros) e boleto bancário. Para pedidos corporativos, podemos combinar outras formas de pagamento.'
    ],
    [
        'categoria' => 'Pagamento',
        'pergunta' => 'Existe desconto para pedidos em quantidade?',
        'resposta' => 'Sim! Para pedidos acima de 10 unidades do mesmo produto, oferecemos condições especiais. Entre em contato via WhatsApp para solicitar um orçamento personalizado.'
    ],
    [
        'categoria' => 'Trocas',
        'pergunta' => 'Posso trocar ou devolver meu produto?',
        'resposta' => 'Por serem produtos personalizados, não aceitamos devolução após aprovação da prévia. Porém, se houver algum defeito de fabricação ou divergência do que foi aprovado, faremos a troca sem custos. Sempre envie fotos do problema.'
    ],
    [
        'categoria' => 'Trocas',
        'pergunta' => 'E se eu não gostar do resultado final?',
        'resposta' => 'Por isso enviamos uma prévia digital para sua aprovação antes da produção! Você pode solicitar alterações até ficar satisfeito. Só iniciamos a produção após sua aprovação final.'
    ],
    [
        'categoria' => 'Pedidos',
        'pergunta' => 'Como funciona o processo de pedido?',
        'resposta' => '1) Escolha o produto; 2) Finalize a compra; 3) Envie os dados para personalização; 4) Receba a prévia para aprovação; 5) Aprovou? Produzimos e enviamos! Você recebe um código de rastreamento para acompanhar.'
    ],
    [
        'categoria' => 'Pedidos',
        'pergunta' => 'Posso fazer um presente para outra pessoa?',
        'resposta' => 'Claro! Na finalização do pedido, você pode informar um endereço de entrega diferente. Também podemos incluir uma mensagem personalizada para presente! Basta nos informar.'
    ],
];
?>

<main class="pt-44 pb-32 bg-main relative overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[150px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-1/4 h-1/4 bg-purple-500 opacity-5 blur-[150px] rounded-full pointer-events-none"></div>

    <div class="max-w-4xl mx-auto px-6 md:px-12 relative z-10">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 mb-12 text-[10px] uppercase font-bold tracking-[0.3em] text-muted">
            <a href="index.php" class="hover:text-brand-primary transition-colors">Início</a>
            <span>/</span>
            <span class="text-brand-primary">FAQ</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-16 reveal">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-brand-primary mb-6 italic">❓ Perguntas Frequentes</span>
            <h1 class="text-5xl md:text-7xl font-heading text-main italic mb-6 leading-tight">
                Encontre <span class="text-brand-primary">respostas</span>
            </h1>
            <p class="text-lg text-muted font-light max-w-2xl mx-auto">
                Respondemos as dúvidas mais comuns sobre nossos produtos, entregas e serviços.
            </p>
        </div>

        <!-- Quick Search -->
        <div class="mb-12 reveal">
            <div class="relative">
                <input type="text" id="faq-search" placeholder="Buscar pergunta..." class="w-full bg-card border border-main rounded-2xl pl-14 pr-6 py-5 text-main placeholder:text-muted/50 focus:border-brand-primary focus:outline-none transition-all">
                <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-muted"></i>
            </div>
        </div>

        <!-- FAQ Accordion -->
        <div class="space-y-4" id="faq-container">
            <?php foreach ($faqItems as $index => $item): ?>
            <div class="faq-item bg-card border border-main rounded-2xl overflow-hidden reveal" data-category="<?php echo strtolower($item['categoria']); ?>">
                <button class="faq-trigger w-full flex items-center justify-between p-8 text-left hover:bg-subtle/30 transition-all" onclick="toggleFaq(this)">
                    <div class="flex-1 pr-6">
                        <span class="text-[9px] font-black uppercase tracking-widest text-brand-primary mb-2 block"><?php echo $item['categoria']; ?></span>
                        <h3 class="text-lg font-bold text-main"><?php echo $item['pergunta']; ?></h3>
                    </div>
                    <div class="faq-icon w-10 h-10 bg-subtle rounded-full flex items-center justify-center text-brand-primary shrink-0 transition-transform duration-300">
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </div>
                </button>
                <div class="faq-content hidden px-8 pb-8">
                    <p class="text-muted leading-relaxed"><?php echo $item['resposta']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Not Found Message -->
        <div id="faq-not-found" class="hidden text-center py-16">
            <div class="w-20 h-20 bg-subtle rounded-full flex items-center justify-center mx-auto mb-6">
                <i data-lucide="search-x" class="w-10 h-10 text-muted"></i>
            </div>
            <h3 class="text-2xl font-heading text-main italic mb-4">Nenhuma pergunta encontrada</h3>
            <p class="text-muted mb-8">Tente buscar com outras palavras ou entre em contato.</p>
            <a href="contato.php" class="btn-studio-primary inline-flex items-center gap-3">
                <i data-lucide="message-circle" class="w-5 h-5"></i>
                Falar com a Equipe
            </a>
        </div>

        <!-- Contact CTA -->
        <div class="mt-20 text-center reveal">
            <div class="bg-glass backdrop-blur-xl border border-main rounded-[3rem] p-12 max-w-2xl mx-auto">
                <div class="w-16 h-16 bg-brand-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="help-circle" class="w-8 h-8 text-brand-primary"></i>
                </div>
                <h3 class="text-2xl font-heading text-main italic mb-4">Não encontrou o que procurava?</h3>
                <p class="text-muted mb-8">Nossa equipe está pronta para ajudar você!</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://wa.me/5521966539999" target="_blank" class="inline-flex items-center gap-3 bg-[#25D366] text-white px-8 py-4 rounded-full font-black uppercase tracking-widest text-[10px] hover:bg-[#128C7E] transition-all">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                    <a href="contato.php" class="btn-studio-ghost inline-flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                        Enviar E-mail
                    </a>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
function toggleFaq(button) {
    const item = button.closest('.faq-item');
    const content = item.querySelector('.faq-content');
    const icon = item.querySelector('.faq-icon');
    const allItems = document.querySelectorAll('.faq-item');
    const allContents = document.querySelectorAll('.faq-content');
    const allIcons = document.querySelectorAll('.faq-icon');

    // Close all
    allContents.forEach(c => c.classList.add('hidden'));
    allIcons.forEach(i => i.classList.remove('rotate-180'));

    // Open clicked if it was closed
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.add('rotate-180');
    }
}

// Search functionality
document.getElementById('faq-search').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const items = document.querySelectorAll('.faq-item');
    let visibleCount = 0;

    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.classList.add('hidden');
        }
    });

    document.getElementById('faq-not-found').classList.toggle('hidden', visibleCount > 0);
});

lucide.createIcons();
</script>

<?php include 'includes/footer.php'; ?>