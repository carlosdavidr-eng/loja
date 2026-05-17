<!-- 🌿 Studio Vida aos Fios - WhatsApp Premium Widget -->
<style>
    @media (max-width: 768px) {
        #whatsapp-widget {
            right: auto !important;
            left: 1.5rem !important;
        }
        #whatsapp-popup {
            right: auto !important;
            left: 0 !important;
            transform-origin: bottom left !important;
        }
    }
</style>
<div id="whatsapp-widget" class="fixed bottom-8 right-8 z-[90000] flex flex-col items-end gap-5 font-body pointer-events-none" style="z-index: 90000 !important;">
    
    <!-- Popup Menu -->
    <div id="whatsapp-popup" class="opacity-0 invisible translate-y-10 scale-95 origin-bottom-right w-[340px] bg-glass backdrop-blur-3xl border border-main rounded-[2.5rem] shadow-hover overflow-hidden transition-all duration-500 pointer-events-auto">
        <!-- Header -->
        <div class="bg-brand-primary p-6 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="font-heading italic text-xl font-bold mb-1">Suporte Studio Vida</h3>
                <p class="text-xs opacity-90 font-medium">Olá! Como podemos ajudar você hoje?</p>
            </div>
            <!-- Decorative Glow -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/20 blur-3xl rounded-full"></div>
        </div>

        <!-- Options List -->
        <div class="p-5 flex flex-col gap-3">
            <!-- Loja -->
            <a href="loja.php" class="whatsapp-option group flex items-center gap-4 p-4 rounded-3xl bg-subtle hover:bg-brand-primary/10 border border-transparent hover:border-brand-primary/20 transition-all duration-300">
                <div class="w-10 h-10 rounded-2xl bg-brand-primary/10 flex items-center justify-center text-brand-primary group-hover:scale-110 transition-transform">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-brand-primary mb-1">Loja Online</p>
                    <p class="text-xs text-main font-bold leading-tight">Para comprar um de nossos produtos, acesse nossa loja</p>
                </div>
            </a>

            <!-- Agendamento -->
            <a href="agendamento.php" class="whatsapp-option group flex items-center gap-4 p-4 rounded-3xl bg-subtle hover:bg-brand-primary/10 border border-transparent hover:border-brand-primary/20 transition-all duration-300">
                <div class="w-10 h-10 rounded-2xl bg-brand-primary/10 flex items-center justify-center text-brand-primary group-hover:scale-110 transition-transform">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-brand-primary mb-1">Agenda</p>
                    <p class="text-xs text-main font-bold leading-tight">Fazer um agendamento acessa nossa agenda</p>
                </div>
            </a>

            <!-- Atendente -->
            <a href="https://wa.me/5566992571441" target="_blank" onclick="trackWhatsAppEvent('Falar com Atendente')" class="whatsapp-option group flex items-center gap-4 p-4 rounded-3xl bg-subtle hover:bg-brand-primary/10 border border-transparent hover:border-brand-primary/20 transition-all duration-300">
                <div class="w-10 h-10 rounded-2xl bg-brand-primary/10 flex items-center justify-center text-brand-primary group-hover:scale-110 transition-transform">
                    <i data-lucide="message-circle" class="w-5 h-5"></i>
                </div>
                <div class="flex-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-brand-primary mb-1">Suporte VIP</p>
                    <p class="text-xs text-main font-bold leading-tight">Para falar com um atendente clique no botão</p>
                </div>
            </a>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-main/50 border-t border-main">
            <p class="text-[9px] font-black uppercase tracking-[0.2em] text-muted text-center italic">Studio Vida aos Fios • Excelência Capilar</p>
        </div>
    </div>

    <!-- Trigger Button -->
    <button id="whatsapp-trigger" class="relative w-16 h-16 rounded-full bg-brand-primary text-white flex items-center justify-center shadow-[0_10px_30px_rgba(16,185,129,0.4)] hover:shadow-[0_15px_45px_rgba(16,185,129,0.6)] hover:scale-110 transition-all duration-500 group overflow-hidden pointer-events-auto">
        <!-- Pulse Effect -->
        <span class="absolute inset-0 rounded-full bg-brand-primary animate-ping opacity-25 scale-125"></span>
        
        <!-- Icon -->
        <div class="relative z-10 trigger-icon-open">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:rotate-12 transition-transform duration-500"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
        </div>

        <div class="absolute inset-0 flex items-center justify-center opacity-0 scale-50 trigger-icon-close transition-all duration-500">
            <i data-lucide="x" class="w-8 h-8"></i>
        </div>
    </button>
</div>

<script>
    $(document).ready(function() {
        const $widget = $('#whatsapp-widget');
        const $trigger = $('#whatsapp-trigger');
        const $popup = $('#whatsapp-popup');
        const $iconOpen = $('.trigger-icon-open');
        const $iconClose = $('.trigger-icon-close');
        let isOpen = false;

        function toggleWhatsApp() {
            isOpen = !isOpen;
            
            if (isOpen) {
                // Abrir
                gsap.to($popup, {
                    autoAlpha: 1,
                    y: 0,
                    scale: 1,
                    duration: 0.6,
                    ease: "back.out(1.7)"
                });
                gsap.to($iconOpen, { opacity: 0, scale: 0.5, duration: 0.4 });
                gsap.to($iconClose, { opacity: 1, scale: 1, duration: 0.4 });
            } else {
                // Fechar
                gsap.to($popup, {
                    autoAlpha: 0,
                    y: 20,
                    scale: 0.95,
                    duration: 0.4,
                    ease: "power2.in"
                });
                gsap.to($iconOpen, { opacity: 1, scale: 1, duration: 0.4 });
                gsap.to($iconClose, { opacity: 0, scale: 0.5, duration: 0.4 });
            }
        }

        $trigger.on('click', function(e) {
            e.stopPropagation();
            toggleWhatsApp();
        });

        // Fechar ao clicar fora
        $(document).on('click', function(e) {
            if (isOpen && !$(e.target).closest('#whatsapp-widget').length) {
                toggleWhatsApp();
            }
        });

        // Refresh icons for dynamic content
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    /**
     * Rastreamento Enriquecido para o Widget do WhatsApp
     */
    function trackWhatsAppEvent(optionName) {
        if (typeof fbq === 'function') {
            fbq('track', 'Contact', {
                content_category: 'Suporte / WhatsApp Widget',
                content_name: optionName || 'Widget WhatsApp Global',
                service: 'WhatsApp'
            });
        }
    }
</script>
