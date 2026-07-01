<?php
session_start();
include "conecta.php";

if (!isset($_SESSION["id"]) || $_SESSION["tipo"] != "administrador") {
  header("Location: site.php");
  exit;
}

$id = intval($_GET["id"]);
$sql = "DELETE FROM produtos WHERE id=$id";
mysqli_query($conexao, $sql);

header("Location: admin.php");
exit;
?>
