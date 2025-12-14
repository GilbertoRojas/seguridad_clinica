<?php
require_once 'conexion.php';

$name  = trim($_POST['name']);
$email = trim($_POST['email']);
$pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);

// Verificar si existe
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Error prepare SELECT"]);
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Correo ya registrado"]);
    exit;
}

// Insertar
$stmt = $conn->prepare("INSERT INTO usuarios (name, email, password) VALUES (?, ?, ?)");
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Error prepare INSERT"]);
    exit;
}

$stmt->bind_param("sss", $name, $email, $pass);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Error al registrar"]);
}
