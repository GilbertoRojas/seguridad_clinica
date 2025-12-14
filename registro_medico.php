<?php
require 'conexion.php';

// CLAVES
$key = "MI_CLAVE_DE_32_BYTES_______12345678";
$iv  = "VECTOR_DE_16_BYTES";

// RSA
$privateKey = openssl_pkey_get_private(file_get_contents("claves/private.pem"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre    = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $email     = $_POST['email'];
    $cedula    = $_POST['cedula'];
    $password  = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Cifrado AES
    $email_cifrado  = openssl_encrypt($email, "AES-256-CBC", $key, 0, $iv);
    $cedula_cifrada = openssl_encrypt($cedula, "AES-256-CBC", $key, 0, $iv);

    // Firma digital
    $datos = $nombre . $apellidos . $cedula;
    openssl_sign($datos, $firma, $privateKey, OPENSSL_ALGO_SHA256);

    // Insertar
    $sql = $conn->prepare(
        "INSERT INTO medicos (nombre, apellidos, email, cedula, password, firma)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $sql->bind_param(
        "ssssss",
        $nombre,
        $apellidos,
        $email_cifrado,
        $cedula_cifrada,
        $password,
        base64_encode($firma)
    );

    if ($sql->execute()) {
        echo json_encode(['success' => 'Médico registrado con datos cifrados']);
    } else {
        echo json_encode(['error' => 'Error al registrar médico']);
    }
}
?>
