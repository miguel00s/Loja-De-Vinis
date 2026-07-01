<?php
$servidor = "localhost:3306";
$usuario = "root";
$senha = "";
$banco = "lubistore";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
  die("Conexao falhou: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8");
?>
