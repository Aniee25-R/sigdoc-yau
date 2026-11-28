<?php
$iniciales = strtoupper(
    mb_substr($currentUser['nombres'] ?? 'U', 0, 1) .
    mb_substr($currentUser['apellidos'] ?? '', 0, 1)
);
?>
<nav class="navbar navbar-expand-md fixed-top">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-3">
            <button class="navbar-toggler border-0 p-1 d-md-none" type="button" style="color:var(--dark);font-size:1.25rem">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand d-flex align-items-center" href="/Muni-IA/dashboard">
                <img src="/Muni-IA/public/assets/img/logo-sigdoc-yau.svg" alt="SIGDOC-YAU" width="38" height="38" style="border-radius:10px;box-shadow:0 4px 12px rgba(79,70,229,0.22)">
                <span>SIGDOC-<strong>YAU</strong></span>
            </a>
            <span class="navbar-entity-pill d-none d-lg-inline-flex">
                <i class="fas fa-microchip"></i>
                Municipalidad Provincial de Yau · IA
            </span>
        </div>

        <div class="d-flex align-items-center gap-2 ms-auto">
            <a href="/Muni-IA/consulta" target="_blank" class="btn btn-sm btn-outline-primary d-none d-lg-inline-flex" title="Abrir Portal Ciudadano">
                <i class="fas fa-globe"></i> Portal Ciudadano
            </a>

            <div class="dropdown">
                <button class="notif-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notificaciones">
                    <i class="far fa-bell"></i>
                    <span class="notif-badge" id="notifBadge">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end" id="notifMenu" style="width:340px;max-height:420px;overflow-y:auto"></div>
            </div>

            <div class="nav-user-chip d-none d-md-flex">
                <div class="nav-user-avatar"><?= htmlspecialchars($iniciales) ?></div>
                <div class="nav-user-info">
                    <div class="nav-user-name"><?= htmlspecialchars(($currentUser['nombres'] ?? '') . ' ' . ($currentUser['apellidos'] ?? '')) ?></div>
                    <div class="nav-user-role"><?= htmlspecialchars($currentUser['rol_nombre'] ?? '') ?></div>
                </div>
            </div>

            <a href="/Muni-IA/logout" class="nav-icon-btn logout-btn" title="Cerrar sesión"
               onclick="event.preventDefault();document.getElementById('logoutForm').submit()">
                <i class="fas fa-arrow-right-from-bracket"></i>
            </a>
            <form id="logoutForm" action="/Muni-IA/logout" method="POST" style="display:none"></form>
        </div>
    </div>
</nav>
