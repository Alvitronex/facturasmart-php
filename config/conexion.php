<?php
class Conexion
{
    public static function conectar()
    {
        $link = new PDO("mysql:host=localhost;dbname=facturasmart", "root", "mario");
        $link->exec("set names utf8mb4");
        return $link;
    }
}

$conexion = Conexion::conectar();

if ($conexion !== null) {
    echo "Conexión exitosa "  . "<br>";
} else {
    echo "Error de conexión";
}
