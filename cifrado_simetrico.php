<?php
// Información sensible simulada (diagnóstico clínico)
$texto_original = "Diagnóstico: Diabetes tipo 2. Tratamiento: Metformina 850mg.";
$clave = openssl_random_pseudo_bytes(32); // 256 bits
$iv = openssl_random_pseudo_bytes(16);   // 128 bits

// Cifrar
$texto_cifrado = openssl_encrypt($texto_original, "AES-256-CBC", $clave, 0, $iv);

// Descifrar
$texto_descifrado = openssl_decrypt($texto_cifrado, "AES-256-CBC", $clave, 0, $iv);

echo "<h3>Cifrado Simétrico (AES-256-CBC)</h3>";
echo "<p><strong>Texto Original:</strong> $texto_original</p>";
echo "<p><strong>Texto Cifrado:</strong> $texto_cifrado</p>";
echo "<p><strong>Texto Descifrado:</strong> $texto_descifrado</p>";

echo "<p><strong>Clave (base64):</strong> " . base64_encode($clave) . "</p>";
echo "<strong>IV (base64):</strong> " . base64_encode($iv);
?>
