<?php

function aes_encrypt($plaintext, $key) {
    $iv = openssl_random_pseudo_bytes(16);
    $ciphertext = openssl_encrypt($plaintext, "AES-256-CBC", $key, 0, $iv);
    return ["ciphertext" => $ciphertext, "iv" => $iv];
}

function aes_decrypt($ciphertext, $iv, $key) {
    return openssl_decrypt($ciphertext, "AES-256-CBC", $key, 0, $iv);
}
?>
