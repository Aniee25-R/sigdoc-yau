<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGDOC-YAU | Municipalidad Provincial de Yau</title>
    <link rel="icon" type="image/svg+xml" href="/Muni-IA/public/assets/img/logo-sigdoc-yau.svg">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            min-height: 100vh;
            background: #f8f9fc;
            color: #0f172a;
        }

        .split-auth {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* ── PANEL IZQUIERDO: FORMULARIO SAAS LIMPIO ── */
        .auth-left {
            flex: 0.95;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 36px 56px;
            position: relative;
            z-index: 2;
        }

        .top-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .brand-logo-box {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.28);
        }
        .brand-lockup-text strong {
            display: block;
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            line-height: 1.1;
        }
        .brand-lockup-text strong span {
            color: #4f46e5;
        }
        .brand-lockup-text small {
            font-size: 11px;
            color: #6b7280;
            font-weight: 500;
        }

        .portal-link-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #4f46e5;
            background: #eef2ff;
            border: 1px solid #e0e7ff;
            padding: 7px 14px;
            border-radius: 100px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .portal-link-top:hover {
            background: #4f46e5;
            color: #fff;
        }

        .form-container {
            max-width: 410px;
            width: 100%;
            margin: 32px auto;
            animation: fadeSlide 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f5f3ff;
            color: #6d28d9;
            border: 1px solid #ede9fe;
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 11.5px;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .status-chip .pulse {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
        }

        .form-container h1 {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.6px;
            margin-bottom: 8px;
        }
        .form-container .subtitle {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.55;
            margin-bottom: 28px;
        }

        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 22px;
        }

        .field-group {
            margin-bottom: 18px;
        }
        .field-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }
        .input-shell {
            display: flex;
            align-items: center;
            background: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            transition: all 0.2s;
        }
        .input-shell:focus-within {
            background: #ffffff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.10);
        }
        .input-shell .ico {
            width: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 15px;
        }
        .input-shell:focus-within .ico { color: #4f46e5; }
        .input-shell input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 13.5px 14px 13.5px 0;
            font-size: 14.5px;
            font-family: inherit;
            color: #0f172a;
            outline: none;
        }
        .input-shell input::placeholder { color: #9ca3af; }
        .eye-btn {
            background: none;
            border: none;
            padding: 0 14px;
            color: #9ca3af;
            cursor: pointer;
            font-size: 15px;
        }
        .eye-btn:hover { color: #4f46e5; }

        .btn-login {
            width: 100%;
            margin-top: 8px;
            padding: 14.5px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.25);
            transition: all 0.25s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.34);
        }
        .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,0.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .btn-login.loading .spinner { display: block; }
        .btn-login.loading .btn-label, .btn-login.loading i { display: none; }

        .citizen-cta {
            margin-top: 24px;
            padding: 15px 16px;
            border-radius: 14px;
            background: #f8f9fc;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .citizen-cta-text strong {
            display: block;
            font-size: 13px;
            color: #111827;
        }
        .citizen-cta-text span {
            font-size: 12px;
            color: #6b7280;
        }
        .citizen-cta a {
            white-space: nowrap;
            font-size: 12.5px;
            font-weight: 700;
            color: #4f46e5;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #c7d2fe;
            transition: all 0.2s;
        }
        .citizen-cta a:hover {
            background: #4f46e5;
            color: #fff;
            border-color: #4f46e5;
        }

        .auth-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 11.5px;
            color: #9ca3af;
            border-top: 1px solid #f3f4f6;
            padding-top: 16px;
        }
        .auth-footer span i { color: #4f46e5; margin-right: 4px; }

        /* ── PANEL DERECHO: SHOWCASE ÍNDIGO / VIOLETA MODERNO ── */
        .auth-right {
            flex: 1.05;
            background: linear-gradient(145deg, #312e81 0%, #4f46e5 48%, #7c3aed 100%);
            padding: 56px 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            color: #fff;
        }

        .grid-bg {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.06) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(circle at 50% 50%, black 35%, transparent 80%);
            -webkit-mask-image: radial-gradient(circle at 50% 50%, black 35%, transparent 80%);
        }

        .glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.35;
            pointer-events: none;
        }
        .glow-1 { width: 420px; height: 420px; background: #a855f7; top: -120px; right: -80px; }
        .glow-2 { width: 360px; height: 360px; background: #38bdf8; bottom: -100px; left: -80px; }

        .showcase {
            position: relative;
            z-index: 2;
            max-width: 520px;
            width: 100%;
        }

        .showcase-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.22);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .showcase h2 {
            font-size: 32px;
            font-weight: 800;
            line-height: 1.18;
            letter-spacing: -0.7px;
            margin-bottom: 14px;
        }
        .showcase p.lead-copy {
            font-size: 14.5px;
            color: rgba(255,255,255,0.82);
            line-height: 1.6;
            margin-bottom: 32px;
        }

        .cap-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .cap-card {
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 18px;
            transition: transform 0.25s, background 0.25s;
        }
        .cap-card:hover {
            transform: translateY(-4px);
            background: rgba(255,255,255,0.16);
        }
        .cap-ico {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255,255,255,0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-bottom: 12px;
        }
        .cap-card h3 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .cap-card p {
            font-size: 12px;
            color: rgba(255,255,255,0.78);
            line-height: 1.5;
        }

        .metrics-strip {
            margin-top: 22px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            background: rgba(15, 23, 42, 0.24);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 14px;
            padding: 14px 16px;
        }
        .metric-item strong {
            display: block;
            font-size: 19px;
            font-weight: 800;
        }
        .metric-item span {
            font-size: 11px;
            color: rgba(255,255,255,0.72);
        }

        @media (max-width: 960px) {
            .split-auth { flex-direction: column; }
            .auth-left, .auth-right { padding: 36px 24px; }
            .cap-grid { grid-template-columns: 1fr; }
            .showcase h2 { font-size: 25px; }
        }
    </style>
</head>
<body>

<div class="split-auth">
    <!-- PANEL IZQUIERDO: FORMULARIO -->
    <div class="auth-left">
        <div class="top-brand">
            <a href="/Muni-IA/login" class="brand-lockup">
                <img src="/Muni-IA/public/assets/img/logo-sigdoc-yau.svg" alt="Logo SIGDOC-YAU" width="44" height="44" style="border-radius:12px;box-shadow:0 8px 20px rgba(79,70,229,0.28)">
                <div class="brand-lockup-text">
                    <strong>SIGDOC-<span>YAU</span></strong>
                    <small>Municipalidad Provincial de Yau</small>
                </div>
            </a>
            <a href="/Muni-IA/consulta" class="portal-link-top">
                <i class="fas fa-magnifying-glass"></i> Consulta Pública
            </a>
        </div>

        <div class="form-container">
            <div class="status-chip">
                <span class="pulse"></span>
                Plataforma GovTech · Machine Learning Activo
            </div>

            <h1>Bienvenido de nuevo</h1>
            <p class="subtitle">Inicia sesión para gestionar trámites municipales, alertas ciudadanas y evaluación inteligente de currículos.</p>

            <?php if ($error ?? false): ?>
            <div class="alert-error">
                <i class="fas fa-circle-exclamation"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
            <?php endif; ?>

            <form action="/Muni-IA/login" method="POST" id="loginForm" autocomplete="off">
                <div class="field-group">
                    <label for="email">Correo institucional</label>
                    <div class="input-shell">
                        <span class="ico"><i class="far fa-envelope"></i></span>
                        <input type="email" id="email" name="email" placeholder="admin@muniyau.gob.pe" required autofocus>
                    </div>
                </div>

                <div class="field-group">
                    <label for="password">Contraseña</label>
                    <div class="input-shell">
                        <span class="ico"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                        <button type="button" class="eye-btn" id="togglePass" tabindex="-1" title="Mostrar u ocultar contraseña">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    <span class="btn-label">Ingresar al panel</span>
                    <i class="fas fa-arrow-right"></i>
                    <div class="spinner"></div>
                </button>
            </form>

            <div class="citizen-cta">
                <div class="citizen-cta-text">
                    <strong>¿Eres ciudadano?</strong>
                    <span>Revisa el estado y alertas de tu trámite en tiempo real.</span>
                </div>
                <a href="/Muni-IA/consulta">Consultar <i class="fas fa-arrow-up-right-from-square ms-1"></i></a>
            </div>
        </div>

        <div class="auth-footer">
            <span><i class="fas fa-shield-halved"></i>Protección de Datos (Ley N° 29733)</span>
            <span>SIGDOC-YAU v2.0 &copy; <?= date('Y') ?></span>
        </div>
    </div>

    <!-- PANEL DERECHO: SHOWCASE -->
    <div class="auth-right">
        <div class="grid-bg"></div>
        <div class="glow glow-1"></div>
        <div class="glow glow-2"></div>

        <div class="showcase">
            <div class="showcase-pill">
                <i class="fas fa-microchip"></i>
                Modernización Municipal con Inteligencia Artificial
            </div>
            <h2>Gestión documental ágil y selección inteligente de talento</h2>
            <p class="lead-copy">
                Centraliza los trámites de la <strong>Municipalidad Provincial de Yau</strong>, prioriza casos críticos con algoritmos predictivos y evalúa currículos de forma transparente.
            </p>

            <div class="cap-grid">
                <div class="cap-card">
                    <div class="cap-ico"><i class="fas fa-wand-magic-sparkles"></i></div>
                    <h3>Priorización Predictiva</h3>
                    <p>Clasifica automáticamente trámites críticos (Random Forest) para reducir colas y errores.</p>
                </div>
                <div class="cap-card">
                    <div class="cap-ico"><i class="fas fa-user-tie"></i></div>
                    <h3>Selección de Currículos</h3>
                    <p>Analiza y rankea CVs por afinidad al puesto usando procesamiento de texto (TF-IDF).</p>
                </div>
                <div class="cap-card">
                    <div class="cap-ico"><i class="fas fa-gauge-high"></i></div>
                    <h3>Cuellos de Botella</h3>
                    <p>Detecta áreas críticas y trámites con riesgo de retraso antes de vencer plazos.</p>
                </div>
                <div class="cap-card">
                    <div class="cap-ico"><i class="fas fa-bell"></i></div>
                    <h3>Alertas Ciudadanas</h3>
                    <p>Transparencia total con seguimiento en línea y notificaciones oportunas.</p>
                </div>
            </div>

            <div class="metrics-strip">
                <div class="metric-item">
                    <strong>-60%</strong>
                    <span>Tiempo de espera</span>
                </div>
                <div class="metric-item">
                    <strong>4 Modelos</strong>
                    <span>ML & NLP activos</span>
                </div>
                <div class="metric-item">
                    <strong>100%</strong>
                    <span>Trazabilidad digital</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('togglePass').addEventListener('click', function() {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'far fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'far fa-eye';
        }
    });

    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnLogin');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>
</body>
</html>
