<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-clock"></i>Tiempos de Atención</h1>
    <div class="header-actions">
        <span style="font-size:.82rem;color:#64748b">
            <i class="fas fa-calendar me-1"></i><?= date('d/m/Y') ?>
        </span>
    </div>
</div>

<div class="px-3 pb-4">

<?php if (empty($tiempos)): ?>
    <div class="card" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07)">
        <div class="card-body text-center py-5">
            <div style="width:64px;height:64px;border-radius:50%;background:#fffbeb;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                <i class="fas fa-clock-rotate-left fa-2x" style="color:#d97706"></i>
            </div>
            <h5 style="color:#475569;font-weight:600">Sin datos de tiempos</h5>
            <p style="color:#94a3b8;font-size:.88rem">No hay trámites finalizados para calcular tiempos de atención.</p>
        </div>
    </div>

<?php else:
    // Calcular máximo para escalar las barras
    $maxDias = max(array_column($tiempos, 'tiempo_promedio')) ?: 1;
    $totalTramites = array_sum(array_column($tiempos, 'total'));
    $promGeneral = array_sum(array_map(fn($t) => $t['tiempo_promedio'] * $t['total'], $tiempos)) / max($totalTramites, 1);
?>

    <!-- KPIs resumen -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden">
                <div style="height:4px;background:linear-gradient(90deg,#d97706,#f59e0b)"></div>
                <div class="card-body p-3">
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Tiempo Promedio General</div>
                    <div style="font-size:1.8rem;font-weight:800;color:#0f172a;margin:4px 0"><?= round($promGeneral, 1) ?> <span style="font-size:.9rem;font-weight:500;color:#64748b">días</span></div>
                    <div style="font-size:.78rem;color:#64748b">Por trámite atendido</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden">
                <div style="height:4px;background:linear-gradient(90deg,#0c2e69,#1d4ed8)"></div>
                <div class="card-body p-3">
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Total Trámites Analizados</div>
                    <div style="font-size:1.8rem;font-weight:800;color:#0f172a;margin:4px 0"><?= $totalTramites ?></div>
                    <div style="font-size:.78rem;color:#64748b">Finalizados / aprobados</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden">
                <div style="height:4px;background:linear-gradient(90deg,#10b981,#34d399)"></div>
                <div class="card-body p-3">
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em">Tipos de Trámite</div>
                    <div style="font-size:1.8rem;font-weight:800;color:#0f172a;margin:4px 0"><?= count($tiempos) ?></div>
                    <div style="font-size:.78rem;color:#64748b">Con datos históricos</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla mejorada -->
    <div class="card" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden">

        <!-- Encabezado card -->
        <div style="padding:18px 24px 14px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between">
            <div style="display:flex;align-items:center;gap:10px">
                <div style="width:36px;height:36px;border-radius:10px;background:#fffbeb;display:flex;align-items:center;justify-content:center">
                    <i class="fas fa-stopwatch" style="color:#d97706"></i>
                </div>
                <div>
                    <div style="font-weight:700;color:#0f172a;font-size:.95rem">Detalle por Tipo de Trámite</div>
                    <div style="font-size:.75rem;color:#94a3b8">Solo trámites con estado APROBADO, FINALIZADO o RECHAZADO</div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0" style="font-size:.875rem">
                <thead>
                    <tr style="background:#f8fafc;border-bottom:2px solid #e2e8f0">
                        <th style="padding:12px 24px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#475569;border:none">#</th>
                        <th style="padding:12px 16px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#475569;border:none">Tipo de Trámite</th>
                        <th style="padding:12px 16px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#475569;border:none;min-width:260px">Tiempo Promedio</th>
                        <th style="padding:12px 16px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#475569;border:none;text-align:center">Total</th>
                        <th style="padding:12px 16px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#475569;border:none;text-align:center">Complejidad</th>
                        <th style="padding:12px 16px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#475569;border:none;text-align:center">Nivel</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tiempos as $i => $t):
                        $dias     = round($t['tiempo_promedio'], 1);
                        $pct      = min(100, ($dias / $maxDias) * 100);
                        $complej  = round($t['complejidad_promedio'], 1);

                        // Color de barra según días
                        if ($dias <= 7)       { $barColor = '#10b981'; $badgeColor = '#dcfce7'; $badgeText = '#16a34a'; $nivel = 'Rápido'; }
                        elseif ($dias <= 20)  { $barColor = '#f59e0b'; $badgeColor = '#fef9c3'; $badgeText = '#a16207'; $nivel = 'Normal'; }
                        else                  { $barColor = '#ef4444'; $badgeColor = '#fee2e2'; $badgeText = '#dc2626'; $nivel = 'Lento'; }

                        // Estrellas de complejidad
                        $estrellas = str_repeat('★', round($complej)) . str_repeat('☆', 3 - round($complej));
                    ?>
                    <tr style="border-bottom:1px solid #f1f5f9;transition:background .12s"
                        onmouseover="this.style.background='#f8fafc'"
                        onmouseout="this.style.background='transparent'">

                        <!-- Nro -->
                        <td style="padding:16px 24px;color:#94a3b8;font-weight:600;font-size:.8rem"><?= $i + 1 ?></td>

                        <!-- Nombre -->
                        <td style="padding:16px">
                            <div style="font-weight:700;color:#0f172a"><?= htmlspecialchars($t['tipo_tramite']) ?></div>
                        </td>

                        <!-- Barra de progreso -->
                        <td style="padding:16px">
                            <div style="display:flex;align-items:center;gap:12px">
                                <div style="flex:1;height:8px;background:#e2e8f0;border-radius:100px;overflow:hidden">
                                    <div style="height:100%;width:<?= $pct ?>%;background:<?= $barColor ?>;border-radius:100px;transition:width .4s"></div>
                                </div>
                                <span style="font-size:.85rem;font-weight:700;color:#0f172a;white-space:nowrap;min-width:55px;text-align:right">
                                    <?= $dias ?> días
                                </span>
                            </div>
                        </td>

                        <!-- Total -->
                        <td style="padding:16px;text-align:center">
                            <span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:50%;background:#eff6ff;color:#1d4ed8;font-weight:700;font-size:.85rem">
                                <?= $t['total'] ?>
                            </span>
                        </td>

                        <!-- Complejidad -->
                        <td style="padding:16px;text-align:center;color:#f59e0b;font-size:.95rem;letter-spacing:1px" title="Complejidad: <?= $complej ?>">
                            <?= $estrellas ?>
                        </td>

                        <!-- Nivel -->
                        <td style="padding:16px;text-align:center">
                            <span style="display:inline-flex;align-items:center;gap:5px;background:<?= $badgeColor ?>;color:<?= $badgeText ?>;border-radius:100px;padding:4px 12px;font-size:.75rem;font-weight:700">
                                <?= $nivel ?>
                            </span>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer con leyenda -->
        <div style="padding:12px 24px;background:#f8fafc;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:20px;flex-wrap:wrap">
            <span style="font-size:.75rem;color:#64748b;font-weight:600">Leyenda:</span>
            <span style="display:flex;align-items:center;gap:6px;font-size:.75rem;color:#475569">
                <span style="width:10px;height:10px;border-radius:50%;background:#10b981;display:inline-block"></span> Rápido (≤ 7 días)
            </span>
            <span style="display:flex;align-items:center;gap:6px;font-size:.75rem;color:#475569">
                <span style="width:10px;height:10px;border-radius:50%;background:#f59e0b;display:inline-block"></span> Normal (8–20 días)
            </span>
            <span style="display:flex;align-items:center;gap:6px;font-size:.75rem;color:#475569">
                <span style="width:10px;height:10px;border-radius:50%;background:#ef4444;display:inline-block"></span> Lento (> 20 días)
            </span>
        </div>
    </div>

<?php endif; ?>
</div>
