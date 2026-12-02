<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Livros</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="listas.css">
</head>

<body>
    <?php require_once "cabecalho.php"; ?>
    <h2>Lista de Livros</h2>

    <table>
        <tr>
            <td>ID do Livro</td>
            <td>Título</td>
            <td>Autor</td>
            <td>Categoria</td>
            <td>Editar</td>
        </tr>

        <?php
        require_once "conexao.php";

        $sql = "SELECT livro.idlivro, livro.titulo, livro.ano_publicacao,
    autor.nome_autor,categoria.genero, livro.foto
    FROM livro, autor, categoria
    WHERE livro.idautor = autor.idautor
    AND livro.idcategoria = categoria.idcategoria;";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $idlivro = $linha['idlivro'];
            $titulo = $linha['titulo'];
            $nome_autor = $linha['nome_autor'];
            $genero_categoria = $linha['genero'];

            echo "<tr>";
            echo "<td>$idlivro</td>";
            echo "<td>$titulo</td>";
            echo "<td>$nome_autor</td>";
            echo "<td>$genero_categoria</td>";
            echo "<td><a href='form_livro.php?idlivro=$idlivro'>Editar</a></td>";
            echo "</tr>";
        }
        ?>

    </table>

</body>

</html>