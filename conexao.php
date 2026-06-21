<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "consultorio_db";

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro ao conectar: " . mysqli_connect_error());
}
?>