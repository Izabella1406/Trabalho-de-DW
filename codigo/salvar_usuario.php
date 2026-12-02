<?php
require_once "verificar_sessao.php";
require_once "conexao.php";

$id_usuario = $_POST['idusuario'];

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$senha = $_POST['senha'];

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_usuario/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

if ($id_usuario == 0) {

    $sql = "INSERT INTO usuario (nome, email, telefone, senha, foto) VALUES (?, ?, ?, ?, ?)";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "sssss", $nome, $email, $telefone, $senha_nova, $novo_nome);
    mysqli_stmt_execute($comando);
} else {

    $sql = "UPDATE usuario SET nome = ?, email = ?, telefone = ?,senha = ?, foto = ? WHERE idusuario = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "sssssi", $nome, $email, $telefone, $senha_nova, $novo_nome, $id_usuario);
    mysqli_stmt_execute($comando);
}

header("Location: home.php");
?>
