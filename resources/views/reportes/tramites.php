<div class="page-header">
    <h1><i class="fas fa-file-alt"></i>Reporte de Trámites</h1>
    <div class="header-actions">
        <a href="/Muni-IA/reportes/exportar?tipo=tramites&formato=csv&desde=<?= $desde ?>&hasta=<?= $hasta ?>" class="btn btn-success btn-sm"><i class="fas fa-download me-1"></i>Exportar</a>
    </div>
</div>

<div class="px-3">
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label">Desde</label>
                    <input type="date" name="desde" class="form-control form-control-sm" value="<?= $desde ?>">
                </div>
                <div class="col-auto">
                    <label class="form-label">Hasta</label>
                    <input type="date" name="hasta" class="form-control form-control-sm" value="<?= $hasta ?>">
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0 datatable">
                    <thead><tr><th>Expediente</th><th>Tipo</th><th>Área</th><th>Ciudadano</th><th>Estado</th><th>Registro</th><th>Fin</th><th>Días</th></tr></thead>
                    <tbody>
                        <?php foreach ($tramites as $t): ?>
                        <tr>
                            <td><strong><?= $t['codigo_expediente'] ?></strong></td>
                            <td><?= $t['tipo_tramite'] ?></td>
                            <td><?= $t['area_nombre'] ?></td>
                            <td>
                                <?php
                                $nombreCiu = trim(($t['nombres'] ?? '') . ' ' . ($t['apellidos'] ?? ''));
                                echo $nombreCiu ? htmlspecialchars($nombreCiu) : '<span class="text-muted">—</span>';
                                ?>
                            </td>
                            <td><span class="badge bg-<?= $t['estado'] === 'APROBADO' || $t['estado'] === 'FINALIZADO' ? 'success' : ($t['estado'] === 'PENDIENTE' ? 'warning' : 'info') ?>"><?= $t['estado'] ?></span></td>
                            <td><?= date('d/m/Y', strtotime($t['fecha_registro'])) ?></td>
                            <td><?= $t['fecha_finalizacion'] ? date('d/m/Y', strtotime($t['fecha_finalizacion'])) : '-' ?></td>
                            <td><?php $start = new DateTime($t['fecha_registro']); $end = $t['fecha_finalizacion'] ? new DateTime($t['fecha_finalizacion']) : new DateTime(); echo $start->diff($end)->days; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
