<?php
session_start();
require "conexion.php";

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$sql = $conexion->prepare("SELECT password FROM usuarios WHERE usuario = ?");
$sql->bind_param("s", $usuario);
$sql->execute();
$sql->store_result();

if ($sql->num_rows == 1) {
    $sql->bind_result($hash_bd);
    $sql->fetch();

    if (password_verify($password, $hash_bd)) {
        $_SESSION['usuario'] = $usuario;
        header("Location: cifrado_db.php");
        exit();
    } else {
        echo "Contraseña incorrecta";
    }
} else {
    echo "Usuario no encontrado";
}
?>
