# Plano: Clone dos Dados do Site Aqui Tem Caneca

## Objetivo
Replicar a estrutura de categorias, banners e conteúdo do site https://www.aquitemcaneca.com.br/ para o projeto loja, reutilizando a infraestrutura admin já existente.

---

## 1. ANÁLISE DO SITE REFERÊNCIA

### Estrutura de Categorias (Menu Hierárquico)
```
- Dia das Mães
- Por momento
  - Amizade
  - Aniversário
  - Anúncio Gravidez
  - Batizado (Azulejo, Canecas, Garrafas, Kits Padrinhos, Xícaras)
  - Casamento
  - Para casal (Namorados)
  - Para família (Para a mãe, Para o pai, Para os avós)
  - Para quem é fã
  - Para quem tem fé
  - Páscoa
  - Professores
- Quadros
  - Quadro de mesa (Meu pet: Cachorro, Gato)
  - Nascimento & Maternidade
  - Quadro com foto
  - Significado
- Canecas e xícaras
  - Amizade, Aniversário, Anúncio de gravidez
  - Canecas páscoa, professores, casamento
  - Coleções (Arte rostinhos, Caneca cristã, Coleção Mundi)
  - Filmes e séries, Padrinhos de batismo
  - Para casal, mãe, papai, avós
- Copos e garrafas
  - Linha kids
  - Não térmicos (itens de vidro)
  - Térmicos (gravação a laser, Copo saratoga, tampa bambu, 1.2L-1.5L, 500mL, 700mL-800mL)
- Azulejo (Casal, com foto, nascimento, padrinhos, para mães, diversos)
- Moleskines e cadernetas
- Kits para encantar
- Coleções (Arte rostinhos, Coleção Mundi)
- Adicionais (Itens em bambu)
```

### Banners do Site Referência
| Posição | Título | Link |
|---------|--------|------|
| Hero 1 | Copo Térmico | /copos-e-garrafas-personalizadas |
| Hero 2 | Batizado | /presentes-de-batismo |
| Hero 3 | Pedido Corporativo | - |

### Vitrines do Site Referência
| Seção | Imagem | Link |
|-------|--------|------|
| Casamento | 3-tzc4a1n0vq.png | /presentes-de-casamento |
| Batizado | 4-w99dj271m7.png | /presentes-de-batismo |
| Garrafas | 9-qondku9k81.png | /copos-e-garrafas-personalizadas |
| Para as Mães | 7-xgh47p8e7j.png | /para-a-mae |
| Linha Kids | banner-de-categoria... | /linha-kids-22931377 |
| Dia dos Pais | banner-de-categoria... | /para-o-pai |
| Para o Amor | 1-vor6ilg9hf.png | /namorados |

---

## 2. INFRAESTRUTURA JÁ EXISTENTE

### ✅ Área Administrativa Completa

#### Categorias
| Arquivo | Tipo |
|---------|------|
| `src/Models/AdminCategoriaModel.php` | Model |
| `src/Controllers/AdminCategoriaController.php` | Controller |
| `src/Views/admin/categorias_view.php` | View |
| `admin/categorias.php` | Entry Point |

**Campos da tabela `categorias`:**
- `id`, `nome`, `descricao`, `ordem`, `ativo`, `imagem`, `criado_em`, `atualizado_em`

#### Banners
| Arquivo | Tipo |
|---------|------|
| `src/Models/AdminBannerModel.php` | Model |
| `src/Controllers/AdminBannerController.php` | Controller |
| `src/Views/admin/banners_view.php` | View |
| `admin/banners.php` | Entry Point |

**Campos da tabela `banners`:**
- `id`, `titulo`, `subtitulo`, `link_url`, `imagem_desktop`, `imagem_mobile`, `ordem`, `ativo`, `criado_em`

#### Produtos
| Arquivo | Tipo |
|---------|------|
| `src/Models/AdminProdutoModel.php` | Model |
| `src/Controllers/AdminProdutoController.php` | Controller |
| `src/Views/admin/produtos_view.php` | View |
| `admin/produtos.php` | Entry Point |

**Campos da tabela `produtos`:**
- `id`, `nome`, `preco`, `preco_antigo`, `imagem`, `id_categoria`, `ativo`, `destaque`, `descricaoGeral`, `criado_em`, `atualizado_em`

