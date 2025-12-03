-- phpMyAdmin SQL Dump
-- version 4.7.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: 15-Fev-2018 às 14:38
-- Versão do servidor: 5.7.11
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `c3dweb_gedsistema`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `arquivos`
--

CREATE TABLE `arquivos` (
  `ID` int(11) NOT NULL,
  `TITULO` varchar(255) NOT NULL,
  `DESCRICAO` text NOT NULL,
  `PASTA` int(100) NOT NULL,
  `CAMINHO` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `arquivos`
--

INSERT INTO `arquivos` (`ID`, `TITULO`, `DESCRICAO`, `PASTA`, `CAMINHO`) VALUES
(1, 'Bandit', '', 1, '1518701711_2061048_cfdbbd16b5de3e7c.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `config_mail`
--

CREATE TABLE `config_mail` (
  `id` int(11) NOT NULL,
  `host` varchar(200) NOT NULL,
  `user` varchar(200) NOT NULL,
  `pass` varchar(200) NOT NULL,
  `port` int(11) NOT NULL,
  `to` varchar(200) NOT NULL,
  `html` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `config_mail`
--

INSERT INTO `config_mail` (`id`, `host`, `user`, `pass`, `port`, `to`, `html`) VALUES
(1, 'mail.c3dweb.net', 'formulario@c3dweb.net', 'formteste1315!', 587, 'desenvolvimento@c3dweb.com.br', 'html');

-- --------------------------------------------------------

--
-- Estrutura da tabela `downloads`
--

CREATE TABLE `downloads` (
  `id` int(11) NOT NULL,
  `file_id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `data` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `downloads`
--

INSERT INTO `downloads` (`id`, `file_id`, `cliente_id`, `data`) VALUES
(1, 1, 2, '2018-02-15 14:37:04');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pastas`
--

CREATE TABLE `pastas` (
  `ID` int(11) NOT NULL,
  `NOME` text NOT NULL,
  `ATIVO` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `pastas`
--

INSERT INTO `pastas` (`ID`, `NOME`, `ATIVO`) VALUES
(1, 'Fotos', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `permissoes`
--

CREATE TABLE `permissoes` (
  `ID_USUARIO` int(11) NOT NULL,
  `ID_PASTA` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `permissoes`
--

INSERT INTO `permissoes` (`ID_USUARIO`, `ID_PASTA`) VALUES
(2, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `ID` int(11) NOT NULL,
  `NOME` varchar(120) NOT NULL,
  `EMPRESA` varchar(120) NOT NULL,
  `CNPJ` varchar(50) NOT NULL,
  `EMAIL` varchar(170) NOT NULL,
  `SENHA` varchar(32) NOT NULL,
  `TELEFONE` varchar(14) NOT NULL,
  `ENDERECO` varchar(255) NOT NULL,
  `CIDADE` varchar(75) NOT NULL,
  `ESTADO` varchar(2) NOT NULL,
  `TIPO` tinyint(1) NOT NULL,
  `ATIVO` tinyint(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`ID`, `NOME`, `EMPRESA`, `CNPJ`, `EMAIL`, `SENHA`, `TELEFONE`, `ENDERECO`, `CIDADE`, `ESTADO`, `TIPO`, `ATIVO`) VALUES
(1, 'Administrador', 'C3dweb', '', 'admin@ged.c3dweb.net', '202cb962ac59075b964b07152d234b70', '(11) 4581-8762', 'Rua Morrocos, 181', 'JundiaÃ­', 'SP', 1, 1),
(2, 'Usuário', 'C3dweb', '12.312.312/3121-23', 'usuario@ged.c3dweb.net', '202cb962ac59075b964b07152d234b70', '(12) 3123-1231', 'Av 9 de Julho', 'Jundiai', 'Sã', 2, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arquivos`
--
ALTER TABLE `arquivos`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `config_mail`
--
ALTER TABLE `config_mail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `downloads`
--
ALTER TABLE `downloads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pastas`
--
ALTER TABLE `pastas`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `permissoes`
--
ALTER TABLE `permissoes`
  ADD PRIMARY KEY (`ID_USUARIO`,`ID_PASTA`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `arquivos`
--
ALTER TABLE `arquivos`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `config_mail`
--
ALTER TABLE `config_mail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `downloads`
--
ALTER TABLE `downloads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pastas`
--
ALTER TABLE `pastas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
