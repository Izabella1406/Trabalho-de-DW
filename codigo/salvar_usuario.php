<?php
require_once "conexao.php";

$nome = $_GET['nome'];
$email = $_GET['email'];
$telefone = $_GET['telefone'];
$senha = $_GET['senha'];

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_usuario/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO usuario (nome, email, telefone, senha, foto) VALUES (?, ?, ?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "sssss", $nome, $email, $telefone, $senha);
mysqli_stmt_execute($comando);
header("Location: index.php");
