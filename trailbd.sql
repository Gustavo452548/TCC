-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 24, 2025 at 08:09 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `trailbd`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrador`
--

DROP TABLE IF EXISTS `administrador`;
CREATE TABLE IF NOT EXISTS `administrador` (
  `idAdm` int NOT NULL AUTO_INCREMENT,
  `nomeAdm` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emailAdm` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `senhaAdm` varchar(300) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ativoAdm` tinyint NOT NULL DEFAULT '0',
  `nivelAdm` tinyint NOT NULL DEFAULT '1',
  `telAdm` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cpfAdm` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dataNascAdm` date DEFAULT NULL,
  `idEndereco` int DEFAULT NULL,
  PRIMARY KEY (`idAdm`),
  KEY `idEndereco` (`idEndereco`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrador`
--

INSERT INTO `administrador` (`idAdm`, `nomeAdm`, `emailAdm`, `senhaAdm`, `ativoAdm`, `nivelAdm`, `telAdm`, `cpfAdm`, `dataNascAdm`, `idEndereco`) VALUES
(4, 'Administrador', 'trail.hope.tcc1@gmail.com', '$2y$10$Z6/S.et2NI734f04OwFmyuiVPMtgcBsOKp3RcQGTMMwc2NNMSjoNu', 1, 3, '(43) 43243-2432', '434.343.243-44', '2000-02-08', 5),
(16, 'João Lima', 'aruspice@gmail.com', '$2y$10$Mw7M/FLraZZBRk.O2.Cmf.6mfbf1E/xNcav/tmYg5IAGCZGfMyEA6', 1, 3, '(11) 96521-4221', '123.456.987-78', '1981-03-03', 166),
(11, 'Gustavo Vieira', 'gustavoVieira@gmail.com', '$2y$10$v0ochEwg4/NE364BOOubGuNCBahtIITLZbeU4nFRiLHaoVZU/cV6m', 1, 3, '(99) 99999-9999', '999.999.999-99', '2006-02-07', 12),
(17, 'Gabriel Fernandes', 'fernandes.oliver.gabriel@gmail.com', '$2y$10$e.tsgAOIFbFEaDNljDSFcuvn22XhYCR/7xpafyXaaYj7x.bNhJScq', 1, 3, '(99) 99999-9999', '435.501.928-43', '2007-07-27', 168),
(9, 'Vitor Sena Guedes da Silva', 'vitorsena@gmail.com', '$2y$10$vO933YaxWzIhoGGbPHiax.U13jzR64vKrvt7xJstE8Cylt.cAWnNG', 1, 2, '(99) 99999-9998', '999.999.999-98', '2007-06-07', 10),
(14, 'Pedro', 'pedrobrito@gmail.com', '$2y$10$x7MRcxLvVRArw7f5wH/ee.hUBnmncikdt0VW8u0nv8grskFEYcdUG', 1, 3, '(99)', '999.999.999-99', '2007-07-12', 15);

-- --------------------------------------------------------

--
-- Table structure for table `aparencia`
--

