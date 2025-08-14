-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 31/05/2025 às 01:19
-- Versão do servidor: 9.1.0
-- Versão do PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `trailbd`
--
CREATE DATABASE IF NOT EXISTS `trailbd` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `trailbd`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `administrador`
--

DROP TABLE IF EXISTS `administrador`;
CREATE TABLE IF NOT EXISTS `administrador` (
  `idAdm` int NOT NULL AUTO_INCREMENT,
  `nomeAdm` varchar(120) DEFAULT NULL,
  `emailAdm` varchar(150) DEFAULT NULL,
  `senhaAdm` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `ativoAdm` tinyint NOT NULL DEFAULT '0',
  `nivelAdm` tinyint NOT NULL DEFAULT '1',
  `telAdm` varchar(20) DEFAULT NULL,
  `cpfAdm` varchar(20) DEFAULT NULL,
  `dataNascAdm` date DEFAULT NULL,
  `idEndereco` int DEFAULT NULL,
  PRIMARY KEY (`idAdm`),
  KEY `idEndereco` (`idEndereco`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `administrador`
--

INSERT INTO `administrador` (`idAdm`, `nomeAdm`, `emailAdm`, `senhaAdm`, `ativoAdm`, `nivelAdm`, `telAdm`, `cpfAdm`, `dataNascAdm`, `idEndereco`) VALUES
(4, 'Administrador', 'trail.hope.tcc1@gmail.com', '$2y$10$Z6/S.et2NI734f04OwFmyuiVPMtgcBsOKp3RcQGTMMwc2NNMSjoNu', 1, 3, '(43) 43243-2432', '434.343.243-44', '2000-02-08', 5),
(16, 'João Lima', 'aruspice@gmail.com', '$2y$10$Mw7M/FLraZZBRk.O2.Cmf.6mfbf1E/xNcav/tmYg5IAGCZGfMyEA6', 1, 3, '(11) 96521-4221', '123.456.987-78', '1981-03-03', 166),
(11, 'Gustavo Vieira', 'gustavoVieira@gmail.com', '$2y$10$v0ochEwg4/NE364BOOubGuNCBahtIITLZbeU4nFRiLHaoVZU/cV6m', 1, 3, '(99) 99999-9999', '999.999.999-99', '2006-02-07', 12),
(17, 'Gabriel Fernandes', 'fernandes.oliver.gabriel@gmail.com', '$2y$10$e.tsgAOIFbFEaDNljDSFcuvn22XhYCR/7xpafyXaaYj7x.bNhJScq', 1, 3, '(99) 99999-9999', '435.501.928-43', '2007-07-27', 168),
(9, 'Vitor Sena Guedes da Silva', 'vitorsena@gmail.com', '$2y$10$vO933YaxWzIhoGGbPHiax.U13jzR64vKrvt7xJstE8Cylt.cAWnNG', 1, 2, '(99) 99999-9998', '999.999.999-98', '2007-06-07', 10),
(14, 'Pedro', 'pedrobrito@gmail.com', '$2y$10$x7MRcxLvVRArw7f5wH/ee.hUBnmncikdt0VW8u0nv8grskFEYcdUG', -1, 3, '(99)', '999.999.999-99', '2007-07-12', 15);

-- --------------------------------------------------------

--
-- Estrutura para tabela `aparencia`
--

DROP TABLE IF EXISTS `aparencia`;
CREATE TABLE IF NOT EXISTS `aparencia` (
  `idAparencia` int NOT NULL AUTO_INCREMENT,
  `corPele` varchar(15) DEFAULT NULL,
  `corOlhos` varchar(15) DEFAULT NULL,
  `tipoCabelo` varchar(15) DEFAULT NULL,
  `corCabelo` varchar(15) DEFAULT NULL,
  `altura` float DEFAULT NULL,
  `genero` varchar(15) DEFAULT NULL,
  `caracteristicasUnicas` varchar(600) DEFAULT NULL,
  PRIMARY KEY (`idAparencia`)
) ENGINE=MyISAM AUTO_INCREMENT=156 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `aparencia`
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
(153, 'Branca', 'Castanhos', 'Liso', 'Preto', 1.79, 'Masculino', 'Problema na mão esquerda'),
(154, 'Parda', 'Pretos', 'Ondulado', 'Preto', 1.54, 'Feminino', 'Mancha no braço direito'),
(155, 'Negra', 'Castanhos', 'Crespo', 'Castanho', 171, 'Masculino', 'Cicatrizes de queimadura no corpo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `desaparecido`
--

DROP TABLE IF EXISTS `desaparecido`;
CREATE TABLE IF NOT EXISTS `desaparecido` (
  `idDesaparecido` int NOT NULL AUTO_INCREMENT,
  `nomeDesap` varchar(120) DEFAULT NULL,
  `dataNascDesap` date DEFAULT NULL,
  `dataDesaparecimento` date DEFAULT NULL,
  `ultimoLocal` varchar(200) NOT NULL,
  `rgDesaparecido` varchar(20) DEFAULT NULL,
  `cpfDesaparecido` varchar(20) DEFAULT NULL,
  `telContato` varchar(20) NOT NULL,
  `fotoDesaparecido` varchar(200) DEFAULT NULL,
  `idEndereco` int DEFAULT NULL,
  `idAdm` int DEFAULT NULL,
  `idAparencia` int DEFAULT NULL,
  `deletado` datetime DEFAULT NULL,
  PRIMARY KEY (`idDesaparecido`),
  KEY `idEndereco` (`idEndereco`),
  KEY `idAdm` (`idAdm`),
  KEY `idAparencia` (`idAparencia`)
) ENGINE=MyISAM AUTO_INCREMENT=78 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `desaparecido`
--

INSERT INTO `desaparecido` (`idDesaparecido`, `nomeDesap`, `dataNascDesap`, `dataDesaparecimento`, `ultimoLocal`, `rgDesaparecido`, `cpfDesaparecido`, `telContato`, `fotoDesaparecido`, `idEndereco`, `idAdm`, `idAparencia`, `deletado`) VALUES
(69, 'Camila Loures', '1995-02-15', '2024-02-15', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/e0d579d319d7165a8365a87663e79f84.jpg', 129, 4, 113, NULL),
(70, 'Pedro Henrique Brito dos Santos', '2007-07-12', '2025-04-29', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/49eb14653b099a929cbb2b55fb6a1efd.jpg', 130, 4, 114, '2025-05-30 20:14:48'),
(71, 'Gustavo Vieira de Oliveira', '2008-06-24', '2025-04-17', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/fb69e4c53cd73edc32dcdf6886f5ce1f.jpg', 132, 4, 116, NULL),
(72, 'Gabriel Fernandes', '2007-07-27', '2025-05-01', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/2c4cab4b21093d0ee537e4a2875314a4.jpg', 161, 4, 145, NULL),
(73, 'Matheus Nascimento Melo', '2007-03-15', '2025-05-01', '', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/967ef22f76704051aa74b6e8da8ef854.jpg', 162, 4, 146, '2025-05-30 20:19:29'),
(74, 'Joaquim Andrade da Silva', '1965-02-10', '2025-05-09', 'Praça da Sé', '99.999.999-9', '999.999.999-99', '(99) 99999-9999', '/trail/imagens/pessoas/desaparecidos/9d08907fcf3e388cbf98fa8b84a1da56.jpg', 169, 4, 151, '2025-05-30 17:38:32'),
(75, 'Ronaldo Silva dos Santos', '1998-10-05', '2010-11-26', 'Rua Joaquim Miguel Dutra, Jd Etelvina, SP', '27.403.453-0', '691.407.328-78', '(11) 96723-5312', '/trail/imagens/pessoas/desaparecidos/8331eeb409dae78b9043408cfc82606c.jpg', 171, 4, 153, NULL),
(76, 'Marta Correa Abrantes', '1992-01-28', '2012-06-13', 'Rua Silvianópolis, José Bonifácio, SP', '30.341.985-4', '401.456.468-15', '(14) 99768-9749', '/trail/imagens/pessoas/desaparecidos/cfd9ec5459e606c55575fc40a6ba0fec.jpg', 172, 4, 154, NULL),
(77, 'Pedro Brito da Silva', '2002-02-11', '2022-07-12', 'Rua Tales, Vila Nova, SP', '44.908.626-4', '449.086.264', '(11) 99781-0536', '/trail/imagens/pessoas/desaparecidos/3136fc22f3f32c45a2cf7f14db0ec222.jpg', 173, 4, 155, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `endereco`
--

DROP TABLE IF EXISTS `endereco`;
CREATE TABLE IF NOT EXISTS `endereco` (
  `idEndereco` int NOT NULL AUTO_INCREMENT,
  `estado` varchar(2) NOT NULL,
  `cidade` varchar(300) NOT NULL,
  `bairro` varchar(300) NOT NULL,
  `rua` varchar(300) NOT NULL,
  `numero` int NOT NULL,
  `numApartamento` int DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`idEndereco`)
) ENGINE=MyISAM AUTO_INCREMENT=174 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `endereco`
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
(171, 'SP', 'São Paulo', 'Vila dos Remédios', 'Praça Capitão-mor Botafogo', 265, 0, '05102-160'),
(172, 'SP', 'São Paulo', 'Cidade Antônio Estevão de Carvalho', 'Viela Oito', 112, 0, '08223-132'),
(173, 'SP', 'São Paulo', 'Jardim do Colégio (Zona Norte)', 'Rua dos Abacateiros', 356, 0, '02431-010');

-- --------------------------------------------------------

--
-- Estrutura para tabela `indigente`
--

DROP TABLE IF EXISTS `indigente`;
CREATE TABLE IF NOT EXISTS `indigente` (
  `idIndigente` int NOT NULL AUTO_INCREMENT,
  `fotoIndigente` varchar(200) DEFAULT NULL,
  `idadeAparente` int NOT NULL,
  `dataEncontrado` date DEFAULT NULL,
  `localEncontrado` int NOT NULL,
  `localAtual` varchar(100) NOT NULL,
  `telContato` varchar(20) NOT NULL,
  `idEndereco` int DEFAULT NULL,
  `idAdm` int DEFAULT NULL,
  `idAparencia` int DEFAULT NULL,
  `deletado` datetime DEFAULT NULL,
  PRIMARY KEY (`idIndigente`),
  KEY `idEndereco` (`idEndereco`),
  KEY `idAdm` (`idAdm`),
  KEY `idAparencia` (`idAparencia`)
) ENGINE=MyISAM AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `indigente`
--

INSERT INTO `indigente` (`idIndigente`, `fotoIndigente`, `idadeAparente`, `dataEncontrado`, `localEncontrado`, `localAtual`, `telContato`, `idEndereco`, `idAdm`, `idAparencia`, `deletado`) VALUES
(15, '/trail/imagens/pessoas/placeholder.jpg', 17, '2025-04-11', 0, 'Hospital Santa Marcelina', '(99) 99999-9999', 127, 15, 111, NULL),
(44, '/trail/imagens/pessoas/indigentes/13c6a04def9f709b5ad369b5ca79aca5.jpg', 67, '2024-06-06', 0, 'Necrotério Santa Marcelina', '(99) 99999-9999', 159, 4, 143, NULL),
(42, '/trail/imagens/pessoas/indigentes/1fcad468110f8fbad1b62e0e9dee6e4c.jpg', 18, '2025-01-01', 0, 'Hospital Santa Marcelina', '(99) 99999-9998', 157, 4, 141, NULL),
(46, '/trail/imagens/pessoas/indigentes/394ad55f49175bc4db9bb2a146da70ab.jpg', 23, '2023-07-20', 0, 'Necrotério Santa Marcelina', '(99) 99999-9999', 163, 4, 147, NULL),
(47, '/trail/imagens/pessoas/indigentes/bbbd632a6e2f9bc10102069ca03cca3c.jpg', 32, '2025-05-02', 0, 'Delegacia Federal', '(99) 99999-9999', 164, 14, 148, NULL),
(48, '/trail/imagens/pessoas/indigentes/25e280b382cf610e6aaecf040e73dbc2.jpg', 32, '2025-05-02', 0, 'Delegacia Federal', '(99) 99999-9999', 165, 14, 149, NULL),
(49, '', 15, '2007-07-19', 0, 'Hospital Santa Marcelina', '(99) 99999-9999', 167, 4, 150, '2025-05-30 21:16:08'),
(50, '/trail/imagens/pessoas/placeholder.jpg', 16, '2025-05-02', 0, 'Hospital Santa Marcelina', '(99) 99999-9999', 170, 4, 152, '2025-05-30 17:51:24');

-- --------------------------------------------------------

--
-- Estrutura para tabela `log_acoes`
--

DROP TABLE IF EXISTS `log_acoes`;
CREATE TABLE IF NOT EXISTS `log_acoes` (
  `idAcao` int NOT NULL AUTO_INCREMENT,
  `idAdm` int DEFAULT NULL,
  `acao` enum('cadastro','edicao','exclusao','restauracao','login','logout') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `tabelaAfetada` varchar(100) DEFAULT NULL,
  `idRegistro` int DEFAULT NULL,
  `antes` text,
  `depois` text,
  `dataHora` datetime DEFAULT CURRENT_TIMESTAMP,
  `ipOrigem` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`idAcao`)
) ENGINE=MyISAM AUTO_INCREMENT=221 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `log_acoes`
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
(180, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-27 14:34:01', '::1'),
(181, 4, 'cadastro', 'desaparecido', 75, NULL, NULL, '2025-05-27 14:59:26', '::1'),
(182, 4, 'cadastro', 'desaparecido', 76, NULL, NULL, '2025-05-27 15:12:03', '::1'),
(183, 4, 'cadastro', 'desaparecido', 77, NULL, NULL, '2025-05-27 15:22:25', '::1'),
(184, 4, 'edicao', 'desaparecido', 77, 'fotoDesaparecido: /trail/imagens/pessoas/placeholder.jpg | numApartamento: 0 | ', 'fotoDesaparecido: /trail/imagens/pessoas/desaparecidos/1986c5b8d9b00177fe78149d80296a65.jpg | numApartamento:  | ', '2025-05-27 15:22:45', '::1'),
(185, 4, 'edicao', 'desaparecido', 77, 'fotoDesaparecido: /trail/imagens/pessoas/desaparecidos/1986c5b8d9b00177fe78149d80296a65.jpg | numApartamento: 0 | ', 'fotoDesaparecido: /trail/imagens/pessoas/desaparecidos/3136fc22f3f32c45a2cf7f14db0ec222.jpg | numApartamento:  | ', '2025-05-27 22:04:50', '::1'),
(186, 4, 'exclusao', 'administrador', 14, NULL, NULL, '2025-05-27 22:21:34', '::1'),
(187, 4, 'exclusao', 'desaparecido', 70, NULL, NULL, '2025-05-29 17:54:14', '::1'),
(188, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-30 11:58:47', '::1'),
(189, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-30 14:02:32', '::1'),
(190, 4, 'cadastro', 'registro_caso', 1, 'Desaparecido Ativo', 'achado_vivo', '2025-05-30 17:21:00', '::1'),
(191, 4, 'exclusao', 'desaparecido', 72, NULL, NULL, '2025-05-30 17:21:00', '::1'),
(192, 4, 'restauracao', 'desaparecido', 72, NULL, NULL, '2025-05-30 17:33:54', '::1'),
(193, 4, 'restauracao', 'desaparecido', 70, NULL, NULL, '2025-05-30 17:35:44', '::1'),
(194, 4, 'cadastro', 'registro_caso', 2, 'Desaparecido 2 Ativo', 'achado_falecido', '2025-05-30 17:36:52', '::1'),
(195, 4, 'exclusao', 'desaparecido', 70, NULL, NULL, '2025-05-30 17:36:52', '::1'),
(196, 4, 'restauracao', 'desaparecido', 70, NULL, NULL, '2025-05-30 17:37:49', '::1'),
(197, 4, 'restauracao', 'registro_casos', 2, 'achado_falecido', 'restaurado', '2025-05-30 17:37:49', '::1'),
(198, 4, 'cadastro', 'registro_caso', 3, 'Desaparecido 3 Ativo', 'caso_arquivado', '2025-05-30 17:38:32', '::1'),
(199, 4, 'exclusao', 'desaparecido', 74, NULL, NULL, '2025-05-30 17:38:32', '::1'),
(200, 4, 'exclusao', 'indigente', 42, NULL, NULL, '2025-05-30 17:40:10', '::1'),
(201, 4, 'cadastro', 'registro_caso', 4, 'Inativo 4 Ativo', 'reconhecido', '2025-05-30 17:51:24', '::1'),
(202, 4, 'exclusao', 'indigente', 50, NULL, NULL, '2025-05-30 17:51:24', '::1'),
(203, 4, 'restauracao', 'indigente', 42, NULL, NULL, '2025-05-30 19:51:39', '::1'),
(208, 4, 'cadastro', 'registro_caso', 5, 'Desaparecido 5 Ativo', 'achado_falecido', '2025-05-30 20:14:48', '::1'),
(205, 4, 'restauracao', 'indigente', 42, NULL, NULL, '2025-05-30 19:58:58', '::1'),
(206, 4, 'restauracao', 'indigente', 42, NULL, NULL, '2025-05-30 19:59:15', '::1'),
(207, 4, 'edicao', 'indigente', 46, 'fotoIndigente: /trail/imagens/pessoas/placeholder.jpg | numApartamento: 0 | ', 'fotoIndigente: /trail/imagens/pessoas/indigentes/394ad55f49175bc4db9bb2a146da70ab.jpg | numApartamento:  | ', '2025-05-30 20:05:48', '::1'),
(209, 4, 'exclusao', 'desaparecido', 70, NULL, NULL, '2025-05-30 20:14:48', '::1'),
(210, 4, 'cadastro', 'registro_caso', 6, 'Desaparecido 6 Ativo', 'achado_falecido', '2025-05-30 20:19:29', '::1'),
(211, 4, 'exclusao', 'desaparecido', 73, NULL, NULL, '2025-05-30 20:19:29', '::1'),
(212, 4, 'restauracao', 'desaparecido', 69, NULL, NULL, '2025-05-30 21:03:04', '::1'),
(213, 4, 'restauracao', 'indigente', 15, NULL, NULL, '2025-05-30 21:15:16', '::1'),
(214, 4, 'restauracao', 'indigente', 47, NULL, NULL, '2025-05-30 21:15:20', '::1'),
(215, 4, 'restauracao', 'indigente', 48, NULL, NULL, '2025-05-30 21:15:25', '::1'),
(216, 4, 'restauracao', 'indigente', 49, NULL, NULL, '2025-05-30 21:15:31', '::1'),
(217, 4, 'cadastro', 'registro_caso', 7, 'Inativo 7 Ativo', 'caso_arquivado', '2025-05-30 21:16:08', '::1'),
(218, 4, 'exclusao', 'indigente', 49, NULL, NULL, '2025-05-30 21:16:08', '::1'),
(219, 4, 'logout', 'administrador', 4, NULL, NULL, '2025-05-30 22:07:19', '::1'),
(220, 4, 'login', 'administrador', 4, NULL, NULL, '2025-05-30 22:19:13', '::1');

-- --------------------------------------------------------

--
-- Estrutura para tabela `registro_casos`
--

DROP TABLE IF EXISTS `registro_casos`;
CREATE TABLE IF NOT EXISTS `registro_casos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idAdm` int NOT NULL,
  `nome` varchar(100) NOT NULL,
  `aparencia` varchar(300) DEFAULT NULL,
  `descricao` varchar(300) NOT NULL,
  `situacao` enum('achado_vivo','achado_falecido','reconhecido','caso_arquivado') NOT NULL,
  `tipo` enum('indigente','desaparecido') NOT NULL,
  `idTipo` int DEFAULT NULL,
  `dataCadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `idEndereco` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_adm` (`idAdm`),
  KEY `fk_registro_endereco` (`idEndereco`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `registro_casos`
--

INSERT INTO `registro_casos` (`id`, `idAdm`, `nome`, `aparencia`, `descricao`, `situacao`, `tipo`, `idTipo`, `dataCadastro`, `idEndereco`) VALUES
(1, 4, 'Gabriel Fernandes', '145', 'Achado de baixo da ponte', 'achado_vivo', 'desaparecido', 72, '2025-05-30 20:21:00', 161),
(5, 4, 'Pedro Henrique Brito dos Santos', '114', 'Achado falecido no poço do fim do mundo', 'achado_falecido', 'desaparecido', 70, '2025-05-30 23:14:48', 130),
(3, 4, 'Joaquim Andrade da Silva', '151', '', 'caso_arquivado', 'desaparecido', 74, '2025-05-30 20:38:32', 169),
(4, 4, 'Rogerio', '152', '', 'reconhecido', 'indigente', 50, '2025-05-30 20:51:24', 170),
(6, 4, 'Matheus Nascimento Melo', '146', 'Achado falecido na cama', 'achado_falecido', 'desaparecido', 73, '2025-05-30 23:19:29', 162),
(7, 4, 'Indigente', '150', 'Não foi possivel fazer o reconhecimento da estrutura ossea', 'caso_arquivado', 'indigente', 49, '2025-05-31 00:16:08', 167);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE IF NOT EXISTS `usuario` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `nomeUser` varchar(120) DEFAULT NULL,
  `dataNascUser` date DEFAULT NULL,
  `telUser` varchar(20) DEFAULT NULL,
  `emailUser` varchar(150) DEFAULT NULL,
  `senhaUser` varchar(30) DEFAULT NULL,
  `cpfUser` varchar(20) DEFAULT NULL,
  `ativo` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `emailUser` (`emailUser`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`idUsuario`, `nomeUser`, `dataNascUser`, `telUser`, `emailUser`, `senhaUser`, `cpfUser`, `ativo`) VALUES
(23, 'gabriel fernandes', '2004-06-11', '(99) 99999-9999', 'gabriel.fernandes@gmail.com', '$2y$10$vtYhcwGYqBf76hykAXZVSe1', '999.999.999-99', 1),
(15, 'Fernando torres', '2006-03-02', '(99) 99999-9999', 'fernandotorres@gmail.com', '$2y$10$.dgZ9bLdk45Vy4Bd87nDhO4', '999.999.999-99', 1),
(20, 'gabriel fernandes', '2025-04-16', '(99) 99999-9999', 'gabriel@gmail.com', '$2y$10$ZrXlL3QQIwMSw/e87OL9FuG', '999.999.999-99', -1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
