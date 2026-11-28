<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ReporteController extends Controller {

    public function index(): void {
        $this->requireAuth();
        $this->view('reportes/index');
    }

    public function tramites(): void {
        $this->requireAuth();
        $db = Database::getInstance();

        $desde = $this->request->get('desde', date('Y-m-d', strtotime('-30 days')));
        $hasta = $this->request->get('hasta', date('Y-m-d'));

        $stmt = $db->prepare("
            SELECT t.*, tt.nombre as tipo_tramite, a.nombre as area_nombre,
                   COALESCE(pn.nombres, '') as nombres,
                   COALESCE(
                       CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno),
                       pj.razon_social,
                       ''
                   ) as apellidos
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN areas a ON t.fk_area_actual_id = a.id
            LEFT JOIN personas p ON t.fk_ciudadano_id = p.id
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            WHERE DATE(t.fecha_registro) BETWEEN ? AND ?
            ORDER BY t.fecha_registro DESC
        ");
        $stmt->execute([$desde, $hasta]);
        $tramites = $stmt->fetchAll();

        $this->view('reportes/tramites', compact('tramites', 'desde', 'hasta'));
    }

    public function tiempos(): void {
        $this->requireAuth();
        $db = Database::getInstance();

        $stmt = $db->query("
            SELECT tt.nombre as tipo_tramite,
                   AVG(DATEDIFF(COALESCE(t.fecha_finalizacion, NOW()), t.fecha_registro)) as tiempo_promedio,
                   COUNT(*) as total,
                   AVG(t.complejidad) as complejidad_promedio
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            WHERE t.estado IN ('APROBADO','FINALIZADO','RECHAZADO')
            GROUP BY tt.nombre ORDER BY tiempo_promedio DESC
        ");
        $tiempos = $stmt->fetchAll();

        $this->view('reportes/tiempos', compact('tiempos'));
    }

    public function exportar(): void {
        $this->requireAuth();

        $formato = $this->request->get('formato', 'csv');
        $desde   = $this->request->get('desde',   date('Y-m-d', strtotime('-30 days')));
        $hasta   = $this->request->get('hasta',   date('Y-m-d'));

        $db = Database::getInstance();

        $stmt = $db->prepare("
            SELECT
                t.codigo_expediente                                          AS 'Expediente',
                tt.nombre                                                    AS 'Tipo de Tramite',
                a.nombre                                                     AS 'Area',
                COALESCE(pn.nombres, '')                                     AS 'Nombres',
                COALESCE(CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno),
                         pj.razon_social, '')                                AS 'Apellidos / Razon Social',
                p.num_documento                                              AS 'Documento',
                t.estado                                                     AS 'Estado',
                COALESCE(t.prioridad_ml, 'N/A')                             AS 'Prioridad ML',
                t.complejidad                                                AS 'Complejidad',
                DATE_FORMAT(t.fecha_registro, '%d/%m/%Y %H:%i')             AS 'Fecha Registro',
                IFNULL(DATE_FORMAT(t.fecha_finalizacion,'%d/%m/%Y'),'—')    AS 'Fecha Fin',
                DATEDIFF(COALESCE(t.fecha_finalizacion, NOW()),
                         t.fecha_registro)                                   AS 'Dias Atencion'
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN areas a          ON t.fk_area_actual_id  = a.id
            LEFT JOIN personas p  ON t.fk_ciudadano_id    = p.id
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            WHERE DATE(t.fecha_registro) BETWEEN ? AND ?
            ORDER BY t.fecha_registro DESC
            LIMIT 5000
        ");
        $stmt->execute([$desde, $hasta]);
        $data = $stmt->fetchAll();

        $filename = 'reporte_tramites_' . date('Ymd_His');

        if ($formato === 'excel') {
            // Excel via HTML table — abre directamente en Excel sin librería externa
            header('Content-Type: application/vnd.ms-excel; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '.xls"');
            header('Cache-Control: max-age=0');

            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office"
                        xmlns:x="urn:schemas-microsoft-com:office:excel"
                        xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head><meta charset="UTF-8">
                  <!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets>
                  <x:ExcelWorksheet><x:Name>Tramites</x:Name>
                  <x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions>
                  </x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->
                  </head><body>';
            echo '<table border="1" cellspacing="0" cellpadding="4">';

            // Encabezados
            if (!empty($data)) {
                echo '<tr style="background:#0c2e69;color:#fff;font-weight:bold">';
                foreach (array_keys($data[0]) as $col) {
                    echo '<th>' . htmlspecialchars($col) . '</th>';
                }
                echo '</tr>';
            }

            // Filas
            foreach ($data as $i => $row) {
                $bg = $i % 2 === 0 ? '#ffffff' : '#f8fafc';
                echo '<tr style="background:' . $bg . '">';
                foreach ($row as $cell) {
                    echo '<td>' . htmlspecialchars((string)$cell) . '</td>';
                }
                echo '</tr>';
            }

            echo '</table></body></html>';

        } else {
            // CSV estándar con BOM para Excel
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
            header('Cache-Control: max-age=0');

            $output = fopen('php://output', 'w');
            // BOM UTF-8 para que Excel abra correctamente los acentos
            fputs($output, "\xEF\xBB\xBF");

            if (!empty($data)) {
                fputcsv($output, array_keys($data[0]), ';');
                foreach ($data as $row) {
                    fputcsv($output, array_values($row), ';');
                }
            }

            fclose($output);
        }

        exit;
    }
}