DROP TABLE IF EXISTS `aparencia`;
CREATE TABLE IF NOT EXISTS `aparencia` (
  `idAparencia` int NOT NULL AUTO_INCREMENT,
  `corPele` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `corOlhos` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tipoCabelo` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `corCabelo` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `altura` float DEFAULT NULL,
  `genero` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `caracteristicasUnicas` varchar(600) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idAparencia`)
) ENGINE=MyISAM AUTO_INCREMENT=190 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aparencia`
--

INSERT INTO `aparencia` (`idAparencia`, `corPele`, `corOlhos`, `tipoCabelo`, `corCabelo`, `altura`, `genero`, `caracteristicasUnicas`) VALUES
(71, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(41, 'Negra', 'Castanhos', 'Ondulado', 'Preto', 1, 'Masculino', ''),
(42, 'Negra', 'Pretos', 'Ondulado', 'grisalio', 1.9, 'Masculino', ''),
(43, 'Negra', 'Castanhos', 'Ondulado', 'Castanho', 1.9, 'Masculino', ''),
(44, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(45, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(46, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(47, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(48, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(49, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(35, 'Branca', 'Pretos', 'Ondulado', 'Preto', 1.77, 'Masculino', 'Cara de Bobo'),
(72, 'Negra', 'Pretos', 'Ondulado', 'Loiro', 1.9, 'Masculino', ''),
(73, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(74, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(75, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(76, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(77, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(78, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(79, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(80, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(81, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(82, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(83, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(84, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(85, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(86, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(87, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(88, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(89, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(90, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(91, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(92, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(93, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(94, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(95, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(96, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(97, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(98, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(99, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', ''),
(100, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1, 'Masculino', ''),
(101, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1, 'Masculino', ''),
(102, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1, 'Masculino', ''),
(103, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1, 'Masculino', ''),
(104, 'Negra', 'Azuis', 'Crespo', 'Ruivo', 1, 'Masculino', ''),
(105, 'Negra', 'Azuis', 'Crespo', 'Ruivo', 1, 'Masculino', ''),
(106, 'Negra', 'Azuis', 'Crespo', 'Ruivo', 1, 'Masculino', ''),
(107, 'Negra', 'Azuis', 'Crespo', 'Ruivo', 1, 'Masculino', ''),
(113, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.6, 'Feminino', ''),
(114, 'Parda', 'Castanhos', 'Ondulado', 'Castanho', 1.72, 'Masculino', 'Bombadinho, usa oculos'),
(111, 'Branca', 'Pretos', 'Ondulado', 'Preto', 1.77, 'Masculino', 'Cara de bobo'),
(145, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.78, 'Masculino', ''),
(116, 'Branca', 'Pretos', 'Ondulado', 'Castanho', 1.77, 'Masculino', 'cara de bobo,fortin'),
(152, 'Amarela', 'Castanhos', 'Liso', 'Castanho', 1.69, 'Masculino', 'Velho'),
(149, 'Branca', 'Azuis', 'Careca', 'grisalio', 1.8, 'Masculino', 'Sem um olho'),
(150, 'Negra', 'Azuis', 'Careca', 'Outro', 1.8, 'Feminino', 'Marca de nascencia no rosto'),
(148, 'Branca', 'Azuis', 'Careca', 'grisalio', 1.8, 'Masculino', 'Sem um olho'),
(151, 'Amarela', 'Castanhos', 'Liso', 'Castanho', 1.69, 'Masculino', 'Velho'),
(143, 'Parda', 'Pretos', 'Liso', 'Loiro', 1.69, 'Masculino', 'Olho esquerdo'),
(146, 'Parda', 'Castanhos', 'Ondulado', 'Castanho', 1.67, 'Masculino', 'Cara Viado'),
(147, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.6, 'Masculino', ''),
(141, 'Branca', 'Pretos', 'Ondulado', 'Preto', 1.67, 'Masculino', 'Mendigo'),
(153, 'Branca', 'Azuis', 'Liso', 'Loiro', 1.49, 'Feminino', 'mechas vermelhas no cabelo'),
(154, 'Branca', 'Verdes', 'Ondulado', 'Loiro', 1.8, 'Masculino', ''),
(155, 'Amarela', 'Castanhos', 'Liso', 'Preto', 1.75, 'Masculino', 'Pé esquerdo torto'),
(156, 'Parda', 'Verdes', 'Liso', 'Castanho', 1.65, 'Feminino', ''),
(157, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.99, 'Masculino', 'Não tem o dedão esquerdo'),
(158, 'Amarela', 'Castanhos', 'Liso', 'Preto', 1.6, 'Feminino', ''),
(159, 'Branca', 'Castanhos', 'Liso', 'grisalio', 1.56, 'Feminino', ''),
(160, 'Branca', 'Castanhos', 'Ondulado', 'Ruivo', 1.7, 'Feminino', 'Uma tatuagem de borboleta no quadril'),
(161, 'Branca', 'Azuis', 'Liso', 'Loiro', 1.3, 'Feminino', ''),
(162, 'Branca', 'Verdes', 'Crespo', 'Ruivo', 1.94, 'Masculino', 'Tatuagem de leão nas costas'),
(163, 'Branca', 'Verdes', 'Liso', 'grisalio', 1.6, 'Feminino', ''),
(164, 'Branca', 'Azuis', 'Liso', 'Grisalho', 1.78, 'Masculino', ''),
(165, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.68, 'Masculino', ''),
(166, 'Parda', 'Azuis', 'Ondulado', 'Castanho', 1.78, 'Masculino', 'pé direito torto'),
(167, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.58, 'Feminino', ''),
(168, 'Indígena', 'Azuis', 'Ondulado', 'Castanho', 1.65, 'Feminino', ''),
(169, 'Branca', 'Castanhos', 'Crespo', 'Loiro', 1.74, 'Feminino', ''),
(170, 'Negra', 'Castanhos', 'Ondulado', 'Preto', 1.65, 'Feminino', ''),
(171, 'Amarela', 'Castanhos', 'Liso', 'Preto', 1.76, 'Masculino', ''),
(172, 'Negra', 'Castanhos', 'Crespo', 'Castanho', 1.46, 'Masculino', ''),
(173, 'Indígena', 'Castanhos', 'Ondulado', 'Castanho', 1.65, 'Feminino', ''),
(174, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.8, 'Masculino', 'Não tem um dos braços\r\n'),
(175, 'Branca', 'Castanhos', 'Liso', 'grisalio', 1.92, 'Masculino', ''),
(176, 'Amarela', 'Castanhos', 'Liso', 'Preto', 1.85, 'Masculino', ''),
(177, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.62, 'Feminino', ''),
(178, 'Branca', 'Verdes', 'Liso', 'Loiro', 1.78, 'Feminino', ''),
(179, 'Branca', 'Pretos', 'Careca', 'grisalio', 1.8, 'Masculino', 'Mancha nos pés'),
(180, 'Negra', 'Pretos', 'Crespo', 'Castanho', 1.57, 'Feminino', 'Tatuagem de dragão nas costas'),
(181, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.6, 'Feminino', 'Muitas tatuagens nas pernas'),
(182, 'Branca', 'Pretos', 'Liso', 'grisalio', 1.62, 'Masculino', 'Cicatriz no joelho'),
(183, 'Negra', 'Verdes', 'Crespo', 'grisalio', 1.72, 'Masculino', 'Dentes podres, manchas de nascença na área do latíssimo dorso e cicatriz no olho direito.'),
(184, 'Branca', 'Castanhos', 'Liso', 'Castanho', 1.83, 'Feminino', 'Manchas perto da nuca.'),
(185, 'Parda', 'Castanhos', 'Ondulado', 'Preto', 1.38, 'Masculino', 'Calvície no lado esquerdo da nuca.'),
(186, 'Branca', 'Verdes', 'Ondulado', 'grisalio', 1.62, 'Feminino', 'Alzheimer palpável, cortes nos braços, e cegueira no olho esquerdo.'),
(187, 'Negra', 'Castanhos', 'Crespo', 'Preto', 1.94, 'Feminino', 'Dentes separados'),
(188, 'Branca', 'Azuis', 'Liso', 'Loiro', 1.65, 'Feminino', 'Mancha de nascença na perna esquerda'),
(189, 'Branca', 'Castanhos', 'Ondulado', 'Preto', 1.83, 'Feminino', 'Tatuagem de cobra nas costas.');

-- --------------------------------------------------------

--
-- Table structure for table `desaparecido`
--

DROP TABLE IF EXISTS `desaparecido`;
CREATE TABLE IF NOT EXISTS `desaparecido` (
  `idDesaparecido` int NOT NULL AUTO_INCREMENT,
  `nomeDesap` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dataNascDesap` date DEFAULT NULL,
  `dataDesaparecimento` date DEFAULT NULL,
  `ultimoLocal` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `rgDesaparecido` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cpfDesaparecido` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telContato` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `fotoDesaparecido` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idEndereco` int DEFAULT NULL,
  `idAdm` int DEFAULT NULL,
  `idAparencia` int DEFAULT NULL,
  `deletado` datetime DEFAULT NULL,
  PRIMARY KEY (`idDesaparecido`),
  KEY `idEndereco` (`idEndereco`),
  KEY `idAdm` (`idAdm`),
  KEY `idAparencia` (`idAparencia`)
) ENGINE=MyISAM AUTO_INCREMENT=94 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `desaparecido`
--

INSERT INTO `desaparecido` (`idDesaparecido`, `nomeDesap`, `dataNascDesap`, `dataDesaparecimento`, `ultimoLocal`, `rgDesaparecido`, `cpfDesaparecido`, `telContato`, `fotoDesaparecido`, `idEndereco`, `idAdm`, `idAparencia`, `deletado`) VALUES
(69, 'Camila Loures', '1995-02-15', '2024-02-15', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/e0d579d319d7165a8365a87663e79f84.jpg', 129, 4, 113, '2025-05-24 13:34:08'),
(70, 'Pedro Henrique Brito dos Santos', '2007-07-12', '2025-04-29', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/49eb14653b099a929cbb2b55fb6a1efd.jpg', 130, 4, 114, NULL),
(71, 'Gustavo Vieira de Oliveira', '2008-06-24', '2025-04-17', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/fb69e4c53cd73edc32dcdf6886f5ce1f.jpg', 132, 4, 116, NULL),
(72, 'Gabriel Fernandes', '2007-07-27', '2025-05-01', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/2c4cab4b21093d0ee537e4a2875314a4.jpg', 161, 4, 145, NULL),
(73, 'Matheus Nascimento Melo', '2007-03-15', '2025-05-01', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/967ef22f76704051aa74b6e8da8ef854.jpg', 162, 4, 146, NULL),
(74, 'Joaquim Andrade da Silva', '1965-02-10', '2025-05-09', 'Praça da Sé', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/9d08907fcf3e388cbf98fa8b84a1da56.jpg', 169, 4, 151, NULL),
(75, 'Camila Morquez de Oliveira', '2009-06-12', '2024-01-11', 'Rua do Limoeiro, 241; Parada XX de Julho; SP', '11.772.668-0', '402.876.760-13', '(11) 99288-3950', '/trail/imagens/pessoas/placeholder.jpg', 171, 4, 153, NULL),
(76, 'Marcos Nerui Villa', '1997-11-06', '2024-06-28', 'Rua do Limoeiro, 212, SP', '42.442.069-7', '813.046.510-88', '(11) 79433-2555', '/trail/imagens/pessoas/desaparecidos/9d4a31e04aec35069ce22123977015aa.jpg', 173, 4, 155, NULL),
(77, 'Miguel Martinez', '2000-07-11', '2022-01-28', 'Rua dos Camaradas, 90, MS', '19.989.180-1', '127.834.830-17', '(67) 97981-1744', '/trail/imagens/pessoas/desaparecidos/c2333967590b15c4f235968bc0e03b33.jpg', 175, 4, 157, NULL),
(78, 'Dolores Magnólia', '1964-07-09', '2019-02-21', 'Rua do Principe', '48.644.484-3', '964.593.190-81', '(11) 45681-2453', '/trail/imagens/pessoas/desaparecidos/e667f159079a2eae8c9913c5104f9136.jpg', 177, 4, 159, NULL),
(79, 'Ana Julia Mascarenhas', '2016-11-24', '2025-01-09', 'Rua Doutor Laudo de Camargo', '21.505.111-7', '253.846.100-69', '(11) 13546-8799', '/trail/imagens/pessoas/desaparecidos/88d238fbe6c6ee58ead8bb87c8caf314.jpg', 179, 4, 161, NULL),
(80, 'Madalena Villela', '1959-10-21', '2023-10-28', 'Rua Doutor Euclides da Cunha Viana', '36.357.882-1', '253.846.100-69', '(11) 54497-8700', '/trail/imagens/pessoas/desaparecidos/749fbf2ad044e004abae02570cce7f8f.jpg', 181, 4, 163, NULL),
(81, 'Juliana Menezes', '1998-11-18', '2020-04-24', 'Rua Guaruma, 502', '17.447.621-8', '085.813.900-64', '(11) 48236-7556', '/trail/imagens/pessoas/desaparecidos/4e519bb094c9d3a569c80cb714724786.jpg', 183, 4, 165, NULL),
(82, 'Marina Magdalena de Oliveira', '1970-11-12', '2022-11-16', 'Rua Salvador Lozano', '17.781.146-8', '432.037.430-43', '(11) 14548-7379', '/trail/imagens/pessoas/desaparecidos/d5211ea7d43753377766a9be54fa4f1e.jpg', 185, 4, 167, NULL),
(83, 'Sarah Pereira', '1994-11-16', '2022-02-02', 'Rua Irani Bastos Malta', '34.962.259-0', '023.432.430-93', '(11) 23459-8769', '/trail/imagens/pessoas/desaparecidos/3eb571992ed9bb6efc2bb3c047c95049.jpg', 187, 4, 169, NULL),
(84, 'Marcos Castro Alves', '2013-01-29', '2024-08-23', 'Rua Guido de Arezzo', '39.169.772-9', '237.410.870-84', '(11) 78934-5678', '/trail/imagens/pessoas/desaparecidos/4de42bec56cebcbb46d778dfaf110092.jpg', 190, 4, 172, NULL),
(85, 'Alexandre', '1987-07-09', '2017-11-15', 'Rua Roraima', '39.476.334-8', '226.371.540-12', '(13) 33683-3004', '/trail/imagens/pessoas/desaparecidos/865111e9764b906d9c850ad425e3d1d0.jpg', 192, 4, 174, NULL),
(86, 'Johnatan Macedo', '1981-06-09', '2023-05-11', 'Rua Bernardino Correia', '32.854.945-9', '107.507.760-56', '(21) 11247-7235', '/trail/imagens/pessoas/desaparecidos/c21356ae0a049992173fb51584880933.jpg', 193, 4, 175, NULL),
(87, 'Minerva Santos', '1987-02-05', '2017-06-06', 'Rua Maria Quitéria', '33.240.151-0', '231.030.180-96', '(21) 31273-6712', '/trail/imagens/pessoas/desaparecidos/1713bf515e1d1723ca1dda86ed92dba5.jpg', 195, 4, 177, NULL),
(88, 'Alcino de Oliveira', '2002-06-06', '2025-06-03', 'Rua Nepal, Jardim São Marcos, SP', '44.695.451-2', '865.040.540-10', '(11) 99231-2261', '/trail/imagens/pessoas/desaparecidos/39572628c6f36ab4265f687a945c2797.jpg', 198, 4, 180, NULL),
(89, 'Marcelo Almeida Santos', '1961-01-27', '2023-06-15', 'Avenida Colombano Teixeira, Centro, SP', '11.550.465-5', '906.918.860-08', '(18) 97523-3844', '/trail/imagens/pessoas/desaparecidos/2119efa57ea6fabf1bac87a45878d931.jpg', 200, 4, 182, NULL),
(90, 'Marindalva Euclides Menezes ', '2000-03-21', '2025-02-24', 'Rua Padre Targino Sobrinho, Centro, PB', '26.282.516-8', '135.043.010-23', '(83) 98544-8788', '/trail/imagens/pessoas/placeholder.jpg', 202, 4, 184, NULL),
(91, 'Kaique Inácio Alberto', '2011-12-18', '2018-03-04', 'Rua Rego Barros, Centro, AC', '12.169.662-5', '908.860.810-50', '(68) 98956-3464', '/trail/imagens/pessoas/desaparecidos/426fbea58316db37233e5c4210e93dfa.jpg', 203, 4, 185, NULL),
(92, 'Aldenice Aldeniana Brito ', '1958-05-24', '2017-11-24', 'Avenida dos Jesuítas, Centro, PI', '32.139.376-4', '566.200.960-00', '(86) 98433-5179', '/trail/imagens/pessoas/placeholder.jpg', 204, 4, 186, NULL),
(93, 'Mariana González do Nascimento', '2004-03-31', '2024-12-06', 'Rua Primavera, Pinhal, SP', '46.905.667-8', '153.218.450-69', '(13) 99832-1938', '/trail/imagens/pessoas/desaparecidos/40e785a2a55b62c040acc9acef9fdf58.jpg', 207, 4, 189, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `endereco`
--

DROP TABLE IF EXISTS `endereco`;
CREATE TABLE IF NOT EXISTS `endereco` (
  `idEndereco` int NOT NULL AUTO_INCREMENT,
  `estado` varchar(2) COLLATE utf8mb4_general_ci NOT NULL,
  `cidade` varchar(300) COLLATE utf8mb4_general_ci NOT NULL,
  `bairro` varchar(300) COLLATE utf8mb4_general_ci NOT NULL,
  `rua` varchar(300) COLLATE utf8mb4_general_ci NOT NULL,
  `numero` int NOT NULL,
  `numApartamento` int DEFAULT NULL,
  `cep` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idEndereco`)
) ENGINE=MyISAM AUTO_INCREMENT=208 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `endereco`
--