---

## 3. ESTRUTURA DO BANCO DE DADOS

### Tabelas Existentes (Sem alteração necessária)
- ✅ `categorias` - com hierarquia via `categoria_pai_id`
- ✅ `banners` - com desktop/mobile
- ✅ `produtos` - com categoria, destaque, destaque

### Campos a Adicionar
```sql
-- Na tabela categorias, adicionar para hierarquia:
ALTER TABLE categorias ADD COLUMN slug VARCHAR(100) NULL;
ALTER TABLE categorias ADD COLUMN categoria_pai_id INT NULL;

-- Na tabela produtos, adicionar:
ALTER TABLE produtos ADD COLUMN sku VARCHAR(50) NULL;
ALTER TABLE produtos ADD COLUMN parcelas INT DEFAULT 3;
ALTER TABLE produtos ADD COLUMN lancamento BOOLEAN DEFAULT FALSE;
```

---

## 4. PLANO DE IMPLEMENTAÇÃO

### Fase 1: Migração de Categorias ⏳ PENDENTE

#### Script SQL: `docs/sql/migrar_categorias_aquitemcaneca.sql`
```sql
-- Limpar categorias existentes (opcional)
TRUNCATE TABLE categorias;

-- Categorias Principais (Nível 1)
INSERT INTO categorias (nome, slug, ordem, ativo) VALUES
('Dia das Mães', 'dia-das-maes', 1, 1),
('Por momento', 'presentes-por-ocasiao', 2, 1),
('Quadros decorativos', 'quadros-decorativos-personalizados', 3, 1),
('Canecas e xícaras', 'canecas-e-xicaras-personalizadas', 4, 1),
('Copos e garrafas', 'copos-e-garrafas-personalizadas', 5, 1),
('Azulejo', 'azulejos-personalizados', 6, 1),
('Moleskines e cadernetas', 'moleskines-e-cadernetas', 7, 1),
('Kits para encantar', 'kits-para-encantar', 8, 1),
('Coleções', 'colecoes', 9, 1),
('Adicionais', 'adicionais', 10, 1);

-- Subcategorias de "Por momento" (ID 2)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Amizade', 'amizade', 2, 1, 1),
('Aniversário', 'aniversario', 2, 2, 1),
('Anúncio Gravidez', 'anuncio-gravidez', 2, 3, 1),
('Batizado', 'batizado', 2, 4, 1),
('Casamento', 'casamento', 2, 5, 1),
('Para casal', 'para-casal', 2, 6, 1),
('Para família', 'para-familia', 2, 7, 1),
('Para quem é fã', 'para-quem-e-fa', 2, 8, 1),
('Para quem tem fé', 'para-quem-tem-fe', 2, 9, 1),
('Páscoa', 'pascoa', 2, 10, 1),
('Professores', 'professores', 2, 11, 1);

-- Subcategorias de "Batizado" (ID 15)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Azulejo', 'azulejo-batizado', 15, 1, 1),
('Canecas', 'canecas-batizado', 15, 2, 1),
('Garrafas', 'garrafas-batizado', 15, 3, 1),
('Kits Padrinhos', 'kits-padrinhos', 15, 4, 1),
('Xícaras', 'xicaras-batizado', 15, 5, 1);

-- Subcategorias de "Para família" (ID 20)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Para a mãe', 'para-a-mae', 20, 1, 1),
('Para o pai', 'para-o-pai', 20, 2, 1),
('Para os avós', 'para-os-avos', 20, 3, 1);

-- Subcategorias de "Quadros" (ID 3)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Quadro de mesa', 'quadro-de-mesa', 3, 1, 1),
('Nascimento & Maternidade', 'quadro-nascimento-maternidade', 3, 2, 1),
('Quadro com foto', 'quadro-com-foto', 3, 3, 1),
('Significado', 'quadrosignificado', 3, 4, 1);

-- Subcategorias de "Quadro de mesa" (ID 25)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Meu pet - Cachorro', 'cachorro', 25, 1, 1),
('Meu pet - Gato', 'gato', 25, 2, 1);

-- Subcategorias de "Canecas e xícaras" (ID 4)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Amizade', 'amizade-canecas', 4, 1, 1),
('Aniversário', 'aniversario-canecas', 4, 2, 1),
('Anúncio de gravidez', 'anuncio-de-gravidez-canecas', 4, 3, 1),
('Canecas páscoa', 'canecas-pascoa', 4, 4, 1),
('Canecas professores', 'canecas-professores', 4, 5, 1),
('Casamento', 'casamento-canecas', 4, 6, 1),
('Coleções', 'colecoes-canecas', 4, 7, 1),
('Filmes e séries', 'filmes-e-series', 4, 8, 1),
('Padrinhos de batismo', 'padrinhos-de-batismo', 4, 9, 1),
('Para casal', 'para-casal-canecas', 4, 10, 1),
('Para mãe', 'para-mae-canecas', 4, 11, 1),
('Para o papai', 'para-o-papai', 4, 12, 1),
('Para os avós', 'para-os-avos-canecas', 4, 13, 1);

-- Subcategorias de "Coleções de Canecas" (ID 40)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Arte rostinhos', 'arte-rostinhos', 40, 1, 1),
('Caneca cristã', 'caneca-crista', 40, 2, 1),
('Coleção Mundi', 'colecao-mundi', 40, 3, 1);

-- Subcategorias de "Copos e garrafas" (ID 5)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Linha kids', 'linha-kids', 5, 1, 1),
('Não térmicos', 'garrafas-nao-termicas', 5, 2, 1),
('Térmicos', 'garrafas-termicas', 5, 3, 1);

-- Subcategorias de "Não térmicos" (ID 43)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Itens de vidro', 'itens-de-vidro', 43, 1, 1);

-- Subcategorias de "Térmicos" (ID 44)
INSERT INTO categorias (nome, slug, categoria_pai_id, ordem, ativo) VALUES
('Com gravação a laser', 'com-gravacao-a-laser', 44, 1, 1),
('Copo saratoga 350mL', 'copo-saratoga-350ml', 44, 2, 1),
('Garrafa com tampa de bambu', 'modelo-tampa-de-bambu', 44, 3, 1),
('Térmicos 1,2L a 1,5L', 'termica-12l', 44, 4, 1),
('Térmicos 500mL', 'itens-termicos-500ml', 44, 5, 1),
('Térmicos 700mL a 800mL', 'termicas-700ml', 44, 6, 1);
```

