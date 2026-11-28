<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - SIGDOC-YAU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f8f9fc 0%, #eef2ff 50%, #f5f3ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .error-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 24px;
            padding: 48px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 24px 64px rgba(79, 70, 229, 0.12);
        }
        .error-icon {
            width: 80px;
            height: 80px;
            background: #fef2f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 32px;
            color: #dc2626;
        }
        .error-code {
            font-size: 3rem;
            font-weight: 800;
            color: #4f46e5;
            line-height: 1;
            margin-bottom: 8px;
        }
        .error-title {
            font-size: 1.1rem;
            color: #475569;
            margin-bottom: 24px;
        }
        .error-message {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 32px;
            padding: 16px;
            background: #f8fafc;
            border-radius: 12px;
        }
        .btn-back {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 12px 32px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-back:hover {
            background: #3730a3;
            color: white;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="error-code"><?= $errorCode ?? 500 ?></div>
        <div class="error-title">Ha ocurrido un error inesperado</div>
        <div class="error-message">
            <i class="fas fa-info-circle me-2"></i>
            <?= $errorMessage ?? 'Por favor, intente nuevamente o contacte al administrador del sistema.' ?>
        </div>
        <a href="/Muni-IA/dashboard" class="btn-back">
            <i class="fas fa-arrow-left"></i> Volver al inicio
        </a>
    </div>
</body>
</html>