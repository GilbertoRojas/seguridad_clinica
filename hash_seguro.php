<?php
$contraseña = "UsuarioClinico2025!"; // ejemplo

// Hash seguro recomendado para contraseñas
$hash_bcrypt = password_hash($contraseña, PASSWORD_BCRYPT);

// Hash de integridad (por ejemplo para comparar archivos)
$hash_sha256 = hash("sha256", "Historial Médico de Prueba");

echo "<h3>Hashes Seguros</h3>";
echo "<p><strong>Contraseña original:</strong> $contraseña</p>";
echo "<p><strong>Hash BCRYPT (para almacenar contraseñas):</strong> $hash_bcrypt</p>";
echo "<p><strong>Hash SHA-256 (integridad de datos):</strong> $hash_sha256</p>";

// Verificación
if (password_verify($contraseña, $hash_bcrypt)) {
    echo "<p style='color:green;'><strong>La contraseña es válida.</strong></p>";
} else {
    echo "<p style='color:red;'>Contraseña incorrecta.</p>";
}
?>
