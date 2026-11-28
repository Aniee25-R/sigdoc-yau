<?php
$esNatural = ($ciudadano['tipo_persona'] === 'NATURAL');
$nombre = $esNatural
    ? trim(($ciudadano['nombres'] ?? '') . ' ' . ($ciudadano['ape_paterno'] ?? '') . ' ' . ($ciudadano['ape_materno'] ?? ''))
    : ($ciudadano['razon_social'] ?? '—');
$direccion = $ciudadano['direccion'] ?? $ciudadano['dir_juridica'] ?? null;
?>
<div class="modal-body p-0">
    <div class="row g-0">

        <!-- Columna izquierda: datos -->
        <div class="col-md-6 p-3 border-end">

            <!-- Avatar + nombre -->
            <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background:var(--gray-50)">
                <div style="width:48px;height:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:#fff;background:<?= $esNatural ? '#3b82f6' : '#6b7280' ?>;flex-shrink:0">
                    <i class="fas fa-<?= $esNatural ? 'user' : 'building' ?>"></i>
                </div>
                <div>
                    <div class="fw-bold" style="font-size:.95rem"><?= htmlspecialchars($nombre) ?></div>
                    <span class="badge bg-<?= $esNatural ? 'info' : 'secondary' ?>" style="font-size:.68rem">
                        <?= $esNatural ? 'Persona Natural' : 'Persona Jurídica' ?>
                    </span>
                </div>
            </div>

            <div class="row g-2">
                <!-- Documento -->
                <div class="col-6">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Documento</div>
                    <div class="fw-semibold" style="font-size:.88rem">
                        <span class="badge bg-secondary me-1"><?= $ciudadano['tipo_documento'] ?></span>
                        <?= htmlspecialchars($ciudadano['num_documento']) ?>
                    </div>
                </div>

                <?php if ($esNatural): ?>
                <!-- Nombres por separado -->
                <div class="col-12">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Apellido Paterno</div>
                    <div class="fw-semibold" style="font-size:.88rem"><?= htmlspecialchars($ciudadano['ape_paterno'] ?? '—') ?></div>
                </div>
                <div class="col-12">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Apellido Materno</div>
                    <div class="fw-semibold" style="font-size:.88rem"><?= htmlspecialchars($ciudadano['ape_materno'] ?? '—') ?></div>
                </div>
                <div class="col-12">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Nombres</div>
                    <div class="fw-semibold" style="font-size:.88rem"><?= htmlspecialchars($ciudadano['nombres'] ?? '—') ?></div>
                </div>

                <?php else: ?>
                <!-- Empresa -->
                <div class="col-12">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Razón Social</div>
                    <div class="fw-semibold" style="font-size:.88rem"><?= htmlspecialchars($ciudadano['razon_social'] ?? '—') ?></div>
                </div>
                <?php if (!empty($ciudadano['estado_sunat'])): ?>
                <div class="col-6">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Estado SUNAT</div>
                    <span class="badge bg-<?= strtoupper($ciudadano['estado_sunat']) === 'ACTIVO' ? 'success' : 'danger' ?>">
                        <?= htmlspecialchars($ciudadano['estado_sunat']) ?>
                    </span>
                </div>
                <?php endif; ?>
                <?php if (!empty($ciudadano['condicion'])): ?>
                <div class="col-6">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Condición</div>
                    <span class="badge bg-<?= strtoupper($ciudadano['condicion']) === 'HABIDO' ? 'success' : 'warning' ?>">
                        <?= htmlspecialchars($ciudadano['condicion']) ?>
                    </span>
                </div>
                <?php endif; ?>
                <?php endif; ?>

                <!-- Contacto -->
                <div class="col-6">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Email</div>
                    <div style="font-size:.85rem"><?= htmlspecialchars($ciudadano['email'] ?? '—') ?></div>
                </div>
                <div class="col-6">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">Teléfono</div>
                    <div style="font-size:.85rem"><?= htmlspecialchars($ciudadano['telefono'] ?? '—') ?></div>
                </div>

                <!-- Dirección -->
                <?php if ($direccion): ?>
                <div class="col-12">
                    <div style="font-size:.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase">
                        <i class="fas fa-map-marker-alt me-1"></i>Dirección
                    </div>
                    <div style="font-size:.85rem"><?= htmlspecialchars($direccion) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Columna derecha: trámites -->
        <div class="col-md-6 p-3">
            <h6 class="text-muted mb-3">
                <i class="fas fa-file-alt me-1"></i>Trámites Recientes
                <span class="badge bg-secondary ms-1"><?= count($tramites) ?></span>
            </h6>
            <?php if (count($tramites) > 0): ?>
            <div style="max-height:320px;overflow-y:auto">
                <?php foreach ($tramites as $t): ?>
                <?php
                $colores = ['APROBADO'=>'success','FINALIZADO'=>'success','PENDIENTE'=>'warning','OBSERVADO'=>'danger','DERIVADO'=>'info','EN_REVISION'=>'primary','RECHAZADO'=>'dark','ARCHIVADO'=>'secondary'];
                $col = $colores[$t['estado']] ?? 'secondary';
                ?>
                <div class="d-flex justify-content-between align-items-start p-2 mb-1 rounded-2" style="background:var(--gray-50);border:1px solid var(--gray-100)">
                    <div>
                        <div class="fw-semibold" style="font-size:.82rem"><?= htmlspecialchars($t['codigo_expediente']) ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?= htmlspecialchars($t['tipo_tramite']) ?> · <?= htmlspecialchars($t['area_actual']) ?></div>
                        <div class="text-muted" style="font-size:.7rem"><?= date('d/m/Y', strtotime($t['fecha_registro'])) ?></div>
                    </div>
                    <span class="badge bg-<?= $col ?>" style="font-size:.65rem"><?= $t['estado'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center text-muted py-4">
                <i class="fas fa-folder-open fa-2x mb-2 d-block" style="color:var(--gray-300)"></i>
                <p class="mb-0 small">Sin trámites registrados</p>
            </div>
            <?php endif; ?>
        </div>

    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
    <button type="button" class="btn btn-warning btn-sm"
            onclick="bootstrap.Modal.getInstance(document.getElementById('modalCiudadanoShow')).hide(); abrirModalEditarCiudadano(<?= (int)$ciudadano['id'] ?>)">
        <i class="fas fa-edit me-1"></i>Editar
    </button>
</div>
