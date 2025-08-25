-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: mysql746.umbler.com:3306
-- Tempo de geração: 11-Set-2024 às 12:57
-- Versão do servidor: 5.7.38
-- versão do PHP: 7.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `atendimento3`
--
CREATE DATABASE IF NOT EXISTS `atendimento3` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `atendimento3`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `atendimento`
--

CREATE TABLE `atendimento` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `tel` varchar(20) DEFAULT NULL,
  `cep` varchar(500) DEFAULT NULL,
  `marca` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `cpf` char(14) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `endereco` varchar(255) DEFAULT NULL,
  `produto` varchar(255) DEFAULT NULL,
  `defeito` varchar(255) DEFAULT NULL,
  `is_new` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `atendimento`
--

INSERT INTO `atendimento` (`id`, `name`, `email`, `tel`, `cep`, `marca`, `status`, `cpf`, `created_at`, `endereco`, `produto`, `defeito`, `is_new`) VALUES
(1, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-08-30 10:46:26', '45454', NULL, 'IBN54, Produto nÃ£o estÃ¡ ligando e estÃ¡ fazendo um barulho estranhio', 1),
(2, 'KARINA ANDRESSA STEFANONI', 'karina.gabriel2010@gmail.com', '11973639866', '04165001', 'Continental', 'Dentro da garantia', '999.999.999-99', '2024-08-30 11:10:30', 'rua viagem ao ceu 98', NULL, '4545445', 1),
(3, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04150000', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-08-30 11:49:10', NULL, NULL, NULL, 1),
(4, 'Gabriel', 'Gabrielpstefanoni@gmail.com', '11973639866', '04165-001', 'Electrolux', 'Dentro da garantia', '987.987.957-89', '2024-09-02 08:43:10', NULL, NULL, NULL, 1),
(5, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-06 10:44:31', NULL, NULL, NULL, 1),
(6, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '555.555.555-55', '2024-09-06 10:55:38', NULL, NULL, NULL, 1),
(7, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-06 11:02:35', NULL, NULL, NULL, 1),
(8, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-06 11:08:26', NULL, NULL, NULL, 1),
(9, 'Gabriel', 'gabriel@gmail.com', '(11) 99765-4813', '09642-000', 'Electrolux', 'Dentro da garantia', '555.555.555-55', '2024-09-06 11:11:27', NULL, NULL, NULL, 1),
(10, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-06 11:16:42', NULL, NULL, 'ok', 1),
(11, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-06 11:46:52', NULL, NULL, NULL, 1),
(12, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 08:53:52', NULL, NULL, 'ok', 1),
(13, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 08:57:35', NULL, NULL, '5454', 1),
(14, 'Gabriel', 'gabriepstefanoni@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 09:00:48', NULL, NULL, 'IBN54, Produto nÃ£o estÃ¡ ligando e estÃ¡ fazendo um barulho estranhio', 1),
(15, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 09:42:00', NULL, NULL, 'IBN54, Atendimento ConclÃºido', 1),
(16, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 09:56:59', NULL, NULL, 'IBN54, Produto nÃ£o estÃ¡ ligando e estÃ¡ fazendo um barulho estranhio', 1),
(17, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 10:10:41', 'rua nossa senhora da smerces 95', NULL, 'Lave e seca nÃ£o liga', 1),
(18, 'Gabriel', 'gabriel@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 10:11:55', NULL, NULL, 'IBN54, Produto nÃ£o estÃ¡ ligando e estÃ¡ fazendo um barulho estranhio', 1),
(19, 'Gabriel Stefanoni', 'gabriepstefanoni@gmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '000.000.000-00', '2024-09-09 10:18:34', 'rua nossa senhora das mercÃªs 0995', NULL, 'IBN54, Produto nÃ£o estÃ¡ ligando e estÃ¡ fazendo um barulho estranhio', 1),
(20, 'Gabriel Passos Stefanoni ', 'Gabrielpstefanoni@gmail.com', '11997654813', '04165-001', 'Continental', 'Dentro da garantia', '518.119.248-32', '2024-09-10 08:40:57', 'Rua Nossa Senhora das mercÃªs 995 casa 01', NULL, 'NÃ£o liga', 1),
(22, 'Gabriel Stefanoni', 'gabrielgataostefanoni@hotmail.com', '11997654813', '04165001', 'Electrolux', 'Dentro da garantia', '518.119.2483-2', '2024-09-11 08:47:46', 'rua nossa senhora das mercÃªs 995 casa 01', NULL, 'NÃ£o liga', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `atendimento_historico`
--

CREATE TABLE `atendimento_historico` (
  `id` int(11) NOT NULL,
  `atendimento_id` int(11) NOT NULL,
  `acao` enum('editado','excluido') NOT NULL,
  `dados_anteriores` text,
  `data_hora` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `atendimento_historico`
--

INSERT INTO `atendimento_historico` (`id`, `atendimento_id`, `acao`, `dados_anteriores`, `data_hora`) VALUES
(1, 4, 'editado', '{\"id\":\"4\",\"name\":\"Gabriel\",\"email\":\"Gabrielpstefanoni@gmail.com\",\"tel\":\"11973639866\",\"cep\":\"04165-001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"987.987.987-39\",\"created_at\":\"2024-09-02 08:43:10\"}', '2024-09-02 11:44:07'),
(2, 10, 'editado', '{\"id\":\"10\",\"name\":\"Gabriel\",\"email\":\"gabriel@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-09-06 11:16:42\",\"endereco\":null,\"produto\":null,\"defeito\":null}', '2024-09-09 11:54:18'),
(3, 15, 'editado', '{\"id\":\"15\",\"name\":\"Gabriel\",\"email\":\"gabriel@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-09-09 09:42:00\",\"endereco\":null,\"produto\":null,\"defeito\":\"IBN54, Produto nu00e3o estu00e1 ligando e estu00e1 fazendo um barulho estranhio\"}', '2024-09-09 12:45:46'),
(4, 1, 'editado', '{\"id\":\"1\",\"name\":\"Gabriel\",\"email\":\"gabriel@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-08-30 10:46:26\",\"endereco\":null,\"produto\":null,\"defeito\":null}', '2024-09-09 12:48:31'),
(5, 1, 'editado', '{\"id\":\"1\",\"name\":\"Gabriel\",\"email\":\"gabriel@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-08-30 10:46:26\",\"endereco\":null,\"produto\":null,\"defeito\":\"IBN54, Produto nu00e3o estu00e1 ligando e estu00e1 fazendo um barulho estranhio\",\"is_new\":\"1\"}', '2024-09-09 12:54:15'),
(6, 1, 'editado', '{\"id\":\"1\",\"name\":\"Gabriel\",\"email\":\"gabriel@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-08-30 10:46:26\",\"endereco\":null,\"produto\":null,\"defeito\":\"IBN54, Produto nu00e3o estu00e1 ligando e estu00e1 fazendo um barulho estranhio\",\"is_new\":\"1\"}', '2024-09-09 13:25:29'),
(7, 19, 'editado', '{\"id\":\"19\",\"name\":\"Gabriel Stefanoni\",\"email\":\"gabriepstefanoni@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-09-09 10:18:34\",\"endereco\":\"rua nossa senhora das mercu00eas 0995\",\"produto\":null,\"defeito\":\"IBN54, Produto nu00e3o estu00e1 ligando e estu00e1 fazendo um barulho estranhio\",\"is_new\":\"1\"}', '2024-09-09 13:25:41'),
(8, 19, 'editado', '{\"id\":\"19\",\"name\":\"Gabriel Stefanoni\",\"email\":\"gabriepstefanoni@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-09-09 10:18:34\",\"endereco\":\"rua nossa senhora das mercu00eas 0995\",\"produto\":null,\"defeito\":\"IBN54, Produto nu00e3o estu00e1 ligando e estu00e1 fazendo um barulho estranhio\",\"is_new\":\"1\"}', '2024-09-10 11:35:18'),
(9, 20, 'editado', '{\"id\":\"20\",\"name\":\"Gabriel Passos Stefanoni \",\"email\":\"Gabrielpstefanoni@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165-001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"518.119.248-32\",\"created_at\":\"2024-09-10 08:40:57\",\"endereco\":\"Rua Nossa Senhora das mercu00eas 995 casa 01\",\"produto\":null,\"defeito\":\"Nu00e3o liga\",\"is_new\":\"1\"}', '2024-09-10 11:41:17'),
(12, 1, 'editado', '{\"id\":\"1\",\"name\":\"Gabriel\",\"email\":\"gabriel@gmail.com\",\"tel\":\"11997654813\",\"cep\":\"04165001\",\"marca\":\"Electrolux\",\"status\":\"Dentro da garantia\",\"cpf\":\"000.000.000-00\",\"created_at\":\"2024-08-30 10:46:26\",\"endereco\":null,\"produto\":null,\"defeito\":\"IBN54, Produto nu00e3o estu00e1 ligando e estu00e1 fazendo um barulho estranhio\",\"is_new\":\"1\"}', '2024-09-10 14:12:59'),
(13, 2, 'editado', '{\"id\":\"2\",\"name\":\"KARINA ANDRESSA STEFANONI\",\"email\":\"karina.gabriel2010@gmail.com\",\"tel\":\"11973639866\",\"cep\":\"04165001\",\"marca\":\"Continental\",\"status\":\"Dentro da garantia\",\"cpf\":\"999.999.999-99\",\"created_at\":\"2024-08-30 11:10:30\",\"endereco\":null,\"produto\":null,\"defeito\":null,\"is_new\":\"1\"}', '2024-09-10 15:35:25');

-- --------------------------------------------------------

--
-- Estrutura da tabela `historico`
--

CREATE TABLE `historico` (
  `id` int(11) NOT NULL,
  `atendimento_id` int(11) NOT NULL,
  `acao` enum('edição','exclusão') NOT NULL,
  `data_acao` datetime NOT NULL,
  `descricao` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `role`) VALUES
(0, 'admin', 'electrolux2024', 'admin');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `atendimento`
--
ALTER TABLE `atendimento`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `atendimento_historico`
--
ALTER TABLE `atendimento_historico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `atendimento_id` (`atendimento_id`);

--
-- Índices para tabela `historico`
--
ALTER TABLE `historico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `atendimento_id` (`atendimento_id`);

--
-- Índices para tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `atendimento`
--
ALTER TABLE `atendimento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `atendimento_historico`
--
ALTER TABLE `atendimento_historico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `historico`
--
ALTER TABLE `historico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `atendimento_historico`
--
ALTER TABLE `atendimento_historico`
  ADD CONSTRAINT `atendimento_historico_ibfk_1` FOREIGN KEY (`atendimento_id`) REFERENCES `atendimento` (`id`);

--
-- Limitadores para a tabela `historico`
--
ALTER TABLE `historico`
  ADD CONSTRAINT `historico_ibfk_1` FOREIGN KEY (`atendimento_id`) REFERENCES `atendimento` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
