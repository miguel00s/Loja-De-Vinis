<?php
session_start();
include "conecta.php";

if (!isset($_SESSION["id"]) || $_SESSION["tipo"] != "administrador") {
  header("Location: site.php");
  exit;
}

$id = intval($_GET["id"]);
$sql = "SELECT * FROM produtos WHERE id=$id";
$resultado = mysqli_query($conexao, $sql);
$produto = mysqli_fetch_assoc($resultado);

if (!$produto) {
  echo "<script>alert('Produto nao encontrado!'); window.location.href='admin.php';</script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Produto</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Editar Produto</h1>
  <nav>
    <a href="admin.php">Voltar</a>
  </nav>
</header>

<main>
  <section class="form-box">
    <h2>Alterar Produto</h2>
    <form action="atualizar_produto.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $produto["id"]; ?>">
      <input type="text" name="nome" value="<?php echo $produto["nome"]; ?>" required>
      <textarea name="descricao" required><?php echo $produto["descricao"]; ?></textarea>
      <input type="number" step="0.01" name="preco" value="<?php echo $produto["preco"]; ?>" required>
      <input type="text" name="imagem" value="<?php echo $produto["imagem"]; ?>" required>
      <input type="submit" value="Salvar Alteracoes">
    </form>
  </section>
</main>
</body>
</html>
