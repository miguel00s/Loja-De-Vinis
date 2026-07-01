<?php
session_start();
include "conecta.php";

if (!isset($_SESSION["id"])) {
  header("Location: login.php");
  exit;
}

$id_usuario = intval($_SESSION["id"]);
$id_produto = intval($_POST["id_produto"]);

$sql = "INSERT INTO compras (id_usuario, id_produto) VALUES ($id_usuario, $id_produto)";

if (mysqli_query($conexao, $sql)) {
  echo "<script>alert('Compra realizada com sucesso!'); window.location.href='site.php';</script>";
} else {
  echo "Erro ao comprar: " . mysqli_error($conexao);
}
?>
