<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php require_once "cabecalho.php"; ?>
    <h1> Bem Vindo ao Sistema de Biblioteca</h1>
    <h2> Faça o login para acessar o sistema</h2>

    <form action="verificar_login.php" method="post">
        E-mail: <br>
        <input type="text" name="email"> <br><br>
        Senha: <br>
        <input type="text" name="senha"> <br><br>

        <input type="submit" value="Logar">

        <a href="form_usuario.php">Não tem conta? Crie agora!</a>
    </form>


</body>

</html>