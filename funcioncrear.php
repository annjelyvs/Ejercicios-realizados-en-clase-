<?php
// Definición de función
function saludar($nombre = "Mundo") { // Parámetro con valor por defecto
    return "¡Hola, " . $nombre . "!"; // return devuelve un valor y termina la función
}

// Llamado
echo saludar("SENA");      // ¡Hola, SENA!
echo saludar();            // ¡Hola, Mundo!
?>