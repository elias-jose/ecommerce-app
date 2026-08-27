-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 03-Mar-2026 às 12:21
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `angola_tech_db`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `administradores`
--

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `administradores`
--

INSERT INTO `administradores` (`id`, `nome`, `email`, `senha`, `criado_em`) VALUES
(1, 'Administrador Geral', 'admin@angolatech.ao', '$2y$10$ERVx5Zbq/TTSIR/pUtwKL.K4P2Zc7PJQjhFr0YE914jpAz3VYXf1O', '2026-02-19 14:41:16'),
(2, 'Marcos Filipe', 'filipe@tech.co.ao', '$2y$10$ERVx5Zbq/TTSIR/pUtwKL.K4P2Zc7PJQjhFr0YE914jpAz3VYXf1O', '2026-02-19 15:32:23');

-- --------------------------------------------------------

--
-- Estrutura da tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Smartphones'),
(2, 'Acessórios');

-- --------------------------------------------------------

--
-- Estrutura da tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `telefone` varchar(60) DEFAULT NULL,
  `nif` varchar(20) DEFAULT NULL COMMENT 'Número de Identificação Fiscal para Faturação',
  `endereco` text DEFAULT NULL,
  `provincia` varchar(50) NOT NULL DEFAULT 'Luanda',
  `data_registo` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `clientes`
--

INSERT INTO `clientes` (`id`, `nome_completo`, `email`, `senha`, `telefone`, `nif`, `endereco`, `provincia`, `data_registo`) VALUES
(2, 'João Pedro', 'cliente@exemplo.ao', '$2y$10$ERVx5Zbq/TTSIR/pUtwKL.K4P2Zc7PJQjhFr0YE914jpAz3VYXf1O', NULL, '999999999', NULL, 'Luanda', '2026-02-19 15:47:36'),
(3, 'Emanuel Ecom', 'emanuel@gmail.com', '$2y$10$ERVx5Zbq/TTSIR/pUtwKL.K4P2Zc7PJQjhFr0YE914jpAz3VYXf1O', NULL, '', 'Luanda, Viana, Caop A - Rua 02', 'Luanda', '2026-02-23 17:11:25'),
(4, 'Emanuel Pedro', 'emanuel.pedro827@gmail.com', '$2y$10$ERVx5Zbq/TTSIR/pUtwKL.K4P2Zc7PJQjhFr0YE914jpAz3VYXf1O', NULL, '', 'Recolha na Loja', 'Luanda', '2026-02-23 17:49:28'),
(5, 'Gustavo Morais', 'gustavomorais@gmail.com', '$2y$10$J0hY.VRDZoPMb2KdgBWEGOTQB05L2SJTy5IEl6.dXXPQK8RfSONdG', '999111000', NULL, NULL, 'Luanda', '2026-03-02 11:48:12');

-- --------------------------------------------------------

--
-- Estrutura da tabela `faturas`
--

CREATE TABLE `faturas` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `numero_serie` varchar(50) NOT NULL COMMENT 'Ex: FT 2024/001',
  `data_emissao` datetime DEFAULT current_timestamp(),
  `valor_liquido` decimal(12,2) NOT NULL,
  `imposto_iva` decimal(12,2) DEFAULT 0.00 COMMENT 'Geralmente 14% em AO',
  `valor_total` decimal(12,2) NOT NULL,
  `nif_cliente` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `faturas`
--

INSERT INTO `faturas` (`id`, `pedido_id`, `numero_serie`, `data_emissao`, `valor_liquido`, `imposto_iva`, `valor_total`, `nif_cliente`) VALUES
(1, 1, 'FT-2026-000001', '2026-02-19 15:47:37', 180000.00, 25200.00, 205200.00, '999999999'),
(2, 2, 'FT-2026-000002', '2026-02-23 17:24:11', 598245.61, 83754.39, 682000.00, '999999999'),
(3, 3, 'FT-2026-000003', '2026-02-23 17:50:09', 745614.04, 104385.96, 850000.00, '999999999'),
(4, 4, 'FT-2026-000004', '2026-03-03 11:54:05', 157894.74, 22105.26, 180000.00, '999999999');