### Fase 2: Migração de Banners ⏳ PENDENTE

#### 2.1 Download/Criação de Imagens de Banners

Baixar imagens do site referência e salvar em `public/uploads/banners/`:

| Arquivo Local | URL Origem |
|---------------|------------|
| `public/uploads/banners/banner-hero-copos.jpg` | https://cdn.awsli.com.br/1920x1920/2680/2680791/banner/full-banner-desktop-att-1-djo6ayr6xo.jpg |
| `public/uploads/banners/banner-hero-batizado.jpg` | https://cdn.awsli.com.br/1920x1920/2680/2680791/banner/full-banner-desktop-att-13-6trxov468h.png |
| `public/uploads/banners/banner-hero-corporativo.jpg` | https://cdn.awsli.com.br/1920x1920/2680/2680791/banner/full-banner-desktop-att-2-cp7s6olfo7.jpg |

**Versões Mobile:**
| Arquivo Local | URL Origem |
|---------------|------------|
| `public/uploads/banners/banner-hero-copos-mobile.jpg` | https://cdn.awsli.com.br/1920x1920/2680/2680791/banner/full-banner-mobile-1-xpi6nlwjqm.jpg |
| `public/uploads/banners/banner-hero-batizado-mobile.jpg` | https://cdn.awsli.com.br/1920x1920/2680/2680791/banner/img_3783-jpg-ou9f9tyb7y.jpeg |
| `public/uploads/banners/banner-hero-corporativo-mobile.jpg` | https://cdn.awsli.com.br/1920x1920/2680/2680791/banner/full-banner-mobile-2-e5f59siwgu.jpg |

