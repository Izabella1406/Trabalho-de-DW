
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Autores</title>
</head>
<body>

<h2>Lista de Autores</h2>

<table border="1">
    <tr>
        <td>ID do Autor</td>
        <td>Nome</td>
        <td>Editar</td>
    </tr>

<?php
    require_once "conexao.php";

    $sql = "SELECT idautor, nome_autor FROM autor;";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_execute($comando);
    $resultados = mysqli_stmt_get_result($comando);

    while ($linha = mysqli_fetch_array($resultados)) {

        $id_autor = $linha['idautor'];
        $nome_autor = $linha['nome_autor'];

        echo "<tr>";
        echo "<td>$id_autor</td>";
        echo "<td>$nome_autor</td>";
        echo "<td><a href='form_autor.php?idautor=$id_autor'>Editar</a></td>";
        echo "</tr>";
    }
?>

</table>

</body>
</html>
