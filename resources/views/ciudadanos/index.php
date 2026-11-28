<!-- CSS reutilizado del módulo usuarios para consistencia -->
<link rel="stylesheet" href="/Muni-IA/public/assets/css/usuarios.css">

<!-- ═══ TOAST (reutiliza estructura de usuarios) ═══ -->
<div id="ciu-toast-wrap" style="
    position:fixed;top:24px;right:24px;z-index:9999;
    width:340px;pointer-events:none;opacity:0;transform:translateY(-12px);
    transition:opacity .25s,transform .25s">
    <div style="background:#fff;border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,.15);padding:18px 20px 14px;pointer-events:all">
        <div id="ciu-toast-icon" style="font-size:1.4rem;margin-bottom:6px"></div>
        <div id="ciu-toast-title" style="font-weight:700;font-size:.95rem;color:#1e293b"></div>
        <div id="ciu-toast-text"  style="font-size:.82rem;color:#64748b;margin-top:3px"></div>
        <div style="height:3px;background:#e2e8f0;border-radius:2px;margin-top:10px;overflow:hidden">
            <div id="ciu-toast-bar" style="height:100%;background:#0c2e69;width:100%;border-radius:2px"></div>
        </div>
        <button id="ciu-toast-btn" style="margin-top:8px;font-size:.78rem;border:none;background:#0c2e69;color:#fff;border-radius:6px;padding:3px 12px;cursor:pointer">Aceptar</button>
    </div>
</div>

<!-- ═══ CONFIRM ═══ -->
<div id="ciu-confirm-wrap" style="
    position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:9998;
    display:flex;align-items:center;justify-content:center;
    opacity:0;pointer-events:none;transition:opacity .2s">
    <div style="background:#fff;border-radius:16px;padding:32px 28px 24px;max-width:400px;width:92%;box-shadow:0 20px 60px rgba(0,0,0,.2);text-align:center">
        <div id="ciu-confirm-icon-wrap" style="width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin:0 auto 14px"></div>
        <h5 id="ciu-confirm-title" style="font-size:1rem;font-weight:700;color:#1e293b;margin-bottom:8px"></h5>
        <p  id="ciu-confirm-msg"   style="font-size:.85rem;color:#475569;margin-bottom:20px"></p>
        <div style="display:flex;gap:10px;justify-content:center">
            <button id="ciu-confirm-cancel" style="flex:1;max-width:130px;padding:9px 0;border-radius:8px;border:1px solid #cbd5e1;background:#fff;font-size:.85rem;cursor:pointer;color:#475569">
                <i class="fas fa-times me-1"></i>Cancelar
            </button>
            <button id="ciu-confirm-ok" style="flex:1;max-width:170px;padding:9px 0;border-radius:8px;border:none;font-size:.85rem;cursor:pointer;color:#fff;font-weight:600">
                <i id="ciu-confirm-ok-icon" class="fas fa-check me-1"></i>
                <span id="ciu-confirm-ok-text">Confirmar</span>
            </button>
        </div>
    </div>
</div>

<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-address-book"></i>Ciudadanos Registrados</h1>
    <div class="header-actions">
        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalPersonaNatural" onclick="abrirModalNaturalCrear()">
            <i class="fas fa-user-plus me-1"></i>Ciudadano Natural
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPersonaJuridica" onclick="abrirModalJuridicaCrear()">
            <i class="fas fa-building me-1"></i>Ciudadano Jurídica
        </button>
    </div>
</div>

