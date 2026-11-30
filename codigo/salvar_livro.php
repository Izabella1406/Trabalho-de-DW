<?php
require_once "conexao.php";

$titulo = $_POST['titulo'];
$ano_publicacao = $_POST['ano_publicacao'];
$id_autor = $_POST['idautor'];
$id_categoria = $_POST['idcategoria'];

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_livro/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO livro (titulo, ano_publicacao, idautor, idcategoria, foto) VALUES (?,?,?,?,?)";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ssiis", $titulo, $ano_publicacao, $id_autor, $id_categoria, $novo_nome);
mysqli_stmt_execute($comando);

header("Location: home.php");
