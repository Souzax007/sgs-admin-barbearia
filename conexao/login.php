<?php
session_start();
require_once "conn.php"; // conexão MySQLi

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if (!empty($email) && !empty($senha)) {
        $stmt = $conn->prepare("SELECT id, email, senha FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verifica se a senha está em hash ou em texto
            if (password_verify($senha, $user['senha']) || $senha === $user['senha']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                header("Location: ../php/painel.php");
                exit;
            } else {
                $_SESSION['erro'] = "Senha incorreta.";
            }
        } else {
            $_SESSION['erro'] = "Usuário não encontrado.";
        }

        $stmt->close();
    } else {
        $_SESSION['erro'] = "Preencha todos os campos.";
    }

    header("Location: ../index.php");
    exit;
}