<div class="px-3 pb-4">

    <!-- Contadores -->
    <div class="d-flex gap-3 mb-3">
        <div class="usu-stat-pill active-pill">
            <i class="fas fa-circle-check me-1"></i>
            <span><?= count(array_filter($ciudadanos, fn($c) => $c['estado'] == 1)) ?> activos</span>
        </div>
        <div class="usu-stat-pill inactive-pill">
            <i class="fas fa-circle-xmark me-1"></i>
            <span><?= count(array_filter($ciudadanos, fn($c) => $c['estado'] == 0)) ?> inactivos</span>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav usu-tabs mb-3">
        <li class="nav-item">
            <button class="usu-tab active" id="tab-activos" onclick="cambiarTabCiu('activos')">
                <i class="fas fa-users me-1"></i>Activos
            </button>
        </li>
        <li class="nav-item">
            <button class="usu-tab" id="tab-inactivos" onclick="cambiarTabCiu('inactivos')">
                <i class="fas fa-user-slash me-1"></i>Inactivos
            </button>
        </li>
    </ul>

    <!-- Búsqueda -->
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <input type="text" id="buscarCiudadano" class="form-control"
                           placeholder="Buscar por nombre, DNI o RUC...">
                </div>
                <div class="col-md-2">
                    <select id="tipoBusqueda" class="form-select">
                        <option value="dni">DNI / CE</option>
                        <option value="ruc">RUC</option>
                        <option value="nombre">Nombre / Razón Social</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary" onclick="buscarCiudadano()">
                        <i class="fas fa-search me-1"></i>Buscar
                    </button>
                    <button class="btn btn-secondary ms-1" onclick="recargarTabla()">
                        <i class="fas fa-undo me-1"></i>Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ── TABLA ACTIVOS ── -->
    <div id="panel-activos" class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tablaCiudadanosActivos">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Documento</th>
                            <th>Nombre / Razón Social</th>
                            <th>Dirección</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th class="text-center" style="width:120px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyCiudadanos">
                        <?php foreach ($ciudadanos as $c): if ($c['estado'] != 1) continue; ?>
                        <?php
                        $nombre = $c['tipo_persona'] === 'NATURAL'
                            ? trim(($c['nombres'] ?? '') . ' ' . ($c['ape_paterno'] ?? '') . ' ' . ($c['ape_materno'] ?? ''))
                            : ($c['razon_social'] ?? '');
                        ?>
                        <tr id="ciu-row-<?= $c['id'] ?>">
                            <td>
                                <span class="badge bg-<?= $c['tipo_persona'] === 'NATURAL' ? 'info' : 'secondary' ?>">
                                    <?= $c['tipo_persona'] === 'NATURAL'
                                        ? '<i class="fas fa-user me-1"></i>Natural'
                                        : '<i class="fas fa-building me-1"></i>Jurídica' ?>
                                </span>
                            </td>
                            <td style="font-family:monospace;font-size:.84rem">
                                <span class="badge bg-secondary me-1"><?= $c['tipo_documento'] ?></span>
                                <?= htmlspecialchars($c['num_documento']) ?>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($nombre) ?></td>
                            <td style="font-size:.82rem;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"
                                title="<?= htmlspecialchars($c['direccion'] ?? '') ?>">
                                <?= htmlspecialchars($c['direccion'] ?? '—') ?>
                            </td>
                            <td style="font-size:.82rem"><?= htmlspecialchars($c['email'] ?? '—') ?></td>
                            <td style="font-size:.82rem"><?= htmlspecialchars($c['telefono'] ?? '—') ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary" title="Ver detalle"
                                        onclick="abrirModalCiudadanoShow(<?= $c['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" title="Editar"
                                        onclick="abrirModalEditarCiudadano(<?= $c['id'] ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-secondary" title="Desactivar"
                                        onclick="desactivarCiudadano(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($nombre)) ?>')">
                                    <i class="fas fa-user-slash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ── TABLA INACTIVOS ── -->
    <div id="panel-inactivos" class="card" style="display:none">
        <div class="card-body p-0">
            <?php $inactivosCiu = array_filter($ciudadanos, fn($c) => $c['estado'] == 0); ?>
            <?php if (empty($inactivosCiu)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-user-check fa-2x mb-2 d-block" style="color:#10b981"></i>
                <p class="mb-0">No hay personas inactivas</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tablaCiudadanosInactivos">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Documento</th>
                            <th>Nombre / Razón Social</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th class="text-center" style="width:140px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inactivosCiu as $c): ?>
                        <?php
                        $nombre = $c['tipo_persona'] === 'NATURAL'
                            ? trim(($c['nombres'] ?? '') . ' ' . ($c['ape_paterno'] ?? '') . ' ' . ($c['ape_materno'] ?? ''))
                            : ($c['razon_social'] ?? '');
                        ?>
                        <tr id="ciu-row-<?= $c['id'] ?>" style="opacity:.65">
                            <td>
                                <span class="badge bg-secondary">
                                    <?= $c['tipo_persona'] === 'NATURAL'
                                        ? '<i class="fas fa-user me-1"></i>Natural'
                                        : '<i class="fas fa-building me-1"></i>Jurídica' ?>
                                </span>
                            </td>
                            <td style="font-family:monospace;font-size:.84rem">
                                <span class="badge bg-secondary me-1"><?= $c['tipo_documento'] ?></span>
                                <?= htmlspecialchars($c['num_documento']) ?>
                            </td>
                            <td class="fw-semibold" style="text-decoration:line-through;color:#94a3b8">
                                <?= htmlspecialchars($nombre) ?>
                            </td>
                            <td style="font-size:.82rem;color:#94a3b8"><?= htmlspecialchars($c['email'] ?? '—') ?></td>
                            <td style="font-size:.82rem;color:#94a3b8"><?= htmlspecialchars($c['telefono'] ?? '—') ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-success" title="Reactivar"
                                        onclick="reactivarCiudadano(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($nombre)) ?>')">
                                    <i class="fas fa-user-check"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" title="Eliminar permanentemente"
                                        onclick="eliminarCiudadanoPermanente(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($nombre)) ?>')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div><!-- /px-3 -->

<!-- ══════════════════════════════════════════════════
     MODAL: PERSONA NATURAL (Crear / Editar)
══════════════════════════════════════════════════ -->
<div class="modal fade" id="modalPersonaNatural" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleModalNatural"><i class="fas fa-user me-2"></i>Registrar Persona Natural</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPersonaNatural">
                <input type="hidden" name="tipo_persona" value="NATURAL">
                <input type="hidden" name="tipo_documento" value="DNI">
                <input type="hidden" id="pnatId" value="">
                <div class="modal-body">

                    <!-- Búsqueda DNI (solo en modo crear) -->
                    <div id="pnatBusquedaBox" class="p-3 rounded-3 mb-3" style="background:#eff6ff;border:1px solid #bfdbfe">
                        <label class="form-label fw-semibold" style="color:#1d4ed8">
                            <i class="fas fa-search me-1"></i>Buscar por DNI (autocompletar)
                        </label>
                        <div class="input-group">
                            <select id="tipoDocNatural" class="form-select" style="max-width:90px">
                                <option value="DNI">DNI</option>
                                <option value="CE">CE</option>
                                <option value="PASAPORTE">PAS</option>
                            </select>
                            <input type="text" id="inputBuscarDni" class="form-control"
                                   placeholder="Ingrese 8 dígitos del DNI..." maxlength="8" inputmode="numeric">
                            <button type="button" class="btn btn-primary" id="btnBuscarDni" onclick="buscarDniApi()">
                                <i class="fas fa-search me-1"></i>Consultar
                            </button>
                        </div>
                        <div id="dniApiStatus" class="mt-2 small" style="display:none"></div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">N° Documento <span class="text-danger">*</span></label>
                            <input type="text" name="num_documento" id="pnatNumDoc" class="form-control" required maxlength="15">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Nombres <span class="text-danger">*</span></label>
                            <input type="text" name="nombres" id="pnatNombres" class="form-control" required maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellido Paterno <span class="text-danger">*</span></label>
                            <input type="text" name="ape_paterno" id="pnatApePaterno" class="form-control" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellido Materno</label>
                            <input type="text" name="ape_materno" id="pnatApeMaterno" class="form-control" maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="pnatEmail" class="form-control" maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="pnatTelefono" class="form-control" maxlength="15" inputmode="tel">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" id="pnatDireccion" class="form-control" maxlength="255">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Distrito</label>
                            <input type="text" name="distrito" id="pnatDistrito" class="form-control" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Provincia</label>
                            <input type="text" name="provincia" id="pnatProvincia" class="form-control" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Departamento</label>
                            <input type="text" name="departamento" id="pnatDepartamento" class="form-control" maxlength="100">
                        </div>
                        <input type="hidden" name="ubigeo" id="pnatUbigeo">
                    </div>

                    <div id="errorPersonaNatural" class="alert alert-danger mt-3 mb-0" style="display:none;font-size:.85rem"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info" id="btnGuardarNatural">
                        <i class="fas fa-save me-1"></i><span id="labelBtnNatural">Guardar Persona Natural</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════
     MODAL: PERSONA JURÍDICA (Crear / Editar)
══════════════════════════════════════════════════ -->
<div class="modal fade" id="modalPersonaJuridica" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titleModalJuridica"><i class="fas fa-building me-2"></i>Registrar Persona Jurídica</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPersonaJuridica">
                <input type="hidden" name="tipo_persona" value="JURIDICA">
                <input type="hidden" name="tipo_documento" value="RUC">
                <input type="hidden" id="pjurId" value="">
                <div class="modal-body">

                    <!-- Búsqueda RUC (solo en modo crear) -->
                    <div id="pjurBusquedaBox" class="p-3 rounded-3 mb-3" style="background:#f0fdf4;border:1px solid #bbf7d0">
                        <label class="form-label fw-semibold" style="color:#166534">
                            <i class="fas fa-search me-1"></i>Buscar por RUC (autocompletar)
                        </label>
                        <div class="input-group">
                            <input type="text" id="inputBuscarRuc" class="form-control"
                                   placeholder="Ingrese 11 dígitos del RUC..." maxlength="11" inputmode="numeric">
                            <button type="button" class="btn btn-success" id="btnBuscarRuc" onclick="buscarRucApi()">
                                <i class="fas fa-search me-1"></i>Consultar
                            </button>
                        </div>
                        <div id="rucApiStatus" class="mt-2 small" style="display:none"></div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">RUC <span class="text-danger">*</span></label>
                            <input type="text" name="num_documento" id="pjurNumDoc" class="form-control" required maxlength="11" inputmode="numeric">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Razón Social <span class="text-danger">*</span></label>
                            <input type="text" name="razon_social" id="pjurRazonSocial" class="form-control" required maxlength="250">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Estado SUNAT</label>
                            <input type="text" name="estado_sunat" id="pjurEstado" class="form-control" maxlength="50" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Condición</label>
                            <input type="text" name="condicion" id="pjurCondicion" class="form-control" maxlength="50" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="pjurTelefono" class="form-control" maxlength="15">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="pjurEmail" class="form-control" maxlength="150">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" id="pjurDireccion" class="form-control" maxlength="255">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Distrito</label>
                            <input type="text" name="distrito" id="pjurDistrito" class="form-control" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Provincia</label>
                            <input type="text" name="provincia" id="pjurProvincia" class="form-control" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Departamento</label>
                            <input type="text" name="departamento" id="pjurDepartamento" class="form-control" maxlength="100">
                        </div>
                        <input type="hidden" name="ubigeo" id="pjurUbigeo">
                    </div>

                    <div id="errorPersonaJuridica" class="alert alert-danger mt-3 mb-0" style="display:none;font-size:.85rem"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarJuridica">
                        <i class="fas fa-save me-1"></i><span id="labelBtnJuridica">Guardar Persona Jurídica</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal SHOW (detalle) -->
<div class="modal fade" id="modalCiudadanoShow" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCiudadanoShowTitle">
                    <i class="fas fa-user me-2"></i>Detalle
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div id="modalCiudadanoShowBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/* ════════════════════════════════════════════════════
   TOAST
════════════════════════════════════════════════════ */
var _ciuToastTimer = null;
function ciuToast(opts) {
    var wrap  = document.getElementById('ciu-toast-wrap');
    var icon  = document.getElementById('ciu-toast-icon');
    var title = document.getElementById('ciu-toast-title');
    var text  = document.getElementById('ciu-toast-text');
    var bar   = document.getElementById('ciu-toast-bar');
    var btn   = document.getElementById('ciu-toast-btn');
    var icons = { success:'✅', error:'❌', warning:'⚠️', info:'⏳' };
    icon.textContent  = icons[opts.type] || '✅';
    title.textContent = opts.title || 'Listo';
    text.innerHTML    = opts.text  || '';
    btn.style.background = opts.btnColor || '#0c2e69';
    var dur = opts.duration || 3000;
    bar.style.transition = 'none'; bar.style.width = '100%';
    wrap.style.opacity = '1'; wrap.style.transform = 'translateY(0)'; wrap.style.pointerEvents = 'all';
    requestAnimationFrame(function(){
        requestAnimationFrame(function(){
            bar.style.transition = 'width ' + dur + 'ms linear'; bar.style.width = '0%';
        });
    });
    if (_ciuToastTimer) clearTimeout(_ciuToastTimer);
    _ciuToastTimer = setTimeout(function(){ closeCiuToast(opts.onClose); }, dur);
    btn.onclick = function(){ clearTimeout(_ciuToastTimer); closeCiuToast(opts.onClose); };
}
function closeCiuToast(cb) {
    var wrap = document.getElementById('ciu-toast-wrap');
    wrap.style.opacity = '0'; wrap.style.transform = 'translateY(-12px)'; wrap.style.pointerEvents = 'none';
    if (typeof cb === 'function') setTimeout(cb, 200);
}

/* ════════════════════════════════════════════════════
   CONFIRM
════════════════════════════════════════════════════ */
function ciuConfirm(opts, onOk) {
    var wrap   = document.getElementById('ciu-confirm-wrap');
    var iconW  = document.getElementById('ciu-confirm-icon-wrap');
    document.getElementById('ciu-confirm-title').textContent    = opts.title   || '¿Confirmar?';
    document.getElementById('ciu-confirm-msg').innerHTML        = opts.html    || '¿Deseas continuar?';
    document.getElementById('ciu-confirm-ok-text').textContent  = opts.okText  || 'Confirmar';
    document.getElementById('ciu-confirm-ok-icon').className    = 'fas ' + (opts.okIcon || 'fa-check') + ' me-1';
    document.getElementById('ciu-confirm-ok').style.background  = opts.okColor || '#ef4444';
    iconW.style.background = opts.iconBg    || '#fef3c7';
    iconW.style.color      = opts.iconColor || '#d97706';
    iconW.innerHTML        = '<i class="fas ' + (opts.icon || 'fa-exclamation-triangle') + '"></i>';
    wrap.style.opacity = '1'; wrap.style.pointerEvents = 'all';
    document.getElementById('ciu-confirm-ok').onclick     = function(){ wrap.style.opacity='0'; wrap.style.pointerEvents='none'; onOk(); };
    document.getElementById('ciu-confirm-cancel').onclick = function(){ wrap.style.opacity='0'; wrap.style.pointerEvents='none'; };
}

/* ════════════════════════════════════════════════════
   TABS
════════════════════════════════════════════════════ */
function cambiarTabCiu(tab) {
    var eActivos   = document.getElementById('panel-activos');
    var eInactivos = document.getElementById('panel-inactivos');
    var tActivos   = document.getElementById('tab-activos');
    var tInactivos = document.getElementById('tab-inactivos');
    if (tab === 'activos') {
        eActivos.style.display = 'block'; eInactivos.style.display = 'none';
        tActivos.classList.add('active'); tInactivos.classList.remove('active');
    } else {
        eActivos.style.display = 'none'; eInactivos.style.display = 'block';
        tInactivos.classList.add('active'); tActivos.classList.remove('active');
    }
}

/* ════════════════════════════════════════════════════
   BÚSQUEDA INTERNA
════════════════════════════════════════════════════ */
function buscarCiudadano() {
    var q    = document.getElementById('buscarCiudadano').value.trim();
    var tipo = document.getElementById('tipoBusqueda').value;
    if (!q) { recargarTabla(); return; }
    fetch('/Muni-IA/ciudadanos/buscar', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},
        body:'q=' + encodeURIComponent(q) + '&tipo=' + encodeURIComponent(tipo)
    }).then(function(r){ return r.json(); }).then(renderTabla);
}

