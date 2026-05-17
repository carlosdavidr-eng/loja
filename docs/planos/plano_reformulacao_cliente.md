# Plano de Transformação: Área do Cliente & Loja (Clone Aqui Tem Caneca)

Este plano visa reestruturar a experiência do cliente no projeto **Loja**, inspirando-se no layout e na paleta de cores do site `aquitemcaneca.com.br`, enquanto mantém a robustez técnica definida no `GEMINI.md`.

## User Review Required

> [!IMPORTANT]
> A transformação envolverá a migração da lógica do `painel-cliente.php` para um novo `ClienteController` e múltiplas views, seguindo o padrão MVC.
> O design de login passará de um card centralizado para uma estrutura de duas colunas (Login e Cadastro).

## Skills Técnicas Aplicadas

Este projeto utilizará o ecossistema de inteligência e segurança nativo:

1.  **Skill de Autenticação e Membresia**: Implementação do fluxo de login e cadastro em duas colunas.
2.  **Skill de Arquitetura e Segurança (MVC)**: Migração para o controlador dedicado (`ClienteController`).
3.  **Skill de Checkout e Fluxo de Vendas**: Exibição detalhada do histórico de compras e status.
4.  **Senior Security Auditor & Pentester**: Auditoria de rotas para prevenir vulnerabilidades de IDOR e XSS.
5.  **Skill de Modelagem e Persistência de Dados**: Otimização de queries PDO para perfil e endereços.
6.  **SEO e Otimização Local**: Meta Tags específicas para as páginas do cliente (Barra do Garças - MT).
7.  **Skill de Dashboard Administrativo**: Padrões de UI/UX modernos (Sidebar, Badges de Status).

## 🎨 Sistema de Cores (Benchmark: Aqui Tem Caneca)

- **Cor de Marca Primária**: `#6B4F3B` (Marrom Cacau)
- **Botões de Ação (CTAs)**: `#7D3C3C` (Terracota/Vinho)
- **Barra Superior**: `#333333` (Grafite Escuro)
- **Fundo Principal**: `#F9F9F9` (Off-white)
- **Destaques/Cards**: `#F4F1EA` (Creme/Bege)

## Referências Visuais (Benchmarking)

### Desktop
- [Hero e Navegação](file:///C:/Users/JK/.gemini/antigravity/brain/b877a39e-24f2-4a2e-b902-7cbc7fff9830/hero_section_1778678866773.png)
- [Categorias e Vitrine](file:///C:/Users/JK/.gemini/antigravity/brain/b877a39e-24f2-4a2e-b902-7cbc7fff9830/categories_and_top_products_1778678888042.png)
- [Catálogo (Filtros)](file:///C:/Users/JK/.gemini/antigravity/brain/b877a39e-24f2-4a2e-b902-7cbc7fff9830/catalog_desktop_top_1778679544327.png)
- [Rodapé Institucional](file:///C:/Users/JK/.gemini/antigravity/brain/b877a39e-24f2-4a2e-b902-7cbc7fff9830/footer_section_1778679020155.png)

### Mobile
- [Header e Hero](file:///C:/Users/JK/.gemini/antigravity/brain/b877a39e-24f2-4a2e-b902-7cbc7fff9830/mobile_header_hero_1778679207098.png)
- [Grade de Produtos](file:///C:/Users/JK/.gemini/antigravity/brain/b877a39e-24f2-4a2e-b902-7cbc7fff9830/mobile_product_grid_1778679215203.png)
- [Rodapé Colapsável](file:///C:/Users/JK/.gemini/antigravity/brain/b877a39e-24f2-4a2e-b902-7cbc7fff9830/mobile_footer_1778679225391.png)

## Proposta de Mudanças

### 1. Autenticação (Login & Cadastro)

#### [MODIFY] [login_view.php](file:///c:/xampp/htdocs/loja/src/Views/login_view.php)
- Alterar o layout para duas colunas (Login e Cadastro).
- Integrar a paleta de cores benchmark.

#### [NEW] [cadastro_view.php](file:///c:/xampp/htdocs/loja/src/Views/cadastro_view.php)
- Criar formulário completo conforme o site alvo (Nome, E-mail, Senha, CPF, Telefone).

### 2. Painel do Cliente (Dashboard Sidebar)

#### [MODIFY] [painel-cliente.php](file:///c:/xampp/htdocs/loja/painel-cliente.php)
- Redirecionar para o `ClienteController`.

#### [NEW] [ClienteController.php](file:///c:/xampp/htdocs/loja/src/Controllers/ClienteController.php)
- Rotas para: `index`, `pedidos`, `perfil`, `enderecos`.

#### [NEW] [dashboard_layout.php](file:///c:/xampp/htdocs/loja/src/Views/cliente/dashboard_layout.php)
- Sidebar fixa com links de navegação.

### 3. Loja (Catálogo & Filtros)

#### [MODIFY] [loja.php](file:///c:/xampp/htdocs/loja/loja.php)
- Implementar Sidebar de Filtros (Categorias e Preço).
- Cards de produto com selos e botões Luxe.

### 4. Rodapé Global

#### [MODIFY] [footer.php](file:///c:/xampp/htdocs/loja/includes/footer.php)
- Estrutura de 4 colunas (Institucional, Conta, Atendimento, Selos).
- Acordeão mobile para responsividade.

## Plano de Verificação

### Testes Manuais
- Validar login/cadastro.
- Testar navegação na sidebar do cliente.
- Verificar filtros na loja.
- Testar responsividade mobile.
