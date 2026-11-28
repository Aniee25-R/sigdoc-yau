<div class="page-header">
    <h1><i class="fas fa-user-tie"></i>Selección Inteligente de Currículos (ML)</h1>
    <div class="header-actions">
        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalConvocatoria">
            <i class="fas fa-briefcase"></i> Nueva Convocatoria
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPostulante">
            <i class="fas fa-wand-magic-sparkles"></i> Evaluar CV con IA
        </button>
    </div>
</div>

<div class="px-3 px-md-4 pb-4">

    <!-- ═══ BANNER EXPLICATIVO ═══ -->
    <div class="hero-banner mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 position-relative" style="z-index:1">
            <div style="max-width:680px">
                <span class="badge mb-2" style="background:rgba(255,255,255,0.16);color:#fff;font-size:0.73rem">
                    <i class="fas fa-microchip me-1"></i>NLP · TF-IDF + Similitud del Coseno
                </span>
                <h2 class="fw-bold mb-1" style="font-size:1.3rem">Evaluación objetiva y transparente de postulantes</h2>
                <p class="mb-0" style="color:rgba(255,255,255,0.84);font-size:0.86rem">
                    El algoritmo de Machine Learning compara automáticamente las competencias, experiencia y formación de cada CV contra el perfil de la convocatoria de la <strong>Municipalidad Provincial de Yau</strong>, generando un ranking auditable y libre de sesgos.
                </p>
            </div>
            <div class="d-flex gap-2">
                <div class="text-center px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.14)">
                    <div class="fw-bold" style="font-size:1.35rem"><?= (int)($kpis['total_cvs'] ?? 0) ?></div>
                    <div style="font-size:0.72rem;color:rgba(255,255,255,0.78)">CVs Evaluados</div>
                </div>
                <div class="text-center px-3 py-2 rounded-3" style="background:rgba(255,255,255,0.14)">
                    <div class="fw-bold" style="font-size:1.35rem"><?= number_format((float)($kpis['afinidad_promedio'] ?? 0), 1) ?>%</div>
                    <div style="font-size:0.72rem;color:rgba(255,255,255,0.78)">Afinidad Prom.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ KPI CARDS ═══ -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card primary">
                <div class="kpi-icon"><i class="fas fa-briefcase"></i></div>
                <div class="kpi-number"><?= (int)($kpis['convocatorias_activas'] ?? 0) ?></div>
                <div class="kpi-label">Convocatorias Activas</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card accent">
                <div class="kpi-icon"><i class="fas fa-id-card"></i></div>
                <div class="kpi-number"><?= (int)($kpis['total_cvs'] ?? 0) ?></div>
                <div class="kpi-label">Postulantes Analizados</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card success">
                <div class="kpi-icon"><i class="fas fa-award"></i></div>
                <div class="kpi-number"><?= (int)($kpis['altamente_aptos'] ?? 0) ?></div>
                <div class="kpi-label">Altamente Aptos (≥78%)</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="kpi-card warning">
                <div class="kpi-icon"><i class="fas fa-percent"></i></div>
                <div class="kpi-number"><?= number_format((float)($kpis['afinidad_promedio'] ?? 0), 1) ?>%</div>
                <div class="kpi-label">Score IA Promedio</div>
            </div>
        </div>
    </div>

    <!-- ═══ SELECTOR DE CONVOCATORIAS ═══ -->
    <div class="row g-3 mb-4">
        <?php foreach ($convocatorias as $conv):
            $isSelected = ((int)$conv['id'] === (int)$selectedConvId);
        ?>
        <div class="col-md-4">
            <a href="/Muni-IA/curriculos?convocatoria_id=<?= (int)$conv['id'] ?>" class="text-decoration-none d-block h-100">
                <div class="card h-100" style="<?= $isSelected ? 'border:2px solid var(--primary);background:linear-gradient(180deg,#ffffff 0%,#f5f3ff 100%)' : '' ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-<?= $isSelected ? 'primary' : 'secondary' ?>"><?= htmlspecialchars($conv['codigo']) ?></span>
                            <span class="small fw-semibold text-muted"><i class="fas fa-users me-1"></i><?= (int)$conv['total_postulantes'] ?> CVs</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1" style="font-size:0.93rem"><?= htmlspecialchars($conv['titulo']) ?></h6>
                        <div class="small text-muted mb-2">
                            <i class="fas fa-building me-1"></i><?= htmlspecialchars($conv['area_nombre'] ?? 'Municipalidad') ?>
                            · Min. <?= (int)$conv['experiencia_min'] ?> años · <?= htmlspecialchars($conv['nivel_requerido']) ?>
                        </div>
                        <div class="small text-truncate" style="color:var(--primary)">
                            <i class="fas fa-tags me-1"></i><?= htmlspecialchars($conv['requisitos']) ?>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ═══ RANKING IA DE POSTULANTES ═══ -->
    <div class="card">
        <div class="card-header justify-content-between flex-wrap gap-2">
            <div>
                <i class="fas fa-ranking-star me-2"></i>
                Ranking Automático por IA
                <?php if ($selectedConv): ?>
                    <span class="text-muted fw-normal ms-1">— <?= htmlspecialchars($selectedConv['titulo']) ?></span>
                <?php endif; ?>
            </div>
            <?php if ($selectedConv): ?>
            <span class="badge bg-primary">Vacantes: <?= (int)$selectedConv['vacantes'] ?> · Ordenado por Puntaje ML</span>
            <?php endif; ?>
        </div>

        <?php if ($selectedConv): ?>
        <div class="px-3 py-2 border-bottom" style="background:var(--gray-50);font-size:0.8rem">
            <strong class="text-dark"><i class="fas fa-bullseye text-primary me-1"></i>Perfil objetivo evaluado por IA:</strong>
            <span class="text-muted"><?= htmlspecialchars($selectedConv['requisitos']) ?></span>
            &nbsp;|&nbsp;
            <span class="text-dark">Exp. mínima: <strong><?= (int)$selectedConv['experiencia_min'] ?> año(s)</strong></span>
            &nbsp;|&nbsp;
            <span class="text-dark">Nivel: <strong><?= htmlspecialchars($selectedConv['nivel_requerido']) ?></strong></span>
        </div>
        <?php endif; ?>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:65px" class="text-center">Rank</th>
                            <th>Postulante</th>
                            <th>Formación y Exp.</th>
                            <th style="min-width:175px">Puntaje ML</th>
                            <th>Categoría IA</th>
                            <th>Estado Selección</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($postulantes)): ?>
                            <?php foreach ($postulantes as $idx => $p):
                                $rank = $idx + 1;
                                $score = (float)$p['puntaje_ml'];
                                $cat = $p['categoria_ml'] ?? 'EN_EVALUACION';
                                $catBadge = match($cat) {
                                    'ALTAMENTE_APTO' => ['success', 'Altamente Apto'],
                                    'APTO'           => ['primary', 'Apto'],
                                    'EN_EVALUACION'  => ['warning', 'En Evaluación'],
                                    default          => ['danger', 'No Apto'],
                                };
                                $barColor = $score >= 78 ? 'bg-success' : ($score >= 60 ? '' : ($score >= 42 ? 'bg-warning' : 'bg-danger'));
                                $coinc = json_decode((string)($p['habilidades_coincidentes'] ?? '[]'), true) ?: [];
                                $rankBadge = $rank === 1 ? 'background:#fef3c7;color:#b45309' : ($rank === 2 ? 'background:#eef2ff;color:#4f46e5' : ($rank === 3 ? 'background:#f5f3ff;color:#7c3aed' : 'background:#f1f5f9;color:#64748b'));
                            ?>
                            <tr>
                                <td class="text-center">
                                    <span class="d-inline-flex align-items-center justify-content-center fw-bold rounded-circle" style="width:32px;height:32px;font-size:0.82rem;<?= $rankBadge ?>">
                                        #<?= $rank ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($p['nombres_completos']) ?></div>
                                    <div class="small text-muted">
                                        DNI: <?= htmlspecialchars($p['dni']) ?>
                                        <?= !empty($p['email']) ? ' · ' . htmlspecialchars($p['email']) : '' ?>
                                    </div>
                                    <?php if (!empty($coinc)): ?>
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        <?php foreach (array_slice($coinc, 0, 4) as $tag): ?>
                                        <span class="badge bg-accent" style="font-size:0.66rem"><?= htmlspecialchars($tag) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($p['nivel_educativo']) ?></div>
                                    <div class="small text-muted"><?= rtrim(rtrim(number_format((float)$p['anios_experiencia'], 1), '0'), '.') ?> años de experiencia</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:8px">
                                            <div class="progress-bar <?= $barColor ?>" style="width:<?= min(100, $score) ?>%"></div>
                                        </div>
                                        <span class="fw-bold text-dark" style="min-width:46px"><?= number_format($score, 1) ?>%</span>
                                    </div>
                                    <div class="small text-muted">Similitud NLP: <?= number_format((float)$p['similitud_texto'], 1) ?>%</div>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $catBadge[0] ?>"><?= $catBadge[1] ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="/Muni-IA/curriculos/postulantes/<?= (int)$p['id'] ?>/estado" class="d-inline">
                                        <input type="hidden" name="convocatoria_id" value="<?= (int)$selectedConvId ?>">
                                        <select name="estado_seleccion" onchange="this.form.submit()" class="form-select form-select-sm" style="min-width:145px;font-size:0.78rem;font-weight:600">
                                            <?php foreach (['EVALUADO','PRESELECCIONADO','ENTREVISTA','SELECCIONADO','DESCARTADO'] as $est): ?>
                                            <option value="<?= $est ?>" <?= ($p['estado_seleccion'] === $est) ? 'selected' : '' ?>><?= $est ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        onclick='verDetalleIA(<?= json_encode([
                                            "nombre" => $p["nombres_completos"],
                                            "puntaje" => $p["puntaje_ml"],
                                            "similitud" => $p["similitud_texto"],
                                            "categoria" => $catBadge[1],
                                            "modelo" => $p["modelo_version"] ?? "tfidf-cosine-v1.0",
                                            "explicacion" => $p["explicacion_ml"] ?? "",
                                            "habilidades" => $p["habilidades"] ?? "",
                                            "resumen" => $p["resumen_cv"] ?? "",
                                            "archivo" => $p["archivo_cv"] ?? ""
                                        ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>)'
                                        title="Ver explicación transparente de la IA">
                                        <i class="fas fa-brain"></i> Análisis
                                    </button>
                                    <form method="POST" action="/Muni-IA/curriculos/postulantes/<?= (int)$p['id'] ?>/reevaluar" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-secondary" title="Reevaluar con IA">
                                            <i class="fas fa-rotate"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="/Muni-IA/curriculos/postulantes/<?= (int)$p['id'] ?>/eliminar" class="d-inline" onsubmit="return confirm('¿Eliminar este postulante?')">
                                        <input type="hidden" name="convocatoria_id" value="<?= (int)$selectedConvId ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-user-tie fa-3x mb-3" style="color:#c7d2fe"></i>
                                    <div class="fw-semibold">Aún no hay postulantes en esta convocatoria</div>
                                    <div class="small">Haz clic en <strong>"Evaluar CV con IA"</strong> para analizar al primer candidato.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ═══ MODAL: NUEVA CONVOCATORIA ═══ -->
