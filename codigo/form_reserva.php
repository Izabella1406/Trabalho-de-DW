<?php
if (isset($_GET['idreserva'])) {
    $id_reserva = $_GET['idreserva'];

    require_once "conexao.php";
    $sql = "SELECT * FROM reserva WHERE idreserva = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $id_reserva);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);

    $linha = mysqli_fetch_array($resultado);
    $data_reserva = $linha['data_reserva'];
    $id_usuario = $linha['idusuario'];
    $id_livro = $linha['idlivro'];
} else {
    $id_reserva = 0;
    $data_reserva = '';
    $id_usuario = '';
    $id_livro = '';
}
?>


<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Reserva</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <?php require_once "cabecalho.php"; ?>
    <h1> Cadastro de Reserva</h1>

    <form action="salvar_reserva.php?idreserva=<?php echo $id_reserva; ?>" method="POST">

        <input type="hidden" name="idusuario" value="<?php echo $id_usuario; ?>">

        Data de Reserva:
        <input type="date" name="data_reserva" value="<?php echo $data_reserva; ?>"> <br><br>

        Id do Usuário:
        <select name="idusuario">
            <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM usuario";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $usuario = mysqli_stmt_get_result($comando);

            while ($usuarios = mysqli_fetch_array($usuario)) {
                $usuario_id = $usuarios['idusuario'];
                $usuario_nome = $usuarios['nome'];
                $usuario_email = $usuarios['email'];
                $usuario_telefone = $usuarios['telefone'];
                $usuario_senha = $usuarios['senha'];
                $usuario_foto = $usuarios['foto'];

                echo "<option value='$usuario_id'>$usuario_nome</option>";
            }

            ?>
        </select>
        <br><br>

        Id do Livro:
        <select name="idlivro">
            <?php
            require_once "conexao.php";

            $sql = "SELECT * FROM livro";

            $comando = mysqli_prepare($conexao, $sql);
            mysqli_stmt_execute($comando);
            $livro = mysqli_stmt_get_result($comando);

            while ($livros = mysqli_fetch_array($livro)) {
                $livro_id = $livros['idlivro'];
                $livro_titulo = $livros['titulo'];
                echo "<option value='$livro_id'>$livro_titulo</option>";
            }



            ?>
        </select>
        <br><br>

        <input type="submit" value="Cadastrar Reserva">
</body>

</html>