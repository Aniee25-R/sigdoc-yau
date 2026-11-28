<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-brain"></i>Inteligencia Artificial del Sistema</h1>
    <div class="header-actions">
        <button class="btn btn-outline-secondary btn-sm" onclick="verHealthML()">
            <i class="fas fa-heartbeat me-1"></i>Estado del Servicio
        </button>
        <button class="btn btn-primary" onclick="abrirModalReentrenar()">
            <i class="fas fa-sync me-1"></i>Actualizar Modelos
        </button>
    </div>
</div>

<div class="px-3 pb-4">

    <!-- Banner explicativo -->
    <div style="background:linear-gradient(135deg,#312e81 0%,#4f46e5 55%,#7c3aed 100%);border-radius:16px;padding:24px 28px;margin-bottom:24px;display:flex;align-items:center;gap:20px;flex-wrap:wrap">
        <div style="width:56px;height:56px;border-radius:16px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="fas fa-robot fa-2x" style="color:#fff"></i>
        </div>
        <div style="flex:1;min-width:200px">
            <div style="font-weight:700;color:#fff;font-size:1.05rem;margin-bottom:4px">¿Cómo ayuda la IA a la Municipalidad Provincial de Yau?</div>
            <div style="color:rgba(255,255,255,.85);font-size:.85rem;line-height:1.6">
                SIGDOC-YAU analiza automáticamente cada trámite que ingresa para priorizar casos críticos, estimar tiempos de atención, detectar cuellos de botella y además evaluar currículos de postulantes con procesamiento de texto (TF-IDF).
            </div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:10px 16px;text-align:center;min-width:80px">
                <div style="font-size:1.4rem;font-weight:800;color:#fff"><?= count($modelos) ?></div>
                <div style="font-size:.72rem;color:rgba(255,255,255,.7)">Modelos activos</div>
            </div>
            <?php
            $ultimoEntreno = null;
            foreach ($modelos as $m) {
                if ($m['fecha_entreno'] && (!$ultimoEntreno || $m['fecha_entreno'] > $ultimoEntreno))
                    $ultimoEntreno = $m['fecha_entreno'];
            }
            ?>
            <div style="background:rgba(255,255,255,.12);border-radius:10px;padding:10px 16px;text-align:center;min-width:80px">
                <div style="font-size:.95rem;font-weight:800;color:#fff"><?= $ultimoEntreno ? date('d/m/Y', strtotime($ultimoEntreno)) : '—' ?></div>
                <div style="font-size:.72rem;color:rgba(255,255,255,.7)">Último entrenamiento</div>
            </div>
        </div>
    </div>

    <?php if (count($modelos) === 0): ?>
    <div class="card" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07)">
        <div class="card-body text-center py-5">
            <i class="fas fa-robot fa-4x mb-3" style="color:#e2e8f0"></i>
            <h5 style="color:#475569">Los modelos aún no han sido entrenados</h5>
            <p style="color:#94a3b8;font-size:.88rem">Haz clic en "Actualizar Modelos" para que la IA aprenda de los trámites históricos.</p>
            <button class="btn btn-primary btn-lg" onclick="abrirModalReentrenar()">
                <i class="fas fa-sync me-1"></i>Entrenar Ahora
            </button>
        </div>
    </div>

    <?php else: ?>

    <!-- ── CARDS DE MODELOS ── -->
    <?php
    $modelConfig = [
        'prioridad_classifier' => [
            'titulo'      => 'Clasificador de Prioridad',
            'subtitulo'   => 'Decide qué trámites son más urgentes',
            'descripcion' => 'Analiza cada solicitud al ingresar y la clasifica como ALTA, MEDIA o BAJA prioridad. Considera el tipo de trámite, su complejidad, la hora de ingreso y otros factores para que el personal atienda primero lo más importante.',
            'icon'        => 'fa-arrow-up-wide-short',
            'color'       => '#1d4ed8',
            'bg'          => '#eff6ff',
            'gradient'    => 'linear-gradient(135deg,#0c2e69,#1d4ed8)',
            'features_label' => [
                'complejidad'        => 'Complejidad del trámite',
                'tipo_tramite_id'    => 'Tipo de trámite',
                'urgencia_declarada' => 'Urgencia declarada',
                'hora_ingreso'       => 'Hora de ingreso',
                'documentos_adjuntos'=> 'Documentos adjuntos',
                'dia_semana'         => 'Día de la semana',
            ],
        ],
        'retraso_classifier' => [
            'titulo'      => 'Detector de Retrasos',
            'subtitulo'   => 'Alerta cuando un trámite corre riesgo de demorarse',
            'descripcion' => 'Monitorea los trámites en curso y avisa cuando hay alta probabilidad de que no se resuelvan a tiempo. Permite tomar acciones preventivas antes de que el ciudadano tenga que esperar más de lo debido.',
            'icon'        => 'fa-triangle-exclamation',
            'color'       => '#d97706',
            'bg'          => '#fffbeb',
            'gradient'    => 'linear-gradient(135deg,#b45309,#f59e0b)',
            'features_label' => [
                'dias_transcurridos'  => 'Días transcurridos',
                'tiempo_estimado'     => 'Tiempo estimado original',
                'observaciones_count' => 'Número de observaciones',
                'reasignaciones'      => 'Veces reasignado',
            ],
        ],
        'tiempo_regressor' => [
            'titulo'      => 'Estimador de Tiempo',
            'subtitulo'   => 'Predice cuántos días tardará el trámite',
            'descripcion' => 'Calcula automáticamente cuántos días tomará resolver cada solicitud basándose en trámites similares anteriores. Esto ayuda a informar al ciudadano con una fecha estimada de respuesta desde el primer día.',
            'icon'        => 'fa-calendar-check',
            'color'       => '#059669',
            'bg'          => '#ecfdf5',
            'gradient'    => 'linear-gradient(135deg,#065f46,#10b981)',
            'features_label' => [
                'tipo_tramite_id'    => 'Tipo de trámite',
                'complejidad'        => 'Complejidad',
                'area_id'            => 'Área responsable',
                'ciudadano_tipo'     => 'Tipo de ciudadano',
                'documentos_adjuntos'=> 'Documentos adjuntos',
            ],
        ],
    ];
    ?>

    <div class="row g-4 mb-4">
    <?php foreach ($modelos as $m):
        $cfg = $modelConfig[$m['nombre']] ?? [
            'titulo' => $m['nombre'], 'subtitulo' => '', 'descripcion' => '',
            'icon' => 'fa-brain', 'color' => '#475569', 'bg' => '#f8fafc',
            'gradient' => 'linear-gradient(135deg,#475569,#94a3b8)', 'features_label' => []
        ];
        $features = $m['features_importantes'] ? (json_decode($m['features_importantes'], true) ?? []) : [];
        arsort($features);
        $maxFeat = max(array_values($features) ?: [1]);
    ?>
    <div class="col-lg-4">
        <div class="card h-100" style="border:none;border-radius:18px;box-shadow:0 4px 20px rgba(0,0,0,.08);overflow:hidden">

            <!-- Franja con gradiente -->
            <div style="height:6px;background:<?= $cfg['gradient'] ?>"></div>

            <div class="card-body p-4">

                <!-- Header modelo -->
                <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:16px">
                    <div style="width:50px;height:50px;border-radius:14px;background:<?= $cfg['bg'] ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fas <?= $cfg['icon'] ?> fa-lg" style="color:<?= $cfg['color'] ?>"></i>
                    </div>
                    <div style="flex:1">
                        <div style="font-weight:800;color:#0f172a;font-size:.98rem;line-height:1.2"><?= $cfg['titulo'] ?></div>
                        <div style="font-size:.78rem;color:<?= $cfg['color'] ?>;font-weight:600;margin-top:2px"><?= $cfg['subtitulo'] ?></div>
                        <div style="display:flex;align-items:center;gap:6px;margin-top:6px">
                            <span style="display:inline-flex;align-items:center;gap:4px;background:#dcfce7;color:#16a34a;border-radius:100px;padding:2px 9px;font-size:.72rem;font-weight:700">
                                <i class="fas fa-circle" style="font-size:.4rem"></i> ACTIVO
                            </span>
                            <span style="font-size:.72rem;color:#94a3b8">v<?= htmlspecialchars($m['version']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Descripción en lenguaje simple -->
                <p style="font-size:.84rem;color:#1e293b;font-weight:500;line-height:1.6;margin-bottom:16px;padding:12px;background:#f8fafc;border-radius:10px;border-left:3px solid <?= $cfg['color'] ?>">
                    <?= $cfg['descripcion'] ?>
                </p>

                <!-- Métricas en lenguaje simple -->
                <div style="margin-bottom:16px">
                    <div style="font-size:.73rem;font-weight:800;color:#334155;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">
                        <i class="fas fa-chart-bar me-1"></i>Rendimiento del modelo
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">

                        <?php if ($m['metrica_accuracy'] !== null): ?>
                        <div style="background:#f1f5f9;border-radius:10px;padding:10px 12px;text-align:center">
                            <div style="font-size:1.25rem;font-weight:800;color:#0f172a"><?= round($m['metrica_accuracy']*100,1) ?>%</div>
                            <div style="font-size:.72rem;color:#1e293b;font-weight:700">Aciertos</div>
                            <div style="font-size:.67rem;color:#475569;font-weight:500">De cada 100, acierta <?= round($m['metrica_accuracy']*100) ?></div>
                        </div>
                        <?php endif; ?>

                        <?php if ($m['metrica_f1'] !== null): ?>
                        <div style="background:#f1f5f9;border-radius:10px;padding:10px 12px;text-align:center">
                            <div style="font-size:1.25rem;font-weight:800;color:#0f172a"><?= round($m['metrica_f1']*100,1) ?>%</div>
                            <div style="font-size:.72rem;color:#1e293b;font-weight:700">Balance</div>
                            <div style="font-size:.67rem;color:#475569;font-weight:500">Equilibrio precisión-cobertura</div>
                        </div>
                        <?php endif; ?>

                        <?php if ($m['metrica_auc_roc'] !== null): ?>
                        <div style="background:#f1f5f9;border-radius:10px;padding:10px 12px;text-align:center">
                            <div style="font-size:1.25rem;font-weight:800;color:#0f172a"><?= round($m['metrica_auc_roc']*100,1) ?>%</div>
                            <div style="font-size:.72rem;color:#1e293b;font-weight:700">Discriminación</div>
                            <div style="font-size:.67rem;color:#475569;font-weight:500">Capacidad de distinguir casos</div>
                        </div>
                        <?php endif; ?>

                        <?php if ($m['metrica_r2'] !== null): ?>
                        <div style="background:#f1f5f9;border-radius:10px;padding:10px 12px;text-align:center">
                            <div style="font-size:1.25rem;font-weight:800;color:#0f172a"><?= round($m['metrica_r2']*100,1) ?>%</div>
                            <div style="font-size:.72rem;color:#1e293b;font-weight:700">Precisión</div>
                            <div style="font-size:.67rem;color:#475569;font-weight:500">Qué tan exactas son las predicciones</div>
                        </div>
                        <?php endif; ?>

                        <?php if ($m['metrica_mae'] !== null): ?>
                        <div style="background:#f1f5f9;border-radius:10px;padding:10px 12px;text-align:center">
                            <div style="font-size:1.25rem;font-weight:800;color:#0f172a"><?= round($m['metrica_mae'],1) ?> días</div>
                            <div style="font-size:.72rem;color:#1e293b;font-weight:700">Margen de error</div>
                            <div style="font-size:.67rem;color:#475569;font-weight:500">Error promedio en la predicción</div>
                        </div>
                        <?php endif; ?>

                        <div style="background:#f1f5f9;border-radius:10px;padding:10px 12px;text-align:center">
                            <div style="font-size:1.25rem;font-weight:800;color:#0f172a"><?= $m['tamano_features'] ?? '—' ?></div>
                            <div style="font-size:.72rem;color:#1e293b;font-weight:700">Variables</div>
                            <div style="font-size:.67rem;color:#475569;font-weight:500">Datos que analiza</div>
                        </div>

                    </div>
                </div>

                <!-- Lo que más influye -->
                <?php if (!empty($features)): ?>
                <div>
                    <div style="font-size:.73rem;font-weight:800;color:#334155;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">
                        <i class="fas fa-magnifying-glass me-1"></i>¿Qué factores considera más?
                    </div>
                    <?php foreach (array_slice($features, 0, 5, true) as $feat => $imp):
                        $label = $cfg['features_label'][$feat] ?? str_replace('_', ' ', $feat);
                        $pct   = round(($imp / $maxFeat) * 100);
                    ?>
                    <div style="margin-bottom:8px">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px">
                            <span style="font-size:.8rem;color:#0f172a;font-weight:600"><?= htmlspecialchars($label) ?></span>
                            <span style="font-size:.75rem;color:#1e293b;font-weight:700"><?= round($imp*100) ?>%</span>
                        </div>
                        <div style="height:7px;background:#e2e8f0;border-radius:100px;overflow:hidden">
                            <div style="height:100%;width:<?= $pct ?>%;background:<?= $cfg['color'] ?>;border-radius:100px;transition:width .5s"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Fecha entrenamiento -->
                <?php if ($m['fecha_entreno']): ?>
                <div style="margin-top:14px;padding-top:12px;border-top:1px solid #e2e8f0;font-size:.76rem;color:#475569;font-weight:600">
                    <i class="fas fa-calendar me-1"></i>Entrenado el <?= date('d/m/Y \a \l\a\s H:i', strtotime($m['fecha_entreno'])) ?>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
    <?php endforeach; ?>
    </div>

    <!-- Nota informativa -->
    <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:12px;padding:14px 18px;display:flex;align-items:flex-start;gap:12px">
        <i class="fas fa-circle-info fa-lg" style="color:#0284c7;flex-shrink:0;margin-top:2px"></i>
        <div style="font-size:.83rem;color:#0369a1;line-height:1.6">
            <strong>¿Con qué frecuencia se actualiza la IA?</strong><br>
            Los modelos se pueden actualizar manualmente con el botón "Actualizar Modelos". Cada vez que se reentrenan, aprenden de todos los trámites procesados hasta la fecha, mejorando su precisión con el tiempo. Se recomienda actualizar cada vez que se acumulen más de 50 trámites nuevos.
        </div>
    </div>

    <?php endif; ?>
</div>

<!-- ═══ MODAL CONFIRMAR REENTRENAR ═══ -->
<div class="modal fade" id="modalReentrenar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden">
            <div class="modal-header" style="background:#0c2e69;border:none;padding:16px 24px">
                <h5 class="modal-title" style="color:#fff;font-weight:700"><i class="fas fa-sync me-2"></i>Actualizar Modelos de IA</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4 px-4">
                <div style="width:64px;height:64px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                    <i class="fas fa-brain fa-2x" style="color:#1d4ed8"></i>
                </div>
                <h5 style="font-weight:700;color:#0f172a">¿Actualizar la inteligencia artificial?</h5>
                <p style="color:#475569;font-size:.88rem">El sistema analizará todos los trámites registrados y mejorará su capacidad para clasificar prioridades y detectar retrasos. Este proceso puede tomar algunos minutos.</p>
                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:10px 14px;font-size:.8rem;color:#92400e;text-align:left">
                    <i class="fas fa-triangle-exclamation me-1"></i> Durante el proceso el sistema seguirá funcionando con las reglas actuales como respaldo.
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9;justify-content:center;gap:10px">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="ejecutarReentrenamiento()">
                    <i class="fas fa-sync me-1"></i>Sí, actualizar ahora
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Loading -->
<div class="modal fade" id="modalLoading" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center py-4" style="border:none;border-radius:16px">
            <div class="spinner-border text-primary mb-3" style="width:3rem;height:3rem;margin:0 auto"></div>
            <h6 style="font-weight:700;color:#0f172a">Actualizando la IA...</h6>
            <p style="color:#64748b;font-size:.82rem;padding:0 20px">Analizando trámites históricos y mejorando los modelos.</p>
        </div>
    </div>
</div>

<!-- Modal Resultado -->
<div class="modal fade" id="modalResultado" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden">
            <div class="modal-body text-center py-4" id="modalResultadoBody"></div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9;justify-content:center">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" id="btnResultadoOk">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Health Check -->
<div class="modal fade" id="modalHealth" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden">
            <div class="modal-header" style="background:#0c2e69;border:none;padding:16px 24px">
                <h5 class="modal-title" style="color:#fff;font-weight:700">
                    <i class="fas fa-heartbeat me-2"></i>Estado del Servicio de IA
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modalHealthBody">
                <div class="text-center py-3">
                    <div class="spinner-border text-primary"></div>
                    <p class="mt-2 text-muted small">Verificando conexión...</p>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #f1f5f9">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
function abrirModalReentrenar() {
    new bootstrap.Modal(document.getElementById('modalReentrenar')).show();
}

function ejecutarReentrenamiento() {
    bootstrap.Modal.getInstance(document.getElementById('modalReentrenar')).hide();
    new bootstrap.Modal(document.getElementById('modalLoading')).show();

    fetch('/Muni-IA/ml/reentrenar', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            bootstrap.Modal.getInstance(document.getElementById('modalLoading')).hide();
            var body = document.getElementById('modalResultadoBody');
            var btn  = document.getElementById('btnResultadoOk');
            if (res.success) {
                body.innerHTML =
                    '<div style="width:56px;height:56px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">' +
                    '<i class="fas fa-check fa-xl" style="color:#16a34a"></i></div>' +
                    '<h6 style="font-weight:700;color:#0f172a">¡IA actualizada correctamente!</h6>' +
                    '<p style="color:#475569;font-size:.84rem">Los modelos han aprendido de los últimos trámites y ahora son más precisos.</p>';
                btn.onclick = function() { location.reload(); };
            } else {
                body.innerHTML =
                    '<div style="width:56px;height:56px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">' +
                    '<i class="fas fa-times fa-xl" style="color:#dc2626"></i></div>' +
                    '<h6 style="font-weight:700;color:#0f172a">No se pudo actualizar</h6>' +
                    '<p style="color:#475569;font-size:.84rem">' + (res.error || 'Ocurrió un error. Intenta nuevamente.') + '</p>';
            }
            new bootstrap.Modal(document.getElementById('modalResultado')).show();
        });
}