INSERT INTO `endereco` (`idEndereco`, `estado`, `cidade`, `bairro`, `rua`, `numero`, `numApartamento`, `cep`) VALUES
(13, 'SP', 'São Paulo', 'Conjunto Residencial José Bonifácio', 'Rua Virgínia Ferni', 400, 2, '08253-000'),
(14, 'SP', 'São Paulo', 'Conjunto Residencial José Bonifácio', 'Rua Virgínia Ferni', 800, 23, '08253-000'),
(15, 'SP', 'São Paulo', 'Conjunto Residencial José Bonifácio', 'Rua Virgínia Ferni', 800, 23, '08253-000'),
(5, 'SP', 'São Paulo', 'Conjunto Residencial José Bonifácio', 'Rua Virgínia Ferni', 401, 0, '08253-000'),
(16, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(17, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(18, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(9, 'MS', 'Campo Grande', 'Jardim Tijuca', 'Avenida Doutor Nasri Siufi', 67, 0, '79094'),
(10, 'SP', 'São Paulo', 'Conjunto Residencial José Bonifácio', 'Rua Virgínia Ferni', 801, 12, '8253'),
(12, 'SP', 'São Paulo', 'Conjunto Residencial José Bonifácio', 'Rua Virgínia Ferni', 400, 0, '08253-000'),
(79, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(78, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(77, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(76, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(75, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(74, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(73, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(72, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(71, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(70, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(69, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(68, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(67, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(66, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(65, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(64, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(63, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(62, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(61, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(60, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(59, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(40, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(58, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(57, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(56, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(55, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(54, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(53, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(52, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(51, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(50, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 177, 0, '08295-210'),
(80, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(81, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(82, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(83, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(84, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(85, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(86, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(87, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(88, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(89, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(90, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(91, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(92, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(93, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(94, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(95, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(96, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(97, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(98, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(99, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(100, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(101, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(102, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(103, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(104, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(105, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(106, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(107, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(108, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(109, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(110, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(111, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(112, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(113, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(114, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(115, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(116, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(117, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(118, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(119, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(120, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(121, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(122, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 800, 0, '08295-210'),
(161, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(129, 'ES', 'Guarapari', 'Praia do Morro', 'Praça Belo Horizonte', 40, 0, '29216-680'),
(125, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(130, 'SP', 'São Paulo', 'Vila Nova Curuçá', 'Avenida Nordestina', 4529, 0, '08032-000'),
(127, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(132, 'RJ', 'Maricá', 'Balneário Bambuí (Ponta Negra)', 'Rua Sessenta e Nove A', 800, 0, '24920-315'),
(170, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(169, 'SP', 'São Paulo', 'Perdizes', 'Rua Pinto Gonçalves', 70, 29, '05005-010'),
(168, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Domenico Belli', 70, 0, '08295-210'),
(166, 'SP', 'São Paulo', 'Cidade Satélite Santa Bárbara', 'Rua Deinos', 165, 0, '08340-100'),
(167, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 180, 0, '08270-070'),
(165, 'SP', 'Araçatuba', 'Jardim Nova Yorque', 'Avenida Brasília', 90, 0, '16018-000'),
(164, 'SP', 'Araçatuba', 'Jardim Nova Yorque', 'Avenida Brasília', 90, 0, '16018-000'),
(163, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 800, 0, '08270-070'),
(159, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 178, 0, '08270-070'),
(162, 'SP', 'São Paulo', 'Santa Efigênia', 'Rua General Couto de Magalhães', 100, 0, '01212-030'),
(157, 'SP', 'São Paulo', 'Vila Carmosina', 'Rua Santa Marcelina', 177, 0, '08270-070'),
(171, 'SP', 'Guarulhos', 'Parque Santos Dumont', 'Viela Umarizal', 40, 0, '07152-081'),
(172, 'SP', 'Campinas', 'Residencial Parque das Araucárias', 'Rua do Fogo-Apagou', 456, 0, '13105-811'),
(173, 'SP', 'Americana', 'São Manoel', 'Rua Gesuel Arcaro', 623, 0, '13472-060'),
(174, 'SP', 'Paulínia', 'Parque Brasil 500', 'Rua José Pereira', 20, 0, '13141-024'),
(175, 'MS', 'Campo Grande', 'Residencial Oliveira', 'Rua João Ribeiro Guimarães', 789, 0, '79091-651'),
(176, 'MS', 'Campo Grande', 'Residencial Gama', 'Rua Júlia Budib', 70, 0, '79015-184'),
(177, 'RJ', 'Duque de Caxias', 'Pilar', 'Rua Senhor dos Passos', 125, 0, '25233-223'),
(178, 'RJ', 'Rio de Janeiro', 'Costa Barros', 'Beco da Princesa', 20, 0, '21515-510'),
(179, 'SP', 'Franca', 'Jardim Redentor', 'Rua Doutor Péricles Maciel', 4040, 0, '14409-280'),
(180, 'SP', 'Assis', 'Residencial Park Bambu', 'Rua Ofélia Pimentel', 78, 0, '19801-275'),
(181, 'SP', 'Itapevi', 'Vila São João', 'Rua Alcides de Abreu', 83, 0, '06653-320'),
(182, 'SP', 'Itatiba', 'Jardim Delforno', 'Avenida Emília Mazoni', 764, 0, '13251-193'),
(183, 'SP', 'Bauru', 'Jardim Silvestre II', 'Rua Maria José Vieira da Silva', 407, 0, '17025-827'),
(184, 'SP', 'Ferraz de Vasconcelos', 'Tanquinho', 'Travessa Santa Rita', 30, 0, '08533-015'),
(185, 'SP', 'São Caetano do Sul', 'Centro', 'Rua Manoel Coelho', 473, 0, '09510-101'),
(186, 'SP', 'Ourinhos', 'Centro', 'Travessa Treze de Dezembro', 86, 0, '19900-109'),
(187, 'SP', 'São Paulo', 'Chácara Santo Hubertus', 'Rua Diógenes dos Santos Melquisedec', 654, 0, '04886-030'),
(188, 'SP', 'Guarulhos', 'Parque Santo Antônio', 'Rua Guaí', 49, 0, '07062-061'),
(189, 'SP', 'Leme', 'Jardim Residencial Cambuhy', 'Rua Waldemar Zillo', 789, 0, '13610-895'),
(190, 'SP', 'Marília', 'Palmital', 'Rua Félicio Pereira de Souza', 168, 0, '17511-363'),
(191, 'SP', 'Araraquara', 'Jardim São Jorge', 'Avenida Paulo Pereira Ayres', 623, 0, '14807-118'),
(192, 'SP', 'Campinas', 'Parque Taquaral', 'Praça Melotti Giovanni', 94, 0, '13087-059'),
(193, 'RJ', 'Campos dos Goytacazes', 'Parque Jóquei Club', 'Travessa Osvaldo de Almeida Miranda', 172, 0, '28020-060'),
(194, 'RJ', 'São Gonçalo', 'Nova Cidade', 'Rua João Peixoto', 734, 0, '24455-295'),
(195, 'RJ', 'Rio de Janeiro', 'Vargem Grande', 'Rua Mário Lisboa de Carvalho', 45, 0, '22785-595'),
(196, 'RJ', 'Japeri', 'Citrópolis', 'Rua Tóquio', 349, 0, '26425-340'),
(197, 'SP', 'Barretos', 'Jardim Soares', 'Avenida Doutor Francisco de Assis Bezerra Filho', 233, 0, '14784-342'),
(198, 'SP', 'Embu das Artes', 'Jardim Emílio Carlos', 'Avenida Irene', 99, 0, '06820-290'),
(199, 'MG', 'Patos de Minas', 'Alto dos Caiçaras', 'Rua Carvalho', 985, 0, '38702-224'),
(200, 'SP', 'Altinópolis', 'Centro', 'Rua Coronel Honório Palma', 67, 0, '14350-970'),
(201, 'SP', 'Bálsamo', 'Centro', 'Rua Minas Gerais', 428, 0, '15140-970'),
(202, 'PB', 'Arara', 'Centro', 'Rua Hermes Lira', 87, 0, '58396-970'),
(203, 'AC', 'Mâncio Lima', 'Centro', 'Rua Alberto Gadelha', 999, 0, '69990-970'),
(204, 'PI', 'Assunção do Piauí', 'Centro', 'Rua Nilo Campelo de Matos', 106, 0, '64333-970'),
(205, 'PI', 'Coronel José Dias', 'Centro', 'Avenida Juscelino Kubitschek', 71, 0, '64793-970'),
(206, 'SP', 'Aramina', 'Centro', 'Rua Capitão Scandiuzzi', 72, 0, '14550-970'),
(207, 'SP', 'Cajuru', 'Centro', 'Rua José Bonifácio', 12, 0, '14240-970');

-- --------------------------------------------------------

--
-- Table structure for table `indigente`
--

DROP TABLE IF EXISTS `indigente`;
CREATE TABLE IF NOT EXISTS `indigente` (
  `idIndigente` int NOT NULL AUTO_INCREMENT,
  `fotoIndigente` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idadeAparente` int NOT NULL,
  `dataEncontrado` date DEFAULT NULL,
  `localEncontrado` int NOT NULL,
  `localAtual` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `telContato` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `idEndereco` int DEFAULT NULL,
  `idAdm` int DEFAULT NULL,
  `idAparencia` int DEFAULT NULL,
  `deletado` datetime DEFAULT NULL,
  PRIMARY KEY (`idIndigente`),
  KEY `idEndereco` (`idEndereco`),
  KEY `idAdm` (`idAdm`),
  KEY `idAparencia` (`idAparencia`)
) ENGINE=MyISAM AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `indigente`
--

INSERT INTO `indigente` (`idIndigente`, `fotoIndigente`, `idadeAparente`, `dataEncontrado`, `localEncontrado`, `localAtual`, `telContato`, `idEndereco`, `idAdm`, `idAparencia`, `deletado`) VALUES
(15, '/trail/imagens/pessoas/placeholder.jpg', 17, '2025-04-11', 0, 'Hospital Santa Marcelina', '(99) 99999-9999', 127, 15, 111, '2025-05-24 09:48:52'),
(44, '/trail/imagens/pessoas/indigentes/13c6a04def9f709b5ad369b5ca79aca5.jpg', 67, '2024-06-06', 0, 'Necrotério Santa Marcelina', '(99) 99999-9999', 159, 4, 143, NULL),
(42, '/trail/imagens/pessoas/indigentes/1fcad468110f8fbad1b62e0e9dee6e4c.jpg', 18, '2025-01-01', 0, 'Hospital Santa Marcelina', '(99) 99999-9998', 157, 4, 141, NULL),
(46, '/trail/imagens/pessoas/placeholder.jpg', 23, '2023-07-20', 0, 'Necrotério Santa Marcelina', '(99) 99999-9999', 163, 4, 147, NULL),
(47, '/trail/imagens/pessoas/indigentes/bbbd632a6e2f9bc10102069ca03cca3c.jpg', 32, '2025-05-02', 0, 'Delegacia Federal', '(99) 99999-9999', 164, 14, 148, '2025-05-09 15:23:50'),
(48, '/trail/imagens/pessoas/indigentes/25e280b382cf610e6aaecf040e73dbc2.jpg', 32, '2025-05-02', 0, 'Delegacia Federal', '(99) 99999-9999', 165, 14, 149, '2025-05-09 15:22:58'),
(49, '', 15, '2007-07-19', 0, 'Hospital Santa Marcelina', '(99) 99999-9999', 167, 4, 150, '2025-05-13 19:01:15'),
(50, '/trail/imagens/pessoas/placeholder.jpg', 16, '2025-05-02', 0, 'Hospital Santa Marcelina', '(99) 99999-9999', 170, 4, 152, NULL),
(51, '/trail/imagens/pessoas/placeholder.jpg', 30, '2025-01-10', 0, 'Hospital Santa Marcelina', '(11) 99288-3950', 172, 4, 154, NULL),
(52, '/trail/imagens/pessoas/placeholder.jpg', 20, '2025-02-14', 0, 'Necrotério Minha Paz', '(11) 32359-2342', 174, 4, 156, NULL),
(53, '/trail/imagens/pessoas/placeholder.jpg', 80, '2025-04-10', 0, 'Necrotério Minha Paz', '(67) 12354-5855', 176, 4, 158, NULL),
(54, '/trail/imagens/pessoas/placeholder.jpg', 27, '2023-07-11', 0, 'Necrotério Santa Cruz', '(11) 32359-2144', 178, 4, 160, NULL),
(55, '/trail/imagens/pessoas/placeholder.jpg', 46, '2025-03-13', 0, 'Delegacia de policia de Assis', '(67) 12354-7694', 180, 4, 162, NULL),
(56, '/trail/imagens/pessoas/indigentes/23f381c1787b6f2dde06a225f38ec5e8.jpg', 65, '2025-04-18', 0, 'Hospital Maria Magdalena', '(11) 98234-8162', 182, 4, 164, NULL),
(57, '/trail/imagens/pessoas/placeholder.jpg', 19, '2025-02-07', 0, 'Sanatório Maria Carmen', '(11) 37458-2342', 184, 4, 166, NULL),
(58, '/trail/imagens/pessoas/placeholder.jpg', 46, '2025-06-12', 0, 'Hospital Arconte ', '(11) 11231-5120', 186, 4, 168, NULL),
(59, '/trail/imagens/pessoas/placeholder.jpg', 62, '2025-02-14', 0, 'Necrotério Parque São Pedro', '(11) 18642-1264', 188, 4, 170, NULL),
(60, '/trail/imagens/pessoas/placeholder.jpg', 25, '2024-12-21', 0, 'Necrotério Municipal de São Paulo', '(11) 16822-4825', 189, 4, 171, NULL),
(61, '/trail/imagens/pessoas/placeholder.jpg', 20, '2013-11-13', 0, 'Cemitério Bom descanso', '(67) 11234-7221', 191, 4, 173, NULL),
(62, '/trail/imagens/pessoas/placeholder.jpg', 35, '2024-05-10', 0, 'Sanatório Mãe Mercedes', '(21) 1235-7834', 194, 4, 176, NULL),
(63, '/trail/imagens/pessoas/placeholder.jpg', 25, '2015-06-02', 0, 'Cemitério Saudade Eterna', '(21) 99621-9673', 196, 4, 178, NULL),
(64, '/trail/imagens/pessoas/placeholder.jpg', 60, '2000-02-21', 0, 'Cemitério Municipal de Barretos', '(17) 98642-8262', 197, 4, 179, NULL),
(65, '/trail/imagens/pessoas/indigentes/f24bf3302d268b1e4dd2e6830b4be84a.jpg', 30, '2023-03-30', 0, 'Rua Carvalho, Alto dos Caiçaras, MG', '(34) 97216-0987', 199, 4, 181, NULL),
(66, '/trail/imagens/pessoas/indigentes/552e11aafe3ce31a8b5f975ae1fe9148.jpg', 63, '2021-08-12', 0, 'Rua Minas Gerais, Centro, SP', '(11) 97456-1284', 201, 4, 183, NULL),
(67, '/trail/imagens/pessoas/placeholder.jpg', 29, '2025-03-21', 0, 'Avenida Juscelino Kubitschek, Centro, PI', '(89) 98672-0381', 205, 4, 187, NULL),
(68, '/trail/imagens/pessoas/indigentes/6657f3a7caccd4342312e2624b8663cf.jpg', 21, '2024-03-22', 0, 'Rua Capitão Scandiuzzi, Centro, SP', '(13) 97266-6207', 206, 4, 188, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `log_acoes`
--

DROP TABLE IF EXISTS `log_acoes`;
CREATE TABLE IF NOT EXISTS `log_acoes` (
  `idAcao` int NOT NULL AUTO_INCREMENT,
  `idAdm` int DEFAULT NULL,
  `acao` enum('cadastro','edicao','exclusao','restauracao','login','logout') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tabelaAfetada` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idRegistro` int DEFAULT NULL,
  `antes` text COLLATE utf8mb4_general_ci,
  `depois` text COLLATE utf8mb4_general_ci,
  `dataHora` datetime DEFAULT CURRENT_TIMESTAMP,
  `ipOrigem` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idAcao`)
) ENGINE=MyISAM AUTO_INCREMENT=228 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_acoes`
--

INSERT INTO `log_acoes` (`idAcao`, `idAdm`, `acao`, `tabelaAfetada`, `idRegistro`, `antes`, `depois`, `dataHora`, `ipOrigem`) VALUES
(4, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-04-30 12:20:05', '::1'),
(3, 4, 'exclusao', 'desaparecido', 69, NULL, NULL, '2025-04-30 11:18:40', '::1'),
(5, 4, 'login', 'administrador', 4, NULL, NULL, '2025-04-30 12:23:44', '::1'),
(6, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-04-30 12:23:53', '::1'),
(7, 4, 'login', 'administrador', 4, NULL, NULL, '2025-04-30 12:25:28', '::1'),
(8, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-04-30 12:25:35', '::1'),
(9, 4, 'login', 'administrador', 4, NULL, NULL, '2025-04-30 13:39:20', '::1'),
(10, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-04-30 16:29:43', '::1'),
(11, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-02 14:37:07', '::1'),
(12, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-07 17:39:15', '::1'),
(13, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-09 10:38:44', '::1'),
(14, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-09 14:29:09', '::1'),
(15, 14, 'login', 'administrador', 14, NULL, NULL, '2025-05-09 14:29:32', '::1'),
(16, 14, 'edicao', 'administrador', 14, NULL, NULL, '2025-05-09 15:07:54', '::1'),
(17, 14, 'cadastro', 'desaparecido', 48, NULL, NULL, '2025-05-09 15:21:16', '::1'),
(18, 14, 'exclusao', 'indigente', 48, NULL, NULL, '2025-05-09 15:22:58', '::1'),
(19, 14, 'exclusao', 'indigente', 47, NULL, NULL, '2025-05-09 15:23:50', '::1'),
(20, 14, 'logout', 'administrador', 14, NULL, NULL, '2025-05-09 16:03:44', '::1'),
(21, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-09 16:11:29', '::1'),
(22, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-09 16:12:21', '::1'),
(23, 16, 'login', 'administrador', 16, NULL, NULL, '2025-05-09 16:12:40', '::1'),
(24, 16, 'exclusao', 'desaparecido', 73, NULL, NULL, '2025-05-09 16:14:21', '::1'),
(25, 16, 'restauracao', 'desaparecido', 73, NULL, NULL, '2025-05-10 12:46:57', '::1'),
(26, 16, 'restauracao', 'desaparecido', 69, NULL, NULL, '2025-05-10 12:47:07', '::1'),
(27, 16, 'exclusao', 'desaparecido', 73, NULL, NULL, '2025-05-10 12:47:23', '::1'),
(28, 16, 'exclusao', 'desaparecido', 70, NULL, NULL, '2025-05-10 12:49:06', '::1'),
(29, 16, 'restauracao', 'desaparecido', 70, NULL, NULL, '2025-05-10 12:49:10', '::1'),
(30, 16, 'restauracao', 'desaparecido', 73, NULL, NULL, '2025-05-10 12:49:13', '::1'),
(31, 16, 'logout', 'administrador', 16, NULL, NULL, '2025-05-10 13:13:33', '::1'),
(87, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-12 20:19:53', '::1'),
(86, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-12 20:14:52', '::1'),
(85, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-12 20:12:43', '::1'),
(84, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-12 20:12:39', '::1'),
(83, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-12 20:11:41', '::1'),
(82, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-12 20:11:39', '::1'),
(81, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-12 20:10:37', '::1'),
(80, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-12 20:09:03', '::1'),
(79, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-12 20:08:52', '::1'),
(78, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-12 20:08:49', '::1'),
(77, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-12 20:08:02', '::1'),
(88, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-12 20:20:01', '::1'),
(101, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:01:44', '::1'),
(100, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:01:31', '::1'),
(99, 4, 'exclusao', 'indigente', 49, NULL, NULL, '2025-05-13 19:01:15', '::1'),
(98, 4, 'edicao', 'indigente', 49, NULL, NULL, '2025-05-13 18:58:37', '::1'),
(97, 4, 'edicao', 'indigente', 49, NULL, NULL, '2025-05-13 18:58:31', '::1'),
(96, 4, 'edicao', 'indigente', 49, NULL, NULL, '2025-05-13 18:55:44', '::1'),
(95, 4, 'edicao', 'indigente', 49, NULL, NULL, '2025-05-13 18:55:37', '::1'),
(94, 4, 'edicao', 'indigente', 49, NULL, NULL, '2025-05-13 18:55:20', '::1'),
(93, 4, 'cadastro', 'indigente', 49, NULL, NULL, '2025-05-13 18:53:33', '::1'),
(92, 4, 'restauracao', 'desaparecido', 73, NULL, NULL, '2025-05-12 20:29:38', '::1'),
(91, 4, 'exclusao', 'desaparecido', 73, NULL, NULL, '2025-05-12 20:28:37', '::1'),
(90, 4, 'restauracao', 'desaparecido', 73, NULL, NULL, '2025-05-12 20:25:43', '::1'),
(89, 4, 'exclusao', 'desaparecido', 73, NULL, NULL, '2025-05-12 20:25:38', '::1'),
(76, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-10 14:13:32', '::1'),
(102, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:03:36', '::1'),
(103, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:03:51', '::1'),
(104, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:04:43', '::1'),
(105, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:05:01', '::1'),
(106, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:05:12', '::1'),
(107, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:05:23', '::1'),
(108, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:05:45', '::1'),
(109, 4, 'edicao', 'desaparecido', 73, NULL, NULL, '2025-05-13 19:07:54', '::1'),
(110, 4, 'edicao', 'desaparecido', 73, NULL, NULL, '2025-05-13 19:08:13', '::1'),
(111, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:09:07', '::1'),
(112, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:09:28', '::1'),
(113, 4, 'edicao', 'indigente', 44, NULL, NULL, '2025-05-13 19:09:34', '::1'),
(114, 4, 'exclusao', 'desaparecido', 69, NULL, NULL, '2025-05-18 19:13:59', '::1'),
(115, 4, 'exclusao', 'usuario', 20, NULL, NULL, '2025-05-20 16:59:20', '::1'),
(116, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-21 21:30:52', '::1'),
(117, 17, 'cadastro', 'administrador', 17, NULL, NULL, '2025-05-21 21:32:56', '::1'),
(118, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-22 15:23:45', '::1'),
(171, 4, 'exclusao', 'desaparecido', 69, NULL, NULL, '2025-05-24 13:34:08', '::1'),
(170, 4, 'edicao', 'administrador', 4, NULL, NULL, '2025-05-24 13:32:47', '::1'),
(149, 4, 'cadastro', 'desaparecido', 74, NULL, NULL, '2025-05-22 21:02:59', '::1'),
(150, 4, 'cadastro', 'indigente', 50, NULL, NULL, '2025-05-22 21:13:49', '::1'),
(151, 4, 'exclusao', 'usuario', 15, NULL, NULL, '2025-05-23 18:28:14', '::1'),
(152, 4, 'restauracao', 'usuario', 15, NULL, NULL, '2025-05-23 18:28:22', '::1'),
(153, 4, 'exclusao', 'administrador', 14, NULL, NULL, '2025-05-23 19:41:16', '::1'),
(154, 4, 'restauracao', 'administrador', 14, NULL, NULL, '2025-05-23 19:42:55', '::1'),
(155, 4, 'exclusao', 'administrador', 11, NULL, NULL, '2025-05-23 20:34:36', '::1'),
(156, 4, 'restauracao', 'usuario', 15, NULL, NULL, '2025-05-23 20:35:03', '::1'),
(157, 4, 'restauracao', 'usuario', 15, NULL, NULL, '2025-05-23 20:35:16', '::1'),
(158, 4, 'restauracao', 'usuario', 20, NULL, NULL, '2025-05-23 20:36:14', '::1'),
(159, 4, 'restauracao', 'usuario', 20, NULL, NULL, '2025-05-23 20:36:21', '::1'),
(160, 4, 'restauracao', 'administrador', 11, NULL, NULL, '2025-05-23 20:36:28', '::1'),
(161, 4, 'restauracao', 'usuario', 15, NULL, NULL, '2025-05-23 20:37:20', '::1'),
(162, 4, 'exclusao', 'indigente', 15, NULL, NULL, '2025-05-24 09:48:52', '::1'),
(163, 4, 'restauracao', 'desaparecido', 69, NULL, NULL, '2025-05-24 10:03:56', '::1'),
(164, 4, 'edicao', 'administrador', 9, NULL, NULL, '2025-05-24 10:27:45', '::1'),
(165, 4, 'edicao', 'administrador', 9, NULL, NULL, '2025-05-24 10:29:24', '::1'),
(166, 4, 'edicao', 'administrador', 9, NULL, NULL, '2025-05-24 10:29:44', '::1'),
(167, 4, 'edicao', 'administrador', 9, NULL, NULL, '2025-05-24 10:30:30', '::1'),
(168, 4, 'edicao', 'administrador', 9, NULL, NULL, '2025-05-24 10:31:06', '::1'),
(169, 4, 'edicao', 'administrador', 9, NULL, NULL, '2025-05-24 10:31:24', '::1'),
(173, 4, 'edicao', 'administrador', 9, 'nome:Vitor Sena Guedes; dataNasc:2025-04-15; cpf:999.999.999-99; telefone:(99) 99999-9999; numero:800; numApartamento:0; ', 'nome:Vitor Sena Guedes da Silva; dataNasc:2007-06-07; cpf:999.999.999-98; telefone:(99) 99999-9998; numero:801; numApartamento:12; ', '2025-05-24 23:04:49', '::1'),
(172, 4, 'edicao', 'administrador', 4, 'numero:400; numApartamento:0; ', 'numero:401; numApartamento:; ', '2025-05-24 23:02:53', '::1'),
(148, 4, 'edicao', 'administrador', 17, 'ativo=0', 'ativo=1', '2025-05-22 17:22:40', '::1'),
(174, 4, 'edicao', 'administrador', 23, 'cpfUser: 999.999.999-99 | ', 'cpfUser: 999.999.999-98 | ', '2025-05-24 23:25:36', '::1'),
(175, 4, 'edicao', 'administrador', 23, 'cpfUser: 999.999.999-98 | ', 'cpfUser: 999.999.999-99 | ', '2025-05-24 23:26:48', '::1'),
(176, 4, 'edicao', 'desaparecido', 74, 'nomeDesap: Joaquim Andrade da Silva | fotoDesaparecido: /trail/imagens/pessoas/desaparecidos/9d08907fcf3e388cbf98fa8b84a1da56.jpg | estado:  | cidade:  | bairro:  | rua:  | numero:  | numApartamento:  | cep:  | corPele:  | corOlhos:  | corCabelo:  | tipoCabelo:  | altura:  | genero:  | caracteristicasUnicas:  | ', 'nomeDesap: Joaquim Andrade da Silvo | fotoDesaparecido:  | estado: SP | cidade: São Paulo | bairro: Perdizes | rua: Rua Pinto Gonçalves | numero: 70 | numApartamento: 29 | cep: 05005-010 | corPele: Parda | corOlhos: Castanhos | corCabelo: Castanho | tipoCabelo: Liso | altura: 1.69 | genero: Masculino | caracteristicasUnicas: Velho | ', '2025-05-24 23:37:20', '::1'),
(179, 4, 'edicao', 'indigente', 42, 'idadeAparente: 17 | telContato: (99) 99999-9999 | numApartamento: 0 | ', 'idadeAparente: 18 | telContato: (99) 99999-9998 | numApartamento:  | ', '2025-05-24 23:43:21', '::1'),
(178, 4, 'edicao', 'desaparecido', 74, 'nomeDesap: Joaquim Andrade da Silvo | corPele: Parda | ', 'nomeDesap: Joaquim Andrade da Silva | corPele: Amarela | ', '2025-05-24 23:42:18', '::1'),
(180, 4, 'login', 'administrador', 4, NULL, NULL, '2025-06-05 16:05:04', '::1'),
(181, 4, 'cadastro', 'desaparecido', 75, NULL, NULL, '2025-06-05 16:11:45', '::1'),
(182, 4, 'cadastro', 'indigente', 51, NULL, NULL, '2025-06-05 16:53:43', '::1'),
(183, 4, 'cadastro', 'desaparecido', 76, NULL, NULL, '2025-06-05 16:55:35', '::1'),
(184, 4, 'cadastro', 'indigente', 52, NULL, NULL, '2025-06-05 16:59:44', '::1'),
(185, 4, 'cadastro', 'desaparecido', 77, NULL, NULL, '2025-06-05 17:05:05', '::1'),
(186, 4, 'cadastro', 'indigente', 53, NULL, NULL, '2025-06-05 17:07:49', '::1'),
(187, 4, 'cadastro', 'desaparecido', 78, NULL, NULL, '2025-06-05 17:10:51', '::1'),
(188, 4, 'cadastro', 'indigente', 54, NULL, NULL, '2025-06-05 17:14:15', '::1'),
(189, 4, 'cadastro', 'desaparecido', 79, NULL, NULL, '2025-06-05 17:18:04', '::1'),
(190, 4, 'cadastro', 'indigente', 55, NULL, NULL, '2025-06-05 17:20:39', '::1'),
(191, 4, 'cadastro', 'desaparecido', 80, NULL, NULL, '2025-06-05 17:25:13', '::1'),
(192, 4, 'login', 'administrador', 4, NULL, NULL, '2025-06-06 13:53:10', '::1'),
(193, 4, 'cadastro', 'indigente', 56, NULL, NULL, '2025-06-06 14:33:00', '::1'),
(194, 4, 'edicao', 'indigente', 56, 'idadeAparente: 20 | numApartamento: 0 | corCabelo: grisalio | ', 'idadeAparente: 65 | numApartamento:  | corCabelo: Grisalho | ', '2025-06-06 14:33:31', '::1'),
(195, 4, 'cadastro', 'desaparecido', 81, NULL, NULL, '2025-06-06 14:37:28', '::1'),
(196, 4, 'cadastro', 'indigente', 57, NULL, NULL, '2025-06-06 14:41:21', '::1'),
(197, 4, 'cadastro', 'desaparecido', 82, NULL, NULL, '2025-06-06 14:46:15', '::1'),
(198, 4, 'cadastro', 'indigente', 58, NULL, NULL, '2025-06-06 14:50:21', '::1'),
(199, 4, 'cadastro', 'desaparecido', 83, NULL, NULL, '2025-06-06 14:57:55', '::1'),
(200, 4, 'cadastro', 'indigente', 59, NULL, NULL, '2025-06-06 15:07:16', '::1'),
(201, 4, 'cadastro', 'indigente', 60, NULL, NULL, '2025-06-06 16:24:14', '::1'),
(202, 4, 'cadastro', 'desaparecido', 84, NULL, NULL, '2025-06-06 16:28:44', '::1'),
(203, 4, 'cadastro', 'indigente', 61, NULL, NULL, '2025-06-06 16:51:45', '::1'),
(204, 4, 'cadastro', 'desaparecido', 85, NULL, NULL, '2025-06-06 16:54:32', '::1'),
(205, 4, 'cadastro', 'desaparecido', 86, NULL, NULL, '2025-06-06 16:59:15', '::1'),
(206, 4, 'cadastro', 'indigente', 62, NULL, NULL, '2025-06-06 17:01:30', '::1'),
(207, 4, 'cadastro', 'desaparecido', 87, NULL, NULL, '2025-06-06 17:07:15', '::1'),
(208, 4, 'cadastro', 'indigente', 63, NULL, NULL, '2025-06-06 17:13:19', '::1'),
(209, 4, 'cadastro', 'indigente', 64, NULL, NULL, '2025-06-06 17:35:10', '::1'),
(210, 4, 'cadastro', 'desaparecido', 88, NULL, NULL, '2025-06-06 17:40:42', '::1'),
(211, 4, 'cadastro', 'indigente', 65, NULL, NULL, '2025-06-06 17:50:30', '::1'),
(212, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-06-09 14:42:53', '::1'),
(213, 4, 'login', 'administrador', 4, NULL, NULL, '2025-06-09 14:44:44', '::1'),
(214, 4, 'cadastro', 'desaparecido', 89, NULL, NULL, '2025-06-09 17:17:43', '::1'),
(215, 4, 'cadastro', 'indigente', 66, NULL, NULL, '2025-06-09 17:22:37', '::1'),
(216, 4, 'cadastro', 'desaparecido', 90, NULL, NULL, '2025-06-09 17:27:52', '::1'),
(217, 4, 'cadastro', 'desaparecido', 91, NULL, NULL, '2025-06-09 17:32:55', '::1'),
(218, 4, 'cadastro', 'desaparecido', 92, NULL, NULL, '2025-06-09 17:37:58', '::1'),
(219, 4, 'cadastro', 'indigente', 67, NULL, NULL, '2025-06-09 17:41:35', '::1'),
(220, 4, 'cadastro', 'indigente', 68, NULL, NULL, '2025-06-09 17:45:24', '::1'),
(221, 4, 'cadastro', 'desaparecido', 93, NULL, NULL, '2025-06-09 17:49:41', '::1'),
(222, 4, 'login', 'administrador', 4, NULL, NULL, '2025-06-24 15:59:47', '::1'),
(223, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-06-24 16:00:45', '::1'),
(224, 0, 'edicao', 'administrador', 26, '', '', '2025-06-24 16:11:48', '::1'),
(225, 0, 'logout', 'administrador', 0, NULL, NULL, '2025-06-24 16:44:00', '::1'),
(226, 4, 'login', 'administrador', 4, NULL, NULL, '2025-06-24 16:49:15', '::1'),
(227, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-06-24 17:03:07', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `registro_casos`
--

DROP TABLE IF EXISTS `registro_casos`;
CREATE TABLE IF NOT EXISTS `registro_casos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idAdm` int NOT NULL,
  `nome` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `aparencia` varchar(300) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `descricao` varchar(300) COLLATE utf8mb4_general_ci NOT NULL,
  `situacao` enum('achado_vivo','achado_falecido','reconhecido','caso_arquivado') COLLATE utf8mb4_general_ci NOT NULL,
  `tipo` enum('indigente','desaparecido') COLLATE utf8mb4_general_ci NOT NULL,
  `idTipo` int DEFAULT NULL,
  `dataCadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_adm` (`idAdm`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE IF NOT EXISTS `usuario` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `nomeUser` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dataNascUser` date DEFAULT NULL,
  `telUser` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `emailUser` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `senhaUser` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cpfUser` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ativo` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `emailUser` (`emailUser`)
) ENGINE=MyISAM AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuario`
--

INSERT INTO `usuario` (`idUsuario`, `nomeUser`, `dataNascUser`, `telUser`, `emailUser`, `senhaUser`, `cpfUser`, `ativo`) VALUES
(23, 'gabriel fernandes', '2004-06-11', '(99) 99999-9999', 'gabriel.fernandes@gmail.com', '$2y$10$vtYhcwGYqBf76hykAXZVSe1', '999.999.999-99', 1),
(15, 'Fernando torres', '2006-03-02', '(99) 99999-9999', 'fernandotorres@gmail.com', '$2y$10$.dgZ9bLdk45Vy4Bd87nDhO4', '999.999.999-99', 1),
(20, 'gabriel fernandes', '2025-04-16', '(99) 99999-9999', 'gabriel@gmail.com', '$2y$10$ZrXlL3QQIwMSw/e87OL9FuG', '999.999.999-99', -1),
(26, 'Pedro Brito', '2007-07-12', '(11) 92738-9393', 'pedrohenriqueb197@gmail.com', '$2y$10$KJrMr7yS2EUs.u/SWKTyW.r', '121.212.112-11', 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
