<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Auditoria;
use App\Models\MlPrediccion;
use App\Models\MlModelo;

class MlIntegratorService
{
    private string $apiUrl;
    private string $apiKey;
    private int $timeout;
    private bool $fallbackManual;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/ml_api.php';
        $this->apiUrl         = $config['ml']['base_url']      ?? 'http://localhost:5000/api/v1';
        $this->apiKey         = $config['ml']['key']           ?? 'sigedpat-ml-key-2026';
        $this->timeout        = $config['ml']['timeout']       ?? 5;
        $this->fallbackManual = $config['ml']['fallback']      ?? true;
    }

    /**
     * Clasifica la prioridad de un trámite usando ML
     */
    public function predictPrioridad(array $tramiteData): array
    {
        $payload = ['tramite' => $tramiteData];

        try {
            $response = $this->callApi('/predict/prioridad', $payload);

            if ($response['success'] && isset($response['data'])) {
                $this->registrarPrediccion(
                    $tramiteData['tramite_id'] ?? null,
                    $response['data']['modelo_version'] ?? 'unknown',
                    $response['data']
                );
                return $response['data'];
            }

            throw new \Exception('Respuesta inválida de API ML');
        } catch (\Exception $e) {
            if ($this->fallbackManual) {
                return $this->fallbackPrioridad($tramiteData);
            }
            throw $e;
        }
    }

    /**
     * Predice el tiempo estimado de resolución
     */
    public function predictTiempo(array $tramiteData): array
    {
        $payload = ['tramite' => $tramiteData];

        try {
            $response = $this->callApi('/predict/tiempo', $payload);
            if ($response['success'] && isset($response['data'])) {
                return $response['data'];
            }
            throw new \Exception('Respuesta inválida de API ML');
        } catch (\Exception $e) {
            if ($this->fallbackManual) {
                return [
                    'tiempo_estimado_horas' => ($tramiteData['tiempo_estimado_historico'] ?? 15) * 24,
                    'confianza' => 0.5,
                    'modelo_version' => 'fallback'
                ];
            }
            throw $e;
        }
    }

    /**
     * Detecta probabilidad de retraso
     */
    public function detectarRetraso(array $tramiteData): array
    {
        $payload = ['tramite' => $tramiteData];

        try {
            $response = $this->callApi('/predict/retraso', $payload);
            if ($response['success'] && isset($response['data'])) {
                return $response['data'];
            }
            throw new \Exception('Respuesta inválida de API ML');
        } catch (\Exception $e) {
            return [
                'probabilidad_retraso' => 0.0,
                'alerta' => false,
                'categoria_riesgo' => 'DESCONOCIDO',
                'recomendacion' => 'No se pudo conectar con el motor ML'
            ];
        }
    }

    /**
     Solicita reentrenamiento de modelos
     */
    public function entrenarModelos(): array
    {
        try {
            $response = $this->callApi('/train', [], 'POST');
            return $response['data'] ?? ['modelos_entrenados' => 0];
        } catch (\Exception $e) {
            throw new \Exception('Error al solicitar reentrenamiento: ' . $e->getMessage());
        }
    }

    /**
     * Verifica estado de la API ML
     */
    public function healthCheck(): array
    {
        try {
            $response = $this->callApi('/health', [], 'GET');
            return $response;
        } catch (\Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Evalúa afinidad de un currículo frente a una convocatoria usando ML (TF-IDF + Coseno)
     */
    public function evaluarCurriculo(array $convocatoria, array $postulante): array
    {
        $payload = [
            'convocatoria' => $convocatoria,
            'postulante'   => $postulante,
        ];

        try {
            $response = $this->callApi('/curriculos/evaluar', $payload, 'POST');
            if (!empty($response['success']) && isset($response['data'])) {
                return $response['data'];
            }
            throw new \Exception('Respuesta inválida de API ML para currículos');
        } catch (\Exception $e) {
            return $this->fallbackCurriculo($convocatoria, $postulante);
        }
    }

    /**
     * Fallback local de evaluación de CVs cuando Flask ML no está encendido
     */
    private function fallbackCurriculo(array $conv, array $post): array
    {
        $norm = function (string $t): string {
            $t = mb_strtolower($t, 'UTF-8');
            $t = strtr($t, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n']);
            return preg_replace('/[^a-z0-9,\s]+/', ' ', $t) ?? '';
        };

        $reqRaw = $norm((string)($conv['requisitos'] ?? ''));
        $cvText = $norm((string)($post['habilidades'] ?? '') . ' ' . (string)($post['resumen_cv'] ?? ''));

        $keywords = array_values(array_filter(array_map('trim', explode(',', $reqRaw)), fn($k) => mb_strlen($k) >= 2));
        $coincidentes = [];
        foreach ($keywords as $kw) {
            if (str_contains($cvText, $kw)) {
                $coincidentes[] = $kw;
            }
        }

        // Similitud léxica adicional por tokens
        $reqTokens = array_unique(array_filter(explode(' ', str_replace(',', ' ', $reqRaw)), fn($w) => mb_strlen($w) >= 3));
        $cvTokens  = array_unique(array_filter(explode(' ', str_replace(',', ' ', $cvText)), fn($w) => mb_strlen($w) >= 3));
        $inter = count(array_intersect($reqTokens, $cvTokens));
        $union = max(1, count($reqTokens));
        $simTokens = min(1.0, $inter / $union);
        $simKw = count($keywords) > 0 ? (count($coincidentes) / count($keywords)) : $simTokens;
        $similitudTexto = min(100.0, round(($simKw * 0.6 + $simTokens * 0.4) * 100, 1));

        $expMin = max(1.0, (float)($conv['experiencia_min'] ?? 1));
        $expPost = max(0.0, (float)($post['anios_experiencia'] ?? 0));
        $scoreExp = min(100.0, round(($expPost / $expMin) * 100, 1));

        $niveles = ['SECUNDARIA'=>1, 'TECNICO'=>2, 'BACHILLER'=>3, 'TITULADO'=>4, 'MAESTRIA'=>5];
        $nReq = $niveles[strtoupper((string)($conv['nivel_requerido'] ?? 'TECNICO'))] ?? 2;
        $nPost = $niveles[strtoupper((string)($post['nivel_educativo'] ?? 'TECNICO'))] ?? 2;
        $scoreEdu = $nPost >= $nReq ? 100.0 : round(($nPost / max(1, $nReq)) * 85, 1);

        $puntaje = round($similitudTexto * 0.55 + $scoreExp * 0.25 + $scoreEdu * 0.20, 1);

        if ($puntaje >= 78) {
            $categoria = 'ALTAMENTE_APTO';
            $veredicto = 'Perfil altamente compatible; recomendado para entrevista prioritaria.';
        } elseif ($puntaje >= 60) {
            $categoria = 'APTO';
            $veredicto = 'Cumple con la mayoría de requisitos del puesto municipal.';
        } elseif ($puntaje >= 42) {
            $categoria = 'EN_EVALUACION';
            $veredicto = 'Compatibilidad parcial; requiere revisión técnica complementaria.';
        } else {
            $categoria = 'NO_APTO';
            $veredicto = 'Baja afinidad respecto a las competencias y experiencia solicitadas.';
        }

        $coincTxt = !empty($coincidentes) ? implode(', ', array_slice($coincidentes, 0, 6)) : 'sin coincidencias directas';

        return [
            'puntaje_ml'               => $puntaje,
            'similitud_texto'          => $similitudTexto,
            'categoria'                => $categoria,
            'habilidades_coincidentes' => $coincidentes,
            'explicacion'              => "Afinidad textual: {$similitudTexto}% | Experiencia: {$expPost}/{$expMin} años ({$scoreExp}%) | Formación: " . strtoupper((string)($post['nivel_educativo'] ?? 'TECNICO')) . " ({$scoreEdu}%). Competencias detectadas: {$coincTxt}. {$veredicto}",
            'modelo_version'           => 'fallback-nlp-php',
            'tiempo_ejecucion_ms'      => 2,
        ];
    }

    /**
     * Fallback basado en reglas de negocio cuando ML no está disponible
     */
    private function fallbackPrioridad(array $data): array
    {
        $score = 0;

        $score += ($data['complejidad'] ?? 1) * 15;
        $score += ($data['urgencia_declarada'] ?? 3) * 10;
        $score += ($data['documentos_adjuntos'] ?? 0) > 3 ? 10 : 0;
        $score += ($data['ciudadano_tipo'] ?? 'NATURAL') === 'JURIDICA' ? 10 : 0;

        if ($score >= 60) {
            $prioridad = 'ALTA';
        } elseif ($score >= 35) {
            $prioridad = 'MEDIA';
        } else {
            $prioridad = 'BAJA';
        }

        return [
            'prioridad' => $prioridad,
            'probabilidades' => ['ALTA' => 0.0, 'MEDIA' => 0.0, 'BAJA' => 0.0],
            'confianza' => 0.5,
            'modelo_version' => 'fallback-manual',
            'tiempo_ejecucion_ms' => 0
        ];
    }

    /**
     * Realiza la llamada HTTP a la API de ML
     */
    private function callApi(string $endpoint, array $data = [], string $method = 'POST'): array
    {
        $url = rtrim($this->apiUrl, '/') . $endpoint;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-API-Key: ' . $this->apiKey,
            ],
        ]);

        if ($method === 'POST' && !empty($data)) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \Exception("Error de conexión con ML API: $error");
        }

        if ($httpCode >= 400) {
            throw new \Exception("ML API respondió con HTTP $httpCode: $response");
        }

        return json_decode($response, true) ?? [];
    }

    /**
     * Registra la predicción en la base de datos
     */
    private function registrarPrediccion(?int $tramiteId, string $modeloVersion, array $data): void
    {
        if (!$tramiteId) return;

        $db = Database::getInstance();

        $modeloStmt = $db->prepare(
            "SELECT id FROM ml_modelos WHERE version = ? AND estado = 'ACTIVO' LIMIT 1"
        );
        $modeloStmt->execute([$modeloVersion]);
        $modeloId = $modeloStmt->fetchColumn();

        if (!$modeloId) {
            $modeloStmt = $db->prepare(
                "SELECT id FROM ml_modelos WHERE nombre = 'prioridad_classifier' AND estado = 'ACTIVO' ORDER BY id DESC LIMIT 1"
            );
            $modeloStmt->execute();
            $modeloId = $modeloStmt->fetchColumn();
        }

        if ($modeloId) {
            $stmt = $db->prepare(
                "INSERT INTO ml_predicciones 
                (fk_tramite_id, fk_modelo_id, prioridad_predicha, tiempo_estimado_horas, 
                 probabilidad_retraso, score_confianza, features_used, tiempo_ejecucion_ms)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $tramiteId,
                $modeloId,
                $data['prioridad'] ?? null,
                $data['tiempo_estimado_horas'] ?? null,
                $data['probabilidad_retraso'] ?? null,
                $data['confianza'] ?? null,
                json_encode($data),
                $data['tiempo_ejecucion_ms'] ?? null
            ]);
        }
    }
}
