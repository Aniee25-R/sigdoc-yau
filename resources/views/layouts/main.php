<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGDOC-YAU | <?= $titulo ?? 'Municipalidad Provincial de Yau' ?></title>
    <link rel="icon" type="image/svg+xml" href="/Muni-IA/public/assets/img/logo-sigdoc-yau.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="/Muni-IA/public/assets/css/app.css">
    <link rel="stylesheet" href="/Muni-IA/public/assets/css/tramites.css">
</head>
<body>
    <?php if ($currentUser): ?>
        <?php require __DIR__ . '/../partials/navbar.php'; ?>
        <div class="sidebar">
            <?php require __DIR__ . '/../partials/sidebar.php'; ?>
        </div>
        <main>
            <div class="fade-in">
            <?= $content ?? '' ?>
            </div>
        </main>
    <?php else: ?>
        <?= $content ?? '' ?>
    <?php endif; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.10.0/sweetalert2.min.js"></script>
    <script src="/Muni-IA/public/assets/js/app.js"></script>
    <script src="/Muni-IA/public/assets/js/tramite-actions.js"></script>
    <?php if (isset($scripts)) echo $scripts; ?>
    <?php require __DIR__ . '/../partials/alerts.php'; ?>
</body>
</html>
