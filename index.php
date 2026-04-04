<?php
require_once 'config/conexion.php';
require_once 'models/ClienteModel.php';

// $uri ruta de la peticion
// $method tipo de peticion a realizar sea GET o POST
$uri    = trim(string: parse_url(url: $_SERVER['REQUEST_URI'], component: PHP_URL_PATH), characters: '/');
$method = $_SERVER['REQUEST_METHOD'];

// Listar clientes y cargar catalogos de departamentos y municipios 
if ($method === 'GET' && $uri === '') {
    $clientes  = listarClientes();
    $catalogos = cargarCatalogos();
    $municipiosPorDep = [];
    foreach ($catalogos['municipios'] as $municipio) {
        $municipiosPorDep[(int)$municipio['id_departamento']][] = $municipio;
    }
    // Cargar vista de clientes
    require 'views/clientes/index.php';
} elseif ($method === 'POST' && $uri === 'guardar') { // metodo que requiere en peticion post a guardar  cliente
    insertarCliente($_POST); // insertar cliente en la base de datos
    header('Location: /?msg=creado exitoso'); // redireccionar a la pagina principal con mensaje de exito
    exit;
} elseif ($method === 'POST' && preg_match('#^actualizar/(\d+)$#', $uri, $municipio)) { // metodo que requiere en peticion post a actualizar cliente
    actualizarCliente($municipio[1], $_POST); // actualizar cliente en la base de datos
    header('Location: /?msg=actualizado exitoso'); // redireccionar a la pagina principal con mensaje de exito
    exit;
} elseif ($method === 'POST' && preg_match('#^eliminar/(\d+)$#', $uri, $municipio)) { // metodo que requiere en peticion post a eliminar cliente
    eliminarCliente($municipio[1]); // eliminar cliente en la base de datos
    header('Location: /?msg=eliminado exitoso'); // redireccionar a la pagina principal con mensaje de exito
    exit;
}
