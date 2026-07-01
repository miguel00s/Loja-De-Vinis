<?php
include "conecta.php";

$nome = mysqli_real_escape_string($conexao, $_POST["nome"]);
$email = mysqli_real_escape_string($conexao, $_POST["email"]);
$senha = mysqli_real_escape_string($conexao, $_POST["senha"]);
$tipo = "usuario";

$sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES ('$nome', '$email', '$senha', '$tipo')";

if (mysqli_query($conexao, $sql)) {
  echo "<script>alert('Conta cadastrada com sucesso!'); window.location.href='login.php';</script>";
} else {
  echo "<script>alert('Erro ao cadastrar. Verifique se o e-mail ja existe.'); window.location.href='cadastro.php';</script>";
}

mysqli_close($conexao);
?>
