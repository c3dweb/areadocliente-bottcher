-- phpMyAdmin SQL Dump
-- version 4.7.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: 16-Mar-2018 às 19:04
-- Versão do servidor: 5.5.58-cll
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
-- Database: `clienteb_bd`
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
(10, 'Guia de Manutenção', '', 6, '1520692482_guia-de-manutencao.pdf'),
(5, 'Guia PNRS', '', 7, '1520691584_guia-pnrs.pdf'),
(97, 'BottcherFount S-3051', '', 4, '1520868841_bottcherfount-s-3051-fispq-rev02-17.pdf'),
(96, 'IPA Plus', '', 4, '1520868841_ipa-plus-fispq-rev01-16.pdf'),
(95, 'IPA Optidamp', '', 4, '1520868841_ipa-optidamp-fispq-rev01-16.pdf'),
(94, 'Bottcherin Ipanol', '', 4, '1520868841_bottcherin-ipanol-fispq-rev01-17.pdf'),
(93, 'Yellow', '', 3, '1520868519_yellow-fispq-rev01-16.pdf'),
(92, 'FR 1000', '', 3, '1520868519_fr-1000-fispq-rev01-16.pdf'),
(91, 'FL20', '', 3, '1520868518_fl20-fispq-rev01-16.pdf'),
(90, 'Green', '', 3, '1520868518_green-fispq-rev01-16.pdf'),
(89, 'UV 60', '', 3, '1520868518_uv-60-s-fispq-rev01-16.pdf'),
(88, 'EG UV', '', 3, '1520868517_eg-uv-fispq-rev01-16.pdf'),
(87, 'Offset UV', '', 3, '1520868515_offset-uv-fispq-rev01-16.pdf'),
(86, 'Twister HS', '', 3, '1520868517_twister-hs-fispq-rev01-16.pdf'),
(85, 'Twister', '', 3, '1520868516_twister-fispq-rev01-16.pdf'),
(84, 'Bottcherin 4015', '', 3, '1520868508_4015-fispq-rev01-16.pdf'),
(83, 'EG 20', '', 3, '1520868508_eg-20-fispq-rev01-16.pdf'),
(82, 'Bottcherin UV', '', 3, '1520868507_bottcherin-uv-chameleon-fispq-rev01-17.pdf'),
(81, 'Bottcherin Aquilo', '', 3, '1520868506_bottcherin-aquilo-fispq-rev01-16.pdf'),
(80, 'Bottcherin Aquasol', '', 3, '1520868505_bottcherin-aquasol-fispq-rev01-16.pdf'),
(79, 'Bottcherin 60', '', 3, '1520868505_bottcherin-60-fispq-rev01-16.pdf'),
(78, 'Silicone Spray', '', 2, '1520868061_silicone-spray-fispq-rev01-16.pdf'),
(76, 'Slimex', '', 2, '1520868060_slimex-fispq-rev01-16.pdf'),
(75, 'Rolo Past', '', 2, '1520868059_rol-o-past-fispq-rev01-16.pdf'),
(74, 'Rolo Gel', '', 2, '1520868059_rol-o-gel-fispq-rev01-16.pdf'),
(71, 'AntiSkin Spray', '', 2, '1520868055_antiskin-spray-fispq-rev01-16.pdf'),
(72, 'Magnesit', '', 2, '1520868058_magnesit-fispq-rev01-16.pdf'),
(73, 'Platefix-S', '', 2, '1520868059_platefix-s-fispq-rev01-16.pdf'),
(66, 'Liposol', '', 2, '1520868051_liposol-fispq-rev01-16.pdf'),
(67, 'Pro AR', '', 2, '1520868052_ar-fispq-rev01-16.pdf'),
(68, 'BottcherPro Cleanfix', '', 2, '1520868052_bottcherpro-cleanfix-fispq-rev01-17.pdf'),
(69, 'BottcherPro Febolube-C', '', 2, '1520868053_bottcherpro-febolube-c-fispq-rev01-17.pdf'),
(70, 'BottcherPro Cleanfix UV', '', 2, '1520868053_bottcherpro-cleanfix-uv-fispq-rev01-17.pdf'),
(105, 'Luvas de Proteção', '', 5, '1520869067_luvas-de-protecao.pdf'),
(104, 'Viskovita', '', 5, '1520869066_viskovita.pdf'),
(103, 'Scott', '', 5, '1520869065_scott.pdf'),
(102, 'Lamina Tinteiro', '', 5, '1520869065_lamina-tinteiro.pdf'),
(77, 'Silux 15', '', 2, '1520868060_silux-15-fispq-rev01-16.pdf'),
(98, 'IPA', '', 4, '1520868841_ipa-fispq-rev01-16.pdf'),
(99, 'BottcherFount H 2006-S', '', 4, '1520868841_bottcherfount-h-2006-s-fispq-rev01-17.pdf'),
(100, 'S-3007-K', '', 4, '1520868845_s-3007-k-fispq-rev01-16.pdf'),
(101, 'VitaFountGold', '', 4, '1520868845_vitafountgold-fispq-rev01-16.pdf'),
(106, 'Alcoolimetro', '', 5, '1520869067_alcoolimetro.pdf'),
(107, 'BottcherTop-6000', '', 8, '1520869375_bottchertop-6000.pdf'),
(108, 'BottcherTop-4800', '', 8, '1520869375_bottchertop-4800.pdf'),
(109, 'BottcherTop-1002', '', 8, '1520869375_bottchertop-1002.pdf'),
(110, 'BottcherTop-4500', '', 8, '1520869375_bottchertop-4500.pdf'),
(111, 'BottcherTop-1001', '', 8, '1520869375_bottchertop-1001.pdf'),
(112, 'BottcherTop-1006', '', 8, '1520869376_bottchertop-1006.pdf'),
(113, 'BottcherTop-7200-Duo', '', 8, '1520869379_bottchertop-7200-duo.pdf'),
(114, 'BottcherTop-6600N', '', 8, '1520869379_bottchertop-6600n.pdf'),
(115, 'BottcherTop-8100', '', 8, '1520869381_bottchertop-8100.pdf'),
(116, 'BottcherTop-7600', '', 8, '1520869379_bottchertop-7600.pdf'),
(117, 'BottcherTop-8200', '', 8, '1520869380_bottchertop-8200.pdf'),
(118, 'BottcherTop-8600', '', 8, '1520869380_bottchertop-8600.pdf'),
(119, 'BottcherTop-8800', '', 8, '1520869381_bottchertop-8800.pdf'),
(120, 'BottcherTop-8300', '', 8, '1520869381_bottchertop-8300.pdf'),
(121, 'Impress', '', 9, '1520869527_impress.pdf'),
(122, 'Maxima', '', 9, '1520869528_maxima.pdf'),
(123, 'Wypall X75.', '', 9, '1520869528_wypall-x75.pdf'),
(124, 'Optima', '', 9, '1520869529_optima.pdf'),
(125, 'Primera', '', 9, '1520869529_primera.pdf'),
(126, 'Supreme', '', 9, '1520869533_supreme.pdf'),
(127, 'Antiskin Spray', '', 10, '1520873131_antiskin-spray.pdf'),
(128, 'Liposol', '', 10, '1520873186_liposol.pdf'),
(129, 'BöttcherPro Platefix-S', '', 10, '1520873247_platefix-s.pdf'),
(131, 'BöttcherPro Rol-O-Gel', '', 10, '1520873370_rol-o-gel.pdf'),
(132, 'BöttcherPro Rol-O-Past', '', 10, '1520873425_rol-o-past.pdf'),
(133, 'BöttcherPro Silicon Spray', '', 10, '1520874065_silicon-spray.pdf'),
(134, 'BöttcherPro Silux 15', '', 10, '1520874130_bottcherpro-silux-15.pdf'),
(135, 'BöttcherPro Silux 30', '', 10, '1520874171_bottcherpro-silux-30.pdf'),
(136, 'BöttcherPro Slimex', '', 10, '1520874210_slimex.pdf'),
(137, 'BöttcherPro AR', '', 10, '1520874260_proar.pdf'),
(138, 'BöttcherPro Calcium-Fix', '', 10, '1520874305_bottcherpro-calcium-fix.pdf'),
(139, 'BöttcherPro Cleanfix-UV', '', 10, '1520874403_bottcherpro-cleanfix-uv.pdf'),
(140, 'BöttcherPro Febolube-C', '', 10, '1520874436_bottcherpro-febolube-c.pdf'),
(141, 'BöttcherPro AquaBooster', '', 10, '1520874493_böttcherpro-aquabooster.pdf'),
(142, '', '', 2, '1520874493_bottcherpro-aquabooster.pdf'),
(143, 'Böttcherin Aquasol', '', 11, '1520875596_aquasol.pdf'),
(144, 'Böttcherin EG-20', '', 11, '1520875956_eg-20.pdf'),
(145, 'Böttcherin EG-UV', '', 11, '1520876011_eg-uv.pdf'),
(146, 'Böttcherin FL-20', '', 11, '1520876073_fl-20.pdf'),
(147, 'Böttcherin FR-1000', '', 11, '1520876132_fr-1000.pdf'),
(148, 'Böttcherin Green', '', 11, '1520876170_green.pdf'),
(149, 'Böttcherin Offset-UV', '', 11, '1520876251_offset-uv.pdf'),
(150, 'Böttcherin Puridamp', '', 11, '1520876368_puridamp.pdf'),
(151, 'Böttcherin Solano HS', '', 11, '1520876733_solano-hs.pdf'),
(152, 'Böttcherin Twister', '', 2, '1520876786_twister.pdf'),
(153, 'Böttcherin Twister HS', '', 11, '1520876826_twister-hs.pdf'),
(154, 'Böttcherin UV-60 S', '', 11, '1520876882_uv-60-s.pdf'),
(155, 'Böttcherin Yellow - NEW', '', 11, '1520876948_yellow-new.pdf'),
(156, 'Böttcherin Aquilo', '', 11, '1520876979_bottcherin-aquilo.pdf'),
(157, 'Böttcherin UV-Chameleon', '', 11, '1520877010_bottcherin-uv-chameleon.pdf'),
(158, 'BöttcherFount S-3007 K', '', 12, '1520878039_s-3007-k.pdf'),
(159, 'Böttcher VitaFount Gold', '', 12, '1520878443_vitafountgold.pdf'),
(160, 'Böttcherin IPA', '', 12, '1520879345_ipa.pdf'),
(163, 'Böttcherin IPA Optidamp', '', 12, '1520879740_ipa-optidamp.pdf'),
(162, 'Böttcherin IPA Plus', '', 12, '1520879644_ipa-plus.pdf'),
(164, 'Böttcherin Ipanol', '', 12, '1520879867_bottcherin-ipanol.pdf'),
(165, 'BöttcherFount H 2006 S', '', 12, '1520879907_bottcherfount-h-2006-s.pdf'),
(166, 'Böttcher Alcoolímetro', '', 13, '1520968811_böttcher-alcoolímetro.pdf'),
(169, '	 Böttcher Lâmina para Tinteiro', '', 13, '1520969032_böttcher-lâmina-para-tinteiro.pdf'),
(170, '   Böttcher Luvas de Proteção', '', 13, '1520969074_böttcher-luvas-de-proteção.pdf'),
(171, '   Böttcher Scott', '', 13, '1520969114_böttcher-scott.pdf'),
(172, 'Böttcher Viskovita', '', 13, '1520969139_böttcher-viskovita.pdf'),
(173, '   Böttcher VitaFount Gold', '', 13, '1520969166_böttcher-vitafount-gold.pdf'),
(174, 'BöttcherFount H 2006 S', '', 13, '1520969220_böttcherfount-h-2006-s.pdf'),
(175, 'BöttcherFount H-2004 S', '', 13, '1520969257_böttcherfount-h-2004-s.pdf'),
(176, '	 BöttcherFount N-1004', '', 13, '1520969372_böttcherfount-n-1004.pdf'),
(177, 'BöttcherFount N-1008', '', 13, '1520969474_böttcherfount-n-1008.pdf'),
(178, 'BöttcherFount S-3007 K', '', 13, '1520969589_böttcherfount-s-3007-k.pdf'),
(179, '   BöttcherFount S-3012 NEW', '', 13, '1520969645_böttcherfount-s-3012-new.pdf'),
(180, 'Böttcherin 4015', '', 13, '1520969749_böttcherin-4015.pdf'),
(181, 'BöttcherFount S-3051', '', 13, '1520969749_böttcherfount-s-3051.pdf'),
(182, 'Böttcherin Aquasol', '', 13, '1520969749_böttcherin-aquasol.pdf'),
(183, 'Böttcherin EG-20', '', 13, '1520969910_böttcherin-eg-20.pdf'),
(184, 'Böttcherin FL-20', '', 13, '1520969910_böttcherin-fl-20.pdf'),
(185, 'Böttcherin EG-UV', '', 13, '1520969910_böttcherin-eg-uv.pdf'),
(186, 'Böttcherin Green', '', 13, '1520969910_böttcherin-green.pdf'),
(187, '	 Böttcherin FR-1000', '', 13, '1520969910_böttcherin-fr-1000.pdf'),
(188, 'Böttcherin IPA Optidamp', '', 13, '1520969910_böttcherin-ipa-optidamp.pdf'),
(192, 'Böttcherin Ipanol', '', 13, '1520970587_böttcherin-ipanol.pdf'),
(190, '	 Böttcherin IPA', '', 13, '1520969911_böttcherin-ipa.pdf'),
(191, 'Böttcherin IPA Plus', '', 13, '1520969912_böttcherin-ipa-plus.pdf'),
(193, 'Böttcherin Puridamp', '', 13, '1520970587_böttcherin-puridamp.pdf'),
(194, 'Böttcherin Offset-UV', '', 13, '1520970588_böttcherin-offset-uv.pdf'),
(195, 'Böttcherin Twister', '', 13, '1520970588_böttcherin-twister.pdf'),
(196, 'Böttcherin Twister HS', '', 13, '1520970588_böttcherin-twister-hs.pdf'),
(197, 'Böttcherin UV-60 S', '', 13, '1520970588_böttcherin-uv-60-s.pdf'),
(198, 'BöttcherPro CleanFix', '', 13, '1520970589_böttcherpro-cleanfix.pdf'),
(199, 'BöttcherPro Cleanfix-UV', '', 13, '1520970589_böttcherpro-cleanfix-uv.pdf'),
(200, 'BöttcherPro Febolube-C', '', 13, '1520970589_böttcherpro-febolube-c.pdf'),
(201, 'Böttcherin Yellow - NEW', '', 13, '1520970589_böttcherin-yellow---new.pdf'),
(202, 'BöttcherPro Antiskin Spray', '', 13, '1520970589_böttcherpro-antiskin-spray.pdf'),
(203, 'BöttcherPro Liposol', '', 13, '1520970590_böttcherpro-liposol.pdf'),
(204, 'BöttcherPro Magnesit', '', 13, '1520970591_böttcherpro-magnesit.pdf'),
(205, '0', '0', 0, '0'),
(206, 'BöttcherPro Platefix-S', '', 13, '1520970590_böttcherpro-platefix-s.pdf'),
(207, 'BöttcherPro Rol-O-Gel', '', 13, '1520970591_böttcherpro-rol-o-gel.pdf'),
(208, 'BöttcherPro AquaBooster', '', 13, '1520970590_böttcherpro-aquabooster.pdf'),
(209, 'BöttcherPro AR', '', 13, '1520970589_böttcherpro-ar.pdf'),
(210, 'BöttcherPro Rol-O-Past', '', 13, '1520970591_böttcherpro-rol-o-past.pdf'),
(211, 'BöttcherPro Silicon Spray', '', 13, '1520970591_böttcherpro-silicon-spray.pdf'),
(212, 'BöttcherPro Silux 15', '', 13, '1520970591_böttcherpro-silux-15.pdf'),
(213, 'BöttcherPro Silux 30', '', 13, '1520970591_böttcherpro-silux-30.pdf'),
(214, 'BöttcherPro Slimex', '', 13, '1520970591_böttcherpro-slimex.pdf'),
(215, 'BöttcherTex Impress', '', 13, '1520970591_böttchertex-impress.pdf'),
(216, 'BöttcherTex Maxima', '', 13, '1520970592_böttchertex-maxima.pdf'),
(217, 'BöttcherTex Optima', '', 13, '1520970593_böttchertex-optima.pdf'),
(218, 'BöttcherTex Primera', '', 13, '1520970593_böttchertex-primera.pdf'),
(219, 'BöttcherTex Wypall X70', '', 13, '1520970593_böttchertex-wypall-x70.pdf'),
(220, 'BöttcherTex Wypall X75', '', 13, '1520970593_böttchertex-wypall-x75.pdf'),
(221, 'BöttcherTop 1001', '', 13, '1520970593_böttchertop-1001.pdf'),
(222, 'BöttcherTop 1002', '', 13, '1520970593_böttchertop-1002.pdf'),
(223, 'BöttcherTop 1006', '', 13, '1520970594_böttchertop-1006.pdf'),
(224, 'BöttcherTop 3900', '', 13, '1520970593_böttchertop-3900.pdf'),
(225, 'BöttcherTop 4500', '', 13, '1520970593_böttchertop-4500.pdf'),
(226, 'BöttcherTop 4800', '', 13, '1520970593_böttchertop-4800.pdf'),
(227, 'BöttcherTop 5400', '', 13, '1520970593_böttchertop-5400.pdf'),
(228, 'BöttcherTop 6600N', '', 13, '1520970593_böttchertop-6600n.pdf'),
(229, 'BöttcherTop 7200 Duo', '', 13, '1520970593_böttchertop-7200-duo.pdf'),
(230, 'BöttcherTop 8100', '', 13, '1520970594_böttchertop-8100.pdf'),
(231, 'BöttcherTop 8200', '', 13, '1520970594_böttchertop-8200.pdf'),
(232, 'BöttcherTop 8300', '', 13, '1520970596_böttchertop-8300.pdf'),
(233, 'BöttcherTop 8600', '', 13, '1520970595_böttchertop-8600.pdf'),
(234, 'BöttcherTop 8800', '', 13, '1520970595_böttchertop-8800.pdf'),
(235, 'BöttcherTex Supreme', '', 13, '1520970598_böttchertex-supreme.pdf'),
(236, 'Böttcher Liposol', '', 14, '1520971577_böttcher-liposol_fispq_rev01_16.pdf'),
(237, 'BöttcherFount S-3007 K', '', 14, '1520971577_böttcherfount-s-3007-k_fispq_rev01_16.pdf'),
(238, 'BöttcherFount S-3012 NEW', '', 14, '1520971577_böttcherfount-s-3012-new_fispq_rev01_16.pdf'),
(239, 'BöttcherFount H 2004 S', '', 14, '1520971578_böttcherfount-h-2004-s_fispq_rev01_16.pdf'),
(240, 'BöttcherFount N 1004', '', 14, '1520971578_böttcherfount-n-1004_fispq_rev01_16.pdf'),
(241, 'BöttcherFount H 2006 S', '', 14, '1520971578_böttcherfount-h-2006-s_fispq_rev01_17.pdf'),
(242, 'Böttcherin Aquasol', '', 14, '1520971582_böttcherin-aquasol_fispq_rev01_16.pdf'),
(243, 'BöttcherFount S-3051', '', 14, '1520971582_böttcherfount-s-3051_fispq_rev02_17.pdf'),
(244, 'Böttcherin Aquilo', '', 14, '1520971583_böttcherin-aquilo_fispq_rev01_18.pdf'),
(245, 'Böttcherin IPA Optidamp_FISPQ_rev01_16', '', 14, '1520971583_böttcherin-ipa-optidamp_fispq_rev01_16.pdf'),
(246, 'Böttcherin 4015', '', 14, '1520971583_böttcherin-4015_fispq_rev01_16.pdf'),
(247, 'Böttcherin IPA Plus_FISPQ_rev01_16', '', 14, '1520971584_böttcherin-ipa-plus_fispq_rev01_16.pdf'),
(248, 'Böttcherin EG UV', '', 14, '1520971584_böttcherin-eg-uv_fispq_rev01_16.pdf'),
(249, 'Böttcherin IPA_FISPQ_rev01_16', '', 14, '1520971584_böttcherin-ipa_fispq_rev01_16.pdf'),
(250, 'Böttcherin EG 20', '', 14, '1520971584_böttcherin-eg-20_fispq_rev01_16.pdf'),
(251, 'Böttcherin FR 1000_FISPQ_rev01_16', '', 14, '1520971585_böttcherin-fr-1000_fispq_rev01_16.pdf'),
(252, 'Böttcherin Green (Grün)_FISPQ_rev01_16', '', 14, '1520971584_böttcherin-green--grün-_fispq_rev01_16.pdf'),
(253, 'Böttcherin FL20_FISPQ_rev01_16', '', 14, '1520971585_böttcherin-fl20_fispq_rev01_16.pdf'),
(254, 'Böttcherin Ipanol_FISPQ_rev01_17', '', 14, '1520971587_böttcherin-ipanol_fispq_rev01_17.pdf'),
(255, 'Böttcherin Offset UV_FISPQ_rev01_16', '', 14, '1520971587_böttcherin-offset-uv_fispq_rev01_16.pdf'),
(256, 'Böttcherin Puridamp_FISPQ_rev01_16', '', 14, '1520971587_böttcherin-puridamp_fispq_rev01_16.pdf'),
(257, 'Böttcherin UV 60 S_FISPQ_rev01_16', '', 14, '1520971588_böttcherin-uv-60-s_fispq_rev01_16.pdf'),
(258, 'Böttcherin Twister HS_FISPQ_rev01_18', '', 14, '1520971588_böttcherin-twister-hs_fispq_rev01_18.pdf'),
(259, 'Böttcherin Twister_FISPQ_rev01_18', '', 14, '1520971588_böttcherin-twister_fispq_rev01_18.pdf'),
(260, 'BöttcherPro Aquasol_FISPQ_rev01_16', '', 14, '1520971589_böttcherpro-aquasol_fispq_rev01_16.pdf'),
(261, 'BöttcherPro AR_FISPQ_rev01_16', '', 14, '1520971589_böttcherpro-ar_fispq_rev01_16.pdf'),
(262, 'BöttcherPro Magnesit_FISPQ_rev01_16', '', 14, '1520971589_böttcherpro-magnesit_fispq_rev01_16.pdf'),
(263, 'Böttcherin UV Chameleon_FISPQ_rev01_17', '', 14, '1520971589_böttcherin-uv-chameleon_fispq_rev01_17.pdf'),
(264, 'BöttcherPro Febolube-C_FISPQ_rev01_17', '', 14, '1520971590_böttcherpro-febolube-c_fispq_rev01_17.pdf'),
(265, 'BöttcherPro Calciumfix_FISPQ_rev01_17', '', 14, '1520971590_böttcherpro-calciumfix_fispq_rev01_17.pdf'),
(266, 'BöttcherPro Rol o Gel_FISPQ_rev01_16', '', 14, '1520971589_böttcherpro-rol-o-gel_fispq_rev01_16.pdf'),
(267, 'BöttcherPro Platefix S_FISPQ_rev01_16', '', 14, '1520971589_böttcherpro-platefix-s_fispq_rev01_16.pdf'),
(268, 'Böttcherin Yellow (Gelb neu)_FISPQ_rev01_16', '', 14, '1520971590_böttcherin-yellow--gelb-neu-_fispq_rev01_16.pdf'),
(269, 'BöttcherPro Cleanfix_FISPQ_rev01_17', '', 14, '1520971590_böttcherpro-cleanfix_fispq_rev01_17.pdf'),
(270, 'BöttcherPro Rol o Past_FISPQ_rev01_16', '', 14, '1520971590_böttcherpro-rol-o-past_fispq_rev01_16.pdf'),
(271, 'BöttcherPro Cleanfix UV_FISPQ_rev01_17', '', 14, '1520971590_böttcherpro-cleanfix-uv_fispq_rev01_17.pdf'),
(272, 'BöttcherPro Silux 15_FISPQ_rev01_16', '', 14, '1520971591_böttcherpro-silux-15_fispq_rev01_16.pdf'),
(273, 'BöttcherPro Slimex_FISPQ_rev01_16', '', 14, '1520971592_böttcherpro-slimex_fispq_rev01_16.pdf'),
(274, 'VitaFountGold', '', 14, '1520971592_vitafountgold_fispq_rev01_16.pdf'),
(275, 'BöttcherPro AntiSkin Spray_FISPQ_rev01_16', '', 14, '1520971590_böttcherpro-antiskin-spray_fispq_rev01_16.pdf'),
(276, 'BöttcherPro Silicone Spray_FISPQ_rev01_16', '', 14, '1520971592_böttcherpro-silicone-spray_fispq_rev01_16.pdf'),
(277, 'BöttcherPro Silux 35_FISPQ_rev01_16', '', 14, '1520971592_böttcherpro-silux-35_fispq_rev01_16.pdf'),
(278, 'Böttcherin FR-1000', '', 15, '1520972091_böttcherin-fr-1000_03.17_engl.pdf'),
(279, 'BöttcherFount S-3007 K ', '', 15, '1520972092_böttcherfount-s-3007-k-gb-2017-07-23.pdf'),
(280, 'Böttcherin EG-20', '', 15, '1520972092_böttcherin-eg-20_03.17_engl.pdf'),
(281, 'Böttcherin Aquilo', '', 15, '1520972092_böttcherin-aquilo_10.15_eng.pdf'),
(282, 'BT4800 BT6600 BT7200 BT7400 BT5400', '', 15, '1520972093_blankets-2nd-series.pdf'),
(283, 'BT2501 BT3201 BT3900 BT4400 BT4500', '', 15, '1520972093_blankets-1st--series.pdf'),
(284, 'BöttcherPro Aquabooster', '', 15, '1520972101_böttcherpro-aquabooster_02.17_eng.pdf'),
(285, 'Böttcherin Offset UV', '', 15, '1520972101_böttcherin-offset-uv_03.17_eng.pdf'),
(286, 'BöttcherPro Calciumfix', '', 15, '1520972101_böttcherpro-calciumfix_02.17_eng.pdf'),
(287, 'Böttcherin Twister', '', 15, '1520972102_böttcherin-twister_03.17_engl.pdf'),
(288, 'Böttcherin UV-Chameleon', '', 15, '1520972102_böttcherin-uv-chameleon_06.17_eng.pdf'),
(289, 'BöttcherPro Cleanfix', '', 15, '1520972102_böttcherpro-cleanfix_02.17_eng.pdf'),
(290, 'Böttcherin UV 60 S', '', 15, '1520972102_böttcherin-uv-60-s_03.15_engl.pdf'),
(291, 'VitaFount Alcofree Plus', '', 15, '1520972102_vitafount-alcofree-plus_09.16_eng.pdf'),
(292, '	 Böttcher IPA', '', 17, '1520972678_böttcher-ipa.pdf'),
(293, 'Böttcherin Aquasol', '', 17, '1520972678_böttcherin-aquasol.pdf'),
(294, '	 Böttcher VitaFount Gold', '', 17, '1520972678_böttcher--vitafount-gold.pdf'),
(295, 'Böttcher VitaFount AlcoFree', '', 17, '1520972679_böttcher-vitafount-alcofree.pdf'),
(296, 'BöttcherFount S-3012 New', '', 17, '1520972679_böttcherfount-s-3012-new.pdf'),
(297, 'BöttcherFount S-3051', '', 17, '1520972679_böttcherfount-s-3051.pdf'),
(298, 'Böttcherin FR1000', '', 17, '1520972679_böttcherin-fr1000.pdf'),
(299, 'Böttcherin Twister', '', 17, '1520972680_böttcherin-twister.pdf'),
(300, 'Böttcherin UV-60 S', '', 17, '1520972680_böttcherin-uv-60-s.pdf'),
(301, 'Böttcherin Twister HS', '', 17, '1520972680_böttcherin-twister-hs.pdf'),
(302, 'Böttcherin Aquilo', '', 17, '1520972680_böttcherin-aquilo.pdf'),
(303, 'BöttcherPro Rol-O-Past', '', 17, '1520972681_böttcherpro-rol-o-past.pdf'),
(304, 'BöttcherPro Calcium Fix', '', 17, '1520972681_böttcherpro-calcium-fix.pdf'),
(305, 'BöttcherPro Clean Fix UV', '', 17, '1520972681_böttcherpro-clean-fix-uv.pdf'),
(306, 'BöttcherPro Clean Fix', '', 17, '1520972682_böttcherpro-clean-fix.pdf'),
(307, 'BöttcherPro Febolube C', '', 17, '1520972682_böttcherpro-febolube-c.pdf'),
(308, 'BöttcherPro Silux 15', '', 17, '1520972682_böttcherpro-silux-15.pdf'),
(309, 'Böttcher Liposol', '', 18, '1521031725_böttcher-liposol_fispq_rev01_16.pdf'),
(310, '	 BöttcherFount S-3007 K', '', 18, '1521031726_böttcherfount-s-3007-k_fispq_rev01_16.pdf'),
(311, 'BöttcherFount S-3012 NEW', '', 18, '1521031726_böttcherfount-s-3012-new_fispq_rev01_16.pdf'),
(312, '	 BöttcherFount N 1004', '', 18, '1521031726_böttcherfount-n-1004_fispq_rev01_16.pdf'),
(313, 'BöttcherFount H 2004 S', '', 18, '1521031726_böttcherfount-h-2004-s_fispq_rev01_16.pdf'),
(314, 'BöttcherFount H 2006 S', '', 18, '1521031727_böttcherfount-h-2006-s_fispq_rev01_17.pdf'),
(315, '	 Böttcherin Aquasol', '', 18, '1521031732_böttcherin-aquasol_fispq_rev01_16.pdf'),
(316, '	 BöttcherFount S-3051', '', 18, '1521031732_böttcherfount-s-3051_fispq_rev02_17.pdf'),
(317, 'Böttcherin Aquilo', '', 18, '1521031732_böttcherin-aquilo_fispq_rev01_18.pdf'),
(318, '	 Böttcherin 4015', '', 18, '1521031733_böttcherin-4015_fispq_rev01_16.pdf'),
(319, 'Böttcherin IPA Optidamp', '', 18, '1521031733_böttcherin-ipa-optidamp_fispq_rev01_16.pdf'),
(320, '	 Böttcherin EG 20', '', 18, '1521031733_böttcherin-eg-20_fispq_rev01_16.pdf'),
(321, 'Böttcherin EG UV', '', 18, '1521031733_böttcherin-eg-uv_fispq_rev01_16.pdf'),
(322, 'Böttcherin IPA Plus', '', 18, '1521031733_böttcherin-ipa-plus_fispq_rev01_16.pdf'),
(323, 'Böttcherin FR 1000', '', 18, '1521031735_böttcherin-fr-1000_fispq_rev01_16.pdf'),
(324, '	 Böttcherin Green (Grün)', '', 18, '1521031734_böttcherin-green--grün-_fispq_rev01_16.pdf'),
(325, 'Böttcherin IPA', '', 18, '1521031734_böttcherin-ipa_fispq_rev01_16.pdf'),
(326, '	 Böttcherin FL20', '', 18, '1521031734_böttcherin-fl20_fispq_rev01_16.pdf'),
(327, 'Böttcherin Puridamp', '', 18, '1521031737_böttcherin-puridamp_fispq_rev01_16.pdf'),
(328, 'Böttcherin Offset UV', '', 18, '1521031737_böttcherin-offset-uv_fispq_rev01_16.pdf'),
(329, 'Böttcherin Ipanol', '', 18, '1521031738_böttcherin-ipanol_fispq_rev01_17.pdf'),
(330, 'Böttcherin Twister H', '', 18, '1521031739_böttcherin-twister-hs_fispq_rev01_18.pdf'),
(331, 'Böttcherin UV 60 S', '', 18, '1521031739_böttcherin-uv-60-s_fispq_rev01_16.pdf'),
(332, 'Böttcherin Twister', '', 18, '1521031739_böttcherin-twister_fispq_rev01_18.pdf'),
(333, '	 BöttcherPro AR', '', 18, '1521031739_böttcherpro-ar_fispq_rev01_16.pdf'),
(334, 'BöttcherPro Aquasol', '', 18, '1521031739_böttcherpro-aquasol_fispq_rev01_16.pdf'),
(335, 'BöttcherPro Magnesit', '', 18, '1521031739_böttcherpro-magnesit_fispq_rev01_16.pdf'),
(336, 'BöttcherPro Febolube-C', '', 18, '1521031740_böttcherpro-febolube-c_fispq_rev01_17.pdf'),
(337, 'BöttcherPro Platefix S', '', 18, '1521031740_böttcherpro-platefix-s_fispq_rev01_16.pdf'),
(338, '	 BöttcherPro Cleanfix', '', 18, '1521031740_böttcherpro-cleanfix_fispq_rev01_17.pdf'),
(339, 'Böttcherin UV Chameleon', '', 18, '1521031740_böttcherin-uv-chameleon_fispq_rev01_17.pdf'),
(340, 'BöttcherPro Calciumfix', '', 18, '1521031740_böttcherpro-calciumfix_fispq_rev01_17.pdf'),
(341, 'BöttcherPro Rol o Gel', '', 18, '1521031740_böttcherpro-rol-o-gel_fispq_rev01_16.pdf'),
(342, '	 Böttcherin Yellow (Gelb neu)', '', 18, '1521031740_böttcherin-yellow--gelb-neu-_fispq_rev01_16.pdf'),
(343, 'BöttcherPro Cleanfix UV', '', 18, '1521031740_böttcherpro-cleanfix-uv_fispq_rev01_17.pdf'),
(344, 'BöttcherPro Rol o Past', '', 18, '1521031740_böttcherpro-rol-o-past_fispq_rev01_16.pdf'),
(345, '	 BöttcherPro AntiSkin Spray', '', 18, '1521031741_böttcherpro-antiskin-spray_fispq_rev01_16.pdf'),
(346, '	 BöttcherPro Silux 15', '', 18, '1521031742_böttcherpro-silux-15_fispq_rev01_16.pdf'),
(347, 'BöttcherPro Slimex', '', 18, '1521031742_böttcherpro-slimex_fispq_rev01_16.pdf'),
(348, '	 VitaFountGold', '', 18, '1521031742_vitafountgold_fispq_rev01_16.pdf'),
(349, 'BöttcherPro Silicone Spray', '', 18, '1521031742_böttcherpro-silicone-spray_fispq_rev01_16.pdf'),
(350, 'BöttcherPro Silux 35', '', 18, '1521031742_böttcherpro-silux-35_fispq_rev01_16.pdf'),
(374, 'Böttcherin Twister HS Baldwin', '', 19, '1521039326_bö_twister_hs_baldwin_06.13_engl.pdf'),
(373, 'Böttcherin Twister Baldwin', '', 19, '1521039326_bö_twister_baldwin_-mai-2011_engl.pdf'),
(372, 'Böttcherin Aquilo Manroland', '', 19, '1521039324_bö_aquilo_manroland_11.15_engl.pdf'),
(371, 'Böttcherin Twister HS KBA', '', 19, '1521039324_bö_twister-hs_kba_april2012_engl.pdf'),
(370, 'Böttcherin Aquilo Heidelberg', '', 19, '1521039324_bö_aquilo_heidelberg-august2015_e.pdf'),
(369, 'Böttcherin Aquilo KBA', '', 19, '1521039323_bö_aquilo_kba-planeta-sep.2015_e.pdf'),
(368, 'Böttcherin Offset UV Manroland', '', 19, '1521039321_bö_offset-uv_manroland_aug.2002_engl.pdf'),
(367, 'Böttcherin Offset UV Heidelberg', '', 19, '1521039321_bö_offset-uv_heidelberg_mai_2001_e.pdf'),
(375, 'Böttcherin Twister Heidelberg', '', 19, '1521039326_bö_twister_heidelberg_06.2011_eng.pdf'),
(376, 'Böttcherin Twister HS Manroland', '', 19, '1521039326_bö_twister_hs_manroland-06.13_engl.pdf'),
(377, 'Böttcherin UV 60 S Manroland', '', 19, '1521039327_bö_uv-60-s_manroland_dez.2005_engl.pdf'),
(378, 'Böttcherin UV 60 S Baldwin', '', 19, '1521039327_bö_uv60-s_baldwin-dez.2005_e.pdf'),
(379, 'Böttcherin UV 60 S Heidelberg', '', 19, '1521039328_bö_uv-60-s_heidelberg_feb_2006_e.pdf'),
(380, 'Böttcherin Twister Manroland', '', 19, '1521039328_bö_twister_manroland_mai_2010_engl.pdf'),
(381, 'Böttcherin Twister HS Technotrans', '', 19, '1521039329_bö_twister_hs_technotrans_april2012_engl.pdf'),
(382, 'Böttcherin Twister KBA', '', 19, '1521039329_bö_twister_kba_mai2011_e.pdf'),
(383, 'Böttcherin UV 60 S KBA Planeta ', '', 19, '1521039329_bö_uv-60-s_kba_planeta_sept2006_e.pdf'),
(384, 'BöttcherFount N-1004', '', 19, '1521039329_certificate-n-1004.pdf'),
(385, 'Böttcherin UV Chameleon Heidelberg', '', 19, '1521039331_bö_uv-chameleon_heidelberg_11.15_engl.pdf'),
(386, 'Böttcherin UV Chameleon KBA', '', 19, '1521039331_bö_uv-chameleon_kba_09.15_engl.pdf'),
(387, 'Böttcherin UV Chameleon Manroland', '', 19, '1521039331_bö_uv-chameleon_manroland_11.15_engl.pdf'),
(388, 'Böttcherin Twister Technotrans', '', 19, '1521039332_technotrans_twister_05.11_engl.pdf'),
(389, 'Böttcherin Twister KBA', '', 19, '1521039332_kba_twister_05.11_engl.pdf'),
(390, 'VitaFount Alcofree', '', 19, '1521039333_zertifikat-vf-alcofree_eng.pdf'),
(391, 'Böttcherin Twister KBA Planeta', '', 19, '1521039333_bö_twister_kba_planeta_jul.2010_e.pdf'),
(392, 'BöttcherFount S-3007 K', '', 19, '1521039333_böttcher-fount-s-3007-k,-fogra,-böttcher-gb-2017-12-31.pdf'),
(393, 'BöttcherFount H-2004 S', '', 19, '1521039333_böttcherfount-h-2004-s_21.06.13.pdf'),
(394, 'BöttcherFount N-1004', '', 19, '1521039334_böttcherfount-n-1004_own-certificate-for-hd_man_k+b_29.10.12.pdf'),
(395, 'Böttcherin UV 60 S Technotrans ', '', 19, '1521039335_bö_uv-60-s-technotrans-nov08_e.pdf'),
(396, 'VitaFount Gold', '', 19, '1521039335_vitafount-gold---gb-fogra-inglês.pdf'),
(397, 'Embalagens flexíveis laminação por extrusão', '', 20, '1521201692_embalagens-flexíveis-laminação-por-extrusão.pdf'),
(398, 'Indústria de aço inoxidável rolos de nip', '', 20, '1521201694_indústria-de-aço-inoxidável-rolos-de-nip.pdf'),
(399, 'Embalagens flexíveis laminação sem solventes', '', 20, '1521201692_embalagens-flexíveis-laminação-sem-solventes.pdf'),
(400, 'Indústria de metal pré tratamento de alcalinos', '', 20, '1521201693_indústria-de-metal-pré-tratamento-de-alcalinos.pdf'),
(401, 'Embalagens flexíveis laminação base solventes', '', 20, '1521201691_embalagens-flexíveis-laminação-base-solventes.pdf'),
(402, 'Indústria de metal revestimentos para mandril de máquinas de bobinagem', '', 20, '1521201695_indústria-de-metal-revestimentos-para-mandril-de-máquinas-de-bobinagem.pdf'),
(403, 'Decapagem de chapas de aço', '', 20, '1521201693_decapagem-de-chapas-de-aço.pdf'),
(404, 'Indústria de plásticos rolos para o processo de produção de filmes e folhas', '', 20, '1521201695_indústria-de-plásticos-rolos-para-o-processo-de-produção-de-filmes-e-folhas.pdf'),
(405, 'Indústria do aço tratamento e acabamento de chapas de aço', '', 20, '1521201694_indústria-do-aço-tratamento-e-acabamento-de-chapas-de-aço.pdf'),
(406, ' Processamento de PVC', '', 20, '1521201694_processamento-de-pvc.pdf'),
(407, 'Soluções em rolos a indústria tissue', '', 20, '1521201695_soluções-em-rolos-a-indústria-tissue.pdf'),
(408, 'Soluções em rolos para a indústria de alumínio', '', 20, '1521201698_soluções-em-rolos-para-a-indústria-de-alumínio.pdf'),
(409, 'Excelência em aplicação em metal', '', 20, '1521201693_excelência-em-aplicação-em-metal.pdf'),
(410, 'Soluções em rolos para a industria de filmes plásticos', '', 20, '1521201698_soluções-em-rolos-para-a-industria-de-filmes-plásticos.pdf'),
(411, 'Soluções em rolos para a indústria de madeira e móveis', '', 20, '1521201699_soluções-em-rolos-para-a-indústria-de-madeira-e-móveis.pdf'),
(412, 'Soluções em rolos para a indústria têxtil', '', 20, '1521201696_soluções-em-rolos-para-a-indústria-têxtil.pdf'),
(413, 'Soluções em rolos para indústria de aço', '', 20, '1521201697_soluções-em-rolos-para-indústria-de-aço.pdf');

