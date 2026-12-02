<?php
if (isset($_GET['idusuario'])) {
    $id_usuario = $_GET['idusuario'];

    require_once "conexao.php";
    $sql = "SELECT * FROM usuario WHERE idusuario = ?";

    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "i", $id_usuario);
    mysqli_stmt_execute($comando);
    $resultado = mysqli_stmt_get_result($comando);

    $linha = mysqli_fetch_array($resultado);
    $nome = $linha['nome'];
    $email = $linha['email'];
    $telefone = $linha['telefone'];
    $senha = $linha['senha'];
    $foto = $linha['foto'];
} else {
    $id_usuario = 0;
    $nome = '';
    $email = '';
    $telefone = '';
    $senha = '';
    $foto = '';
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <?php require_once "cabecalho.php"; ?>
    <h1> Cadastro de Usuário</h1>

    <form action="salvar_usuario.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="idusuario" value="<?php echo $id_usuario; ?>">

        Nome: <br>
        <input type="text" name="nome" value="<?php echo $nome; ?>"> <br><br>

        Email: <br>
        <input type="email" name="email" value="<?php echo $email; ?>"> <br><br>

        Telefone: <br>
        <input type=" text" name="telefone"> <br><br>

        Senha: <br>
        <input type="text" name="senha"> <br><br>

        Foto: <br>
        <input type="file" name="foto"> <br><br>

        <input type="submit" value="Cadastrar">





</body>

</html>