<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #fff; font-family: 'Segoe UI', sans-serif; padding: 24px 32px; font-size: 14px; }
        .page-title { color: #5b9bd5; font-size: 1.4rem; font-weight: 600; margin: 0; }
        .f-label { color: #5b9bd5; font-size: .78rem; font-weight: 500; margin-bottom: 3px; display: block; }
        .f-ctrl { width: 100%; padding: 7px 10px; border: 1px solid #d0d9e8; border-radius: 5px; font-size: .84rem; color: #333; background: #fff; outline: none; transition: border .2s; }
        .f-ctrl:focus { border-color: #5b9bd5; box-shadow: 0 0 0 3px rgba(91,155,213,.12); }
        .btn-modificar { background: #e8a020; border: none; color: #fff; padding: 8px 22px; border-radius: 6px; font-weight: 600; font-size: .875rem; cursor: pointer; }
        .btn-modificar:hover { background: #c98a1a; }
    </style>
</head>

<body>

    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
        <h1 class="page-title">Editar Cliente</h1>
        <a href="/" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Volver
        </a>
    </div>

    <form method="POST" action="/actualizar/<?= $cliente['id_catalogo_cliente'] ?>">

        <!-- Tipo de cliente -->
        <div class="mb-3">
            <label class="f-label">Tipo de cliente</label>
            <select name="tipo_cliente" id="tipo_cliente" class="f-ctrl">
                <option value="1" <?= $cliente['tipo_cliente'] == 1 ? 'selected' : '' ?>>Consumidor final</option>
                <option value="2" <?= $cliente['tipo_cliente'] == 2 ? 'selected' : '' ?>>Empresa</option>
                <option value="3" <?= $cliente['tipo_cliente'] == 3 ? 'selected' : '' ?>>Extranjero</option>
                <option value="4" <?= $cliente['tipo_cliente'] == 4 ? 'selected' : '' ?>>Proveedor</option>
            </select>
        </div>

        <!-- Documento / N° Documento / NRC -->
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="f-label">Documento</label>
                <select name="cod_tipo_documento" class="f-ctrl">
                    <option value="">---</option>
                    <?php foreach ($catalogos['tipos_documento'] as $td): ?>
                        <option value="<?= $td['id_tipo_documento'] ?>" <?= $cliente['cod_tipo_documento'] == $td['id_tipo_documento'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($td['tipo_documento']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="f-label">N° Documento</label>
                <input type="text" name="dui_nit" class="f-ctrl" value="<?= htmlspecialchars($cliente['dui_nit'] ?? '') ?>">
            </div>
            <div class="col-md-4" id="col-nrc" <?= $cliente['tipo_cliente'] != 2 ? 'style="display:none"' : '' ?>>
                <label class="f-label">NRC / IVA</label>
                <input type="text" name="nrc" class="f-ctrl" value="<?= htmlspecialchars($cliente['nrc'] ?? '') ?>">
            </div>
        </div>

        <!-- Razón social / Nombre comercial / Teléfono -->
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="f-label">Razón social / Nombre del cliente</label>
                <input type="text" name="nombre" class="f-ctrl" value="<?= htmlspecialchars($cliente['nombre'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="f-label">Nombre comercial</label>
                <input type="text" name="nombre_comercial" class="f-ctrl" value="<?= htmlspecialchars($cliente['nombre_comercial'] ?? '') ?>">
            </div>
            <div class="col-md-4" id="col-telefono" <?= $cliente['tipo_cliente'] == 1 ? 'style="display:none"' : '' ?>>
                <label class="f-label">Teléfono</label>
                <input type="text" name="telefono" class="f-ctrl" value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>">
            </div>
        </div>

        <!-- Correo -->
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="f-label">Correo</label>
                <input type="email" name="correo" class="f-ctrl" value="<?= htmlspecialchars($cliente['correo'] ?? '') ?>">
            </div>
        </div>

        <!-- Bloque empresa: Giro / Tipo contribuyente / Tipo persona (solo tipo 2) -->
        <div class="row g-3 mb-3" id="bloque-empresa" <?= $cliente['tipo_cliente'] != 2 ? 'style="display:none"' : '' ?>>
            <div class="col-md-4">
                <label class="f-label">Giro</label>
                <select name="cod_actividad_economica" class="f-ctrl">
                    <option value="">---</option>
                    <?php foreach ($catalogos['actividades'] as $ae): ?>
                        <option value="<?= $ae['id_actividad_economica'] ?>" <?= $cliente['cod_actividad_economica'] == $ae['id_actividad_economica'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ae['actividad_economica']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="f-label">Tipo contribuyente</label>
                <select name="fk_id_tipo_contribuyente" class="f-ctrl">
                    <option value="">---</option>
                    <?php foreach ($catalogos['tipos_contribuyente'] as $tc): ?>
                        <option value="<?= $tc['id_tipo_contribuyente'] ?>" <?= $cliente['fk_id_tipo_contribuyente'] == $tc['id_tipo_contribuyente'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($tc['tipo_contribuyente']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="f-label">Tipo de persona</label>
                <select name="tipo_persona" class="f-ctrl">
                    <option value="">---</option>
                    <option value="1" <?= $cliente['tipo_persona'] == 1 ? 'selected' : '' ?>>Natural</option>
                    <option value="2" <?= $cliente['tipo_persona'] == 2 ? 'selected' : '' ?>>Jurídico</option>
                </select>
            </div>
        </div>

        <!-- Departamento / Municipio (tipos 2 y 4) -->
        <div class="row g-3 mb-3" id="bloque-ubicacion" <?= !in_array($cliente['tipo_cliente'], [2, 4]) ? 'style="display:none"' : '' ?>>
            <div class="col-md-4">
                <label class="f-label">Departamento</label>
                <select name="cod_departamento" id="cod_departamento" class="f-ctrl">
                    <option value="">---</option>
                    <?php foreach ($catalogos['departamentos'] as $dep): ?>
                        <option value="<?= $dep['id_departamento'] ?>" <?= $cliente['cod_departamento'] == $dep['id_departamento'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dep['departamento']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="f-label">Municipio</label>
                <select name="cod_municipio" id="cod_municipio" class="f-ctrl">
                    <option value="">--</option>
                    <?php foreach ($municipiosPorDep[$cliente['cod_departamento']] ?? [] as $mun): ?>
                        <option value="<?= $mun['id_municipio'] ?>" <?= $cliente['cod_municipio'] == $mun['id_municipio'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($mun['municipio']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- País (solo tipo 3) -->
        <div class="row g-3 mb-3" id="bloque-pais" <?= $cliente['tipo_cliente'] != 3 ? 'style="display:none"' : '' ?>>
            <div class="col-md-4">
                <label class="f-label">País</label>
                <select name="fk_id_pais" class="f-ctrl">
                    <option value="">--- Seleccionar ---</option>
                    <?php foreach ($catalogos['paises'] as $p): ?>
                        <option value="<?= $p['id_pais'] ?>" <?= $cliente['fk_id_pais'] == $p['id_pais'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nombre_pais']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Dirección / Ciudad -->
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="f-label">Dirección</label>
                <input type="text" name="direccion" class="f-ctrl" value="<?= htmlspecialchars($cliente['direccion'] ?? '') ?>">
            </div>
            <div class="col-md-6" id="col-ciudad" <?= $cliente['tipo_cliente'] == 3 ? 'style="display:none"' : '' ?>>
                <label class="f-label">Ciudad</label>
                <input type="text" name="ciudad" class="f-ctrl" value="<?= htmlspecialchars($cliente['ciudad'] ?? '') ?>">
            </div>
        </div>

        <!-- Descripción adicional -->
        <div class="mb-3">
            <label class="f-label">Descripción adicional</label>
            <input type="text" name="descripcion_adicional" class="f-ctrl" value="<?= htmlspecialchars($cliente['descripcion_adicional'] ?? '') ?>">
        </div>

        <!-- Botones -->
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="/" class="btn btn-outline-secondary btn-sm">Cancelar</a>
            <button type="submit" class="btn-modificar">
                <i class="bi bi-arrow-clockwise me-1"></i> Modificar
            </button>
        </div>

    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Municipios precargados desde PHP
        const municipiosPorDep = <?= json_encode($municipiosPorDep) ?>;

        document.getElementById('cod_departamento')?.addEventListener('change', function () {
            const mun  = document.getElementById('cod_municipio');
            const data = municipiosPorDep[this.value] || [];
            mun.innerHTML = '<option value="">--</option>';
            data.forEach(m => {
                const o = document.createElement('option');
                o.value = m.id_municipio;
                o.textContent = m.municipio;
                mun.appendChild(o);
            });
        });
    </script>

</body>

</html>
