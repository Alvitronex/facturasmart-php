<?php
require_once 'config/conexion.php';

function listarClientes()
{
    global $conexion;

    $sql = "SELECT c.*,
                td.tipo_documento,
                dep.departamento,
                mun.municipio,
                tc.tipo_contribuyente,
                ae.actividad_economica,
                p.nombre_pais AS pais
            FROM venta_catalogo_cliente c
            LEFT JOIN venta_mh_tipo_documento td
                ON td.id_tipo_documento = c.cod_tipo_documento
            LEFT JOIN venta_mh_departamento dep
                ON dep.id_departamento = c.cod_departamento
            LEFT JOIN venta_mh_municipio mun
                ON mun.id_municipio = c.cod_municipio
            LEFT JOIN venta_mh_tipo_contribuyente tc
                ON tc.id_tipo_contribuyente = c.fk_id_tipo_contribuyente
            LEFT JOIN venta_mh_actividad_economica ae
                ON ae.id_actividad_economica = c.cod_actividad_economica
            LEFT JOIN venta_mh_pais p
                ON p.id_pais = c.fk_id_pais
            ORDER BY c.id_catalogo_cliente DESC";

    $resultado = $conexion->query($sql);
    return $resultado->fetch_all(MYSQLI_ASSOC);
}

function obtenerCliente($id)
{
    global $conexion;

    $id   = (int)$id;
    $sql  = "SELECT * FROM venta_catalogo_cliente WHERE id_catalogo_cliente = $id";
    $res  = $conexion->query($sql);
    return $res->fetch_assoc();
}

function insertarCliente($datos)
{
    global $conexion;

    $tipo_cliente          = (int)$datos['tipo_cliente'];
    $dui_nit               = $conexion->real_escape_string($datos['dui_nit']);
    $nrc                   = $conexion->real_escape_string($datos['nrc']);
    $nombre                = $conexion->real_escape_string($datos['nombre']);
    $nombre_comercial      = $conexion->real_escape_string($datos['nombre_comercial']);
    $telefono              = $conexion->real_escape_string($datos['telefono']);
    $correo                = $conexion->real_escape_string($datos['correo']);
    $direccion             = $conexion->real_escape_string($datos['direccion']);
    $ciudad                = $conexion->real_escape_string($datos['ciudad']);
    $descripcion_adicional = $conexion->real_escape_string($datos['descripcion_adicional']);
    $cod_tipo_documento       = $datos['cod_tipo_documento']       ? (int)$datos['cod_tipo_documento']       : 'NULL';
    $cod_actividad_economica  = $datos['cod_actividad_economica']  ? (int)$datos['cod_actividad_economica']  : 'NULL';
    $cod_departamento         = $datos['cod_departamento']         ? (int)$datos['cod_departamento']         : 'NULL';
    $cod_municipio            = $datos['cod_municipio']            ? (int)$datos['cod_municipio']            : 'NULL';
    $fk_id_tipo_contribuyente = $datos['fk_id_tipo_contribuyente'] ? (int)$datos['fk_id_tipo_contribuyente'] : 'NULL';
    $tipo_persona             = $datos['tipo_persona']             ? (int)$datos['tipo_persona']             : 'NULL';
    $fk_id_pais               = $datos['fk_id_pais']              ? (int)$datos['fk_id_pais']               : 'NULL';

    $sql = "INSERT INTO venta_catalogo_cliente
                (tipo_cliente, cod_tipo_documento, dui_nit, nrc, nombre, nombre_comercial,
                 telefono, correo, direccion, ciudad, cod_actividad_economica, cod_departamento,
                 cod_municipio, fk_id_tipo_contribuyente, tipo_persona, fk_id_pais,
                 descripcion_adicional, created_at, updated_at)
            VALUES
                ($tipo_cliente, $cod_tipo_documento, '$dui_nit', '$nrc', '$nombre', '$nombre_comercial',
                 '$telefono', '$correo', '$direccion', '$ciudad', $cod_actividad_economica, $cod_departamento,
                 $cod_municipio, $fk_id_tipo_contribuyente, $tipo_persona, $fk_id_pais,
                 '$descripcion_adicional', NOW(), NOW())";

    $conexion->query($sql);
}

