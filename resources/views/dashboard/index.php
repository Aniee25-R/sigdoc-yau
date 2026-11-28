<div class="page-header">
    <h1>
        <i class="fas fa-chart-pie"></i>
        <?= $rol === 'ALCALDIA' ? 'Dashboard Ejecutivo' : ($rol === 'JEFE_AREA' ? 'Dashboard del Área' : ($rol === 'PERSONAL_ADMIN' ? 'Mi Espacio de Trabajo' : 'Panel de Control')) ?>
    </h1>
    <div class="header-actions">
        <span class="badge bg-primary"><i class="fas fa-user-shield me-1"></i><?= htmlspecialchars($rol) ?></span>
        <span class="badge bg-secondary"><i class="far fa-calendar me-1"></i><?= date('d/m/Y') ?></span>
        <?php if ($alertasRetraso > 0): ?>
        <span class="badge bg-danger"><i class="fas fa-triangle-exclamation me-1"></i><?= $alertasRetraso ?> alertas activas</span>
        <?php endif; ?>
    </div>
</div>

<div class="px-3 px-md-4">

    <!-- ═══ HERO BANNER SAAS ═══ -->
    <div class="hero-banner mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 position-relative" style="z-index:1">
            <div>
                <div class="small fw-semibold mb-1" style="color:rgba(255,255,255,0.78)">
                    <i class="fas fa-landmark me-1"></i>Municipalidad Provincial de Yau · SIGDOC-YAU v2.0
                </div>
                <h2 class="fw-bold mb-1" style="font-size:1.45rem;letter-spacing:-0.4px">
                    Hola, <?= htmlspecialchars($currentUser['nombres'] . ' ' . $currentUser['apellidos']) ?>
                </h2>
                <p class="mb-0" style="color:rgba(255,255,255,0.82);font-size:0.88rem">
                    <?= !empty($currentUser['area_nombre']) ? 'Área asignada: <strong>' . htmlspecialchars($currentUser['area_nombre']) . '</strong> · ' : '' ?>
                    Monitoreo en tiempo real de trámites priorizados por ML, cuellos de botella y selección de currículos.
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="/Muni-IA/tramites" class="btn btn-sm" style="background:#fff;color:#4f46e5;font-weight:700;border-radius:10px;padding:0.55rem 1rem">
                    <i class="fas fa-file-lines"></i> Gestionar Trámites
                </a>
                <?php if (in_array($rol, ['ADMINISTRADOR', 'ALCALDIA', 'SECRETARIA_GENERAL', 'JEFE_AREA'])): ?>
                <a href="/Muni-IA/curriculos" class="btn btn-sm" style="background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.28);color:#fff;font-weight:700;border-radius:10px;padding:0.55rem 1rem">
                    <i class="fas fa-user-tie"></i> Selección de CVs (IA)
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ═══ KPI CARDS ═══ -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-icon"><i class="fas fa-file-lines"></i></div>
                    <span class="badge bg-primary">Hoy: <?= number_format($tramitesHoy) ?></span>
                </div>
                <div class="kpi-number" data-count="<?= $totalTramites ?>"><?= number_format($totalTramites) ?></div>
                <div class="kpi-label">Total de Trámites</div>
                <div class="kpi-sub">Expedientes digitalizados en el sistema</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-icon"><i class="fas fa-hourglass-half"></i></div>
                    <span class="badge bg-warning">En curso</span>
                </div>
                <div class="kpi-number" data-count="<?= $tramitesPendientes ?>"><?= number_format($tramitesPendientes) ?></div>
                <div class="kpi-label">Trámites Pendientes</div>
                <div class="kpi-sub">Priorizados automáticamente por IA</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-icon"><i class="fas fa-triangle-exclamation"></i></div>
                    <span class="badge bg-danger">Riesgo ML</span>
                </div>
                <div class="kpi-number" data-count="<?= $alertasRetraso ?>"><?= number_format($alertasRetraso) ?></div>
                <div class="kpi-label">Alertas de Retraso</div>
                <div class="kpi-sub">Expedientes con riesgo de vencer plazo</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card accent">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-icon"><i class="fas fa-user-tie"></i></div>
                    <span class="badge bg-accent"><?= $cvStats['convocatorias'] ?> plazas</span>
                </div>
                <div class="kpi-number"><?= number_format($cvStats['postulantes']) ?></div>
                <div class="kpi-label">CVs Evaluados con IA</div>
                <div class="kpi-sub"><?= $cvStats['altamente_aptos'] ?> altamente aptos · Prom. <?= $cvStats['promedio_ia'] ?>%</div>
            </div>
        </div>
    </div>

    <!-- ═══ ANÁLISIS DE CUELLOS DE BOTELLA Y ÁREAS CRÍTICAS ═══ -->
    <div class="card mb-4">
        <div class="card-header justify-content-between flex-wrap gap-2">
            <div>
                <i class="fas fa-gauge-high me-2"></i>Análisis de Cuellos de Botella y Áreas Críticas
            </div>
            <span class="badge bg-accent"><i class="fas fa-microchip me-1"></i>Diagnóstico en Tiempo Real</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Área Municipal</th>
                            <th class="text-center">Pendientes</th>
                            <th class="text-center">Prioridad Alta (IA)</th>
                            <th class="text-center">Alertas Retraso</th>
                            <th class="text-center">Demora Promedio</th>
                            <th style="min-width:170px">Nivel de Saturación</th>
                            <th class="text-center">Diagnóstico</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($cuellosBotella)): ?>
                            <?php foreach ($cuellosBotella as $area):
                                $pend = (int)$area['pendientes'];
                                $alert = (int)$area['alertas'];
                                $dias = (float)($area['dias_promedio'] ?? 0);
                                $tot = max(1, (int)$area['total_tramites']);
                                $saturacion = min(100, (int)round(($pend / $tot) * 100));
                                if ($alert > 0 || $saturacion >= 70 || $dias >= 15) {
                                    $diagLabel = 'Cuello de Botella';
                                    $diagClass = 'danger';
                                    $barClass = 'bg-danger';
                                } elseif ($saturacion >= 40 || $dias >= 8) {
                                    $diagLabel = 'Carga Moderada';
                                    $diagClass = 'warning';
                                    $barClass = 'bg-warning';
                                } else {
                                    $diagLabel = 'Flujo Óptimo';
                                    $diagClass = 'success';
                                    $barClass = 'bg-success';
                                }
                            ?>
                            <tr>
                                <td class="fw-semibold text-dark"><?= htmlspecialchars($area['area_nombre']) ?></td>
                                <td class="text-center"><span class="fw-bold"><?= $pend ?></span> <span class="text-muted small">/ <?= (int)$area['total_tramites'] ?></span></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= (int)$area['criticos_ml'] > 0 ? 'danger' : 'secondary' ?>"><?= (int)$area['criticos_ml'] ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $alert > 0 ? 'danger' : 'success' ?>"><?= $alert ?></span>
                                </td>
                                <td class="text-center fw-semibold"><?= number_format($dias, 1) ?> días</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:7px">
                                            <div class="progress-bar <?= $barClass ?>" style="width:<?= $saturacion ?>%"></div>
                                        </div>
                                        <span class="small fw-semibold text-muted" style="width:36px"><?= $saturacion ?>%</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $diagClass ?>"><?= $diagLabel ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Sin datos suficientes para analizar áreas críticas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ═══ GRÁFICOS PRINCIPALES ═══ -->
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-column me-2"></i>Evolución Mensual de Trámites</div>
                <div class="card-body chart-container">
                    <canvas id="chartMeses" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-chart-pie me-2"></i>Distribución por Estado</div>
                <div class="card-body chart-container">
                    <canvas id="chartEstado" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ PRIORIDADES ML + ÚLTIMOS TRÁMITES ═══ -->
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-wand-magic-sparkles me-2"></i>Clasificación de Prioridad (ML)</div>
                <div class="card-body chart-container">
                    <canvas id="chartML" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header justify-content-between">
                    <span><i class="fas fa-list-check me-2"></i>Últimos Expedientes Ingresados</span>
                    <a href="/Muni-IA/tramites" class="small fw-semibold text-primary text-decoration-none">Ver todos <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Expediente</th>
                                    <th>Tipo</th>
                                    <th>Prioridad IA</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tramitesRecientes as $t):
                                    $prio = $t['prioridad_ml'] ?? 'MEDIA';
                                    $prioClass = $prio === 'ALTA' ? 'danger' : ($prio === 'MEDIA' ? 'warning' : 'success');
                                ?>
                                <tr>
                                    <td>
                                        <a href="/Muni-IA/tramites/<?= $t['id'] ?>" class="fw-bold text-primary text-decoration-none"><?= htmlspecialchars($t['codigo_expediente']) ?></a>
                                        <div class="small text-muted"><?= htmlspecialchars(trim(($t['nombres'] ?? '') . ' ' . ($t['apellidos'] ?? ''))) ?></div>
                                    </td>
                                    <td>
                                        <div><?= htmlspecialchars($t['tipo_tramite']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($t['area_nombre'] ?? '') ?></div>
                                    </td>
                                    <td><span class="badge bg-<?= $prioClass ?>"><?= htmlspecialchars($prio) ?></span></td>
                                    <td><span class="badge bg-<?= $t['estado'] === 'APROBADO' || $t['estado'] === 'FINALIZADO' ? 'success' : ($t['estado'] === 'PENDIENTE' ? 'warning' : ($t['estado'] === 'OBSERVADO' ? 'danger' : 'info')) ?>"><?= htmlspecialchars($t['estado']) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$mesesJson = json_encode($tramitesMes);
$estadosJson = json_encode($tramitesEstado);
$prioridadesJson = json_encode($prioridadesML);
$scripts = <<<SCRIPT
<script>
document.addEventListener('DOMContentLoaded', function() {
    const meses = {$mesesJson};
    const estados = {$estadosJson};
    const prioridades = {$prioridadesJson};

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#6b7280';

    if (meses.length > 0) {
        var ctx1 = document.getElementById('chartMeses');
        if (ctx1) {
            new Chart(ctx1, {
                type: 'bar',
                data: {
                    labels: meses.map(function(m) { return m.mes; }),
                    datasets: [{
                        label: 'Trámites',
                        data: meses.map(function(m) { return parseInt(m.total); }),
                        backgroundColor: '#4f46e5',
                        hoverBackgroundColor: '#7c3aed',
                        borderRadius: 8,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    }

    if (estados.length > 0) {
        var ctx2 = document.getElementById('chartEstado');
        if (ctx2) {
            var colors = {
                'PENDIENTE': '#f59e0b',
                'EN_REVISION': '#0ea5e9',
                'DERIVADO': '#7c3aed',
                'OBSERVADO': '#ef4444',
                'APROBADO': '#10b981',
                'FINALIZADO': '#10b981',
                'RECHAZADO': '#dc2626',
                'ARCHIVADO': '#94a3b8'
            };
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: estados.map(function(e) { return e.estado; }),
                    datasets: [{
                        data: estados.map(function(e) { return parseInt(e.total); }),
                        backgroundColor: estados.map(function(e) { return colors[e.estado] || '#6366f1'; }),
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14 } } }
                }
            });
        }
    }

    if (prioridades.length > 0) {
        var ctx3 = document.getElementById('chartML');
        if (ctx3) {
            var pColors = { 'ALTA': '#ef4444', 'MEDIA': '#f59e0b', 'BAJA': '#10b981' };
            new Chart(ctx3, {
                type: 'bar',
                data: {
                    labels: prioridades.map(function(p) { return p.prioridad_ml; }),
                    datasets: [{
                        label: 'Expedientes',
                        data: prioridades.map(function(p) { return parseInt(p.total); }),
                        backgroundColor: prioridades.map(function(p) { return pColors[p.prioridad_ml] || '#6366f1'; }),
                        borderRadius: 8,
                        maxBarThickness: 56
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    }
});
</script>
SCRIPT;
?>
