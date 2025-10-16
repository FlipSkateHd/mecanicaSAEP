<?php
session_start();
include 'conexao.php';

$nome = $_POST['nomeServico'];
$precoUnitario = $_POST['precoUnitario'];
$descricao = $_POST['descricao'];

$sqlServicos = "INSERT INTO Servico (nomeServico, precoUnitario, descricao) VALUES ('$nome', '$precoUnitario', '$descricao'); ";
$conexao->query($sqlServicos);

header("Location:tabelaServicos.php");
exit();
