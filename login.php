<?php
session_start();
require 'conexion.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'error' => 'Campos vacíos']);
    exit;
}

$stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE email = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Error prepare']);
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Usuario no encontrado']);
    exit;
}

$user = $result->fetch_assoc();

if (password_verify($password, $user['password'])) {
    $_SESSION['usuario_id'] = $user['id'];

    // 🔹 LOGIN CORRECTO
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Contraseña incorrecta']);
}
