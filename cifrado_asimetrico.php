<?php
$publicKey = file_get_contents("claves/public.pem");
$privateKey = file_get_contents("claves/private.pem");

// Datos médicos sensibles
$mensaje = "Resultado de laboratorio: glucosa 165 mg/dL.";

// Cifrado con clave pública
openssl_public_encrypt($mensaje, $mensaje_cifrado, $publicKey);

// Descifrado con clave privada
openssl_private_decrypt($mensaje_cifrado, $mensaje_descifrado, $privateKey);

echo "<h3>Cifrado Asimétrico (RSA)</h3>";
echo "<p><strong>Mensaje Original:</strong> $mensaje</p>";
echo "<p><strong>Cifrado (base64):</strong> " . base64_encode($mensaje_cifrado) . "</p>";
echo "<p><strong>Descifrado:</strong> $mensaje_descifrado</p>";
?>
