<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id_autor = $_GET['idautor'];
$nome_autor = $_POST['nome_autor'];
$data_nascimento = $_POST['data_nascimento'];

$sql = "INSERT INTO autor (nome_autor, data_nascimento) VALUES (?, ?)";

if ($id_autor == 0) {
    $sql = "INSERT INTO autor (nome_autor, data_nascimento) VALUES (?, ?)";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "ss", $nome_autor, $data_nascimento);
} else {
    $sql = "UPDATE autor SET nome_autor = ?, data_nascimento = ? WHERE idautor = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "ssi", $nome_autor, $data_nascimento, $id_autor);
}

mysqli_stmt_execute($comando);
echo "Edição realizada! ";
header("Location: home.php");
