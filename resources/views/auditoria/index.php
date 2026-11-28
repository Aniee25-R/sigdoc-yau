<?php
$totalLogs = count($logs);
$errores   = count(array_filter($logs, fn($l) => in_array($l['nivel'], ['ERROR','CRITICAL'])));
$warnings  = count(array_filter($logs, fn($l) => $l['nivel'] === 'WARNING'));
$infoCount = count(array_filter($logs, fn($l) => $l['nivel'] === 'INFO'));

$accionConfig = [
    'LOGIN'          => ['icon'=>'fa-right-to-bracket',   'bg'=>'#dcfce7','color'=>'#16a34a'],
    'LOGOUT'         => ['icon'=>'fa-right-from-bracket',  'bg'=>'#f1f5f9','color'=>'#64748b'],
    'LOGIN_FALLIDO'  => ['icon'=>'fa-ban',                 'bg'=>'#fee2e2','color'=>'#dc2626'],
    'CREAR'          => ['icon'=>'fa-plus',                'bg'=>'#eff6ff','color'=>'#1d4ed8'],
    'ACTUALIZAR'     => ['icon'=>'fa-pen',                 'bg'=>'#fef9c3','color'=>'#a16207'],
    'ELIMINAR'       => ['icon'=>'fa-trash',               'bg'=>'#fee2e2','color'=>'#dc2626'],
    'REENTRENAR_ML'  => ['icon'=>'fa-brain',               'bg'=>'#f5f3ff','color'=>'#7c3aed'],
];
$nivelConfig = [
    'INFO'     => ['bg'=>'#dcfce7','color'=>'#16a34a'],
    'WARNING'  => ['bg'=>'#fef9c3','color'=>'#a16207'],
    'ERROR'    => ['bg'=>'#fee2e2','color'=>'#dc2626'],
    'CRITICAL' => ['bg'=>'#1e293b','color'=>'#f8fafc'],
];
?>

<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-shield-halved"></i>Auditoría del Sistema</h1>
    <div class="header-actions">
        <span style="font-size:.8rem;color:#64748b"><i class="fas fa-clock me-1"></i>Últimos 100 eventos</span>
    </div>
</div>

