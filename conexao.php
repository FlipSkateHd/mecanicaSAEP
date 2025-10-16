<?php
$IP = "127.0.0.1";
$userDB = "root";
$senhaDB = "";
$database = "mecanica_db";

$conexao = new mysqli($IP, $userDB, $senhaDB, $database);

if ($conexao->connect_errno) {
  die("Falha na conexão: " . $conexao->connect_error);
}
