<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\MlIntegratorService;

class MlController extends Controller
{
    private ?MlIntegratorService $mlService = null;

    private function getService(): MlIntegratorService
    {
        if (!$this->mlService) {
            $this->mlService = new MlIntegratorService();
        }
        return $this->mlService;
    }

    /**
     * Clasifica prioridad de un trámite vía ML
     */
    public function priorizar(): void
    {
        $this->requireAuth();

        $tramiteData = [
            'tramite_id' => $this->request->input('tramite_id'),
            'tipo_tramite_id' => $this->request->input('tipo_tramite_id'),
            'area_id' => $this->request->input('area_id'),
            'complejidad' => $this->request->input('complejidad', 1),
            'hora_ingreso' => (int) date('G'),
            'dia_semana' => (int) date('w'),
            'mes' => (int) date('n'),
            'observaciones_count' => $this->request->input('observaciones_count', 0),
            'documentos_adjuntos' => $this->request->input('documentos_adjuntos', 0),
            'ciudadano_tipo' => $this->request->input('ciudadano_tipo', 'NATURAL'),
            'urgencia_declarada' => $this->request->input('urgencia_declarada', 3),
            'tiempo_estimado_historico' => $this->request->input('tiempo_estimado_historico', 15),
        ];

        try {
            $resultado = $this->getService()->predictPrioridad($tramiteData);
            $this->json(['success' => true, 'data' => $resultado]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Predice tiempo de resolución
     */
    public function predecirTiempo(): void
    {
        $this->requireAuth();

        $tramiteData = [
            'tipo_tramite_id' => $this->request->input('tipo_tramite_id'),
            'area_id' => $this->request->input('area_id'),
            'complejidad' => $this->request->input('complejidad', 1),
            'hora_ingreso' => (int) date('G'),
            'dia_semana' => (int) date('w'),
            'documentos_adjuntos' => $this->request->input('documentos_adjuntos', 0),
            'ciudadano_tipo' => $this->request->input('ciudadano_tipo', 'NATURAL'),
            'urgencia_declarada' => $this->request->input('urgencia_declarada', 3),
            'tiempo_estimado_historico' => $this->request->input('tiempo_estimado_historico', 15),
        ];

        try {
            $resultado = $this->getService()->predictTiempo($tramiteData);
            $this->json(['success' => true, 'data' => $resultado]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Detecta probabilidad de retraso
     */
    public function detectarRetraso(): void
    {
        $this->requireAuth();

        $tramiteData = [
            'dias_transcurridos' => $this->request->input('dias_transcurridos', 0),
            'tiempo_estimado' => $this->request->input('tiempo_estimado', 15),
            'observaciones_count' => $this->request->input('observaciones_count', 0),
            'reasignaciones' => $this->request->input('reasignaciones', 0),
            'estado_actual' => $this->request->input('estado_actual', 'PENDIENTE'),
        ];

        try {
            $resultado = $this->getService()->detectarRetraso($tramiteData);
            $this->json(['success' => true, 'data' => $resultado]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Lista modelos ML registrados
     */
    public function modelos(): void
    {
        $this->requireAuth();

        $db = \App\Core\Database::getInstance();
        $stmt = $db->query("SELECT * FROM ml_modelos ORDER BY created_at DESC");
        $modelos = $stmt->fetchAll();

        $this->view('reportes/ml_metrics', ['modelos' => $modelos]);
    }

    /**
     * Solicita reentrenamiento de modelos
     */
    public function reentrenar(): void
    {
        $this->requireRole('ADMINISTRADOR');

        try {
            $resultado = $this->getService()->entrenarModelos();
            $this->json(['success' => true, 'data' => $resultado]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Verifica salud del servicio ML
     */
    public function health(): void
    {
        $resultado = $this->getService()->healthCheck();
        $this->json($resultado);
    }
}
