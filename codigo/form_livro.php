<?php
if (isset($_GET['idlivro'])) {
    $id_livro = $_GET['idlivro'];

    require_once "conexao.php";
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
    $id_usuario = 0;
    $titulo = '';
    $ano_publicacao = '';
    $id_autor = '';
    $id_categoria = '';
    $foto = '';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Livros</title>
</head>

<body>
    <h1> Cadastro de Livro</h1>

    <form action="salvar_livro.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="idlivro" value="<?php echo $id_livro; ?>">

        Titulo: <br>
        <input type="text" name="titulo" value="<?php echo $titulo; ?>"> <br><br>

        Ano de Publicação: <br>
        <input type="date" name="ano_publicacao" value="<?php echo $ano_publicacao; ?>"> <br><br>

        Id Autor: <br>
        <select name="idautor">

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
        <select name="idcategoria">

            <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM categoria";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $categoria = mysqli_stmt_get_result($comando);

            while ($categorias = mysqli_fetch_array($categoria)) {
                $categorias_id = $categorias['idcategoria'];
                $categorias_genero = $categorias['genero'];

                echo "<option value='$categorias_id'> $categorias_genero</option>";
            }

            ?>
        </select>
        <br><br>
        Foto: <br>
        <input type="file" name="foto"> <br><br>


        <input type="submit" value="Cadastrar">

</body>

</html>