<div class="modal fade" id="modalConvocatoria" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="/Muni-IA/curriculos/convocatorias">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-briefcase text-primary me-2"></i>Nueva Convocatoria Municipal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del puesto *</label>
                        <input type="text" name="titulo" class="form-control" placeholder="Ej: Asistente de Mesa de Partes Digital" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-7">
                            <label class="form-label">Área solicitante</label>
                            <select name="fk_area_id" class="form-select">
                                <?php foreach ($areas as $a): ?>
                                <option value="<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Vacantes</label>
                            <input type="number" name="vacantes" class="form-control" value="1" min="1" max="50">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nivel educativo mínimo</label>
                            <select name="nivel_requerido" class="form-select">
                                <option value="SECUNDARIA">Secundaria</option>
                                <option value="TECNICO">Técnico</option>
                                <option value="BACHILLER" selected>Bachiller</option>
                                <option value="TITULADO">Titulado</option>
                                <option value="MAESTRIA">Maestría</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Experiencia mínima (años)</label>
                            <input type="number" name="experiencia_min" class="form-control" value="2" min="0" max="20">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Competencias y palabras clave para la IA (separadas por coma) *</label>
                        <textarea name="requisitos" class="form-control" rows="3" placeholder="Ej: gestion documental, ley 27444, atencion al ciudadano, excel, archivo digital" required></textarea>
                        <small class="text-muted">El motor NLP usará estas competencias para puntuar y rankear los currículos.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Publicar Convocatoria</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ═══ MODAL: EVALUAR NUEVO CV CON IA ═══ -->
