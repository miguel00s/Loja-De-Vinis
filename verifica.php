<?php
session_start();
include "conecta.php";

$email = mysqli_real_escape_string($conexao, $_POST["email"]);
$senha = mysqli_real_escape_string($conexao, $_POST["senha"]);

$sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 1) {
  $usuario = mysqli_fetch_assoc($resultado);

  $_SESSION["id"] = $usuario["id"];
  $_SESSION["nome"] = $usuario["nome"];
  $_SESSION["email"] = $usuario["email"];
  $_SESSION["tipo"] = $usuario["tipo"];

  if ($usuario["tipo"] == "administrador") {
    header("Location: admin.php");
  } else {
    header("Location: site.php");
  }
  exit;
} else {
  echo "<script>alert('E-mail ou senha incorretos!'); window.location.href='login.php';</script>";
}
?>
