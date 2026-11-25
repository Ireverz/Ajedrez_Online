
<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "ajedrez_online";

$conexion = new mysqli(
    $servidor,
    $usuario,
    $password,
    $base_datos
);

if ($conexion->connect_error) {
    die("Error al conectar con MySQL: " .
        $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

?>
