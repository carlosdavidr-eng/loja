# 🏗️ Arquitetura Técnica: Loja

Este documento detalha as decisões de engenharia e os fluxos de dados da plataforma v2.0.

---

## 1. O Padrão MVC de Performance

O sistema utiliza um **MVC (Model-View-Controller) Nativo** em PHP 8.3, otimizado para carregamento ultra-rápido e baixo consumo de memória no servidor.

- **Models**: Abstração total do banco de dados usando `PDO`.
- **Views**: Templates PHP limpos com separação de fragmentos (`partials/header.php`, `partials/footer.php`).
- **Controllers**: Orquestração de entrada, validação de regras de negócio e controle de fluxo.

---

## 2. Fluxos de Dados e Navegação

### 🔐 SafeNav Protocol
Implementamos um sistema de navegação atômica para proteger recursos sensíveis.
- O ID do recurso é enviado via `POST` através de um formulário global oculto.
- Previne manipulação de URL e injeção de parâmetros via `GET`.

### 🌉 Bridge Route (AJAX Security)
As rotas administrativas de backend são protegidas por arquivos de ponte.
- Localização: `admin/controllers/*.php`.
- Função: Validar a autoridade do usuário antes de expor os métodos do Controller real.

---

## 3. Estratégias de Segurança

- **Blindagem XSS**: Saída de dados sempre envolvida pelo helper `e()`.
- **CSRF Protection**: Tokens gerados por sessão e validados em todas as submissões `POST`.
- **Session Hardening**: Cookies configurados com `HttpOnly`, `Secure` e `SameSite=Lax`.

---

## 🎨 4. Design System (Dojo Aesthetic)

- **Engine**: Tailwind CSS v4 para utilitários e CSS Puro para tokens de tema.
- **Animações**: GSAP (GreenSock) para micro-interações de elite.
- **Responsividade**: Blindagem de viewport baseada em media queries estritas para evitar "leak" horizontal no mobile.

---

**© 2026 Loja | Engenharia de Software**
