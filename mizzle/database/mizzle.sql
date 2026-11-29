-- =====================================================================
-- Mizzle - banco de dados (MySQL 8 / MariaDB 10.4+)
-- Baseado no BancoDados/mizzle.sql do projeto original, com ajustes:
--   * removidos UNIQUE indevidos (ex.: um jogo por desenvolvedora, um pedido por usuário...)
--   * classificacao_etaria agora comporta "9-12"
--   * jogos ganhou codigo (id do games.json), imagem, cor, emoji, destaque e ativo
--   * usuarios ganhou is_admin e foto_perfil; categorias ganhou slug
--   * nova tabela enderecos (preenchida pela API de CEP)
-- =====================================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuarios INT PRIMARY KEY AUTO_INCREMENT,
    nome_usuario VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(250) NOT NULL,
    data_nascimento DATE NOT NULL,
    status ENUM('ativo', 'inativo', 'banido') NOT NULL DEFAULT 'ativo',
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    foto_perfil VARCHAR(255) NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS enderecos (
    id_enderecos INT PRIMARY KEY AUTO_INCREMENT,
    id_usuarios INT NOT NULL,
    rua VARCHAR(100) NOT NULL,
    numero INT NOT NULL,
    complemento VARCHAR(55) NULL,
    bairro VARCHAR(80) NULL,
    cidade VARCHAR(50) NOT NULL,
    estado CHAR(2) NOT NULL,
    cep CHAR(8) NOT NULL,
    UNIQUE (id_usuarios),
    FOREIGN KEY (id_usuarios) REFERENCES usuarios (id_usuarios) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS desenvolvedoras (
    id_desenvolvedoras INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL UNIQUE,
    data_fundacao DATE NULL,
    pais VARCHAR(45) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categorias (
    id_categorias INT PRIMARY KEY AUTO_INCREMENT,
    slug VARCHAR(40) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jogos (
    id_jogos INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(20) NULL UNIQUE,            -- id do games.json (ex.: g001)
    id_desenvolvedoras INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    descricao VARCHAR(500) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    classificacao_etaria VARCHAR(5) NOT NULL,  -- faixa: 0-5 | 6-8 | 9-12
    imagem VARCHAR(255) NULL,
    cor VARCHAR(9) NOT NULL DEFAULT '#eeeeee',
    emoji VARCHAR(16) NOT NULL DEFAULT '🎮',
    destaque TINYINT(1) NOT NULL DEFAULT 0,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_desenvolvedoras) REFERENCES desenvolvedoras (id_desenvolvedoras)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jogos_categorias (
    id_jogosCategorias INT PRIMARY KEY AUTO_INCREMENT,
    id_jogos INT NOT NULL,
    id_categorias INT NOT NULL,
    UNIQUE (id_jogos, id_categorias),
    FOREIGN KEY (id_jogos) REFERENCES jogos (id_jogos) ON DELETE CASCADE,
    FOREIGN KEY (id_categorias) REFERENCES categorias (id_categorias)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS plataformas (
    id_plataformas INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jogos_plataformas (
    id_jogosPlataformas INT PRIMARY KEY AUTO_INCREMENT,
    id_jogos INT NOT NULL,
    id_plataformas INT NOT NULL,
    UNIQUE (id_jogos, id_plataformas),
    FOREIGN KEY (id_jogos) REFERENCES jogos (id_jogos) ON DELETE CASCADE,
    FOREIGN KEY (id_plataformas) REFERENCES plataformas (id_plataformas)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS biblioteca (
    id_biblioteca INT PRIMARY KEY AUTO_INCREMENT,
    id_usuarios INT NOT NULL,
    id_jogos INT NOT NULL,
    data_compra DATE NOT NULL,
    UNIQUE (id_usuarios, id_jogos),
    FOREIGN KEY (id_usuarios) REFERENCES usuarios (id_usuarios) ON DELETE CASCADE,
    FOREIGN KEY (id_jogos) REFERENCES jogos (id_jogos)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS carrinho (
    id_carrinho INT PRIMARY KEY AUTO_INCREMENT,
    id_usuarios INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (id_usuarios),
    FOREIGN KEY (id_usuarios) REFERENCES usuarios (id_usuarios) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS carrinho_itens (
    id_carrinhoItens INT PRIMARY KEY AUTO_INCREMENT,
    id_carrinho INT NOT NULL,
    id_jogos INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    UNIQUE (id_carrinho, id_jogos),
    FOREIGN KEY (id_carrinho) REFERENCES carrinho (id_carrinho) ON DELETE CASCADE,
    FOREIGN KEY (id_jogos) REFERENCES jogos (id_jogos) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
    id_pedidos INT PRIMARY KEY AUTO_INCREMENT,
    id_usuarios INT NOT NULL,
    data_pedido DATE NOT NULL,
    valor_total DECIMAL(10, 2) NOT NULL,
    status ENUM('pendente', 'pago', 'cancelado') DEFAULT 'pendente',
    FOREIGN KEY (id_usuarios) REFERENCES usuarios (id_usuarios)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedido_itens (
    id_pedidoItens INT PRIMARY KEY AUTO_INCREMENT,
    id_pedidos INT NOT NULL,
    id_jogos INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    preco_unitario DECIMAL(10, 2) NOT NULL,
    UNIQUE (id_pedidos, id_jogos),
    FOREIGN KEY (id_pedidos) REFERENCES pedidos (id_pedidos) ON DELETE CASCADE,
    FOREIGN KEY (id_jogos) REFERENCES jogos (id_jogos)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pagamentos (
    id_pagamentos INT PRIMARY KEY AUTO_INCREMENT,
    id_pedidos INT NOT NULL,
    data_pagamento DATE NOT NULL,
    metodo ENUM('cartao credito', 'pix', 'cartao debito', 'boleto') NOT NULL,
    status ENUM('pendente', 'aprovado', 'recusado') DEFAULT 'pendente',
    UNIQUE (id_pedidos),
    FOREIGN KEY (id_pedidos) REFERENCES pedidos (id_pedidos) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suporte (
    id_suporte INT PRIMARY KEY AUTO_INCREMENT,
    id_usuarios INT NOT NULL,
    assunto VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    categoria ENUM('Pagamento', 'Conta', 'Produto') NOT NULL,
    status ENUM('Aberto', 'Pendente', 'Resolvido', 'Fechado') NOT NULL DEFAULT 'Aberto',
    data_abertura DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_fechamento DATETIME NULL,
    FOREIGN KEY (id_usuarios) REFERENCES usuarios (id_usuarios) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suporte_mensagens (
    id_mensagens INT PRIMARY KEY AUTO_INCREMENT,
    id_suporte INT NOT NULL,
    id_usuarios INT NOT NULL,
    mensagem TEXT NOT NULL,
    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_suporte) REFERENCES suporte (id_suporte) ON DELETE CASCADE,
    FOREIGN KEY (id_usuarios) REFERENCES usuarios (id_usuarios) ON DELETE CASCADE
) ENGINE=InnoDB;
