<?php
// ─── Helpers locales ─────────────────────────────────────
$estadoClases = [
    'APROBADO'   => 'success',
    'FINALIZADO' => 'success',
    'PENDIENTE'  => 'warning',
    'OBSERVADO'  => 'danger',
    'DERIVADO'   => 'info',
    'EN_REVISION'=> 'primary',
    'RECHAZADO'  => 'dark',
    'ARCHIVADO'  => 'secondary',
];
$ec = $estadoClases[$tramite['estado']] ?? 'secondary';

// Nombre del ciudadano — usa apellidos separados de personas_naturales
$nombreCiudadano = $tramite['tipo_persona'] === 'NATURAL'
    ? trim(($tramite['nombres'] ?? '') . ' ' . ($tramite['ape_paterno'] ?? '') . ' ' . ($tramite['ape_materno'] ?? ''))
    : ($tramite['razon_social'] ?? '—');

// Nombre del usuario registrador
$nombreRegistrador = trim(($tramite['reg_nombres'] ?? '') . ' ' . ($tramite['reg_apellidos'] ?? ''));
$nombreRegistrador = $nombreRegistrador ?: '—';

// Nombre del usuario asignado
$nombreAsignado = trim(($tramite['asig_nombres'] ?? '') . ' ' . ($tramite['asig_apellidos'] ?? ''));
$nombreAsignado = $nombreAsignado ?: null;

// Etiquetas de complejidad (1-3 según schema)
$complejidadLabel = ['1' => 'Simple', '2' => 'Media', '3' => 'Compleja'];
$complejidadTexto = $complejidadLabel[$tramite['complejidad']] ?? $tramite['complejidad'];

// Prioridad ML con color
$prioridadMl   = $tramite['prioridad_ml'] ?? null;
$prioridadColor = $prioridadMl === 'ALTA' ? 'danger' : ($prioridadMl === 'MEDIA' ? 'warning' : 'success');

// Probabilidad de retraso (viene como decimal 0-1 del DB)
$probRetraso = isset($tramite['probabilidad_retraso']) && $tramite['probabilidad_retraso'] > 0
    ? (float)$tramite['probabilidad_retraso']
    : null;
// Si viene como porcentaje (>1) lo normalizamos
if ($probRetraso !== null && $probRetraso > 1) {
    $probRetraso = $probRetraso / 100;
}
?>

