# 🤝 Guia de Contribuição: Padrão Loja

Bem-vindo ao desenvolvimento do ecossistema Loja. Para manter a excelência técnica e visual, siga rigorosamente estes padrões.

## 🏛️ Padrões de Codificação (PHP)
- **Strict Types**: Sempre use `declare(strict_types=1);`.
- **Indentação**: 4 espaços (PSR-12 adaptada).
- **Naming**: 
    - Classes: `PascalCase` (`AdminProdutoController`).
    - Métodos/Variáveis: `camelCase` (`obterEstatisticas`).
    - Banco de Dados: `snake_case` (`id_categoria`).

## 🎨 Padrões de Estética (CSS/JS)
- **CSS**: Use variáveis do `themes.css`. Nunca hardcode cores hexadecimais.
- **JS**: Prefira Vanilla JS ou jQuery para manipulação simples. Use GSAP para animações.
- **Iconografia**: Sempre use `lucide.createIcons()` após inserir elementos dinâmicos.

## 🛡️ Checklist de Commit
- [ ] O código foi sanitizado com `e()`?
- [ ] A navegação sensível usa SafeNav?
- [ ] O formulário possui o `token_csrf`?
- [ ] A responsividade mobile foi validada em 360px e 414px?

## 📂 Submissão
Crie uma branch descritiva (`feat/novo-servico`, `fix/erro-checkout`) e aguarde a revisão da arquitetura baseada no **Manifesto de Skills**.
