# 🛒 Loja - E-commerce Premium

[![Versão](https://img.shields.io/badge/versão-2.0.0--stable-10b981?style=for-the-badge)](https://github.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3-777bb4?style=for-the-badge&logo=php)](https://www.php.net/)
[![Tailwind](https://img.shields.io/badge/Tailwind-v4-38bdf8?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com/)
[![License](https://img.shields.io/badge/License-Proprietário-red?style=for-the-badge)](LICENSE)

O **Loja** é uma plataforma de e-commerce e catálogo de serviços de alto padrão, desenvolvida do zero para oferecer uma experiência **imersiva, segura e veloz**. Unindo a robustez do PHP 8.3 a uma arquitetura MVC madura e interfaces dinâmicas.

---

## 🏛️ Arquitetura MVC (Model-View-Controller)

O projeto foi estruturado em um padrão **MVC Nativo em PHP 8.3**, garantindo escalabilidade, fácil manutenção e separação total de responsabilidades (Clean Code).

- **Models (`src/Models/`)**: Abstração da regra de negócio e comunicação com o banco de dados via `PDO Strict`, garantindo consistência.
- **Views (`src/Views/`)**: Camada de apresentação isolada, renderizando o design system "Luxe Emerald" sem misturar lógica de aplicação.
- **Controllers (`src/Controllers/`)**: Orquestradores que recebem requisições (GET/POST), validam autoridades e interagem com os Models antes de renderizar as Views.

---

## 🛡️ Segurança de Nível Bancário

A segurança é o pilar principal desta plataforma. Diversas camadas de proteção foram implementadas para garantir a integridade dos dados e das transações:

- **SafeNav (Navegação Atômica)**: Sistema de navegação via requisições `POST` ocultas, prevenindo manipulação de IDs sensíveis na URL (proteção contra IDOR).
- **Blindagem Anti-XSS Global**: Utilização do helper de sanitização `e()` (baseado em `htmlspecialchars`) em todas as saídas de dados nas Views.
- **Prevenção contra SQL Injection**: Uso exclusivo de *Prepared Statements* (PDO) em 100% das queries do sistema.
- **Proteção CSRF**: Tokens dinâmicos gerados por sessão e exigidos em todas as submissões de formulários e requisições sensíveis.
- **Autenticação e Sessão**: Controle de acesso por níveis (ACL), cookies de sessão endurecidos (`HttpOnly`, `Secure`, `SameSite=Lax`), e Bridge Routes protegendo os endpoints administrativos.

---

## 🚀 Funcionalidades Principais

- 🛍️ **E-commerce Completo**: Carrinho de compras persistente, checkout seguro e integração fluida.
- 📅 **Agendamento Inteligente**: Motor de reservas para tratamentos e serviços com gestão de conflitos de horário.
- 🌗 **Design Híbrido Anti-Flicker**: Troca de tema fluida com preservação de estado e sem transições bruscas.
- 📊 **Dashboard Administrativo**: Painel de controle completo para gestão de pedidos, clientes, produtos e serviços.

---

## 🛠️ Stack Tecnológica

| Camada | Tecnologia Principal |
| :--- | :--- |
| **Linguagem Base** | PHP 8.3 |
| **Arquitetura** | Padrão MVC Customizado |
| **Estilização** | Tailwind CSS v4 |
| **Banco de Dados** | MySQL 8.0 (Persistência PDO) |
| **Frontend Dinâmico**| Vanilla JS, jQuery 3.7 & GSAP |
| **Ícones** | Lucide Icons (SVG) |

---

## 📁 Estrutura de Diretórios

```text
loja/
├── admin/               # Rotas e painel administrativo (Bridge Pattern)
├── api/                 # Endpoints para requisições assíncronas (AJAX/Webhooks)
├── docs/                # Documentação técnica e arquitetural completa
├── public/              # Assets estáticos (CSS, JS, Imagens, Uploads)
├── src/                 # Core da Arquitetura MVC
│   ├── Controllers/     # Controladores da aplicação
│   ├── Models/          # Entidades e persistência de dados
│   ├── Views/           # Templates visuais sanitizados
│   └── Lib/             # Bibliotecas, Helpers e Classes Core (Email, etc)
├── includes/            # Configurações globais e conectores de Banco de Dados
└── index.php            # Ponto de entrada (Front Controller parcial)
```

---

## 🔧 Como Rodar o Projeto (Ambiente Local)

O sistema foi otimizado para rodar de forma nativa em ambientes locais como XAMPP/WAMP.

1. **Clone o repositório:**
   Coloque os arquivos dentro da pasta `htdocs` do seu XAMPP (ex: `C:\xampp\htdocs\loja`).
2. **Banco de Dados:**
   - Crie um banco de dados chamado `loja_db` no seu MySQL (via phpMyAdmin).
   - Importe o arquivo SQL mais recente da pasta `backups/` ou rode o script de instalação se disponível.
3. **Configuração de Variáveis:**
   - Copie o `.env.example` para `.env` e ajuste as credenciais do banco (usuário padrão do XAMPP: `root`, sem senha).
4. **Acesso:**
   - Acesse no navegador: `http://localhost/loja/`

---

## 📚 Documentação Adicional

Consulte a pasta `docs/` para se aprofundar nos detalhes do sistema:
- [Arquitetura Técnica](docs/ARCHITECTURE.md)
- [Manifesto de Conhecimento](docs/SKILLS_MANIFEST.md)
- [Sistema Administrativo](docs/ADMIN_SYSTEM.md)
- [Modelo de Dados](docs/DATABASE_MODEL.md)

---

**© 2026 Loja**. Todos os direitos reservados.
*Desenvolvido com foco em alta performance e segurança.*
