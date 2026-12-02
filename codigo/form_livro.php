<?php
if (isset($_GET['idlivro'])) {
    require_once "conexao.php";

    $id_livro = $_GET['idlivro'];

    $sql = "SELECT * FROM livro WHERE idlivro = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $id_livro);
    mysqli_stmt_execute($comando);

    $resultado = mysqli_stmt_get_result($comando);

    $linha = mysqli_fetch_array($resultado);

    $titulo = $linha['titulo'];
    $ano_publicacao = $linha['ano_publicacao'];
    $id_autor = $linha['idautor'];
    $id_categoria = $linha['idcategoria'];
    $foto = $linha['foto'];
} else {
    $id_livro = 0;
    $titulo = '';
    $ano_publicacao = '';
    $id_autor = '';
    $id_categoria = '';
    $foto = '';
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Livros</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>

<body>
    <?php require_once "cabecalho.php"; ?>

    <h1>Cadastro de Livro</h1>

    <form action="salvar_livro.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="idlivro" value="<?php echo $id_livro; ?>">

        Titulo: <br>
        <input type="text" name="titulo" value="<?php echo $titulo; ?>" required>
        <br><br>

        Ano de Publicação: <br>
        <input type="date" name="ano_publicacao" value="<?php echo $ano_publicacao; ?>" required>
        <br><br>

        Id Autor: <br>
        <select name="idautor" required>

            <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM autor";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);

            $autor = mysqli_stmt_get_result($comando);

            while ($autores = mysqli_fetch_array($autor)) {
                $autores_id = $autores['idautor'];
                $autores_nome = $autores['nome_autor'];

                echo "<option value='$autores_id'>$autores_nome</option>";
            }
            ?>

        </select>

        <br><br>

        Id Categoria: <br>
        <select name="idcategoria" required>

            <?php
            $sql = "SELECT * FROM categoria";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);

            $categoria = mysqli_stmt_get_result($comando);

            while ($categorias = mysqli_fetch_array($categoria)) {
                $categorias_id = $categorias['idcategoria'];
                $categorias_genero = $categorias['genero'];

                echo "<option value='$categorias_id'>$categorias_genero</option>";
            }
            ?>

        </select>

        <br><br>

        Foto: <br>
        <input type="file" name="foto" accept="image/*">
        <br><br>

        <input type="submit" value="Cadastrar">

    </form>

</body>

</html>