function recargarTabla() {
    document.getElementById('buscarCiudadano').value = '';
    window.location.reload();
}

function renderTabla(data) {
    var tbody = document.getElementById('tbodyCiudadanos');
    if (!data.length) { tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Sin resultados</td></tr>'; return; }
    tbody.innerHTML = data.map(function(c) {
        var nombre = c.tipo_persona === 'NATURAL'
            ? ((c.nombres||'')+' '+(c.ape_paterno||'')+' '+(c.ape_materno||'')).trim()
            : (c.razon_social||'');
        var badge = c.tipo_persona === 'NATURAL'
            ? '<span class="badge bg-info"><i class="fas fa-user me-1"></i>Natural</span>'
            : '<span class="badge bg-secondary"><i class="fas fa-building me-1"></i>Jurídica</span>';
        var safeNombre = escHtml(nombre);
        return '<tr id="ciu-row-'+c.id+'">' +
            '<td>'+badge+'</td>' +
            '<td style="font-family:monospace;font-size:.84rem"><span class="badge bg-secondary me-1">'+c.tipo_documento+'</span>'+escHtml(c.num_documento)+'</td>' +
            '<td class="fw-semibold">'+safeNombre+'</td>' +
            '<td style="font-size:.82rem">'+escHtml(c.direccion||'—')+'</td>' +
            '<td style="font-size:.82rem">'+escHtml(c.email||'—')+'</td>' +
            '<td style="font-size:.82rem">'+escHtml(c.telefono||'—')+'</td>' +
            '<td class="text-center">' +
                '<button class="btn btn-sm btn-primary" title="Ver" onclick="abrirModalCiudadanoShow('+c.id+')"><i class="fas fa-eye"></i></button> ' +
                '<button class="btn btn-sm btn-warning" title="Editar" onclick="abrirModalEditarCiudadano('+c.id+')"><i class="fas fa-edit"></i></button> ' +
                '<button class="btn btn-sm btn-secondary" title="Desactivar" onclick="desactivarCiudadano('+c.id+',\''+safeNombre.replace(/'/g,"\\'")+'\')" ><i class="fas fa-user-slash"></i></button>' +
            '</td>' +
        '</tr>';
    }).join('');
}

function escHtml(str) {
    var d = document.createElement('div');
    d.appendChild(document.createTextNode(str||''));
    return d.innerHTML;
}

/* ════════════════════════════════════════════════════
   MODAL CREAR NATURAL
════════════════════════════════════════════════════ */
function abrirModalNaturalCrear() {
    document.getElementById('pnatId').value = '';
    document.getElementById('titleModalNatural').innerHTML = '<i class="fas fa-user-plus me-2"></i>Registrar Persona Natural';
    document.getElementById('labelBtnNatural').textContent = 'Guardar Persona Natural';
    document.getElementById('pnatBusquedaBox').style.display = 'block';
    document.getElementById('pnatNumDoc').readOnly = false;
    document.getElementById('formPersonaNatural').reset();
    document.getElementById('dniApiStatus').style.display = 'none';
    document.getElementById('errorPersonaNatural').style.display = 'none';
}

/* ════════════════════════════════════════════════════
   MODAL EDITAR CIUDADANO
════════════════════════════════════════════════════ */
function abrirModalEditarCiudadano(id) {
    fetch('/Muni-IA/ciudadanos/' + id + '/editar', { headers:{'X-Requested-With':'XMLHttpRequest'} })
    .then(function(r){ return r.json(); })
    .then(function(p) {
        if (!p || !p.id) { ciuToast({type:'error',title:'Error',text:'No se cargaron los datos.',btnColor:'#ef4444'}); return; }

        if (p.tipo_persona === 'NATURAL') {
            document.getElementById('pnatId').value           = p.id;
            document.getElementById('titleModalNatural').innerHTML = '<i class="fas fa-user-edit me-2"></i>Editar Persona Natural';
            document.getElementById('labelBtnNatural').textContent = 'Actualizar';
            document.getElementById('pnatBusquedaBox').style.display = 'none';
            document.getElementById('errorPersonaNatural').style.display = 'none';

            document.getElementById('pnatNumDoc').value      = p.num_documento || '';
            document.getElementById('pnatNumDoc').readOnly   = true;
            document.getElementById('pnatNombres').value     = p.nombres       || '';
            document.getElementById('pnatApePaterno').value  = p.ape_paterno   || '';
            document.getElementById('pnatApeMaterno').value  = p.ape_materno   || '';
            document.getElementById('pnatEmail').value       = p.email         || '';
            document.getElementById('pnatTelefono').value    = p.telefono      || '';
            document.getElementById('pnatDireccion').value   = p.direccion     || '';
            document.getElementById('pnatDistrito').value    = p.distrito      || '';
            document.getElementById('pnatProvincia').value   = p.provincia     || '';
            document.getElementById('pnatDepartamento').value= p.departamento  || '';
            document.getElementById('pnatUbigeo').value      = p.ubigeo        || '';

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPersonaNatural')).show();
        } else {
            document.getElementById('pjurId').value            = p.id;
            document.getElementById('titleModalJuridica').innerHTML = '<i class="fas fa-building me-2"></i>Editar Persona Jurídica';
            document.getElementById('labelBtnJuridica').textContent = 'Actualizar';
            document.getElementById('pjurBusquedaBox').style.display = 'none';
            document.getElementById('errorPersonaJuridica').style.display = 'none';

            document.getElementById('pjurNumDoc').value       = p.num_documento   || '';
            document.getElementById('pjurNumDoc').readOnly    = true;
            document.getElementById('pjurRazonSocial').value  = p.razon_social    || '';
            document.getElementById('pjurEstado').value       = p.estado_sunat    || '';
            document.getElementById('pjurCondicion').value    = p.condicion       || '';
            document.getElementById('pjurEmail').value        = p.email           || '';
            document.getElementById('pjurTelefono').value     = p.telefono        || '';
            document.getElementById('pjurDireccion').value    = p.pj_direccion    || '';
            document.getElementById('pjurDistrito').value     = p.pj_distrito     || '';
            document.getElementById('pjurProvincia').value    = p.pj_provincia    || '';
            document.getElementById('pjurDepartamento').value = p.pj_departamento || '';
            document.getElementById('pjurUbigeo').value       = p.pj_ubigeo       || '';

            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPersonaJuridica')).show();
        }
    })
    .catch(function(){ ciuToast({type:'error',title:'Error de conexión',text:'',btnColor:'#ef4444'}); });
}

/* ════════════════════════════════════════════════════
   MODAL CREAR JURÍDICA
════════════════════════════════════════════════════ */
function abrirModalJuridicaCrear() {
    document.getElementById('pjurId').value = '';
    document.getElementById('titleModalJuridica').innerHTML = '<i class="fas fa-building me-2"></i>Registrar Persona Jurídica';
    document.getElementById('labelBtnJuridica').textContent = 'Guardar Persona Jurídica';
    document.getElementById('pjurBusquedaBox').style.display = 'block';
    document.getElementById('pjurNumDoc').readOnly = false;
    document.getElementById('formPersonaJuridica').reset();
    document.getElementById('rucApiStatus').style.display = 'none';
    document.getElementById('errorPersonaJuridica').style.display = 'none';
}

/* ════════════════════════════════════════════════════
   SUBMIT NATURAL
════════════════════════════════════════════════════ */
document.getElementById('formPersonaNatural').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn    = document.getElementById('btnGuardarNatural');
    var errDiv = document.getElementById('errorPersonaNatural');
    var id     = document.getElementById('pnatId').value;
    errDiv.style.display = 'none';
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando…';

    var url = id ? '/Muni-IA/ciudadanos/' + id : '/Muni-IA/ciudadanos';

    fetch(url, {
        method:'POST', body: new FormData(this),
        headers:{'X-Requested-With':'XMLHttpRequest'}
    })
    .then(function(r){ return r.json().catch(function(){ return {success:false,message:'Error inesperado'}; }); })
    .then(function(res) {
        btn.disabled  = false;
        btn.innerHTML = '<i class="fas fa-save me-1"></i><span id="labelBtnNatural">' + (id ? 'Actualizar' : 'Guardar Persona Natural') + '</span>';
        if (res.success) {
            bootstrap.Modal.getInstance(document.getElementById('modalPersonaNatural')).hide();
            ciuToast({ type:'success', title: id ? '¡Actualizado!' : '¡Registrado!', text: res.message || '', duration:2200, onClose: function(){ location.reload(); } });
        } else {
            errDiv.textContent = res.message || 'Error al guardar';
            errDiv.style.display = 'block';
        }
    });
});

