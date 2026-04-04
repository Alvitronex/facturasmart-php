<?php
require_once 'config/conexion.php';
require_once 'models/ClienteModel.php';
require_once 'controllers/ClienteController.php';

$uri    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$method = $_SERVER['REQUEST_METHOD'];

ClienteController::rutas($uri, $method);
