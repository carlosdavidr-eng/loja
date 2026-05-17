# 🕹️ Sistema Administrativo: Loja

Este documento detalha o funcionamento técnico e operacional do Painel Administrativo de Elite do Loja.

---

## 🏛️ 1. Arquitetura Administrativa

O Admin opera sob o padrão **Hybrid-MVC with Bridge Routes**, garantindo isolamento total entre a interface do usuário e a lógica de persistência.

### 🌉 O Padrão Bridge Route
As chamadas AJAX (ex: carregar KPIs) não acessam os modelos diretamente. Elas passam por um arquivo ponte em `admin/controllers/DashboardController.php`, que:
1.  Inicia a sessão e valida o `user_level`.
2.  Instancia o `AdminDashboardModel` via Injeção de Dependência.
3.  Executa a ação e retorna um `JSON` sanitizado.

---

## 🚀 2. Funções Backend (Admin Engine)

### 📊 Dashboard & Analytics (`AdminDashboardController`)
- **`carregarEstatisticasAjax()`**: 
    - **Processamento**: Calcula a variação percentual entre o período atual e o anterior de mesma duração.
    - **Faturamento**: Agrega valores de `pedidos` ignorando os cancelados.
    - **Gráficos**: Gera arrays de `labels` e `datasets` compatíveis com Chart.js.

### 📅 Gestão de Agenda (`AdminAgendamentoController`)
- **Grade Master**: Visualização em formato de grade (Google Style) com detecção de conflitos.
- **Status Workflow**: `Pendente` -> `Confirmado` -> `Concluído` / `Cancelado`.
- **Bloqueio Dinâmico**: Permite fechar horários específicos manualmente.

### 📦 Gestão de Catálogo (`AdminProdutoController`)
- **Sync de Imagens**: Processamento de upload com redimensionamento e armazenamento em `public/uploads/`.
- **Ficha Técnica**: Edição de campos avançados (Modos de Uso, Composição, Ficha Técnica).

---

## ✨ 3. Funções Frontend (Admin UI)

O Painel utiliza uma interface de alto desempenho baseada em **Glassmorphism** e **GSAP**.

### 🛡️ Privacy Mode (`togglePrivacyMode`)
- **Atalho**: `Ctrl + P`.
- **Lógica**: Aplica a classe CSS `.privacy-mode` no `body`.
- **Efeito**: Aplica `filter: blur(15px)` em elementos críticos (Faturamento, Totais) para proteção de dados em ambientes públicos.
- **Persistência**: O estado é salvo no `localStorage` para manter a preferência do usuário.

### 📈 Suíte de Gráficos (Chart.js)
- **Modos de Visualização**: Alternância dinâmica entre "Diário" (últimos 30 dias) e "Mensal" (último ano).
- **Interatividade**: Tooltips customizados com cores do tema Studio (Emerald/Cyan).

### ⚡ Ações Rápidas (Efficiency Bar)
- Atalhos em `Staggered Animation` (GSAP) para alta performance operacional.
- **Responsividade**: Grid dinâmico que se adapta de 4 colunas (Desktop) para 1 coluna (Mobile) sem perda de contexto.

### 📱 Otimização Mobile (Admin)
- **`chart-scroll-wrapper`**: Garante que os gráficos de faturamento sejam legíveis em telas pequenas via scroll horizontal controlado.
- **Sidebar Drawer**: No mobile, a sidebar é oculta e acionada por um gesto de `tap` para maximizar a área de trabalho.
- **Responsive Tables**: Tabelas de pedidos utilizam `overflow-x: auto` com indicadores visuais de "mais dados".

### 🕒 Real-Time Feedback
- **Digital Clock**: Relógio de alta precisão no cabeçalho.
- **Dynamic Greeting**: Saudação contextual (Bom Dia/Tarde/Noite) com ícones Lucide dinâmicos.

---

## 🛠️ Configurações Técnicas
- **Autenticação**: Gerida pelo `admin/auth_admin.php`.
- **Estilos**: Baseados no `public/css/dashboard-tailwind.css` e `themes.css`.
- **Animações**: Orquestradas via `gsap.timeline()` no `$(document).ready()`.

---

**© 2026 Loja | Documentação Administrativa**