-- --------------------------------------------------------

--
-- Estrutura da tabela `itens_pedido`
--

CREATE TABLE `itens_pedido` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `itens_pedido`
--

INSERT INTO `itens_pedido` (`id`, `pedido_id`, `produto_id`, `quantidade`, `preco_unitario`) VALUES
(1, 1, 3, 1, 180000.00),
(2, 2, 2, 1, 620000.00),
(3, 3, 1, 1, 850000.00),
(4, 4, 3, 1, 180000.00);

-- --------------------------------------------------------

--
-- Estrutura da tabela `marcas`
--

CREATE TABLE `marcas` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `marcas`
--

INSERT INTO `marcas` (`id`, `nome`) VALUES
(1, 'Apple'),
(2, 'Samsung'),
(3, 'Tecno'),
(4, 'Infinix');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `data_pedido` datetime DEFAULT current_timestamp(),
  `status` enum('pendente','pago','enviado','entregue','cancelado') DEFAULT 'pendente',
  `total_pedido` decimal(12,2) NOT NULL,
  `tipo_entrega` enum('loja','entrega') NOT NULL DEFAULT 'loja',
  `metodo` varchar(200) DEFAULT NULL,
  `endereco_entrega` text DEFAULT NULL,
  `taxa_entrega` decimal(12,2) DEFAULT 0.00,
  `nome_entregador` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `cliente_id`, `data_pedido`, `status`, `total_pedido`, `tipo_entrega`, `metodo`, `endereco_entrega`, `taxa_entrega`, `nome_entregador`) VALUES
(1, 2, '2026-02-19 15:47:37', 'pago', 180000.00, 'loja', NULL, NULL, 0.00, NULL),
(2, 3, '2026-02-23 17:11:26', 'pago', 682000.00, 'entrega', NULL, 'Luanda, Viana, Caop A - Rua 02', 62000.00, 'André Estafeta'),
(3, 4, '2026-02-23 17:49:28', 'pago', 850000.00, 'loja', NULL, 'Recolha na Loja', 0.00, 'Balcão da Loja'),
(4, 2, '2026-03-03 11:41:20', 'pago', 180000.00, 'loja', 'MCX Express', 'Recolha na Loja', 0.00, 'Balcão da Loja');

-- --------------------------------------------------------

--
-- Estrutura da tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(12,2) NOT NULL COMMENT 'Preço em Kwanzas (AOA)',
  `imagem_url` varchar(255) DEFAULT NULL,
  `stock_atual` int(11) NOT NULL DEFAULT 0,
  `categoria_id` int(11) DEFAULT NULL,
  `marca_id` int(11) DEFAULT NULL
) ;

--
-- Extraindo dados da tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `imagem_url`, `stock_atual`, `categoria_id`, `marca_id`) VALUES
(1, 'iPhone 14 Pro Max', '128GB Deep blue', 850000.00, 'uploads/69a2bf22b1292.jpg', 9, 1, 1),
(2, 'Samsung Galaxy S23 Ultra', '256GB Black', 620000.00, 'uploads/69a2bf076df3c.jpg', 15, 1, 2),
(3, 'Tecno Camon 20', '256GB Blue', 180000.00, 'uploads/69a2befbbc4d4.jpg', 28, 1, 3);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices para tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices para tabela `faturas`
--
ALTER TABLE `faturas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pedido_id` (`pedido_id`),
  ADD UNIQUE KEY `numero_serie` (`numero_serie`);

--
-- Índices para tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `produto_id` (`produto_id`);

--
-- Índices para tabela `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cliente_id` (`cliente_id`);

--
-- Índices para tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`),
  ADD KEY `marca_id` (`marca_id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `faturas`
--
ALTER TABLE `faturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `faturas`
--
ALTER TABLE `faturas`
  ADD CONSTRAINT `faturas_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`);

--
-- Limitadores para a tabela `itens_pedido`
--
ALTER TABLE `itens_pedido`
  ADD CONSTRAINT `itens_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `itens_pedido_ibfk_2` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`);

--
-- Limitadores para a tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`);

--
-- Limitadores para a tabela `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `produtos_ibfk_2` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
