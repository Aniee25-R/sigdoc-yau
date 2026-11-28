<div class="page-header">
    <h1><i class="fas fa-lock"></i>Permisos: <?= $rol['nombre'] ?></h1>
    <div class="header-actions">
        <a href="/Muni-IA/roles" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Volver</a>
    </div>
</div>

<div class="px-3">
    <div class="card">
        <div class="card-body">
            <form action="/Muni-IA/roles/<?= $rol['id'] ?>/permisos" method="POST">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Módulo</th><th>Acción</th><th class="text-center">Permitir</th></tr></thead>
                        <tbody>
                            <?php foreach ($permisos as $p): ?>
                            <tr>
                                <td><strong><?= $p['modulo'] ?></strong></td>
                                <td><?= $p['accion'] ?></td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-inline-block">
                                        <input class="form-check-input" type="checkbox" name="permisos[]" value="<?= $p['id'] ?>" <?= $p['tiene_permiso'] ? 'checked' : '' ?>>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary mt-3"><i class="fas fa-save me-1"></i>Guardar Permisos</button>
            </form>
        </div>
    </div>
</div>
