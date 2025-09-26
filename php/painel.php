<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location:../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
    <link rel="stylesheet" href="../css/painel.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="#">Site</a></li>
            <li><a href="#">Listar os agendamentos</a></li>
            <li><a href="#">Cadastrar novos serviços</a></li>
        </ul>
       <form action="../conexao/logout.php" method="post">
              <button type="submit">Sair</button>
        </form>
    </nav>
</body>
</html>
