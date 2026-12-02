<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Categorias</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="listas.css">
</head>

<body>
    <?php require_once "cabecalho.php"; ?>

    <h2>Lista de Categorias</h2>

    <table border="1">
        <tr>
            <td>ID da Categoria</td>
            <td>Nome</td>
            <td>Editar</td>
        </tr>

        <?php
        require_once "conexao.php";

        $sql = "SELECT idcategoria, genero FROM categoria;";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $idcategoria = $linha['idcategoria'];
            $genero = $linha['genero'];

            echo "<tr>";
            echo "<td>$idcategoria</td>";
            echo "<td>$genero</td>";
            echo "<td><a href='form_categoria.php?idcategoria=$idcategoria'>Editar</a></td>";
            echo "</tr>";
        }
        ?>

    </table>

</body>

</html>