/* ════════════════════════════════════════════════════
   SUBMIT JURÍDICA
════════════════════════════════════════════════════ */
document.getElementById('formPersonaJuridica').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn    = document.getElementById('btnGuardarJuridica');
    var errDiv = document.getElementById('errorPersonaJuridica');
    var id     = document.getElementById('pjurId').value;
    errDiv.style.display = 'none';
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando…';

    var url = id ? '/Muni-IA/ciudadanos/' + id : '/Muni-IA/ciudadanos';

    fetch(url, {
        method:'POST', body: new FormData(this),
        headers:{'X-Requested-With':'XMLHttpRequest'}
    })
    .then(function(r){ return r.json().catch(function(){ return {success:false,message:'Error inesperado'}; }); })
    .then(function(res) {
        btn.disabled  = false;
        btn.innerHTML = '<i class="fas fa-save me-1"></i><span id="labelBtnJuridica">' + (id ? 'Actualizar' : 'Guardar Persona Jurídica') + '</span>';
        if (res.success) {
            bootstrap.Modal.getInstance(document.getElementById('modalPersonaJuridica')).hide();
            ciuToast({ type:'success', title: id ? '¡Actualizado!' : '¡Registrado!', text: res.message || '', duration:2200, onClose: function(){ location.reload(); } });
        } else {
            errDiv.textContent = res.message || 'Error al guardar';
            errDiv.style.display = 'block';
        }
    });
});

