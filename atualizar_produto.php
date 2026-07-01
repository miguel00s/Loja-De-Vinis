<?php
session_start();
include "conecta.php";

if (!isset($_SESSION["id"]) || $_SESSION["tipo"] != "administrador") {
  header("Location: site.php");
  exit;
}

$id = intval($_POST["id"]);
$nome = mysqli_real_escape_string($conexao, $_POST["nome"]);
$descricao = mysqli_real_escape_string($conexao, $_POST["descricao"]);
$preco = mysqli_real_escape_string($conexao, $_POST["preco"]);
$imagem = mysqli_real_escape_string($conexao, $_POST["imagem"]);

$sql = "UPDATE produtos SET nome='$nome', descricao='$descricao', preco='$preco', imagem='$imagem' WHERE id=$id";
mysqli_query($conexao, $sql);

header("Location: admin.php");
exit;
?>
