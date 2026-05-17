<!-- Rodapé Athos Artes -->
<footer class="bg-main border-t border-main pt-32 pb-16 px-6 md:px-12">
    <div class="max-w-[1440px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 mb-24">
            <!-- Branding -->
            <div class="reveal">
                <a href="<?php echo BASE_URL; ?>" class="flex items-center mb-10 group">
                    <img src="<?php echo BASE_URL; ?>public/logo-athos-artes.svg" alt="Athos Artes" class="h-16 w-auto object-contain">
                </a>
                <p class="text-subtle text-sm leading-relaxed mb-10 max-w-xs">
                    Presentes personalizados criativos. Canecas, quadros, garrafas térmicas e lembranças especiais para transformar momentos em memórias.
                </p>
                <div class="flex gap-4">
                    <a href="https://www.instagram.com/aquitemcaneca" target="_blank" class="w-10 h-10 rounded-xl bg-subtle border border-main flex items-center justify-center text-main hover:bg-brand-primary hover:text-white transition-all" title="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                    </a>
                </div>
            </div>

            <!-- Links 1 -->
            <div class="reveal delay-150">
                <h4 class="text-[10px] font-black uppercase tracking-[0.5em] text-muted mb-6 flex items-center cursor-pointer md:cursor-default">Explorar</h4>
                <ul class="flex flex-col gap-5">
                    <li><a href="loja.php" class="text-sm font-bold text-main hover:text-brand transition-colors">Catálogo</a></li>
                    <li><a href="wishlist.php" class="text-sm font-bold text-main hover:text-brand transition-colors">Lista de Desejos</a></li>
                    <li><a href="index.php#sobre" class="text-sm font-bold text-main hover:text-brand transition-colors">Sobre Nós</a></li>
                    <li><a href="https://wa.me/5521966539999" class="text-sm font-bold text-main hover:text-brand transition-colors">Contato</a></li>
                </ul>
            </div>

            <!-- Links 2 -->
            <div class="reveal delay-300">
                <h4 class="text-[10px] font-black uppercase tracking-[0.5em] text-muted mb-6 flex items-center cursor-pointer md:cursor-default">Atendimento</h4>
                <ul class="flex flex-col gap-5">
                    <li><a href="<?php echo (!isset($_SESSION['user_id']) ? 'login.php' : 'cliente.php'); ?>" class="text-sm font-bold text-main hover:text-brand transition-colors">Minha Conta</a></li>
                    <li><a href="politica-privacidade.php" class="text-sm font-bold text-main hover:text-brand transition-colors">Privacidade</a></li>
                    <li><a href="termos.php" class="text-sm font-bold text-main hover:text-brand transition-colors">Termos de Uso</a></li>
                </ul>
            </div>

            <!-- Contato -->
            <div class="reveal delay-450">
                <h4 class="text-[10px] font-black uppercase tracking-[0.5em] text-muted mb-6 flex items-center cursor-pointer md:cursor-default">Contato</h4>
                <div class="text-xs text-subtle leading-loose space-y-3">
                    <p class="text-sm font-bold text-main mb-2">Rio de Janeiro - RJ</p>
                    
                    <div class="pt-2 flex flex-col gap-2">
                        <a href="https://wa.me/5521966539999" target="_blank" onclick="trackWhatsAppEvent()" class="flex items-center gap-4 hover:translate-x-1 transition-all duration-300 group">
                            <div class="w-10 h-10 rounded-full bg-brand-primary/5 border border-brand-primary/10 flex items-center justify-center text-brand-primary group-hover:border-brand-primary transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </div>
                            <span class="font-bold text-main tracking-tight text-sm">(21) 96653-9999</span>
                        </a>

                        <a href="https://www.instagram.com/aquitemcaneca" target="_blank" class="flex items-center gap-4 hover:translate-x-1 transition-all duration-300 group">
                            <div class="w-10 h-10 rounded-full bg-brand-primary/5 border border-brand-primary/10 flex items-center justify-center text-brand-primary group-hover:border-brand-primary transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                            </div>
                            <span class="font-bold text-main tracking-tight text-sm">@aquitemcaneca</span>
                        </a>

                        <a href="mailto:meupedido@aquitemcaneca.com" class="flex items-center gap-4 hover:translate-x-1 transition-all duration-300 group">
                            <div class="w-10 h-10 rounded-full bg-brand-primary/5 border border-brand-primary/10 flex items-center justify-center text-brand-primary group-hover:border-brand-primary transition-all duration-300">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <span class="font-bold text-main tracking-tight text-xs break-all">meupedido@aquitemcaneca.com</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-12 border-t border-main flex flex-col md:flex-row justify-between items-center gap-8">
            <p class="text-[10px] font-black uppercase tracking-widest text-muted">&copy; <?php echo date('Y'); ?> Athos Artes. Todos os direitos reservados.</p>
            <p class="text-[10px] font-black uppercase tracking-widest text-muted">CNPJ: 11.111.111/1111-11</p>
        </div>
    </div>

    <!-- 🌿 WhatsApp Premium Widget Component -->
    <?php include_once __DIR__ . '/whatsapp-widget.php'; ?>