/* ════════════════════════════════════════════════════
   DESACTIVAR
════════════════════════════════════════════════════ */
function desactivarCiudadano(id, nombre) {
    ciuConfirm({
        title: '¿Desactivar persona?',
        html:  '<strong>' + escHtml(nombre) + '</strong> quedará inactiva.<br><small style="color:#64748b">Podrá reactivarla desde la pestaña Inactivos.</small>',
        okText: 'Desactivar', okIcon: 'fa-user-slash', okColor: '#f59e0b',
        icon: 'fa-user-slash', iconBg: '#fef3c7', iconColor: '#d97706'
    }, function() {
        ciuToast({type:'info', title:'Procesando…', text:'', duration:30000});
        fetch('/Muni-IA/ciudadanos/' + id + '/desactivar', {
            method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}
        })
        .then(function(r){ return r.json(); })
        .then(function(res) {
            if (res.success) {
                ciuToast({type:'success', title:'Persona desactivada', text:res.message||'', duration:2200, onClose:function(){ location.reload(); }});
            } else {
                ciuToast({type:'error', title:'Error', text:res.message, btnColor:'#ef4444', duration:4000});
            }
        })
        .catch(function(){ ciuToast({type:'error', title:'Error de conexión', text:'', btnColor:'#ef4444', duration:4000}); });
    });
}