**Vitrines:**
| Arquivo Local | URL Origem |
|---------------|------------|
| `public/uploads/banners/vitrine-casamento.jpg` | https://cdn.awsli.com.br/1140x850/2680/2680791/banner/3-tzc4a1n0vq.png |
| `public/uploads/banners/vitrine-batizado.jpg` | https://cdn.awsli.com.br/1140x850/2680/2680791/banner/4-w99dj271m7.png |
| `public/uploads/banners/vitrine-garrafas.jpg` | https://cdn.awsli.com.br/1140x850/2680/2680791/banner/9-qondku9k81.png |
| `public/uploads/banners/vitrine-maes.jpg` | https://cdn.awsli.com.br/1140x850/2680/2680791/banner/7-xgh47p8e7j.png |
| `public/uploads/banners/vitrine-kids.jpg` | https://cdn.awsli.com.br/1140x850/2680/2680791/banner/banner-de-categoria--400-x-400-px---1--4wi7lc0taq.png |
| `public/uploads/banners/vitrine-pais.jpg` | https://cdn.awsli.com.br/1140x850/2680/2680791/banner/banner-de-categoria--400-x-400-px-cw3rm17cke.png |
| `public/uploads/banners/vitrine-casal.jpg` | https://cdn.awsli.com.br/1140x850/2680/2680791/banner/1-vor6ilg9hf.png |

#### Script SQL: `docs/sql/migrar_banners_aquitemcaneca.sql`
```sql
-- Limpar banners existentes
TRUNCATE TABLE banners;

-- Banners Hero (apontando para arquivos locais)
INSERT INTO banners (titulo, subtitulo, link_url, imagem_desktop, imagem_mobile, ordem, ativo) VALUES
('Copos e Garrafas Térmicas', 'Presentes personalizados para qualquer ocasião', '/copos-e-garrafas-personalizadas', '/public/uploads/banners/banner-hero-copos.jpg', '/public/uploads/banners/banner-hero-copos-mobile.jpg', 1, 1),
('Presentes de Batizado', 'Kits especiais para padrinhos e família', '/presentes-de-batismo', '/public/uploads/banners/banner-hero-batizado.jpg', '/public/uploads/banners/banner-hero-batizado-mobile.jpg', 2, 1),
('Pedido Corporativo', 'Branded gifts para empresas', NULL, '/public/uploads/banners/banner-hero-corporativo.jpg', '/public/uploads/banners/banner-hero-corporativo-mobile.jpg', 3, 1);

-- Vitrines (apontando para arquivos locais)
INSERT INTO banners (titulo, link_url, imagem_desktop, ordem, ativo) VALUES
('Casamento', '/presentes-de-casamento', '/public/uploads/banners/vitrine-casamento.jpg', 1, 1),
('Batizado', '/presentes-de-batismo', '/public/uploads/banners/vitrine-batizado.jpg', 2, 1),
('Garrafas', '/copos-e-garrafas-personalizadas', '/public/uploads/banners/vitrine-garrafas.jpg', 3, 1),
('Para as Mães', '/para-a-mae', '/public/uploads/banners/vitrine-maes.jpg', 4, 1),
('Linha Kids', '/linha-kids', '/public/uploads/banners/vitrine-kids.jpg', 5, 1),
('Dia dos Pais', '/para-o-pai', '/public/uploads/banners/vitrine-pais.jpg', 6, 1),
('Para o Amor', '/namorados', '/public/uploads/banners/vitrine-casal.jpg', 7, 1);
```

---

## 5. CRONOGRAMA DE EXECUÇÃO

### Etapa 1: Preparação (Downloads)
- [ ] Criar diretório `public/uploads/banners/`
- [ ] Baixar todas as imagens de banners do site referência
- [ ] Baixar todas as imagens de vitrines do site referência

### Etapa 2: Banco de Dados
- [ ] Executar script de migração de categorias
- [ ] Executar script de migração de banners (com caminhos locais)
- [ ] Limpar dados antigos

### Etapa 3: Backend
- [ ] Adicionar método getTree() ao AdminCategoriaModel
- [ ] Adicionar método getAtivos() ao AdminBannerModel
- [ ] Criar endpoint API para categorias hierárquicas

### Etapa 4: Frontend
- [ ] Modificar header.php com menu dinâmico
- [ ] Modificar home.php com vitrines e banners
- [ ] Modificar loja.php com filtros

