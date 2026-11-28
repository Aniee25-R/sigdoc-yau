<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta Ciudadana en Tiempo Real | SIGDOC-YAU</title>
    <link rel="icon" type="image/svg+xml" href="/Muni-IA/public/assets/img/logo-sigdoc-yau.svg">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --accent: #7c3aed;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: #f8f9fc;
            color: #1f2937;
            min-height: 100vh;
        }
        .top-bar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 0;
        }
        .brand-wrap {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #0f172a;
            font-weight: 800;
            font-size: 1.1rem;
        }
        .brand-ico {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .hero-box {
            background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #7c3aed 100%);
            color: #fff;
            border-radius: 22px;
            padding: 2.4rem 2rem;
            margin-top: 1.75rem;
            box-shadow: 0 18px 44px rgba(79, 70, 229, 0.22);
            position: relative;
            overflow: hidden;
        }
        .hero-box::after {
            content: '';
            position: absolute;
            right: -60px; top: -60px;
            width: 240px; height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.18), transparent 70%);
        }
        .search-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            margin-top: -1.8rem;
            position: relative;
            z-index: 2;
        }
        .btn-indigo {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: none;
            color: #fff;
            border-radius: 12px;
            padding: 0.75rem 1.4rem;
            font-weight: 700;
            transition: all 0.2s;
        }
        .btn-indigo:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.3);
        }
        .tramite-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 1.35rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }
        .step-track {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin: 1rem 0 0.75rem;
        }
        .step-pill {
            flex: 1;
            text-align: center;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 6px 8px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #94a3b8;
        }
        .step-pill.done { background: #ecfdf5; color: #047857; }
        .step-pill.active { background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
        .step-pill.alert-step { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .citizen-alert-bar {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.84rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 0.75rem;
        }
        .citizen-alert-bar.warn { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        .citizen-alert-bar.danger { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .citizen-alert-bar.ok { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .citizen-alert-bar.info { background: #eef2ff; border: 1px solid #c7d2fe; color: #3730a3; }

        .mini-timeline {
            border-left: 2px solid #e0e7ff;
            padding-left: 14px;
            margin-top: 0.85rem;
        }
        .mini-tl-item {
            position: relative;
            padding-bottom: 0.65rem;
            font-size: 0.82rem;
        }
        .mini-tl-item::before {
            content: '';
            position: absolute;
            left: -19px;
            top: 5px;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--primary);
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="/Muni-IA/consulta" class="brand-wrap">
            <img src="/Muni-IA/public/assets/img/logo-sigdoc-yau.svg" alt="SIGDOC-YAU" width="38" height="38" style="border-radius:10px;box-shadow:0 4px 12px rgba(79,70,229,0.22)">
            <span>SIGDOC-<span style="color:#4f46e5">YAU</span></span>
        </a>
        <a href="/Muni-IA/login" class="btn btn-sm btn-outline-primary" style="border-radius:10px;font-weight:600;border-color:#4f46e5;color:#4f46e5">
            <i class="fas fa-lock me-1"></i>Acceso Personal
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="hero-box">
                <span class="badge mb-2" style="background:rgba(255,255,255,0.16);color:#fff;font-size:0.74rem;padding:6px 12px;border-radius:100px">
                    <i class="fas fa-bell me-1"></i>Portal de Transparencia y Alertas en Tiempo Real
                </span>
                <h1 class="fw-bold mb-2" style="font-size:1.75rem">Consulta el estado de tu trámite</h1>
                <p class="mb-0" style="color:rgba(255,255,255,0.85);font-size:0.93rem">
                    Municipalidad Provincial de Yau · Verifica avances, plazos estimados por Inteligencia Artificial y alertas inmediatas de tu expediente.
                </p>
            </div>

            <div class="card search-card">
                <div class="card-body p-4">
                    <form method="GET" action="/Muni-IA/consulta">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small text-muted">N° de Expediente</label>
                                <input type="text" name="codigo" value="<?= htmlspecialchars($codigoBuscado ?? '') ?>" class="form-control form-control-lg" placeholder="Ej: EXP-2026-0007" style="border-radius:12px;font-size:0.95rem">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small text-muted">DNI o RUC del Ciudadano</label>
                                <input type="text" name="documento" value="<?= htmlspecialchars($docBuscado ?? '') ?>" class="form-control form-control-lg" placeholder="N° de documento" style="border-radius:12px;font-size:0.95rem">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-indigo w-100">
                                    <i class="fas fa-magnifying-glass me-1"></i>Consultar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (isset($resultados)): ?>
            <div class="mt-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-folder-open text-primary me-2"></i>Resultados encontrados (<?= count($resultados) ?>)</h5>
                    <span class="small text-muted"><i class="fas fa-rotate me-1"></i>Actualizado al <?= date('d/m/Y H:i') ?></span>
                </div>

                <?php if (count($resultados) > 0): ?>
                    <?php foreach ($resultados as $r):
                        $estado = $r['estado'] ?? 'PENDIENTE';
                        $esFinal = in_array($estado, ['APROBADO', 'FINALIZADO', 'RECHAZADO', 'ARCHIVADO']);
                        $esObs = ($estado === 'OBSERVADO');
                        $tieneRetraso = !empty($r['alerta_retraso']) && !$esFinal;
                        $diasEstimados = !empty($r['tiempo_estimado_dias']) ? (int)$r['tiempo_estimado_dias'] : null;
                        $badgeColor = $esFinal ? 'success' : ($esObs ? 'danger' : ($estado === 'PENDIENTE' ? 'warning' : 'primary'));
                    ?>
                    <div class="tramite-card">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold" style="color:var(--primary);font-size:1.05rem"><?= htmlspecialchars($r['codigo_expediente']) ?></span>
                                    <span class="badge bg-<?= $badgeColor ?>" style="border-radius:100px"><?= htmlspecialchars($estado) ?></span>
                                    <?php if (!empty($r['prioridad_ml'])): ?>
                                    <span class="badge" style="background:#f5f3ff;color:#6d28d9;border-radius:100px">
                                        <i class="fas fa-robot me-1"></i>Prioridad IA: <?= htmlspecialchars($r['prioridad_ml']) ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <div class="fw-semibold mt-1"><?= htmlspecialchars($r['tipo_tramite']) ?></div>
                                <div class="small text-muted">
                                    <i class="fas fa-building me-1"></i>Área actual: <strong><?= htmlspecialchars($r['area_actual']) ?></strong>
                                    &nbsp;·&nbsp;
                                    <i class="far fa-calendar me-1"></i>Ingresado: <?= date('d/m/Y', strtotime($r['fecha_registro'])) ?>
                                    <?php if ($diasEstimados): ?>
                                    &nbsp;·&nbsp;
                                    <i class="fas fa-clock me-1"></i>Tiempo estimado IA: <strong><?= $diasEstimados ?> días</strong>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Barra visual de etapas -->
                        <div class="step-track">
                            <div class="step-pill done"><i class="fas fa-check me-1"></i>Registrado</div>
                            <div class="step-pill <?= in_array($estado, ['EN_REVISION','DERIVADO','OBSERVADO','APROBADO','FINALIZADO']) ? 'done' : ($estado === 'PENDIENTE' ? 'active' : '') ?>">En Evaluación</div>
                            <div class="step-pill <?= $esObs ? 'alert-step' : ($esFinal ? 'done' : ($estado === 'DERIVADO' ? 'active' : '')) ?>">
                                <?= $esObs ? '<i class="fas fa-triangle-exclamation me-1"></i>Observado' : 'En Área Técnica' ?>
                            </div>
                            <div class="step-pill <?= $esFinal ? 'done' : '' ?>">Resolución Final</div>
                        </div>

                        <!-- Alerta ciudadana en tiempo real -->
                        <?php if ($esObs): ?>
                        <div class="citizen-alert-bar danger">
                            <i class="fas fa-circle-exclamation fa-lg"></i>
                            <div><strong>Alerta de Observación:</strong> Tu expediente presenta observaciones que requieren subsanación. Revisa el detalle en el historial inferior o acércate a Mesa de Partes.</div>
                        </div>
                        <?php elseif ($tieneRetraso): ?>
                        <div class="citizen-alert-bar warn">
                            <i class="fas fa-clock fa-lg"></i>
                            <div><strong>Alerta Preventiva IA:</strong> Se ha detectado una demora superior al plazo habitual. El jefe del área <strong><?= htmlspecialchars($r['area_actual']) ?></strong> ya fue notificado para atención prioritaria.</div>
                        </div>
                        <?php elseif ($esFinal): ?>
                        <div class="citizen-alert-bar ok">
                            <i class="fas fa-circle-check fa-lg"></i>
                            <div><strong>Trámite Concluido (<?= htmlspecialchars($estado) ?>):</strong> Tu solicitud ha sido atendida y finalizada. Puedes recoger tu constancia en la Municipalidad Provincial de Yau.</div>
                        </div>
                        <?php else: ?>
                        <div class="citizen-alert-bar info">
                            <i class="fas fa-bell fa-lg"></i>
                            <div><strong>En proceso normal:</strong> Tu trámite está siendo atendido en <strong><?= htmlspecialchars($r['area_actual']) ?></strong> dentro de los plazos previstos.</div>
                        </div>
                        <?php endif; ?>

                        <!-- Historial reciente -->
                        <?php if (!empty($r['historial'])): ?>
                        <div class="mini-timeline">
                            <div class="small fw-bold text-muted mb-2">Últimos movimientos registrados:</div>
                            <?php foreach ($r['historial'] as $h): ?>
                            <div class="mini-tl-item">
                                <span class="fw-semibold text-dark"><?= htmlspecialchars($h['accion']) ?></span>
                                <span class="text-muted"> — <?= htmlspecialchars($h['descripcion']) ?></span>
                                <div class="text-muted" style="font-size:0.74rem">
                                    <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?>
                                    <?= !empty($h['area_nombre']) ? ' · ' . htmlspecialchars($h['area_nombre']) : '' ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="tramite-card text-center py-5">
                    <i class="fas fa-folder-open fa-3x mb-3" style="color:#c7d2fe"></i>
                    <h6 class="fw-bold">No se encontraron trámites con esos datos</h6>
                    <p class="small text-muted mb-0">Verifica el número de expediente o el número de DNI/RUC e intenta nuevamente.</p>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="text-center mt-5 pt-3 border-top" style="color:#6b7280;font-size:0.8rem">
                <div class="mb-1">
                    <i class="fas fa-shield-halved text-primary me-1"></i>
                    Tus datos personales están protegidos conforme a la <strong>Ley N° 29733 (Ley de Protección de Datos Personales)</strong> y normas de transparencia pública.
                </div>
                <div>Municipalidad Provincial de Yau &mdash; SIGDOC-YAU v2.0</div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
