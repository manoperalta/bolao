-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 01/11/2025 às 19:53
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bolao_system`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `estatisticas_sessao`
--

CREATE TABLE `estatisticas_sessao` (
  `id` int(11) NOT NULL,
  `sessao_id` int(11) NOT NULL,
  `ttt_acumulado` int(11) DEFAULT 0,
  `jogos_jogados` int(11) DEFAULT 0,
  `media_geral` decimal(10,2) DEFAULT 0.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `estatisticas_sessao`
--

INSERT INTO `estatisticas_sessao` (`id`, `sessao_id`, `ttt_acumulado`, `jogos_jogados`, `media_geral`, `updated_at`) VALUES
(1, 1, 5, 1, 5.00, '2025-10-19 23:26:45'),
(2, 1, 15, 2, 7.50, '2025-10-20 00:12:00'),
(3, 1, 10, 1, 10.00, '2025-10-20 00:40:05'),
(4, 2, 15, 1, 15.00, '2025-10-20 00:51:56'),
(5, 3, 45, 1, 45.00, '2025-10-20 01:06:31'),
(6, 4, 54, 1, 54.00, '2025-10-20 01:09:17'),
(7, 5, 45, 1, 45.00, '2025-10-20 02:01:56'),
(8, 6, 21, 1, 21.00, '2025-10-20 02:09:31'),
(9, 7, 65, 1, 65.00, '2025-11-01 13:52:18');

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogadores`
--

CREATE TABLE `jogadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `jogadores`
--

INSERT INTO `jogadores` (`id`, `nome`, `user_id`, `created_at`) VALUES
(1, 'João Silva', NULL, '2025-10-19 23:23:55'),
(2, 'Maria Santos', NULL, '2025-10-19 23:23:55'),
(3, 'Pedro Oliveira', NULL, '2025-10-19 23:23:55'),
(4, 'João Silva', NULL, '2025-10-19 23:24:15'),
(5, 'Maria Santos', NULL, '2025-10-19 23:24:15'),
(6, 'Pedro Oliveira', NULL, '2025-10-19 23:24:15'),
(7, 'João Silva', NULL, '2025-10-19 23:24:41'),
(8, 'Maria Santos', NULL, '2025-10-19 23:24:41'),
(9, 'Pedro Oliveira', NULL, '2025-10-19 23:24:41'),
(10, 'JONATHAS MARTINELLI PERALTA', 1, '2025-10-19 23:26:45'),
(11, 'Issac Newton', 2, '2025-10-20 00:51:56'),
(12, 'UserBolao16', 3, '2025-10-20 01:06:31'),
(13, 'UserBolao23', 4, '2025-10-20 01:09:17');

-- --------------------------------------------------------

--
-- Estrutura para tabela `jogos`
--

CREATE TABLE `jogos` (
  `id` int(11) NOT NULL,
  `sessao_id` int(11) NOT NULL,
  `numero_jogo` int(11) NOT NULL,
  `exp_cancha1` int(11) DEFAULT NULL,
  `exp_cancha2` int(11) DEFAULT NULL,
  `exp_cancha3` int(11) DEFAULT NULL,
  `exp_cancha4` int(11) DEFAULT NULL,
  `cancha1_jog1` int(11) DEFAULT 0,
  `cancha1_jog2` int(11) DEFAULT 0,
  `cancha1_jog3` int(11) DEFAULT 0,
  `cancha1_jog4` int(11) DEFAULT 0,
  `cancha1_jog5` int(11) DEFAULT 0,
  `cancha2_jog1` int(11) DEFAULT 0,
  `cancha2_jog2` int(11) DEFAULT 0,
  `cancha2_jog3` int(11) DEFAULT 0,
  `cancha2_jog4` int(11) DEFAULT 0,
  `cancha2_jog5` int(11) DEFAULT 0,
  `cancha3_jog1` int(11) DEFAULT 0,
  `cancha3_jog2` int(11) DEFAULT 0,
  `cancha3_jog3` int(11) DEFAULT 0,
  `cancha3_jog4` int(11) DEFAULT 0,
  `cancha3_jog5` int(11) DEFAULT 0,
  `cancha4_jog1` int(11) DEFAULT 0,
  `cancha4_jog2` int(11) DEFAULT 0,
  `cancha4_jog3` int(11) DEFAULT 0,
  `cancha4_jog4` int(11) DEFAULT 0,
  `cancha4_jog5` int(11) DEFAULT 0,
  `subtotal_cancha1` int(11) DEFAULT 0,
  `subtotal_cancha2` int(11) DEFAULT 0,
  `subtotal_cancha3` int(11) DEFAULT 0,
  `subtotal_cancha4` int(11) DEFAULT 0,
  `total_canchas12` int(11) DEFAULT 0,
  `total_canchas34` int(11) DEFAULT 0,
  `tt_total` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `jogos`
--

INSERT INTO `jogos` (`id`, `sessao_id`, `numero_jogo`, `exp_cancha1`, `exp_cancha2`, `exp_cancha3`, `exp_cancha4`, `cancha1_jog1`, `cancha1_jog2`, `cancha1_jog3`, `cancha1_jog4`, `cancha1_jog5`, `cancha2_jog1`, `cancha2_jog2`, `cancha2_jog3`, `cancha2_jog4`, `cancha2_jog5`, `cancha3_jog1`, `cancha3_jog2`, `cancha3_jog3`, `cancha3_jog4`, `cancha3_jog5`, `cancha4_jog1`, `cancha4_jog2`, `cancha4_jog3`, `cancha4_jog4`, `cancha4_jog5`, `subtotal_cancha1`, `subtotal_cancha2`, `subtotal_cancha3`, `subtotal_cancha4`, `total_canchas12`, `total_canchas34`, `tt_total`, `created_at`) VALUES
(1, 1, 1, 1, 0, 0, 0, 1, 1, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 5, 0, 0, 0, 5, 0, 5, '2025-10-19 23:26:45'),
(2, 1, 1, 2, 0, 0, 0, 2, 2, 2, 2, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 10, 0, 0, 0, 10, 0, 10, '2025-10-20 00:12:00'),
(3, 4, 1, 0, 5, 5, 0, 0, 0, 0, 0, 0, 5, 5, 5, 5, 5, 5, 5, 5, 5, 9, 0, 0, 0, 0, 0, 0, 25, 29, 0, 25, 29, 54, '2025-10-20 01:09:17'),
(4, 6, 1, 0, 4, 0, 4, 0, 0, 0, 0, 0, 4, 0, 7, 0, 0, 0, 0, 0, 0, 0, 4, 0, 6, 0, 0, 0, 11, 0, 10, 11, 10, 21, '2025-10-20 02:09:31');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sessoes`
--

