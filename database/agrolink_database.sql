-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 26/12/2026 às 22:27
-- Versão do servidor: 9.1.0
-- Versão do PHP: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `agrolink_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `alertas`
--

CREATE TABLE IF NOT EXISTS `alertas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produtor` int NOT NULL,
  `tipo` enum('clima','pragas','mercado','recomendacao') NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `nivel` enum('info','aviso','critico') DEFAULT 'info',
  `lido` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produtor_lido` (`id_produtor`,`lido`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `culturas`
--

CREATE TABLE IF NOT EXISTS `culturas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `nome_cientifico` varchar(100) DEFAULT NULL,
  `descricao` text,
  `tipo` enum('cereal','leguminosa','tuberculo','fruta','verdura','oleaginosa') NOT NULL,
  `ciclo_dias` int NOT NULL COMMENT 'Dias do plantio à colheita',
  `temperatura_min` decimal(5,2) DEFAULT NULL COMMENT 'Temperatura mínima ideal (°C)',
  `temperatura_max` decimal(5,2) DEFAULT NULL COMMENT 'Temperatura máxima ideal (°C)',
  `precipitacao_min` int DEFAULT NULL COMMENT 'Precipitação mínima ideal (mm)',
  `precipitacao_max` int DEFAULT NULL COMMENT 'Precipitação máxima ideal (mm)',
  `ph_min` decimal(4,2) DEFAULT NULL COMMENT 'pH mínimo ideal',
  `ph_max` decimal(4,2) DEFAULT NULL COMMENT 'pH máximo ideal',
  `profundidade_raiz` int DEFAULT NULL COMMENT 'Profundidade da raiz (cm)',
  `epoca_plantio` text COMMENT 'Época recomendada de plantio',
  `produtividade_media` decimal(10,2) DEFAULT NULL COMMENT 'Produtividade média (ton/ha)',
  `preco_medio` decimal(10,2) DEFAULT NULL COMMENT 'Preço médio de mercado (Kz/ton)',
  `imagem` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `dados_climaticos`
--

CREATE TABLE IF NOT EXISTS `dados_climaticos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_regiao` int DEFAULT NULL,
  `regiao` varchar(100) NOT NULL,
  `data` date NOT NULL,
  `temperatura_min` decimal(5,2) DEFAULT NULL,
  `temperatura_max` decimal(5,2) DEFAULT NULL,
  `precipitacao` decimal(10,2) DEFAULT NULL COMMENT 'Precipitação em mm',
  `humidade` decimal(5,2) DEFAULT NULL,
  `vento` decimal(5,2) DEFAULT NULL,
  `radiacao_solar` decimal(10,2) DEFAULT NULL,
  `fonte` varchar(50) DEFAULT 'satelite',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_regiao_data` (`regiao`,`data`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `dados_solo`
--

CREATE TABLE IF NOT EXISTS `dados_solo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produtor` int NOT NULL,
  `localizacao` varchar(255) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `data_coleta` date NOT NULL,
  `ph` decimal(4,2) DEFAULT NULL,
  `materia_organica` decimal(5,2) DEFAULT NULL,
  `nitrogenio` decimal(5,2) DEFAULT NULL,
  `fosforo` decimal(5,2) DEFAULT NULL,
  `potassio` decimal(5,2) DEFAULT NULL,
  `textura` enum('argiloso','arenoso','siltoso','franco') DEFAULT NULL,
  `profundidade` int DEFAULT NULL COMMENT 'Profundidade da amostra (cm)',
  `capacidade_campo` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produtor` (`id_produtor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico`
--

CREATE TABLE IF NOT EXISTS `historico` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_utilizador` int NOT NULL,
  `id_transporte` int DEFAULT NULL,
  `tipo_acao` varchar(50) NOT NULL,
  `descricao` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_utilizador` (`id_utilizador`),
  KEY `idx_historico_transporte` (`id_transporte`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico_produtivo`
--

CREATE TABLE IF NOT EXISTS `historico_produtivo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produtor` int NOT NULL,
  `id_cultura` int NOT NULL,
  `area_plantada` decimal(10,2) DEFAULT NULL COMMENT 'Área em hectares',
  `quantidade_produzida` decimal(10,2) DEFAULT NULL COMMENT 'Quantidade em toneladas',
  `produtividade` decimal(10,2) DEFAULT NULL COMMENT 'Produtividade (ton/ha)',
  `data_plantio` date DEFAULT NULL,
  `data_colheita` date DEFAULT NULL,
  `investimento_total` decimal(15,2) DEFAULT NULL,
  `receita_total` decimal(15,2) DEFAULT NULL,
  `lucro` decimal(15,2) DEFAULT NULL,
  `observacoes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_produtor` (`id_produtor`),
  KEY `id_cultura` (`id_cultura`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensagens`
--

CREATE TABLE IF NOT EXISTS `mensagens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_remetente` int NOT NULL,
  `id_destinatario` int NOT NULL,
  `conteudo` text NOT NULL,
  `lida` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_remetente` (`id_remetente`),
  KEY `idx_destinatario` (`id_destinatario`),
  KEY `idx_lida` (`lida`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `notificacoes`
--

CREATE TABLE IF NOT EXISTS `notificacoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_remetente` int NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `lida` tinyint(1) DEFAULT '0',
  `lida_em` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_remetente` (`id_remetente`),
  KEY `idx_usuario` (`id_usuario`),
  KEY `idx_lida` (`lida`),
  KEY `idx_tipo` (`tipo`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_empresa` int NOT NULL,
  `id_produto` int NOT NULL,
  `quantidade_solicitada` decimal(10,2) NOT NULL,
  `valor_total` decimal(15,2) NOT NULL,
  `status` enum('pendente','aprovado','em_transporte','entregue','cancelado') DEFAULT 'pendente',
  `observacao` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_produto` (`id_produto`),
  KEY `idx_empresa` (`id_empresa`),
  KEY `idx_status` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `previsoes`
--

CREATE TABLE IF NOT EXISTS `previsoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produtor` int NOT NULL,
  `tipo` enum('clima','safra','preco') NOT NULL,
  `data_previsao` date NOT NULL,
  `dados` json NOT NULL,
  `precisao` decimal(5,2) DEFAULT NULL COMMENT 'Precisão da previsão (%)',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_produtor` (`id_produtor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE IF NOT EXISTS `produtos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produtor` int NOT NULL,
  `nome` varchar(100) NOT NULL,
  `descricao` text,
  `preco_ton` decimal(15,2) NOT NULL,
  `quantidade_ton` decimal(10,2) NOT NULL,
  `unidade` varchar(20) DEFAULT 'tonelada',
  `regiao` varchar(50) DEFAULT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `status` enum('disponivel','indisponivel','vendido') DEFAULT 'disponivel',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produtor` (`id_produtor`),
  KEY `idx_status` (`status`),
  KEY `idx_regiao` (`regiao`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `recomendacoes`
--

CREATE TABLE IF NOT EXISTS `recomendacoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_produtor` int NOT NULL,
  `id_cultura` int NOT NULL,
  `data_geracao` date NOT NULL,
  `nivel_aptidao` enum('baixo','medio','alto') NOT NULL,
  `pontuacao` int DEFAULT NULL COMMENT 'Pontuação de 0 a 100',
  `motivacao` text COMMENT 'Justificativa da recomendação',
  `epoca_plantio_inicio` date DEFAULT NULL,
  `epoca_plantio_fim` date DEFAULT NULL,
  `produtividade_estimada` decimal(10,2) DEFAULT NULL COMMENT 'Ton/ha estimado',
  `rendimento_estimado` decimal(15,2) DEFAULT NULL COMMENT 'Rendimento estimado em Kz',
  `praticas_recomendadas` text,
  `status` enum('pendente','aceita','rejeitada','em_andamento') DEFAULT 'pendente',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_cultura` (`id_cultura`),
  KEY `idx_produtor` (`id_produtor`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `transportes`
--

CREATE TABLE IF NOT EXISTS `transportes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_pedido` int NOT NULL,
  `id_empresa` int NOT NULL,
  `id_produtor` int NOT NULL,
  `id_camionista` int DEFAULT NULL,
  `origem` varchar(100) NOT NULL,
  `destino` varchar(100) NOT NULL,
  `data_retirada` date DEFAULT NULL,
  `status` enum('aguardando','aceito','em_rota','entregue','cancelado') DEFAULT 'aguardando',
  `valor_frete` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_pedido` (`id_pedido`),
  KEY `id_empresa` (`id_empresa`),
  KEY `id_produtor` (`id_produtor`),
  KEY `idx_status` (`status`),
  KEY `idx_camionista` (`id_camionista`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `utilizadores`
--

CREATE TABLE IF NOT EXISTS `utilizadores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `tipo` enum('produtor','empresa','camionista','admin') NOT NULL,
  `regiao` varchar(50) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `reputacao` decimal(3,2) DEFAULT '5.00',
  `bio` text,
  `endereco` varchar(255) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `genero` enum('masculino','feminino','outro') DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `notificacoes_ativas` tinyint(1) DEFAULT '1',
  `push_token` varchar(255) DEFAULT NULL,
  `disponivel_para_frete` tinyint(1) DEFAULT '1',
  `ultima_localizacao` varchar(100) DEFAULT NULL,
  `veiculo` varchar(100) DEFAULT NULL,
  `capacidade_ton` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_tipo` (`tipo`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
