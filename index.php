<?php
session_start();

// Token CSRF simple
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

// Leer la URL limpia
$uri    = strtok($_SERVER['REQUEST_URI'], '?');
$base   = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$uri    = '/' . ltrim(substr($uri, strlen($base)), '/');
$method = $_SERVER['REQUEST_METHOD'];

// ── Rutas ──────────────────────────────────────────────────────────
require_once 'controllers/ClienteController.php';

$ctrl = new ClienteController();

if ($uri === '/' && $method === 'GET') {
    $ctrl->index();
} elseif ($uri === '/crear' && $method === 'GET') {
    $ctrl->crear();
} elseif ($uri === '/guardar' && $method === 'POST') {
    $ctrl->guardar();
} elseif (preg_match('#^/editar/(\d+)$#', $uri, $m) && $method === 'GET') {
    $ctrl->editar($m[1]);
} elseif (preg_match('#^/actualizar/(\d+)$#', $uri, $m) && $method === 'POST') {
    $ctrl->actualizar($m[1]);
} elseif (preg_match('#^/eliminar/(\d+)$#', $uri, $m) && $method === 'POST') {
    $ctrl->eliminar($m[1]);
} elseif (preg_match('#^/api/municipios/(\d+)$#', $uri, $m) && $method === 'GET') {
    $ctrl->municipios($m[1]);
} else {
    http_response_code(404);
    echo "<h2>404 - Página no encontrada</h2><a href='/'>Volver</a>";
}
