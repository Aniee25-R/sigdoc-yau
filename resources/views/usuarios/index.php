<!-- CSS del módulo -->
<link rel="stylesheet" href="/Muni-IA/public/assets/css/usuarios.css">

<!-- ═══ TOAST ═══ -->
<div id="usu-toast-wrap">
    <div id="usu-toast">
        <div id="usu-toast-icon" class="usu-toast-icon success"></div>
        <h5 id="usu-toast-title">Listo</h5>
        <p  id="usu-toast-text"></p>
        <div id="usu-toast-bar-wrap"><div id="usu-toast-bar"></div></div>
        <button id="usu-toast-btn">Aceptar</button>
    </div>
</div>

<!-- ═══ CONFIRM ═══ -->
<div id="usu-confirm-wrap">
    <div id="usu-confirm-box">
        <div id="usu-confirm-icon-wrap" class="usu-confirm-icon">
            <i id="usu-confirm-icon" class="fas fa-exclamation-triangle"></i>
        </div>
        <h5 id="usu-confirm-title">¿Confirmar?</h5>
        <p  id="usu-confirm-msg"></p>
        <div class="usu-confirm-btns">
            <button id="usu-confirm-cancel">
                <i class="fas fa-times me-1"></i>Cancelar
            </button>
            <button id="usu-confirm-ok">
                <i id="usu-confirm-ok-icon" class="fas fa-user-slash me-1"></i>
                <span id="usu-confirm-ok-text">Confirmar</span>
            </button>
        </div>
    </div>
</div>

<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-users"></i>Usuarios del Sistema</h1>
    <div class="header-actions">
        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalUsuario"
                onclick="abrirModalCrear()">
            <i class="fas fa-user-plus me-1"></i>Nuevo Usuario
        </button>
    </div>
</div>