### Etapa 5: Ciclo de Testes Completo 🔍 CRÍTICO

#### 5.1 Teste de Navegação Global
| Página | URL | Status | Ação |
|--------|-----|--------|------|
| Home | `/home.php` ou `/` | ⏳ | Verificar banners, vitrines, menu |
| Loja | `/loja.php` | ⏳ | Verificar grid, filtros, categorias |
| Produto | `/produto.php?id=X` | ⏳ | Verificar detalhes, imagens |
| Carrinho | `/cart.php` | ⏳ | Verificar adicionar, remover, totales |
| Checkout | `/checkout.php` | ⏳ | Verificar formulário, integração |
| Login | `/login.php` | ⏳ | Verificar autenticação |
| Cadastro | `/cadastro.php` | ⏳ | Verificar criação de conta |
| Área do Cliente | `/cliente.php` | ⏳ | Verificar pedidos, perfil, endereços |
| Admin Dashboard | `/admin/index.php` | ⏳ | Verificar métricas |
| Admin Categorias | `/admin/categorias.php` | ⏳ | Verificar CRUD |
| Admin Banners | `/admin/banners.php` | ⏳ | Verificar CRUD, upload |
| Admin Produtos | `/admin/produtos.php` | ⏳ | Verificar CRUD |
| Admin Pedidos | `/admin/pedidos.php` | ⏳ | Verificar listagem, detalhes |
| Footer Pages | `/termos.php`, `/politica.php` | ⏳ | Verificar conteúdo |

#### 5.2 Teste de Funcionalidades
| Funcionalidade | Descrição | Status |
|----------------|-----------|--------|
| Menu Dropdown | Categorias abrindo submenus | ⏳ |
| Filtros de Loja | Busca por categoria, preço | ⏳ |
| Carrinho | Adicionar, remover, atualizar | ⏳ |
| Cupom Desconto | Aplicar código PRIMEIRACOMPRA5 | ⏳ |
| Checkout PIX | Geração de QR Code | ⏳ |
| Login/Logout | Autenticação e sessão | ⏳ |
| Cadastro | Criação de conta | ⏳ |
| esqueceu Senha | Recuperação de senha | ⏳ |

#### 5.3 Teste de Responsividade
| Dispositivo | Resolução | Status |
|--------------|-----------|--------|
| Desktop | 1920x1080 | ⏳ |
| Laptop | 1366x768 | ⏳ |
| Tablet | 768x1024 | ⏳ |
| Mobile | 375x667 | ⏳ |

#### 5.4 Critérios de Aprovação
- [ ] Todas as páginas carregam sem erros HTTP 500
- [ ] Menu dropdown funciona em desktop e mobile
- [ ] Banners exibem imagens corretas
- [ ] Produtos aparecem nas vitrines
- [ ] Filtros de categoria funcionam
- [ ] Carrinho calcula totais corretamente
- [ ] Checkout gera QR Code PIX
- [ ] Login/Cadastro funciona
- [ ] Admin CRUD funciona
- [ ] Layout responsivo em todos os dispositivos

#### 5.5 Plano de Correção
Se qualquer teste falhar:
1. Identificar arquivo/componente com problema
2. Analisar código e identificar causa raiz
3. Implementar correção
4. Re-testar funcionalidade
5. Documentar correção no changelog
6. Repetir até 100% de aprovação

### Fase 3: Modificações no Frontend ⏳ PENDENTE

#### 3.1 Adicionar método getTree() ao AdminCategoriaModel
```php
// Em src/Models/AdminCategoriaModel.php
public function getTree(): array {
    $stmt = $this->pdo->query("SELECT * FROM categorias WHERE ativo = 1 ORDER BY ordem ASC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $tree = [];
    foreach ($categorias as $cat) {
        if ($cat['categoria_pai_id']) {
            $tree[$cat['categoria_pai_id']]['filhos'][] = $cat;
        } else {
            $tree[$cat['id']] = $cat;
            $tree[$cat['id']]['filhos'] = [];
        }
    }
    return array_values($tree);
}
```

#### 3.2 Modificar header.php para menu dinâmico
- Buscar categorias do banco
- Exibir menu hierárquico
- Manter estilo atual do projeto

