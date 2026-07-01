<?php
session_start();
include "conecta.php";

if (!isset($_SESSION["id"]) || $_SESSION["tipo"] != "administrador") {
  header("Location: site.php");
  exit;
}

$nome = mysqli_real_escape_string($conexao, $_POST["nome"]);
$descricao = mysqli_real_escape_string($conexao, $_POST["descricao"]);
$preco = mysqli_real_escape_string($conexao, $_POST["preco"]);
$imagem = mysqli_real_escape_string($conexao, $_POST["imagem"]);

$sql = "INSERT INTO produtos (nome, descricao, preco, imagem) VALUES ('$nome', '$descricao', '$preco', '$imagem')";
mysqli_query($conexao, $sql);
header("Location: admin.php");
exit;
?>