/* ════════════════════════════════════════════════════
   REACTIVAR
════════════════════════════════════════════════════ */
function reactivarCiudadano(id, nombre) {
    ciuConfirm({
        title: '¿Reactivar persona?',
        html:  '<strong>' + escHtml(nombre) + '</strong> volverá a estar activa.',
        okText: 'Reactivar', okIcon: 'fa-user-check', okColor: '#10b981',
        icon: 'fa-user-check', iconBg: '#dcfce7', iconColor: '#16a34a'
    }, function() {
        ciuToast({type:'info', title:'Procesando…', text:'', duration:30000});
        fetch('/Muni-IA/ciudadanos/' + id + '/reactivar', {
            method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}
        })
        .then(function(r){ return r.json(); })
        .then(function(res) {
            if (res.success) {
                ciuToast({type:'success', title:'¡Persona reactivada!', text:res.message||'', duration:2200, onClose:function(){ location.reload(); }});
            } else {
                ciuToast({type:'error', title:'Error', text:res.message, btnColor:'#ef4444', duration:4000});
            }
        })
        .catch(function(){ ciuToast({type:'error', title:'Error de conexión', text:'', btnColor:'#ef4444', duration:4000}); });
    });
}

/* ════════════════════════════════════════════════════
   ELIMINAR PERMANENTE
════════════════════════════════════════════════════ */
function eliminarCiudadanoPermanente(id, nombre) {
    ciuConfirm({
        title: '⚠️ Eliminar permanentemente',
        html:  'Esto borrará para siempre el registro de <strong>' + escHtml(nombre) + '</strong>.<br>' +
               '<span style="color:#ef4444;font-weight:600;font-size:.85rem">Esta acción NO se puede deshacer.</span>',
        okText: 'Eliminar para siempre', okIcon: 'fa-trash-alt', okColor: '#ef4444',
        icon: 'fa-trash-alt', iconBg: '#fee2e2', iconColor: '#ef4444'
    }, function() {
        ciuToast({type:'info', title:'Eliminando…', text:'', duration:30000});
        fetch('/Muni-IA/ciudadanos/' + id + '/destruir', {
            method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}
        })
        .then(function(r){ return r.json(); })
        .then(function(res) {
            if (res.success) {
                var row = document.getElementById('ciu-row-' + id);
                if (row) { row.style.opacity='0'; setTimeout(function(){ row.remove(); }, 300); }
                ciuToast({type:'success', title:'¡Eliminado!', text:res.message||'', duration:2500});
            } else {
                ciuToast({type:'error', title:'Error', text:res.message, btnColor:'#ef4444', duration:4000});
            }
        })
        .catch(function(){ ciuToast({type:'error', title:'Error de conexión', text:'', btnColor:'#ef4444', duration:4000}); });
    });
}

