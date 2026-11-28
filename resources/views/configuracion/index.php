<?php
// Mapeo de claves técnicas → lenguaje humano
$labels = [
    // BACKUP
    'BACKUP_HORA'             => ['Hora del respaldo automático',       'A qué hora se guarda una copia de seguridad del sistema cada día.', 'fa-clock', '#1d4ed8'],
    'BACKUP_RETENCION_DIAS'   => ['Días que se guardan los respaldos',  'Cuántos días se conservan las copias de seguridad antes de eliminarse.', 'fa-calendar', '#1d4ed8'],
    // CORREO
    'SMTP_HOST'               => ['Servidor de correo',                 'Dirección del servidor que envía los correos del sistema (ej: Gmail).', 'fa-server', '#059669'],
    'SMTP_PORT'               => ['Puerto del servidor de correo',       'Número técnico del canal de envío. Generalmente 587 para Gmail.', 'fa-plug', '#059669'],
    'SMTP_USUARIO'            => ['Correo electrónico remitente',       'La cuenta de correo desde la que se enviarán los mensajes a los ciudadanos.', 'fa-envelope', '#059669'],
    'SMTP_PASSWORD'           => ['Contraseña del correo',              'Contraseña de la cuenta de correo electrónico remitente.', 'fa-lock', '#059669'],
    // MACHINE LEARNING
    'ML_API_URL'              => ['Dirección del servicio de IA',       'Dirección interna donde corre el motor de inteligencia artificial del sistema.', 'fa-link', '#7c3aed'],
    'ML_API_KEY'              => ['Clave de acceso al servicio de IA',  'Código secreto que protege el acceso al motor de inteligencia artificial.', 'fa-key', '#7c3aed'],
    'ML_TIMEOUT_SEGUNDOS'     => ['Tiempo máximo de espera de la IA',   'Cuántos segundos espera el sistema antes de usar las reglas manuales si la IA no responde.', 'fa-hourglass-half', '#7c3aed'],
    'ML_FALLBACK_MANUAL'      => ['Usar reglas manuales si la IA falla','Si la IA no está disponible, el sistema usará criterios fijos para priorizar trámites.', 'fa-shield-halved', '#7c3aed'],
    'ML_REENTRENAR_DOMINGO'   => ['Actualizar IA automáticamente los domingos', 'El sistema mejorará sus modelos de IA cada domingo de forma automática.', 'fa-rotate', '#7c3aed'],
    'ML_UMBRAL_CONFIANZA'     => ['Nivel mínimo de confianza de la IA', 'Qué tan segura debe estar la IA de su respuesta para que el sistema la acepte (0 = nada, 1 = total certeza).', 'fa-gauge-high', '#7c3aed'],
    'ML_UMBRAL_RETRASO'       => ['Nivel de alerta de retraso',        'A partir de qué probabilidad el sistema activa una alerta de posible retraso en un trámite.', 'fa-triangle-exclamation', '#7c3aed'],
    // SEGURIDAD
    'TIEMPO_SESION_MINUTOS'   => ['Tiempo de inactividad antes de cerrar sesión', 'Si un usuario no hace nada en este tiempo (en minutos), el sistema cerrará su sesión automáticamente por seguridad.', 'fa-user-clock', '#d97706'],
    'INTENTOS_LOGIN_MAX'      => ['Intentos máximos de contraseña incorrecta', 'Cuántas veces puede equivocarse alguien al ingresar su contraseña antes de bloquearse el acceso.', 'fa-ban', '#d97706'],
    // NOTIFICACIONES
    'NOTIFICAR_CAMBIO_ESTADO' => ['Notificar cuando cambia el estado de un trámite', 'El sistema enviará un aviso al usuario cada vez que un trámite cambie de estado.', 'fa-bell', '#0284c7'],
    // SISTEMA
    'SISTEMA_NOMBRE'          => ['Nombre del sistema',                 'Nombre oficial que aparece en el encabezado y documentos del sistema.', 'fa-building', '#475569'],
    'SISTEMA_VERSION'         => ['Versión del sistema',                'Versión actual del software instalado.', 'fa-code-branch', '#475569'],
];

