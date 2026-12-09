<?php
$host = "127.0.0.1";
$puerto = 3306;
$usuario = "root";
$password = "2015";
$base_datos = "sombreria_polmar";

$conexion = new mysqli($host, $usuario, $password, $base_datos, $puerto);

if ($conexion->connect_error) {
    die("Error en la conexión a la base de datos: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>