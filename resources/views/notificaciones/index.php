<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-bell"></i>Notificaciones</h1>
    <?php
        $noLeidas  = count(array_filter($notificaciones, fn($n) => !$n['leido']));
        $totalNotif = count($notificaciones);
    ?>
    <div class="header-actions">
        <?php if ($noLeidas > 0): ?>
        <span class="badge rounded-pill" style="background:#ef4444;font-size:.82rem;padding:.45em .9em">
            <i class="fas fa-circle-dot me-1"></i><?= $noLeidas ?> sin leer
        </span>
        <?php endif; ?>
    </div>
</div>

<div class="px-3 pb-4">

    <?php if ($totalNotif === 0): ?>
    <!-- Estado vacío -->
    <div class="card">
        <div class="card-body text-center py-5">
            <div style="width:72px;height:72px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                <i class="fas fa-bell-slash fa-2x" style="color:#94a3b8"></i>
            </div>
            <h5 style="color:#475569;font-weight:600">Sin notificaciones</h5>
            <p style="color:#94a3b8;font-size:.88rem">No tienes notificaciones por el momento.</p>
        </div>
    </div>

    <?php else: ?>

    <!-- Contador resumen -->
    <div class="d-flex gap-3 mb-3 flex-wrap">
        <div style="display:inline-flex;align-items:center;gap:6px;background:#eff6ff;color:#1d4ed8;border-radius:100px;padding:6px 14px;font-size:.82rem;font-weight:600">
            <i class="fas fa-envelope"></i> <?= $totalNotif ?> en total
        </div>
        <?php if ($noLeidas > 0): ?>
        <div style="display:inline-flex;align-items:center;gap:6px;background:#fef2f2;color:#dc2626;border-radius:100px;padding:6px 14px;font-size:.82rem;font-weight:600">
            <i class="fas fa-circle" style="font-size:.5rem"></i> <?= $noLeidas ?> sin leer
        </div>
        <?php endif; ?>
        <div style="display:inline-flex;align-items:center;gap:6px;background:#f0fdf4;color:#16a34a;border-radius:100px;padding:6px 14px;font-size:.82rem;font-weight:600">
            <i class="fas fa-check-double"></i> <?= $totalNotif - $noLeidas ?> leídas
        </div>
    </div>

    <!-- Lista de notificaciones -->
    <div class="card" style="border-radius:14px;overflow:hidden">
        <?php foreach ($notificaciones as $i => $n):
            $leido     = (bool)$n['leido'];
            $tipo      = $n['tipo'] ?? 'SISTEMA';
            $expediente = $n['codigo_expediente'] ?? null;
            $fecha     = strtotime($n['fecha_envio']);
            $ahora     = time();
            $diff      = $ahora - $fecha;

            // Tiempo relativo
            if ($diff < 60)           $tiempo = 'Hace un momento';
            elseif ($diff < 3600)     $tiempo = 'Hace ' . floor($diff/60) . ' min';
            elseif ($diff < 86400)    $tiempo = 'Hace ' . floor($diff/3600) . ' h';
            elseif ($diff < 604800)   $tiempo = 'Hace ' . floor($diff/86400) . ' días';
            else                      $tiempo = date('d/m/Y', $fecha);

            $fechaCompleta = date('d/m/Y H:i', $fecha);

            // Icono y color según asunto
            $asunto = strtolower($n['asunto'] ?? '');
            if (str_contains($asunto, 'alerta') || str_contains($asunto, 'retraso')) {
                $iconColor = '#ef4444'; $iconBg = '#fef2f2'; $icon = 'fa-triangle-exclamation';
            } elseif (str_contains($asunto, 'ml') || str_contains($asunto, 'prioridad') || str_contains($asunto, 'reentren')) {
                $iconColor = '#8b5cf6'; $iconBg = '#f5f3ff'; $icon = 'fa-brain';
            } elseif (str_contains($asunto, 'finaliz') || str_contains($asunto, 'aprobad')) {
                $iconColor = '#10b981'; $iconBg = '#ecfdf5'; $icon = 'fa-circle-check';
            } elseif (str_contains($asunto, 'observad')) {
                $iconColor = '#f59e0b'; $iconBg = '#fffbeb'; $icon = 'fa-eye';
            } elseif (str_contains($asunto, 'derivad') || str_contains($asunto, 'asignad') || str_contains($asunto, 'area') || str_contains($asunto, 'área')) {
                $iconColor = '#3b82f6'; $iconBg = '#eff6ff'; $icon = 'fa-arrows-turn-to-dots';
            } elseif (str_contains($asunto, 'bienvenid')) {
                $iconColor = '#0c2e69'; $iconBg = '#eff6ff'; $icon = 'fa-hand-wave';
            } else {
                $iconColor = '#64748b'; $iconBg = '#f8fafc'; $icon = 'fa-bell';
            }
        ?>
        <div style="
            display:flex;align-items:flex-start;gap:16px;
            padding:18px 22px;
            background:<?= $leido ? '#ffffff' : '#f0f6ff' ?>;
            border-bottom:1px solid #e2e8f0;
            transition:background .15s;
        "
        onmouseover="this.style.background='#f1f5f9'"
        onmouseout="this.style.background='<?= $leido ? '#ffffff' : '#f0f6ff' ?>'">

            <!-- Icono -->
            <div style="
                width:44px;height:44px;min-width:44px;border-radius:50%;
                background:<?= $iconBg ?>;
                display:flex;align-items:center;justify-content:center;
                font-size:1rem;color:<?= $iconColor ?>;
                margin-top:2px
            ">
                <i class="fas <?= $icon ?>"></i>
            </div>

            <!-- Contenido -->
            <div style="flex:1;min-width:0">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap">
                    <div style="display:flex;align-items:center;gap:8px">
                        <?php if (!$leido): ?>
                        <span style="width:8px;height:8px;border-radius:50%;background:#3b82f6;display:inline-block;flex-shrink:0"></span>
                        <?php endif; ?>
                        <span style="font-weight:700;font-size:.95rem;color:#0f172a">
                            <?= htmlspecialchars($n['asunto'] ?? '') ?>
                        </span>
                    </div>
                    <span style="font-size:.78rem;color:#475569;white-space:nowrap;font-weight:500" title="<?= $fechaCompleta ?>">
                        <i class="fas fa-clock me-1"></i><?= $tiempo ?>
                    </span>
                </div>

                <p style="margin:6px 0 0;font-size:.86rem;color:#334155;line-height:1.6;font-weight:400">
                    <?= htmlspecialchars($n['mensaje'] ?? '') ?>
                </p>

                <div style="display:flex;align-items:center;gap:12px;margin-top:10px;flex-wrap:wrap">
                    <?php if ($expediente): ?>
                    <a href="/Muni-IA/tramites/<?= $n['fk_tramite_id'] ?>"
                       style="display:inline-flex;align-items:center;gap:5px;font-size:.8rem;font-weight:700;
                              color:#1e40af;background:#dbeafe;border-radius:6px;padding:4px 12px;
                              text-decoration:none;border:1px solid #93c5fd">
                        <i class="fas fa-file-alt"></i><?= htmlspecialchars($expediente) ?>
                    </a>
                    <?php endif; ?>

                    <span style="font-size:.76rem;color:#475569;font-weight:500">
                        <?= $fechaCompleta ?>
                    </span>

                    <?php if (!$leido): ?>
                    <span style="display:inline-flex;align-items:center;gap:4px;font-size:.75rem;
                                 color:#1d4ed8;background:#dbeafe;border-radius:4px;padding:3px 10px;font-weight:700;border:1px solid #93c5fd">
                        <i class="fas fa-envelope"></i> Nuevo
                    </span>
                    <?php endif; ?>
                </div>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>
