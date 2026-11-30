<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuario</title>
</head>

<body>
    <h1> Cadastro de Usuário</h1>

    <form action="salvar_usuario.php" method="POST" enctype="multipart/form-data">

        Nome: <br>
        <input type="text" name="nome"> <br><br>

        Email: <br>
        <input type="text" name="email"> <br><br>

        Telefone: <br>
        <input type=" text" name="telefone"> <br><br>

        Senha: <br>
        <input type="text" name="senha"> <br><br>

        Foto: <br>
        <input type="file" name="foto"> <br><br>

        <input type="submit" value="Cadastrar">





</body>

</html>