<div class="px-3 pb-4">

    <!-- KPIs con etiquetas claras -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.07);overflow:hidden">
                <div style="height:4px;background:#0c2e69"></div>
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-list-check" style="color:#1d4ed8"></i>
                    </div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#0f172a;line-height:1"><?= $totalLogs ?></div>
                        <div style="font-size:.73rem;color:#64748b;font-weight:500">Total registros</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.07);overflow:hidden">
                <div style="height:4px;background:#10b981"></div>
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:#dcfce7;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-circle-check" style="color:#16a34a"></i>
                    </div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#0f172a;line-height:1"><?= $infoCount ?></div>
                        <div style="font-size:.73rem;color:#16a34a;font-weight:600">✓ Operaciones normales</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.07);overflow:hidden">
                <div style="height:4px;background:#f59e0b"></div>
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:#fef9c3;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-triangle-exclamation" style="color:#d97706"></i>
                    </div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#0f172a;line-height:1"><?= $warnings ?></div>
                        <div style="font-size:.73rem;color:#d97706;font-weight:600">⚠ Requieren revisión</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card" style="border:none;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.07);overflow:hidden">
                <div style="height:4px;background:#ef4444"></div>
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;border-radius:10px;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas fa-circle-xmark" style="color:#dc2626"></i>
                    </div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#0f172a;line-height:1"><?= $errores ?></div>
                        <div style="font-size:.73rem;color:#dc2626;font-weight:600">✗ Accesos denegados</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nota explicativa -->
    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:10px 16px;margin-bottom:20px;display:flex;align-items:flex-start;gap:10px">
        <i class="fas fa-circle-info" style="color:#0284c7;margin-top:2px;flex-shrink:0"></i>
        <div style="font-size:.82rem;color:#0369a1">
            <strong>¿Qué significan los niveles?</strong>
            <span style="color:#0284c7"> INFO</span> = operación exitosa normal &nbsp;·&nbsp;
            <span style="color:#d97706"> WARNING</span> = cambio sensible que merece atención (ej: modificar configuración, desactivar usuario) &nbsp;·&nbsp;
            <span style="color:#dc2626"> ERROR</span> = intento fallido o acción bloqueada (ej: login incorrecto)
        </div>
    </div>

    <!-- Tabla -->
    <div class="card" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden">

        <div style="padding:16px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:10px">
            <div style="width:36px;height:36px;border-radius:10px;background:#f1f5f9;display:flex;align-items:center;justify-content:center">
                <i class="fas fa-clock-rotate-left" style="color:#475569"></i>
            </div>
            <div>
                <div style="font-weight:700;color:#0f172a;font-size:.95rem">Registro de Actividad</div>
                <div style="font-size:.74rem;color:#94a3b8">Eventos ordenados por fecha descendente</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0 datatable" id="tablaAuditoria" style="font-size:.84rem">
                <thead>
                    <tr style="background:#f8fafc">
                        <?php foreach (['Fecha / Hora','Acción','Usuario','Entidad','Detalle','Nivel','Ver'] as $th): ?>
                        <th style="padding:11px 14px;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#475569;border-bottom:2px solid #e2e8f0;white-space:nowrap"><?= $th ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($logs as $idx => $l):
                    $accion  = $l['accion'] ?? 'SISTEMA';
                    $cfg     = $accionConfig[$accion] ?? ['icon'=>'fa-circle-dot','bg'=>'#f1f5f9','color'=>'#475569'];
                    $nivel   = $l['nivel'] ?? 'INFO';
                    $nCfg    = $nivelConfig[$nivel] ?? $nivelConfig['INFO'];
                    $isError = in_array($nivel,['ERROR','CRITICAL']);
                    $isWarn  = $nivel === 'WARNING';
                    $rowBg   = $isError ? '#fff5f5' : ($isWarn ? '#fffdf0' : 'transparent');

                    $datosNuevos = $l['datos_nuevos']     ? json_decode($l['datos_nuevos'],true)     : [];
                    $datosAnt    = $l['datos_anteriores'] ? json_decode($l['datos_anteriores'],true) : [];

                    // Resumen inline
                    $resumen = '';
                    if (!empty($datosNuevos)) {
                        $partes = [];
                        foreach (array_slice($datosNuevos,0,2) as $k=>$v) {
                            if (!is_array($v)) $partes[] = '<span style="color:#64748b">'.htmlspecialchars($k).':</span> <strong>'.htmlspecialchars((string)$v).'</strong>';
                        }
                        $resumen = implode(' · ', $partes);
                    }
                    $jsonId = 'log-'.$idx;
                ?>
                <tr style="border-bottom:1px solid #f1f5f9;background:<?= $rowBg ?>;transition:background .12s"
                    onmouseover="this.style.background='#f8fafc'"
                    onmouseout="this.style.background='<?= $rowBg ?>'">

                    <!-- Fecha -->
                    <td style="padding:12px 14px;white-space:nowrap">
                        <div style="font-weight:600;color:#0f172a;font-size:.82rem"><?= date('d/m/Y', strtotime($l['created_at'])) ?></div>
                        <div style="font-size:.73rem;color:#94a3b8"><?= date('H:i:s', strtotime($l['created_at'])) ?></div>
                    </td>

                    <!-- Acción -->
                    <td style="padding:12px 14px">
                        <div style="display:inline-flex;align-items:center;gap:6px">
                            <span style="width:26px;height:26px;border-radius:7px;background:<?= $cfg['bg'] ?>;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0">
                                <i class="fas <?= $cfg['icon'] ?>" style="font-size:.68rem;color:<?= $cfg['color'] ?>"></i>
                            </span>
                            <span style="font-weight:600;color:#0f172a;font-size:.81rem;white-space:nowrap"><?= htmlspecialchars($accion) ?></span>
                        </div>
                    </td>

                    <!-- Usuario -->
                    <td style="padding:12px 14px">
                        <?php if ($l['nombres']): ?>
                        <div style="display:flex;align-items:center;gap:6px">
                            <div style="width:26px;height:26px;border-radius:50%;background:#0c2e69;display:flex;align-items:center;justify-content:center;font-size:.62rem;color:#fff;font-weight:700;flex-shrink:0">
                                <?= mb_strtoupper(mb_substr($l['nombres'],0,1).mb_substr($l['apellidos']??'',0,1)) ?>
                            </div>
                            <div style="font-weight:600;color:#0f172a;font-size:.81rem;white-space:nowrap"><?= htmlspecialchars($l['nombres'].' '.($l['apellidos']??'')) ?></div>
                        </div>
                        <?php else: ?>
                        <span style="color:#94a3b8;font-style:italic;font-size:.8rem"><i class="fas fa-robot me-1"></i>Sistema</span>
                        <?php endif; ?>
                    </td>

                    <!-- Entidad -->
                    <td style="padding:12px 14px;white-space:nowrap">
                        <span style="background:#f1f5f9;color:#475569;border-radius:6px;padding:3px 9px;font-size:.76rem;font-weight:600">
                            <?= htmlspecialchars(ucfirst($l['entidad'])) ?>
                            <?php if ($l['entidad_id']): ?>
                            <span style="background:#e2e8f0;color:#64748b;border-radius:3px;padding:0 4px;font-size:.7rem">#<?= $l['entidad_id'] ?></span>
                            <?php endif; ?>
                        </span>
                    </td>

                    <!-- Resumen -->
                    <td style="padding:12px 14px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.78rem;color:#334155">
                        <?= $resumen ?: '<span style="color:#cbd5e1">—</span>' ?>
                    </td>

                    <!-- Nivel -->
                    <td style="padding:12px 14px;text-align:center;white-space:nowrap">
                        <span style="display:inline-flex;align-items:center;gap:4px;background:<?= $nCfg['bg'] ?>;color:<?= $nCfg['color'] ?>;border-radius:100px;padding:3px 10px;font-size:.71rem;font-weight:700">
                            <?php if ($isError): ?><i class="fas fa-circle-xmark" style="font-size:.6rem"></i>
                            <?php elseif ($isWarn): ?><i class="fas fa-triangle-exclamation" style="font-size:.6rem"></i>
                            <?php else: ?><i class="fas fa-circle-check" style="font-size:.6rem"></i><?php endif; ?>
                            <?= $nivel ?>
                        </span>
                    </td>

                    <!-- Botón Ver -->
                    <td style="padding:12px 14px;text-align:center">
                        <button class="btn btn-sm"
                            style="width:30px;height:30px;padding:0;border-radius:8px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;display:inline-flex;align-items:center;justify-content:center"
                            title="Ver detalle"
                            onclick='verDetalleAuditoria(<?= htmlspecialchars(json_encode([
                                "id"         => $l['id'],
                                "fecha"      => date('d/m/Y H:i:s', strtotime($l['created_at'])),
                                "accion"     => $accion,
                                "usuario"    => $l['nombres'] ? trim($l['nombres'].' '.$l['apellidos']) : 'Sistema',
                                "email"      => $l['email'] ?? '',
                                "entidad"    => $l['entidad'],
                                "entidad_id" => $l['entidad_id'],
                                "nivel"      => $nivel,
                                "datos_ant"  => $datosAnt,
                                "datos_new"  => $datosNuevos,
                            ]), ENT_QUOTES) ?>)'>
                            <i class="fas fa-eye" style="font-size:.72rem"></i>
                        </button>
                    </td>

                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ═══ MODAL DETALLE ═══ -->
