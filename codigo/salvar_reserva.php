<?php
require_once "conexao.php";

require_once "verificar_sessao.php";

$id_reserva = $_GET['idreserva'];
$data_reserva = $_POST['data_reserva'];
$id_usuario = $_POST['idusuario'];
$id_livro = $_POST['idlivro'];

if($id_reserva == 0){
    $sql = "INSERT INTO reserva (data_reserva, idusuario, idlivro) VALUES (?,?,?)";
    $comando = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($comando, "sii", $data_reserva, $id_usuario, $id_livro);
    }



 else{
    $sql = "UPDATE reserva SET data_reserva = ?, idusuario = ?, idlivro = ? WHERE idreserva = ?";

    $comando = mysqli_prepare($conexao,$sql);
    mysqli_stmt_bind_param($comando, "siii", $data_reserva, $id_usuario, $id_livro,$id_reserva);
 }   
mysqli_stmt_execute($comando);
header("Location: home.php");
echo "Reserva realizada";

?>