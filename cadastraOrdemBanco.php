<?php
session_start();
include 'conexao.php';

$dataFechamento = $_POST['dataFechamento'];
$placa = $_POST['placa'];
$ordem = $_POST['ordem'];
$idVeiculo = $_POST['idVeiculo'];

$sqlOrdem = "INSERT INTO OrdemServico (data_abertura, data_fechamento, ordem) VALUES (CURDATE(), '$dataFechamento', '$ordem'); ";
$conexao->query($sqlOrdem);

$idOrdem = $conexao->insert_id;

$sqlVeiculo = "UPDATE Veiculo SET idOrdemServico = $idOrdem WHERE idVeiculo = $idVeiculo; ";
$conexao->query($sqlVeiculo);


header("Location:ordensServico.php");
exit();
