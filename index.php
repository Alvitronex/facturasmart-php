<?php
require_once 'config/conexion.php';
require_once 'models/ClienteModel.php';

$uri    = strtok($_SERVER['REQUEST_URI'], '?');
$base   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$uri    = '/' . ltrim(substr($uri, strlen($base)), '/');
$method = $_SERVER['REQUEST_METHOD'];

// Ver listado
if ($uri === '/' && $method === 'GET') {
    $clientes  = listarClientes();
    $catalogos = cargarCatalogos();

    // Agrupar municipios por departamento para el select en cascada
    $municipiosPorDep = [];
    foreach ($catalogos['municipios'] as $m) {
        $municipiosPorDep[(int)$m['id_departamento']][] = $m;
    }

    require 'views/clientes/index.php';

// Guardar nuevo cliente
} elseif ($uri === '/guardar' && $method === 'POST') {
    insertarCliente($_POST);
    header('Location: /?msg=creado');
    exit;

// Actualizar cliente
} elseif (preg_match('#^/actualizar/(\d+)$#', $uri, $m) && $method === 'POST') {
    actualizarCliente($m[1], $_POST);
    header('Location: /?msg=actualizado');
    exit;

// Eliminar cliente
} elseif (preg_match('#^/eliminar/(\d+)$#', $uri, $m) && $method === 'POST') {
    eliminarCliente($m[1]);
    header('Location: /?msg=eliminado');
    exit;

} else {
    http_response_code(404);
    echo "<h2>404 - Página no encontrada</h2><a href='/'>Volver</a>";
}