/* ════════════════════════════════════════════════════
   MODAL DETALLE (show)
════════════════════════════════════════════════════ */
function abrirModalCiudadanoShow(id) {
    var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCiudadanoShow'));
    var body  = document.getElementById('modalCiudadanoShowBody');
    body.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>';
    modal.show();
    fetch('/Muni-IA/ciudadanos/' + id, { headers:{'X-Requested-With':'XMLHttpRequest'} })
    .then(function(r){ return r.json(); })
    .then(function(res) {
        if (res.html) {
            body.innerHTML = res.html;
            document.getElementById('modalCiudadanoShowTitle').innerHTML = '<i class="fas fa-user me-2"></i>Detalle del Ciudadano';
        } else {
            body.innerHTML = '<div class="p-4 text-center text-muted">Error al cargar</div>';
        }
    }).catch(function() {
        body.innerHTML = '<div class="p-4 text-center text-muted">Error de conexión</div>';
    });
}

/* ════════════════════════════════════════════════════
   API DNI
════════════════════════════════════════════════════ */
function buscarDniApi() {
    var dni    = document.getElementById('inputBuscarDni').value.replace(/\D/g,'');
    var tipoDoc= document.getElementById('tipoDocNatural').value;
    var status = document.getElementById('dniApiStatus');
    var btn    = document.getElementById('btnBuscarDni');
    if (dni.length !== 8) {
        status.style.display = 'block'; status.style.color = '#ef4444';
        status.textContent = 'Ingrese exactamente 8 dígitos.'; return;
    }
    document.querySelector('#formPersonaNatural [name="tipo_documento"]').value = tipoDoc;
    status.style.display = 'block'; status.style.color = '#2563eb';
    status.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Consultando RENIEC…';
    btn.disabled = true;
    fetch('/Muni-IA/ciudadanos/api/dni?dni=' + encodeURIComponent(dni), { headers:{'X-Requested-With':'XMLHttpRequest'} })
    .then(function(r){ return r.json(); })
    .then(function(res) {
        btn.disabled = false;
        if (res.success) {
            document.getElementById('pnatNumDoc').value       = res.num_documento;
            document.getElementById('pnatNombres').value      = res.nombres;
            document.getElementById('pnatApePaterno').value   = res.ape_paterno;
            document.getElementById('pnatApeMaterno').value   = res.ape_materno;
            document.getElementById('pnatDireccion').value    = res.direccion    || '';
            document.getElementById('pnatDistrito').value     = res.distrito     || '';
            document.getElementById('pnatProvincia').value    = res.provincia    || '';
            document.getElementById('pnatDepartamento').value = res.departamento || '';
            document.getElementById('pnatUbigeo').value       = res.ubigeo       || '';
            status.style.color = '#16a34a';
            status.innerHTML = '<i class="fas fa-check-circle me-1"></i>Datos cargados correctamente desde RENIEC.';
        } else {
            status.style.color = '#ef4444';
            status.innerHTML = '<i class="fas fa-times-circle me-1"></i>' + (res.error || 'No encontrado');
        }
    })
    .catch(function(){ btn.disabled=false; status.style.color='#ef4444'; status.textContent='Error de conexión.'; });
}

