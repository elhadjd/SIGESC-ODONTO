-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16/02/2026 às 23:56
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
-- Banco de dados: `testando`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `configuracoes_sistema`
--

CREATE TABLE `configuracoes_sistema` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `formato_fatura` varchar(255) NOT NULL DEFAULT 'A4',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `consultas`
--

CREATE TABLE `consultas` (
  `id` bigint(30) NOT NULL,
  `id_marcacao` bigint(30) NOT NULL,
  `id_funcionario` int(11) DEFAULT NULL,
  `consulta_status` tinyint(1) DEFAULT NULL,
  `fumante_status` tinyint(1) DEFAULT NULL,
  `alcoolico_status` tinyint(1) DEFAULT NULL,
  `diabetico_status` tinyint(1) DEFAULT NULL,
  `hipertenso_status` tinyint(1) DEFAULT NULL,
  `gravida_status` tinyint(1) DEFAULT NULL,
  `alergico_status` tinyint(1) DEFAULT NULL,
  `desc_alergia` varchar(200) DEFAULT NULL,
  `doenca_status` tinyint(1) DEFAULT NULL,
  `desc_doenca` varchar(200) DEFAULT NULL,
  `queija_principal` varchar(200) DEFAULT NULL,
  `exame_fisico` varchar(200) DEFAULT NULL,
  `planejamento` varchar(200) DEFAULT NULL,
  `medico` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `consultas`
--

INSERT INTO `consultas` (`id`, `id_marcacao`, `id_funcionario`, `consulta_status`, `fumante_status`, `alcoolico_status`, `diabetico_status`, `hipertenso_status`, `gravida_status`, `alergico_status`, `desc_alergia`, `doenca_status`, `desc_doenca`, `queija_principal`, `exame_fisico`, `planejamento`, `medico`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'pffk', 'çwp', 'wo', 'Inocêncio', '2025-10-29 16:54:29', '2025-10-29 16:54:29'),
(2, 3, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'lkdf', 'ç', 'jd', 'Emilia Pimenta', '2025-10-29 17:09:45', '2025-10-29 17:09:45'),
(3, 4, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'ofoi', 'poe', 'pw', 'Emilia Pimenta', '2025-10-30 04:06:08', '2025-10-30 04:06:08'),
(4, 2, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'j', 'l', 's', 'Emilia Pimenta', '2025-11-03 15:25:17', '2025-11-03 15:25:17'),
(5, 6, NULL, 1, 1, 1, 0, 0, 1, 0, NULL, 0, NULL, 'b', 'a', 'c', 'Inocêncio', '2025-11-03 15:37:31', '2025-11-03 15:37:31'),
(6, 5, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 's', 'we', 'e', 'Inocêncio', '2025-11-08 14:09:30', '2025-11-08 14:09:30'),
(7, 9, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 's', 'xe', 'e', 'Inocêncio', '2025-11-08 14:40:42', '2025-11-08 14:40:42'),
(8, 8, NULL, 1, 0, 1, 1, 0, 0, 0, NULL, 0, NULL, 'o', 'q', 'm', 'Carolina Albano', '2025-11-10 12:55:35', '2025-11-10 12:55:35'),
(9, 10, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'n', 'l', 'q', 'Inocêncio', '2025-11-11 06:36:58', '2025-11-11 06:36:58'),
(10, 11, NULL, 1, 0, 1, 1, 0, 1, 0, NULL, 0, NULL, 'd', 'a', 'g', 'Inocêncio', '2025-11-12 05:47:22', '2025-11-12 05:47:22'),
(11, 7, NULL, 1, 0, 1, 0, 0, 0, 0, NULL, 0, NULL, 'f', 'c', 't', 'Inocêncio', '2025-11-12 15:10:48', '2025-11-12 15:10:48'),
(12, 12, NULL, 1, 0, 1, 0, 0, 0, 0, NULL, 0, NULL, 'b', 'z', 'r', 'Inocêncio', '2025-11-12 15:17:08', '2025-11-12 15:17:08'),
(13, 13, NULL, 1, 1, 1, 1, 0, 0, 0, NULL, 0, NULL, 'r', 's', 'z', 'Inocêncio', '2025-11-12 15:40:39', '2025-11-12 15:40:39'),
(14, 14, NULL, 1, 0, 1, 0, 0, 0, 0, NULL, 0, NULL, 's', 'p', 'f', 'Inocêncio', '2025-11-12 15:54:54', '2025-11-12 15:54:54'),
(15, 15, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'k', 'l', 'd', 'Inocêncio', '2025-11-12 16:02:57', '2025-11-12 16:02:57'),
(16, 16, NULL, 1, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'Odontalgia', NULL, NULL, 'Inocêncio', '2025-11-13 15:46:29', '2025-11-13 15:46:29'),
(17, 20, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'y', 'g', 'r', 'Inocêncio', '2025-12-29 23:04:16', '2025-12-29 23:04:16'),
(18, 20, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'f', 's', 'n', 'Inocêncio', '2025-12-29 23:26:23', '2025-12-29 23:26:23'),
(19, 21, NULL, 0, 0, 1, 1, 1, 1, 0, NULL, 0, NULL, 'Dente', 'Bom fisico', 'Todos', 'Carolina Albano', '2025-12-29 23:38:19', '2025-12-29 23:38:19'),
(20, 19, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio', '2025-12-30 07:35:32', '2025-12-30 07:35:32'),
(21, 18, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'g', 'd', 'n', 'Inocêncio', '2025-12-30 08:05:37', '2025-12-30 08:05:37'),
(22, 22, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 's', 'd', 'j', 'Inocêncio', '2026-01-05 13:46:50', '2026-01-05 13:46:50'),
(23, 23, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'Cencio', 'Cencio', 'Cencio', 'Inocêncio', '2026-01-13 12:26:03', '2026-01-13 12:26:03'),
(24, 23, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio', '2026-01-13 14:44:13', '2026-01-13 14:44:13'),
(25, 24, NULL, 1, 0, 0, 1, 1, 0, 0, NULL, 0, NULL, 'Dor de dente excesiva', 'Nenhum', 'Nenhum', 'Inocêncio', '2026-01-13 16:01:52', '2026-01-13 16:01:52'),
(26, 25, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'Cabeça', 'Nenhum', 'Nenhum', 'Inocêncio', '2026-01-13 16:05:50', '2026-01-13 16:05:50'),
(27, 25, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'd', 'z', 'y', 'Inocêncio Jairo 1', '2026-01-14 21:12:15', '2026-01-14 21:12:15'),
(28, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'dor de dente', 'normal', 'observação', 'Inocêncio Jairo 1', '2026-01-15 14:50:51', '2026-01-15 14:50:51'),
(29, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-15 14:52:42', '2026-01-15 14:52:42'),
(30, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-17 12:45:54', '2026-01-17 12:45:54'),
(31, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-17 12:47:21', '2026-01-17 12:47:21'),
(32, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-17 12:48:13', '2026-01-17 12:48:13'),
(33, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-17 12:50:36', '2026-01-17 12:50:36'),
(34, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-19 14:50:19', '2026-01-19 14:50:19'),
(35, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-19 15:41:53', '2026-01-19 15:41:53'),
(36, 26, NULL, 1, 0, 1, 1, 0, 1, 0, NULL, 0, NULL, 'Aldemira', 'Aldemira', 'Aldemira', 'Inocêncio Jairo 1', '2026-01-19 15:48:31', '2026-01-19 15:48:31'),
(37, 26, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'cencio', 'cencio', 'cencio', 'Inocêncio Jairo 1', '2026-01-19 16:22:57', '2026-01-19 16:22:57'),
(38, 27, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'c', 'c', 'x', 'Inocêncio Jairo 1', '2026-01-19 16:33:05', '2026-01-19 16:33:05'),
(39, 27, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'c', 'c', 'x', 'Inocêncio Jairo 1', '2026-01-19 16:33:34', '2026-01-19 16:33:34'),
(40, 28, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'b', 'v', 'c', 'Inocêncio Jairo 1', '2026-01-19 16:39:29', '2026-01-19 16:39:29'),
(41, 28, NULL, 0, 1, 1, 1, 1, 0, 0, NULL, 0, NULL, 'bum', 'bum', 'bum', 'Inocêncio Jairo 1', '2026-01-19 16:46:39', '2026-01-19 16:46:39'),
(42, 28, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-19 17:26:51', '2026-01-19 17:26:51'),
(43, 28, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-19 17:27:03', '2026-01-19 17:27:03'),
(44, 25, NULL, 1, 1, 1, 1, 1, 0, 0, NULL, 0, NULL, 'v', 's', 'p', 'Inocêncio Jairo 1', '2026-01-19 18:20:30', '2026-01-19 18:20:30'),
(45, 25, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-19 18:23:33', '2026-01-19 18:23:33'),
(46, 29, NULL, 1, 1, 1, 1, 1, 0, 0, NULL, 0, NULL, 'be', 'be', 'qw', 'Inocêncio Jairo 1', '2026-01-19 21:13:05', '2026-01-19 21:13:05'),
(47, 29, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Jairo 1', '2026-01-19 22:10:54', '2026-01-19 22:10:54'),
(48, 29, NULL, 1, 0, 0, 0, 1, 0, 0, NULL, 0, NULL, 's', 't', 'y', 'Inocêncio Jairo 1', '2026-01-29 04:58:30', '2026-01-29 04:58:30'),
(49, 25, NULL, 0, 0, 1, 0, 0, 1, 0, NULL, 0, NULL, 'e', 'f', 'y', 'Inocêncio Jairo 1', '2026-01-29 05:52:02', '2026-01-29 05:52:02'),
(50, 30, NULL, 1, 0, 0, 0, 1, 0, 0, NULL, 0, NULL, 'Tudo', 'Tudo', 'tudo', 'Inocêncio Jairo 1', '2026-01-30 04:43:20', '2026-01-30 04:43:20'),
(51, 31, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, 'v', 'f', 'd', 'Inocêncio Jairo 1', '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(52, 33, NULL, 1, 0, 1, 1, 0, 0, 0, NULL, 0, NULL, 'Nada', 'Nada', 'NADA', 'Inocêncio Jairo 1', '2026-01-30 11:26:05', '2026-01-30 11:26:05'),
(53, 32, NULL, 0, 0, 1, 0, 1, 0, 0, NULL, 0, NULL, 't', 'e', 'g', 'Inocêncio Jairo 1', '2026-01-30 11:59:43', '2026-01-30 11:59:43'),
(54, 34, NULL, 1, 0, 1, 1, 0, 1, 0, NULL, 0, NULL, 'Cabeça', 'Cabeça', 'Cabeça', 'Inocêncio Jairo 1', '2026-01-30 12:19:14', '2026-01-30 12:19:14'),
(55, 35, NULL, 1, 1, 1, 0, 0, 1, 0, NULL, 0, NULL, 'Dor de dente', 'Dor de dente', 'Dor de dente', 'Inocêncio Jairo 1', '2026-01-30 12:35:29', '2026-01-30 12:35:29'),
(56, 36, NULL, 1, 0, 1, 1, 0, 0, 0, NULL, 0, NULL, 'jhdhhndf', 'rttttttt', 'errttr', 'Inocêncio Jairo 1', '2026-02-05 13:08:55', '2026-02-05 13:08:55'),
(57, 37, NULL, 0, 0, 1, 0, 0, 0, 0, NULL, 0, NULL, 'errt', 'ety', 'iio', 'Inocêncio Bumba', '2026-02-05 13:16:32', '2026-02-05 13:16:32'),
(58, 38, NULL, 1, 1, 1, 0, 0, 0, 0, NULL, 0, NULL, 'sffdf', 'fg', 'uyy', 'Inocêncio Bumba', '2026-02-05 13:25:49', '2026-02-05 13:25:49'),
(59, 39, NULL, 1, 1, 0, 0, 1, 0, 0, NULL, 0, NULL, 'ggh', 'dfdf', 'dfdf', 'Inocêncio Bumba', '2026-02-05 13:28:16', '2026-02-05 13:28:16'),
(60, 40, NULL, 0, 0, 0, 0, 1, 0, 0, NULL, 0, NULL, 't', 'r', 't', 'Inocêncio Bumba', '2026-02-05 14:20:16', '2026-02-05 14:20:16'),
(61, 41, NULL, 1, 1, 0, 0, 1, 0, 0, NULL, 0, NULL, 'u', 'i', 'g', 'Inocêncio Bumba', '2026-02-05 15:07:39', '2026-02-05 15:07:39'),
(62, 42, NULL, 1, 0, 1, 0, 0, 0, 0, NULL, 0, NULL, 'tr', 'w', 'y', 'Inocêncio Bumba', '2026-02-05 15:32:08', '2026-02-05 15:32:08'),
(63, 43, NULL, 1, 0, 1, 0, 0, 0, 0, NULL, 0, NULL, 'd', 'r', 'e', 'Inocêncio Bumba', '2026-02-09 16:46:35', '2026-02-09 16:46:35'),
(64, 44, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-12 20:17:31', '2026-02-12 20:17:31'),
(65, 45, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-13 15:32:43', '2026-02-13 15:32:43'),
(66, 46, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-13 16:00:20', '2026-02-13 16:00:20'),
(67, 47, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-13 16:13:38', '2026-02-13 16:13:38'),
(68, 48, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-13 16:18:46', '2026-02-13 16:18:46'),
(69, 49, NULL, 1, 0, 1, 0, 0, 0, 0, NULL, 0, NULL, 't', 'e', 'lkj', 'Inocêncio Bumba', '2026-02-13 16:24:55', '2026-02-13 16:24:55'),
(70, 50, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 04:03:43', '2026-02-14 04:03:43'),
(71, 52, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 04:22:17', '2026-02-14 04:22:17'),
(72, 53, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 04:51:02', '2026-02-14 04:51:02'),
(73, 51, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 05:05:33', '2026-02-14 05:05:33'),
(74, 54, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 05:35:06', '2026-02-14 05:35:06'),
(75, 55, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 05:49:20', '2026-02-14 05:49:20'),
(76, 58, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 05:58:10', '2026-02-14 05:58:10'),
(77, 59, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 07:30:46', '2026-02-14 07:30:46'),
(78, 60, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 08:06:15', '2026-02-14 08:06:15'),
(79, 61, NULL, 0, 1, 1, 0, 1, 0, 0, NULL, 0, NULL, 'Cencio', 'Bumba', 'Inocencio', 'Inocêncio Bumba', '2026-02-14 14:05:32', '2026-02-14 14:05:32'),
(80, 62, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 14:14:07', '2026-02-14 14:14:07'),
(81, 63, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 14:25:17', '2026-02-14 14:25:17'),
(82, 64, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-14 14:40:56', '2026-02-14 14:40:56'),
(83, 57, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 14:06:49', '2026-02-16 14:06:49'),
(84, 65, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 14:36:02', '2026-02-16 14:36:02'),
(85, 66, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 14:39:41', '2026-02-16 14:39:41'),
(86, 67, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 14:49:38', '2026-02-16 14:49:38'),
(87, 56, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 14:51:41', '2026-02-16 14:51:41'),
(88, 68, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 15:37:48', '2026-02-16 15:37:48'),
(89, 69, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 15:39:27', '2026-02-16 15:39:27'),
(90, 70, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 16:06:57', '2026-02-16 16:06:57'),
(91, 71, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 16:23:38', '2026-02-16 16:23:38'),
(92, 72, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 16:26:33', '2026-02-16 16:26:33'),
(93, 73, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 16:53:24', '2026-02-16 16:53:24'),
(94, 74, NULL, 0, 0, 0, 0, 0, 0, 0, NULL, 0, NULL, NULL, NULL, NULL, 'Inocêncio Bumba', '2026-02-16 16:56:32', '2026-02-16 16:56:32');

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionarios`
--

CREATE TABLE `funcionarios` (
  `id` bigint(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `morada` varchar(100) DEFAULT NULL,
  `bi` varchar(100) DEFAULT NULL,
  `funcao` varchar(100) DEFAULT NULL,
  `n_ordem` varchar(100) DEFAULT NULL,
  `permition` varchar(255) NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `funcionarios`
--

INSERT INTO `funcionarios` (`id`, `nome`, `data_nascimento`, `morada`, `bi`, `funcao`, `n_ordem`, `permition`, `updated_at`, `created_at`) VALUES
(27, 'Inocêncio Bumba', '2025-10-12', 'Capolo II', '008431653LA041', 'Admin', NULL, 'Admin', '2026-02-05 13:05:49', '2025-10-29 14:23:28'),
(39, 'Rosa Elias', '2026-02-05', 'Fofoca', '009364452LA042', 'Medico', '1234', 'Medico', '2026-02-05 15:05:55', '2026-02-05 15:05:55'),
(38, 'Bernardo Celestino', '2026-02-05', 'Cazenga', '008431653LA040', 'Medico', '12345', 'Medico', '2026-02-05 13:06:31', '2026-02-05 13:06:31');

-- --------------------------------------------------------

--
-- Estrutura para tabela `marcacao`
--

CREATE TABLE `marcacao` (
  `id` bigint(20) NOT NULL,
  `id_paciente` bigint(20) NOT NULL,
  `id_funcionario` int(11) NOT NULL,
  `data` date NOT NULL,
  `hora` time DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `marcacao`
--

INSERT INTO `marcacao` (`id`, `id_paciente`, `id_funcionario`, `data`, `hora`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 0, '2025-10-23', '18:52:00', 1, '2025-10-29 16:51:56', '2025-10-29 16:51:56'),
(2, 1, 0, '2025-10-06', '08:08:00', 1, '2025-10-29 17:06:50', '2025-10-29 17:06:50'),
(3, 1, 0, '2025-11-01', '08:00:00', 1, '2025-10-29 17:08:35', '2025-10-29 17:08:35'),
(4, 2, 0, '2025-11-12', '10:30:00', 1, '2025-10-30 04:05:07', '2025-10-30 04:05:07'),
(5, 2, 0, '2025-11-07', '08:00:00', 1, '2025-11-03 12:58:07', '2025-11-06 05:14:49'),
(6, 3, 0, '2025-11-03', '12:03:00', 1, '2025-11-03 15:36:32', '2025-11-03 15:36:32'),
(7, 4, 0, '2025-11-08', '10:50:00', 1, '2025-11-08 14:12:38', '2025-11-08 14:14:22'),
(8, 5, 0, '2025-11-09', '10:00:00', 1, '2025-11-08 14:18:43', '2025-11-08 14:18:43'),
(9, 6, 0, '2025-11-08', '20:00:00', 1, '2025-11-08 14:38:19', '2025-11-08 14:38:19'),
(10, 6, 0, '2025-11-11', '02:01:00', 1, '2025-11-11 06:36:08', '2025-11-11 06:36:08'),
(11, 7, 0, '2025-11-12', '12:00:00', 1, '2025-11-12 05:46:09', '2025-11-12 05:46:09'),
(12, 4, 0, '2015-11-12', '19:00:00', 1, '2025-11-12 15:09:00', '2025-11-12 15:09:00'),
(13, 7, 0, '2025-11-12', '20:00:00', 1, '2025-11-12 15:39:35', '2025-11-12 15:39:35'),
(14, 3, 0, '2025-11-12', '22:00:00', 1, '2025-11-12 15:53:58', '2025-11-12 15:53:58'),
(15, 2, 0, '2025-11-12', '12:00:00', 1, '2025-11-12 16:02:12', '2025-11-12 16:02:12'),
(16, 8, 0, '2025-11-13', '16:38:00', 1, '2025-11-13 15:38:12', '2025-11-13 15:38:12'),
(18, 4, 0, '2025-11-19', '15:41:00', 1, '2025-11-19 14:42:00', '2025-11-19 14:42:00'),
(19, 4, 28, '2025-12-16', '00:13:00', 1, '2025-12-16 16:52:21', '2025-12-16 16:52:21'),
(20, 7, 33, '2025-12-26', '10:10:00', 1, '2025-12-19 18:46:48', '2025-12-19 18:46:48'),
(21, 9, 33, '2025-12-30', '01:37:00', 1, '2025-12-29 23:36:29', '2025-12-29 23:36:29'),
(22, 6, 33, '2026-01-05', '10:00:00', 1, '2026-01-05 13:45:06', '2026-01-05 13:45:06'),
(23, 3, 28, '2026-01-05', '11:00:00', 1, '2026-01-05 14:53:41', '2026-01-05 14:53:41'),
(24, 10, 33, '2026-01-13', '11:00:00', 1, '2026-01-13 16:00:40', '2026-01-13 16:00:40'),
(25, 11, 28, '2026-01-14', '22:00:00', 1, '2026-01-13 16:04:30', '2026-01-13 16:04:30'),
(26, 12, 35, '2026-01-15', '15:46:00', 1, '2026-01-15 14:46:10', '2026-01-15 14:46:10'),
(27, 13, 28, '2026-01-19', '00:00:00', 1, '2026-01-19 16:30:36', '2026-01-19 16:30:36'),
(28, 14, 33, '2026-01-19', '00:00:00', 1, '2026-01-19 16:38:54', '2026-01-19 16:38:54'),
(29, 15, 33, '2026-01-19', '10:00:00', 1, '2026-01-19 21:12:12', '2026-01-19 21:12:12'),
(30, 16, 37, '2026-01-30', '10:00:00', 1, '2026-01-30 04:42:26', '2026-01-30 04:42:26'),
(31, 17, 37, '2026-01-30', '06:00:00', 2, '2026-01-30 04:49:29', '2026-01-30 04:49:29'),
(32, 16, 37, '2026-01-30', '00:00:00', 1, '2026-01-30 05:27:39', '2026-01-30 05:27:39'),
(34, 19, 33, '2026-01-30', '10:00:00', 2, '2026-01-30 12:18:06', '2026-01-30 12:18:06'),
(35, 20, 33, '2026-01-30', '07:00:00', 2, '2026-01-30 12:33:50', '2026-01-30 12:33:50'),
(36, 21, 38, '2026-02-05', '14:00:00', 1, '2026-02-05 13:08:05', '2026-02-05 13:08:05'),
(46, 22, 38, '2026-02-13', '05:02:00', 2, '2026-02-13 15:53:20', '2026-02-13 15:53:20'),
(38, 20, 38, '2026-02-12', '00:00:00', 1, '2026-02-05 13:24:49', '2026-02-05 13:24:49'),
(39, 23, 38, '2026-02-05', '10:00:00', 1, '2026-02-05 13:27:31', '2026-02-05 13:27:31'),
(47, 23, 39, '2026-02-13', '10:23:00', 2, '2026-02-13 16:04:05', '2026-02-13 16:04:05'),
(41, 24, 39, '2026-02-05', '00:00:00', 1, '2026-02-05 15:06:58', '2026-02-05 15:06:58'),
(42, 22, 39, '2026-02-05', '11:12:00', 1, '2026-02-05 15:31:27', '2026-02-05 15:31:27'),
(48, 24, 38, '2026-02-13', '00:00:00', 1, '2026-02-13 16:18:18', '2026-02-13 16:18:18'),
(44, 22, 38, '2026-02-12', '13:55:00', 2, '2026-02-12 19:34:48', '2026-02-12 19:34:48'),
(49, 26, 39, '2026-02-13', '00:00:00', 1, '2026-02-13 16:23:50', '2026-02-13 16:23:50'),
(50, 27, 39, '2026-02-14', '00:00:00', 1, '2026-02-14 04:03:09', '2026-02-14 04:03:09'),
(51, 27, 38, '2026-02-14', '12:00:00', 1, '2026-02-14 04:21:20', '2026-02-14 04:21:20'),
(52, 27, 38, '2026-02-14', '12:02:00', 1, '2026-02-14 04:21:48', '2026-02-14 04:21:48'),
(53, 28, 39, '2026-02-14', '04:01:00', 1, '2026-02-14 04:50:33', '2026-02-14 04:50:33'),
(54, 26, 39, '2026-02-14', '06:59:00', 1, '2026-02-14 05:04:59', '2026-02-14 05:04:59'),
(55, 25, 38, '2026-02-14', '15:46:00', 1, '2026-02-14 05:30:59', '2026-02-14 05:30:59'),
(56, 28, 39, '2026-02-15', '12:00:00', 2, '2026-02-14 05:33:05', '2026-02-14 05:33:05'),
(57, 26, 39, '2026-02-16', '12:00:00', 2, '2026-02-14 05:33:51', '2026-02-14 05:33:51'),
(58, 24, 39, '2026-02-14', '08:59:00', 1, '2026-02-14 05:57:40', '2026-02-14 05:57:40'),
(59, 27, 39, '2026-02-14', '10:00:00', 1, '2026-02-14 07:30:19', '2026-02-14 07:30:19'),
(60, 23, 39, '2026-02-14', '09:00:00', 2, '2026-02-14 08:05:48', '2026-02-14 08:05:48'),
(61, 29, 39, '2026-02-14', '18:00:00', 2, '2026-02-14 14:02:37', '2026-02-14 14:02:37'),
(62, 30, 39, '2026-02-14', '20:00:00', 2, '2026-02-14 14:13:26', '2026-02-14 14:13:26'),
(63, 31, 38, '2026-02-14', '23:00:00', 2, '2026-02-14 14:24:38', '2026-02-14 14:24:38'),
(64, 31, 39, '2026-02-27', '00:00:00', 2, '2026-02-14 14:38:57', '2026-02-14 14:38:57'),
(65, 32, 39, '2026-02-16', '16:00:00', 1, '2026-02-16 14:29:36', '2026-02-16 14:29:36'),
(74, 34, 39, '2026-03-01', '00:00:00', 0, '2026-02-16 16:55:56', '2026-02-16 16:55:56'),
(70, 24, 38, '2026-02-17', '10:00:00', 1, '2026-02-16 16:05:03', '2026-02-16 16:05:03'),
(71, 31, 39, '2026-02-26', '03:06:00', 1, '2026-02-16 16:22:35', '2026-02-16 16:22:35'),
(72, 33, 39, '2026-02-21', '00:00:00', 1, '2026-02-16 16:25:59', '2026-02-16 16:25:59'),
(73, 33, 39, '2026-02-26', '22:02:00', 1, '2026-02-16 16:35:44', '2026-02-16 16:35:44');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pacientes`
--

CREATE TABLE `pacientes` (
  `id` bigint(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `sexo` varchar(20) NOT NULL,
  `nascimento` date NOT NULL,
  `morada` varchar(100) NOT NULL,
  `telefone` varchar(50) NOT NULL,
  `nif` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `pacientes`
--

INSERT INTO `pacientes` (`id`, `nome`, `sexo`, `nascimento`, `morada`, `telefone`, `nif`, `created_at`, `updated_at`) VALUES
(34, 'Inocêncio Bumba 4', 'Masculino', '2026-02-18', 'Capolo II', '944172243', '008431653LA040', '2026-02-16 16:55:36', '2026-02-16 16:55:36'),
(25, 'Carolina Albano', 'Femenino', '2026-02-11', 'Capolo II', '944172243', '5000081469', '2026-02-09 16:45:35', '2026-02-09 16:45:35'),
(20, 'Domingos Rogerio', 'Masculino', '2018-02-15', 'Viana', '944172243', '008791653LA043', '2026-01-30 12:33:06', '2026-01-30 12:33:06'),
(26, 'Bumba Inocencio', 'Masculino', '2026-02-13', 'Capolo II', '944172243', '5000081469', '2026-02-13 16:23:35', '2026-02-13 16:23:35'),
(32, 'Delcio Trindade', 'Masculino', '2026-02-16', 'Capolo II', '944172243', '008431653LA047', '2026-02-16 14:28:53', '2026-02-16 14:28:53'),
(28, 'Arlet Jamba', 'Femenino', '2026-02-14', 'Capolo II', '944172243', '009364452LA068', '2026-02-14 04:50:04', '2026-02-14 04:50:04'),
(23, 'Inocencio Joaquim', 'Masculino', '2026-02-07', 'Capolo II', '944172243', '007364452LA041', '2026-02-05 13:27:00', '2026-02-05 13:27:00'),
(33, 'João Pinto', 'Masculino', '2026-02-12', 'Capolo II', '944172243', '008431653LA047', '2026-02-16 16:25:27', '2026-02-16 16:25:27');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamento`
--

CREATE TABLE `pagamento` (
  `id` bigint(30) NOT NULL,
  `id_consulta` bigint(30) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `formas_pagamentos` varchar(255) NOT NULL,
  `tipo_pagamento` varchar(100) DEFAULT NULL,
  `dinheiro` decimal(10,2) DEFAULT 0.00,
  `tpa` decimal(10,2) DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `primeira_prestacao` decimal(10,2) DEFAULT NULL,
  `ultima_prestacao` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `pagamento`
--

INSERT INTO `pagamento` (`id`, `id_consulta`, `id_paciente`, `formas_pagamentos`, `tipo_pagamento`, `dinheiro`, `tpa`, `status`, `primeira_prestacao`, `ultima_prestacao`, `created_at`, `updated_at`) VALUES
(1, 1, 0, '', 'Dinheiro', 50000.00, 0.00, 1, 0.00, 0.00, NULL, NULL),
(2, 3, 0, '', 'TPA', 0.00, 200000.00, 1, 0.00, 0.00, NULL, NULL),
(3, 2, 0, '', 'Dinheiro', 250000.00, 0.00, 1, 0.00, 0.00, NULL, NULL),
(4, 4, 0, '', 'TPA', 0.00, 140000.00, 1, 0.00, 0.00, NULL, NULL),
(5, 5, 0, '', 'TPA', 0.00, 250000.00, 1, 0.00, 0.00, NULL, NULL),
(6, 7, 0, '', 'Dinheiro', 200000.00, 0.00, 1, 0.00, 0.00, NULL, NULL),
(7, 8, 0, '', 'Dinheiro', 50000.00, 0.00, 1, 0.00, 0.00, NULL, NULL),
(8, 6, 0, '', 'Dinheiro', 50000.00, 0.00, 1, NULL, NULL, NULL, NULL),
(9, 9, 6, 'Completo', 'Dinheiro', 160000.00, 0.00, 1, 0.00, 0.00, '2025-11-12 15:18:56', '2025-11-12 15:18:56'),
(10, 10, 7, '', 'Dinheiro', 50000.00, 0.00, 1, 25000.00, -25000.00, NULL, NULL),
(11, 11, 4, 'Completo', 'Dinheiro', 40000.00, 0.00, 1, 0.00, 0.00, '2025-11-12 15:19:27', '2025-11-12 15:19:27'),
(12, 12, 4, 'Completo', 'Dinheiro', 60000.00, 0.00, 1, 0.00, 0.00, '2025-11-12 15:17:41', '2025-11-12 15:17:41'),
(13, 13, 7, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 0.00, 0.00, '2025-12-30 06:39:25', '2025-12-30 06:39:25'),
(14, 14, 3, 'Completo', 'Dinheiro', 100000.00, 0.00, 1, 0.00, 0.00, '2025-11-12 15:56:48', '2025-11-12 15:56:48'),
(15, 15, 2, 'Completo', 'Dinheiro', 250000.00, 0.00, 1, 0.00, 0.00, '2025-11-12 16:04:11', '2025-11-12 16:04:11'),
(16, 16, 8, 'Completo', 'Dinheiro', 27000.00, 0.00, 1, 0.00, 0.00, '2025-12-30 06:39:16', '2025-12-30 06:39:16'),
(17, 18, 7, 'Completo', 'Dinheiro', 18000.00, 0.00, 1, 0.00, 0.00, '2025-12-29 23:30:04', '2025-12-29 23:30:04'),
(18, 19, 9, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 0.00, 0.00, '2025-12-29 23:54:20', '2025-12-29 23:54:20'),
(19, 17, 7, 'Completo', 'Dinheiro', 0.00, 0.00, 1, 0.00, 0.00, '2025-12-30 06:39:35', '2025-12-30 06:39:35'),
(20, 20, 4, 'Completo', 'Dinheiro', 40000.00, 0.00, 1, 0.00, 0.00, '2025-12-30 08:06:22', '2025-12-30 08:06:22'),
(21, 21, 4, 'Completo', 'Dinheiro', 36000.00, 0.00, 1, 0.00, 0.00, '2025-12-30 08:06:48', '2025-12-30 08:06:48'),
(22, 22, 6, 'Completo', 'Dinheiro', 60000.00, 0.00, 1, 0.00, 0.00, '2026-01-05 14:16:53', '2026-01-05 14:16:53'),
(23, 23, 3, 'Completo', 'Dinheiro', 80000.00, 0.00, 1, 0.00, 0.00, '2026-01-13 14:44:50', '2026-01-13 14:44:50'),
(24, 25, 10, 'Completo', 'Dinheiro', 20000.00, 0.00, 1, 0.00, 0.00, '2026-01-13 16:03:19', '2026-01-13 16:03:19'),
(25, 40, 14, 'Completo', 'Dinheiro', 120000.00, 0.00, 1, 0.00, 0.00, '2026-01-19 16:44:03', '2026-01-19 16:44:03'),
(26, 39, 13, 'Completo', 'Dinheiro', 0.00, 0.00, 1, 0.00, 0.00, '2026-01-29 04:54:58', '2026-01-29 04:54:58'),
(27, 48, 15, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 0.00, 0.00, '2026-01-29 04:59:03', '2026-01-29 04:59:03'),
(28, 46, 15, 'Completo', 'Dinheiro', 36000.00, 0.00, 1, 0.00, 0.00, '2026-01-29 05:22:48', '2026-01-29 05:22:48'),
(29, 47, 15, 'Prestacao', 'Dinheiro', 0.00, 0.00, 0, 20000.00, 60000.00, '2026-01-29 05:49:07', '2026-01-29 05:49:07'),
(30, 45, 11, 'Prestacao', 'TPA', 0.00, 0.00, 0, 4000.00, 6000.00, '2026-01-29 05:53:03', '2026-01-29 05:53:03'),
(31, 50, 16, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 50000.00, 0.00, NULL, '2026-01-30 04:43:45'),
(32, 51, 17, 'Completo', 'Dinheiro', 1060000.00, 0.00, 1, 1060000.00, 0.00, NULL, '2026-02-05 13:01:36'),
(33, 57, 22, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 50000.00, 0.00, NULL, '2026-02-05 14:04:09'),
(34, 61, 24, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 50000.00, 0.00, NULL, '2026-02-05 15:07:59'),
(35, 62, 22, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 50000.00, 0.00, NULL, '2026-02-05 15:32:30'),
(36, 58, 20, 'Completo', 'Dinheiro', 10000.00, 0.00, 1, 10000.00, 0.00, '2026-02-09 16:26:43', '2026-02-09 16:43:53'),
(37, 63, 25, 'Completo', 'Dinheiro', 5000.00, 0.00, 1, 5000.00, 0.00, NULL, '2026-02-09 16:46:57'),
(38, 59, 23, 'Completo', 'Dinheiro', 100000.00, 0.00, 1, 100000.00, 0.00, NULL, '2026-02-10 13:41:14'),
(39, 60, 23, 'Prestacao', 'Dinheiro', 0.00, 0.00, 0, 100000.00, 100000.00, '2026-02-10 13:56:33', '2026-02-10 13:56:33'),
(40, 64, 22, 'Completo', 'Dinheiro', 50000.00, 0.00, 1, 50000.00, 0.00, NULL, '2026-02-14 03:58:20'),
(41, 69, 26, 'Completo', 'Dinheiro', 400000.00, 0.00, 1, 400000.00, 0.00, NULL, '2026-02-14 03:58:31'),
(42, 67, 23, 'Completo', 'Dinheiro', 400000.00, 0.00, 1, 400000.00, 0.00, NULL, '2026-02-14 03:58:40'),
(43, 68, 24, 'Completo', 'Dinheiro', 200000.00, 0.00, 1, 200000.00, 0.00, NULL, '2026-02-14 03:58:47'),
(44, 66, 22, 'Completo', 'Dinheiro', 100000.00, 0.00, 1, 100000.00, 0.00, NULL, '2026-02-14 03:58:55'),
(45, 70, 27, 'Completo', 'Dinheiro', 60000.00, 0.00, 1, 60000.00, 0.00, NULL, '2026-02-14 04:04:17'),
(46, 71, 27, 'Completo', 'Dinheiro', 500000.00, 0.00, 1, 500000.00, 0.00, NULL, '2026-02-14 04:22:58'),
(47, 72, 28, 'Completo', 'Dinheiro', 0.00, 0.00, 1, 10000.00, 0.00, '2026-02-14 04:51:20', '2026-02-14 04:51:20'),
(48, 73, 27, 'Completo', 'Dinheiro', 200000.00, 0.00, 1, 200000.00, 0.00, '2026-02-14 05:06:11', '2026-02-14 05:06:11'),
(49, 74, 26, 'Prestacao', 'Dinheiro', 5000.00, 0.00, 1, 10000.00, 0.00, '2026-02-14 05:36:08', '2026-02-14 05:57:02'),
(50, 75, 25, 'Prestacao', 'Dinheiro', 80000.00, 0.00, 1, 160000.00, 0.00, '2026-02-14 05:49:48', '2026-02-14 06:41:31'),
(51, 76, 24, 'Prestacao', 'Dinheiro', 200000.00, 0.00, 1, 400000.00, 0.00, '2026-02-14 05:59:14', '2026-02-14 07:17:22'),
(52, 77, 27, 'Prestacao', 'Dinheiro', 200000.00, 0.00, 1, 200000.00, 0.00, '2026-02-14 07:33:01', '2026-02-14 07:34:09'),
(53, 94, 34, 'Prestacao', 'Dinheiro', 80000.00, 0.00, 1, 80000.00, 0.00, '2026-02-16 16:58:19', '2026-02-16 16:59:22'),
(54, 93, 33, 'Prestacao', 'Dinheiro', 2500.00, 0.00, 0, 2500.00, 2500.00, '2026-02-16 17:01:18', '2026-02-16 17:01:18');

-- --------------------------------------------------------

--
-- Estrutura para tabela `planejamento_tratamento`
--

CREATE TABLE `planejamento_tratamento` (
  `id` bigint(20) NOT NULL,
  `id_consulta` bigint(20) NOT NULL,
  `id_paciente` bigint(20) NOT NULL,
  `id_servico` bigint(20) NOT NULL,
  `dente` varchar(10) NOT NULL,
  `valor` decimal(10,2) DEFAULT NULL,
  `status` enum('planejado','em_andamento','concluido') DEFAULT 'planejado',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `procedimentos_realizados`
--

CREATE TABLE `procedimentos_realizados` (
  `id` bigint(20) NOT NULL,
  `id_planejamento` bigint(20) NOT NULL,
  `id_consulta` bigint(20) NOT NULL,
  `data_execucao` date DEFAULT NULL,
  `quantidade` int(11) DEFAULT 1,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `receitas`
--

CREATE TABLE `receitas` (
  `id` int(11) NOT NULL,
  `paciente_nome` varchar(255) NOT NULL,
  `medico_nome` varchar(255) NOT NULL,
  `tipo` varchar(50) DEFAULT 'Comum',
  `prescricao` text NOT NULL,
  `observacoes` text DEFAULT NULL,
  `codigo_verificacao` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `receitas`
--

INSERT INTO `receitas` (`id`, `paciente_nome`, `medico_nome`, `tipo`, `prescricao`, `observacoes`, `codigo_verificacao`, `created_at`, `updated_at`) VALUES
(1, 'Inocencio Bumba', 'Médico Responsável', 'Controlada', 'dfffd', 'sim', 'EIMF8HAFLM', '2026-02-09 12:55:37', '2026-02-09 12:55:37'),
(2, 'Inocencio Bumba', 'Médico Responsável', 'Controlada', 'dfffd', 'sim', 'V5KNXNHVSO', '2026-02-09 13:09:28', '2026-02-09 13:09:28'),
(3, 'joão', 'Médico Responsável', 'Controlada', 'we', 'sim', 'FBXL9WLG7M', '2026-02-09 13:11:33', '2026-02-09 13:11:33'),
(4, 'benguela', 'Rosa Elias (Nº de Ordem: 1234)', 'Controlada', 'ff', 'sim', 'AFY8FIO94J', '2026-02-12 21:32:33', '2026-02-12 21:32:33');

-- --------------------------------------------------------

--
-- Estrutura para tabela `servicos`
--

CREATE TABLE `servicos` (
  `id` bigint(20) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `preco` double(10,2) NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `servicos`
--

INSERT INTO `servicos` (`id`, `nome`, `preco`, `updated_at`, `created_at`) VALUES
(94, 'Exodontia anteriores e posteriores', 20000.00, '2025-07-20 09:36:52', '2023-06-23 15:01:07'),
(9, 'Exodontia de terceiro molar (não complicado) +', 30000.00, '2023-06-23 15:07:01', '2021-10-11 22:02:50'),
(8, 'Exodontia anteriores e posteriores', 18000.00, '2024-04-14 08:40:22', '2021-10-11 22:02:30'),
(7, 'Consulta', 5000.00, '2025-09-02 11:35:57', '2021-10-11 22:01:44'),
(115, 'PROTESE 4 ELEMENTOS', 100000.00, '2025-03-31 11:51:46', '2025-03-31 11:51:46'),
(13, 'Exodontia de terceiro molar', 40000.00, '2025-07-20 13:46:50', '2021-10-11 22:04:21'),
(124, 'Exodontia de terceiro molar (não complicado)', 35000.00, '2025-09-02 11:38:04', '2025-09-02 11:38:04'),
(123, 'PROTESE 14 ELEMENTOS', 280000.00, '2025-03-31 11:57:00', '2025-03-31 11:57:00'),
(17, 'Restauração provisória', 18000.00, '2024-08-22 08:21:28', '2021-10-12 06:08:04'),
(18, 'Tratamento de canal (por sessão)', 20000.00, '2024-02-11 09:12:57', '2021-10-12 06:08:35'),
(19, 'Tratamento de canal (sessão única)', 60000.00, '2024-08-22 08:19:56', '2021-10-12 06:09:02'),
(20, 'Profilaxia simples', 20000.00, '2025-09-07 10:51:07', '2021-10-12 06:09:58'),
(21, 'Destartarização', 20000.00, '2025-09-02 11:41:19', '2021-10-12 06:10:16'),
(22, 'Destartarização + Profilaxia (uma sessão)', 30000.00, '2025-09-02 11:43:07', '2021-10-12 06:10:42'),
(23, 'Destartarização + Profilaxia (duas sessões)', 35000.00, '2023-06-23 14:48:18', '2021-10-12 06:11:16'),
(24, 'Curetagem', 18000.00, '2025-01-13 11:19:30', '2021-10-12 06:11:35'),
(25, 'Pericoronarite', 20000.00, '2024-08-09 09:16:38', '2021-10-12 06:12:09'),
(26, 'Restauração (Odontopediatria)', 18000.00, '2025-01-13 11:11:39', '2021-10-12 06:12:40'),
(112, 'PROTESE 1 ELEMENTO', 50000.00, '2025-03-31 11:49:31', '2025-03-31 11:49:31'),
(113, 'PROTESE 2 ELEMENTOS', 70000.00, '2025-03-31 11:50:05', '2025-03-31 11:50:05'),
(29, 'Destartarização + Profilaxia (Odontopediatria)', 20000.00, '2025-09-21 09:10:06', '2021-10-12 06:14:27'),
(131, 'PROTESE 10 ELEMENTOS Plus', 190000.00, '2025-09-07 10:52:42', '2025-09-07 10:52:42'),
(128, 'Restauração de dentes Anteriores', 30000.00, '2025-09-02 11:50:53', '2025-09-02 11:50:53'),
(31, 'Drenagem de abcesso', 20000.00, '2025-01-13 11:17:59', '2021-10-12 06:15:12'),
(32, 'Branqueamento por sessão', 60000.00, '2021-10-12 06:15:39', '2021-10-12 06:15:39'),
(35, 'Prótese dentária - 3 elementos', 70000.00, '2024-08-04 11:53:45', '2021-10-12 06:19:35'),
(139, 'PROFILAXIA ODONTOPEDIATRIA', 18000.00, '2025-10-12 18:15:03', '2025-10-12 18:15:03'),
(37, 'Prótese dentária - 5 elementos', 90000.00, '2024-08-04 11:54:42', '2021-10-12 06:20:22'),
(38, 'Prótese dentária - 6 elementos', 100000.00, '2024-08-04 11:55:21', '2021-10-12 06:20:43'),
(39, 'Prótese dentária - 7 elementos', 115000.00, '2024-08-04 11:55:44', '2021-10-12 06:21:05'),
(40, 'Prótese dentária - 8 elementos', 125000.00, '2024-08-04 11:56:03', '2021-10-12 06:21:31'),
(41, 'Prótese dentária - 9 elementos', 135000.00, '2024-08-04 11:56:28', '2021-10-12 06:22:00'),
(138, 'FACETAS', 400000.00, '2025-09-22 12:55:51', '2025-09-22 12:55:51'),
(47, 'Consulta grátis', 0.00, '2021-11-07 09:43:28', '2021-10-31 10:22:06'),
(133, 'PROTESE 12 ELEMENTOS Plus', 230000.00, '2025-09-07 10:55:47', '2025-09-07 10:55:47'),
(129, 'Restauração de dentes Posteriores', 30000.00, '2025-09-02 11:51:49', '2025-09-02 11:51:49'),
(130, 'Destartarização + Profilaxia (uma sessão)', 25000.00, '2025-09-07 10:47:54', '2025-09-07 10:47:54'),
(132, 'PROTESE 11 ELEMENTOS Plus', 220000.00, '2025-09-07 10:54:57', '2025-09-07 10:54:57'),
(107, 'splintagem', 18000.00, '2024-07-03 09:22:47', '2024-07-03 09:22:47'),
(117, 'PROTESE 7 ELEMENTOS', 140000.00, '2025-03-31 11:53:37', '2025-03-31 11:53:37'),
(118, 'PROTESE 8 ELEMENTOS', 150000.00, '2025-03-31 11:54:07', '2025-03-31 11:54:07'),
(119, 'PROTESE 9 ELEMENTOS', 160000.00, '2025-03-31 11:54:46', '2025-03-31 11:54:46'),
(120, 'PROTESE 10 ELEMENTOS', 170000.00, '2025-03-31 11:55:15', '2025-03-31 11:55:15'),
(121, 'PROTESE 11 ELEMENTOS', 190000.00, '2025-03-31 11:55:48', '2025-03-31 11:55:48'),
(122, 'PROTESE 13 ELEMENTOS', 230000.00, '2025-03-31 11:56:30', '2025-03-31 11:56:30'),
(72, 'Peças auxiliares cada (Ortodontia)', 5000.00, '2023-06-23 15:18:15', '2022-04-03 15:15:34'),
(125, 'Exodontia anteriores e posteriores', 25000.00, '2025-09-02 11:39:23', '2025-09-02 11:39:23'),
(126, 'Exodontia anteriores e posteriores', 30000.00, '2025-09-02 11:39:35', '2025-09-02 11:39:35'),
(103, 'APARELHO DE CONTENCAO', 50000.00, '2024-03-17 11:44:03', '2024-03-17 11:44:03'),
(104, 'APARELHO ORTODONTICO', 100000.00, '2024-04-07 12:15:43', '2024-04-07 12:14:41'),
(67, 'Manutenção de aparelho ortodôntico', 18000.00, '2022-01-05 11:22:17', '2021-11-14 09:57:43'),
(68, 'Consulta de Ortodontia', 10000.00, '2021-12-12 08:21:58', '2021-12-12 08:21:58'),
(69, 'Aparelho Ortodôntico', 200000.00, '2023-06-23 14:45:25', '2021-12-12 08:22:23'),
(70, 'Aparelho Ortodôntico plus', 250000.00, '2023-06-23 14:45:32', '2022-01-05 11:20:28'),
(71, 'Manutenção de aparelho ortodôntico Plus', 20000.00, '2022-01-05 11:22:49', '2022-01-05 11:22:49'),
(73, 'Aparelho Ortodôntico promoção', 160000.00, '2022-05-11 14:55:57', '2022-05-11 14:55:45'),
(134, 'PROTESE 13 ELEMENTOS Plus', 250000.00, '2025-09-07 10:56:50', '2025-09-07 10:56:50'),
(102, 'Restauração de dentes Anteriores +', 18000.00, '2024-02-16 14:42:58', '2024-02-16 14:42:58'),
(76, 'Restauração de dentes Anteriores ++', 20000.00, '2022-06-13 10:15:39', '2022-06-13 10:15:39'),
(77, 'Restauração de dentes Posteriores +', 18000.00, '2022-06-13 10:16:03', '2022-06-13 10:16:03'),
(78, 'Restauração de dentes Posteriores ++', 20000.00, '2022-06-13 10:17:10', '2022-06-13 10:17:10'),
(79, 'Exodontia de terceiro molar (complicado) +', 60000.00, '2023-06-23 15:04:47', '2022-06-13 10:39:50'),
(80, 'Exodontia de terceiro molar (complicado) ++', 80000.00, '2023-06-23 15:04:59', '2022-06-13 10:40:12'),
(108, 'PROTESE 12 ELEMENTOS', 200000.00, '2024-12-16 09:40:06', '2024-12-16 09:40:06'),
(83, 'Destartarização + Profilaxia (duas sessões) +', 40000.00, '2023-06-23 14:50:05', '2022-06-13 10:42:21'),
(84, 'Destartarização + Profilaxia (uma sessão) +', 35000.00, '2025-09-02 11:43:51', '2022-06-13 10:42:34'),
(116, 'PROTESE 5 ELEMENTOS', 110000.00, '2025-03-31 11:53:11', '2025-03-31 11:53:11'),
(87, 'Aplicação Tópica de Fluor', 10000.00, '2023-06-23 14:46:05', '2023-01-08 09:11:07'),
(111, 'PROTESE 6 ELEMENTOS', 130000.00, '2025-03-31 11:48:46', '2025-03-31 11:48:46'),
(89, 'Concerto de prótese', 40000.00, '2023-01-22 13:49:52', '2023-01-22 13:45:14'),
(114, 'PROTESE 3 ELEMENTOS', 90000.00, '2025-03-31 11:50:37', '2025-03-31 11:50:37'),
(91, 'Tratamento de canal (cada dente)', 60000.00, '2024-02-11 09:14:19', '2023-05-24 14:31:47'),
(127, 'Destartarização + Profilaxia (duas sessões)', 50000.00, '2025-09-02 11:45:43', '2025-09-02 11:45:43'),
(96, 'Restauração com pino', 30000.00, '2025-03-27 12:02:58', '2023-06-23 15:37:05'),
(97, 'Restauração de dentes Anteriores', 22000.00, '2025-03-27 12:07:05', '2023-11-16 07:32:55'),
(98, 'Restauração de dentes Anteriores', 25000.00, '2025-03-27 12:05:06', '2023-11-16 07:34:02'),
(99, 'Restauração de dentes Posteriores', 25000.00, '2024-02-16 14:30:16', '2023-11-16 07:34:47'),
(100, 'Restauração de dentes Posteriores', 22000.00, '2025-03-27 12:06:28', '2023-11-16 07:35:31'),
(101, 'Remoção de Aparelho Ortodôntico', 20000.00, '2024-08-07 08:22:23', '2024-01-07 14:21:42'),
(135, 'PROTESE 14 ELEMENTOS Plus', 300000.00, '2025-09-07 10:57:41', '2025-09-07 10:57:41'),
(136, 'PROTESE 8 ELEMENTOS Plus', 160000.00, '2025-09-07 10:59:26', '2025-09-07 10:59:26'),
(137, 'PROTESE 9 ELEMENTOS Plus', 170000.00, '2025-09-07 11:00:54', '2025-09-07 11:00:54');

-- --------------------------------------------------------

--
-- Estrutura para tabela `servico_consulta`
--

CREATE TABLE `servico_consulta` (
  `id` bigint(20) NOT NULL,
  `id_consulta` bigint(20) NOT NULL,
  `id_servico` bigint(20) NOT NULL,
  `dente` varchar(10) DEFAULT NULL,
  `valor` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pendente',
  `quantidade` int(11) DEFAULT 1,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `servico_consulta`
--

INSERT INTO `servico_consulta` (`id`, `id_consulta`, `id_servico`, `dente`, `valor`, `status`, `quantidade`, `total`, `created_at`, `updated_at`) VALUES
(1, 45, 68, '12', NULL, 'pendente', 1, NULL, '2026-01-19 18:23:34', '2026-01-19 18:23:34'),
(2, 46, 24, '18', NULL, 'pendente', 1, NULL, '2026-01-19 21:13:05', '2026-01-19 21:13:05'),
(3, 46, 24, '16', NULL, 'pendente', 1, NULL, '2026-01-19 21:13:05', '2026-01-19 21:13:05'),
(4, 47, 89, '18', NULL, 'pendente', 1, NULL, '2026-01-19 22:10:54', '2026-01-19 22:10:54'),
(5, 47, 89, '16', NULL, 'pendente', 1, NULL, '2026-01-19 22:10:54', '2026-01-19 22:10:54'),
(6, 48, 103, '18', NULL, 'pendente', 1, NULL, '2026-01-29 04:58:30', '2026-01-29 04:58:30'),
(7, 49, 104, '18', NULL, 'pendente', 1, NULL, '2026-01-29 05:52:02', '2026-01-29 05:52:02'),
(8, 50, 103, '18', NULL, 'pendente', 1, NULL, '2026-01-30 04:43:20', '2026-01-30 04:43:20'),
(9, 51, 32, '48', NULL, 'realizado', 1, NULL, '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(10, 51, 69, '18', NULL, 'realizado', 1, NULL, '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(11, 51, 69, '16', NULL, 'realizado', 1, NULL, '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(12, 51, 69, '13', NULL, 'realizado', 1, NULL, '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(13, 51, 69, '11', NULL, 'realizado', 1, NULL, '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(14, 51, 104, '18', NULL, 'realizado', 1, NULL, '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(15, 51, 104, '43', NULL, 'realizado', 1, NULL, '2026-01-30 05:08:37', '2026-01-30 05:08:37'),
(16, 52, 20, '18', NULL, 'realizado', 1, NULL, '2026-01-30 11:26:05', '2026-01-30 11:26:05'),
(17, 52, 20, '17', NULL, 'realizado', 1, NULL, '2026-01-30 11:26:05', '2026-01-30 11:26:05'),
(18, 53, 69, '17', NULL, 'pendente', 1, NULL, '2026-01-30 11:59:43', '2026-01-30 11:59:43'),
(19, 53, 69, '15', NULL, 'pendente', 1, NULL, '2026-01-30 11:59:43', '2026-01-30 11:59:43'),
(20, 54, 87, '18', NULL, 'realizado', 1, NULL, '2026-01-30 12:19:14', '2026-01-30 12:19:14'),
(21, 54, 87, '16', NULL, 'realizado', 1, NULL, '2026-01-30 12:19:14', '2026-01-30 12:19:14'),
(22, 54, 87, '15', NULL, 'realizado', 1, NULL, '2026-01-30 12:19:14', '2026-01-30 12:19:14'),
(23, 55, 99, '18', NULL, 'realizado', 1, NULL, '2026-01-30 12:35:29', '2026-01-30 12:35:29'),
(24, 55, 99, '16', NULL, 'realizado', 1, NULL, '2026-01-30 12:35:29', '2026-01-30 12:35:29'),
(25, 55, 99, '14', NULL, 'realizado', 1, NULL, '2026-01-30 12:35:29', '2026-01-30 12:35:29'),
(26, 56, 69, '18', NULL, 'pendente', 1, NULL, '2026-02-05 13:08:55', '2026-02-05 13:08:55'),
(27, 56, 69, '16', NULL, 'pendente', 1, NULL, '2026-02-05 13:08:55', '2026-02-05 13:08:55'),
(28, 57, 103, '18', NULL, 'pendente', 1, NULL, '2026-02-05 13:16:32', '2026-02-05 13:16:32'),
(29, 58, 87, '18', NULL, 'pendente', 1, NULL, '2026-02-05 13:25:49', '2026-02-05 13:25:49'),
(30, 59, 104, '18', NULL, 'pendente', 1, NULL, '2026-02-05 13:28:16', '2026-02-05 13:28:16'),
(31, 60, 69, '18', NULL, 'pendente', 1, NULL, '2026-02-05 14:20:16', '2026-02-05 14:20:16'),
(32, 61, 103, '18', NULL, 'pendente', 1, NULL, '2026-02-05 15:07:39', '2026-02-05 15:07:39'),
(33, 62, 103, '18', NULL, 'pendente', 1, NULL, '2026-02-05 15:32:09', '2026-02-05 15:32:09'),
(34, 63, 7, '18', NULL, 'pendente', 1, NULL, '2026-02-09 16:46:35', '2026-02-09 16:46:35'),
(35, 64, 103, '18', NULL, 'realizado', 1, NULL, '2026-02-12 20:17:31', '2026-02-12 20:17:31'),
(36, 65, 69, '18', 0.00, 'realizado', 1, NULL, '2026-02-13 15:32:44', '2026-02-13 15:32:44'),
(37, 65, 69, '16', 0.00, 'realizado', 1, NULL, '2026-02-13 15:32:44', '2026-02-13 15:32:44'),
(38, 65, 69, '15', 0.00, 'realizado', 1, NULL, '2026-02-13 15:32:44', '2026-02-13 15:32:44'),
(39, 65, 69, '21', 0.00, 'realizado', 1, NULL, '2026-02-13 15:56:43', '2026-02-13 15:56:43'),
(40, 65, 69, '23', 0.00, 'pendente', 1, NULL, '2026-02-13 15:56:43', '2026-02-13 15:56:43'),
(41, 65, 103, '12', 0.00, 'pendente', 1, NULL, '2026-02-13 15:59:39', '2026-02-13 15:59:39'),
(42, 65, 103, '21', 0.00, 'pendente', 1, NULL, '2026-02-13 15:59:39', '2026-02-13 15:59:39'),
(43, 66, 103, '12', 0.00, 'realizado', 1, NULL, '2026-02-13 16:00:20', '2026-02-13 16:00:20'),
(44, 66, 103, '21', 0.00, 'realizado', 1, NULL, '2026-02-13 16:00:20', '2026-02-13 16:00:20'),
(45, 67, 69, '41', 0.00, 'realizado', 1, NULL, '2026-02-13 16:13:38', '2026-02-13 16:13:38'),
(46, 67, 69, '44', 0.00, 'realizado', 1, NULL, '2026-02-13 16:13:38', '2026-02-13 16:13:38'),
(47, 68, 104, '17', 0.00, 'realizado', 1, NULL, '2026-02-13 16:18:46', '2026-02-13 16:18:46'),
(48, 68, 104, '46', 0.00, 'realizado', 1, NULL, '2026-02-13 16:18:46', '2026-02-13 16:18:46'),
(49, 69, 69, '18', 0.00, 'realizado', 1, NULL, '2026-02-13 16:24:55', '2026-02-13 16:24:55'),
(50, 69, 69, '47', 0.00, 'realizado', 1, NULL, '2026-02-13 16:24:55', '2026-02-13 16:24:55'),
(51, 70, 32, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 04:03:43', '2026-02-14 04:03:43'),
(52, 71, 70, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 04:22:17', '2026-02-14 04:22:17'),
(53, 71, 70, '16', 0.00, 'realizado', 1, NULL, '2026-02-14 04:22:17', '2026-02-14 04:22:17'),
(54, 72, 7, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 04:51:02', '2026-02-14 04:51:02'),
(55, 72, 7, '16', 0.00, 'realizado', 1, NULL, '2026-02-14 04:51:02', '2026-02-14 04:51:02'),
(56, 73, 104, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 05:05:33', '2026-02-14 05:05:33'),
(57, 73, 104, '47', 0.00, 'realizado', 1, NULL, '2026-02-14 05:05:33', '2026-02-14 05:05:33'),
(58, 74, 87, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 05:35:06', '2026-02-14 05:35:06'),
(59, 75, 73, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 05:49:20', '2026-02-14 05:49:20'),
(60, 76, 69, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 05:58:10', '2026-02-14 05:58:10'),
(61, 76, 69, '47', 0.00, 'realizado', 1, NULL, '2026-02-14 05:58:10', '2026-02-14 05:58:10'),
(62, 77, 69, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 07:30:46', '2026-02-14 07:30:46'),
(63, 78, 69, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 08:06:15', '2026-02-14 08:06:15'),
(64, 78, 69, '46', 0.00, 'realizado', 1, NULL, '2026-02-14 08:06:15', '2026-02-14 08:06:15'),
(65, 79, 103, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 14:05:32', '2026-02-14 14:05:32'),
(66, 79, 103, '16', 0.00, 'realizado', 1, NULL, '2026-02-14 14:05:32', '2026-02-14 14:05:32'),
(67, 79, 103, '14', 0.00, 'realizado', 1, NULL, '2026-02-14 14:05:32', '2026-02-14 14:05:32'),
(68, 80, 73, '18', 0.00, 'realizado', 1, NULL, '2026-02-14 14:14:07', '2026-02-14 14:14:07'),
(69, 80, 73, '16', 0.00, 'realizado', 1, NULL, '2026-02-14 14:14:07', '2026-02-14 14:14:07'),
(70, 81, 87, '51', 0.00, 'realizado', 1, NULL, '2026-02-14 14:25:17', '2026-02-14 14:25:17'),
(71, 81, 87, '62', 0.00, 'realizado', 1, NULL, '2026-02-14 14:25:17', '2026-02-14 14:25:17'),
(72, 82, 7, '47', 0.00, 'realizado', 1, NULL, '2026-02-14 14:40:56', '2026-02-14 14:40:56'),
(73, 82, 7, '44', 0.00, 'realizado', 1, NULL, '2026-02-14 14:40:56', '2026-02-14 14:40:56'),
(74, 83, 104, '14', 0.00, 'realizado', 1, NULL, '2026-02-16 14:06:49', '2026-02-16 14:06:49'),
(75, 83, 104, '12', 0.00, 'realizado', 1, NULL, '2026-02-16 14:06:49', '2026-02-16 14:06:49'),
(76, 89, 70, '18', 0.00, 'realizado', 1, NULL, '2026-02-16 15:39:27', '2026-02-16 15:39:27'),
(77, 89, 70, '15', 0.00, 'realizado', 1, NULL, '2026-02-16 15:39:27', '2026-02-16 15:39:27'),
(78, 93, 7, NULL, 5000.00, 'realizado', 1, NULL, '2026-02-16 16:53:25', '2026-02-16 16:53:25'),
(79, 94, 89, '18', 40000.00, 'realizado', 1, NULL, '2026-02-16 16:56:32', '2026-02-16 16:56:32'),
(80, 94, 89, '46', 0.00, 'pendente', 1, NULL, '2026-02-16 16:56:32', '2026-02-16 16:56:32');

-- --------------------------------------------------------

--
-- Estrutura para tabela `sobre`
--

CREATE TABLE `sobre` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `telefone` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `endereco` varchar(100) NOT NULL,
  `nif` varchar(100) NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `sobre`
--

INSERT INTO `sobre` (`id`, `nome`, `telefone`, `email`, `endereco`, `nif`, `updated_at`, `created_at`) VALUES
(1, 'Clínica Djenda', '939600624', 'djenda.medical@gmail.com', 'Viana, Rua do Alimenta Angola', '5000081469', '2025-11-12 05:02:27', '2021-05-04 23:42:45');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_funcionario` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `id_funcionario`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(39, 33, 'carolina@gmail.com', NULL, '$2y$10$.FEza6IcGarpARA2iITSEuexfoGBZn2y3tg9E4kf8EsNqRqWgfjlu', NULL, NULL, NULL),
(37, 29, 'marianabumba@gmail.com', NULL, '$2y$10$yjZD0qTi9q6vlmVs/9NLBeLEj.N10.LzzuYP83BX8y3CCFAFky/6i', NULL, NULL, NULL),
(33, 27, 'inocenciobumba20@gmail.com', NULL, '$2y$10$kTUcjh1tX/gqcuLkHqwiSOzO0MZbR0Z75emJVS29YrbTC.7QaOrN.', NULL, NULL, NULL),
(34, 28, 'emiliapimenta@gmail.com', NULL, '$2y$10$Q0n6tg0ykBJFi5dNAI.OTeCzTFws087nJC3QNgaYKXcNUTd3OxVlK', NULL, NULL, NULL),
(38, 30, 'j@gmail.com', NULL, '$2y$10$bqGJOGgSlwF5pdgTSsUwq.oWmQRsQBwGcw8pd5cGp24pqs1yksDoG', NULL, NULL, NULL),
(40, 34, 'inocenciobumba21@gmail.com', NULL, '$2y$10$oQB7PDYjJcAMX6004gcr7eAZrw2yQPfFYgPedxD4OfhohLPqoYdFC', NULL, NULL, NULL),
(44, 38, 'baernardocelestino@gmail.com', NULL, '$2y$10$RTHQiNwwzFGxCi7tnInxgu7DBS43ZTRfnHt03chGGAUEyKDGOYCOm', NULL, NULL, NULL),
(43, 37, 'alfredo@gmail.com', NULL, '$2y$10$IKq9lpMstdC/ejxnpbIUZerK1xMUFSvmmHhgva873FgM1G.bUEJ3O', NULL, NULL, NULL),
(45, 39, 'rosa@gmail.com', NULL, '$2y$10$gUBTvHMDLKRsrzBKOh.iVu/qLNjbOwG1QRbjckp45b6oTqrh6dzZ2', NULL, NULL, NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `configuracoes_sistema`
--
ALTER TABLE `configuracoes_sistema`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_marcacao` (`id_marcacao`);

--
-- Índices de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `marcacao`
--
ALTER TABLE `marcacao`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_paciente` (`id_paciente`);

--
-- Índices de tabela `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_consulta` (`id_consulta`);

--
-- Índices de tabela `planejamento_tratamento`
--
ALTER TABLE `planejamento_tratamento`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `procedimentos_realizados`
--
ALTER TABLE `procedimentos_realizados`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `receitas`
--
ALTER TABLE `receitas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo_verificacao` (`codigo_verificacao`);

--
-- Índices de tabela `servicos`
--
ALTER TABLE `servicos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `servico_consulta`
--
ALTER TABLE `servico_consulta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_consulta` (`id_consulta`),
  ADD KEY `id_servico` (`id_servico`);

--
-- Índices de tabela `sobre`
--
ALTER TABLE `sobre`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `configuracoes_sistema`
--
ALTER TABLE `configuracoes_sistema`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT de tabela `funcionarios`
--
ALTER TABLE `funcionarios`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de tabela `marcacao`
--
ALTER TABLE `marcacao`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT de tabela `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de tabela `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `id` bigint(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT de tabela `planejamento_tratamento`
--
ALTER TABLE `planejamento_tratamento`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `procedimentos_realizados`
--
ALTER TABLE `procedimentos_realizados`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `receitas`
--
ALTER TABLE `receitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `servicos`
--
ALTER TABLE `servicos`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;

--
-- AUTO_INCREMENT de tabela `servico_consulta`
--
ALTER TABLE `servico_consulta`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT de tabela `sobre`
--
ALTER TABLE `sobre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
