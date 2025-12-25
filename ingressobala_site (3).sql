-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 25/12/2025 às 19:55
-- Versão do servidor: 10.6.24-MariaDB
-- Versão do PHP: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ingressobala_site`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `evento_id` int(11) DEFAULT NULL,
  `url` varchar(255) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `data` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `banners`
--

INSERT INTO `banners` (`id`, `evento_id`, `url`, `descricao`, `data`) VALUES
(1, 1, 'amigos1250.png', 'banner topo', '2024-03-09');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias_evento`
--

CREATE TABLE `categorias_evento` (
  `id_categoria` int(11) NOT NULL,
  `nome_categoria` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_estonian_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `clienteAutenticacao`
--

CREATE TABLE `clienteAutenticacao` (
  `codUsuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `evento` varchar(1) NOT NULL,
  `cliente` varchar(5) NOT NULL,
  `nivel_acesso` int(2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `clienteAutenticacao`
--

INSERT INTO `clienteAutenticacao` (`codUsuario`, `nome`, `senha`, `evento`, `cliente`, `nivel_acesso`) VALUES
(33, 'teste', '$2y$10$rcI1lqY9PK1Z6OO7m8i.JuDYTgAq39/w63jgCZzm4YnazgbE5o.r2', '1', '42', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `rg` varchar(20) DEFAULT NULL,
  `cpf` varchar(14) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` varchar(50) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `sexo` varchar(10) DEFAULT NULL,
  `receber_ofertas` tinyint(1) DEFAULT NULL,
  `token` int(10) NOT NULL,
  `validado` int(11) DEFAULT 0,
  `nivel_acesso` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id`, `nome`, `email`, `senha`, `telefone`, `rg`, `cpf`, `endereco`, `cidade`, `estado`, `cep`, `sexo`, `receber_ofertas`, `token`, `validado`, `nivel_acesso`) VALUES
(34, 'Julio Cezar da Costa Reis', 'djjulioreis@yahoo.com.br', '$2b$12$94bsN/1EnqA8D7bcaBMFBe7tyk3A8x1PH6mvP0lEd5A9vp8hjuaKC', '(41) 99865-2797', '40641963', '744.892.089-87', 'Alameda Augusto Stellfeld', 'Curitiba', 'PR', '80410-140', 'Masculino', 1, 3, 1, 3),
(39, 'Fabio de Lima Cabral', 'fabiovolvo@gmail.com', '$2y$10$q6v9FyGfcqoBXxkfM.SzCeRSynZEwa7Fl.Wr6KGbPIGJ2kqjj9qT2', '(41) 99618-1578', '62596600', '873.313.739-00', 'Rua dos palotinos 282', 'Curitiba', 'Pr', '80050-400', 'Masculino', 1, 4, 0, 1),
(42, 'Lacione Ramos Ferreira', 'lacioneramosferreira@gmail.com', '$2y$10$kb1eQYweImCGjMl5YCR9neyxR.S.7mTUsO74m4wORcOoqIjJX/Hmq', '(41) 99708-082', '61067094', '942.896.709-20', '45 Rua Bruno Alfredo Schindler', 'Curitiba', 'PR', '81320-23', 'Feminino', 1, 5, 1, 3),
(44, 'Andre Souza', 'contato@studio1250.com.br', '$2y$10$RmdmJPuhTCWoQbx5OFu37ejyW.D0ynYifRXPJX3xWOd/.XpCeZKJO', '(41) 99222-1250', '61067094', '744.892.089-44', 'Rua Dona Alba de Souza e Silva, 730', 'Pontal do Paraná', 'Paraná', '83255-000', 'Masculino', 1, 0, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `compras`
--

CREATE TABLE `compras` (
  `id_compra` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `data_compra` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_estonian_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `detalhes_vendas`
--

CREATE TABLE `detalhes_vendas` (
  `id` int(11) NOT NULL,
  `order_id` varchar(255) NOT NULL,
  `tipo_pagamento` varchar(50) DEFAULT NULL,
  `bandeira_cartao` varchar(50) DEFAULT NULL,
  `parcelas` int(11) DEFAULT NULL,
  `valor_taxas` decimal(10,2) DEFAULT NULL,
  `data_pagamento` datetime DEFAULT NULL,
  `id_evento` int(11) DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_estonian_ci;

--
-- Despejando dados para a tabela `detalhes_vendas`
--

INSERT INTO `detalhes_vendas` (`id`, `order_id`, `tipo_pagamento`, `bandeira_cartao`, `parcelas`, `valor_taxas`, `data_pagamento`, `id_evento`, `id_cliente`) VALUES
(50, 'ccb27154-7c1c-4270-9af7-72063dba3bbd', 'pix', 'N/A', 1, 0.00, '2024-08-25 04:33:42', 0, 1795248091),
(51, '97fd7464-7b15-4730-8efc-45692f6eb982', 'pix', 'N/A', 1, 0.00, '2024-08-25 04:46:43', 97, 1795248091);

-- --------------------------------------------------------

--
-- Estrutura para tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `nome_evento` text NOT NULL,
  `data_evento` text NOT NULL,
  `hora_evento` text NOT NULL,
  `descricao_evento` longtext NOT NULL,
  `img_evento` text NOT NULL,
  `banner_evento` text NOT NULL,
  `endereco_evento` text NOT NULL,
  `valor_evento` text NOT NULL,
  `quant_ingressos_venda` text NOT NULL,
  `admin_evento` int(10) NOT NULL,
  `link_video_youtube` varchar(255) DEFAULT NULL,
  `img_facebook_evento` varchar(255) DEFAULT NULL,
  `cidade_evento` varchar(100) DEFAULT NULL,
  `classificacao` varchar(50) DEFAULT NULL,
  `hora_fim_evento` time DEFAULT NULL,
  `estado_evento` varchar(100) DEFAULT NULL,
  `local_evento` varchar(100) NOT NULL,
  `maps_evento` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `eventos`
--

INSERT INTO `eventos` (`id`, `nome_evento`, `data_evento`, `hora_evento`, `descricao_evento`, `img_evento`, `banner_evento`, `endereco_evento`, `valor_evento`, `quant_ingressos_venda`, `admin_evento`, `link_video_youtube`, `img_facebook_evento`, `cidade_evento`, `classificacao`, `hora_fim_evento`, `estado_evento`, `local_evento`, `maps_evento`) VALUES
(1, 'Encontro dos Amigos do Studio 1250', '2024-08-09', '22:00', 'Venha reviver um pedaço da história do Studio 1250, a icônica casa noturna dos anos 90, ao som das músicas e com os DJs que marcaram aquela época inesquecível. Uma experiência nostálgica envolta na autêntica iluminação da época que vai te transportar de volta aos melhores momentos da cena noturna.\r\nNão perca essa oportunidade única de reencontro com as batidas envolventes e o ambiente vibrante que fizeram do Studio 1250 um marco. Faça parte dessa celebração e compartilhe a empolgação com seus amigos!\r\nLembrando que ao marcar a opção \"Eu vou\" e compartilhar, você ganha entrada gratuita. Aniversariantes também têm entrada liberada.\r\nGaranta seu lugar e viva essa experiência única de nostalgia! Para mais informações e reservas, entre em contato pelo telefone 41 99846-6724.\r\nLocalização:\r\nRua Orestes Camilli, 80 - Prado Velho (ao lado da Havan Linha Verde), com amplo estacionamento disponível.\r\nNão fique de fora dessa festa que promete reacender as memórias e reviver a energia contagiante do Studio 1250.', 'encontroamigos.png', '53accd4a1be3c247af2acc2434db285c.png', 'Rua Orestes Camilli, 80 - Prado Velho - Curitiba - Paraná', '1,00', '2000', 42, '6YV5QSsw__Y', '6f49592b2cfcd2da0d545d8d62d3438c.png', 'Curitiba', '18', '04:00:00', 'PR', 'ASEDE', '!1m18!1m12!1m3!1d3602.266616851698!2d-49.2550015247794!3d-25.462771277540963!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94dce4e792dcc947%3A0x7193795f1671a86a!2sRua%20Orestes%20Camilli%2C%2080%20-%20Prado%20Velho%2C%20Curitiba%20-%20PR%2C%2080215-330!5e0!3m2!1spt-BR!2sbr!4v1707677613678!5m2!1spt-BR!2sbr'),
(2, 'Taverna do Porão', '2024-08-03', '19:00', 'Venha para a Taverna do Porão e curta uma noite agradável em ambiente familiar, tudo isso regado a muita musica e aquele Chopp geladinho.', '81739368e101322423588ba22712fbdf.png', '230e7b190bd700044b8ea57d0b807498.jpg', 'R. Padre João Wislinski, 623 - Santa Cândida, Curitiba - PR', '13,00', '331', 42, '6MX1sKrbnrc', '30e61221f08f89e8510293467b006fc9.jpg', 'Curitiba', '16', '02:00:00', 'PR', 'Taverna do Porão', '!1m18!1m12!1m3!1d3604.889830970034!2d-49.226291519515584!3d-25.375008519832075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94dce7371f6c6c0b%3A0xd8e1720d66308d0e!2sTaverna%20do%20Por%C3%A3o!5e0!3m2!1spt-BR!2sbr!4v1707691864374!5m2!1spt-BR!2sbr'),
(7, 'Remember Studio 1250 - Piraquara', '2024-08-10', '22:00', 'Pela primeira vez em Piraquara o Pagode dos Guri traz, os DJs do Studio 1250 em uma festa para você relembrar o melhor dos anos 90', '483b6a2dac907aa917ffd1b60e76c1c4.png', '32fa0641ba4b54d45ee68deef5816fa4.png', 'rua Gilberto do nascimento, 214', '25,00', '500', 42, 'tmLDP3IGDAo', 'e06441969bf3397d795f9aaabf3ab564.png', 'Piraquara', '18', '04:00:00', 'PR', 'Pagode dos Guri', 'https://www.google.com/maps/place/R.+Gilberto+Nascimento,+214+-+Planta+Ara%C3%A7atuba,+Piraquara+-+PR,+83301-480/@-25.4507612,-49.0752697,17z/data=!3m1!4b1!4m6!3m5!1s0x94dcf2f03e481167:0xb921bbef5821cac!8m2!3d-25.4507612!4d-49.0726948!16s%2Fg%2F11c1mzx_mb?entry=ttu'),
(8, 'Remember Studio 1250 - Status Power', '2024-10-21', '20:00', 'A Status Power traz para você o remember de umas das maiores casas noturnas do Sul do Brasil\r\nStudio 1250 e no comando das picapes DJ Julio Reis, Dj Clovis, DJ Joel SP, DJ Lara e DJ SIlvio\r\nNão fique de fora', 'b1e5cc916bbc231184ee5323f240cd00.png', '278cb3cd2b47fa577c948f78ab90c84f.png', 'Rua Miguel Graboski, 13', '1,00', '1000', 42, 'dbNbGhbUZj8', '161c341df814c5f67d9d97339d15c7da.', 'Colombo', '18', '03:00:00', 'PR', 'Parque Aquatico NJS', 'https://www.google.com/maps/place/njs/data=!4m2!3m1!1s0x94dce8f548bf2e25:0xbce08982e54c3270?sa=X&ved=1t:155783&ictx=111');

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico_compras`
--

CREATE TABLE `historico_compras` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `nome_evento` text NOT NULL,
  `id_event` int(11) DEFAULT NULL,
  `status_order` enum('approved','pending','rejected') NOT NULL DEFAULT 'pending',
  `external_reference` varchar(255) DEFAULT NULL,
  `quantidade` int(11) NOT NULL,
  `valor_unit` varchar(255) DEFAULT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `data_evento` date NOT NULL,
  `id_organizador` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Aguardando Pagamento',
  `order_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_estonian_ci;

--
-- Despejando dados para a tabela `historico_compras`
--

INSERT INTO `historico_compras` (`id`, `id_cliente`, `nome_evento`, `id_event`, `status_order`, `external_reference`, `quantidade`, `valor_unit`, `valor_total`, `data_evento`, `id_organizador`, `status`, `order_id`) VALUES
(330, 34, 'Remember Studio 1250 - Status Power', 8, 'approved', '62cfb2d1-1e5d-4661-8645-3fc2ef56b5d4', 1, '1', 6.00, '2024-10-21', 42, '0', NULL),
(331, 34, 'Remember Studio 1250 - Status Power', 8, 'approved', 'ccb27154-7c1c-4270-9af7-72063dba3bbd', 1, '1', 6.00, '2024-10-21', 42, '0', 'ccb27154-7c1c-4270-9af7-72063dba3bbd'),
(332, 34, 'Remember Studio 1250 - Status Power', 8, 'approved', '97fd7464-7b15-4730-8efc-45692f6eb982', 1, '1', 6.00, '2024-10-21', 42, '0', '97fd7464-7b15-4730-8efc-45692f6eb982');

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_carrinho`
--

CREATE TABLE `itens_carrinho` (
  `id_item` int(11) NOT NULL,
  `id_compra` int(11) DEFAULT NULL,
  `id_evento` int(11) DEFAULT NULL,
  `quantidade` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_estonian_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `qrcode`
--

CREATE TABLE `qrcode` (
  `id` int(255) NOT NULL,
  `qrcode` text NOT NULL,
  `usuario` text NOT NULL,
  `status` text NOT NULL,
  `evento` text NOT NULL,
  `email_cliente` text NOT NULL,
  `tipo_venda` text NOT NULL,
  `clienteId` text NOT NULL,
  `order_id` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `qrcode`
--

INSERT INTO `qrcode` (`id`, `qrcode`, `usuario`, `status`, `evento`, `email_cliente`, `tipo_venda`, `clienteId`, `order_id`) VALUES
(1611, 'f6b76838cb280c9feddf1e15ed206695', '41998652797', 'ativo', '1', 'djjulioreis@yahoo.com.br', 'Site', '42', 'f5e2bf33-e4ed-49a7-833c-4340dae58f4e');

-- --------------------------------------------------------

--
-- Estrutura para tabela `taxas`
--

CREATE TABLE `taxas` (
  `id` int(11) NOT NULL,
  `tipo_taxa` varchar(50) DEFAULT NULL,
  `valor` varchar(5) DEFAULT NULL,
  `descricao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `taxas`
--

INSERT INTO `taxas` (`id`, `tipo_taxa`, `valor`, `descricao`) VALUES
(1, 'cartao', '4.99', 'Na hora (disponível depois de análise do histórico de vendas)'),
(2, 'pix', '0.99', 'Pix aprovação imediata'),
(3, 'boleto', '2.00', 'Compras com boleto'),
(4, 'gratis', '100', 'Ingresso Gratis');

-- --------------------------------------------------------

--
-- Estrutura para tabela `taxas_servico`
--

CREATE TABLE `taxas_servico` (
  `id` int(11) NOT NULL,
  `taxa` decimal(10,2) DEFAULT NULL,
  `taxa_servico` decimal(10,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `taxas_servico`
--

INSERT INTO `taxas_servico` (`id`, `taxa`, `taxa_servico`) VALUES
(1, 5.00, NULL),
(2, 0.10, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tipos_venda`
--

CREATE TABLE `tipos_venda` (
  `id` int(11) NOT NULL,
  `nome_tipo` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `tipos_venda`
--

INSERT INTO `tipos_venda` (`id`, `nome_tipo`) VALUES
(2, 'Meia Entrada'),
(1, 'Nomal'),
(3, 'Vip'),
(4, 'Aniversariante');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuariosistema`
--

CREATE TABLE `usuariosistema` (
  `codUsuario` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(100) NOT NULL,
  `excluido` char(1) NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuariosistema`
--

INSERT INTO `usuariosistema` (`codUsuario`, `nome`, `email`, `senha`, `excluido`) VALUES
(1, 'julio', 'djjulioreis@yahoo.com.br', 'julio', 'N');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evento_id` (`evento_id`);

--
-- Índices de tabela `categorias_evento`
--
ALTER TABLE `categorias_evento`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Índices de tabela `clienteAutenticacao`
--
ALTER TABLE `clienteAutenticacao`
  ADD PRIMARY KEY (`codUsuario`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `cpf` (`cpf`);

--
-- Índices de tabela `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Índices de tabela `detalhes_vendas`
--
ALTER TABLE `detalhes_vendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detalhes_vendas_ibfk_1` (`order_id`);

--
-- Índices de tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_admin_evento` (`admin_evento`);

--
-- Índices de tabela `historico_compras`
--
ALTER TABLE `historico_compras`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_order_id` (`order_id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `order_id_2` (`order_id`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Índices de tabela `itens_carrinho`
--
ALTER TABLE `itens_carrinho`
  ADD PRIMARY KEY (`id_item`),
  ADD KEY `id_compra` (`id_compra`),
  ADD KEY `id_evento` (`id_evento`);

--
-- Índices de tabela `qrcode`
--
ALTER TABLE `qrcode`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `taxas`
--
ALTER TABLE `taxas`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `taxas_servico`
--
ALTER TABLE `taxas_servico`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `tipos_venda`
--
ALTER TABLE `tipos_venda`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuariosistema`
--
ALTER TABLE `usuariosistema`
  ADD PRIMARY KEY (`codUsuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `categorias_evento`
--
ALTER TABLE `categorias_evento`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `clienteAutenticacao`
--
ALTER TABLE `clienteAutenticacao`
  MODIFY `codUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de tabela `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `detalhes_vendas`
--
ALTER TABLE `detalhes_vendas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `historico_compras`
--
ALTER TABLE `historico_compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=333;

--
-- AUTO_INCREMENT de tabela `itens_carrinho`
--
ALTER TABLE `itens_carrinho`
  MODIFY `id_item` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `qrcode`
--
ALTER TABLE `qrcode`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1612;

--
-- AUTO_INCREMENT de tabela `taxas`
--
ALTER TABLE `taxas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `taxas_servico`
--
ALTER TABLE `taxas_servico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `tipos_venda`
--
ALTER TABLE `tipos_venda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `usuariosistema`
--
ALTER TABLE `usuariosistema`
  MODIFY `codUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `banners`
--
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_ibfk_1` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`);

--
-- Restrições para tabelas `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`);

--
-- Restrições para tabelas `detalhes_vendas`
--
ALTER TABLE `detalhes_vendas`
  ADD CONSTRAINT `detalhes_vendas_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `historico_compras` (`order_id`);

--
-- Restrições para tabelas `eventos`
--
ALTER TABLE `eventos`
  ADD CONSTRAINT `fk_admin_evento` FOREIGN KEY (`admin_evento`) REFERENCES `clientes` (`id`);

--
-- Restrições para tabelas `historico_compras`
--
ALTER TABLE `historico_compras`
  ADD CONSTRAINT `historico_compras_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`);

--
-- Restrições para tabelas `itens_carrinho`
--
ALTER TABLE `itens_carrinho`
  ADD CONSTRAINT `itens_carrinho_ibfk_1` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id_compra`),
  ADD CONSTRAINT `itens_carrinho_ibfk_2` FOREIGN KEY (`id_evento`) REFERENCES `eventos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
