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
    <h2>Lista de Usuários</h2>
    <table>
        <tr>
            <td>ID do Usuário</td>
            <td>Nome</td>
            <td>E-mail</td>
            <td>Telefone</td>
            <td>Foto</td>
            <td>Editar</td>
        </tr>

        <?php
        require_once "conexao.php";
        $sql = "SELECT idusuario, nome, email, telefone, senha,foto
    FROM usuario;";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_execute($comando);
        $resultados = mysqli_stmt_get_result($comando);

        while ($linha = mysqli_fetch_array($resultados)) {

            $idusuario = $linha['idusuario'];
            $nome = $linha['nome'];
            $email = $linha['email'];
            $telefone = $linha['telefone'];
            $foto = $linha['foto'];

            echo "<tr>";
            echo "<td>$idusuario</td>";
            echo "<td>$nome</td>";
            echo "<td>$email</td>";
            echo "<td>$telefone</td>";
            echo "<td><img src='imagem_usuario/$foto' width='50'></td>";
            echo "<td><a href='form_usuario.php?idusuario=$idusuario'>Editar</a></td>";
            echo "</tr>";
        }
        ?>
    </table>


</body>

</html>