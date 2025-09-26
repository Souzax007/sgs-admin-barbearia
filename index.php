<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <div class="container-login">
      <div class="img-logo">
        <img src="img/logo2.png" alt="Logo">
        <h3>Bem-vindo(a)</h3>
      </div>
      <div class="formulario-login">

        <form method="post" action="conexao/login.php">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Digite seu email" required>

          <label for="senha">Senha</label>
          <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

          <div class="btn-div-login">
            <button class="btn-login" type="submit">Login</button>
          </div>

          <!-- Mensagem de erro -->
          <?php if (isset($_SESSION['erro'])): ?>
            <p style="color: red; text-align: center; margin-top:15px;">
              <?= $_SESSION['erro']; ?>
            </p>
            <?php unset($_SESSION['erro']); ?>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
