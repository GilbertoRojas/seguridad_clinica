<?php
$conn = new mysqli("localhost", "root", "", "clinica");

if ($conn->connect_error) {
    die(json_encode(["error" => "Error conexión BD"]));
}
?>
