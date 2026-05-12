<?php
session_start();
require "conexao.php";

$email = trim($_POST['email'] ?? '');
$senha = trim($_POST['senha'] ?? '');

$sql = "SELECT * FROM usuario WHERE email = '$email'";
$resultado = mysqli_query($conexao, $sql);

if ($row = mysqli_fetch_assoc($resultado)) {

    if ($row['senha'] === $senha) {

        $_SESSION['user'] = $row['nome'];

        header("Location: ../public/dashboard.php");
        exit;

    } else {
        $_SESSION['erro'] = "Senha incorreta";
        header("Location: ../public/index.php");
        exit;
    }

} else {
    $_SESSION['erro'] = "Usuário não encontrado";
    header("Location: ../public/index.php");
    exit;
}