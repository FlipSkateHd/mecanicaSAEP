<?php
session_start();
include 'conexao.php';

$nome = $_POST['nome'];
$modelo = $_POST['modelo'];
$placa = $_POST['placa'];
$email = $_POST['email'];

$sqlVeiculos = "INSERT INTO Veiculo (modelo, placa) VALUES ('$modelo', '$placa'); ";
$conexao->query($sqlVeiculos);
$idVeiculo = $conexao->insert_id;

$sqlClientes = "INSERT INTO Cliente (nome, email, idVeiculo) VALUES ('$nome', '$email', $idVeiculo); ";
$conexao->query($sqlClientes);


header("Location:clientes.php");
exit();
