<div class="page-header">
    <h1><i class="fas fa-file-alt"></i><?= $rol === 'ALCALDIA' ? 'Consulta de Trámites' : ($rol === 'JEFE_AREA' ? 'Trámites del Área' : ($rol === 'PERSONAL_ADMIN' ? 'Mis Trámites' : 'Trámites')) ?></h1>
    <div class="header-actions">
        <?php if ($rol !== 'CIUDADANO'): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTramiteCrear" onclick="abrirModalTramiteCrear()">
            <i class="fas fa-plus me-1"></i>Nuevo Trámite
        </button>
        <?php endif; ?>
        <?php if ($alertas > 0): ?>
        <span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i> <?= $alertas ?> alertas</span>
        <?php endif; ?>
    </div>
</div>

<div class="px-3">
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Buscar</label>
                    <input type="text" name="buscar" class="form-control" placeholder="Expediente, ciudadano..." value="<?= $_GET['buscar'] ?? '' ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <?php foreach ($estados as $e): ?>
                        <option value="<?= $e ?>" <?= ($_GET['estado'] ?? '') === $e ? 'selected' : '' ?>><?= $e ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Prioridad</label>
                    <select name="prioridad" class="form-select">
                        <option value="">Todas</option>
                        <option value="ALTA" <?= ($_GET['prioridad'] ?? '') === 'ALTA' ? 'selected' : '' ?>>Alta</option>
                        <option value="MEDIA" <?= ($_GET['prioridad'] ?? '') === 'MEDIA' ? 'selected' : '' ?>>Media</option>
                        <option value="BAJA" <?= ($_GET['prioridad'] ?? '') === 'BAJA' ? 'selected' : '' ?>>Baja</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i>Filtrar</button>
                </div>
                <div class="col-md-3">
                    <a href="/Muni-IA/tramites" class="btn btn-secondary w-100"><i class="fas fa-undo me-1"></i>Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 datatable">
                    <thead><tr><th>Expediente</th><th>Tipo</th><th>Ciudadano</th><th>Área</th><th>Prioridad ML</th><th>Estado</th><th>Registro</th><th>Acciones</th></tr></thead>
                    <tbody>
                        <?php foreach ($tramites as $t): ?>
                        <tr>
                            <td><a href="#" class="fw-semibold" style="color:var(--primary);text-decoration:none" onclick="abrirModalTramiteShow(<?= $t['id'] ?>)"><?= $t['codigo_expediente'] ?></a></td>
                            <td><?= $t['tipo_tramite'] ?></td>
                            <td><?= htmlspecialchars(
                                $t['nombres']
                                    ? trim(($t['nombres'] ?? '') . ' ' . ($t['ape_paterno'] ?? '') . ' ' . ($t['ape_materno'] ?? ''))
                                    : ($t['razon_social'] ?? '')
                            ) ?></td>
                            <td><?= $t['area_actual'] ?></td>
                            <td><?php if ($t['prioridad_ml']): ?><span class="badge bg-<?= $t['prioridad_ml'] === 'ALTA' ? 'danger' : ($t['prioridad_ml'] === 'MEDIA' ? 'warning' : 'success') ?>"><?= $t['prioridad_ml'] ?></span><?php else: ?><span class="badge bg-secondary">Por definir</span><?php endif; ?></td>
                            <td><span class="badge bg-<?= $t['estado'] === 'APROBADO' || $t['estado'] === 'FINALIZADO' ? 'success' : ($t['estado'] === 'PENDIENTE' ? 'warning' : ($t['estado'] === 'OBSERVADO' ? 'danger' : 'info')) ?>"><?= $t['estado'] ?></span></td>
                            <td><?= date('d/m/Y', strtotime($t['fecha_registro'])) ?></td>
                            <td><button class="btn btn-sm btn-primary" onclick="abrirModalTramiteShow(<?= $t['id'] ?>)"><i class="fas fa-eye"></i></button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal CREAR Trámite -->
