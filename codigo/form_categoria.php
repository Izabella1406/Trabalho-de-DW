<?php
if (isset($_GET['idcategoria'])) {
    $id_categoria = $_GET['idcategoria'];

    require_once "conexao.php";
    $sql = "SELECT * FROM categoria WHERE idcategoria = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $id_categoria);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);

    $linha = mysqli_fetch_array($resultado);
    $genero = $linha['genero'];
} else {
    $id_categoria = 0;
    $genero = '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Categoria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php require_once "cabecalho.php"; ?>
    <h1> Cadastro de Categoria</h1>

    <form action="salvar_categoria.php?idcategoria=<?php echo $id_categoria; ?>" method="POST">
        Gênero: <br>
        <input type="checkbox" name="genero" value="Romance">
        <label>Romance</label> <br><br>

        <input type="checkbox" name="genero" value="Ficção">
        <label>Ficção</label> <br><br>

        <input type="checkbox" name="genero" value="Fantasia">
        <label>Fantasia</label> <br><br>

        <input type="checkbox" name="genero" value="Terror">
        <label>Terror</label> <br><br>

        <input type="checkbox" name="genero" value="Drama ">
        <label>Drama</label> <br><br>

        <input type="checkbox" name="genero" value="Suspense">
        <label>Suspense</label> <br><br>

        <input type="submit" value="Cadastrar">
    </form>
</body>

</html>