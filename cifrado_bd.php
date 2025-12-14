<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    die("Acceso denegado");
}

require "conexion.php";
require "aes.php";

// Clave AES fija para el demo.
// En producción DEBE ir en .env, TPM o vault.
$key = "CLAVE_SECRETA_DEMO_32BYTES_1234567890AB";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $diagnostico = $_POST['diagnostico'];

    $cifrado = aes_encrypt($diagnostico, $key);
    $ciphertext = $cifrado['ciphertext'];
    $iv = $cifrado['iv'];

    $sql = $conexion->prepare("INSERT INTO pacientes(nombre, diagnostico, iv) VALUES (?, ?, ?)");
    $sql->bind_param("sss", $nombre, $ciphertext, $iv);
    $sql->execute();

    echo "Paciente registrado con diagnóstico cifrado.<br><br>";
}

$result = $conexion->query("SELECT id, nombre, diagnostico, iv FROM pacientes");

echo "<h2>Pacientes Registrados</h2>";

while ($row = $result->fetch_assoc()) {
    $texto = openssl_decrypt($row['diagnostico'], "AES-256-CBC", $key, 0, $row['iv']);

    echo "<b>Paciente:</b> {$row['nombre']}<br>";
    echo "<b>Diagnóstico descifrado:</b> $texto<br><br>";
}
?>

<form method="POST">
    <h3>Registrar Paciente</h3>
    Nombre: <input type="text" name="nombre"><br><br>
    Diagnóstico: <textarea name="diagnostico"></textarea><br><br>
    <button type="submit">Guardar</button>
</form>