</footer>

<script>
    // Meta Pixel: Contact (WhatsApp - Enriched)
    function trackWhatsAppEvent() {
        if (typeof fbq === 'function') {
            fbq('track', 'Contact', {
                content_category: 'Suporte / Vendas',
                content_name: 'Link WhatsApp Global',
                service: 'WhatsApp'
            });
        }
    }

    // Gerenciador de Ícones Extra (Para injeções dinâmicas de jQuery)
    function refreshIcons() {
        lucide.createIcons();
    }
    
    $(document).ready(function() {
        console.log("Copos Personalizados - Engine PHP Ativa");
        lucide.createIcons(); // Garante o carregamento de todos os ícones

        // --- LÓGICA DE ACORDEÃO NO RODAPÉ (MOBILE) ---
        if ($(window).width() < 768) {
            $('footer h4').on('click', function() {
                $(this).toggleClass('active');
                $(this).next('ul, div, p').slideToggle(300);
                $(this).find('i').toggleClass('rotate-180');
            });
            // Ocultar inicialmente no mobile
            $('footer h4').next('ul, div, p').hide();
            // Adicionar ícone de seta
            $('footer h4').append('<i data-lucide="chevron-down" class="w-4 h-4 ml-auto transition-transform duration-300"></i>');
            lucide.createIcons();
        }
        
        // --- ANIMAÇÕES GSAP PREMIUM ---
        gsap.registerPlugin(ScrollTrigger);

        // Revelação Suave de Elementos
        gsap.utils.toArray('.reveal').forEach((el, i) => {
            gsap.to(el, {
                scrollTrigger: {
                    trigger: el,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                opacity: 1,
                y: 0,
                duration: 1.2,
                ease: "power4.out",
                delay: i * 0.1,
                onComplete: () => {
                    if (typeof lucide !== 'undefined') lucide.createIcons();
                }
            });
        });

        // Efeito de Mouse Glow nos Botões
        $('.btn-premium').on('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            $(this).css('--x', `${x}px`);
            $(this).css('--y', `${y}px`);
        });

        // 3D Tilt Effect nos Cards
        $('.product-card, .reveal > div').on('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / 20;
            const rotateY = (centerX - x) / 20;

            gsap.to(this, {
                rotateX: rotateX,
                rotateY: rotateY,
                scale: 1.02,
                duration: 0.5,
                ease: "power2.out",
                transformPerspective: 1000
            });
        }).on('mouseleave', function() {
            gsap.to(this, {
                rotateX: 0,
                rotateY: 0,
                scale: 1,
                duration: 0.5,
                ease: "power2.out"
            });
        });
    });

    /**
     * Skill: Navegação via POST (Loja Skill - Vanilla Edition)
     * Envia o usuário para a página do produto usando JavaScript Puro (Blindagem contra erros de jQuery).
     */
    function verProduto(id) {
        if (!id) {
            console.error("❌ Erro: ID do produto não definido.");
            return;
        }

        console.log("🚀 [SafeNav] Iniciando navegação atômica para ID:", id);
        
        // Uso de Vanilla JS para evitar conflitos com extensões que quebram o jQuery
        var form = document.getElementById('form-global-navigation');
        var input = document.getElementById('nav-global-id');
        
        if (form && input) {
            input.value = id;
            console.log("✅ [SafeNav] Formulário preparado. Submetendo...");
            form.submit();
        } else {
            console.error("❌ Erro Crítico: Elementos de navegação global não encontrados no DOM.");
            // Fallback de emergência (opcional, mas mantemos o fluxo blindado)
            window.location.href = 'loja.php';
        }
    }

    /**
     * Envia dados genéricos via POST para uma URL específica (Vanilla Edition).
     */
    function navigateToPost(url, data) {
        if (!url) return;

        var form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        // Injeta Token CSRF
        var csrfToken = '<?php echo $_SESSION['token_csrf'] ?? ''; ?>';
        if (csrfToken) {
            var csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'token_csrf';
            csrfInput.value = csrfToken;
            form.appendChild(csrfInput);
        }

        // Injeta Dados
        for (var key in data) {
            if (data.hasOwnProperty(key)) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = data[key];
                form.appendChild(input);
            }
        }

        document.body.appendChild(form);
        form.submit();
    }
</script>

<!-- Formulário Global de Navegação POST (Arquitetura de Blindagem MVC) -->
<form id="form-global-navigation" action="<?php echo BASE_URL; ?>produto.php" method="POST" style="display:none;">
    <input type="hidden" name="id" id="nav-global-id">
    <input type="hidden" name="token_csrf" value="<?php echo $_SESSION['token_csrf'] ?? ''; ?>">
</form>

</body>
</html>
