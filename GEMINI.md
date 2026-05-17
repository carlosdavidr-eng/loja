# 🛒 Loja - Documentação Técnica (Atualizada)

Este documento serve como a "Fonte da Verdade" para o projeto **Loja**, detalhando sua nova arquitetura nativa estruturada para alta performance, regras de negócio e stack tecnológica para orientação de desenvolvimento e manutenção.

---

## 🚀 1. Recursos Principais

- **E-commerce de Produtos:** Loja interativa em PHP com filtro de categorias dinâmico e integração total com banco de dados relacional.
- **Catálogo de Terapias:** Sistema para divulgação de serviços capilares ("Tratamentos") com CTA padronizado.
- **Páginas Legais (LGPD):** Políticas de Privacidade e Termos de Uso em arquitetura MVC para maior segurança jurídica.
- **Arquitetura Anti-Flicker:** Troca de tema (Dark/Light) fluida e global.
- **Responsividade Híbrida:** Design perfeitamente alinhado e adaptável sem "listras" ou "vazamentos" visuais (Blindagem de viewport).

---

## 🏛️ 2. Nova Arquitetura do Projeto (PHP 8)

O projeto migrou de sua base anterior (Node.js/Next.js) para uma estrutura clássica e robusta baseada em **PHP 8 + Arquitetura MVC Adaptada**, garantindo maior portabilidade, compatibilidade com servidores locais/XAMPP e segurança contra injeções diretas.

- **Modelos (`src/Models/`):** Arquivos que abstraem a regra de negócio (ex: `LegalModel.php`, `ProdutoModel.php`). Respondem pelas queries e dados.
- **Visões (`src/Views/`):** Fragmentos HTML/PHP que cuidam do aspecto "Premium Dark Emerald" sem envolver regras de banco.
- **Controladores (`src/Controllers/`):** Orquestradores que recebem o pedido (GET/POST), consultam o modelo e renderizam a view (`LegalController.php`, `ProdutoController.php`).
- **Pontos de Entrada (`raiz do projeto`):** Arquivos como `index.php`, `loja.php`, `termos.php` que instanciam ou invocam a estrutura base.

---

## 🛠️ 3. Tecnologia e Padrões de Código

| Tecnologia | Função na Nova Arquitetura |
| :--- | :--- |
| **PHP 8.x** | Core (Linguagem Principal e Roteamento MVC) |
| **Tailwind CSS v4** | Design System Nativo / Compilação de Utilitários |
| **Vanilla JS & jQuery 3.7** | Dinamismo do Frontend e Animações GSAP |
| **PDO (PHP Data Objects)** | Persistência ultra-segura para MySQL |
| **Lucide React/Nativo** | Conjunto de Ícones SVGs responsivos |

### 🛡️ Padrões de Segurança Ativos:
- **Blindagem XSS:** Utilização global da função sanitizadora `e()` (`htmlspecialchars`) antes de imprimir dados na tela.
- **SafeNav (Navegação Atômica):** Uso exclusivo de navegação bloqueada por CSRF (via POST silencioso ou `window.location`) em substituição às âncoras comuns que vazavam dados via `$_GET`.
- **Blindagem CSS (Overflow):** `overflow-x: hidden` travado nas tags raiz para barrar elementos efervescentes/vazados no Desktop e Mobile.

---

## 🎨 4. Design System (Luxe Emerald)

A estética refinada reflete o "Luxo e Saúde Capilar", agora estabilizado nos arquivos locais do projeto.

- **Paleta de Cores (Themes):**
  - O tema `Dark` (predominante) usa tons profundos de Esmeralda (`Emerald 950`, Cyan) criando profundidade.
- **Tipografia:**
  - `Playfair Display` (Itálicos de Negrito) para títulos expressivos.
  - `Outfit/Inter` para leitura longa e limpa.
- **[PADRÃO] Botões de Ação Global (CTAs):**
  - **Identidade Unificada:** A classe Mestre do projeto é a `.btn-studio-primary`.
  - **Formato:** Exclusivamente *Pill-Shaped* (`rounded-full`).
  - **Efeito:** Gradiente Esmeralda (Primary to Dark) com um *glow premium* na sombra em repouso e incremento de escala `1.02` no hover. Fontes minúsculas, em CAIXA ALTA, formato `font-black`. O Efeito background esverdeado em hover de ícones sem fundo foi BANIDO, preferindo brilhos externos discretos para manter a limpeza e transparência do layout.
- **Rodapé (Footer):**
  - Rigidez simétrica à esquerda em colunas.
  - Ícones circulares com vetores puros SVG (Telefone, Instagram).
  - Assinatura oficial cravada como: **"Desenvolvido por App Soft Brazil Ltda"**.

---

### Controle de Versão
*Última grande revisão e migração arquitetônica efetuada em: 09 de Abril de 2026*
