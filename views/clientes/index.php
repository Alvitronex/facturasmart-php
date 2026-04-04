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

        /* Título */
        .page-title {
            color: #5b9bd5;
            font-size: 1.4rem;
            font-weight: 600;
            margin: 0;
        }

        /* Botón + */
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

        /* Panel form */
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

        /* Labels */
        .f-label {
            color: #5b9bd5;
            font-size: .78rem;
            font-weight: 500;
            margin-bottom: 3px;
            display: block;
        }

        /* Inputs / selects */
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

        /* Tipo de cliente select — más alto */
        #tipo_cliente.f-ctrl {
            padding: 10px 14px;
            font-size: .9rem;
            border-color: #b8d0ea;
        }

        /* Botones submit */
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

        /* Tabla */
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

        /* DataTables texto */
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

        /* Toast */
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
                transform: translateX(30px)
            }

            to {
                opacity: 1;
                transform: translateX(0)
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
                                                'creado'      => 'Cliente registrado',
                                                'actualizado' => 'Cliente actualizado',
                                                'eliminado'   => 'Cliente eliminado',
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

    <!-- ══ FORMULARIO ══════════════════════════════════════════════════ -->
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

            <!-- FILA A: Documento / N°Documento / NRC o Razón Social -->
            <div class="row g-3 mb-3 d-none" id="fila-a">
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
                <!-- NRC: solo empresa -->
                <div class="col-md-4 d-none" id="col-nrc">
                    <label class="f-label">NRC / IVA</label>
                    <input type="text" name="nrc" id="nrc" class="f-ctrl">
                </div>
                <!-- Razón social: consumidor, extranjero, proveedor -->
                <div class="col-md-4 d-none" id="col-razon-a">
                    <label class="f-label">Razón social / Nombre del cliente</label>
                    <input type="text" name="nombre" id="nombre" class="f-ctrl">
                </div>
            </div>

            <!-- FILA B: Razón social / Nombre comercial / Teléfono — solo empresa -->
            <div class="row g-3 mb-3 d-none" id="fila-b">
                <div class="col-md-4">
                    <label class="f-label">Razón social / Nombre del cliente</label>
                    <input type="text" name="nombre" id="nombre_b" class="f-ctrl">
                </div>
                <div class="col-md-4">
                    <label class="f-label">Nombre comercial</label>
                    <input type="text" name="nombre_comercial" id="nombre_comercial" class="f-ctrl">
                </div>
                <div class="col-md-4">
                    <label class="f-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono" class="f-ctrl" placeholder="0000-0000">
                </div>
            </div>

            <!-- FILA C: Nombre comercial / [Teléfono] / Correo — consumidor(sin tel), extranjero(con tel) -->
            <div class="row g-3 mb-3 d-none" id="fila-c">
                <div class="col-md-4">
                    <label class="f-label">Nombre comercial</label>
                    <input type="text" name="nombre_comercial" id="nombre_comercial_c" class="f-ctrl">
                </div>
                <div class="col-md-4 d-none" id="col-tel-c">
                    <label class="f-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono_c" class="f-ctrl" placeholder="0000-0000">
                </div>
                <div class="col-md-4">
                    <label class="f-label">Correo</label>
                    <input type="email" name="correo" id="correo" class="f-ctrl">
                </div>
            </div>

            <!-- FILA D: Correo / Giro / Tipo contribuyente — solo empresa -->
            <div class="row g-3 mb-3 d-none" id="fila-d">
                <div class="col-md-4">
                    <label class="f-label">Correo</label>
                    <input type="email" name="correo" id="correo_d" class="f-ctrl">
                </div>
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
            </div>

            <!-- FILA E: Tipo persona / Departamento / Municipio — solo empresa -->
            <div class="row g-3 mb-3 d-none" id="fila-e">
                <div class="col-md-4">
                    <label class="f-label">Tipo de persona</label>
                    <select name="tipo_persona" id="tipo_persona" class="f-ctrl">
                        <option value="">---</option>
                        <option value="1">Natural</option>
                        <option value="2">Jurídico</option>
                    </select>
                </div>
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

            <!-- FILA F: Teléfono / Correo / Departamento — solo proveedor -->
            <div class="row g-3 mb-3 d-none" id="fila-f">
                <div class="col-md-4">
                    <label class="f-label">Teléfono</label>
                    <input type="text" name="telefono" id="telefono_f" class="f-ctrl" placeholder="0000-0000">
                </div>
                <div class="col-md-4">
                    <label class="f-label">Correo</label>
                    <input type="email" name="correo" id="correo_f" class="f-ctrl">
                </div>
                <div class="col-md-4">
                    <label class="f-label">Departamento</label>
                    <select name="cod_departamento" id="cod_departamento_f" class="f-ctrl">
                        <option value="">---</option>
                        <?php foreach ($catalogos['departamentos'] as $dep): ?>
                            <option value="<?= $dep['id_departamento'] ?>"><?= htmlspecialchars($dep['departamento']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- FILA G: Municipio — solo proveedor -->
            <div class="row g-3 mb-3 d-none" id="fila-g">
                <div class="col-md-4">
                    <label class="f-label">Municipio</label>
                    <select name="cod_municipio" id="cod_municipio_g" class="f-ctrl">
                        <option value="">--</option>
                    </select>
                </div>
            </div>

            <!-- FILA H: País — solo extranjero -->
            <div class="row g-3 mb-3 d-none" id="fila-h">
                <div class="col-md-4">
                    <label class="f-label">Pais</label>
                    <select name="fk_id_pais" id="fk_id_pais" class="f-ctrl">
                        <option value="">--- Seleccionar ---</option>
                        <?php foreach ($catalogos['paises'] as $p): ?>
                            <option value="<?= $p['id_pais'] ?>"><?= htmlspecialchars($p['nombre_pais']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Descripción adicional -->
            <div class="mb-3 d-none" id="fila-desc">
                <label class="f-label">Descripción adicional</label>
                <input type="text" name="descripcion_adicional" id="descripcion_adicional" class="f-ctrl">
            </div>

            <!-- Dirección / Ciudad -->
            <div class="row g-3 mb-3 d-none" id="fila-dir">
                <div class="col-md-6">
                    <label class="f-label">Dirección</label>
                    <input type="text" name="direccion" id="direccion" class="f-ctrl">
                </div>
                <div class="col-md-6 d-none" id="col-ciudad">
                    <label class="f-label">Ciudad</label>
                    <input type="text" name="ciudad" id="ciudad" class="f-ctrl">
                </div>
            </div>

            <!-- Botón -->
            <div class="d-flex justify-content-end mb-3 d-none" id="fila-submit">
                <button type="submit" id="btn-submit" class="btn-agregar">
                    <i class="bi bi-plus-lg me-1" id="submit-icon"></i>
                    <span id="submit-label">+ Agregar</span>
                </button>
            </div>

        </form>
    </div><!-- /panel-form -->

    <!-- ══ TABLA ══════════════════════════════════════════════════════ -->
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
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td class="td-blue"><?= htmlspecialchars($c['nombre']          ?? '—') ?></td>
                    <td class="td-blue"><?= htmlspecialchars($c['nombre_comercial'] ?? '—') ?></td>
                    <td class="td-blue"><?= htmlspecialchars($c['direccion']        ?? '—') ?></td>
                    <td class="td-orange"><?= htmlspecialchars($c['dui_nit'] ?: 'N/A') ?></td>
                    <td><?= htmlspecialchars($c['nrc'] ?: 'N/A') ?></td>
                    <td><?= htmlspecialchars($c['correo'] ?? '—') ?></td>
                    <td class="text-end" style="white-space:nowrap;">
                        <button class="btn-edit"
                            onclick="cargarEdicion(<?= htmlspecialchars(json_encode($c), ENT_QUOTES) ?>)"
                            title="Editar"><i class="bi bi-pencil-fill"></i>
                        </button>
                        <form method="POST" action="/eliminar/<?= $c['id_catalogo_cliente'] ?>" class="d-inline">
                            <button type="submit" class="btn-del btn-eliminar" title="Eliminar">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- ══ SCRIPTS ════════════════════════════════════════════════════ -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // DataTables

        // ── Toggle formulario ─────────────────────────────────────────────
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

        // ── Reset ─────────────────────────────────────────────────────────
        function resetForm() {
            document.getElementById('form-cliente').reset();
            document.getElementById('form-cliente').action = '/guardar';
            document.getElementById('submit-label').textContent = '+ Agregar';
            document.getElementById('btn-submit').className = 'btn-agregar';
            document.getElementById('submit-icon').className = 'bi bi-plus-lg me-1';
            // limpiar municipios
            ['cod_municipio', 'cod_municipio_g'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = '<option value="">--</option>';
            });
            ajustarCampos();
        }

        // ── Mostrar/ocultar filas según tipo ──────────────────────────────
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

            // Ocultar todo primero
            ['fila-a', 'fila-b', 'fila-c', 'fila-d', 'fila-e',
                'fila-f', 'fila-g', 'fila-h', 'fila-desc', 'fila-dir',
                'fila-submit', 'col-nrc', 'col-razon-a', 'col-ciudad', 'col-tel-c'
            ].forEach(hide);

            if (!tipo) return;

            // Filas comunes a todos
            show('fila-a');
            show('fila-desc');
            show('fila-dir');
            show('fila-submit');
            show('col-ciudad');

            if (tipo === 1) {
                // Consumidor final
                // fila-a: doc / N°doc / razón social
                show('col-razon-a');
                // fila-c: nombre comercial / correo (sin teléfono)
                show('fila-c');
                hide('col-tel-c');
            }

            if (tipo === 2) {
                // Empresa
                // fila-a: doc / N°doc / NRC
                show('col-nrc');
                // fila-b: razón social / nombre comercial / teléfono
                show('fila-b');
                // fila-d: correo / giro / tipo contribuyente
                show('fila-d');
                // fila-e: tipo persona / departamento / municipio
                show('fila-e');
            }

            if (tipo === 3) {
                // Extranjero
                // fila-a: doc / N°doc / razón social
                show('col-razon-a');
                // fila-c: nombre comercial / teléfono / correo
                show('fila-c');
                show('col-tel-c');
                // fila-h: país
                show('fila-h');
            }

            if (tipo === 4) {
                // Proveedor
                // fila-a: doc / N°doc / razón social
                show('col-razon-a');
                // fila-f: teléfono / correo / departamento
                show('fila-f');
                // fila-g: municipio
                show('fila-g');
            }

            // N° Documento: gris hasta elegir tipo doc
            actualizarNumDoc();
        }

        function actualizarNumDoc() {
            const tipoDoc = document.getElementById('cod_tipo_documento').value;
            const numDoc = document.getElementById('dui_nit');
            tipoDoc ? numDoc.classList.remove('f-ctrl-gray') : numDoc.classList.add('f-ctrl-gray');
        }

        // ── Municipios (cargados desde PHP, sin llamada al servidor) ─────
        const municipiosPorDep = <?= json_encode($municipiosPorDep) ?>;

        function cargarMunicipios(idDep, selectId, seleccionar = null) {
            const mun = document.getElementById(selectId);
            if (!mun) return;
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

        // ── Cargar edición ────────────────────────────────────────────────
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
            sv('descripcion_adicional', c.descripcion_adicional);
            sv('direccion', c.direccion);
            sv('ciudad', c.ciudad);
            actualizarNumDoc();

            const tipo = parseInt(c.tipo_cliente);

            if (tipo === 1) {
                sv('nombre', c.nombre);
                sv('nombre_comercial_c', c.nombre_comercial);
                sv('correo', c.correo);
            }
            if (tipo === 2) {
                sv('nrc', c.nrc);
                sv('nombre_b', c.nombre);
                sv('nombre_comercial', c.nombre_comercial);
                sv('telefono', c.telefono);
                sv('correo_d', c.correo);
                sv('cod_actividad_economica', c.cod_actividad_economica);
                sv('fk_id_tipo_contribuyente', c.fk_id_tipo_contribuyente);
                sv('tipo_persona', c.tipo_persona);
                if (c.cod_departamento) {
                    sv('cod_departamento', c.cod_departamento);
                    cargarMunicipios(c.cod_departamento, 'cod_municipio', c.cod_municipio);
                }
            }
            if (tipo === 3) {
                sv('nombre', c.nombre);
                sv('nombre_comercial_c', c.nombre_comercial);
                sv('telefono_c', c.telefono);
                sv('correo', c.correo);
                sv('fk_id_pais', c.fk_id_pais);
            }
            if (tipo === 4) {
                sv('nombre', c.nombre);
                sv('telefono_f', c.telefono);
                sv('correo_f', c.correo);
                if (c.cod_departamento) {
                    sv('cod_departamento_f', c.cod_departamento);
                    cargarMunicipios(c.cod_departamento, 'cod_municipio_g', c.cod_municipio);
                }
            }
        }

        function sv(id, val) {
            const el = document.getElementById(id);
            if (el && val !== null && val !== undefined) el.value = val;
        }

        // ── Eventos ───────────────────────────────────────────────────────
        document.getElementById('tipo_cliente').addEventListener('change', ajustarCampos);
        document.getElementById('cod_tipo_documento').addEventListener('change', actualizarNumDoc);

        document.getElementById('cod_departamento').addEventListener('change', function() {
            this.value ? cargarMunicipios(this.value, 'cod_municipio') :
                (document.getElementById('cod_municipio').innerHTML = '<option value="">--</option>');
        });
        // ... todo tu JS existente ...

        document.getElementById('cod_departamento_f').addEventListener('change', function() {
            this.value ? cargarMunicipios(this.value, 'cod_municipio_g') :
                (document.getElementById('cod_municipio_g').innerHTML = '<option value="">--</option>');
        });

        document.querySelectorAll('.btn-eliminar').forEach(b => {
            b.addEventListener('click', e => {
                if (!confirm('¿Eliminar este cliente?')) e.preventDefault();
            });
        });

        ajustarCampos();

        // ── AQUÍ AGREGAS EL NUEVO BLOQUE ──────────────────────────────────
        document.getElementById('form-cliente').addEventListener('submit', function(e) {
            const tipo = parseInt(document.getElementById('tipo_cliente').value) || 0;

            // PHP recibe el ÚLTIMO campo con el mismo name en el DOM.
            // Últimos campos: nombre_b, nombre_comercial_c, telefono_f, correo_f, cod_departamento_f, cod_municipio_g
            // Antes de enviar copiamos el valor visible al último campo correspondiente.

            if (tipo === 1) {
                document.getElementById('nombre_b').value = document.getElementById('nombre').value;
                document.getElementById('correo_f').value = document.getElementById('correo').value;
            }

            if (tipo === 2) {
                // nombre_b ya es el campo visible y el último, no necesita copia
                document.getElementById('nombre_comercial_c').value = document.getElementById('nombre_comercial').value;
                document.getElementById('telefono_f').value = document.getElementById('telefono').value;
                document.getElementById('correo_f').value = document.getElementById('correo_d').value;
                document.getElementById('cod_departamento_f').value = document.getElementById('cod_departamento').value;
                document.getElementById('cod_municipio_g').value = document.getElementById('cod_municipio').value;
            }

            if (tipo === 3) {
                document.getElementById('nombre_b').value = document.getElementById('nombre').value;
                document.getElementById('telefono_f').value = document.getElementById('telefono_c').value;
                document.getElementById('correo_f').value = document.getElementById('correo').value;
            }

            if (tipo === 4) {
                document.getElementById('nombre_b').value = document.getElementById('nombre').value;
                // telefono_f, correo_f, cod_departamento_f, cod_municipio_g ya son los últimos ✓
            }
        });
        // ─────────────────────────────────────────────────────────────────
    </script>
    </script>
</body>

</html>