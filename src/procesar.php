<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);
    exit("Método no permitido");
}

$nombre = trim($_POST["nombre"] ?? "");
$edad = intval($_POST["edad"] ?? 0);

if ($nombre === "" || $edad <= 0) {

    http_response_code(400);
    exit("Datos inválidos");
}

$nombreSeguro = htmlspecialchars($nombre, ENT_QUOTES, "UTF-8"); 
echo "¡Hola, $nombreSeguro! Tienes $edad años.";