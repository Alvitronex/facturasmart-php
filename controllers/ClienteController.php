<?php

class ClienteController
{
    public static function rutas($uri, $method)
    {
        if ($method === 'GET' && $uri === '') {
            self::listar();
        } elseif ($method === 'POST' && $uri === 'guardar') {
            self::guardar();
        } elseif ($method === 'POST' && preg_match('#^actualizar/(\d+)$#', $uri, $id)) {
            self::actualizar($id[1]);
        } elseif ($method === 'POST' && preg_match('#^eliminar/(\d+)$#', $uri, $id)) {
            self::eliminar($id[1]);
        }
    }

    private static function listar()
    {
        $clientes         = listarClientes();
        $catalogos        = cargarCatalogos();
        $municipiosPorDep = self::agruparMunicipios($catalogos['municipios']);
        require 'views/clientes/index.php';
    }

    private static function guardar()
    {
        insertarCliente($_POST);
        header('Location: /?msg=creado exitoso');
        exit;
    }

    private static function actualizar($id)
    {
        actualizarCliente($id, $_POST);
        header('Location: /?msg=actualizado exitoso');
        exit;
    }

    private static function eliminar($id)
    {
        eliminarCliente($id);
        header('Location: /?msg=eliminado exitoso');
        exit;
    }

    private static function agruparMunicipios($municipios)
    {
        $agrupados = [];
        foreach ($municipios as $municipio) {
            $agrupados[(int)$municipio['id_departamento']][] = $municipio;
        }
        return $agrupados;
    }
}