<div class="modal fade" id="modalTramiteCrear" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Registrar Trámite</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTramiteCrear">
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ciudadano <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" id="buscarDocCrear" class="form-control" placeholder="DNI o RUC">
                                <button type="button" class="btn btn-primary" onclick="buscarCiudadanoCrear()"><i class="fas fa-search"></i></button>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCiudadanoCrear"><i class="fas fa-plus"></i></button>
                            </div>
                            <input type="hidden" name="fk_ciudadano_id" id="ciudadanoIdCrear">
                            <div id="datosCiudadanoCrear" class="mt-2 text-muted small"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo Trámite <span class="text-danger">*</span></label>
                            <select name="fk_tipo_tramite_id" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <?php foreach ($tiposTramite as $t): ?>
                                <option value="<?= $t['id'] ?>" data-tiempo="<?= $t['tiempo_promedio_dias'] ?>" data-complejidad="<?= $t['complejidad_default'] ?>"><?= $t['codigo'] ?> - <?= $t['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Área Destino <span class="text-danger">*</span></label>
                            <select name="fk_area_actual_id" class="form-select" required>
                                <option value="">Seleccionar...</option>
                                <?php foreach ($areas as $a): ?>
                                <option value="<?= $a['id'] ?>"><?= $a['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label">Asunto <span class="text-danger">*</span></label>
                            <input type="text" name="asunto" class="form-control" required maxlength="300" placeholder="Resumen del trámite">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Complejidad</label>
                            <select name="complejidad" class="form-select">
                                <option value="1">Simple</option>
                                <option value="2">Media</option>
                                <option value="3">Compleja</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Prioridad</label>
                            <select name="prioridad_manual" class="form-select">
                                <option value="BAJA">Baja</option>
                                <option value="MEDIA" selected>Media</option>
                                <option value="ALTA">Alta</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div id="mlResultCrear" style="display:none" class="alert alert-info py-2 small"><strong><i class="fas fa-brain me-2"></i>Priorización ML:</strong> <span id="mlPrioridadCrear"></span> | <span id="mlTiempoCrear"></span></div>
                    <div id="modalTramiteError" class="alert alert-danger mt-2" style="display:none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnGuardarTramite"><i class="fas fa-save me-1"></i>Registrar Trámite</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Persona (creación rápida dentro del modal de trámite) -->
<div class="modal fade" id="modalCiudadanoCrear" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user me-2"></i>Registrar Persona</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCiudadanoCrear">
                <div class="modal-body">
                    <div class="mb-2">
                        <select name="tipo_persona" class="form-select form-select-sm" onchange="togglePersonaCrear()">
                            <option value="NATURAL">Persona Natural</option>
                            <option value="JURIDICA">Persona Jurídica</option>
                        </select>
                    </div>

                    <!-- Natural -->
                    <div id="formNaturalCrear">
                        <div class="row g-2 mb-2">
                            <div class="col-12">
                                <input type="text" name="nombres" class="form-control form-control-sm" placeholder="Nombres">
                            </div>
                            <div class="col-6">
                                <input type="text" name="ape_paterno" class="form-control form-control-sm" placeholder="Apellido Paterno">
                            </div>
                            <div class="col-6">
                                <input type="text" name="ape_materno" class="form-control form-control-sm" placeholder="Apellido Materno">
                            </div>
                        </div>
                    </div>

                    <!-- Jurídica -->
                    <div id="formJuridicaCrear" style="display:none">
                        <div class="mb-2">
                            <input type="text" name="razon_social" class="form-control form-control-sm" placeholder="Razón Social">
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <select name="tipo_documento" class="form-select form-select-sm">
                                <option value="DNI">DNI</option>
                                <option value="RUC">RUC</option>
                                <option value="CE">CE</option>
                            </select>
                        </div>
                        <div class="col-8">
                            <input type="text" name="num_documento" class="form-control form-control-sm" placeholder="N° Documento">
                        </div>
                    </div>
                    <div class="mb-2">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Email">
                    </div>
                    <div class="mb-2">
                        <input type="text" name="telefono" class="form-control form-control-sm" placeholder="Teléfono">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-save me-1"></i>Guardar y Seleccionar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal SHOW Trámite (carga vía AJAX) -->
<div class="modal fade" id="modalTramiteShow" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTramiteShowTitle"><i class="fas fa-file-alt me-2"></i>Cargando...</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div id="modalTramiteShowBody" class="p-0" style="min-height:300px;display:flex;align-items:center;justify-content:center">
                <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div>
            </div>
        </div>
    </div>
</div>

<script>
// Variables globales para el modal crear
var tipoTramiteIdCrear = 0;

function abrirModalTramiteCrear() {
    document.getElementById('formTramiteCrear').reset();
    document.getElementById('datosCiudadanoCrear').innerHTML = '';
    document.getElementById('ciudadanoIdCrear').value = '';
    document.getElementById('mlResultCrear').style.display = 'none';
    document.getElementById('modalTramiteError').style.display = 'none';
}

function buscarCiudadanoCrear() {
    var q = document.getElementById('buscarDocCrear').value;
    if (!q) return;
    var tipo = q.length === 11 ? 'ruc' : 'dni';
    if (q.length > 3 && isNaN(q)) tipo = 'nombre';

    fetch('/Muni-IA/ciudadanos/buscar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: 'q=' + encodeURIComponent(q) + '&tipo=' + encodeURIComponent(tipo)
    }).then(r => r.json()).then(function(data) {
        if (data.length === 1) {
            seleccionarCiudadanoCrear(data[0]);
        } else if (data.length > 1) {
            var html = '<div class="list-group">';
            data.forEach(function(c) {
                var nombre = c.nombres
                    ? (c.nombres + ' ' + (c.ape_paterno || '') + ' ' + (c.ape_materno || '')).trim()
                    : (c.razon_social || '');
                html += '<button type="button" class="list-group-item list-group-item-action" onclick="seleccionarCiudadanoCrear(' + JSON.stringify(c).replace(/"/g, "'") + ')">' + nombre + ' — ' + c.num_documento + '</button>';
            });
            html += '</div>';
            Swal.fire({ title: 'Seleccionar Persona', html: html, showConfirmButton: false });
        } else {
            Swal.fire({ title: 'No encontrado', text: '¿Registrar nuevo ciudadano?', icon: 'question', showCancelButton: true }).then(function(r) {
                if (r.isConfirmed) new bootstrap.Modal(document.getElementById('modalCiudadanoCrear')).show();
            });
        }
    });
}

function seleccionarCiudadanoCrear(c) {
    document.getElementById('ciudadanoIdCrear').value = c.id;
    document.getElementById('buscarDocCrear').value = c.num_documento;
    var nombre = c.nombres
        ? (c.nombres + ' ' + (c.ape_paterno || '') + ' ' + (c.ape_materno || '')).trim()
        : (c.razon_social || '');
    document.getElementById('datosCiudadanoCrear').innerHTML =
        '<strong>' + nombre + '</strong><br><small>' + c.tipo_documento + ': ' + c.num_documento + '</small>';
}

function togglePersonaCrear() {
    var val = document.querySelector('#formCiudadanoCrear [name=tipo_persona]').value;
    document.getElementById('formNaturalCrear').style.display = val === 'NATURAL' ? 'block' : 'none';
    document.getElementById('formJuridicaCrear').style.display = val === 'JURIDICA' ? 'block' : 'none';
}

// Submit ciudadano rápido
document.getElementById('formCiudadanoCrear').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = this.querySelector('button[type=submit]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';

    fetch('/Muni-IA/ciudadanos', {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(r => r.json()).then(function(res) {
        if (res.success) {
            bootstrap.Modal.getInstance(document.getElementById('modalCiudadanoCrear')).hide();
            fetch('/Muni-IA/ciudadanos/' + res.id, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(r2 => r2.json()).then(function(data) {
                if (data.html) {
                    var tmp = document.createElement('div');
                    tmp.innerHTML = data.html;
                    var nombre = data.nombre || (data.ciudadano ? (data.ciudadano.nombres || data.ciudadano.razon_social) : '');
                }
            });
            setTimeout(function() {
                fetch('/Muni-IA/ciudadanos/buscar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                    body: 'q=' + document.getElementById('buscarDocCrear').value + '&tipo=dni'
                }).then(r2 => r2.json()).then(function(d) {
                    if (d.length > 0) seleccionarCiudadanoCrear(d[0]);
                });
            }, 500);
        } else {
            Swal.fire('Error', res.message || 'Error al crear', 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i>Guardar y Seleccionar';
        }
    });
});

// Submit crear trámite
document.getElementById('formTramiteCrear').addEventListener('submit', function(e) {
    e.preventDefault();
    if (!document.getElementById('ciudadanoIdCrear').value) {
        Swal.fire('Error', 'Debe seleccionar un ciudadano', 'warning');
        return;
    }
    var btn = document.getElementById('btnGuardarTramite');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Registrando...';
    var errDiv = document.getElementById('modalTramiteError');
    errDiv.style.display = 'none';

    fetch('/Muni-IA/tramites', {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(r => r.json().catch(function() { return { success: false, error: 'Error inesperado' }; }))
    .then(function(res) {
        if (res.success) {
            bootstrap.Modal.getInstance(document.getElementById('modalTramiteCrear')).hide();
            Swal.fire('Registrado', 'Trámite ' + res.codigo + ' creado exitosamente', 'success').then(function() {
                location.reload();
            });
        } else {
            errDiv.textContent = res.error || 'Error al registrar';
            errDiv.style.display = 'block';
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i>Registrar Trámite';
        }
    });
});

// Auto-completar complejidad según tipo trámite
document.querySelector('#formTramiteCrear [name=fk_tipo_tramite_id]').addEventListener('change', function() {
    var opt = this.options[this.selectedIndex];
    if (opt.value) {
        document.querySelector('#formTramiteCrear [name=complejidad]').value = opt.getAttribute('data-complejidad') || '1';
    }
});

// Modal SHOW - ahora definido en tramite-actions.js
var tramiteShowActualId = null;
</script>
