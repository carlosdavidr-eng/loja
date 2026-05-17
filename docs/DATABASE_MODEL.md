# 🗄️ Modelo de Dados: Loja

Este documento descreve o esquema do banco de dados `loja_db`, as relações entre tabelas e as regras de persistência.

---

## 🏛️ 1. Esquema de Tabelas Ativo

### 👥 Usuários e Acesso
- **`usuarios`**: Tabela mestre de credenciais (GoogleId, Senha, Nível).
- **`clientes`**: Dados biográficos e fiscais vinculados ao `usuario_id` ou CPF.
- **`papeis` / `permissoes`**: Estrutura RBAC para controle fino de funcionalidades.

### 🛒 E-commerce
- **`produtos`**: Atributos técnicos, preços (atual/antigo) e metadados de SEO.
- **`categorias`**: Organização lógica do catálogo.
- **`pedidos`**: Cabeçalho de transação (Token, Status, Totais).
- **`itens_pedido`**: Detalhamento N:1 com a tabela de pedidos.

### 📅 Clínico e Agendamento
- **`tratamentos`**: Serviços oferecidos com preços e descrições.
- **`profissionais`**: Especialistas vinculados à tabela de clientes (Self-referencing for staff).
- **`agendamentos`**: Reservas com `token_seguro` para visualização externa.
- **`profissional_tratamento`**: Relação N:N (Quais especialistas fazem quais serviços).

---

## 🛡️ 2. Regras de Integridade (Constraints)

- **`pedidos.cliente_cpf`**: Chave Estrangeira ligada a `clientes.cpf` com `ON DELETE CASCADE`.
- **`agendamentos.id_cliente`**: Vinculado a `clientes.id` para histórico de paciente.
- **`produtos.id_categoria`**: Vinculado a `categorias.id` com `SET NULL` para evitar perda de dados em deleções de categoria.

---

## ⚠️ 3. Tabelas de Transição/Legado
As tabelas abaixo **não devem ser utilizadas** e serão removidas em versões futuras:
- `products`, `categories`, `users`, `reservations`.

---

## 🚀 4. Performance e Otimização
- **Motores**: Todas as tabelas operam em `InnoDB`.
- **Collation**: `utf8mb4_general_ci` (Suporte total a Emojis e caracteres especiais).
- **Indexes**: Índices compostos em `pedidos(status, criado_em)` e `agendamentos(data, hora)` para acelerar o dashboard.

---

**© 2026 Loja | Engenharia de Dados**
