<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id_categoria = $_GET['idcategoria'];
$genero = $_POST['genero'];


if ($id_categoria == 0) {
    $sql = "INSERT INTO categoria (genero) VALUES (?)";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "s", $genero);
} else {
    $sql = "UPDATE categoria SET genero = ? WHERE idcategoria = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "si", $genero, $id_categoria);
}

mysqli_stmt_execute($comando);
header("Location: home.php");
echo "Operação realizada!";