/* ════════════════════════════════════════════════════
   API RUC
════════════════════════════════════════════════════ */
function buscarRucApi() {
    var ruc    = document.getElementById('inputBuscarRuc').value.replace(/\D/g,'');
    var status = document.getElementById('rucApiStatus');
    var btn    = document.getElementById('btnBuscarRuc');
    if (ruc.length !== 11) {
        status.style.display = 'block'; status.style.color = '#ef4444';
        status.textContent = 'Ingrese exactamente 11 dígitos del RUC.'; return;
    }
    status.style.display = 'block'; status.style.color = '#2563eb';
    status.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Consultando SUNAT…';
    btn.disabled = true;
    fetch('/Muni-IA/ciudadanos/api/ruc?ruc=' + encodeURIComponent(ruc), { headers:{'X-Requested-With':'XMLHttpRequest'} })
    .then(function(r){ return r.json(); })
    .then(function(res) {
        btn.disabled = false;
        if (res.success) {
            document.getElementById('pjurNumDoc').value       = res.num_documento;
            document.getElementById('pjurRazonSocial').value  = res.razon_social  || '';
            document.getElementById('pjurEstado').value       = res.estado_sunat  || '';
            document.getElementById('pjurCondicion').value    = res.condicion     || '';
            document.getElementById('pjurDireccion').value    = res.direccion     || '';
            document.getElementById('pjurDistrito').value     = res.distrito      || '';
            document.getElementById('pjurProvincia').value    = res.provincia     || '';
            document.getElementById('pjurDepartamento').value = res.departamento  || '';
            document.getElementById('pjurUbigeo').value       = res.ubigeo        || '';
            status.style.color = '#16a34a';
            status.innerHTML = '<i class="fas fa-check-circle me-1"></i>' +
                escHtml(res.razon_social) +
                (res.estado_sunat ? ' &nbsp;·&nbsp; <strong>'+escHtml(res.estado_sunat)+'</strong>' : '') +
                (res.condicion    ? ' / '+escHtml(res.condicion) : '');
        } else {
            status.style.color = '#ef4444';
            status.innerHTML = '<i class="fas fa-times-circle me-1"></i>' + (res.error || 'No encontrado');
        }
    })
    .catch(function(){ btn.disabled=false; status.style.color='#ef4444'; status.textContent='Error de conexión.'; });
}

/* ════════════════════════════════════════════════════
   EVENTOS
════════════════════════════════════════════════════ */
document.getElementById('inputBuscarDni').addEventListener('keydown', function(e){ if(e.key==='Enter'){e.preventDefault();buscarDniApi();} });
document.getElementById('inputBuscarRuc').addEventListener('keydown', function(e){ if(e.key==='Enter'){e.preventDefault();buscarRucApi();} });

document.addEventListener('DOMContentLoaded', function() {
    if (typeof $.fn.dataTable !== 'undefined') {
        var opts = { language:{ url:'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' }, pageLength:15,
                     columnDefs:[{orderable:false,targets:[-1]}] };
        if (document.getElementById('tablaCiudadanosActivos').querySelector('tbody tr')) {
            $('#tablaCiudadanosActivos').DataTable(opts);
        }
        var tablaInac = document.getElementById('tablaCiudadanosInactivos');
        if (tablaInac && tablaInac.querySelector('tbody tr')) {
            $('#tablaCiudadanosInactivos').DataTable(opts);
        }
    }
});
</script>
