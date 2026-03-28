<?php
session_start();

$email = strtolower(trim($_POST['email'] ?? ''));
$senha = trim($_POST['senha'] ?? '');

if ($email === "garagem62go@gmail.com" && $senha === "#Gama1992") {
    $_SESSION['admin'] = $email;
    header("Location: painel_admin.php");
    exit();
} else {
    echo "Login inválido.";
}

$conn = new mysqli(
  "sql306.infinityfree.com",
  "if0_41457521",
  "SUA_SENHA_AQUI",
  "if0_41457521_lavajato"
);
?>