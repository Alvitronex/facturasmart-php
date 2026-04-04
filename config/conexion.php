<?php
$servidor   = 'localhost';
$usuario    = 'root';
$pssw       = 'mario';
$bd         = 'facturasmart';

$conexion = new mysqli($servidor, $usuario, $pssw, $bd);
$conexion->set_charset('utf8mb4');

if ($conexion->connect_error) {
    die('Fallo en la conexión: ' . $conexion->connect_error);
}
