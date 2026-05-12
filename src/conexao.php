<?php
$host = "localhost";
$usuario = "root";
$senha = "1234";
$banco = "banco_praticando";

$conexao = mysqli_connect($host, $usuario,$senha, $banco);

if (!$conexao) {
    die("Erro na Conexão: " . mysqli_connect_error());
}