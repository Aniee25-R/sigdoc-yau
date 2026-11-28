<div class="page-header">
    <h1><i class="fas fa-shield-alt"></i>Roles y Permisos</h1>
    <div class="header-actions">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRol" onclick="abrirModalRolCrear()">
            <i class="fas fa-plus me-1"></i>Nuevo Rol
        </button>
    </div>
</div>

<div class="px-3">
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 datatable" id="tablaRoles">
                    <thead><tr><th>Rol</th><th>Descripción</th><th>Total Usuarios</th><th style="width:180px">Acciones</th></tr></thead>
                    <tbody>
                        <?php foreach ($roles as $r): ?>
                        <tr id="rol-row-<?= $r['id'] ?>">
                            <td><strong><?= $r['nombre'] ?></strong></td>
                            <td><?= $r['descripcion'] ?? '-' ?></td>
                            <td><span class="badge bg-primary"><?= $r['total_usuarios'] ?? 0 ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="abrirModalRolEditar(<?= $r['id'] ?>)" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="/Muni-IA/roles/<?= $r['id'] ?>/permisos" class="btn btn-sm btn-primary" title="Permisos">
                                    <i class="fas fa-lock"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rol -->
<div class="modal fade" id="modalRol" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRolTitle"><i class="fas fa-plus-circle me-2"></i>Nuevo Rol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formRol">
                <input type="hidden" name="id" id="rolId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Rol <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" id="inputRolNombre" class="form-control" required placeholder="Ej: SUPERVISOR">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" id="inputRolDesc" class="form-control" rows="2" placeholder="Propósito del rol"></textarea>
                    </div>
                    <div id="modalRolError" class="alert alert-danger" style="display:none"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarRol"><i class="fas fa-save me-1"></i>Guardar Rol</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let editandoRol = false;

function abrirModalRolCrear() {
    editandoRol = false;
    document.getElementById('modalRolTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Nuevo Rol';
    document.getElementById('formRol').reset();
    document.getElementById('rolId').value = '';
    document.getElementById('modalRolError').style.display = 'none';
    document.getElementById('btnGuardarRol').innerHTML = '<i class="fas fa-save me-1"></i>Guardar Rol';
}

function abrirModalRolEditar(id) {
    editandoRol = true;
    document.getElementById('modalRolTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Editar Rol';
    document.getElementById('modalRolError').style.display = 'none';
    document.getElementById('btnGuardarRol').innerHTML = '<i class="fas fa-save me-1"></i>Actualizar Rol';

    fetch('/Muni-IA/roles/' + id + '/editar', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(rol => {
            if (!rol || !rol.id) return;
            document.getElementById('rolId').value = rol.id;
            document.getElementById('inputRolNombre').value = rol.nombre;
            document.getElementById('inputRolDesc').value = rol.descripcion || '';
            new bootstrap.Modal(document.getElementById('modalRol')).show();
        });
}

document.getElementById('formRol').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnGuardarRol');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';
    const errDiv = document.getElementById('modalRolError');
    errDiv.style.display = 'none';

    const id = document.getElementById('rolId').value;
    const url = id ? '/Muni-IA/roles/' + id : '/Muni-IA/roles';
    const formData = new FormData(this);

    fetch(url, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json().catch(() => ({ success: false, message: 'Error inesperado' })))
        .then(res => {
            if (res.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalRol')).hide();
                location.reload();
            } else {
                errDiv.textContent = res.message || 'Error al guardar';
                errDiv.style.display = 'block';
                btn.disabled = false;
                btn.innerHTML = id ? '<i class="fas fa-save me-1"></i>Actualizar Rol' : '<i class="fas fa-save me-1"></i>Guardar Rol';
            }
        });
});
</script>
