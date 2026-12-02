<?php
require_once "conexao.php";
require_once "verificar_sessao.php";

$id_livro = $_POST['idlivro'] ?? 0;
$titulo = $_POST['titulo'];
$ano_publicacao = $_POST['ano_publicacao'];
$id_autor = $_POST['idautor'];
$id_categoria = $_POST['idcategoria'];

$novo_nome = '';

if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {

    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

    $novo_nome = uniqid() . "." . $extensao;

    $caminho_destino = "imagem_livro/" . $novo_nome;

    move_uploaded_file($caminho_temporario, $caminho_destino);
}

if ($id_livro == 0) {

    if ($novo_nome == '') {
        die("Selecione uma foto para cadastrar o livro.");
    }

    $sql = "INSERT INTO livro (titulo, ano_publicacao, idautor, idcategoria, foto) VALUES (?,?,?,?,?)";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ssiis", $titulo, $ano_publicacao, $id_autor, $id_categoria, $novo_nome);

    mysqli_stmt_execute($comando);
} else {

    if ($novo_nome == '') {

        $sql = "UPDATE livro SET titulo = ?, ano_publicacao = ?, idautor = ?, idcategoria = ? WHERE idlivro = ?";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param($comando, "ssiii", $titulo, $ano_publicacao, $id_autor, $id_categoria, $id_livro);
    } else {

        $sql = "UPDATE livro SET titulo = ?, ano_publicacao = ?, idautor = ?, idcategoria = ?, foto = ? WHERE idlivro = ?";

        $comando = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param($comando, "ssiisi", $titulo, $ano_publicacao, $id_autor, $id_categoria, $novo_nome, $id_livro);
    }

    mysqli_stmt_execute($comando);
}

if (mysqli_stmt_error($comando)) {
    die("Erro ao salvar livro: " . mysqli_stmt_error($comando));
}

header("Location: home.php");
exit;
