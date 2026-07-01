<?php
session_start();
include "conecta.php";

if (!isset($_SESSION["id"]) || $_SESSION["tipo"] != "administrador") {
  header("Location: site.php");
  exit;
}

$sql = "SELECT * FROM produtos ORDER BY id DESC";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Admin - LuBi Store</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Area Administrativa</h1>
  <nav>
    <a href="site.php">Loja</a>
    <a href="admin.php">Admin</a>
    <a href="logout.php">Sair</a>
  </nav>
</header>

<main>
  <section class="form-box">
    <h2>Cadastrar Produto</h2>
    <form action="cadastrar_produto.php" method="POST">
      <input type="text" name="nome" placeholder="Nome do produto" required>
      <textarea name="descricao" placeholder="Descricao" required></textarea>
      <input type="number" step="0.01" name="preco" placeholder="Preco" required>
      <input type="text" name="imagem" placeholder="Nome da imagem. Ex: chroma.png" required>
      <input type="submit" value="Cadastrar">
    </form>
  </section>

  <section class="tabela-box">
    <h2>Produtos Cadastrados</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preco</th>
        <th>Imagem</th>
        <th>Acoes</th>
      </tr>
      <?php while ($produto = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
          <td><?php echo $produto["id"]; ?></td>
          <td><?php echo $produto["nome"]; ?></td>
          <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>
          <td><img src="<?php echo $produto["imagem"]; ?>" alt="<?php echo $produto["nome"]; ?>"></td>
          <td>
            <a class="btn" href="editar_produto.php?id=<?php echo $produto["id"]; ?>">Alterar</a>
            <a class="btn excluir" href="excluir_produto.php?id=<?php echo $produto["id"]; ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
          </td>
        </tr>
      <?php } ?>
    </table>
  </section>
</main>

<footer>2026 LuBi Store - Area Administrativa</footer>
</body>
</html>
