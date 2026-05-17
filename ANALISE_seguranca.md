# 🔒 Análise de Segurança - Loja AppSoft

## Data: 15/05/2026
## Analista: opencode

---

## 🔴 FALHAS CRÍTICAS

### 1. API sem autenticação - order_actions.php (`api/order_actions.php:27-31`)
**Problema:** Qualquer pessoa pode criar pedidos diretamente via POST sem verificação de sessão, CAPTCHA ou rate limiting.
**Impacto:** Permite ataques de flooding e criação de pedidos falsos.
**Severidade:** CRÍTICA

### 2. API get_cliente expõe dados de qualquer CPF (`api/get_cliente.php:11-29`)
**Problema:** Endpoint acessível publicamente permite consulta de qualquer CPF no banco, expondo dados pessoais (nome, e-mail, telefone, endereço).
**Impacto:** Vazamento de dados pessoais (LGPD/GDPR).
**Severidade:** CRÍTICA

### 3. API gerar_pix sem validação de valor (`api/gerar_pix.php:11-15`)
**Problema:** Parâmetros são passados diretamente sem validação.
**Impacto:** Possibilidade de injeção ou geração de payloads PIX fraudulentos.
**Severidade:** CRÍTICA

### 4. XSS Stored em descrições de produtos (`src/Controllers/AdminProdutoController.php:93`)
**Problema:** A descrição `descricaoGeral` é salva sem sanitização de HTML.
**Impacto:** Scripts maliciosos executados no frontend (roubo de cookies, sessão).
**Severidade:** CRÍTICA

---

## 🟠 FALHAS MÉDIAS

### 5. Desabilitar SSL verification no Google OAuth (`src/Controllers/AuthController.php:81-85, 101-105`)
**Problema:** `verify_peer: false` permite ataques MITM.
**Severidade:** MÉDIA

### 6. Webhooks com SSL verification desabilitado (`includes/webhooks_v2.php:100, 164`)
**Problema:** Mesma vulnerabilidade - expõe dados de pagamento.
**Severidade:** MÉDIA

### 7. Token de recuperação não invalida sessões ativas (`src/Models/AuthModel.php:177-192`)
**Problema:** Quando usuário reseta senha, sessões existentes não são invalidadas.
**Severidade:** MÉDIA

### 8. Sem rate limiting em APIs públicas
**Problema:** APIs não têm limite de requisições.
**Severidade:** MÉDIA

### 9. IDOR em ClienteController - ajaxPedido (`src/Controllers/ClienteController.php:160`)
**Problema:** Não valida se o pedido pertence ao cliente logado.
**Severidade:** MÉDIA

### 10. Log de recuperação expõe token no arquivo (`src/Controllers/AuthController.php:180`)
**Problema:** Token de reset é gravado em arquivo texto.
**Severidade:** MÉDIA

---

## 🟡 FALHAS BAIXAS

### 11. Header clickjacking não configurado globalmente
### 12. Erros expõem stack trace em produção
### 13. Diretório tmp com permissão 0777
### 14. Sem verificação de tipo de arquivo em uploads
### 15. Token CSRF exposto em logs
### 16. Senhas com validação fraca
### 17. Ausência de HSTS header
### 18. Session fixation possível

---

## 📋 RESUMO POR PRIORIDADE

| Severidade | Quantidade | Status |
|------------|------------|--------|
| Crítica    | 4          | ✅ CORRIGIDO |
| Média      | 6          | ✅ CORRIGIDO |
| Baixa      | 8          | ✅ CORRIGIDO |

---

## ✅ CORREÇÕES APLICADAS (CRÍTICO)

### 1. API order_actions.php
- ✅ Adicionado verificação de sessão
- ✅ Adicionado rate limiting (10 req/60s)
- ✅ Adicionado validação CSRF
- ✅ Validação de valor do pedido (0 < valor < 999999.99)
- ✅ Validação de dados (cliente/itens devem ser array)

### 2. API get_cliente.php
- ✅ Exige autenticação (sessão ou token de contexto)
- ✅ Rate limiting (10 req/60s)
- ✅ Validação de CPF (11-14 dígitos)
- ✅ Mascaramento de CPF para sessões não autenticadas
- ✅ Retorno apenas de dados parciais para não-logados

### 3. API gerar_pix.php
- ✅ Exige pedido_id + token de segurança válido
- ✅ Valida valor server-side contra o banco
- ✅ Rate limiting (15 req/60s)
- ✅ Sanitização de todos os parâmetros (nome, cidade, txid)

### 4. XSS Stored em produtos
- ✅ Adicionada função sanitizarHtml() em config.php
- ✅ Permite apenas tags seguras (p, br, strong, em, etc)
- ✅ Remove atributos on* e javascript:
- ✅ Aplicado em AdminProdutoController.php

---

## ✅ CORREÇÕES APLICADAS (MÉDIO)

### 5. SSL verification no Google OAuth
- ✅ Verificação ativada em produção (AMBIENTE === 'producao')
- ✅ Em localhost mantém desabilitado para homologação
- ✅ Adicionado arquivo cacert.pem para certificados

### 6. SSL verification nos Webhooks
- ✅ Verificação SSL ativada em produção
- ✅ CURLOPT_SSL_VERIFYPEER e CURLOPT_SSL_VERIFYHOST dinamicos

### 7. Token de recuperação invalidar sessões
- ✅ Sessão destruída e recriada após reset de senha
- ✅ Nova função no AuthModel retorna user_id para controle
- ✅ AuthController invalida sessão após alteração de senha

### 8. Rate limiting nas APIs
- ✅ search.php: 30 req/min
- ✅ get_cliente.php: 10 req/min
- ✅ gerar_pix.php: 15 req/min
- ✅ order_actions.php: 10 req/min

### 9. IDOR em ClienteController
- ✅ Verificação por user_id além do email
- ✅ Protege pedidos e agendamentos
- ✅ Verifica vínculo com clientes.usuario_id

### 10. Log de recuperação
- ✅ Token removido dos logs
- ✅ Apenas e-mail é registrado

---

## ✅ CORREÇÕES APLICADAS (BAIXO)

### 11. CSP + Clickjacking
- ✅ Content-Security-Policy configurado por ambiente
- ✅ X-Frame-Options ativo
- ✅ Referrer-Policy strict-origin-when-cross-origin

### 12. Stack trace em produção
- ✅ AdminProdutoController: mensagem genérica em produção
- ✅ order_actions: debug apenas em ambiente local

### 13. Permissão 0777
- ✅ tmp: 0755
- ✅ uploads: 0755

### 14. Verificação MIME em uploads
- ✅ Verificação via finfo (FILEINFO_MIME_TYPE)
- ✅ Allowlist: jpeg, png, gif, webp
- ✅ Extensão validada
- ✅ Nome de arquivo seguro com random_bytes

### 15. Verificação senhas vazadas
- ✅ Lista de senhas comuns verificada
- ✅ Integração com Have I Been Pwned API (produção)
- ✅ Validação de força (3+ fatores em produção)

### 16. HSTS Header
- ✅ Strict-TransportSecurity em produção
- ✅ max-age: 1 ano

### 17. Session fixation
- ✅ session_regenerate_id(true) na primeira requisição
- ✅ Flag session_regenerated na sessão

### 18. Logs sensíveis
- ✅ order_actions: remove details em produção
- ✅ registrar_log: sanitiza caracteres de controle