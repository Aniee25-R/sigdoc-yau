<?php
$rol = $currentUser['rol_nombre'] ?? '';

$menuGroups = [
    'ADMINISTRADOR' => [
        'Principal' => [
            ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/Muni-IA/dashboard'],
            ['label' => 'Trámites', 'icon' => 'fa-file-lines', 'url' => '/Muni-IA/tramites'],
            ['label' => 'Ciudadanos', 'icon' => 'fa-address-book', 'url' => '/Muni-IA/ciudadanos'],
            ['label' => 'Notificaciones', 'icon' => 'fa-bell', 'url' => '/Muni-IA/notificaciones'],
        ],
        'Inteligencia Artificial' => [
            ['label' => 'Selección de CVs', 'icon' => 'fa-user-tie', 'url' => '/Muni-IA/curriculos', 'badge' => 'IA'],
            ['label' => 'Modelos ML', 'icon' => 'fa-brain', 'url' => '/Muni-IA/ml/modelos'],
            ['label' => 'Reportes', 'icon' => 'fa-chart-bar', 'url' => '/Muni-IA/reportes'],
        ],
        'Administración' => [
            ['label' => 'Usuarios', 'icon' => 'fa-users', 'url' => '/Muni-IA/usuarios'],
            ['label' => 'Roles y Permisos', 'icon' => 'fa-shield-halved', 'url' => '/Muni-IA/roles'],
            ['label' => 'Auditoría', 'icon' => 'fa-clock-rotate-left', 'url' => '/Muni-IA/auditoria'],
            ['label' => 'Configuración', 'icon' => 'fa-sliders', 'url' => '/Muni-IA/configuracion'],
        ],
    ],
    'ALCALDIA' => [
        'Dirección Ejecutiva' => [
            ['label' => 'Dashboard Ejecutivo', 'icon' => 'fa-chart-pie', 'url' => '/Muni-IA/dashboard'],
            ['label' => 'Consulta Trámites', 'icon' => 'fa-file-lines', 'url' => '/Muni-IA/tramites'],
            ['label' => 'Selección de CVs', 'icon' => 'fa-user-tie', 'url' => '/Muni-IA/curriculos', 'badge' => 'IA'],
            ['label' => 'Reportes', 'icon' => 'fa-chart-bar', 'url' => '/Muni-IA/reportes'],
        ],
    ],
    'SECRETARIA_GENERAL' => [
        'Gestión Documental' => [
            ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/Muni-IA/dashboard'],
            ['label' => 'Trámites', 'icon' => 'fa-file-lines', 'url' => '/Muni-IA/tramites'],
            ['label' => 'Ciudadanos', 'icon' => 'fa-address-book', 'url' => '/Muni-IA/ciudadanos'],
            ['label' => 'Selección de CVs', 'icon' => 'fa-user-tie', 'url' => '/Muni-IA/curriculos', 'badge' => 'IA'],
            ['label' => 'Notificaciones', 'icon' => 'fa-bell', 'url' => '/Muni-IA/notificaciones'],
            ['label' => 'Reportes', 'icon' => 'fa-chart-bar', 'url' => '/Muni-IA/reportes'],
        ],
    ],
    'MESA_PARTES' => [
        'Atención Ciudadana' => [
            ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/Muni-IA/dashboard'],
            ['label' => 'Trámites', 'icon' => 'fa-file-lines', 'url' => '/Muni-IA/tramites'],
            ['label' => 'Ciudadanos', 'icon' => 'fa-address-book', 'url' => '/Muni-IA/ciudadanos'],
            ['label' => 'Notificaciones', 'icon' => 'fa-bell', 'url' => '/Muni-IA/notificaciones'],
        ],
    ],
    'JEFE_AREA' => [
        'Gestión de Área' => [
            ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/Muni-IA/dashboard'],
            ['label' => 'Trámites del Área', 'icon' => 'fa-folder-open', 'url' => '/Muni-IA/tramites'],
            ['label' => 'Selección de CVs', 'icon' => 'fa-user-tie', 'url' => '/Muni-IA/curriculos', 'badge' => 'IA'],
            ['label' => 'Notificaciones', 'icon' => 'fa-bell', 'url' => '/Muni-IA/notificaciones'],
            ['label' => 'Reportes', 'icon' => 'fa-chart-bar', 'url' => '/Muni-IA/reportes'],
        ],
    ],
    'PERSONAL_ADMIN' => [
        'Mi Espacio' => [
            ['label' => 'Dashboard', 'icon' => 'fa-chart-pie', 'url' => '/Muni-IA/dashboard'],
            ['label' => 'Mis Trámites', 'icon' => 'fa-tasks', 'url' => '/Muni-IA/tramites'],
            ['label' => 'Notificaciones', 'icon' => 'fa-bell', 'url' => '/Muni-IA/notificaciones'],
        ],
    ],
    'CIUDADANO' => [
        'Portal Ciudadano' => [
            ['label' => 'Mis Trámites', 'icon' => 'fa-file-contract', 'url' => '/Muni-IA/tramites'],
            ['label' => 'Consultar', 'icon' => 'fa-search', 'url' => '/Muni-IA/consulta'],
            ['label' => 'Notificaciones', 'icon' => 'fa-bell', 'url' => '/Muni-IA/notificaciones'],
        ],
    ],
];

$groups = $menuGroups[$rol] ?? $menuGroups['CIUDADANO'];
?>

<?php foreach ($groups as $groupTitle => $items): ?>
<div class="sidebar-section-label"><?= htmlspecialchars($groupTitle) ?></div>
<ul class="nav flex-column mb-1">
    <?php foreach ($items as $item): ?>
    <li class="nav-item">
        <a class="nav-link" href="<?= $item['url'] ?>">
            <i class="fas <?= $item['icon'] ?>"></i>
            <span><?= htmlspecialchars($item['label']) ?></span>
            <?php if (!empty($item['badge'])): ?>
                <span class="nav-pill-new"><?= htmlspecialchars($item['badge']) ?></span>
            <?php endif; ?>
        </a>
    </li>
    <?php endforeach; ?>
</ul>
<?php endforeach; ?>

<div class="sidebar-footer mt-auto">
    <div class="d-flex align-items-center gap-2 mb-1">
        <img src="/Muni-IA/public/assets/img/logo-sigdoc-yau.svg" alt="SIGDOC-YAU" width="24" height="24" style="border-radius:6px">
        <div>
            <div class="fw-bold text-dark" style="font-size:0.78rem;line-height:1.1">SIGDOC-YAU v2.0</div>
            <div style="font-size:0.68rem">Municipalidad Provincial de Yau</div>
        </div>
    </div>
    <div class="sidebar-compliance">
        <i class="fas fa-shield-halved"></i> Ley N° 29733 · Transparencia
    </div>
</div>
