-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 15/12/2026 às 13:59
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
-- Banco de dados: `bd_conexaocidadao`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_reclamacoesa`
--

CREATE TABLE `tb_reclamacoesa` (
  `id_reclamacao` int(11) NOT NULL,
  `protocolo` int(11) NOT NULL,
  `senha` varchar(8) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `assunto` varchar(255) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `sugestao` text DEFAULT NULL,
  `bairro` varchar(200) DEFAULT NULL,
  `rua` varchar(200) DEFAULT NULL,
  `complemento` text DEFAULT NULL,
  `foto` text DEFAULT NULL,
  `dataInicial` timestamp NOT NULL DEFAULT current_timestamp(),
  `dataFinal` timestamp NULL DEFAULT current_timestamp(),
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_reclamacoesa`
--

INSERT INTO `tb_reclamacoesa` (`id_reclamacao`, `protocolo`, `senha`, `categoria`, `assunto`, `descricao`, `sugestao`, `bairro`, `rua`, `complemento`, `foto`, `dataInicial`, `dataFinal`, `status`) VALUES
(1, 1, '123asd', 'Água', 'ruim', 'água ruim', 'que fique boa', 'centro', 'a minha', NULL, NULL, '2026-11-27 13:51:22', NULL, 'Encaminhada'),
(2, 2, '98', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 14:07:31', '2026-11-27 14:07:31', ''),
(3, 3, '789456', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-27 14:08:06', NULL, 'Encaminhada'),
(4, 4, '456123', 'Limpeza', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-01 12:41:01', NULL, 'iniciada'),
(5, 5, '456123', 'Limpeza', 'teste', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-01 12:45:11', '2026-12-01 12:45:11', 'iniciada'),
(6, 6, '456123', 'Limpeza', 'teste2', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-01 12:46:47', NULL, 'iniciada'),
(7, 7, '654321', 'Limpeza pública', 'tem um buraco na minha rua', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-01 13:21:23', NULL, 'Iniciada'),
(8, 8, '654321', 'Limpeza pública', 'tá ruim', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 10:56:15', NULL, 'Iniciada'),
(9, 9, 'urRsjxbA', 'Saúde', 'Falta de medicamento', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 12:21:25', NULL, 'Iniciada'),
(10, 10, 'kSfUt7R2', 'Educação', 'Falta de livros', 'Falta de livros de matemática', 'Compra', '', '', '', NULL, '2026-12-02 12:55:00', NULL, 'Iniciada'),
(11, 11, 'irciNpZe', 'Limpeza pública', 'sfsafsaf', '', '', '', '', '', 'fotos/6b1029aedcd48.png', '2026-12-02 14:22:38', NULL, 'Iniciada'),
(12, 12, '6eifZro1', 'Educação', 'falta de vagas para matrículas', '', '', '', '', '', 'fotos/6b1fc7da7e13f.', '2026-12-14 10:41:30', NULL, 'Iniciada'),
(13, 13, 'dGFQARYk', 'Saúde', 'o posto de saúde é muito longe', '', 'mudar o posto para perto da minha casa', '', '', '', 'fotos/6b1ffb24f03bd.jpg', '2026-12-14 14:20:20', NULL, 'Iniciada'),
(14, 14, 'kWvKNHpX', 'Iluminação Pública', 'asd', '', '', '', '', '', 'fotos/6b211754a7e85.', '2026-12-15 10:32:52', NULL, 'Iniciada'),
(15, 15, 'GnIowBVE', 'Limpeza pública', 'poi', '', '', '', '', '', 'fotos/6b211792dc546.', '2026-12-15 10:33:54', NULL, 'Iniciada'),
(16, 16, 'dIQMM9bu', 'Limpeza pública', 'ert', '', '', '', '', '', 'fotos/6b2118ea6b663.', '2026-12-15 10:39:38', NULL, 'Iniciada'),
(17, 17, 'JEsy5zZw', 'Limpeza pública', 'edc', '', '', '', '', '', 'fotos/6b21190192cf5.', '2026-12-15 10:40:01', NULL, 'Iniciada'),
(18, 18, 'l5aJ54SU', 'Limpeza pública', 'wsx', '', '', '', '', '', 'fotos/6b2119149ae75.', '2026-12-15 10:40:20', NULL, 'Iniciada'),
(19, 19, 'BfgYVGax', 'Limpeza pública', 'ijb', '', '', '', '', '', 'fotos/6b211a78549ac.', '2026-12-15 10:46:16', NULL, 'Iniciada'),
(20, 20, 'SAFoUQZa', 'Limpeza pública', 'efv', '', '', '', '', '', 'fotos/6b211ace1d99d.', '2026-12-15 10:47:42', NULL, 'Iniciada'),
(21, 21, 'uyIzRIte', 'Limpeza pública', 'esz', '', '', '', '', '', 'fotos/6b211b1ab52e1.', '2026-12-15 10:48:58', NULL, 'Iniciada'),
(22, 22, 'WmCAHeDe', 'Limpeza pública', 'okn', '', '', '', '', '', 'fotos/6b211b70be054.', '2026-12-15 10:50:24', NULL, 'Iniciada'),
(23, 23, '3ceLYjDs', 'Limpeza pública', 'uhv', '', '', '', '', '', 'fotos/6b211bb63ac1e.', '2026-12-15 10:51:34', NULL, 'Iniciada'),
(24, 24, 'mFp3GScJ', 'Limpeza pública', 'uhb', '', '', '', '', '', 'fotos/6b211be030e3a.', '2026-12-15 10:52:16', NULL, 'Iniciada'),
(25, 25, 'yoMzsl1y', 'Limpeza pública', 'plm', '', '', '', '', '', 'fotos/6b211c17e280f.', '2026-12-15 10:53:11', NULL, 'Iniciada'),
(26, 26, 'wexLLqyg', 'Limpeza pública', 'çlk', '', '', '', '', '', 'fotos/6b211c33e6d5e.', '2026-12-15 10:53:39', NULL, 'Iniciada'),
(27, 27, '3OOnSHik', 'Limpeza pública', 'ert', '', '', '', '', '', 'fotos/6b211c57e3950.', '2026-12-15 10:54:15', NULL, 'Iniciada'),
(28, 28, 'sDUppQIf', 'Limpeza pública', 'wsz', '', '', '', '', '', 'fotos/6b2122036a86e.', '2026-12-15 11:18:27', NULL, 'Iniciada'),
(29, 29, 'tBft86Rd', 'Limpeza pública', 'okm', '', '', '', '', '', 'fotos/6b21225acacd2.', '2026-12-15 11:19:54', NULL, 'Iniciada'),
(30, 30, 'sJr6Ydhl', 'Limpeza pública', 'okn', '', '', '', '', '', 'fotos/6b2127a463a17.', '2026-12-15 11:42:28', NULL, 'Iniciada'),
(31, 31, 'acXTnd7Z', 'Limpeza pública', 'rdc', '', '', '', '', '', 'fotos/6b2127f4b5c6f.', '2026-12-15 11:43:48', NULL, 'Iniciada');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_servidores`
--

CREATE TABLE `tb_servidores` (
  `id_servidor` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(60) NOT NULL,
  `categoria` varchar(150) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_servidores`
--

INSERT INTO `tb_servidores` (`id_servidor`, `nome`, `email`, `senha`, `categoria`, `status`) VALUES
(1, 'João', 'joao@gmail.com', '$2y$10$HQYQ8LZ2tI3v1z6zxjxyRufHtH0.5dyz0F8hSgaOtizPTEHkFQ5I.', 'Iluminação pública', ''),
(2, 'Pedro', 'pedro@gmail.com', '$2y$10$2AZ.atQURV3TTRExJ3UOmuHrkbBq2sPomeqOtfntcq2YA40i/ll8.', 'Iluminação pública', 'Ativo'),
(4, 'Ana', 'ana@gmail.com', '$2y$10$RqOaR9W6Y.AIrsdL7WL3SeX6n.ZAFXuoodfHOl3Mwuiv9HM3la4TW', 'Moderador', 'Ativo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_usuarios`
--

CREATE TABLE `tb_usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `cpf` varchar(11) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `notificacao` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_usuarios`
--

INSERT INTO `tb_usuarios` (`id_usuario`, `nome`, `cpf`, `email`, `senha`, `notificacao`) VALUES
(1, 'Zé', '12345678998', 'ze@email.com', 'qwert', 1),
(2, 'Maria', '12345678999', 'maria@email.com', 'qwert', 1),
(3, 'Eu', '32165498778', 'eu@gmail.com', '$2y$10$.4oUm49ukvK.N9v7Y9Sp/OiQNvw9JKG.r.xjRVLmWMCWOFfHxUAlm', 1),
(4, 'ana', '12345678512', 'ana@gmail.com', '$2y$10$YmIGcCpWM5Cab8G15ilXe.LKC9/yAQemU4gwOEMbCPjgGxXrPUSNm', 1),
(5, 'Osmarina', '95135745632', 'osmarina@gmail.com', '$2y$10$TMOPG2nFgQbIu9HR6RNPseeiDveraVCFfvKexHdWY9/dcLl4mWRhu', 1),
(6, 'Toin', '12345685278', 'toin@gmail.com', '$2y$10$ALnorOGJQOW0nngXfwmCzO7B9YRYNtFA71j1tyb34yhbTw1YClMKa', 0),
(7, 'valdiquesorian', '75365415932', 'valdiquesorian@gmail.com', '$2y$10$b7nrwVPF83Ch0YIacbJgvexyUesBb3bmZoG3c.l5thmF4NC.93hiq', 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tb_reclamacoesa`
--
ALTER TABLE `tb_reclamacoesa`
  ADD PRIMARY KEY (`id_reclamacao`),
  ADD UNIQUE KEY `ProtocoloUnique` (`protocolo`);

--
-- Índices de tabela `tb_servidores`
--
ALTER TABLE `tb_servidores`
  ADD PRIMARY KEY (`id_servidor`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `cpf unico` (`cpf`),
  ADD UNIQUE KEY `email unico` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_reclamacoesa`
--
ALTER TABLE `tb_reclamacoesa`
  MODIFY `id_reclamacao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de tabela `tb_servidores`
--
ALTER TABLE `tb_servidores`
  MODIFY `id_servidor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