<div class="modal fade" id="modalPostulante" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="/Muni-IA/curriculos/postulantes" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-wand-magic-sparkles text-primary me-2"></i>Registrar y Evaluar Currículo con IA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Convocatoria a la que postula *</label>
                        <select name="fk_convocatoria_id" class="form-select" required>
                            <?php foreach ($convocatorias as $conv): ?>
                            <option value="<?= (int)$conv['id'] ?>" <?= ((int)$conv['id'] === (int)$selectedConvId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($conv['codigo'] . ' — ' . $conv['titulo']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label">Nombres y Apellidos *</label>
                            <input type="text" name="nombres_completos" class="form-control" placeholder="Ej: María Elena Salazar Ríos" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">DNI *</label>
                            <input type="text" name="dni" class="form-control" maxlength="12" placeholder="8 dígitos" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="email" class="form-control" placeholder="postulante@correo.pe">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nivel Educativo</label>
                            <select name="nivel_educativo" class="form-select">
                                <option value="SECUNDARIA">Secundaria</option>
                                <option value="TECNICO">Técnico</option>
                                <option value="BACHILLER" selected>Bachiller</option>
                                <option value="TITULADO">Titulado</option>
                                <option value="MAESTRIA">Maestría</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Años de Experiencia</label>
                            <input type="number" step="0.5" min="0" max="40" name="anios_experiencia" class="form-control" value="2">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Habilidades / Competencias del CV (separadas por coma) *</label>
                        <input type="text" name="habilidades" class="form-control" placeholder="Ej: gestion documental, ley 27444, ofimatica, atencion al ciudadano" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Extracto / Perfil profesional del CV</label>
                        <textarea name="resumen_cv" class="form-control" rows="3" placeholder="Pegue aquí el perfil profesional o experiencia relevante del currículo..."></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Adjuntar archivo CV (PDF, DOCX o TXT — opcional)</label>
                        <input type="file" name="archivo_cv" class="form-control" accept=".pdf,.doc,.docx,.txt">
                        <small class="text-muted">Los archivos DOCX y TXT se leen automáticamente para enriquecer el análisis NLP.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-robot"></i> Analizar y Rankear con IA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ═══ MODAL: DETALLE EXPLICABLE DE LA IA ═══ -->
<div class="modal fade" id="modalDetalleIA" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-brain text-primary me-2"></i>Análisis Explicable de IA</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalleIAContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

<?php
$scripts = <<<SCRIPT
<script>
function verDetalleIA(data) {
    const html = `
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3" style="background:#f5f3ff;border:1px solid #ede9fe">
            <div>
                <div class="fw-bold text-dark">\${data.nombre}</div>
                <div class="small text-muted">Motor: \${data.modelo} · Categoría: <strong>\${data.categoria}</strong></div>
            </div>
            <div class="text-end">
                <div class="fw-bold" style="font-size:1.5rem;color:#4f46e5">\${data.puntaje}%</div>
                <div class="small text-muted">NLP: \${data.similitud}%</div>
            </div>
        </div>
        <div class="mb-3">
            <div class="small fw-bold text-uppercase text-muted mb-1">Explicación del algoritmo</div>
            <div class="p-3 rounded-3 small" style="background:#f8fafc;border:1px solid #e5e7eb;line-height:1.55">\${data.explicacion}</div>
        </div>
        <div class="mb-3">
            <div class="small fw-bold text-uppercase text-muted mb-1">Competencias registradas</div>
            <div class="small text-dark">\${data.habilidades || '—'}</div>
        </div>
        \${data.resumen ? `<div class="mb-2"><div class="small fw-bold text-uppercase text-muted mb-1">Extracto del CV</div><div class="small text-muted">\${data.resumen}</div></div>` : ''}
        \${data.archivo ? `<div class="mt-3"><a href="/Muni-IA/\${data.archivo}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-download me-1"></i>Descargar CV adjunto</a></div>` : ''}
    `;
    document.getElementById('detalleIAContent').innerHTML = html;
    new bootstrap.Modal(document.getElementById('modalDetalleIA')).show();
}
</script>
SCRIPT;
?>
