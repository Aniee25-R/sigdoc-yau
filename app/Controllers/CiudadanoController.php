<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class CiudadanoController extends Controller {

    // ─── Helpers ────────────────────────────────────────────

    /** Construye dirección completa desde los campos desglosados */
    private function buildDireccion(string $dir, string $dist, string $prov, string $dep): string {
        return implode(', ', array_filter([$dir, $dist, $prov, $dep]));
    }

    /** Query base que une personas + detalle natural o jurídico */
    private function queryPersona(Database $db, string $where, array $params): array|false {
        $stmt = $db->prepare("
            SELECT
                p.id, p.tipo_persona, p.tipo_documento, p.num_documento,
                p.email, p.telefono, p.estado, p.created_at,
                pn.nombres, pn.ape_paterno, pn.ape_materno,
                CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno) AS apellidos,
                pn.direccion_completa AS direccion,
                pj.razon_social, pj.estado_sunat, pj.condicion,
                pj.direccion_completa AS dir_juridica
            FROM personas p
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            $where
            LIMIT 1
        ");
        $stmt->execute($params);
        return $stmt->fetch() ?: false;
    }

    // ─────────────────────────────────────────────────────────
    // LISTADO
    // ─────────────────────────────────────────────────────────
    public function index(): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT
                p.id, p.tipo_persona, p.tipo_documento, p.num_documento,
                p.email, p.telefono, p.estado, p.created_at,
                pn.nombres, pn.ape_paterno, pn.ape_materno,
                CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno) AS apellidos,
                pn.direccion_completa AS direccion,
                pj.razon_social, pj.estado_sunat, pj.condicion
            FROM personas p
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            ORDER BY p.created_at DESC
        ");
        $ciudadanos = $stmt->fetchAll();
        $this->view('ciudadanos/index', compact('ciudadanos'));
    }

    // ─────────────────────────────────────────────────────────
    // CREAR
    // ─────────────────────────────────────────────────────────
    public function store(): void {
        $this->requireAuth();
        $db = Database::getInstance();

        $tipo       = $this->request->input('tipo_persona', 'NATURAL');
        $tipoDoc    = $this->request->input('tipo_documento', 'DNI');
        $numDoc     = trim($this->request->input('num_documento', ''));
        $email      = trim($this->request->input('email', '')) ?: null;
        $telefono   = trim($this->request->input('telefono', '')) ?: null;

        if (!$numDoc) {
            if ($this->request->isAjax()) { $this->json(['success' => false, 'message' => 'El número de documento es obligatorio'], 422); }
            $this->redirect('/Muni-IA/ciudadanos');
        }

        $db->beginTransaction();
        try {
            // Insertar en tabla base
            $stmt = $db->prepare("
                INSERT INTO personas (tipo_persona, tipo_documento, num_documento, email, telefono)
                VALUES (?,?,?,?,?)
            ");
            $stmt->execute([$tipo, $tipoDoc, $numDoc, $email, $telefono]);
            $personaId = $db->lastInsertId();

            if ($tipo === 'NATURAL') {
                $nombres    = trim($this->request->input('nombres', ''));
                $apePaterno = trim($this->request->input('ape_paterno', ''));
                $apeMaterno = trim($this->request->input('ape_materno', '')) ?: null;
                $dir        = trim($this->request->input('direccion', '')) ?: null;
                $distrito   = trim($this->request->input('distrito', '')) ?: null;
                $provincia  = trim($this->request->input('provincia', '')) ?: null;
                $depto      = trim($this->request->input('departamento', '')) ?: null;
                $ubigeo     = trim($this->request->input('ubigeo', '')) ?: null;
                $dirCompleta = $this->buildDireccion($dir ?? '', $distrito ?? '', $provincia ?? '', $depto ?? '') ?: null;

                $stmt = $db->prepare("
                    INSERT INTO personas_naturales
                        (fk_persona_id, nombres, ape_paterno, ape_materno,
                         direccion, distrito, provincia, departamento, ubigeo, direccion_completa)
                    VALUES (?,?,?,?,?,?,?,?,?,?)
                ");
                $stmt->execute([$personaId, $nombres, $apePaterno, $apeMaterno,
                    $dir, $distrito, $provincia, $depto, $ubigeo, $dirCompleta]);

            } else { // JURIDICA
                $razonSocial  = trim($this->request->input('razon_social', ''));
                $estadoSunat  = trim($this->request->input('estado_sunat', '')) ?: null;
                $condicion    = trim($this->request->input('condicion', '')) ?: null;
                $dir          = trim($this->request->input('direccion', '')) ?: null;
                $distrito     = trim($this->request->input('distrito', '')) ?: null;
                $provincia    = trim($this->request->input('provincia', '')) ?: null;
                $depto        = trim($this->request->input('departamento', '')) ?: null;
                $ubigeo       = trim($this->request->input('ubigeo', '')) ?: null;
                $dirCompleta  = $this->buildDireccion($dir ?? '', $distrito ?? '', $provincia ?? '', $depto ?? '') ?: null;

                $stmt = $db->prepare("
                    INSERT INTO personas_juridicas
                        (fk_persona_id, razon_social, estado_sunat, condicion,
                         direccion, distrito, provincia, departamento, ubigeo, direccion_completa)
                    VALUES (?,?,?,?,?,?,?,?,?,?)
                ");
                $stmt->execute([$personaId, $razonSocial, $estadoSunat, $condicion,
                    $dir, $distrito, $provincia, $depto, $ubigeo, $dirCompleta]);
            }

            $db->commit();

            if ($this->request->isAjax()) {
                $this->json(['success' => true, 'message' => 'Persona registrada correctamente', 'id' => $personaId]);
            }
        } catch (\Exception $e) {
            $db->rollback();
            if ($this->request->isAjax()) {
                $msg = str_contains($e->getMessage(), 'Duplicate') ? 'Ya existe un registro con ese número de documento' : 'Error: ' . $e->getMessage();
                $this->json(['success' => false, 'message' => $msg], 400);
            }
        }
        $this->redirect('/Muni-IA/ciudadanos');
    }

    // ─────────────────────────────────────────────────────────
    // DETALLE
    // ─────────────────────────────────────────────────────────
    public function show(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();

        $ciudadano = $this->queryPersona($db, 'WHERE p.id = ?', [$params['id']]);
        if (!$ciudadano) { $this->redirect('/Muni-IA/ciudadanos'); }

        $stmt = $db->prepare("
            SELECT t.*, tt.nombre as tipo_tramite, a.nombre as area_actual
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN areas a ON t.fk_area_actual_id = a.id
            WHERE t.fk_ciudadano_id = ?
            ORDER BY t.fecha_registro DESC
        ");
        $stmt->execute([$params['id']]);
        $tramites = $stmt->fetchAll();

        if ($this->request->isAjax()) {
            $html = $this->renderPartial('ciudadanos/show', compact('ciudadano', 'tramites'));
            $this->json(['html' => $html]);
        }
        $this->view('ciudadanos/show', compact('ciudadano', 'tramites'));
    }

    // ─────────────────────────────────────────────────────────
    // OBTENER (para edición — AJAX)
    // ─────────────────────────────────────────────────────────
    public function edit(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();

        $stmt = $db->prepare("
            SELECT
                p.id, p.tipo_persona, p.tipo_documento, p.num_documento,
                p.email, p.telefono, p.estado,
                pn.nombres, pn.ape_paterno, pn.ape_materno,
                pn.direccion, pn.distrito, pn.provincia, pn.departamento, pn.ubigeo,
                pj.razon_social, pj.estado_sunat, pj.condicion,
                pj.direccion AS pj_direccion, pj.distrito AS pj_distrito,
                pj.provincia AS pj_provincia, pj.departamento AS pj_departamento, pj.ubigeo AS pj_ubigeo
            FROM personas p
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            WHERE p.id = ?
            LIMIT 1
        ");
        $stmt->execute([$params['id']]);
        $row = $stmt->fetch();
        $this->json($row ?: []);
    }

    // ─────────────────────────────────────────────────────────
    // ACTUALIZAR
    // ─────────────────────────────────────────────────────────
    public function update(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();

        $id       = (int)$params['id'];
        $email    = trim($this->request->input('email', '')) ?: null;
        $telefono = trim($this->request->input('telefono', '')) ?: null;

        $db->beginTransaction();
        try {
            // Actualizar datos base
            $stmt = $db->prepare("UPDATE personas SET email=?, telefono=? WHERE id=?");
            $stmt->execute([$email, $telefono, $id]);

            // Obtener tipo
            $tipo = $db->prepare("SELECT tipo_persona FROM personas WHERE id=?");
            $tipo->execute([$id]);
            $tipoPersona = $tipo->fetchColumn();

            if ($tipoPersona === 'NATURAL') {
                $nombres    = trim($this->request->input('nombres', ''));
                $apePaterno = trim($this->request->input('ape_paterno', ''));
                $apeMaterno = trim($this->request->input('ape_materno', '')) ?: null;
                $dir        = trim($this->request->input('direccion', '')) ?: null;
                $distrito   = trim($this->request->input('distrito', '')) ?: null;
                $provincia  = trim($this->request->input('provincia', '')) ?: null;
                $depto      = trim($this->request->input('departamento', '')) ?: null;
                $ubigeo     = trim($this->request->input('ubigeo', '')) ?: null;
                $dirCompleta = $this->buildDireccion($dir ?? '', $distrito ?? '', $provincia ?? '', $depto ?? '') ?: null;

                $stmt = $db->prepare("
                    UPDATE personas_naturales
                    SET nombres=?, ape_paterno=?, ape_materno=?,
                        direccion=?, distrito=?, provincia=?, departamento=?, ubigeo=?, direccion_completa=?
                    WHERE fk_persona_id=?
                ");
                $stmt->execute([$nombres, $apePaterno, $apeMaterno,
                    $dir, $distrito, $provincia, $depto, $ubigeo, $dirCompleta, $id]);
            } else {
                $razonSocial = trim($this->request->input('razon_social', ''));
                $dir         = trim($this->request->input('direccion', '')) ?: null;
                $distrito    = trim($this->request->input('distrito', '')) ?: null;
                $provincia   = trim($this->request->input('provincia', '')) ?: null;
                $depto       = trim($this->request->input('departamento', '')) ?: null;
                $ubigeo      = trim($this->request->input('ubigeo', '')) ?: null;
                $dirCompleta = $this->buildDireccion($dir ?? '', $distrito ?? '', $provincia ?? '', $depto ?? '') ?: null;

                $stmt = $db->prepare("
                    UPDATE personas_juridicas
                    SET razon_social=?, direccion=?, distrito=?, provincia=?, departamento=?, ubigeo=?, direccion_completa=?
                    WHERE fk_persona_id=?
                ");
                $stmt->execute([$razonSocial, $dir, $distrito, $provincia, $depto, $ubigeo, $dirCompleta, $id]);
            }

            $db->commit();
            $this->json(['success' => true, 'message' => 'Persona actualizada correctamente']);
        } catch (\Exception $e) {
            $db->rollback();
            $this->json(['success' => false, 'message' => 'Error al actualizar: ' . $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // DESACTIVAR (soft delete)
    // ─────────────────────────────────────────────────────────
    public function delete(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        try {
            // Verificar que no tenga trámites activos
            $chk = $db->prepare("
                SELECT COUNT(*) FROM tramites
                WHERE fk_ciudadano_id = ? AND estado NOT IN ('COMPLETADO','RECHAZADO','ARCHIVADO')
            ");
            $chk->execute([$params['id']]);
            if ($chk->fetchColumn() > 0) {
                $this->json(['success' => false, 'message' => 'No se puede desactivar: tiene trámites activos'], 400);
            }
            $stmt = $db->prepare("UPDATE personas SET estado = 0 WHERE id = ?");
            $stmt->execute([$params['id']]);
            $this->json(['success' => true, 'message' => 'Persona desactivada correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // REACTIVAR
    // ─────────────────────────────────────────────────────────
    public function reactivar(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        try {
            $stmt = $db->prepare("UPDATE personas SET estado = 1 WHERE id = ?");
            $stmt->execute([$params['id']]);
            $this->json(['success' => true, 'message' => 'Persona reactivada correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // ELIMINAR PERMANENTE (solo inactivos sin trámites)
    // ─────────────────────────────────────────────────────────
    public function destroy(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        try {
            $chk = $db->prepare("SELECT estado, tipo_persona, num_documento FROM personas WHERE id = ?");
            $chk->execute([$params['id']]);
            $persona = $chk->fetch();

            if (!$persona) { $this->json(['success' => false, 'message' => 'Persona no encontrada'], 404); }
            if ($persona['estado'] == 1) {
                $this->json(['success' => false, 'message' => 'Solo se pueden eliminar personas inactivas'], 400);
            }

            // Verificar que no tenga trámites
            $chkT = $db->prepare("SELECT COUNT(*) FROM tramites WHERE fk_ciudadano_id = ?");
            $chkT->execute([$params['id']]);
            if ($chkT->fetchColumn() > 0) {
                $this->json(['success' => false, 'message' => 'No se puede eliminar: tiene trámites registrados'], 400);
            }

            $stmt = $db->prepare("DELETE FROM personas WHERE id = ? AND estado = 0");
            $stmt->execute([$params['id']]);
            $this->json(['success' => true, 'message' => "Persona {$persona['num_documento']} eliminada permanentemente"]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    // ─────────────────────────────────────────────────────────
    // BUSCAR (interno — BD)
    // ─────────────────────────────────────────────────────────
    public function buscar(): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $search = trim($this->request->input('q', ''));
        $tipo   = $this->request->input('tipo', 'dni');

        $base = "
            SELECT p.id, p.tipo_persona, p.tipo_documento, p.num_documento,
                   p.email, p.telefono,
                   pn.nombres, pn.ape_paterno, pn.ape_materno,
                   CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno) AS apellidos,
                   pn.direccion_completa AS direccion,
                   pj.razon_social
            FROM personas p
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            WHERE p.estado = 1
        ";

        switch ($tipo) {
            case 'ruc':
                $sql = $base . " AND p.num_documento LIKE ? AND p.tipo_documento = 'RUC' LIMIT 10";
                $stmt = $db->prepare($sql);
                $stmt->execute(["%$search%"]);
                break;
            case 'nombre':
                $sql = $base . " AND (pn.nombres LIKE ? OR pn.ape_paterno LIKE ? OR pn.ape_materno LIKE ? OR pj.razon_social LIKE ?) LIMIT 10";
                $stmt = $db->prepare($sql);
                $stmt->execute(["%$search%", "%$search%", "%$search%", "%$search%"]);
                break;
            default: // dni / ce
                $sql = $base . " AND p.num_documento LIKE ? AND p.tipo_documento IN ('DNI','CE','PASAPORTE') LIMIT 10";
                $stmt = $db->prepare($sql);
                $stmt->execute(["%$search%"]);
        }

        $this->json($stmt->fetchAll());
    }

    // ─────────────────────────────────────────────────────────
    // PROXY API DNI — miapi.cloud/v1/dni/{dni}
    // ─────────────────────────────────────────────────────────
    public function consultarDni(): void {
        $this->requireAuth();

        $dni = preg_replace('/\D/', '', $this->request->input('dni', ''));
        if (strlen($dni) !== 8) {
            $this->json(['success' => false, 'error' => 'El DNI debe tener 8 dígitos'], 422);
        }

        $cfg     = require __DIR__ . '/../../config/ml_api.php';
        $baseUrl = rtrim($cfg['dni_api']['base_url'], '/');
        $token   = $cfg['dni_api']['token'];

        $raw = $this->callApi("$baseUrl/dni/$dni", $token, $cfg['dni_api']['timeout']);

        if (!$raw['ok']) {
            $this->json(['success' => false, 'error' => $raw['error']], $raw['code']);
        }

        $d = $raw['data'];
        $datos = $d['datos'] ?? $d; // soporte para wrapper {success, datos:{...}} o respuesta plana

        $dom = $datos['domiciliado'] ?? [];
        $dir          = $dom['direccion']    ?? '';
        $distrito     = $dom['distrito']     ?? '';
        $provincia    = $dom['provincia']    ?? '';
        $departamento = $dom['departamento'] ?? '';
        $ubigeo       = $dom['ubigeo']       ?? '';
        $dirCompleta  = $this->buildDireccion($dir, $distrito, $provincia, $departamento);

        $this->json([
            'success'       => true,
            'tipo_persona'  => 'NATURAL',
            'num_documento' => $datos['dni']          ?? $dni,
            'nombres'       => $datos['nombres']      ?? '',
            'ape_paterno'   => $datos['ape_paterno']  ?? '',
            'ape_materno'   => $datos['ape_materno']  ?? '',
            'direccion'     => $dir,
            'distrito'      => $distrito,
            'provincia'     => $provincia,
            'departamento'  => $departamento,
            'ubigeo'        => $ubigeo,
            'direccion_completa' => $dirCompleta,
        ]);
    }

    // ─────────────────────────────────────────────────────────
    // PROXY API RUC — miapi.cloud/v1/ruc/{ruc}
    // ─────────────────────────────────────────────────────────
    public function consultarRuc(): void {
        $this->requireAuth();

        $ruc = preg_replace('/\D/', '', $this->request->input('ruc', ''));
        if (strlen($ruc) !== 11) {
            $this->json(['success' => false, 'error' => 'El RUC debe tener 11 dígitos'], 422);
        }

        $cfg     = require __DIR__ . '/../../config/ml_api.php';
        $baseUrl = rtrim($cfg['dni_api']['base_url'], '/');
        $token   = $cfg['dni_api']['token'];

        $raw = $this->callApi("$baseUrl/ruc/$ruc", $token, $cfg['dni_api']['timeout']);

        if (!$raw['ok']) {
            $this->json(['success' => false, 'error' => $raw['error']], $raw['code']);
        }

        $d    = $raw['data'];
        $datos = $d['datos'] ?? $d;

        $dom  = $datos['domiciliado'] ?? [];
        $dir          = $dom['direccion']    ?? '';
        $distrito     = $dom['distrito']     ?? '';
        $provincia    = $dom['provincia']    ?? '';
        $departamento = $dom['departamento'] ?? '';
        $ubigeo       = $dom['ubigeo']       ?? '';
        $dirCompleta  = $this->buildDireccion($dir, $distrito, $provincia, $departamento);

        $this->json([
            'success'       => true,
            'tipo_persona'  => 'JURIDICA',
            'num_documento' => $datos['ruc']          ?? $ruc,
            'razon_social'  => $datos['razon_social'] ?? '',
            'estado_sunat'  => $datos['estado']       ?? '',
            'condicion'     => $datos['condicion']    ?? '',
            'direccion'     => $dir,
            'distrito'      => $distrito,
            'provincia'     => $provincia,
            'departamento'  => $departamento,
            'ubigeo'        => $ubigeo,
            'direccion_completa' => $dirCompleta,
        ]);
    }

    // ─────────────────────────────────────────────────────────
    // HELPER: llamada cURL genérica
    // ─────────────────────────────────────────────────────────
    private function callApi(string $url, string $token, int $timeout): array {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $token,
                'Accept: application/json',
            ],
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $body    = curl_exec($ch);
        $code    = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            return ['ok' => false, 'error' => 'No se pudo conectar con el servicio externo', 'code' => 503];
        }

        $data = json_decode($body, true);

        if ($code !== 200 || empty($data)) {
            $msg = $data['message'] ?? $data['detail'] ?? $data['error'] ?? 'No encontrado o servicio no disponible';
            return ['ok' => false, 'error' => $msg, 'code' => $code ?: 404];
        }

        return ['ok' => true, 'data' => $data, 'code' => 200];
    }
}
