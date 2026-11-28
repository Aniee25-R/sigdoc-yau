<?php
/**
 * Front Controller - SIGED-PAT
 * Sistema Inteligente de Gestión Documental y Priorización Automática de Trámites
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);

date_default_timezone_set('America/Lima');

// Autoload
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';
    if (str_starts_with($class, $prefix)) {
        $file = $baseDir . substr($class, strlen($prefix)) . '.php';
        $file = str_replace('\\', '/', $file);
        if (file_exists($file)) { require $file; }
    }
});

use App\Core\Router;
use App\Core\Request;
use App\Core\Session;

Session::init();

$router = new Router();
$request = new Request();

// ============================================================
// RAÍZ → Login
// ============================================================
$router->get('/Muni-IA', ['App\Controllers\AuthController', 'showLoginForm']);
$router->get('/Muni-IA/', ['App\Controllers\AuthController', 'showLoginForm']);

// ============================================================
// AUTENTICACIÓN
// ============================================================
$router->get('/Muni-IA/login', ['App\Controllers\AuthController', 'showLoginForm']);
$router->post('/Muni-IA/login', ['App\Controllers\AuthController', 'login']);
$router->post('/Muni-IA/logout', ['App\Controllers\AuthController', 'logout']);

// ============================================================
// DASHBOARD
// ============================================================
$router->get('/Muni-IA/dashboard', ['App\Controllers\DashboardController', 'index']);

// ============================================================
// USUARIOS
// ============================================================
$router->get('/Muni-IA/usuarios', ['App\Controllers\UsuarioController', 'index']);
$router->post('/Muni-IA/usuarios', ['App\Controllers\UsuarioController', 'store']);
$router->get('/Muni-IA/usuarios/{id}/editar', ['App\Controllers\UsuarioController', 'edit']);
$router->post('/Muni-IA/usuarios/{id}', ['App\Controllers\UsuarioController', 'update']);
$router->post('/Muni-IA/usuarios/{id}/eliminar', ['App\Controllers\UsuarioController', 'delete']);
$router->post('/Muni-IA/usuarios/{id}/reactivar', ['App\Controllers\UsuarioController', 'reactivar']);
$router->post('/Muni-IA/usuarios/{id}/destruir', ['App\Controllers\UsuarioController', 'destroy']);

// ============================================================
// ROLES
// ============================================================
$router->get('/Muni-IA/roles', ['App\Controllers\RolController', 'index']);
$router->post('/Muni-IA/roles', ['App\Controllers\RolController', 'store']);
$router->get('/Muni-IA/roles/{id}/editar', ['App\Controllers\RolController', 'edit']);
$router->post('/Muni-IA/roles/{id}', ['App\Controllers\RolController', 'update']);
$router->get('/Muni-IA/roles/{id}/permisos', ['App\Controllers\RolController', 'permisos']);
$router->post('/Muni-IA/roles/{id}/permisos', ['App\Controllers\RolController', 'updatePermisos']);

// ============================================================
// CIUDADANOS / PERSONAS
// ============================================================
$router->get('/Muni-IA/ciudadanos', ['App\Controllers\CiudadanoController', 'index']);
$router->post('/Muni-IA/ciudadanos', ['App\Controllers\CiudadanoController', 'store']);
// Rutas estáticas ANTES que las dinámicas /{id}
$router->post('/Muni-IA/ciudadanos/buscar', ['App\Controllers\CiudadanoController', 'buscar']);
$router->get('/Muni-IA/ciudadanos/api/dni', ['App\Controllers\CiudadanoController', 'consultarDni']);
$router->get('/Muni-IA/ciudadanos/api/ruc', ['App\Controllers\CiudadanoController', 'consultarRuc']);
// Rutas dinámicas
$router->get('/Muni-IA/ciudadanos/{id}/editar', ['App\Controllers\CiudadanoController', 'edit']);
$router->post('/Muni-IA/ciudadanos/{id}/desactivar', ['App\Controllers\CiudadanoController', 'delete']);
$router->post('/Muni-IA/ciudadanos/{id}/reactivar', ['App\Controllers\CiudadanoController', 'reactivar']);
$router->post('/Muni-IA/ciudadanos/{id}/destruir', ['App\Controllers\CiudadanoController', 'destroy']);
$router->post('/Muni-IA/ciudadanos/{id}', ['App\Controllers\CiudadanoController', 'update']);
$router->get('/Muni-IA/ciudadanos/{id}', ['App\Controllers\CiudadanoController', 'show']);

// ============================================================
// TRÁMITES
// ============================================================
$router->get('/Muni-IA/tramites', ['App\Controllers\TramiteController', 'index']);
$router->post('/Muni-IA/tramites', ['App\Controllers\TramiteController', 'store']);
$router->get('/Muni-IA/tramites/{id}', ['App\Controllers\TramiteController', 'show']);
$router->post('/Muni-IA/tramites/{id}/derivar', ['App\Controllers\TramiteController', 'derivar']);
$router->post('/Muni-IA/tramites/{id}/asignar', ['App\Controllers\TramiteController', 'asignar']);
$router->post('/Muni-IA/tramites/{id}/observar', ['App\Controllers\TramiteController', 'observar']);
$router->post('/Muni-IA/tramites/{id}/finalizar', ['App\Controllers\TramiteController', 'finalizar']);
$router->get('/Muni-IA/tramites/{id}/seguimiento', ['App\Controllers\TramiteController', 'seguimiento']);

// ============================================================
// DOCUMENTOS
// ============================================================
$router->post('/Muni-IA/tramites/{id}/documentos/subir', ['App\Controllers\DocumentoController', 'upload']);
$router->get('/Muni-IA/documentos/{id}/descargar', ['App\Controllers\DocumentoController', 'download']);
$router->post('/Muni-IA/documentos/{id}/eliminar', ['App\Controllers\DocumentoController', 'delete']);

// ============================================================
// SELECCIÓN DE CURRÍCULOS (ML / NLP)
// ============================================================
$router->get('/Muni-IA/curriculos', ['App\Controllers\CurriculoController', 'index']);
$router->post('/Muni-IA/curriculos/convocatorias', ['App\Controllers\CurriculoController', 'storeConvocatoria']);
$router->post('/Muni-IA/curriculos/postulantes', ['App\Controllers\CurriculoController', 'storePostulante']);
$router->post('/Muni-IA/curriculos/postulantes/{id}/estado', ['App\Controllers\CurriculoController', 'cambiarEstado']);
$router->post('/Muni-IA/curriculos/postulantes/{id}/reevaluar', ['App\Controllers\CurriculoController', 'reevaluar']);
$router->post('/Muni-IA/curriculos/postulantes/{id}/eliminar', ['App\Controllers\CurriculoController', 'eliminarPostulante']);

// ============================================================
// ML - PRIORIZACIÓN
// ============================================================
$router->post('/Muni-IA/tramites/priorizar', ['App\Controllers\MlController', 'priorizar']);
$router->post('/Muni-IA/tramites/predecir-tiempo', ['App\Controllers\MlController', 'predecirTiempo']);
$router->post('/Muni-IA/tramites/detectar-retraso', ['App\Controllers\MlController', 'detectarRetraso']);
$router->get('/Muni-IA/ml/modelos', ['App\Controllers\MlController', 'modelos']);
$router->post('/Muni-IA/ml/reentrenar', ['App\Controllers\MlController', 'reentrenar']);
$router->get('/Muni-IA/ml/health', ['App\Controllers\MlController', 'health']);

// ============================================================
// NOTIFICACIONES
// ============================================================
$router->get('/Muni-IA/notificaciones', ['App\Controllers\NotificacionController', 'index']);
$router->post('/Muni-IA/notificaciones/{id}/leer', ['App\Controllers\NotificacionController', 'marcarLeida']);
$router->get('/Muni-IA/notificaciones/no-leidas', ['App\Controllers\NotificacionController', 'noLeidas']);

// ============================================================
// REPORTES
// ============================================================
$router->get('/Muni-IA/reportes', ['App\Controllers\ReporteController', 'index']);
$router->get('/Muni-IA/reportes/tramites', ['App\Controllers\ReporteController', 'tramites']);
$router->get('/Muni-IA/reportes/tiempos', ['App\Controllers\ReporteController', 'tiempos']);
$router->post('/Muni-IA/reportes/exportar', ['App\Controllers\ReporteController', 'exportar']);
$router->get('/Muni-IA/reportes/exportar',  ['App\Controllers\ReporteController', 'exportar']);

// ============================================================
// AUDITORÍA
// ============================================================
$router->get('/Muni-IA/auditoria', ['App\Controllers\AuditoriaController', 'index']);

// ============================================================
// CONFIGURACIÓN
// ============================================================
$router->get('/Muni-IA/configuracion', ['App\Controllers\ConfiguracionController', 'index']);
$router->post('/Muni-IA/configuracion', ['App\Controllers\ConfiguracionController', 'update']);

// ============================================================
// CONSULTA PÚBLICA
// ============================================================
$router->get('/Muni-IA/consulta', ['App\Controllers\TramiteController', 'consultaPublica']);
$router->post('/Muni-IA/consulta', ['App\Controllers\TramiteController', 'buscarTramite']);

// ============================================================
// MANEJO GLOBAL DE ERRORES
// ============================================================
set_exception_handler(function (\Throwable $e) {
    http_response_code(500);
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Error interno del servidor. Contacte al administrador.']);
        exit;
    }
    $viewFile = __DIR__ . '/resources/views/errors/500.php';
    if (file_exists($viewFile)) {
        $errorMessage = 'Ha ocurrido un error inesperado. Por favor, intente nuevamente o contacte al administrador.';
        $errorCode = 500;
        include $viewFile;
    } else {
        echo '<!DOCTYPE html><html><head><title>Error</title><style>body{font-family:sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;background:#f5f5f5}.card{background:white;padding:40px;border-radius:12px;box-shadow:0 4px 6px rgba(0,0,0,0.1);text-align:center}i{font-size:48px;color:#dc3545;margin-bottom:16px}h2{color:#333;margin-bottom:8px}p{color:#666}</style></head><body><div class="card"><i>⚠</i><h2>Error Interno</h2><p>Ha ocurrido un error inesperado. Por favor, intente nuevamente.</p></div></body></html>';
    }
    exit;
});

// ============================================================
// EJECUTAR
// ============================================================
try {
    $router->dispatch($request);
} catch (\Exception $e) {
    throw $e;
}
