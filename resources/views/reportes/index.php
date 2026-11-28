<!-- ═══ CABECERA ═══ -->
<div class="page-header">
    <h1><i class="fas fa-chart-bar"></i>Reportes</h1>
    <div class="header-actions">
        <span style="font-size:.82rem;color:#64748b"><i class="fas fa-calendar me-1"></i><?= date('d/m/Y') ?></span>
    </div>
</div>

<div class="px-3 pb-4">

    <!-- ── Título sección ── -->
    <p style="color:#64748b;font-size:.88rem;margin-bottom:20px">
        Selecciona el tipo de reporte que deseas visualizar o exporta los datos del sistema.
    </p>

    <!-- ── Cards de reportes ── -->
    <div class="row g-4 mb-4">

        <!-- Trámites -->
        <div class="col-md-4">
            <div class="card h-100" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden;transition:transform .2s,box-shadow .2s"
                 onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 28px rgba(12,46,105,.13)'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 12px rgba(0,0,0,.07)'">
                <!-- Franja superior -->
                <div style="height:5px;background:linear-gradient(90deg,#4f46e5,#7c3aed)"></div>
                <div class="card-body p-4">
                    <!-- Icono -->
                    <div style="width:56px;height:56px;border-radius:14px;background:#eef2ff;display:flex;align-items:center;justify-content:center;margin-bottom:18px">
                        <i class="fas fa-file-alt fa-lg" style="color:#4f46e5"></i>
                    </div>
                    <h5 style="font-weight:700;color:#0f172a;font-size:1.05rem;margin-bottom:6px">Trámites</h5>
                    <p style="color:#475569;font-size:.85rem;line-height:1.55;margin-bottom:20px">
                        Reporte detallado de trámites por período, estado y área. Incluye filtros de fecha y exportación.
                    </p>
                    <a href="/Muni-IA/reportes/tramites"
                       style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;border-radius:10px;padding:9px 20px;font-size:.85rem;font-weight:600;text-decoration:none;transition:opacity .15s"
                       onmouseover="this.style.opacity='.9'"
                       onmouseout="this.style.opacity='1'">
                        <i class="fas fa-arrow-right"></i> Ver Reporte
                    </a>
                </div>
            </div>
        </div>

        <!-- Tiempos de Atención -->
        <div class="col-md-4">
            <div class="card h-100" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden;transition:transform .2s,box-shadow .2s"
                 onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 28px rgba(217,119,6,.15)'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 12px rgba(0,0,0,.07)'">
                <div style="height:5px;background:linear-gradient(90deg,#d97706,#f59e0b)"></div>
                <div class="card-body p-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:#fffbeb;display:flex;align-items:center;justify-content:center;margin-bottom:18px">
                        <i class="fas fa-clock fa-lg" style="color:#d97706"></i>
                    </div>
                    <h5 style="font-weight:700;color:#0f172a;font-size:1.05rem;margin-bottom:6px">Tiempos de Atención</h5>
                    <p style="color:#475569;font-size:.85rem;line-height:1.55;margin-bottom:20px">
                        Análisis de tiempos promedio de resolución por tipo de trámite, área y período.
                    </p>
                    <a href="/Muni-IA/reportes/tiempos"
                       style="display:inline-flex;align-items:center;gap:8px;background:#d97706;color:#fff;border-radius:10px;padding:9px 20px;font-size:.85rem;font-weight:600;text-decoration:none;transition:background .15s"
                       onmouseover="this.style.background='#b45309'"
                       onmouseout="this.style.background='#d97706'">
                        <i class="fas fa-arrow-right"></i> Ver Reporte
                    </a>
                </div>
            </div>
        </div>

        <!-- Métricas ML -->
        <div class="col-md-4">
            <div class="card h-100" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07);overflow:hidden;transition:transform .2s,box-shadow .2s"
                 onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 28px rgba(139,92,246,.15)'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 12px rgba(0,0,0,.07)'">
                <div style="height:5px;background:linear-gradient(90deg,#7c3aed,#8b5cf6)"></div>
                <div class="card-body p-4">
                    <div style="width:56px;height:56px;border-radius:14px;background:#f5f3ff;display:flex;align-items:center;justify-content:center;margin-bottom:18px">
                        <i class="fas fa-brain fa-lg" style="color:#7c3aed"></i>
                    </div>
                    <h5 style="font-weight:700;color:#0f172a;font-size:1.05rem;margin-bottom:6px">Métricas ML</h5>
                    <p style="color:#475569;font-size:.85rem;line-height:1.55;margin-bottom:20px">
                        Rendimiento de los modelos de Machine Learning: accuracy, F1-score, precisión y recall.
                    </p>
                    <a href="/Muni-IA/ml/modelos"
                       style="display:inline-flex;align-items:center;gap:8px;background:#7c3aed;color:#fff;border-radius:10px;padding:9px 20px;font-size:.85rem;font-weight:600;text-decoration:none;transition:background .15s"
                       onmouseover="this.style.background='#6d28d9'"
                       onmouseout="this.style.background='#7c3aed'">
                        <i class="fas fa-arrow-right"></i> Ver Reporte
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- ── Exportar datos ── -->
    <div class="card" style="border:none;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.07)">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:40px;height:40px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center">
                    <i class="fas fa-download" style="color:#16a34a"></i>
                </div>
                <div>
                    <div style="font-weight:700;color:#0f172a;font-size:.95rem">Exportar Datos</div>
                    <div style="font-size:.8rem;color:#64748b">Descarga los datos del sistema en el formato que prefieras</div>
                </div>
            </div>

            <div class="d-flex gap-3 flex-wrap">
                <a href="/Muni-IA/reportes/exportar?tipo=tramites&formato=csv"
                   style="display:inline-flex;align-items:center;gap:8px;background:#16a34a;color:#fff;border-radius:10px;padding:10px 22px;font-size:.85rem;font-weight:600;text-decoration:none;transition:background .15s"
                   onmouseover="this.style.background='#15803d'"
                   onmouseout="this.style.background='#16a34a'">
                    <i class="fas fa-file-csv"></i> Exportar CSV
                </a>
                <a href="/Muni-IA/reportes/exportar?tipo=tramites&formato=excel"
                   style="display:inline-flex;align-items:center;gap:8px;background:#15803d;color:#fff;border-radius:10px;padding:10px 22px;font-size:.85rem;font-weight:600;text-decoration:none;transition:background .15s"
                   onmouseover="this.style.background='#166534'"
                   onmouseout="this.style.background='#15803d'">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </a>
            </div>
        </div>
    </div>

</div>