function actualizarCliente($id, $datos)
{
    global $conexion;

    $id                    = (int)$id;
    $tipo_cliente          = (int)$datos['tipo_cliente'];
    $dui_nit               = $conexion->real_escape_string($datos['dui_nit']);
    $nrc                   = $conexion->real_escape_string($datos['nrc']);
    $nombre                = $conexion->real_escape_string($datos['nombre']);
    $nombre_comercial      = $conexion->real_escape_string($datos['nombre_comercial']);
    $telefono              = $conexion->real_escape_string($datos['telefono']);
    $correo                = $conexion->real_escape_string($datos['correo']);
    $direccion             = $conexion->real_escape_string($datos['direccion']);
    $ciudad                = $conexion->real_escape_string($datos['ciudad']);
    $descripcion_adicional = $conexion->real_escape_string($datos['descripcion_adicional']);

    // Campos numéricos opcionales: si vienen vacíos se guardan como NULL
    $cod_tipo_documento       = $datos['cod_tipo_documento']       ? (int)$datos['cod_tipo_documento']       : 'NULL';
    $cod_actividad_economica  = $datos['cod_actividad_economica']  ? (int)$datos['cod_actividad_economica']  : 'NULL';
    $cod_departamento         = $datos['cod_departamento']         ? (int)$datos['cod_departamento']         : 'NULL';
    $cod_municipio            = $datos['cod_municipio']            ? (int)$datos['cod_municipio']            : 'NULL';
    $fk_id_tipo_contribuyente = $datos['fk_id_tipo_contribuyente'] ? (int)$datos['fk_id_tipo_contribuyente'] : 'NULL';
    $tipo_persona             = $datos['tipo_persona']             ? (int)$datos['tipo_persona']             : 'NULL';
    $fk_id_pais               = $datos['fk_id_pais']              ? (int)$datos['fk_id_pais']               : 'NULL';

    $sql = "UPDATE venta_catalogo_cliente SET
                tipo_cliente             = $tipo_cliente,
                cod_tipo_documento       = $cod_tipo_documento,
                dui_nit                  = '$dui_nit',
                nrc                      = '$nrc',
                nombre                   = '$nombre',
                nombre_comercial         = '$nombre_comercial',
                telefono                 = '$telefono',
                correo                   = '$correo',
                direccion                = '$direccion',
                ciudad                   = '$ciudad',
                cod_actividad_economica  = $cod_actividad_economica,
                cod_departamento         = $cod_departamento,
                cod_municipio            = $cod_municipio,
                fk_id_tipo_contribuyente = $fk_id_tipo_contribuyente,
                tipo_persona             = $tipo_persona,
                fk_id_pais               = $fk_id_pais,
                descripcion_adicional    = '$descripcion_adicional',
                updated_at               = NOW()
            WHERE id_catalogo_cliente    = $id";

    $conexion->query($sql);
}

function eliminarCliente($datos)
{
    global $conexion;

    $id  = (int)$datos;
    $sql = "DELETE FROM venta_catalogo_cliente WHERE id_catalogo_cliente = $id";

    if ($conexion->query($sql) === TRUE) {
        return true;
    } else {
        error_log($conexion->error);
        return false;
    }
}

function getTiposDocumento()
{
    global $conexion;
    $res = $conexion->query("SELECT * FROM venta_mh_tipo_documento WHERE estado = '1'");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getDepartamentos()
{
    global $conexion;
    $res = $conexion->query("SELECT * FROM venta_mh_departamento WHERE estado = '1' ORDER BY departamento");
    return $res->fetch_all(MYSQLI_ASSOC);
}


function getTiposContribuyente()
{
    global $conexion;
    $res = $conexion->query("SELECT * FROM venta_mh_tipo_contribuyente ORDER BY id_tipo_contribuyente");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getActividadesEconomicas()
{
    global $conexion;
    $res = $conexion->query("SELECT * FROM venta_mh_actividad_economica WHERE estado = '1' ORDER BY actividad_economica");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getPaises()
{
    global $conexion;
    $res = $conexion->query("SELECT * FROM venta_mh_pais WHERE estado = 1 ORDER BY nombre_pais");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getMunicipios()
{
    global $conexion;
    $sql = "SELECT m.*, d.id_departamento
            FROM venta_mh_municipio m
            JOIN venta_mh_departamento d ON d.cod_mh_departamento = m.cod_mh_departamento
            ORDER BY m.municipio";
    $res = $conexion->query($sql);
    return $res->fetch_all(MYSQLI_ASSOC);
}

// Devuelve todos los catálogos de una sola vez
function cargarCatalogos()
{
    return [
        'tipos_documento'     => getTiposDocumento(),
        'departamentos'       => getDepartamentos(),
        'municipios'          => getMunicipios(),
        'tipos_contribuyente' => getTiposContribuyente(),
        'actividades'         => getActividadesEconomicas(),
        'paises'              => getPaises(),
    ];
}
