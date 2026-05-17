<?php
require_once 'includes/db.php';
$page_title = "Athos Artes | Contato - Fale Conosco";
$page_description = "Entre em contato com a Athos Artes. WhatsApp, telefone, e-mail. Estamos prontos para ajudar a encontrar o presente perfeito.";
include 'includes/header.php';
?>

<main class="pt-44 pb-32 bg-main relative overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute top-0 right-0 w-1/3 h-1/3 bg-brand-primary opacity-5 blur-[150px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-1/4 h-1/4 bg-green-500 opacity-5 blur-[150px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 md:px-12 relative z-10">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 mb-12 text-[10px] uppercase font-bold tracking-[0.3em] text-muted">
            <a href="index.php" class="hover:text-brand-primary transition-colors">Início</a>
            <span>/</span>
            <span class="text-brand-primary">Contato</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-20 reveal">
            <span class="inline-block text-[10px] font-black uppercase tracking-[0.5em] text-brand-primary mb-6 italic">💬 Fale Conosco</span>
            <h1 class="text-5xl md:text-7xl font-heading text-main italic mb-6 leading-tight">
                Como podemos <span class="text-brand-primary">ajudar?</span>
            </h1>
            <p class="text-lg text-muted font-light max-w-2xl mx-auto">
                Estamos aqui para transformar suas ideias em presentes especiais. Entre em contato!
            </p>
        </div>

        <!-- Contact Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
            
            <!-- WhatsApp -->
            <a href="https://wa.me/5521966539999" target="_blank" class="group reveal bg-card border border-main rounded-[2rem] p-10 text-center hover:border-green-500/50 hover:shadow-[0_0_30px_rgba(37,211,102,0.2)] transition-all duration-500">
                <div class="w-20 h-20 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-10 h-10 text-green-500" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-heading text-main italic mb-3">WhatsApp</h3>
                <p class="text-2xl font-bold text-green-500 mb-4">(21) 96653-9999</p>
                <p class="text-sm text-muted">Resposta rápida</p>
                <div class="mt-6 btn-studio-ghost inline-flex items-center gap-2 text-sm">
                    Iniciar Conversa
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </div>
            </a>

            <!-- Telefone -->
            <a href="tel:+5521966539999" class="group reveal delay-150 bg-card border border-main rounded-[2rem] p-10 text-center hover:border-brand-primary/50 hover:shadow-[0_0_30px_rgba(212,175,55,0.2)] transition-all duration-500">
                <div class="w-20 h-20 bg-brand-primary/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="phone" class="w-10 h-10 text-brand-primary"></i>
                </div>
                <h3 class="text-xl font-heading text-main italic mb-3">Telefone</h3>
                <p class="text-2xl font-bold text-brand-primary mb-4">(21) 96653-9999</p>
                <p class="text-sm text-muted">Seg a Sex, 9h às 18h</p>
                <div class="mt-6 btn-studio-ghost inline-flex items-center gap-2 text-sm">
                    Ligar Agora
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                </div>
            </a>

            <!-- E-mail -->
            <a href="mailto:meupedido@aquitemcaneca.com" class="group reveal delay-300 bg-card border border-main rounded-[2rem] p-10 text-center hover:border-blue-500/50 hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500">
                <div class="w-20 h-20 bg-blue-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <i data-lucide="mail" class="w-10 h-10 text-blue-500"></i>
                </div>
                <h3 class="text-xl font-heading text-main italic mb-3">E-mail</h3>
                <p class="text-lg font-bold text-blue-500 mb-4 break-all">meupedido@aquitemcaneca.com</p>
                <p class="text-sm text-muted">Resposta em até 24h</p>
                <div class="mt-6 btn-studio-ghost inline-flex items-center gap-2 text-sm">
                    Enviar E-mail
                    <i data-lucide="send" class="w-4 h-4"></i>
                </div>
            </a>
        </div>

        <!-- Contact Form -->
        <div class="max-w-2xl mx-auto reveal">
            <div class="bg-glass backdrop-blur-xl border border-main rounded-[3rem] p-12 md:p-16">
                <h2 class="text-3xl font-heading text-main italic mb-8 text-center">Envie sua <span class="text-brand-primary">mensagem</span></h2>
                
                <form id="contact-form" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-3">Nome</label>
                            <input type="text" name="nome" required class="w-full bg-subtle border border-main rounded-2xl px-6 py-4 text-main placeholder:text-muted/50 focus:border-brand-primary focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-3">E-mail</label>
                            <input type="email" name="email" required class="w-full bg-subtle border border-main rounded-2xl px-6 py-4 text-main placeholder:text-muted/50 focus:border-brand-primary focus:outline-none transition-all">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-3">Assunto</label>
                        <select name="assunto" required class="w-full bg-subtle border border-main rounded-2xl px-6 py-4 text-main focus:border-brand-primary focus:outline-none transition-all cursor-pointer">
                            <option value="">Selecione um assunto</option>
                            <option value="pedido">Dúvida sobre pedido</option>
                            <option value="personalizacao">Personalização de produto</option>
                            <option value="orcamento">Solicitar orçamento</option>
                            <option value="elogio">Elogio</option>
                            <option value="sugestao">Sugestão</option>
                            <option value="outro">Outro assunto</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-muted mb-3">Mensagem</label>
                        <textarea name="mensagem" rows="5" required class="w-full bg-subtle border border-main rounded-2xl px-6 py-4 text-main placeholder:text-muted/50 focus:border-brand-primary focus:outline-none transition-all resize-none" placeholder="Como podemos ajudar?"></textarea>
                    </div>

                    <button type="submit" class="btn-studio-primary w-full h-16 text-[11px] flex items-center justify-center gap-3">
                        <i data-lucide="send" class="w-5 h-5"></i>
                        Enviar Mensagem
                    </button>
                </form>
            </div>
        </div>

        <!-- FAQ Link -->
        <div class="text-center mt-16 reveal">
            <p class="text-muted mb-4">Tem dúvidas frequentes?</p>
            <a href="faq.php" class="btn-studio-ghost inline-flex items-center gap-3">
                <i data-lucide="help-circle" class="w-5 h-5"></i>
                Ver FAQ
            </a>
        </div>

    </div>
</main>

<script>
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Simular envio (substituir por chamada real)
    const btn = this.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Enviando...';
    btn.disabled = true;
    
    setTimeout(() => {
        btn.innerHTML = '<i data-lucide="check" class="w-5 h-5"></i> Mensagem Enviada!';
        btn.classList.add('bg-green-500');
        
        setTimeout(() => {
            this.reset();
            btn.innerHTML = originalText;
            btn.disabled = false;
            btn.classList.remove('bg-green-500');
            lucide.createIcons();
        }, 2000);
        
        lucide.createIcons();
    }, 1500);
});
</script>

<?php include 'includes/footer.php'; ?>