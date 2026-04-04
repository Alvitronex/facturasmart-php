<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FacturaSmart </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <style>
        body {
            background: #fff;
            font-family: 'Segoe UI', sans-serif;
            padding: 24px 32px;
            font-size: 14px;
        }

        .page-title {
            color: #5b9bd5;
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
        }

        .btn-add {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #1a6eb5;
            border: none;
            color: #fff;
            font-size: 1.3rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(26, 110, 181, .3);
        }

        .btn-add:hover {
            background: #155a9a;
        }

        #panel-form {
            display: none;
            border-left: 4px solid #5b9bd5;
            padding: 20px 16px 4px 24px;
            margin-bottom: 28px;
        }

        .form-open {
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .f-label {
            color: #5b9bd5;
            font-size: .78rem;
            font-weight: 500;
            margin-bottom: 3px;
            display: block;
        }

        .f-ctrl {
            width: 100%;
            padding: 7px 10px;
            border: 1px solid #d0d9e8;
            border-radius: 5px;
            font-size: .84rem;
            color: #333;
            background: #fff;
            outline: none;
            transition: border .2s, box-shadow .2s;
        }

        .f-ctrl:focus {
            border-color: #5b9bd5;
            box-shadow: 0 0 0 3px rgba(91, 155, 213, .12);
        }

        .f-ctrl-gray {
            background: #f0f2f5;
            color: #aaa;
        }

        .f-ctrl-gray:focus {
            background: #fff;
            color: #333;
        }

        #tipo_cliente.f-ctrl {
            padding: 10px 14px;
            font-size: .9rem;
            border-color: #b8d0ea;
        }

        .btn-agregar {
            background: #17a589;
            border: none;
            color: #fff;
            padding: 8px 22px;
            border-radius: 6px;
            font-weight: 600;
            font-size: .875rem;
            cursor: pointer;
        }

        .btn-agregar:hover {
            background: #138a72;
        }

        .btn-modificar {
            background: #e8a020;
            border: none;
            color: #fff;
            padding: 8px 22px;
            border-radius: 6px;
            font-weight: 600;
            font-size: .875rem;
            cursor: pointer;
        }

        .btn-modificar:hover {
            background: #c98a1a;
        }

        table.dataTable thead th {
            font-weight: 600;
            color: #444;
            font-size: .84rem;
            border-bottom: 2px solid #dee2e6 !important;
            border-top: none !important;
        }

        table.dataTable tbody td {
            font-size: .84rem;
            vertical-align: middle;
            border-top: 1px solid #f0f2f5 !important;
        }

        table.dataTable tbody tr:hover td {
            background: #f5f9ff;
        }

        .td-blue {
            color: #1a6eb5;
        }

        .td-orange {
            color: #e67e22;
            font-weight: 500;
        }

        .btn-edit {
            background: none;
            border: none;
            color: #1a6eb5;
            cursor: pointer;
            font-size: 1rem;
            padding: 2px 4px;
        }

        .btn-edit:hover {
            color: #0d4f8a;
        }

        .btn-del {
            background: none;
            border: none;
            color: #c0392b;
            cursor: pointer;
            font-size: .9rem;
            padding: 2px 4px;
        }

        .btn-del:hover {
            color: #922b21;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_info {
            font-size: .84rem;
            color: #555;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #d0d9e8;
            border-radius: 4px;
            padding: 3px 8px;
            font-size: .84rem;
            outline: none;
        }

        .notificacion {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 260px;
            max-width: 320px;
            font-size: .85rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .12);
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <?php $msg = $_GET['msg'] ?? null; ?>

    <?php if ($msg): ?>
        <?php
        $alerta = match ($msg) {
            'creado exitoso'      => ['success', 'bi-check-circle-fill', 'Cliente registrado correctamente.'],
            'actualizado exitoso' => ['warning', 'bi-pencil-fill',       'Cliente actualizado correctamente.'],
            'eliminado exitoso'   => ['danger',  'bi-trash-fill',        'Cliente eliminado correctamente.'],
            default               => ['secondary', 'bi-info-circle-fill', 'Operación realizada.'],
        };
        ?>
        <div class="alert alert-<?= $alerta[0] ?> alert-dismissible fade show notificacion" role="alert">
            <i class="bi <?= $alerta[1] ?> me-2"></i><?= $alerta[2] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <script>
            setTimeout(() => {
                const a = document.querySelector('.notificacion');
                if (a) {
                    a.classList.remove('show');
                    setTimeout(() => a.remove(), 300);
                }
            }, 3500);
        </script>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
        <h1 class="page-title">Clientes</h1>
        <button class="btn-add" id="btn-toggle" onclick="toggleForm()" title="Nuevo cliente">
            <i class="bi bi-plus" id="icono-toggle"></i>
        </button>
    </div>

    <div id="panel-form">
        <form method="POST" id="form-cliente" action="/guardar">

            <div id="error-msg" class="alert alert-danger d-none py-2 mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <span id="error-texto"></span>
            </div>

            <div class="mb-3">
                <label class="f-label">Tipo de cliente</label>
                <select name="tipo_cliente" id="tipo_cliente" class="f-ctrl">
                    <option value="">*** Seleccione una opcion ***</option>
                    <option value="1">Consumidor final</option>
                    <option value="2">Empresa</option>
                    <option value="3">Extranjero</option>
                    <option value="4">Proveedor</option>
                </select>
            </div>

            <div id="bloque-main" class="d-none">

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="f-label">Documento</label>
                        <select name="cod_tipo_documento" id="cod_tipo_documento" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['tipos_documento'] as $tipo_documento): ?>
                                <option value="<?= $tipo_documento['id_tipo_documento'] ?>"><?= htmlspecialchars($tipo_documento['tipo_documento']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">N° Documento</label>
                        <input type="text" name="dui_nit" id="dui_nit" class="f-ctrl f-ctrl-gray">
                    </div>
                    <div class="col-md-4 d-none" id="col-nrc">
                        <label class="f-label">NRC / IVA</label>
                        <input type="text" name="nrc" id="nrc" class="f-ctrl">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="f-label">Razon social / Nombre del cliente</label>
                        <input type="text" name="nombre" id="nombre" class="f-ctrl">
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">Nombre comercial</label>
                        <input type="text" name="nombre_comercial" id="nombre_comercial" class="f-ctrl">
                    </div>
                    <div class="col-md-4 d-none" id="col-telefono">
                        <label class="f-label">Tel</label>
                        <input type="text" name="telefono" id="telefono" class="f-ctrl" placeholder="0000-0000">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="f-label">Correo</label>
                        <input type="email" name="correo" id="correo" class="f-ctrl">
                    </div>
                </div>

                <div class="row g-3 mb-3 d-none" id="bloque-empresa">
                    <div class="col-md-4">
                        <label class="f-label">Giro</label>
                        <select name="cod_actividad_economica" id="cod_actividad_economica" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['actividades'] as $actividad_economica): ?>
                                <option value="<?= $actividad_economica['id_actividad_economica'] ?>"><?= htmlspecialchars($actividad_economica['actividad_economica']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">Tipo contribuyente</label>
                        <select name="fk_id_tipo_contribuyente" id="fk_id_tipo_contribuyente" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['tipos_contribuyente'] as $tipo_contribuyente): ?>
                                <option value="<?= $tipo_contribuyente['id_tipo_contribuyente'] ?>"><?= htmlspecialchars($tipo_contribuyente['tipo_contribuyente']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">Tipo de persona</label>
                        <select name="tipo_persona" id="tipo_persona" class="f-ctrl">
                            <option value="">---</option>
                            <option value="1">Natural</option>
                            <option value="2">Juridico</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3 d-none" id="bloque-ubicacion">
                    <div class="col-md-4">
                        <label class="f-label">Departamento</label>
                        <select name="cod_departamento" id="cod_departamento" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['departamentos'] as $departamento): ?>
                                <option value="<?= $departamento['id_departamento'] ?>"><?= htmlspecialchars($departamento['departamento']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">Municipio</label>
                        <select name="cod_municipio" id="cod_municipio" class="f-ctrl">
                            <option value="">--</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3 d-none" id="bloque-pais">
                    <div class="col-md-4">
                        <label class="f-label">Pais</label>
                        <select name="fk_id_pais" id="fk_id_pais" class="f-ctrl">
                            <option value="">--- Seleccionar ---</option>
                            <?php foreach ($catalogos['paises'] as $pais): ?>
                                <option value="<?= $pais['id_pais'] ?>"><?= htmlspecialchars($pais['nombre_pais']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="f-label">Direccion</label>
                        <input type="text" name="direccion" id="direccion" class="f-ctrl">
                    </div>
                    <div class="col-md-6 d-none" id="col-ciudad">
                        <label class="f-label">Ciudad</label>
                        <input type="text" name="ciudad" id="ciudad" class="f-ctrl">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="f-label">Descripcion adicional</label>
                    <input type="text" name="descripcion_adicional" id="descripcion_adicional" class="f-ctrl">
                </div>

                <div class="d-flex justify-content-end mb-3">
                    <button type="submit" id="btn-submit" class="btn-agregar">
                        <i class="bi bi-plus-lg me-1" id="submit-icon"></i>
                        <span id="submit-label">Agregar</span>
                    </button>
                </div>

            </div>
        </form>
    </div>

    <table id="tabla-clientes" class="table w-100">
        <thead>
            <tr>
                <th>Razon Social</th>
                <th>Nombre Comercial</th>
                <th>Direccion</th>
                <th>N° Documento</th>
                <th>NRC</th>
                <th>Correo</th>
                <th class="text-end">Accion</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td class="td-blue"><?= htmlspecialchars($cliente['nombre']           ?? '—') ?></td>
                    <td class="td-blue"><?= htmlspecialchars($cliente['nombre_comercial'] ?? '—') ?></td>
                    <td class="td-blue"><?= htmlspecialchars($cliente['direccion']        ?? '—') ?></td>
                    <td class="td-orange"><?= htmlspecialchars($cliente['dui_nit'] ?: 'N/A') ?></td>
                    <td><?= htmlspecialchars($cliente['nrc'] ?: 'N/A') ?></td>
                    <td><?= htmlspecialchars($cliente['correo'] ?? '—') ?></td>
                    <td class="text-end" style="white-space:nowrap;">
                        <button class="btn-edit" onclick="cargarEdicion(<?= htmlspecialchars(json_encode($cliente), ENT_QUOTES) ?>)" title="Editar">
                            <i class="bi bi-pencil-fill"></i>
                        </button>
                        <form method="POST" action="/eliminar/<?= $cliente['id_catalogo_cliente'] ?>" class="d-inline">
                            <button type="submit" class="btn-del btn-eliminar" data-nombre="<?= htmlspecialchars($cliente['nombre'] ?? 'este cliente') ?>" title="Eliminar">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const municipiosPorDep = <?= json_encode($municipiosPorDep) ?>;

        function show(id) {
            const e = document.getElementById(id);
            if (e) e.classList.remove('d-none');
        }

        function hide(id) {
            const e = document.getElementById(id);
            if (e) e.classList.add('d-none');
        }

        function ajustarCampos() {
            const tipo = parseInt(document.getElementById('tipo_cliente').value) || 0;

            hide('bloque-main');
            hide('col-nrc');
            hide('col-telefono');
            hide('bloque-empresa');
            hide('bloque-ubicacion');
            hide('bloque-pais');
            hide('col-ciudad');

            if (!tipo) return;

            show('bloque-main');

            if (tipo !== 1) show('col-telefono');
            if (tipo === 2) { // Empresa
                show('col-nrc');
                show('bloque-empresa');
                show('bloque-ubicacion');
                show('col-ciudad');
            }
            if (tipo === 3) show('bloque-pais');
            if (tipo === 4) { // Proveedor
                show('bloque-ubicacion');
                show('col-ciudad');
            }
            if (tipo === 1) show('col-ciudad');

            actualizarNumDoc();
        }

        function actualizarNumDoc() {
            const tipoDoc = document.getElementById('cod_tipo_documento').value;
            const numDoc = document.getElementById('dui_nit');
            tipoDoc ? numDoc.classList.remove('f-ctrl-gray') : numDoc.classList.add('f-ctrl-gray');
        }

        function cargarMunicipios(idDep, seleccionar = null) {
            const mun = document.getElementById('cod_municipio');
            const data = municipiosPorDep[idDep] || [];
            mun.innerHTML = '<option value="">--</option>';
            data.forEach(m => {
                const o = document.createElement('option');
                o.value = m.id_municipio;
                o.textContent = m.municipio;
                if (seleccionar && String(m.id_municipio) === String(seleccionar)) o.selected = true;
                mun.appendChild(o);
            });
        }

        function toggleForm(abrir = null) {
            const panel = document.getElementById('panel-form');
            const icono = document.getElementById('icono-toggle');
            const abrirAhora = abrir !== null ? abrir : panel.style.display !== 'block';

            if (abrirAhora) {
                panel.style.display = 'block';
                panel.classList.add('form-open');
                icono.className = 'bi bi-x';
            } else {
                panel.style.display = 'none';
                icono.className = 'bi bi-plus';
                resetForm();
            }
        }

        function resetForm() {
            const f = document.getElementById('form-cliente');
            f.reset();
            f.action = '/guardar';
            document.getElementById('submit-label').textContent = '+ Agregar';
            document.getElementById('btn-submit').className = 'btn-agregar';
            document.getElementById('submit-icon').className = 'bi bi-plus-lg me-1';
            document.getElementById('cod_municipio').innerHTML = '<option value="">--</option>';
            ajustarCampos();
        }

        function cargarEdicion(c) {
            toggleForm(true);
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

            const f = document.getElementById('form-cliente');
            f.action = '/actualizar/' + c.id_catalogo_cliente;
            document.getElementById('submit-label').textContent = 'Modificar';
            document.getElementById('btn-submit').className = 'btn-modificar';
            document.getElementById('submit-icon').className = 'bi bi-arrow-clockwise me-1';

            sv('tipo_cliente', c.tipo_cliente);
            ajustarCampos();

            sv('cod_tipo_documento', c.cod_tipo_documento);
            sv('dui_nit', c.dui_nit);
            sv('nrc', c.nrc);
            sv('nombre', c.nombre);
            sv('nombre_comercial', c.nombre_comercial);
            sv('telefono', c.telefono);
            sv('correo', c.correo);
            sv('cod_actividad_economica', c.cod_actividad_economica);
            sv('fk_id_tipo_contribuyente', c.fk_id_tipo_contribuyente);
            sv('tipo_persona', c.tipo_persona);
            sv('fk_id_pais', c.fk_id_pais);
            sv('direccion', c.direccion);
            sv('ciudad', c.ciudad);
            sv('descripcion_adicional', c.descripcion_adicional);
            actualizarNumDoc();

            if (c.cod_departamento) {
                sv('cod_departamento', c.cod_departamento);
                cargarMunicipios(c.cod_departamento, c.cod_municipio);
            }
        }

        function sv(id, val) {
            const el = document.getElementById(id);
            if (el && val !== null && val !== undefined) el.value = val;
        }

        document.getElementById('tipo_cliente').addEventListener('change', ajustarCampos);
        document.getElementById('cod_tipo_documento').addEventListener('change', actualizarNumDoc);
        document.getElementById('cod_departamento').addEventListener('change', function() {
            this.value ?
                cargarMunicipios(this.value) :
                (document.getElementById('cod_municipio').innerHTML = '<option value="">--</option>');
        });
        document.getElementById('form-cliente').addEventListener('submit', function (e) {
            const tipo   = document.getElementById('tipo_cliente').value;
            const nombre = document.getElementById('nombre').value.trim();
            const errDiv = document.getElementById('error-msg');
            const errTxt = document.getElementById('error-texto');

            if (!tipo) {
                e.preventDefault();
                errTxt.textContent = 'Debe seleccionar el tipo de cliente.';
                errDiv.classList.remove('d-none');
                return;
            }
            if (!nombre) {
                e.preventDefault();
                errTxt.textContent = 'El nombre / razón social es obligatorio.';
                errDiv.classList.remove('d-none');
                return;
            }

            errDiv.classList.add('d-none');
        });

        document.querySelectorAll('.btn-eliminar').forEach(b => {
            b.addEventListener('click', e => {
                const nombre = b.dataset.nombre;
                if (!confirm(`¿Eliminar a "${nombre}"? Esta acción no se puede deshacer.`)) e.preventDefault();
            });
        });

        ajustarCampos();
    </script>

</body>

</html>