CREATE TABLE `sessoes` (
  `id` int(11) NOT NULL,
  `jogador_id` int(11) NOT NULL,
  `local_jogo` varchar(100) NOT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `modalidade` enum('Solo','Time') DEFAULT 'Solo',
  `nome_time` varchar(100) DEFAULT NULL,
  `data_jogo` date NOT NULL,
  `hora_jogo` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `sessoes`
--

INSERT INTO `sessoes` (`id`, `jogador_id`, `local_jogo`, `cidade`, `modalidade`, `nome_time`, `data_jogo`, `hora_jogo`, `created_at`) VALUES
(1, 10, 'CLube do Comercio', 'Montenegro', 'Time', 'CNB', '2025-10-20', '01:26:45', '2025-10-19 23:26:45'),
(2, 11, 'CLube do Comercio', 'Montenegro', 'Solo', NULL, '2025-10-20', '02:51:56', '2025-10-20 00:51:56'),
(3, 12, 'Clube Uniao', 'Santa Cruz', 'Time', 'Boloes Roxos', '2025-10-20', '03:06:31', '2025-10-20 01:06:31'),
(4, 13, 'Clube Belinha', 'Marmore', 'Solo', NULL, '2025-10-20', '03:09:17', '2025-10-20 01:09:17'),
(5, 13, 'Clube Belinha', 'Montenegro', 'Solo', NULL, '2025-10-20', '04:01:56', '2025-10-20 02:01:56'),
(6, 13, 'CLube do Comercio', 'Montenegro', 'Solo', NULL, '2025-10-20', '04:09:31', '2025-10-20 02:09:31'),
(7, 10, 'CLube do Comercio', 'Montenegro', 'Time', 'CNB', '2025-11-01', '14:52:18', '2025-11-01 13:52:18');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `terms_accepted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `address`, `cpf`, `email`, `phone`, `password`, `terms_accepted`, `created_at`) VALUES
(1, 'JONATHAS MARTINELLI PERALTA', 'Rua Capitao Cruz', '00553202014', 'h4.gratis@gmail.com', '(51) 98171-7498', '$2y$10$tN8m6Mvt./SJbyZidJ3REuhrE5dLyvLyZAQK4wHFqtqWuwXlQJdCu', 1, '2025-10-19 23:25:52'),
(2, 'Issac Newton', 'Rua Capitao Cruz', '00553202011', 'devser.mano@gmail.com', '(51) 98171-7498', '$2y$10$xwjHbvmV2nIzpu3qAaJIlewd2T9WLDxwU7etbzGX2J66yMCpV9.Vq', 1, '2025-10-20 00:51:08'),
(3, 'UserBolao16', 'Ramiro', '00910001920', 'rigamaral001@gmail.com', '(51) 98171-7498', '$2y$10$GpnSKpe4u4BHfU5uYirljunuQ0gtnSKUo9zY6zGBZ0fxr0GU7fQZG', 1, '2025-10-20 01:05:00'),
(4, 'UserBolao23', 'Joao Pessoa', '90929098099', 'rigamaral002@gmail.com', '(51) 98171-7498', '$2y$10$k9bDfSq/f37iyYr2fooyQOQCTbchP1R8FDySfPeHxnrQ4sjzeRaem', 1, '2025-10-20 01:07:55');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `estatisticas_sessao`
--
ALTER TABLE `estatisticas_sessao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessao_id` (`sessao_id`);

--
-- Índices de tabela `jogadores`
--
ALTER TABLE `jogadores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Índices de tabela `jogos`
--
ALTER TABLE `jogos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessao_id` (`sessao_id`);

--
-- Índices de tabela `sessoes`
--
ALTER TABLE `sessoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jogador_id` (`jogador_id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `estatisticas_sessao`
--
ALTER TABLE `estatisticas_sessao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `jogadores`
--
ALTER TABLE `jogadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `jogos`
--
ALTER TABLE `jogos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `sessoes`
--
ALTER TABLE `sessoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `estatisticas_sessao`
--
ALTER TABLE `estatisticas_sessao`
  ADD CONSTRAINT `estatisticas_sessao_ibfk_1` FOREIGN KEY (`sessao_id`) REFERENCES `sessoes` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `jogadores`
--
ALTER TABLE `jogadores`
  ADD CONSTRAINT `jogadores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `jogos`
--
ALTER TABLE `jogos`
  ADD CONSTRAINT `jogos_ibfk_1` FOREIGN KEY (`sessao_id`) REFERENCES `sessoes` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `sessoes`
--
ALTER TABLE `sessoes`
  ADD CONSTRAINT `sessoes_ibfk_1` FOREIGN KEY (`jogador_id`) REFERENCES `jogadores` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
