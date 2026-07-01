<?php
session_start();
include "conecta.php";

if (!isset($_SESSION["id"])) {
  header("Location: login.php");
  exit;
}

$sql = "SELECT * FROM produtos ORDER BY id DESC";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>LuBi Store</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>LuBi Store</h1>
  <nav>
    <a href="site.php">Loja</a>
    <?php if ($_SESSION["tipo"] == "administrador") { ?>
      <a href="admin.php">Admin</a>
    <?php } ?>
    <a href="logout.php">Sair</a>
  </nav>
  <div>Ola, <?php echo $_SESSION["nome"]; ?></div>
</header>

<main>
  <section class="banner">
    <h2>Super ofertas da semana</h2>
    <p>Albuns fisicos, edicoes especiais e produtos para colecionadores.</p>
  </section>

  <section class="categories">
    <strong>Categorias:</strong>
    <p>Rap | R&B | Pop | Trap</p>
  </section>

  <section class="grid">
    <?php while ($produto = mysqli_fetch_assoc($resultado)) { ?>
      <div class="card-produto">
        <img src="<?php echo $produto["imagem"]; ?>" alt="<?php echo $produto["nome"]; ?>">
        <h3><?php echo $produto["nome"]; ?></h3>
        <p><?php echo $produto["descricao"]; ?></p>
        <p class="preco">R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></p>
        <form action="comprar.php" method="POST">
          <input type="hidden" name="id_produto" value="<?php echo $produto["id"]; ?>">
          <button type="submit">Comprar</button>
        </form>
      </div>
    <?php } ?>
  </section>
</main>

<footer>2026 LuBi Store - Todos os direitos reservados</footer>
</body>
</html>
