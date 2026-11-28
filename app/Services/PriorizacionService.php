<?php

namespace App\Services;

use App\Core\Database;

class PriorizacionService
{
    private MlIntegratorService $mlService;

    public function __construct()
    {
        $this->mlService = new MlIntegratorService();
    }

    /**
     * Prioriza un trámite usando ML + reglas de negocio
     */
    public function priorizarTramite(int $tramiteId): array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("
            SELECT t.*, tt.tiempo_promedio_dias, tt.complejidad_default,
                   p.tipo_persona as ciudadano_tipo,
                   (SELECT COUNT(*) FROM documentos d WHERE d.fk_tramite_id = t.id) as docs_count
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN personas p ON t.fk_ciudadano_id = p.id
            WHERE t.id = ?
        ");
        $stmt->execute([$tramiteId]);
        $tramite = $stmt->fetch();

        if (!$tramite) {
            throw new \Exception("Trámite no encontrado");
        }

        $data = [
            'tramite_id' => $tramiteId,
            'tipo_tramite_id' => $tramite['fk_tipo_tramite_id'],
            'area_id' => $tramite['fk_area_actual_id'],
            'complejidad' => $tramite['complejidad'],
            'hora_ingreso' => (int) date('G', strtotime($tramite['fecha_registro'])),
            'dia_semana' => (int) date('w', strtotime($tramite['fecha_registro'])),
            'mes' => (int) date('n', strtotime($tramite['fecha_registro'])),
            'observaciones_count' => $tramite['veces_observado'],
            'documentos_adjuntos' => $tramite['docs_count'],
            'ciudadano_tipo' => $tramite['ciudadano_tipo'],
            'urgencia_declarada' => $this->calcularUrgencia($tramite),
            'tiempo_estimado_historico' => $tramite['tiempo_promedio_dias'],
        ];

        $resultado = $this->mlService->predictPrioridad($data);

        // Actualizar trámite con resultado ML
        $stmt = $db->prepare("
            UPDATE tramites SET
                prioridad_ml = ?,
                tiempo_estimado_dias = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([
            $resultado['prioridad'],
            round(($resultado['tiempo_estimado_horas'] ?? 0) / 24),
            $tramiteId
        ]);

        return $resultado;
    }

    /**
     * Calcula nivel de urgencia declarada basado en datos del trámite
     */
    private function calcularUrgencia(array $tramite): int
    {
        $score = 3;

        if ($tramite['complejidad'] >= 3) $score += 1;
        if ($tramite['veces_observado'] > 0) $score += 1;
        if ($tramite['prioridad_manual'] === 'ALTA') $score += 2;
        if ($tramite['prioridad_manual'] === 'BAJA') $score -= 1;

        return max(1, min(5, $score));
    }

    /**
     * Obtiene trámites prioritarios para un área
     */
    public function getTramitesPrioritarios(int $areaId, int $limite = 10): array
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("
            SELECT t.*, tt.nombre as tipo_tramite,
                   p.tipo_persona, p.num_documento,
                   pn.nombres, pn.ape_paterno, pn.ape_materno,
                   pj.razon_social
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN personas p ON t.fk_ciudadano_id = p.id
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            WHERE t.fk_area_actual_id = ?
              AND t.estado NOT IN ('FINALIZADO', 'APROBADO', 'RECHAZADO', 'ARCHIVADO')
            ORDER BY
                CASE t.prioridad_ml
                    WHEN 'ALTA' THEN 1
                    WHEN 'MEDIA' THEN 2
                    WHEN 'BAJA' THEN 3
                    ELSE 4
                END,
                t.alerta_retraso DESC,
                t.fecha_registro ASC
            LIMIT ?
        ");
        $stmt->execute([$areaId, $limite]);
        return $stmt->fetchAll();
    }

    /**
     * Detecta y marca trámites con posible retraso
     */
    public function detectarRetrasosMasivos(): array
    {
        $db = Database::getInstance();
        $alertas = [];

        $stmt = $db->query("
            SELECT t.id, t.codigo_expediente, t.fecha_registro,
                   t.tiempo_estimado_dias, t.veces_observado, t.veces_derivado,
                   DATEDIFF(NOW(), t.fecha_registro) as dias_transcurridos
            FROM tramites t
            WHERE t.estado NOT IN ('FINALIZADO', 'APROBADO', 'RECHAZADO', 'ARCHIVADO')
              AND t.tiempo_estimado_dias IS NOT NULL
        ");

        while ($tramite = $stmt->fetch()) {
            $data = [
                'dias_transcurridos' => $tramite['dias_transcurridos'],
                'tiempo_estimado' => $tramite['tiempo_estimado_dias'],
                'observaciones_count' => $tramite['veces_observado'],
                'reasignaciones' => $tramite['veces_derivado'],
            ];

            try {
                $resultado = $this->mlService->detectarRetraso($data);

                if ($resultado['alerta']) {
                    $updateStmt = $db->prepare("
                        UPDATE tramites SET
                            alerta_retraso = 1,
                            probabilidad_retraso = ?,
                            updated_at = NOW()
                        WHERE id = ?
                    ");
                    $updateStmt->execute([$resultado['probabilidad_retraso'], $tramite['id']]);

                    $alertas[] = [
                        'tramite_id' => $tramite['id'],
                        'codigo' => $tramite['codigo_expediente'],
                        'probabilidad' => $resultado['probabilidad_retraso'],
                        'recomendacion' => $resultado['recomendacion']
                    ];
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return $alertas;
    }
}
