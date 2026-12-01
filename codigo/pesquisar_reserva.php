<?php
if (isset($_GET['valor'])) {
    $valor = $_GET['valor'];
} else {
    $valor = "";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuários</title>
    <style>
        div {
            border-style: solid;
            margin-top: 5px;
            margin-bottom: 5px;
            width: 240px;
        }
    </style>
</head>

<body>
    <h2>Pesquisa de Reseva</h2>

    <form action="pesquisar_reserva.php">
        Nome: <br>
        <input type="text" name="valor" value="<?php echo $valor; ?>">
        <br><br>
        <input type="submit" value="Pesquisar">

        <br><br>
        <a href="home.php">Voltar...</a>
    </form>

    <?php
    if (isset($_GET['valor'])) {
        if ($_GET['valor'] != "") {
            $valor = $_GET['valor'];
            $nome = "%" . $_GET['valor'] . "%";
            
            require_once "conexao.php";

            $sql = "SELECT reserva.*, usuario.nome FROM reserva INNER JOIN usuario ON reserva.idusuario = usuario.idusuario
            WHERE usuario.nome LIKE ?";
            $comando = mysqli_prepare($conexao, $sql);

            mysqli_stmt_bind_param($comando, "s", $nome);

            mysqli_stmt_execute($comando);
            $reservas = mysqli_stmt_get_result($comando);

            while ($reserva = mysqli_fetch_array($reservas)) {
    ?>
                <div>
                    <p>Nome: <?php echo $reserva['nome']; ?></p>

                </div>
            <?php
            }
        } else {
            ?>
            <p>Digite algo para pesquisar</p>
        <?php
        }
    } else {
        $valor = "";
        ?>
        <p>Digite algo para pesquisar</p>
    <?php
    }
    ?>
</body>

</html>