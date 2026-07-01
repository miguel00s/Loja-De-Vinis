<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro - LuBi Store</title>
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background: #222;
    }

    #principal {
      width: 350px;
      padding: 30px;
      background: linear-gradient(to right, rgb(81,178,248), rgb(81,81,248));
      border-radius: 30px;
      color: white;
      box-sizing: border-box;
    }

    h1 { text-align: center; }
    .caixa { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; font-size: 12px; }

    input, select {
      width: 100%;
      height: 35px;
      border: none;
      border-radius: 20px;
      padding: 0 10px;
      box-sizing: border-box;
    }

    #cadastrar, #voltar {
      margin-top: 10px;
      cursor: pointer;
      color: white;
      background: linear-gradient(to right, rgb(105,209,247), rgb(81,140,248));
      font-weight: bold;
    }

    #cadastrar:hover, #voltar:hover { background: rgb(50,136,206); }
  </style>
</head>
<body>
<div id="principal">
  <h1>Criar Conta</h1>
  <form action="inserir.php" method="POST">
    <div class="caixa">
      <label>Nome</label>
      <input type="text" name="nome" required>
    </div>

    <div class="caixa">
      <label>E-mail</label>
      <input type="email" name="email" required>
    </div>

    <div class="caixa">
      <label>Senha</label>
      <input type="password" name="senha" required>
    </div>

    <input type="submit" value="Cadastrar" id="cadastrar">
    <input type="button" value="Voltar para Login" id="voltar" onclick="window.location.href='login.php'">
  </form>
</div>
</body>
</html>
