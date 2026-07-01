<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login - LuBi Store</title>
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: Arial, sans-serif;
      background: #222;
    }

    #principal {
      width: 350px;
      padding: 30px;
      background: linear-gradient(to right, rgb(81, 178, 248), rgb(81, 81, 248));
      border-radius: 30px;
      color: white;
      box-sizing: border-box;
      text-align: center;
    }

    h1 { font-size: 25px; margin-bottom: 20px; }
    .caixa { margin-bottom: 15px; text-align: left; }
    label { display: block; font-size: 12px; margin-bottom: 5px; }

    input[type="email"], input[type="password"] {
      width: 100%;
      height: 35px;
      border-radius: 20px;
      border: none;
      padding: 5px 10px;
      box-sizing: border-box;
    }

    input[type="submit"], input[type="button"] {
      width: 100%;
      height: 35px;
      border: none;
      border-radius: 20px;
      margin-top: 10px;
      cursor: pointer;
      font-weight: bold;
      color: white;
      background: linear-gradient(to right, rgb(105, 209, 247), rgb(81, 140, 248));
    }

    input[type="submit"]:hover, input[type="button"]:hover { background: rgb(50, 136, 206); }
  </style>
</head>
<body>
  <div id="principal">
    <h1>Login</h1>
    <form action="verifica.php" method="POST">
      <div class="caixa">
        <label>E-mail</label>
        <input type="email" name="email" required>
      </div>

      <div class="caixa">
        <label>Senha</label>
        <input type="password" name="senha" required>
      </div>

      <input type="submit" value="Entrar">
      <input type="button" value="Criar nova conta" onclick="window.location.href='cadastro.php'">
    </form>
  </div>
</body>
</html>
