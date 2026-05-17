# 🧩 Catálogo de Funções: Loja

Mapeamento completo das funcionalidades backend e frontend do sistema.

---

## 🏗️ 1. Funções de Backend (PHP)

### 🔐 Autenticação & ACL
- **`AuthController::login()`**: Autenticação com proteção contra Brute Force.
- **`AuthController::googleLogin()`**: Fluxo de OAuth 2.0.
- **`AdminUserController::checkAccess()`**: Validador de nível de acesso (RBAC).

### 🛒 E-commerce & Vendas
- **`CheckoutController::gerarPix()`**: Integração com API de pagamentos e exibição de QR Code.
- **`ProdutoController::exibir()`**: Processamento de detalhes de produto via SafeNav.
- **`AdminPedidoController::atualizarStatus()`**: Workflow de entrega (Pendente -> Pago -> Enviado).

### 📅 Gestão Clínica
- **`AdminAgendamentoController::confirmar()`**: Disparo de confirmação e sincronização de agenda.
- **`BookingEngine::isFeriado()`**: Lógica de feriados nacionais e domingos.

---

## 🎨 2. Funções de Frontend (JavaScript)

### 🛡️ Segurança de Interface
- **`verProduto(id)`**: Navegação blindada via SafeNav.
- **`validarCsrf()`**: Helper de interceptação de formulários.

### 🛍️ Carrinho & UX
- **`adicionarAoCarrinho()`**: Motor de persistência `localStorage`.
- **`updateCartBadge()`**: Sincronização UI em tempo real.
- **`togglePrivacyMode()`**: Modo silencioso (blur) para área administrativa.

### ✨ Animações & Estética
- **`gsap.reveal()`**: Revelação de elementos ao scroll.
- **`applyTheme()`**: Gestão de temas persistentes.

---

## 📱 3. Responsividade Híbrida & Mobile-First

O sistema utiliza técnicas de **Blindagem de Viewport** para garantir uma experiência premium em qualquer dispositivo.

### 🛡️ Blindagem de Viewport
- **`.overflow-x-hidden`**: Aplicado globalmente para evitar "listras brancas" ou vazamento horizontal.
- **`Mobile-First Grid`**: Uso de classes Tailwind (`grid-cols-1 md:grid-cols-2`) que priorizam o layout vertical.

### 🔘 Componentes Responsivos
- **`mobile-menu-btn`**: Acionador do Drawer lateral com efeito de blur (`backdrop-blur`).
- **`floating-cart-bar`**: Barra de checkout flutuante que surge apenas em dispositivos móveis quando há itens na sacola.
- **`chart-scroll-wrapper`**: Wrapper que permite scroll horizontal suave em gráficos complexos no mobile, impedindo o "esmagamento" dos dados.
- **`Auto-Switch Calendar`**: A agenda administrativa alterna automaticamente para "Visão Diária" em telas menores para facilitar a leitura.

---

## 📈 3. Rastreamento e Marketing
- **`trackWhatsAppEvent()`**: Evento `Contact` no Meta Pixel.
- **`fbq('track', 'Purchase')`**: Evento de conversão no checkout.

---

**© 2026 Loja | Referência Funcional**
