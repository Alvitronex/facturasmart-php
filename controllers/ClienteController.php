<?php
require_once 'models/ClienteModel.php';

class ClienteController
{

    // GET / — Listado
    // GET / — Listado + formulario embebido
    public function index()
    {
        $clientes  = listarClientes();
        $catalogos = $this->_catalogos();
        require 'views/clientes/index.php';
    }


    // GET /crear — Formulario nuevo
    public function crear()
    {
        $catalogos = $this->_catalogos();
        $cliente   = null;
        require 'views/clientes/crear.php';
    }

    // POST /guardar
    public function guardar()
    {
        $this->_csrf();
        $data = $this->_post();

        if (insertarCliente($data)) {
            header('Location: /?msg=creado');
        } else {
            header('Location: /crear?error=1');
        }
        exit;
    }

    // GET /editar/{id}
    public function editar($id)
    {
        $cliente   = obtenerCliente($id);
        $catalogos = $this->_catalogos();

        if (!$cliente) {
            header('Location: /?error=not_found');
            exit;
        }
        require 'views/clientes/index.php';
    }

    // POST /actualizar/{id}
    public function actualizar($id)
    {
        $this->_csrf();
        $data = $this->_post();

        if (actualizarCliente($id, $data)) {
            header('Location: /?msg=actualizado');
        } else {
            header("Location: /editar/$id?error=1");
        }
        exit;
    }

    // POST /eliminar/{id}
    public function eliminar($id)
    {
        $this->_csrf();
        eliminarCliente($id);
        header('Location: /?msg=eliminado');
        exit;
    }

    // GET /api/municipios/{id} — JSON para AJAX
    public function municipios($idDep)
    {
        header('Content-Type: application/json');
        echo json_encode(getMunicipiosPorDepartamento($idDep));
        exit;
    }

    // ── Privados ──────────────────────────────────────────────────

    private function _catalogos()
    {
        return [
            'tipos_documento'     => getTiposDocumento(),
            'departamentos'       => getDepartamentos(),
            'tipos_contribuyente' => getTiposContribuyente(),
            'actividades'         => getActividadesEconomicas(),
            'paises'              => getPaises(),
        ];
    }

    private function _post()
    {
        return [
            'tipo_cliente'              => $_POST['tipo_cliente']              ?? 1,
            'cod_tipo_documento'        => $_POST['cod_tipo_documento']        ?? '',
            'dui_nit'                   => $_POST['dui_nit']                   ?? '',
            'nrc'                       => $_POST['nrc']                       ?? '',
            'nombre'                    => $_POST['nombre']                    ?? '',
            'nombre_comercial'          => $_POST['nombre_comercial']          ?? '',
            'telefono'                  => $_POST['telefono']                  ?? '',
            'correo'                    => $_POST['correo']                    ?? '',
            'direccion'                 => $_POST['direccion']                 ?? '',
            'ciudad'                    => $_POST['ciudad']                    ?? '',
            'cod_actividad_economica'   => $_POST['cod_actividad_economica']   ?? '',
            'cod_departamento'          => $_POST['cod_departamento']          ?? '',
            'cod_municipio'             => $_POST['cod_municipio']             ?? '',
            'fk_id_tipo_contribuyente'  => $_POST['fk_id_tipo_contribuyente']  ?? '',
            'tipo_persona'              => $_POST['tipo_persona']              ?? '',
            'fk_id_pais'                => $_POST['fk_id_pais']               ?? '',
            'descripcion_adicional'     => $_POST['descripcion_adicional']     ?? '',
        ];
    }

    private function _csrf()
    {
        if (empty($_POST['_token']) || $_POST['_token'] !== ($_SESSION['token'] ?? '')) {
            http_response_code(403);
            die('Token inválido.');
        }
    }
}
