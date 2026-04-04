<?php
$servidor   = 'localhost';
$usuario    = 'root';
$contrasena = 'mario';
$bd         = 'facturasmart';

$conexion = new mysqli($servidor, $usuario, $contrasena, $bd);
$conexion->set_charset('utf8mb4');

if ($conexion->connect_error) {
    die('Fallo en la conexión: ' . $conexion->connect_error);
}