#### 3.3 Modificar home.php para vitrines
- Exibir banners da tabela
- Exibir produtos por seção (lançamentos, mais vendidos, destaque)
- Layout inspirado no site referência

#### 3.4 Modificar loja.php para filtros
- Sidebar com categorias hierárquicas
- Filtro por categoria pai/filha

---

## 5. ARQUIVOS A MODIFICAR

### Backend
| Arquivo | Ação | Descrição |
|---------|------|-----------|
| `src/Models/AdminCategoriaModel.php` | MODIFY | Adicionar método getTree() |
| `admin/categorias.php` | MODIFY | Buscar categorias para o front |

### Frontend
| Arquivo | Ação | Descrição |
|---------|------|-----------|
| `includes/header.php` | MODIFY | Menu dinâmico com categorias |
| `home.php` | MODIFY | Vitrines com banners e produtos |
| `loja.php` | MODIFY | Filtros por categoria |

### Scripts
| Arquivo | Ação | Descrição |
|---------|------|-----------|
| `docs/sql/migrar_categorias_aquitemcaneca.sql` | NEW | Script SQL de categorias |
| `docs/sql/migrar_banners_aquitemcaneca.sql` | NEW | Script SQL de banners |

---

## 6. CHECKLIST DE EXECUÇÃO

### Etapa 1: Preparação
- [ ] Criar diretório `public/uploads/banners/`
- [ ] Baixar imagens de banners do site referência
- [ ] Baixar imagens de vitrines do site referência

### Etapa 2: Banco de Dados
- [ ] Executar `docs/sql/migrar_categorias_aquitemcaneca.sql`
- [ ] Executar `docs/sql/migrar_banners_aquitemcaneca.sql`

### Etapa 3: Backend
- [ ] Adicionar método getTree() em AdminCategoriaModel
- [ ] Adicionar método getAtivos() em AdminBannerModel

### Etapa 4: Frontend
- [ ] Modificar header.php com menu dinâmico
- [ ] Modificar home.php com vitrines e banners
- [ ] Modificar loja.php com filtros

### Etapa 5: Ciclo de Testes 🔍
- [ ] Testar todas as páginas do app
- [ ] Testar funcionalidades principais
- [ ] Testar responsividade
- [ ] Corrigir problemas encontrados
- [ ] Re-testar até 100%

---

## 7. SKINS E ESTILOS DO PROJETO

### Sistema de Cores (themes.css)
```css
--brand-primary: #4B2C20;       /* Marrom Café Quente */
--brand-primary-dark: #321d15;
--brand-accent: #CD7F32;         /* Cobre Nobre */
--brand-copper: #C5A021;         /* Ouro Champagne */
--font-heading: 'Playfair Display', serif;
--font-body: 'Outfit', sans-serif;
```

### Componentes CSS Disponíveis
- `.card-product-luxe` - Card de produto
- `.btn-buy-luxe` - Botão de compra
- `.btn-studio-primary` - Botão primário
- `.glass-elite` - Elemento glassmorphism
- `.hero-img-dojo` - Imagem hero com rotação

---

## 8. PRÓXIMOS PASSOS

1. **Executar scripts SQL** - Criar categorias hierárquicas e banners
2. **Atualizar Model** - Adicionar getTree() ao AdminCategoriaModel
3. **Modificar header.php** - Implementar menu dinâmico
4. **Modificar home.php** - Adicionar vitrines
5. **Modificar loja.php** - Adicionar filtros por categoria

---

## 9. DADOS DO SITE REFERÊNCIA

### Contato
- **Telefone/WhatsApp**: (21) 96653-9999
- **E-mail**: meupedido@aquitemcaneca.com

### Informações
- **Slogan**: "Você + Aqui Tem Caneca = 💌"
- **Cupom**: PRIMEIRACOMPRA5 (5% off)
- **CNPJ**: 11.111.111/1111-11 (fictício)
- **Logo**: `public/logo-athos-artes.svg` (logo atual do projeto)

### CDN
- Base: `https://cdn.awsli.com.br/`
- Banners: `400x300/2680/2680791/banner/`
- Produtos: `300x300/2680/2680791/produto/`