<div class="tramite-show">

    <!-- ═══ HEADER ═══ -->
    <div class="d-flex align-items-center justify-content-between px-3 py-3 border-bottom bg-white">
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-2"
                 style="width:44px;height:44px;background:var(--primary);color:#fff;font-size:1.2rem;flex-shrink:0">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="mb-0 fw-bold" style="color:var(--primary)"><?= htmlspecialchars($tramite['codigo_expediente']) ?></h5>
                    <span class="badge bg-<?= $ec ?> px-2 py-1" style="font-size:0.72rem"><?= $tramite['estado'] ?></span>
                    <?php if ($prioridadMl): ?>
                    <span class="badge bg-<?= $prioridadColor ?> px-2 py-1" style="font-size:0.72rem">
                        <i class="fas fa-robot me-1"></i><?= $prioridadMl ?>
                    </span>
                    <?php endif; ?>
                    <?php if ($tramite['alerta_retraso']): ?>
                    <span class="badge bg-danger px-2 py-1" style="font-size:0.72rem">
                        <i class="fas fa-exclamation-triangle me-1"></i>Alerta retraso
                    </span>
                    <?php endif; ?>
                </div>
                <small class="text-muted">
                    <i class="fas fa-calendar-alt me-1"></i>
                    Registrado el <?= date('d/m/Y \a \l\a\s H:i', strtotime($tramite['fecha_registro'])) ?>
                    &nbsp;·&nbsp;
                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($nombreCiudadano) ?>
                </small>
            </div>
        </div>
    </div>

    <!-- ═══ TABS ═══ -->
    <ul class="nav nav-tabs px-3 pt-2" id="showTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#show-general" type="button" role="tab">
                <i class="fas fa-info-circle me-1"></i>General
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#show-ciudadano" type="button" role="tab">
                <i class="fas fa-user me-1"></i>Ciudadano
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#show-seguimiento" type="button" role="tab">
                <i class="fas fa-history me-1"></i>Seguimiento
                <span class="badge bg-secondary ms-1" style="font-size:0.6rem"><?= count($seguimiento) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#show-documentos" type="button" role="tab">
                <i class="fas fa-paperclip me-1"></i>Documentos
                <?php if (count($documentos) > 0): ?>
                <span class="badge bg-primary ms-1" style="font-size:0.6rem"><?= count($documentos) ?></span>
                <?php endif; ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#show-acciones" type="button" role="tab">
                <i class="fas fa-tasks me-1"></i>Acciones
            </button>
        </li>
    </ul>

    <div class="tab-content px-3 pb-3 pt-3" id="showTabsContent">

        <!-- ══════════════════════════════════════
             TAB 1: GENERAL
        ══════════════════════════════════════ -->
        <div class="tab-pane fade show active" id="show-general" role="tabpanel">

            <!-- Ruta del trámite -->
            <div class="mb-3 p-3 rounded-3" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-route" style="color:var(--primary);font-size:0.85rem"></i>
                    <span style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--gray-500)">
                        Ruta del Trámite
                    </span>
                </div>

                <?php if (count($rutaAreas) > 0): ?>
                <div class="d-flex align-items-center flex-wrap gap-1">
                    <?php foreach ($rutaAreas as $i => $r):
                        $esActual = ($i === count($rutaAreas) - 1);
                        // Nombre de quien derivó (puede ser null)
                        $quienDerivó = !empty($r['nombres']) ? htmlspecialchars($r['nombres']) : 'Sistema';
                    ?>
                    <div class="d-flex align-items-center gap-1">
                        <div class="d-flex align-items-center justify-content-center rounded-2"
                             style="width:28px;height:28px;background:<?= $esActual ? 'var(--primary)' : '#16a34a' ?>;color:#fff;font-size:0.65rem;flex-shrink:0"
                             title="<?= $esActual ? 'Área actual' : 'Derivado por: ' . $quienDerivó ?>">
                            <i class="fas fa-<?= $esActual ? 'map-pin' : 'check' ?>"></i>
                        </div>
                        <div>
                            <div style="font-size:0.75rem;font-weight:<?= $esActual ? '700' : '500' ?>;color:<?= $esActual ? 'var(--primary)' : 'var(--gray-600)' ?>;white-space:nowrap">
                                <?= htmlspecialchars($r['area_nombre'] ?? '—') ?>
                            </div>
                            <div style="font-size:0.58rem;color:var(--gray-400);white-space:nowrap">
                                <?= $quienDerivó ?> · <?= date('d/m/Y', strtotime($r['fecha_ingreso'])) ?>
                            </div>
                        </div>
                        <?php if (!$esActual): ?>
                        <i class="fas fa-chevron-right mx-1" style="font-size:0.5rem;color:var(--gray-300)"></i>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="d-flex align-items-center gap-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2"
                         style="width:28px;height:28px;background:var(--primary);color:#fff;font-size:0.65rem">
                        <i class="fas fa-map-pin"></i>
                    </div>
                    <div>
                        <div style="font-size:0.75rem;font-weight:700;color:var(--primary)"><?= htmlspecialchars($tramite['area_actual']) ?></div>
                        <div style="font-size:0.58rem;color:var(--gray-400)">Área de registro inicial</div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Datos principales: 2 columnas -->
            <div class="row g-2 mb-2">

                <!-- Tipo de trámite -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Tipo de Trámite</span>
                        <span class="info-value">
                            <?= htmlspecialchars($tramite['tipo_tramite']) ?>
                            <span class="badge bg-secondary ms-1" style="font-size:0.65rem"><?= htmlspecialchars($tramite['tipo_codigo']) ?></span>
                        </span>
                    </div>
                </div>

                <!-- Área actual -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Área Actual</span>
                        <span class="info-value">
                            <i class="fas fa-building me-1" style="color:var(--primary);font-size:0.8rem"></i>
                            <?= htmlspecialchars($tramite['area_actual']) ?>
                        </span>
                    </div>
                </div>

                <!-- Asunto (ancho completo) -->
                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Asunto / Descripción</span>
                        <span class="info-value"><?= htmlspecialchars($tramite['asunto']) ?></span>
                        <?php if (!empty($tramite['descripcion'])): ?>
                        <p class="mb-0 mt-1 small text-muted"><?= htmlspecialchars($tramite['descripcion']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Registrado por -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Registrado por</span>
                        <span class="info-value">
                            <i class="fas fa-user-edit me-1" style="color:var(--primary);font-size:0.8rem"></i>
                            <?= htmlspecialchars($nombreRegistrador) ?>
                        </span>
                        <span style="font-size:0.7rem;color:var(--gray-400)">
                            <?= date('d/m/Y H:i', strtotime($tramite['fecha_registro'])) ?>
                        </span>
                    </div>
                </div>

                <!-- Asignado a -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:<?= $nombreAsignado ? '#f0fdf4' : 'var(--gray-50)' ?>;border:1px solid <?= $nombreAsignado ? '#bbf7d0' : 'var(--gray-200)' ?>">
                        <span class="info-label">Asignado a</span>
                        <?php if ($nombreAsignado): ?>
                        <span class="info-value">
                            <i class="fas fa-user-check me-1" style="color:#16a34a;font-size:0.8rem"></i>
                            <?= htmlspecialchars($nombreAsignado) ?>
                        </span>
                        <?php if ($tramite['fecha_asignacion']): ?>
                        <span style="font-size:0.7rem;color:var(--gray-400)">
                            Asignado el <?= date('d/m/Y H:i', strtotime($tramite['fecha_asignacion'])) ?>
                        </span>
                        <?php endif; ?>
                        <?php else: ?>
                        <span class="info-value muted">
                            <i class="fas fa-user-slash me-1" style="font-size:0.8rem"></i>Sin asignar
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Complejidad -->
                <div class="col-md-3 col-6">
                    <div class="p-3 rounded-3 h-100 text-center" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Complejidad</span>
                        <?php
                        $compColors = ['1'=>'success','2'=>'warning','3'=>'danger'];
                        $cc = $compColors[$tramite['complejidad']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $cc ?> mt-1" style="font-size:0.78rem">
                            <?= $complejidadTexto ?>
                        </span>
                    </div>
                </div>

                <!-- Prioridad manual -->
                <div class="col-md-3 col-6">
                    <div class="p-3 rounded-3 h-100 text-center" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Prioridad manual</span>
                        <?php
                        $pm = $tramite['prioridad_manual'] ?? 'MEDIA';
                        $pmColor = $pm === 'ALTA' ? 'danger' : ($pm === 'MEDIA' ? 'warning' : 'success');
                        ?>
                        <span class="badge bg-<?= $pmColor ?> mt-1" style="font-size:0.78rem"><?= $pm ?></span>
                    </div>
                </div>

                <!-- Veces derivado -->
                <div class="col-md-3 col-6">
                    <div class="p-3 rounded-3 h-100 text-center" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Veces derivado</span>
                        <span class="info-value fw-bold" style="font-size:1.3rem;color:var(--primary)">
                            <?= (int)($tramite['veces_derivado'] ?? 0) ?>
                        </span>
                    </div>
                </div>

                <!-- Veces observado -->
                <div class="col-md-3 col-6">
                    <div class="p-3 rounded-3 h-100 text-center" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Veces observado</span>
                        <span class="info-value fw-bold" style="font-size:1.3rem;color:<?= (int)($tramite['veces_observado'] ?? 0) > 0 ? '#d97706' : 'var(--gray-600)' ?>">
                            <?= (int)($tramite['veces_observado'] ?? 0) ?>
                        </span>
                    </div>
                </div>

                <!-- Fecha vencimiento -->
                <?php
                $hoy = new DateTime();
                $vencimiento = $tramite['fecha_vencimiento'] ? new DateTime($tramite['fecha_vencimiento']) : null;
                $vencido = $vencimiento && $vencimiento < $hoy && !in_array($tramite['estado'], ['APROBADO','RECHAZADO','ARCHIVADO','FINALIZADO']);
                ?>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:<?= $vencido ? '#fef2f2' : 'var(--gray-50)' ?>;border:1px solid <?= $vencido ? '#fecaca' : 'var(--gray-200)' ?>">
                        <span class="info-label">Fecha de Vencimiento</span>
                        <?php if ($vencimiento): ?>
                        <span class="info-value <?= $vencido ? 'text-danger' : '' ?>">
                            <i class="fas fa-calendar<?= $vencido ? '-times' : '-check' ?> me-1"></i>
                            <?= $vencimiento->format('d/m/Y') ?>
                            <?php if ($vencido): ?>
                            <span class="badge bg-danger ms-1" style="font-size:0.62rem">VENCIDO</span>
                            <?php endif; ?>
                        </span>
                        <?php else: ?>
                        <span class="info-value muted"><i class="fas fa-minus me-1"></i>No definida</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tiempo estimado -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Tiempo Estimado (ML)</span>
                        <?php if ($tramite['tiempo_estimado_dias']): ?>
                        <span class="info-value">
                            <i class="fas fa-clock me-1" style="color:var(--primary)"></i>
                            <?= (int)$tramite['tiempo_estimado_dias'] ?> días hábiles
                        </span>
                        <?php else: ?>
                        <span class="info-value muted"><i class="fas fa-minus me-1"></i>Sin estimación</span>
                        <?php endif; ?>
                    </div>
                </div>

            </div><!-- /row datos principales -->

            <!-- Barra de probabilidad de retraso -->
            <?php if ($probRetraso !== null): ?>
            <div class="p-3 rounded-3 mb-2" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                <?php
                $pct = round($probRetraso * 100);
                $rColor = $probRetraso > 0.7 ? 'danger' : ($probRetraso > 0.4 ? 'warning' : 'success');
                ?>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:var(--gray-500)">
                        <i class="fas fa-exclamation-circle me-1 text-<?= $rColor ?>"></i>Probabilidad de Retraso (ML)
                    </span>
                    <span class="fw-bold text-<?= $rColor ?>"><?= $pct ?>%</span>
                </div>
                <div class="retraso-bar">
                    <div class="fill bg-<?= $rColor ?>" style="width:<?= $pct ?>%"></div>
                </div>
                <div class="mt-1" style="font-size:0.68rem;color:var(--gray-400)">
                    <?php if ($probRetraso > 0.7): ?>
                    <i class="fas fa-triangle-exclamation text-danger me-1"></i>Riesgo alto — se recomienda atención prioritaria.
                    <?php elseif ($probRetraso > 0.4): ?>
                    <i class="fas fa-circle-info text-warning me-1"></i>Riesgo moderado — monitorear avance.
                    <?php else: ?>
                    <i class="fas fa-circle-check text-success me-1"></i>Riesgo bajo — trámite dentro del plazo normal.
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Card ML -->
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background:#eef2ff;border:1px solid #c7d2fe">
                <div class="d-flex align-items-center justify-content-center rounded-2"
                     style="width:38px;height:38px;background:var(--primary);color:#fff;flex-shrink:0;font-size:0.9rem">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold mb-1" style="font-size:0.8rem;color:var(--primary)">
                        Análisis de Inteligencia Artificial
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <div>
                            <span class="info-label" style="display:inline">Prioridad ML:</span>
                            <?php if ($prioridadMl): ?>
                            <span class="badge bg-<?= $prioridadColor ?> ms-1"><?= $prioridadMl ?></span>
                            <?php else: ?>
                            <span class="text-muted small ms-1">Sin clasificar</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="info-label" style="display:inline">Tiempo estimado:</span>
                            <span class="fw-semibold ms-1 small">
                                <?= $tramite['tiempo_estimado_dias'] ? (int)$tramite['tiempo_estimado_dias'] . ' días' : '—' ?>
                            </span>
                        </div>
                        <div>
                            <span class="info-label" style="display:inline">Prioridad manual:</span>
                            <span class="badge bg-<?= $pmColor ?> ms-1" style="font-size:0.62rem"><?= $pm ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /tab general -->

        <!-- ══════════════════════════════════════
             TAB 2: CIUDADANO
        ══════════════════════════════════════ -->
        <div class="tab-pane fade" id="show-ciudadano" role="tabpanel">

            <?php
            $esNatural = ($tramite['tipo_persona'] === 'NATURAL');
            $nombreCiud = $esNatural
                ? trim(($tramite['nombres'] ?? '') . ' ' . ($tramite['ape_paterno'] ?? '') . ' ' . ($tramite['ape_materno'] ?? ''))
                : ($tramite['razon_social'] ?? '—');
            ?>

            <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-3" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                <div class="citizen-avatar">
                    <i class="fas fa-<?= $esNatural ? 'user' : 'building' ?>"></i>
                </div>
                <div>
                    <div class="fw-bold" style="font-size:1rem"><?= htmlspecialchars($nombreCiud) ?></div>
                    <div class="d-flex gap-2 flex-wrap mt-1">
                        <span class="badge bg-primary" style="font-size:0.68rem">
                            <?= $tramite['tipo_documento'] ?>: <?= htmlspecialchars($tramite['num_documento']) ?>
                        </span>
                        <span class="badge bg-<?= $esNatural ? 'info' : 'warning' ?>" style="font-size:0.68rem">
                            <?= $tramite['tipo_persona'] ?>
                        </span>
                    </div>
                </div>
            </div>

            <div class="row g-2">
                <?php if ($esNatural): ?>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Apellido Paterno</span>
                        <span class="info-value"><?= htmlspecialchars($tramite['ape_paterno'] ?? '—') ?></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Apellido Materno</span>
                        <span class="info-value"><?= htmlspecialchars($tramite['ape_materno'] ?? '—') ?></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Nombres</span>
                        <span class="info-value"><?= htmlspecialchars($tramite['nombres'] ?? '—') ?></span>
                    </div>
                </div>
                <?php else: ?>
                <div class="col-12">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label">Razón Social</span>
                        <span class="info-value"><?= htmlspecialchars($tramite['razon_social'] ?? '—') ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label"><i class="fas fa-envelope me-1"></i>Correo Electrónico</span>
                        <?php if (!empty($tramite['c_email'])): ?>
                        <a href="mailto:<?= htmlspecialchars($tramite['c_email']) ?>" class="info-value" style="color:var(--primary);text-decoration:none">
                            <?= htmlspecialchars($tramite['c_email']) ?>
                        </a>
                        <?php else: ?>
                        <span class="info-value muted">No registrado</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label"><i class="fas fa-phone me-1"></i>Teléfono</span>
                        <?php if (!empty($tramite['c_telefono'])): ?>
                        <a href="tel:<?= htmlspecialchars($tramite['c_telefono']) ?>" class="info-value" style="color:var(--primary);text-decoration:none">
                            <?= htmlspecialchars($tramite['c_telefono']) ?>
                        </a>
                        <?php else: ?>
                        <span class="info-value muted">No registrado</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-12">
                    <div class="p-3 rounded-3" style="background:var(--gray-50);border:1px solid var(--gray-200)">
                        <span class="info-label"><i class="fas fa-map-marker-alt me-1"></i>Dirección</span>
                        <span class="info-value"><?= !empty($tramite['direccion']) ? htmlspecialchars($tramite['direccion']) : '<span class="info-value muted">No registrada</span>' ?></span>
                    </div>
                </div>
            </div>

        </div><!-- /tab ciudadano -->

        <!-- ══════════════════════════════════════
             TAB 3: SEGUIMIENTO
        ══════════════════════════════════════ -->
        <div class="tab-pane fade" id="show-seguimiento" role="tabpanel">

            <?php if (count($seguimiento) > 0): ?>
            <div class="timeline-scroll" style="max-height:340px;overflow-y:auto;padding-right:4px">
                <?php foreach ($seguimiento as $s):
                    $dotClass = match($s['accion']) {
                        'REGISTRO'    => 'primary',
                        'FINALIZACION'=> 'success',
                        'OBSERVACION' => 'danger',
                        'DERIVACION'  => 'info',
                        'ASIGNACION'  => 'warning',
                        default       => 'secondary'
                    };
                    $dotIcon = match($s['accion']) {
                        'REGISTRO'    => 'fa-plus',
                        'FINALIZACION'=> 'fa-flag-checkered',
                        'OBSERVACION' => 'fa-exclamation',
                        'DERIVACION'  => 'fa-share',
                        'ASIGNACION'  => 'fa-user-check',
                        default       => 'fa-circle'
                    };
                    $nombreSeg = trim(($s['nombres'] ?? '') . ' ' . ($s['apellidos'] ?? ''));
                ?>
                <div class="timeline-item">
                    <div class="timeline-dot <?= $dotClass ?>">
                        <i class="fas <?= $dotIcon ?>" style="font-size:0.55rem"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="fw-bold" style="font-size:0.82rem"><?= $s['accion'] ?></span>
                                <?php if ($s['estado_anterior'] && $s['estado_nuevo']): ?>
                                <span class="ms-2" style="font-size:0.7rem;color:var(--gray-400)">
                                    <?= $s['estado_anterior'] ?>
                                    <i class="fas fa-arrow-right mx-1" style="font-size:0.55rem"></i>
                                    <span class="fw-semibold text-<?= $estadoClases[$s['estado_nuevo']] ?? 'secondary' ?>"><?= $s['estado_nuevo'] ?></span>
                                </span>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted text-nowrap" style="font-size:0.68rem">
                                <?= date('d/m/Y H:i', strtotime($s['created_at'])) ?>
                            </small>
                        </div>
                        <?php if (!empty($s['descripcion'])): ?>
                        <p class="mb-1 mt-1 small" style="color:var(--gray-600)"><?= htmlspecialchars($s['descripcion']) ?></p>
                        <?php endif; ?>
                        <div class="d-flex flex-wrap gap-2 mt-1" style="font-size:0.7rem;color:var(--gray-400)">
                            <?php if ($nombreSeg): ?>
                            <span><i class="fas fa-user me-1"></i><?= htmlspecialchars($nombreSeg) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($s['area_nombre'])): ?>
                            <span><i class="fas fa-building me-1"></i><?= htmlspecialchars($s['area_nombre']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-history fa-2x mb-2 d-block"></i>
                <p class="mb-0 small">Sin movimientos registrados aún</p>
            </div>
            <?php endif; ?>

        </div><!-- /tab seguimiento -->

        <!-- ══════════════════════════════════════
             TAB 4: DOCUMENTOS
        ══════════════════════════════════════ -->
        <div class="tab-pane fade" id="show-documentos" role="tabpanel">

            <?php if (count($documentos) > 0): ?>
            <div class="d-flex flex-column gap-2 mb-3" style="max-height:220px;overflow-y:auto">
                <?php foreach ($documentos as $d): ?>
                <div class="doc-item">
                    <div class="doc-icon"><i class="fas fa-file-alt"></i></div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="doc-name"><?= htmlspecialchars($d['nombre_original']) ?></div>
                        <div class="doc-meta">
                            <?= number_format($d['tamano_bytes'] / 1024, 1) ?> KB
                            <span class="badge bg-secondary ms-1" style="font-size:0.6rem"><?= $d['tipo_documento'] ?></span>
                            <span class="ms-1" style="font-size:0.6rem;color:var(--gray-400)">
                                <?= date('d/m/Y', strtotime($d['created_at'])) ?>
                                <?php if (!empty($d['nombres'])): ?>
                                · <?= htmlspecialchars($d['nombres']) ?>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <a href="/Muni-IA/documentos/<?= $d['id'] ?>/descargar"
                       class="btn btn-sm btn-outline-primary flex-shrink-0"
                       title="Descargar <?= htmlspecialchars($d['nombre_original']) ?>">
                        <i class="fas fa-download"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-3 text-muted mb-3">
                <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                <p class="mb-0 small">No hay documentos adjuntos</p>
            </div>
            <?php endif; ?>

            <hr class="my-2">
            <form id="formDocumento" enctype="multipart/form-data">
                <label class="form-label small fw-semibold text-muted">
                    <i class="fas fa-upload me-1"></i>Adjuntar nuevo documento
                </label>
                <div class="input-group">
                    <input type="file" name="archivo" class="form-control form-control-sm" required
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.xls,.xlsx">
                    <select name="tipo_documento" class="form-select form-select-sm" style="max-width:130px">
                        <option value="SOLICITUD">Solicitud</option>
                        <option value="INFORME">Informe</option>
                        <option value="RESOLUCION">Resolución</option>
                        <option value="OFICIO">Oficio</option>
                        <option value="MEMORANDUM">Memorándum</option>
                        <option value="DECLARACION">Declaración</option>
                        <option value="COMPROBANTE">Comprobante</option>
                        <option value="OTRO">Otro</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary" title="Subir documento">
                        <i class="fas fa-upload"></i>
                    </button>
                </div>
                <div class="form-text">Formatos aceptados: PDF, Word, Excel, imágenes. Máx. 10 MB.</div>
            </form>

        </div><!-- /tab documentos -->

        <!-- ══════════════════════════════════════
             TAB 5: ACCIONES
        ══════════════════════════════════════ -->
        <div class="tab-pane fade" id="show-acciones" role="tabpanel">

            <?php
            $estadosFinales = ['FINALIZADO','APROBADO','RECHAZADO','ARCHIVADO'];
            $esFinalizado   = in_array($tramite['estado'], $estadosFinales);
            ?>

            <?php if (!$esFinalizado): ?>
            <div class="d-flex flex-column gap-2">

                <p class="text-muted small mb-1">
                    <i class="fas fa-info-circle me-1"></i>
                    Trámite actualmente en <strong><?= htmlspecialchars($tramite['area_actual']) ?></strong>
                    <?php if ($nombreAsignado): ?>
                    · asignado a <strong><?= htmlspecialchars($nombreAsignado) ?></strong>
                    <?php else: ?>
                    · <span class="text-warning">sin asignar</span>
                    <?php endif; ?>
                </p>

                <!-- DERIVAR -->
                <form class="action-form" action="/Muni-IA/tramites/<?= $tramite['id'] ?>/derivar" method="POST">
                    <div class="action-row">
                        <div class="action-icon blue"><i class="fas fa-share"></i></div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small mb-1">
                                Derivar a otra área
                            </div>
                            <select name="area_destino_id" class="form-select form-select-sm" required>
                                <option value="">— Seleccionar área de destino —</option>
                                <?php foreach ($areas as $a): ?>
                                <?php if ((int)$a['id'] === (int)$tramite['fk_area_actual_id']) continue; ?>
                                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="observacion"
                                   class="form-control form-control-sm mt-1"
                                   placeholder="Motivo de la derivación (opcional)…"
                                   maxlength="300">
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary flex-shrink-0 align-self-center">
                            Derivar <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>

                <!-- ASIGNAR -->
                <form class="action-form" action="/Muni-IA/tramites/<?= $tramite['id'] ?>/asignar" method="POST">
                    <div class="action-row">
                        <div class="action-icon sky"><i class="fas fa-user-check"></i></div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small mb-1">
                                Asignar a personal
                                <span class="text-muted fw-normal" style="font-size:0.7rem">
                                    — del área <em><?= htmlspecialchars($tramite['area_actual']) ?></em>
                                </span>
                            </div>
                            <?php if (!empty($personal)): ?>
                            <select name="usuario_asignado_id" class="form-select form-select-sm" required>
                                <option value="">— Seleccionar personal —</option>
                                <?php foreach ($personal as $p): ?>
                                <option value="<?= $p['id'] ?>"
                                    <?= (int)($tramite['fk_usuario_asignado_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['apellidos'] . ', ' . $p['nombres']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <?php else: ?>
                            <div class="alert alert-warning py-1 px-2 mb-0 small">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                No hay personal activo con rol PERSONAL_ADMIN en el área
                                <strong><?= htmlspecialchars($tramite['area_actual']) ?></strong>.
                                Derive el trámite a otra área o registre personal en esta área.
                            </div>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-sm btn-info flex-shrink-0 align-self-center"
                                <?= empty($personal) ? 'disabled' : '' ?>>
                            Asignar <i class="fas fa-check ms-1"></i>
                        </button>
                    </div>
                </form>

                <!-- OBSERVAR -->
                <form class="action-form" action="/Muni-IA/tramites/<?= $tramite['id'] ?>/observar" method="POST">
                    <div class="action-row" style="align-items:flex-start">
                        <div class="action-icon amber" style="margin-top:2px"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small mb-1">Observar trámite</div>
                            <textarea name="motivo" class="form-control form-control-sm" rows="2"
                                      placeholder="Describa el motivo de la observación (falta documentación, datos incorrectos, etc.)…"
                                      required maxlength="500"></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-warning flex-shrink-0" style="margin-top:2px">
                            Observar <i class="fas fa-pen ms-1"></i>
                        </button>
                    </div>
                </form>

                <!-- FINALIZAR -->
                <form class="action-form" action="/Muni-IA/tramites/<?= $tramite['id'] ?>/finalizar" method="POST">
                    <div class="action-row">
                        <div class="action-icon green"><i class="fas fa-flag-checkered"></i></div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small mb-1">Resolver y cerrar trámite</div>
                            <select name="resultado" class="form-select form-select-sm" required>
                                <option value="">— Seleccionar resultado final —</option>
                                <option value="APROBADO">✅ Aprobado — solicitud procedente</option>
                                <option value="RECHAZADO">❌ Rechazado — solicitud improcedente</option>
                                <option value="ARCHIVADO">📁 Archivado — inactividad o desistimiento</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm btn-success flex-shrink-0 align-self-center">
                            Finalizar <i class="fas fa-flag ms-1"></i>
                        </button>
                    </div>
                </form>

            </div><!-- /acciones -->

            <?php else: ?>

            <!-- Trámite ya cerrado -->
            <div class="text-center py-4">
                <?php
                $iconoFinal = $tramite['estado'] === 'APROBADO' ? 'check-circle' : ($tramite['estado'] === 'RECHAZADO' ? 'times-circle' : 'archive');
                $colorFinal = $tramite['estado'] === 'APROBADO' ? 'success' : ($tramite['estado'] === 'RECHAZADO' ? 'danger' : 'secondary');
                ?>
                <i class="fas fa-<?= $iconoFinal ?> fa-3x mb-3 text-<?= $colorFinal ?>"></i>
                <h5 class="fw-bold text-<?= $colorFinal ?>">Trámite <?= $tramite['estado'] ?></h5>
                <?php if (!empty($tramite['fecha_finalizacion'])): ?>
                <p class="text-muted small mb-0">
                    Cerrado el <?= date('d/m/Y \a \l\a\s H:i', strtotime($tramite['fecha_finalizacion'])) ?>
                </p>
                <?php endif; ?>
                <div class="mt-2 small text-muted">
                    <i class="fas fa-user me-1"></i>Ciudadano: <strong><?= htmlspecialchars($nombreCiudadano) ?></strong>
                </div>
            </div>

            <?php endif; ?>

        </div><!-- /tab acciones -->

    </div><!-- /tab-content -->
</div><!-- /tramite-show -->