<!-- ═══ TABS ACTIVOS / INACTIVOS ═══ -->
<div class="px-3 pb-4">

    <!-- Contadores -->
    <div class="d-flex gap-3 mb-3">
        <div class="usu-stat-pill active-pill">
            <i class="fas fa-circle-check me-1"></i>
            <span><?= count(array_filter($usuarios, fn($u) => $u['estado'] == 1)) ?> activos</span>
        </div>
        <div class="usu-stat-pill inactive-pill">
            <i class="fas fa-circle-xmark me-1"></i>
            <span><?= count(array_filter($usuarios, fn($u) => $u['estado'] == 0)) ?> inactivos</span>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav usu-tabs mb-3" id="usuTabs">
        <li class="nav-item">
            <button class="usu-tab active" id="tab-activos" onclick="cambiarTab('activos')">
                <i class="fas fa-users me-1"></i>Activos
            </button>
        </li>
        <li class="nav-item">
            <button class="usu-tab" id="tab-inactivos" onclick="cambiarTab('inactivos')">
                <i class="fas fa-user-slash me-1"></i>Inactivos
            </button>
        </li>
    </ul>

    <!-- ── TABLA ACTIVOS ── -->
    <div id="panel-activos" class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tablaActivos">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>DNI</th>
                            <th>Rol</th>
                            <th>Área</th>
                            <th class="text-center" style="width:110px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): if ($u['estado'] != 1) continue; ?>
                        <tr id="user-row-<?= $u['id'] ?>">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="usu-avatar">
                                        <?= mb_strtoupper(mb_substr($u['nombres'], 0, 1) . mb_substr($u['apellidos'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:.88rem">
                                            <?= htmlspecialchars($u['nombres'] . ' ' . $u['apellidos']) ?>
                                        </div>
                                        <div style="font-size:.74rem;color:#94a3b8">
                                            <?= htmlspecialchars($u['telefono'] ?? '—') ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:.84rem"><?= htmlspecialchars($u['email']) ?></td>
                            <td style="font-size:.84rem;font-family:monospace"><?= htmlspecialchars($u['dni']) ?></td>
                            <td><span class="badge bg-primary" style="font-size:.7rem"><?= htmlspecialchars($u['rol_nombre']) ?></span></td>
                            <td style="font-size:.83rem"><?= htmlspecialchars($u['area_nombre'] ?? '—') ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary" title="Editar"
                                        onclick="abrirModalEditar(<?= $u['id'] ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" title="Desactivar"
                                        onclick="desactivarUsuario(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['nombres'] . ' ' . $u['apellidos'])) ?>')">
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
            <?php $inactivos = array_filter($usuarios, fn($u) => $u['estado'] == 0); ?>
            <?php if (empty($inactivos)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-user-check fa-2x mb-2 d-block" style="color:#10b981"></i>
                <p class="mb-0">No hay usuarios inactivos</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tablaInactivos">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>DNI</th>
                            <th>Rol</th>
                            <th>Área</th>
                            <th class="text-center" style="width:140px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inactivos as $u): ?>
                        <tr id="user-row-<?= $u['id'] ?>" class="usu-row-inactivo">
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="usu-avatar usu-avatar-inactivo">
                                        <?= mb_strtoupper(mb_substr($u['nombres'], 0, 1) . mb_substr($u['apellidos'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:.88rem;color:#94a3b8;text-decoration:line-through">
                                            <?= htmlspecialchars($u['nombres'] . ' ' . $u['apellidos']) ?>
                                        </div>
                                        <div style="font-size:.74rem;color:#cbd5e1">
                                            <?= htmlspecialchars($u['telefono'] ?? '—') ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:.84rem;color:#94a3b8"><?= htmlspecialchars($u['email']) ?></td>
                            <td style="font-size:.84rem;font-family:monospace;color:#94a3b8"><?= htmlspecialchars($u['dni']) ?></td>
                            <td><span class="badge bg-secondary" style="font-size:.7rem"><?= htmlspecialchars($u['rol_nombre']) ?></span></td>
                            <td style="font-size:.83rem;color:#94a3b8"><?= htmlspecialchars($u['area_nombre'] ?? '—') ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-success" title="Reactivar usuario"
                                        onclick="reactivarUsuario(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['nombres'] . ' ' . $u['apellidos'])) ?>')">
                                    <i class="fas fa-user-check"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" title="Eliminar permanentemente"
                                        onclick="eliminarPermanente(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['nombres'] . ' ' . $u['apellidos'])) ?>')">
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

<!-- ═══ MODAL CREAR / EDITAR ═══ -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUsuarioTitle">
                    <i class="fas fa-user-plus me-2"></i>Nuevo Usuario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formUsuario" novalidate>
                <input type="hidden" name="id" id="userId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombres <span class="text-danger">*</span></label>
                            <input type="text" id="inputNombres" name="nombres" class="form-control" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" id="inputApellidos" name="apellidos" class="form-control" required maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" id="inputEmail" name="email" class="form-control" required maxlength="150">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">DNI <span class="text-danger">*</span></label>
                            <input type="text" id="inputDni" name="dni" class="form-control" required maxlength="8" minlength="8" pattern="\d{8}" inputmode="numeric">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" id="labelPassword">Contraseña <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" id="inputPassword" name="password" class="form-control" minlength="6" placeholder="Mín. 6 caracteres" autocomplete="new-password">
                                <button type="button" class="btn btn-secondary" onclick="togglePasswordUsu()">
                                    <i class="fas fa-eye" id="iconPasswordUsu"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" id="inputTelefono" name="telefono" class="form-control" maxlength="15" inputmode="tel">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Rol <span class="text-danger">*</span></label>
                            <select id="inputRol" name="rol_id" class="form-select" required>
                                <option value="">— Seleccionar —</option>
                                <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Área</label>
                            <select id="inputArea" name="area_id" class="form-select">
                                <option value="">Sin área</option>
                                <?php foreach ($areas as $a): ?>
                                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4" id="fieldEstado" style="display:none">
                            <label class="form-label">Estado</label>
                            <select id="inputEstado" name="estado" class="form-select">
                                <option value="1">✅ Activo</option>
                                <option value="0">❌ Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div id="modalUsuarioError" class="alert alert-danger mt-3 mb-0" style="display:none;font-size:.85rem"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarUsuario">
                        <i class="fas fa-save me-1"></i><span>Guardar Usuario</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ═══ SCRIPTS ═══ -->
<?php ob_start(); ?>
<script src="/Muni-IA/public/assets/js/usuarios.js"></script>
<script>
function togglePasswordUsu() {
    var inp  = document.getElementById('inputPassword');
    var icon = document.getElementById('iconPasswordUsu');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash','fa-eye');
    }
}

function cambiarTab(tab) {
    var btnActivos   = document.getElementById('tab-activos');
    var btnInactivos = document.getElementById('tab-inactivos');
    var panelActivos   = document.getElementById('panel-activos');
    var panelInactivos = document.getElementById('panel-inactivos');

    if (tab === 'activos') {
        btnActivos.classList.add('active');
        btnInactivos.classList.remove('active');
        panelActivos.style.display   = 'block';
        panelInactivos.style.display = 'none';
    } else {
        btnInactivos.classList.add('active');
        btnActivos.classList.remove('active');
        panelActivos.style.display   = 'none';
        panelInactivos.style.display = 'block';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    if (typeof $.fn.dataTable !== 'undefined') {
        $('#tablaActivos').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
            pageLength: 15, order: [[0,'asc']],
            columnDefs: [{ orderable: false, targets: [5] }]
        });
        var tablaInac = document.getElementById('tablaInactivos');
        if (tablaInac) {
            $('#tablaInactivos').DataTable({
                language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
                pageLength: 15, order: [[0,'asc']],
                columnDefs: [{ orderable: false, targets: [5] }]
            });
        }
    }
});
</script>
<?php $scripts = ob_get_clean(); ?>