<div class="modal fade" id="modalAuditoriaDetalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:520px">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden">
            <div class="modal-header" style="background:#0c2e69;border:none;padding:16px 24px">
                <h5 class="modal-title" style="color:#fff;font-size:.95rem;font-weight:700">
                    <i class="fas fa-shield-halved me-2"></i>Detalle del Evento
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="auditoriaDetalleBody"></div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9;padding:12px 20px">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $.fn.dataTable !== 'undefined') {
        $('#tablaAuditoria').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
            pageLength: 20,
            order: [[0, 'desc']],
            columnDefs: [{ orderable: false, targets: [4, 6] }]
        });
    }
});

function verDetalleAuditoria(data) {
    var nivelColors = { INFO:'#16a34a', WARNING:'#d97706', ERROR:'#dc2626', CRITICAL:'#7f1d1d' };
    var nivelBg     = { INFO:'#dcfce7', WARNING:'#fef9c3', ERROR:'#fee2e2', CRITICAL:'#fee2e2' };
    var color = nivelColors[data.nivel] || '#475569';
    var bg    = nivelBg[data.nivel]    || '#f1f5f9';

    function fmtJson(obj) {
        if (!obj || Object.keys(obj).length === 0) return '<span style="color:#94a3b8;font-style:italic">Sin datos</span>';
        return Object.entries(obj).map(function([k,v]) {
            return '<div style="display:flex;gap:10px;padding:5px 0;border-bottom:1px solid #f1f5f9">' +
                   '<span style="min-width:130px;color:#64748b;font-size:.78rem;font-weight:600">' + escHtml(k) + '</span>' +
                   '<span style="color:#0f172a;font-size:.82rem;font-weight:500">' + escHtml(String(v)) + '</span></div>';
        }).join('');
    }

    function escHtml(s) {
        var d = document.createElement('div');
        d.appendChild(document.createTextNode(s));
        return d.innerHTML;
    }

    var html =
        '<div style="padding:20px 24px 0">' +
            // Header evento
            '<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding:14px;background:#f8fafc;border-radius:12px">' +
                '<div style="width:44px;height:44px;border-radius:50%;background:'+bg+';display:flex;align-items:center;justify-content:center;font-size:1rem;color:'+color+'">' +
                    '<i class="fas fa-shield-halved"></i>' +
                '</div>' +
                '<div>' +
                    '<div style="font-weight:700;color:#0f172a;font-size:1rem">' + escHtml(data.accion) + '</div>' +
                    '<div style="font-size:.78rem;color:#64748b">' + escHtml(data.fecha) + '</div>' +
                '</div>' +
                '<span style="margin-left:auto;background:'+bg+';color:'+color+';border-radius:100px;padding:4px 12px;font-size:.75rem;font-weight:700">' + escHtml(data.nivel) + '</span>' +
            '</div>' +
            // Datos básicos
            '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px">' +
                '<div style="background:#f8fafc;border-radius:10px;padding:10px 14px">' +
                    '<div style="font-size:.7rem;color:#94a3b8;font-weight:700;text-transform:uppercase;margin-bottom:3px">Usuario</div>' +
                    '<div style="font-weight:600;color:#0f172a;font-size:.84rem">' + escHtml(data.usuario) + '</div>' +
                    (data.email ? '<div style="font-size:.74rem;color:#64748b">' + escHtml(data.email) + '</div>' : '') +
                '</div>' +
                '<div style="background:#f8fafc;border-radius:10px;padding:10px 14px">' +
                    '<div style="font-size:.7rem;color:#94a3b8;font-weight:700;text-transform:uppercase;margin-bottom:3px">Entidad</div>' +
                    '<div style="font-weight:600;color:#0f172a;font-size:.84rem">' + escHtml(data.entidad) + (data.entidad_id ? ' <span style="background:#e2e8f0;border-radius:4px;padding:0 5px;font-size:.75rem">#'+data.entidad_id+'</span>' : '') + '</div>' +
                '</div>' +
                '<div style="background:#f8fafc;border-radius:10px;padding:10px 14px">' +
                    '<div style="font-size:.7rem;color:#94a3b8;font-weight:700;text-transform:uppercase;margin-bottom:3px">ID Registro</div>' +
                    '<div style="font-weight:600;color:#0f172a;font-size:.84rem">#' + escHtml(String(data.id)) + '</div>' +
                '</div>' +
            '</div>';

    // Datos anteriores
    if (data.datos_ant && Object.keys(data.datos_ant).length > 0) {
        html += '<div style="margin-bottom:14px">' +
            '<div style="font-size:.75rem;font-weight:700;color:#d97706;text-transform:uppercase;margin-bottom:6px"><i class="fas fa-arrow-left me-1"></i>Datos Anteriores</div>' +
            '<div style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:10px 14px">' + fmtJson(data.datos_ant) + '</div>' +
        '</div>';
    }

    // Datos nuevos
    if (data.datos_new && Object.keys(data.datos_new).length > 0) {
        html += '<div style="margin-bottom:14px">' +
            '<div style="font-size:.75rem;font-weight:700;color:#16a34a;text-transform:uppercase;margin-bottom:6px"><i class="fas fa-arrow-right me-1"></i>Datos Nuevos / Resultado</div>' +
            '<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px">' + fmtJson(data.datos_new) + '</div>' +
        '</div>';
    }

    html += '</div>';

    document.getElementById('auditoriaDetalleBody').innerHTML = html;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAuditoriaDetalle')).show();
}
</script>
<?php $scripts = ob_get_clean(); ?>