$grupoLabels = [
    'backup'          => ['Copias de Seguridad',          'fa-hard-drive',    'linear-gradient(135deg,#0c2e69,#1d4ed8)', 'Configuración de respaldos automáticos del sistema'],
    'correo'          => ['Envío de Correos',              'fa-envelope',      'linear-gradient(135deg,#065f46,#10b981)', 'Datos para enviar notificaciones por correo electrónico a los ciudadanos'],
    'machine_learning'=> ['Inteligencia Artificial',       'fa-brain',         'linear-gradient(135deg,#4c1d95,#7c3aed)', 'Ajustes del motor de IA que prioriza y analiza los trámites'],
    'seguridad'       => ['Seguridad del Sistema',         'fa-shield-halved', 'linear-gradient(135deg,#78350f,#d97706)', 'Parámetros de protección y control de acceso'],
    'notificaciones'  => ['Notificaciones',                'fa-bell',          'linear-gradient(135deg,#0369a1,#0ea5e9)', 'Control de avisos automáticos a usuarios y ciudadanos'],
    'sistema'         => ['Información del Sistema',       'fa-circle-info',   'linear-gradient(135deg,#1e293b,#475569)', 'Datos generales de identificación del sistema'],
];

// Agrupar configuraciones
$grupos = [];
foreach ($configuraciones as $c) {
    $grupos[$c['grupo']][] = $c;
}
?>

<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-sliders"></i>Configuración del Sistema</h1>
    <div class="header-actions">
        <span style="font-size:.8rem;color:#64748b"><i class="fas fa-info-circle me-1"></i>Solo el Administrador puede modificar estos valores</span>
    </div>
</div>

