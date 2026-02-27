<?php
$nombre = trim($_POST ["NOMBRE" ?? ""]);
$edad = intval($_POST ["EDAD" ?? 0]);

if ($nombre === "" || $edad <= 0) {

    http_response_code(400);
    exit("Datos inválidos");

}

echo "RECIBIDO: " . htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") 
 . " tiene " . $edad . " años.";

 ?>