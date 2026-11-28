<?php
$flashSuccess = \App\Core\Session::getFlash('success');
$flashError   = \App\Core\Session::getFlash('error');
$flashWarning = \App\Core\Session::getFlash('warning');
$flashInfo    = \App\Core\Session::getFlash('info');

if (!$flashSuccess && !$flashError && !$flashWarning && !$flashInfo) return;

$type    = $flashSuccess ? 'success' : ($flashError ? 'error' : ($flashWarning ? 'warning' : 'info'));
$message = $flashSuccess ?? $flashError ?? $flashWarning ?? $flashInfo;
$colors  = ['success' => '#4f46e5', 'error' => '#ef4444', 'warning' => '#d97706', 'info' => '#4f46e5'];
$titles  = ['success' => '¡Operación exitosa!', 'error' => 'Error', 'warning' => 'Atención', 'info' => 'Información'];
?>
<script>
Swal.fire({
    icon:               <?= json_encode($type) ?>,
    title:              <?= json_encode($titles[$type]) ?>,
    text:               <?= json_encode($message) ?>,
    confirmButtonColor: <?= json_encode($colors[$type]) ?>,
    confirmButtonText:  'Aceptar'<?php if ($type !== 'error'): ?>,
    timer:              4000,
    timerProgressBar:   true<?php endif; ?>
});
</script>