<div class="px-3 pb-4">

    <!-- Aviso -->
    <div style="background:#fef9c3;border:1px solid #fde68a;border-radius:10px;padding:11px 16px;margin-bottom:22px;display:flex;align-items:center;gap:10px">
        <i class="fas fa-triangle-exclamation" style="color:#d97706;flex-shrink:0"></i>
        <span style="font-size:.83rem;color:#92400e;font-weight:500">
            Modificar estos valores puede afectar el funcionamiento del sistema. Si no estás seguro de algún campo, consulta con el responsable técnico antes de guardar.
        </span>
    </div>

    <form action="/Muni-IA/configuracion" method="POST" id="formConfig">

    <?php foreach ($grupos as $grupoKey => $items):
        $gCfg = $grupoLabels[$grupoKey] ?? [ucfirst($grupoKey), 'fa-folder', 'linear-gradient(135deg,#334155,#64748b)', ''];
    ?>

    <!-- ── SECCIÓN: <?= $gCfg[0] ?> ── -->
    <div class="card mb-4" style="border:none;border-radius:16px;box-shadow:0 2px 14px rgba(0,0,0,.07);overflow:hidden">

        <!-- Header de sección -->
        <div style="background:<?= $gCfg[2] ?>;padding:16px 22px;display:flex;align-items:center;gap:12px">
            <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fas <?= $gCfg[1] ?>" style="color:#fff;font-size:1rem"></i>
            </div>
            <div>
                <div style="font-weight:700;color:#fff;font-size:1rem"><?= $gCfg[0] ?></div>
                <div style="font-size:.78rem;color:rgba(255,255,255,.78)"><?= $gCfg[3] ?></div>
            </div>
        </div>

        <!-- Campos -->
        <div class="card-body p-0">
            <?php foreach ($items as $i => $c):
                $meta  = $labels[$c['clave']] ?? [($c['descripcion'] ?: $c['clave']), '', 'fa-circle-dot', '#475569'];
                $isLast = $i === count($items) - 1;
                $isSensitive = str_contains(strtolower($c['clave']), 'password') || str_contains(strtolower($c['clave']), 'key');
            ?>
            <div style="display:flex;align-items:flex-start;gap:16px;padding:18px 22px;<?= $isLast ? '' : 'border-bottom:1px solid #f1f5f9' ?>;background:#fff;transition:background .12s"
                 onmouseover="this.style.background='#fafbfc'"
                 onmouseout="this.style.background='#fff'">

                <!-- Icono -->
                <div style="width:38px;height:38px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px">
                    <i class="fas <?= $meta[2] ?>" style="font-size:.82rem;color:<?= $meta[3] ?>"></i>
                </div>

                <!-- Label -->
                <div style="flex:1;min-width:0">
                    <div style="font-weight:700;color:#0f172a;font-size:.9rem;margin-bottom:2px"><?= htmlspecialchars($meta[0]) ?></div>
                    <?php if ($meta[1]): ?>
                    <div style="font-size:.78rem;color:#475569;font-weight:400;line-height:1.5;margin-bottom:8px"><?= htmlspecialchars($meta[1]) ?></div>
                    <?php endif; ?>

                    <!-- Input -->
                    <?php if ($c['tipo_dato'] === 'BOOLEAN'): ?>
                    <div style="display:flex;gap:8px">
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;padding:6px 14px;border-radius:8px;border:2px solid <?= $c['valor']==='true' ? '#16a34a' : '#e2e8f0' ?>;background:<?= $c['valor']==='true' ? '#dcfce7' : '#fff' ?>;font-size:.83rem;font-weight:600;color:<?= $c['valor']==='true' ? '#15803d' : '#64748b' ?>;transition:all .15s" id="label_si_<?= $c['id'] ?>">
                            <input type="radio" name="config[<?= $c['clave'] ?>]" value="true" <?= $c['valor']==='true' ? 'checked' : '' ?> style="display:none"
                                onchange="toggleBoolStyle(<?= $c['id'] ?>,'true')">
                            <i class="fas fa-check"></i> Sí, activado
                        </label>
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;padding:6px 14px;border-radius:8px;border:2px solid <?= $c['valor']==='false' ? '#dc2626' : '#e2e8f0' ?>;background:<?= $c['valor']==='false' ? '#fee2e2' : '#fff' ?>;font-size:.83rem;font-weight:600;color:<?= $c['valor']==='false' ? '#dc2626' : '#64748b' ?>;transition:all .15s" id="label_no_<?= $c['id'] ?>">
                            <input type="radio" name="config[<?= $c['clave'] ?>]" value="false" <?= $c['valor']==='false' ? 'checked' : '' ?> style="display:none"
                                onchange="toggleBoolStyle(<?= $c['id'] ?>,'false')">
                            <i class="fas fa-times"></i> No, desactivado
                        </label>
                    </div>

                    <?php elseif ($c['tipo_dato'] === 'JSON'): ?>
                    <textarea name="config[<?= $c['clave'] ?>]"
                        style="width:100%;max-width:480px;padding:8px 12px;border-radius:8px;border:1.5px solid #e2e8f0;font-size:.82rem;font-family:monospace;color:#334155;resize:vertical;outline:none;transition:border .15s"
                        rows="2"
                        onfocus="this.style.borderColor='#1d4ed8'"
                        onblur="this.style.borderColor='#e2e8f0'"><?= htmlspecialchars($c['valor']) ?></textarea>

                    <?php else: ?>
                    <input
                        type="<?= $isSensitive ? 'password' : ($c['tipo_dato']==='INT' ? 'number' : ($c['tipo_dato']==='FLOAT' ? 'number' : 'text')) ?>"
                        name="config[<?= $c['clave'] ?>]"
                        value="<?= htmlspecialchars($c['valor']) ?>"
                        <?= $c['tipo_dato']==='FLOAT' ? 'step="0.01" min="0" max="1"' : '' ?>
                        style="max-width:320px;padding:8px 12px;border-radius:8px;border:1.5px solid #e2e8f0;font-size:.85rem;color:#0f172a;font-weight:500;outline:none;transition:border .15s;width:100%"
                        onfocus="this.style.borderColor='#1d4ed8'"
                        onblur="this.style.borderColor='#e2e8f0'">
                    <?php if ($isSensitive): ?>
                    <div style="font-size:.73rem;color:#94a3b8;margin-top:4px"><i class="fas fa-lock me-1"></i>Campo protegido — se muestra oculto por seguridad</div>
                    <?php endif; ?>
                    <?php endif; ?>

                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php endforeach; ?>

    <!-- Botón guardar -->
    <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:8px">
        <a href="/Muni-IA/configuracion" class="btn btn-secondary">
            <i class="fas fa-rotate-left me-1"></i>Descartar cambios
        </a>
        <button type="submit" class="btn btn-primary" style="padding:10px 28px;font-weight:700">
            <i class="fas fa-floppy-disk me-1"></i>Guardar Configuración
        </button>
    </div>

    </form>
</div>

<?php ob_start(); ?>
<script>
function toggleBoolStyle(id, val) {
    var siLabel = document.getElementById('label_si_' + id);
    var noLabel = document.getElementById('label_no_' + id);
    if (val === 'true') {
        siLabel.style.borderColor = '#16a34a'; siLabel.style.background = '#dcfce7'; siLabel.style.color = '#15803d';
        noLabel.style.borderColor = '#e2e8f0'; noLabel.style.background = '#fff';    noLabel.style.color = '#64748b';
    } else {
        noLabel.style.borderColor = '#dc2626'; noLabel.style.background = '#fee2e2'; noLabel.style.color = '#dc2626';
        siLabel.style.borderColor = '#e2e8f0'; siLabel.style.background = '#fff';    siLabel.style.color = '#64748b';
    }
    // Activar el radio input correcto
    var radios = document.querySelectorAll('input[name="config[' + id + ']"]');
    radios.forEach(function(r) { r.checked = (r.value === val); });
}

// Confirmar antes de guardar
document.getElementById('formConfig').addEventListener('submit', function(e) {
    if (!confirm('¿Confirmas que deseas guardar los cambios en la configuración?')) {
        e.preventDefault();
    }
});
</script>
<?php $scripts = ob_get_clean(); ?>
