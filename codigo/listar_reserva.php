<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <?php require_once "cabecalho.php"; ?>
    <h2>Lista de Reservas</h2>

    <table>
        <tr>
            <td>ID da Reserva</td>
            <td>Data da Reserva</td>
            <td>Nome do Usuário</td>
            <td>E-mail</td>
            <td>Foto</td>
            <td>Livro</td>
            <td>Editar</td>
        </tr>

        <?php
        require_once "conexao.php";
        $sql = "SELECT reserva.idreserva, reserva.data_reserva, usuario.idusuario, usuario.nome, usuario.email, usuario.foto, livro.idlivro, livro.titulo
    FROM reserva, usuario, livro
    WHERE reserva.idusuario = usuario.idusuario AND reserva.idlivro = livro.idlivro;";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {
            $id_reserva = $linha['idreserva'];
            $data_reserva = $linha['data_reserva'];
            $idusuario = $linha['idusuario'];

            $nome = $linha['nome'];
            $email = $linha['email'];
            $foto = $linha['foto'];

            $idlivro = $linha['idlivro'];
            $titulo = $linha['titulo'];

            echo "<tr>";
            echo "<td>$id_reserva</td>";
            echo "<td>$data_reserva</td>";
            echo "<td>$nome</td>";
            echo "<td>$email</td>";
            echo "<td><img src='imagem_usuario/$foto' width='50'></td>";
            echo "<td>$titulo</td>";
            echo "<td><a href='form_reserva.php?idreserva=$id_reserva'>Editar</a></td>";

            echo "</tr>";
        }
        ?>
    </table>

</body>

</html>