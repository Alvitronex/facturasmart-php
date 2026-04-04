<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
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

        #toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: #fff;
            border-left: 5px solid #17a589;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .13);
            padding: 14px 18px 14px 16px;
            min-width: 270px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            animation: toastIn .3s ease;
        }

        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .toast-icon {
            color: #17a589;
            font-size: 1.25rem;
            margin-top: 2px;
        }

        .toast-title {
            font-weight: 600;
            color: #0d4f8a;
            font-size: .875rem;
        }

        .toast-sub {
            color: #888;
            font-size: .77rem;
            margin-top: 2px;
        }

        .toast-close {
            margin-left: auto;
            background: none;
            border: none;
            color: #bbb;
            font-size: 1.1rem;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <?php $msg = $_GET['msg'] ?? null; ?>

    <?php if ($msg): ?>
        <div id="toast">
            <i class="bi bi-check-circle-fill toast-icon"></i>
            <div>
                <div class="toast-title"><?= match ($msg) {
                                                'creado exitoso'      => 'Cliente registrado',
                                                'actualizado exitoso' => 'Cliente actualizado',
                                                'eliminado exitoso'   => 'Cliente eliminado',
                                                default       => 'Operación exitosa'
                                            } ?></div>
                <div class="toast-sub">La operación se realizó correctamente.</div>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
        <script>
            setTimeout(() => {
                const t = document.getElementById('toast');
                if (t) {
                    t.style.transition = 'opacity .5s';
                    t.style.opacity = '0';
                    setTimeout(() => t.remove(), 500);
                }
            }, 4000);
        </script>
    <?php endif; ?>

    <!-- ENCABEZADO -->
    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
        <h1 class="page-title">Clientes</h1>
        <button class="btn-add" id="btn-toggle" onclick="toggleForm()" title="Nuevo cliente">
            <i class="bi bi-plus" id="icono-toggle"></i>
        </button>
    </div>

    <!-- FORMULARIO -->
    <div id="panel-form">
        <form method="POST" id="form-cliente" action="/guardar">

            <!-- Tipo de cliente -->
            <div class="mb-3">
                <label class="f-label">Tipo de cliente</label>
                <select name="tipo_cliente" id="tipo_cliente" class="f-ctrl">
                    <option value="">*** Seleccione una opción ***</option>
                    <option value="1">Consumidor final</option>
                    <option value="2">Empresa</option>
                    <option value="3">Extranjero</option>
                    <option value="4">Proveedor</option>
                </select>
            </div>

            <!-- Todo lo demás se muestra al elegir tipo -->
            <div id="bloque-main" class="d-none">

                <!-- Fila: Documento / N° Documento / NRC -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="f-label">Documento</label>
                        <select name="cod_tipo_documento" id="cod_tipo_documento" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['tipos_documento'] as $td): ?>
                                <option value="<?= $td['id_tipo_documento'] ?>"><?= htmlspecialchars($td['tipo_documento']) ?></option>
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

                <!-- Fila: Razón social / Nombre comercial / Teléfono -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="f-label">Razón social / Nombre del cliente</label>
                        <input type="text" name="nombre" id="nombre" class="f-ctrl">
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">Nombre comercial</label>
                        <input type="text" name="nombre_comercial" id="nombre_comercial" class="f-ctrl">
                    </div>
                    <div class="col-md-4 d-none" id="col-telefono">
                        <label class="f-label">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="f-ctrl" placeholder="0000-0000">
                    </div>
                </div>

                <!-- Fila: Correo -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="f-label">Correo</label>
                        <input type="email" name="correo" id="correo" class="f-ctrl">
                    </div>
                </div>

                <!-- Bloque empresa: Giro / Tipo contribuyente / Tipo persona (solo tipo 2) -->
                <div class="row g-3 mb-3 d-none" id="bloque-empresa">
                    <div class="col-md-4">
                        <label class="f-label">Giro</label>
                        <select name="cod_actividad_economica" id="cod_actividad_economica" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['actividades'] as $ae): ?>
                                <option value="<?= $ae['id_actividad_economica'] ?>"><?= htmlspecialchars($ae['actividad_economica']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">Tipo contribuyente</label>
                        <select name="fk_id_tipo_contribuyente" id="fk_id_tipo_contribuyente" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['tipos_contribuyente'] as $tc): ?>
                                <option value="<?= $tc['id_tipo_contribuyente'] ?>"><?= htmlspecialchars($tc['tipo_contribuyente']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="f-label">Tipo de persona</label>
                        <select name="tipo_persona" id="tipo_persona" class="f-ctrl">
                            <option value="">---</option>
                            <option value="1">Natural</option>
                            <option value="2">Jurídico</option>
                        </select>
                    </div>
                </div>

                <!-- Bloque ubicación: Departamento / Municipio (tipos 2 y 4) -->
                <div class="row g-3 mb-3 d-none" id="bloque-ubicacion">
                    <div class="col-md-4">
                        <label class="f-label">Departamento</label>
                        <select name="cod_departamento" id="cod_departamento" class="f-ctrl">
                            <option value="">---</option>
                            <?php foreach ($catalogos['departamentos'] as $dep): ?>
                                <option value="<?= $dep['id_departamento'] ?>"><?= htmlspecialchars($dep['departamento']) ?></option>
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

                <!-- Bloque país (solo tipo 3) -->
                <div class="row g-3 mb-3 d-none" id="bloque-pais">
                    <div class="col-md-4">
                        <label class="f-label">País</label>
                        <select name="fk_id_pais" id="fk_id_pais" class="f-ctrl">
                            <option value="">--- Seleccionar ---</option>
                            <?php foreach ($catalogos['paises'] as $p): ?>
                                <option value="<?= $p['id_pais'] ?>"><?= htmlspecialchars($p['nombre_pais']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Dirección / Ciudad -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="f-label">Dirección</label>
                        <input type="text" name="direccion" id="direccion" class="f-ctrl">
                    </div>
                    <div class="col-md-6 d-none" id="col-ciudad">
                        <label class="f-label">Ciudad</label>
                        <input type="text" name="ciudad" id="ciudad" class="f-ctrl">
                    </div>
                </div>

                <!-- Descripción adicional -->
                <div class="mb-3">
                    <label class="f-label">Descripción adicional</label>
                    <input type="text" name="descripcion_adicional" id="descripcion_adicional" class="f-ctrl">
                </div>

                <!-- Botón submit -->
                <div class="d-flex justify-content-end mb-3">
                    <button type="submit" id="btn-submit" class="btn-agregar">
                        <i class="bi bi-plus-lg me-1" id="submit-icon"></i>
                        <span id="submit-label">+ Agregar</span>
                    </button>
                </div>

            </div><!-- /bloque-main -->

        </form>
    </div><!-- /panel-form -->

    <!-- TABLA -->
    <table id="tabla-clientes" class="table w-100">
        <thead>
            <tr>
                <th>Razón Social</th>
                <th>Nombre Comercial</th>
                <th>Dirección</th>
                <th>N° Documento</th>
                <th>NRC</th>
                <th>Correo</th>
                <th class="text-end">Acción</th>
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
                        <button class="btn-edit"
                            onclick="cargarEdicion(<?= htmlspecialchars(json_encode($cliente), ENT_QUOTES) ?>)"
                            title="Editar"><i class="bi bi-pencil-fill"></i>
                        </button>
                        <form method="POST" action="/eliminar/<?= $cliente['id_catalogo_cliente'] ?>" class="d-inline">
                            <button type="submit" class="btn-del btn-eliminar" title="Eliminar">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Municipios precargados desde PHP (sin llamada al servidor)
        const municipiosPorDep = <?= json_encode($municipiosPorDep) ?>;

        function show(id) {
            const e = document.getElementById(id);
            if (e) e.classList.remove('d-none');
        }

        function hide(id) {
            const e = document.getElementById(id);
            if (e) e.classList.add('d-none');
        }

        // Muestra u oculta campos según el tipo de cliente elegido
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

            if (tipo !== 1) show('col-telefono'); // Consumidor final no tiene teléfono
            if (tipo === 2) { // Empresa
                show('col-nrc');
                show('bloque-empresa');
                show('bloque-ubicacion');
                show('col-ciudad');
            }
            if (tipo === 3) show('bloque-pais'); // Extranjero
            if (tipo === 4) { // Proveedor
                show('bloque-ubicacion');
                show('col-ciudad');
            }
            if (tipo === 1) show('col-ciudad'); // Consumidor final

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
            const estaAbierto = panel.style.display === 'block';
            const abrirAhora = abrir !== null ? abrir : !estaAbierto;

            if (abrirAhora) {
                panel.style.display = 'block';
                panel.classList.remove('form-open');
                void panel.offsetWidth;
                panel.classList.add('form-open');
                icono.className = 'bi bi-x';
            } else {
                panel.style.display = 'none';
                icono.className = 'bi bi-plus';
                resetForm();
            }
        }

        function resetForm() {
            document.getElementById('form-cliente').reset();
            document.getElementById('form-cliente').action = '/guardar';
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
            document.getElementById('submit-label').textContent = ' Modificar';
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

        // Eventos
        document.getElementById('tipo_cliente').addEventListener('change', ajustarCampos);
        document.getElementById('cod_tipo_documento').addEventListener('change', actualizarNumDoc);
        document.getElementById('cod_departamento').addEventListener('change', function() {
            this.value ?
                cargarMunicipios(this.value) :
                (document.getElementById('cod_municipio').innerHTML = '<option value="">--</option>');
        });
        document.querySelectorAll('.btn-eliminar').forEach(b => {
            b.addEventListener('click', e => {
                if (!confirm('¿Eliminar este cliente?')) e.preventDefault();
            });
        });

        ajustarCampos();
    </script>

</body>

</html>