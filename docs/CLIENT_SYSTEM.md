# 👤 Área do Cliente: Loja

Este documento detalha o ecossistema do Painel Particular, onde o cliente gerencia sua jornada de saúde capilar.

---

## 🏛️ 1. Arquitetura do Painel (`painel-cliente.php`)

O Painel do Cliente utiliza uma abordagem de **UX Minimalista & Dinâmica**, focando em clareza e velocidade.

### 🛡️ Blindagem de Sincronização
Para garantir que o cliente veja todos os seus dados (mesmo se usou e-mails diferentes em compras passadas), o sistema utiliza uma busca ampliada:
- **Parâmetros**: E-mail da Sessão + E-mail do Perfil + CPF vinculado.
- **Efeito**: Unifica o histórico de agendamentos e pedidos de forma atômica.

---

## 🚀 2. Funções de Backend (Client Logic)

### 📊 Recuperação de Detalhes (AJAX)
- **`get_pedido`**: 
    - Recupera o cabeçalho do pedido e todos os itens vinculados.
    - Realiza um `LEFT JOIN` com a tabela de produtos para garantir que a imagem atual do produto seja exibida, mesmo se o pedido for antigo.
- **`get_agendamento`**:
    - Recupera detalhes do ritual (serviço), profissional alocado e status da reserva.

### 🔐 Segurança de Acesso
- **Session Guard**: Verificação obrigatória de `user_id`. Redirecionamento automático para `login.php` se a sessão expirar.
- **XSS Protection**: Uso estrito da função `e()` em todos os dados biográficos e históricos.

---

## ✨ 3. Funções Frontend (Client UI)

### 💎 Design Tokens (Diamond UX)
- **`Diamond Card`**: Card de destaque para o status de membresia "Elite Emerald", utilizando gradientes profundos e filtros de desfoque.
- **`Minimal Cards`**: Containers para listas de pedidos e agendamentos com efeitos de hover suaves (`cubic-bezier`).

### 📦 Dossiê Digital (Modals)
- **Modais Premium**: Utilizam `backdrop-filter: blur(20px)` para criar profundidade.
- **Carregamento Assíncrono**: Feedback visual de "Lendo rastro digital..." enquanto o AJAX processa os dados.
- **Moment.js**: Integração para formatação de datas e horários em tempo real no frontend.

### 📱 Responsividade Blindada
- **Grid de 1 Coluna**: No mobile, a barra lateral de perfil se move para o topo, e as listas de histórico ocupam 100% da largura.
- **Toque Otimizado**: Botões e itens de lista com áreas de clique expandidas e feedback visual imediato.

---

## 🛠️ Configurações Técnicas
- **Dependencies**: jQuery 3.7, Moment.js, Lucide Icons.
- **Styles**: Tokens CSS customizados no topo do arquivo para isolamento estético.
- **Logout**: Sistema de encerramento de sessão com limpeza de tokens.

---

**© 2026 Loja | Experiência do Cliente**