-- --------------------------------------------------------

--
-- Estrutura da tabela `cnpj`
--

CREATE TABLE `cnpj` (
  `id` int(11) NOT NULL,
  `valor` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `cnpj`
--

INSERT INTO `cnpj` (`id`, `valor`) VALUES
(1, '82.641.606/0001-70'),
(2, '06.095.552/0001-07'),
(3, '10.886.677/0001-22'),
(4, '00.638.881/0001-70'),
(5, '00.790.244/0001-15'),
(6, '09.334.649/0001-13'),
(7, '42.888.115/0001-04'),
(8, '06.298.227/0001-41'),
(9, '03.640.540/0001-28'),
(10, '08.057.163/0001-12'),
(11, '24.485.606/0001-22'),
(12, '00.881.753/0001-53'),
(13, '53.943.007/0001-03'),
(14, '11.299.468/0001-45'),
(15, '14.638.248/0001-97'),
(16, '58.183.401/0001-04'),
(17, '11.207.949/0001-83'),
(18, '10.781.128/0001-93'),
(19, '00.433.100/0001-01'),
(20, '46.829.685/0001-84'),
(21, '08.381.171/0001-10'),
(22, '00.090.210/0001-18'),
(23, '05.609.614/0001-99'),
(24, '08.510.979/0001-50'),
(25, '70.159.272/0001-14'),
(26, '44.597.052/0001-62'),
(27, '44.597.052/0079-22'),
(28, '60.543.279/0016-68'),
(29, '04.234.283/0001-97'),
(30, '13.074.217/0001-98'),
(31, '08.246.628/0001-83'),
(32, '04.592.232/0001-37'),
(33, '03.588.941/0001-86'),
(34, '93.287.571/0001-30'),
(35, '55.355.796/0001-97'),
(36, '01.832.178/0001-61'),
(37, '04.957.877/0001-26'),
(38, '10.742.195/0001-07'),
(39, '37.982.618/0001-04'),
(40, '05.985.144/0001-68'),
(41, '35.868.090/0001-11'),
(42, '09.658.573/0001-81'),
(43, '02.079.619/0001-69'),
(44, '11.416.247/0001-00'),
(45, '01.559.385/0001-94'),
(46, '69.923.142/0001-27'),
(47, '07.553.176/0001-10'),
(48, '11.389.398/0001-16'),
(49, '61.794.921/0001-68'),
(50, '06.338.337/0004-32'),
(51, '84.841.931/0001-02'),
(52, '00.000.000/0000-00'),
(53, '12.017.893/0001-67'),
(54, '90.393.687/0001-65'),
(55, '81.713.836/0001-35'),
(56, '03.509.226/0001-00'),
(57, '04.039.114/0001-04'),
(58, '00.382.175/0001-00'),
(59, '03.900.000/0001-36'),
(60, '08.432.848/0001-00'),
(61, '17.177.762/0001-60'),
(62, '07.053.387/0001-93'),
(63, '16.724.120/0001-71'),
(64, '07.726.750/0001-94'),
(65, '66.202.870/0001-51'),
(66, '00.432.780/0001-49'),
(67, '02.450.553/0001-71'),
(68, '35.186.766/0001-97'),
(69, '55.265.532/0001-42'),
(70, '06.125.276/0002-63'),
(71, '00.967.400/0001-70'),
(72, '05.680.664/0001-62'),
(73, '16.505.623/0001-56'),
(74, '01.579.616/0001-21'),
(75, '94.539.244/0001-90'),
(76, '05.201.617/0001-99'),
(77, '33.113.309/0018-95'),
(78, '33.113.309/0001-47'),
(79, '16.851.106/0001-39'),
(80, '22.813.831/0001-15'),
(81, '14.740.950/0001-67'),
(82, '04.281.684/0001-06'),
(83, '18.812.126/0001-26'),
(84, '04.284.236/0001-58'),
(85, '94.560.406/0001-72'),
(86, '05.677.050/0001-21'),
(87, '76.565.720/0001-66'),
(88, '02.096.748/0002-46'),
(89, '03.595.381/0001-97'),
(90, '07.707.682/0001-16'),
(91, '42.598.367/0001-07'),
(92, '14.572.530/0001-19'),
(93, '33.390.170/0001-89'),
(94, '02.958.519/0001-02'),
(95, '49.343.692/0001-60'),
(96, '82.526.401/0001-44'),
(97, '10.140.198/0001-62'),
(98, '68.851.104/0001-43'),
(99, '00.618.809/0001-81'),
(100, '08.238.352/0001-91'),
(101, '03.260.675/0001-68'),
(102, '04.138.465/0001-64'),
(103, '80.939.234/0001-38'),
(104, '08.628.783/0001-64'),
(105, '00.355.188/0001-90'),
(106, '05.782.983/0002-60'),
(107, '71.586.952/0001-87'),
(108, '08.838.343/0001-31'),
(109, '07.356.204/0001-09'),
(110, '61.075.552/0001-53'),
(111, '67.111.245/0001-67'),
(112, '67.111.245/0003-29'),
(113, '52.236.486/0001-65'),
(114, '07.389.326/0001-00'),
(115, '29.419.371/0001-94'),
(116, '01.131.815/0001-72'),
(117, '00.700.469/0001-33'),
(118, '02.566.450/0001-71'),
(119, '38.013.991/0001-10'),
(120, '04.017.890/0001-03'),
(121, '08.936.584/0001-13'),
(122, '00.539.712/0001-83'),
(123, '07.655.557/0001-00'),
(124, '48.927.552/0001-76'),
(125, '61.431.128/0001-02'),
(126, '45.668.464/0001-09'),
(127, '55.085.856/0001-07'),
(128, '63.251.094/0001-91'),
(129, '10.975.149/0001-40'),
(130, '54.492.343/0001-40'),
(131, '78.912.722/0001-00'),
(132, '00.393.793/0001-56'),
(133, '57.690.711/0001-52'),
(134, '42.914.408/0001-19'),
(135, '21.330.477/0001-05'),
(136, '50.057.199/0001-62'),
(137, '03.528.811/0001-58'),
(138, '20.598.504/0001-62'),
(139, '01.843.000/0001-16'),
(140, '03.503.988/0001-08'),
(141, '76.839.372/0001-78'),
(142, '62.344.718/0001-52'),
(143, '05.641.325/0001-77'),
(144, '01.243.661/0001-00'),
(145, '00.369.083/0001-90'),
(146, '29.518.628/0001-65'),
(147, '27.058.213/0001-20'),
(148, '02.444.277/0001-39'),
(149, '14.240.207/0001-48'),
(150, '53.503.116/0001-00'),
(151, '01.162.058/0001-02'),
(152, '13.710.009/0001-38'),
(153, '01.908.544/0001-19'),
(154, '07.729.125/0001-04'),
(155, '06.342.420/0001-32'),
(156, '06.342.420/0002-13'),
(157, '04.606.776/0004-53'),
(158, '04.291.883/0001-97'),
(159, '53.666.681/0001-98'),
(160, '29.290.574/0001-23'),
(161, '13.257.776/0001-33'),
(162, '48.130.660/0001-13'),
(163, '60.916.731/0020-76'),
(164, '37.113.180/0001-28'),
(165, '22.643.399/0006-76'),
(166, '21.430.061/0001-69'),
(167, '17.211.202/0006-90'),
(168, '88.625.181/0039-65'),
(169, '76.659.820/0009-09'),
(170, '75.517.151/0001-10'),
(171, '62.202.528/0001-09'),
(172, '33.755.687/0001-24'),
(173, '01.069.543/0001-28'),
(174, '03.284.796/0001-40'),
(175, '49.186.307/0001-18'),
(176, '53.975.355/0001-62'),
(177, '11.391.956/0001-88'),
(178, '02.717.866/0001-43'),
(179, '03.769.236/0001-85'),
(180, '04.241.587/0001-81'),
(181, '71.077.747/0001-96'),
(182, '02.963.583/0001-81'),
(183, '57.029.431/0001-06'),
(184, '05.879.695/0001-47'),
(185, '07.069.119/0001-60'),
(186, '62.978.697/0001-27'),
(187, '00.744.388/0001-35'),
(188, '06.169.712/0001-15'),
(189, '13.843.953/0001-63'),
(190, '10.278.347/0001-54'),
(191, '67.774.653/0001-07'),
(192, '06.698.091/0001-67'),
(193, '10.301.624/0001-00'),
(194, '84.430.065/0001-67'),
(195, '00.726.121/0001-15'),
(196, '30.543.268/0001-30'),
(197, '04.989.056/0001-71'),
(198, '12.402.547/0001-00'),
(199, '06.167.080/0001-50'),
(200, '11.827.659/0001-32'),
(201, '12.496.288/0001-16'),
(202, '02.383.965/0001-36'),
(203, '04.320.640/0001-30'),
(204, '84.296.524/0001-61'),
(205, '04.052.538/0001-09'),
(206, '57.502.395/0001-48'),
(207, '57.502.395/0006-52'),
(208, '00.504.090/0001-58'),
(209, '01.618.953/0001-80'),
(210, '85.512.804/0001-22'),
(211, '01.676.707/0001-85'),
(212, '00.575.810/0001-76'),
(213, '01.828.546/0001-06'),
(214, '59.169.144/0001-19'),
(215, '08.029.747/0001-84'),
(216, '82.637.109/0001-07'),
(217, '82.637.109/0002-80'),
(218, '82.637.109/0004-41'),
(219, '82.637.109/0008-75'),
(220, '49.784.671/0001-80'),
(221, '23.797.376/0005-06'),
(222, '48.165.518/0001-01'),
(223, '66.041.625/0001-00'),
(224, '71.910.137/0001-21'),
(225, '00.350.242/0001-05'),
(226, '11.229.710/0001-04'),
(227, '11.775.553/0001-32'),
(228, '09.112.489/0005-91'),
(229, '07.152.195/0001-34'),
(230, '07.093.119/0001-03'),
(231, '52.604.212/0001-81'),
(232, '11.861.984/0001-11'),
(233, '24.899.419/0001-95'),
(234, '01.863.890/0001-28'),
(235, '02.262.031/0001-46'),
(236, '61.192.522/0002-08'),
(237, '59.610.485/0001-88'),
(238, '06.888.256/0001-63'),
(239, '03.990.128/0001-38'),
(240, '06.014.938/0001-47'),
(241, '56.910.870/0017-10'),
(242, '00.129.947/0001-05'),
(243, '03.801.978/0001-40'),
(244, '61.597.647/0001-37'),
(245, '01.996.622/0001-84'),
(246, '07.468.652/0001-02'),
(247, '07.696.371/0001-07'),
(248, '06.046.607/0001-99'),
(249, '02.847.111/0001-63'),
(250, '33.068.313/0001-30'),
(251, '03.384.912/0001-00'),
(252, '92.750.629/0001-77'),
(253, '08.520.430/0001-46'),
(254, '03.825.085/0001-35'),
(255, '08.272.701/0001-91'),
(256, '04.723.670/0002-78'),
(257, '04.723.670/0001-97'),
(258, '04.163.407/0001-90'),
(259, '61.192.696/0001-90'),
(260, '02.996.134/0001-30'),
(261, '61.160.438/0006-36'),
(262, '61.160.438/0001-21'),
(263, '01.209.906/0001-83'),
(264, '07.263.666/0001-81'),
(265, '01.155.954/0001-36'),
(266, '22.193.692/0001-74'),
(267, '03.777.313/0001-49'),
(268, '08.390.859/0001-66'),
(269, '07.716.387/0001-26'),
(270, '07.769.140/0001-78'),
(271, '05.913.646/0001-83'),
(272, '07.614.461/0001-01'),
(273, '10.744.521/0001-07'),
(274, '92.705.367/0001-29'),
(275, '72.486.012/0001-89'),
(276, '03.942.303/0001-11'),
(277, '03.654.469/0001-32'),
(278, '08.713.019/0001-97'),
(279, '08.965.687/0001-01'),
(280, '05.570.040/0001-92'),
(281, '14.213.898/0001-90'),
(282, '90.371.204/0001-21'),
(283, '34.538.652/0001-04'),
(284, '17.940.670/0001-90'),
(285, '18.788.483/0001-04'),
(286, '10.788.664/0001-10'),
(287, '88.059.654/0001-31'),
(288, '33.376.237/0001-20'),
(289, '74.637.398/0001-08'),
(290, '19.721.291/0001-35'),
(291, '97.213.581/0001-81'),
(292, '64.904.295/0028-23'),
(293, '18.202.285/0001-09'),
(294, '33.621.384/0046-10'),
(295, '02.534.572/0001-86'),
(296, '86.552.296/0001-79'),
(297, '01.240.728/0001-53'),
(298, '90.487.430/0001-72'),
(299, '07.663.815/0001-08'),
(300, '17.281.551/0001-73'),
(301, '59.225.797/0001-78'),
(302, '23.787.041/0001-75'),
(303, '65.591.539/0001-08'),
(304, '82.576.588/0001-90'),
(305, '54.495.874/0001-96'),
(306, '10.359.576/0001-01'),
(307, '25.121.120/0001-78'),
(308, '14.137.318/0001-23');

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
(1, 1, 2, '2018-02-15 14:37:04'),
(2, 1, 2, '2018-03-10 15:02:25'),
(3, 4, 2, '2018-03-10 15:23:15'),
(4, 4, 2, '2018-03-10 15:24:01'),
(5, 4, 2, '2018-03-10 15:27:47'),
(6, 5, 2, '2018-03-10 15:31:28'),
(7, 10, 2, '2018-03-10 15:35:02'),
(8, 5, 2, '2018-03-10 12:28:33'),
(9, 10, 2, '2018-03-12 09:30:29'),
(10, 12, 2, '2018-03-12 09:32:47'),
(11, 19, 2, '2018-03-12 09:47:43'),
(12, 34, 2, '2018-03-12 12:02:18'),
(13, 37, 2, '2018-03-12 12:02:38'),
(14, 5, 2, '2018-03-12 12:02:53'),
(15, 12, 2, '2018-03-12 12:02:58'),
(16, 16, 2, '2018-03-12 12:03:05'),
(17, 53, 2, '2018-03-12 12:10:20'),
(18, 70, 2, '2018-03-12 12:21:28'),
(19, 72, 2, '2018-03-12 12:21:34'),
(20, 135, 2, '2018-03-12 14:22:20'),
(21, 141, 2, '2018-03-12 14:22:24'),
(22, 141, 2, '2018-03-12 14:22:36'),
(23, 78, 2, '2018-03-12 15:49:41'),
(24, 68, 2, '2018-03-12 15:52:07'),
(25, 67, 2, '2018-03-12 15:52:48'),
(26, 121, 2, '2018-03-12 15:54:06'),
(27, 284, 2, '2018-03-13 17:28:39'),
(28, 291, 2, '2018-03-13 17:28:56'),
(29, 287, 2, '2018-03-13 17:29:09'),
(30, 286, 2, '2018-03-13 17:29:14'),
(31, 290, 2, '2018-03-13 17:29:22'),
(32, 171, 2, '2018-03-13 17:31:24'),
(33, 278, 2, '2018-03-13 17:31:35'),
(34, 278, 2, '2018-03-13 17:31:35'),
(35, 174, 2, '2018-03-13 17:32:42'),
(36, 174, 2, '2018-03-13 17:32:42'),
(37, 171, 2, '2018-03-13 17:32:51'),
(38, 171, 2, '2018-03-13 17:32:51'),
(39, 278, 2, '2018-03-13 17:33:06'),
(40, 278, 2, '2018-03-13 17:33:06'),
(41, 281, 2, '2018-03-13 17:33:36'),
(42, 236, 2, '2018-03-13 17:35:40'),
(43, 236, 2, '2018-03-13 17:35:40'),
(44, 239, 2, '2018-03-13 17:36:11'),
(45, 239, 2, '2018-03-13 17:36:12'),
(46, 5, 8, '2018-03-15 10:41:35'),
(47, 183, 10, '2018-03-15 18:56:39'),
(48, 187, 10, '2018-03-15 18:56:48'),
(49, 316, 10, '2018-03-15 18:57:09'),
(50, 373, 10, '2018-03-15 18:57:36'),
(51, 380, 10, '2018-03-15 18:57:49'),
(52, 285, 10, '2018-03-15 18:58:03'),
(53, 290, 10, '2018-03-15 18:58:18'),
(54, 299, 10, '2018-03-15 18:58:30'),
(55, 305, 10, '2018-03-15 18:58:39'),
(56, 10, 10, '2018-03-15 18:59:05'),
(57, 5, 10, '2018-03-15 18:59:15'),
(58, 191, 10, '2018-03-15 18:59:49'),
(59, 413, 2, '2018-03-16 09:02:30'),
(60, 413, 2, '2018-03-16 09:02:31'),
(61, 412, 2, '2018-03-16 09:02:36'),
(62, 404, 2, '2018-03-16 09:02:45');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pastas`
--

CREATE TABLE `pastas` (
  `ID` int(11) NOT NULL,
  `NOME` text NOT NULL,
  `ORDEM` int(11) NOT NULL,
  `ATIVO` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `pastas`
--

INSERT INTO `pastas` (`ID`, `NOME`, `ORDEM`, `ATIVO`) VALUES
(6, 'Guia de Manutenção', 6, 1),
(7, 'Guia PNRS', 7, 1),
(13, 'Fichas de Informação', 1, 1),
(15, 'Certificados ISEGA', 4, 1),
(17, 'Certificados RoHS', 5, 1),
(18, 'FISPQ', 2, 1),
(19, 'Homologações FOGRA ', 3, 1),
(20, 'Rolos Industriais', 0, 1);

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
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(2, 11),
(2, 12),
(2, 13),
(2, 14),
(2, 15),
(2, 16),
(2, 17),
(2, 18),
(2, 19),
(2, 20),
(8, 6),
(8, 7),
(8, 13),
(8, 15),
(8, 17),
(8, 18),
(8, 19),
(8, 20),
(10, 6),
(10, 7),
(10, 13),
(10, 15),
(10, 17),
(10, 18),
(10, 19),
(10, 20);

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
(2, 'Usuário', 'C3dweb', '12.312.312/3121-23', 'usuario@ged.c3dweb.net', '202cb962ac59075b964b07152d234b70', '(12) 3123-1231', 'Av 9 de Julho', 'Jundiai', 'Sã', 2, 1),
(9, 'Cleber Nascimento', 'Bottcher', '', 'cleber@boettcher-systems.com', 'be8120f3340c7fe9328ab1bdf78dc6d6', '', '', '', '', 1, 1),
(10, 'Teste Bottcher', 'Bottcher', '', 'teste@boettcher-systems.com', '311cc9332cef76498c94259c713113c7', '', '', '', '', 2, 1),
(8, 'Joao', 'Teste', '06.095.552/0001-07', 'miqueias.souza@c3dweb.com.br', '93815fc06157946d16cd956fd53dd048', '(11) 4581-8762', '0', 'DEV', '0', 2, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arquivos`
--
ALTER TABLE `arquivos`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `cnpj`
--
ALTER TABLE `cnpj`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=414;

--
-- AUTO_INCREMENT for table `cnpj`
--
ALTER TABLE `cnpj`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=309;

--
-- AUTO_INCREMENT for table `config_mail`
--
ALTER TABLE `config_mail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `downloads`
--
ALTER TABLE `downloads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `pastas`
--
ALTER TABLE `pastas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
