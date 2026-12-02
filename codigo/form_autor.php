<?php
if (isset($_GET['idautor'])) {
    $id_autor = $_GET['idautor'];

    require_once "conexao.php";
    $sql = "SELECT * FROM autor WHERE idautor = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $id_autor);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);

    $linha = mysqli_fetch_array($resultado);

    $nome_autor = $linha['nome_autor'];
    $data_nascimento = $linha['data_nascimento'];
} else {
    $id_autor = 0;
    $nome_autor = '';
    $data_nascimento = '';
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Autor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php require_once "cabecalho.php"; ?>


    <h1> Cadastro de Autor</h1>
    <form action="salvar_autor.php?idautor=<?php echo $id_autor; ?>" method="POST">

        Nome do Autor: <br>
        <input type="text" name="nome_autor" value="<?php echo $nome_autor; ?>"> <br><br>

        Data de Nascimento: <br>
        <input type="date" name="data_nascimento" value="<?php echo $data_nascimento; ?>">
        <br><br>
        <input type="submit" value="Cadastrar">
    </form>


</body>

</html>