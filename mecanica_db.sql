-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 16/10/2025 às 20:00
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
-- Banco de dados: `mecanica_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `Cliente`
--

CREATE TABLE `Cliente` (
  `idCliente` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `idVeiculo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `Cliente`
--

INSERT INTO `Cliente` (`idCliente`, `nome`, `email`, `idVeiculo`) VALUES
(1, 'João Silva', 'joao.silva@email.com', 1),
(2, 'Maria Oliveira', 'maria.oliveira@email.com', 2),
(3, 'Carlos Santos', 'carlos.santos@email.com', 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `OrdemServico`
--

CREATE TABLE `OrdemServico` (
  `idOrdemServico` int(11) NOT NULL,
  `data_abertura` date NOT NULL,
  `data_fechamento` date NOT NULL,
  `ordem` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `OrdemServico`
--

INSERT INTO `OrdemServico` (`idOrdemServico`, `data_abertura`, `data_fechamento`, `ordem`) VALUES
(1, '2025-09-01', '2025-09-10', 101),
(2, '2025-09-05', '2025-09-12', 102),
(3, '2025-09-08', '2025-09-15', 103);

-- --------------------------------------------------------

--
-- Estrutura para tabela `Possui`
--

CREATE TABLE `Possui` (
  `idServico` int(11) NOT NULL,
  `idOrdemServico` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `Possui`
--

INSERT INTO `Possui` (`idServico`, `idOrdemServico`) VALUES
(1, 1),
(1, 3),
(2, 1),
(3, 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `Servico`
--

CREATE TABLE `Servico` (
  `idServico` int(11) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `precoUnitario` float NOT NULL,
  `nomeServico` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `Servico`
--

INSERT INTO `Servico` (`idServico`, `descricao`, `precoUnitario`, `nomeServico`) VALUES
(1, 'Troca de óleo do motor', 150, 'Troca de óleo'),
(2, 'Alinhamento e balanceamento', 100, 'Alinhamento'),
(3, 'Revisão geral completa', 300, 'Revisão');

-- --------------------------------------------------------

--
-- Estrutura para tabela `Veiculo`
--

CREATE TABLE `Veiculo` (
  `idVeiculo` int(11) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `placa` varchar(20) NOT NULL,
  `idOrdemServico` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `Veiculo`
--

INSERT INTO `Veiculo` (`idVeiculo`, `modelo`, `placa`, `idOrdemServico`) VALUES
(1, 'Fiat Uno', 'ABC1234', 1),
(2, 'Ford Ka', 'XYZ5678', 2),
(3, 'Chevrolet Onix', 'QWE9876', 3);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `Cliente`
--
ALTER TABLE `Cliente`
  ADD PRIMARY KEY (`idCliente`),
  ADD KEY `idVeiculo` (`idVeiculo`);

--
-- Índices de tabela `OrdemServico`
--
ALTER TABLE `OrdemServico`
  ADD PRIMARY KEY (`idOrdemServico`);

--
-- Índices de tabela `Possui`
--
ALTER TABLE `Possui`
  ADD PRIMARY KEY (`idServico`,`idOrdemServico`),
  ADD KEY `idOrdemServico` (`idOrdemServico`);

--
-- Índices de tabela `Servico`
--
ALTER TABLE `Servico`
  ADD PRIMARY KEY (`idServico`);

--
-- Índices de tabela `Veiculo`
--
ALTER TABLE `Veiculo`
  ADD PRIMARY KEY (`idVeiculo`),
  ADD KEY `idOrdemServico` (`idOrdemServico`);

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `Cliente`
--
ALTER TABLE `Cliente`
  ADD CONSTRAINT `Cliente_ibfk_1` FOREIGN KEY (`idVeiculo`) REFERENCES `Veiculo` (`idVeiculo`);

--
-- Restrições para tabelas `Possui`
--
ALTER TABLE `Possui`
  ADD CONSTRAINT `Possui_ibfk_1` FOREIGN KEY (`idServico`) REFERENCES `Servico` (`idServico`),
  ADD CONSTRAINT `Possui_ibfk_2` FOREIGN KEY (`idOrdemServico`) REFERENCES `OrdemServico` (`idOrdemServico`);

--
-- Restrições para tabelas `Veiculo`
--
ALTER TABLE `Veiculo`
  ADD CONSTRAINT `Veiculo_ibfk_1` FOREIGN KEY (`idOrdemServico`) REFERENCES `OrdemServico` (`idOrdemServico`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
