<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class DashboardController extends Controller {

    public function index(): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $rol = $this->currentUser['rol_nombre'] ?? '';

        // KPIs generales
        $totalTramites = (int)$db->query("SELECT COUNT(*) FROM tramites")->fetchColumn();
        $tramitesPendientes = (int)$db->query("SELECT COUNT(*) FROM tramites WHERE estado IN ('PENDIENTE','EN_REVISION','DERIVADO','OBSERVADO')")->fetchColumn();
        $tramitesHoy = (int)$db->query("SELECT COUNT(*) FROM tramites WHERE DATE(fecha_registro) = CURDATE()")->fetchColumn();
        $alertasRetraso = (int)$db->query("SELECT COUNT(*) FROM tramites WHERE alerta_retraso = 1 AND estado NOT IN ('FINALIZADO','APROBADO','RECHAZADO','ARCHIVADO')")->fetchColumn();
        $totalUsuarios = (int)$db->query("SELECT COUNT(*) FROM usuarios WHERE estado = 1")->fetchColumn();
        $totalCiudadanos = (int)$db->query("SELECT COUNT(*) FROM ciudadanos WHERE estado = 1")->fetchColumn();

        // Trámites por estado (para gráfico)
        $stmt = $db->query("SELECT estado, COUNT(*) as total FROM tramites GROUP BY estado ORDER BY total DESC");
        $tramitesEstado = $stmt->fetchAll();

        // Trámites por mes (últimos 6)
        $stmt = $db->query("
            SELECT DATE_FORMAT(fecha_registro, '%Y-%m') as mes, COUNT(*) as total
            FROM tramites WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY mes ORDER BY mes ASC
        ");
        $tramitesMes = $stmt->fetchAll();

        // Trámites recientes
        $stmt = $db->query("
            SELECT t.*, tt.nombre as tipo_tramite, c.nombres, c.apellidos, a.nombre as area_nombre
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN ciudadanos c ON t.fk_ciudadano_id = c.id
            LEFT JOIN areas a ON t.fk_area_actual_id = a.id
            ORDER BY t.fecha_registro DESC LIMIT 8
        ");
        $tramitesRecientes = $stmt->fetchAll();

        // Prioridades ML
        $stmt = $db->query("SELECT prioridad_ml, COUNT(*) as total FROM tramites WHERE prioridad_ml IS NOT NULL GROUP BY prioridad_ml");
        $prioridadesML = $stmt->fetchAll();

        // Análisis de Cuellos de Botella y Áreas Críticas
        $stmt = $db->query("
            SELECT
                a.id,
                a.nombre AS area_nombre,
                COUNT(t.id) AS total_tramites,
                SUM(CASE WHEN t.estado IN ('PENDIENTE','EN_REVISION','DERIVADO','OBSERVADO') THEN 1 ELSE 0 END) AS pendientes,
                SUM(CASE WHEN t.alerta_retraso = 1 AND t.estado NOT IN ('FINALIZADO','APROBADO','RECHAZADO','ARCHIVADO') THEN 1 ELSE 0 END) AS alertas,
                SUM(CASE WHEN t.prioridad_ml = 'ALTA' AND t.estado NOT IN ('FINALIZADO','APROBADO','RECHAZADO','ARCHIVADO') THEN 1 ELSE 0 END) AS criticos_ml,
                ROUND(AVG(DATEDIFF(COALESCE(t.fecha_finalizacion, NOW()), t.fecha_registro)), 1) AS dias_promedio
            FROM areas a
            LEFT JOIN tramites t ON t.fk_area_actual_id = a.id
            WHERE a.estado = 1
            GROUP BY a.id, a.nombre
            HAVING total_tramites > 0
            ORDER BY alertas DESC, pendientes DESC, dias_promedio DESC
            LIMIT 6
        ");
        $cuellosBotella = $stmt->fetchAll();

        // Resumen del módulo de Selección de Currículos (si ya existen tablas)
        $cvStats = [
            'convocatorias' => 0,
            'postulantes' => 0,
            'altamente_aptos' => 0,
            'promedio_ia' => 0,
        ];
        try {
            $cvStats['convocatorias'] = (int)$db->query("SELECT COUNT(*) FROM convocatorias WHERE estado = 'ACTIVA'")->fetchColumn();
            $rowCv = $db->query("
                SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN categoria_ml = 'ALTAMENTE_APTO' THEN 1 ELSE 0 END) AS top_aptos,
                    ROUND(AVG(puntaje_ml), 1) AS promedio
                FROM postulantes_cv
            ")->fetch();
            if ($rowCv) {
                $cvStats['postulantes'] = (int)($rowCv['total'] ?? 0);
                $cvStats['altamente_aptos'] = (int)($rowCv['top_aptos'] ?? 0);
                $cvStats['promedio_ia'] = (float)($rowCv['promedio'] ?? 0);
            }
        } catch (\Throwable $e) {
            // Las tablas de currículos se crearán automáticamente al abrir el módulo
        }

        // Notificaciones no leídas
        $stmt = $db->prepare("SELECT COUNT(*) FROM notificaciones WHERE fk_usuario_id = ? AND leido = 0");
        $stmt->execute([$this->currentUser['id']]);
        $notifNoLeidas = (int)$stmt->fetchColumn();

        $this->view('dashboard/index', compact(
            'totalTramites', 'tramitesPendientes', 'tramitesHoy', 'alertasRetraso',
            'totalUsuarios', 'totalCiudadanos', 'tramitesEstado', 'tramitesMes',
            'tramitesRecientes', 'prioridadesML', 'cuellosBotella', 'cvStats',
            'notifNoLeidas', 'rol'
        ));
    }
}