function verHealthML() {
    var modal = new bootstrap.Modal(document.getElementById('modalHealth'));
    document.getElementById('modalHealthBody').innerHTML =
        '<div class="text-center py-3"><div class="spinner-border text-primary"></div><p class="mt-2 text-muted small">Verificando conexión...</p></div>';
    modal.show();

    fetch('/Muni-IA/ml/health', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            var isOk = res.status === 'healthy' || res.status === 'ok';
            var html = '';

            // Banner estado
            html += '<div style="display:flex;align-items:center;gap:12px;padding:14px 16px;border-radius:12px;margin-bottom:16px;background:' +
                (isOk ? '#dcfce7' : '#fee2e2') + ';border:1px solid ' + (isOk ? '#bbf7d0' : '#fecaca') + '">' +
                '<div style="width:44px;height:44px;border-radius:50%;background:' + (isOk ? '#16a34a' : '#dc2626') + ';display:flex;align-items:center;justify-content:center;flex-shrink:0">' +
                '<i class="fas ' + (isOk ? 'fa-check' : 'fa-plug-circle-xmark') + '" style="color:#fff;font-size:1.1rem"></i></div>' +
                '<div><div style="font-weight:700;color:' + (isOk ? '#15803d' : '#b91c1c') + ';font-size:.95rem">' +
                (isOk ? 'Servicio de IA operativo' : 'Servicio de IA no disponible') + '</div>' +
                '<div style="font-size:.8rem;color:' + (isOk ? '#16a34a' : '#dc2626') + '">' +
                (isOk ? 'La inteligencia artificial está funcionando correctamente.' :
                 'El motor de IA no está activo. El sistema usa reglas manuales como respaldo.') +
                '</div></div></div>';

            if (isOk) {
                // Métricas amigables
                var cards = [
                    { label: 'Modelos activos',         val: res.modelos_cargados, icon: 'fa-brain',       color: '#1d4ed8' },
                    { label: 'Versión del sistema',      val: 'v' + (res.version_api||'1.0'), icon: 'fa-code-branch', color: '#7c3aed' },
                ];
                html += '<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px">';
                cards.forEach(function(c) {
                    html += '<div style="background:#f8fafc;border-radius:10px;padding:12px;text-align:center">' +
                        '<i class="fas ' + c.icon + '" style="color:' + c.color + ';font-size:1.2rem;margin-bottom:6px;display:block"></i>' +
                        '<div style="font-weight:800;color:#0f172a;font-size:1.1rem">' + c.val + '</div>' +
                        '<div style="font-size:.72rem;color:#64748b">' + c.label + '</div></div>';
                });
                html += '</div>';

                if (res.modelos && res.modelos.length) {
                    html += '<div style="font-size:.75rem;font-weight:700;color:#475569;text-transform:uppercase;margin-bottom:6px">Modelos en memoria</div>';
                    var nombres = {
                        'prioridad_classifier_v20260606_051748': 'Clasificador de Prioridad',
                        'retraso_classifier_v20260606_051802':   'Detector de Retrasos',
                        'tiempo_regressor_v20260606_051831':     'Estimador de Tiempo',
                    };
                    res.modelos.forEach(function(m) {
                        var nombre = nombres[m] || m;
                        html += '<div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:#f0fdf4;border-radius:8px;margin-bottom:4px">' +
                            '<span style="width:8px;height:8px;border-radius:50%;background:#16a34a;display:inline-block;flex-shrink:0"></span>' +
                            '<span style="font-size:.83rem;color:#0f172a;font-weight:500">' + nombre + '</span></div>';
                    });
                }
            } else {
                html += '<div style="background:#f8fafc;border-radius:10px;padding:14px">' +
                    '<div style="font-size:.82rem;font-weight:700;color:#475569;margin-bottom:8px"><i class="fas fa-info-circle me-1"></i>¿Qué significa esto?</div>' +
                    '<p style="font-size:.8rem;color:#64748b;margin-bottom:10px">El motor de inteligencia artificial es un servicio separado que debe estar activo. Cuando no lo está, el sistema sigue funcionando pero usa criterios fijos en lugar de aprendizaje automático.</p>' +
                    '<div style="font-size:.75rem;color:#94a3b8"><i class="fas fa-shield-check me-1"></i>El resto del sistema (trámites, ciudadanos, reportes) funciona con normalidad.</div></div>';
            }

            document.getElementById('modalHealthBody').innerHTML = html;
        })
        .catch(function() {
            document.getElementById('modalHealthBody').innerHTML =
                '<div class="text-center py-3">' +
                '<i class="fas fa-wifi-slash fa-2x mb-2" style="color:#dc2626"></i>' +
                '<p style="color:#475569">No se pudo conectar con el servicio de IA.</p></div>';
        });
}
</script>
