<?php
require_once 'config/conexion.php';

// ── LISTAR todos los clientes con JOINs ────────────────────────────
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

// ── OBTENER uno por ID ─────────────────────────────────────────────
function obtenerCliente($id)
{
    global $conexion;

    $id   = (int)$id;
    $sql  = "SELECT * FROM venta_catalogo_cliente WHERE id_catalogo_cliente = $id";
    $res  = $conexion->query($sql);
    return $res->fetch_assoc();
}

// ── INSERTAR ───────────────────────────────────────────────────────
function insertarCliente($d)
{
    global $conexion;

    $tipo_cliente             = (int)$d['tipo_cliente'];
    $cod_tipo_documento       = $d['cod_tipo_documento']       ? (int)$d['cod_tipo_documento']       : 'NULL';
    $dui_nit                  = $conexion->real_escape_string($d['dui_nit']);
    $nrc                      = $conexion->real_escape_string($d['nrc']);
    $nombre                   = $conexion->real_escape_string($d['nombre']);
    $nombre_comercial         = $conexion->real_escape_string($d['nombre_comercial']);
    $telefono                 = $conexion->real_escape_string($d['telefono']);
    $correo                   = $conexion->real_escape_string($d['correo']);
    $direccion                = $conexion->real_escape_string($d['direccion']);
    $ciudad                   = $conexion->real_escape_string($d['ciudad']);
    $cod_actividad_economica  = $d['cod_actividad_economica']  ? (int)$d['cod_actividad_economica']  : 'NULL';
    $cod_departamento         = $d['cod_departamento']         ? (int)$d['cod_departamento']         : 'NULL';
    $cod_municipio            = $d['cod_municipio']            ? (int)$d['cod_municipio']            : 'NULL';
    $fk_id_tipo_contribuyente = $d['fk_id_tipo_contribuyente'] ? (int)$d['fk_id_tipo_contribuyente'] : 'NULL';
    $tipo_persona             = $d['tipo_persona']             ? (int)$d['tipo_persona']             : 'NULL';
    $fk_id_pais               = $d['fk_id_pais']              ? (int)$d['fk_id_pais']              : 'NULL';
    $descripcion_adicional    = $conexion->real_escape_string($d['descripcion_adicional']);

    $sql = "INSERT INTO venta_catalogo_cliente
                (cod_tipo_documento, dui_nit, nrc, nombre, nombre_comercial,
                 telefono, correo, direccion, ciudad,
                 cod_actividad_economica, cod_departamento, cod_municipio,
                 fk_id_tipo_contribuyente, tipo_persona, fk_id_pais,
                 descripcion_adicional, tipo_cliente, created_at, updated_at)
            VALUES
                ($cod_tipo_documento, '$dui_nit', '$nrc', '$nombre', '$nombre_comercial',
                 '$telefono', '$correo', '$direccion', '$ciudad',
                 $cod_actividad_economica, $cod_departamento, $cod_municipio,
                 $fk_id_tipo_contribuyente, $tipo_persona, $fk_id_pais,
                 '$descripcion_adicional', $tipo_cliente, NOW(), NOW())";

    if ($conexion->query($sql) === TRUE) {
        return true;
    } else {
        error_log($conexion->error);
        return false;
    }
}

// ── ACTUALIZAR ─────────────────────────────────────────────────────
function actualizarCliente($id, $d)
{
    global $conexion;

    $id                       = (int)$id;
    $tipo_cliente             = (int)$d['tipo_cliente'];
    $cod_tipo_documento       = $d['cod_tipo_documento']       ? (int)$d['cod_tipo_documento']       : 'NULL';
    $dui_nit                  = $conexion->real_escape_string($d['dui_nit']);
    $nrc                      = $conexion->real_escape_string($d['nrc']);
    $nombre                   = $conexion->real_escape_string($d['nombre']);
    $nombre_comercial         = $conexion->real_escape_string($d['nombre_comercial']);
    $telefono                 = $conexion->real_escape_string($d['telefono']);
    $correo                   = $conexion->real_escape_string($d['correo']);
    $direccion                = $conexion->real_escape_string($d['direccion']);
    $ciudad                   = $conexion->real_escape_string($d['ciudad']);
    $cod_actividad_economica  = $d['cod_actividad_economica']  ? (int)$d['cod_actividad_economica']  : 'NULL';
    $cod_departamento         = $d['cod_departamento']         ? (int)$d['cod_departamento']         : 'NULL';
    $cod_municipio            = $d['cod_municipio']            ? (int)$d['cod_municipio']            : 'NULL';
    $fk_id_tipo_contribuyente = $d['fk_id_tipo_contribuyente'] ? (int)$d['fk_id_tipo_contribuyente'] : 'NULL';
    $tipo_persona             = $d['tipo_persona']             ? (int)$d['tipo_persona']             : 'NULL';
    $fk_id_pais               = $d['fk_id_pais']              ? (int)$d['fk_id_pais']              : 'NULL';
    $descripcion_adicional    = $conexion->real_escape_string($d['descripcion_adicional']);

    $sql = "UPDATE venta_catalogo_cliente SET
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
                tipo_cliente             = $tipo_cliente,
                updated_at               = NOW()
            WHERE id_catalogo_cliente = $id";

    if ($conexion->query($sql) === TRUE) {
        return true;
    } else {
        error_log($conexion->error);
        return false;
    }
}

// ── ELIMINAR ───────────────────────────────────────────────────────
function eliminarCliente($id)
{
    global $conexion;

    $id  = (int)$id;
    $sql = "DELETE FROM venta_catalogo_cliente WHERE id_catalogo_cliente = $id";

    if ($conexion->query($sql) === TRUE) {
        return true;
    } else {
        error_log($conexion->error);
        return false;
    }
}

// ── CATÁLOGOS ──────────────────────────────────────────────────────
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

function getMunicipiosPorDepartamento($idDep)
{
    global $conexion;
    $idDep = (int)$idDep;
    $res   = $conexion->query("SELECT * FROM venta_mh_municipio WHERE fk_id_departamento = $idDep ORDER BY municipio");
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
