<?php
/**
 * 🚀 Script de Instalação / Recuperação do Banco de Dados
 * Execute via navegador: http://localhost/loja/install.php
 */

$msg = '';
$erro = '';

if (isset($_POST['executar'])) {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;charset=utf8mb4',
            'root',
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // Criar banco se não existir
        $pdo->exec("CREATE DATABASE IF NOT EXISTS loja_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE loja_db");
        $pdo->exec("SET NAMES utf8mb4");
        $pdo->exec("SET CHARACTER SET utf8mb4");

        // Tabela usuarios
        $pdo->exec("DROP TABLE IF EXISTS usuarios");
        $pdo->exec("CREATE TABLE usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            senha VARCHAR(255) NOT NULL,
            nivel ENUM('admin', 'cliente') DEFAULT 'cliente',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            reset_token VARCHAR(255) DEFAULT NULL,
            reset_expires_at DATETIME DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela clientes
        $pdo->exec("DROP TABLE IF EXISTS clientes");
        $pdo->exec("CREATE TABLE clientes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            email VARCHAR(255) DEFAULT NULL,
            cpf VARCHAR(20) DEFAULT NULL,
            telefone VARCHAR(30) DEFAULT NULL,
            cep VARCHAR(20) DEFAULT NULL,
            endereco VARCHAR(255) DEFAULT NULL,
            numero VARCHAR(50) DEFAULT NULL,
            complemento VARCHAR(100) DEFAULT NULL,
            bairro VARCHAR(100) DEFAULT NULL,
            cidade VARCHAR(100) DEFAULT NULL,
            estado VARCHAR(50) DEFAULT NULL,
            usuario_id INT DEFAULT NULL,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela categorias
        $pdo->exec("DROP TABLE IF EXISTS categorias");
        $pdo->exec("CREATE TABLE categorias (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            descricao TEXT DEFAULT NULL,
            id_categoria_pai INT DEFAULT NULL,
            ordem INT DEFAULT 0,
            ativo TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (id_categoria_pai) REFERENCES categorias(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela produtos
        $pdo->exec("DROP TABLE IF EXISTS produtos");
        $pdo->exec("CREATE TABLE produtos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            descricaoGeral TEXT DEFAULT NULL,
            preco DECIMAL(10,2) DEFAULT 0,
            precoPromocional DECIMAL(10,2) DEFAULT NULL,
            preco_antigo DECIMAL(10,2) DEFAULT NULL,
            sku VARCHAR(100) DEFAULT NULL,
            id_categoria INT DEFAULT NULL,
            ativo TINYINT(1) DEFAULT 1,
            destaque TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (id_categoria) REFERENCES categorias(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela produto_imagens
        $pdo->exec("DROP TABLE IF EXISTS produto_imagens");
        $pdo->exec("CREATE TABLE produto_imagens (
            id INT AUTO_INCREMENT PRIMARY KEY,
            produto_id INT NOT NULL,
            caminho VARCHAR(500) NOT NULL,
            ordem INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela pedidos
        $pdo->exec("DROP TABLE IF EXISTS pedidos");
        $pdo->exec("CREATE TABLE pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            token VARCHAR(100) NOT NULL UNIQUE,
            cliente_nome VARCHAR(255) NOT NULL,
            cliente_telefone VARCHAR(50) DEFAULT NULL,
            cliente_email VARCHAR(255) DEFAULT NULL,
            cliente_cpf VARCHAR(20) DEFAULT NULL,
            cliente_endereco VARCHAR(255) DEFAULT NULL,
            cliente_numero VARCHAR(50) DEFAULT NULL,
            cliente_complemento VARCHAR(100) DEFAULT NULL,
            cliente_bairro VARCHAR(100) DEFAULT NULL,
            cliente_cidade VARCHAR(100) DEFAULT NULL,
            cliente_cep VARCHAR(20) DEFAULT NULL,
            cliente_estado VARCHAR(50) DEFAULT NULL,
            total DECIMAL(10,2) NOT NULL,
            forma_pagamento VARCHAR(50) DEFAULT NULL,
            status VARCHAR(50) DEFAULT 'Pendente',
            tipo_entrega VARCHAR(100) DEFAULT NULL,
            taxa_entrega DECIMAL(10,2) DEFAULT 0,
            troco_para DECIMAL(10,2) DEFAULT NULL,
            observacoes TEXT DEFAULT NULL,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela itens_pedido
        $pdo->exec("DROP TABLE IF EXISTS itens_pedido");
        $pdo->exec("CREATE TABLE itens_pedido (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pedido_id INT NOT NULL,
            produto_id INT DEFAULT NULL,
            quantidade INT DEFAULT 1,
            preco_unitario DECIMAL(10,2) DEFAULT 0,
            produto_nome VARCHAR(255) DEFAULT NULL,
            produto_imagem VARCHAR(500) DEFAULT NULL,
            FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela agendamentos
        $pdo->exec("DROP TABLE IF EXISTS agendamentos");
        $pdo->exec("CREATE TABLE agendamentos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            id_cliente INT DEFAULT NULL,
            token_seguro VARCHAR(100) DEFAULT NULL,
            nome VARCHAR(255) NOT NULL,
            telefone VARCHAR(255) NOT NULL,
            data DATE NOT NULL,
            hora TIME NOT NULL,
            observacoes TEXT DEFAULT NULL,
            status VARCHAR(255) DEFAULT 'Pendente',
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            nome_servico VARCHAR(255) NOT NULL,
            preco DECIMAL(10,2) DEFAULT 0,
            email VARCHAR(255) DEFAULT NULL,
            cep VARCHAR(255) DEFAULT NULL,
            endereco VARCHAR(255) DEFAULT NULL,
            numero VARCHAR(255) DEFAULT NULL,
            complemento VARCHAR(255) DEFAULT NULL,
            bairro VARCHAR(255) DEFAULT NULL,
            cidade VARCHAR(255) DEFAULT NULL,
            estado VARCHAR(255) DEFAULT NULL,
            forma_pagamento VARCHAR(255) DEFAULT NULL,
            cpf VARCHAR(255) DEFAULT NULL,
            id_tratamento INT DEFAULT NULL,
            id_profissional INT DEFAULT NULL,
            UNIQUE KEY token_seguro (token_seguro),
            FOREIGN KEY (id_cliente) REFERENCES clientes(id) ON DELETE SET NULL,
            FOREIGN KEY (id_tratamento) REFERENCES tratamentos(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela tratamentos (servicos)
        $pdo->exec("DROP TABLE IF EXISTS tratamentos");
        $pdo->exec("CREATE TABLE tratamentos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            descricao TEXT DEFAULT NULL,
            preco DECIMAL(10,2) DEFAULT 0,
            duracao_minutos INT DEFAULT 60,
            imagem VARCHAR(500) DEFAULT NULL,
            ativo TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela profissionais
        $pdo->exec("DROP TABLE IF EXISTS profissionais");
        $pdo->exec("CREATE TABLE profissionais (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            especialidade VARCHAR(255) DEFAULT NULL,
            telefone VARCHAR(50) DEFAULT NULL,
            email VARCHAR(255) DEFAULT NULL,
            foto VARCHAR(500) DEFAULT NULL,
            ativo TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela banners
        $pdo->exec("DROP TABLE IF EXISTS banners");
        $pdo->exec("CREATE TABLE banners (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(255) DEFAULT NULL,
            subtitulo VARCHAR(255) DEFAULT NULL,
            link_url VARCHAR(255) DEFAULT NULL,
            imagem_desktop VARCHAR(500) NOT NULL,
            imagem_mobile VARCHAR(500) DEFAULT NULL,
            ordem INT DEFAULT 0,
            ativo TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Tabela enderecos
        $pdo->exec("DROP TABLE IF EXISTS enderecos");
        $pdo->exec("CREATE TABLE enderecos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT NOT NULL,
            rua VARCHAR(255) NOT NULL,
            numero VARCHAR(50) DEFAULT NULL,
            complemento VARCHAR(100) DEFAULT NULL,
            bairro VARCHAR(100) DEFAULT NULL,
            cidade VARCHAR(100) DEFAULT NULL,
            estado VARCHAR(50) DEFAULT NULL,
            cep VARCHAR(20) DEFAULT NULL,
            padrao TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Inserir usuário admin padrão
        $senhaAdmin = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO usuarios (nome, email, senha, nivel) VALUES ('Administrador', 'admin@loja.com', '$senhaAdmin', 'admin')");

        // Inserir categoria exemplo
        $pdo->exec("INSERT INTO categorias (nome, slug, descricao, ordem) VALUES ('Cabelos', 'cabelos', 'Produtos para cabelos', 1)");

        // Inserir produto exemplo
        $pdo->exec("INSERT INTO produtos (nome, descricaoGeral, preco, id_categoria, ativo, destaque) VALUES ('Shampoo Reconstrutor', 'Shampoo com queratina para reconstrução capilar', 89.90, 1, 1, 1)");

        // Inserir tratamento exemplo
        $pdo->exec("INSERT INTO tratamentos (nome, descricao, preco, duracao_minutos, ativo) VALUES ('Hidratação Profunda', 'Hidratação com produtos de alta qualidade', 150.00, 60, 1)");

        // Inserir profissional exemplo
        $pdo->exec("INSERT INTO profissionais (nome, especialidade, telefone, ativo) VALUES ('Maria Silva', 'Cabeleireira Especialista', '(66) 99999-9999', 1)");

        // Inserir banner exemplo
        $pdo->exec("INSERT INTO banners (titulo, subtitulo, link_url, imagem_desktop, ordem, ativo) VALUES ('Bem-vindo à Loja', 'Os melhores produtos para seus cabelos', 'loja.php', 'public/uploads/banners/banner_default.jpg', 1, 1)");

        // Criar arquivo de lock
        @file_put_contents(__DIR__ . '/storage/install.lock', date('Y-m-d H:i:s'));

        $msg = "Banco de dados criado com sucesso! Tabelas e dados de exemplo inseridos.";

    } catch (PDOException $e) {
        $erro = "Erro: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação do Banco de Dados</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        h1 { color: #2c3e50; }
        .msg { padding: 15px; background: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 20px; }
        .erro { padding: 15px; background: #f8d7da; color: #721c24; border-radius: 5px; margin-bottom: 20px; }
        button { padding: 15px 30px; font-size: 16px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #2980b9; }
    </style>
</head>
<body>
    <h1>🚀 Instalação / Recuperação do Banco de Dados</h1>

    <?php if ($msg): ?>
        <div class="msg"><?= $msg ?></div>
        <p><strong>Login Admin:</strong> admin@loja.com / admin123</p>
        <p><a href="login.php">Ir para o Login</a></p>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="erro"><?= $erro ?></div>
    <?php endif; ?>

    <form method="post">
        <button type="submit" name="executar">Criar/Recriar Banco de Dados</button>
    </form>

    <p style="margin-top: 20px; color: #666; font-size: 12px;">
        Este script irá:<br>
        - Recriar todas as tabelas com encoding utf8mb4_unicode_ci<br>
        - Inserir dados de exemplo (admin, produto, categoria, etc)
    </p>
</body>
</html>