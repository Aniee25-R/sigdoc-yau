<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class TramiteController extends Controller {

    public function index(): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $rol = $this->currentUser['rol_nombre'];
        $userId = $this->currentUser['id'];
        $areaId = $this->currentUser['area_id'];

        $where = "WHERE 1=1";
        $params = [];

        // Filtros
        if ($this->request->get('estado')) {
            $where .= " AND t.estado = ?";
            $params[] = $this->request->get('estado');
        }
        if ($this->request->get('prioridad')) {
            $where .= " AND (t.prioridad_ml = ? OR t.prioridad_manual = ?)";
            $params[] = $this->request->get('prioridad');
            $params[] = $this->request->get('prioridad');
        }
        if ($this->request->get('buscar')) {
            $where .= " AND (t.codigo_expediente LIKE ? OR pn.nombres LIKE ? OR pn.ape_paterno LIKE ? OR pj.razon_social LIKE ? OR p.num_documento LIKE ?)";
            $s = '%' . $this->request->get('buscar') . '%';
            $params = array_merge($params, [$s, $s, $s, $s, $s]);
        }

        // Roles
        if ($rol === 'PERSONAL_ADMIN') {
            $where .= " AND t.fk_usuario_asignado_id = ?";
            $params[] = $userId;
        } elseif ($rol === 'JEFE_AREA') {
            $where .= " AND t.fk_area_actual_id = ?";
            $params[] = $areaId;
        } elseif ($rol === 'MESA_PARTES') {
            $where .= " AND t.fk_usuario_registro_id = ?";
            $params[] = $userId;
        } elseif ($rol === 'CIUDADANO') {
            $stmt = $db->prepare("SELECT id FROM personas WHERE email = ? OR num_documento = ?");
            $stmt->execute([$this->currentUser['email'], $this->currentUser['dni']]);
            $cid = $stmt->fetchColumn();
            $where .= " AND t.fk_ciudadano_id = ?";
            $params[] = $cid ?: 0;
        }

        $stmt = $db->prepare("
            SELECT t.*, tt.nombre as tipo_tramite, a.nombre as area_actual,
                   p.tipo_persona, p.num_documento, p.email, p.telefono,
                   pn.nombres, pn.ape_paterno, pn.ape_materno,
                   CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno) AS apellidos,
                   pj.razon_social,
                   COALESCE(pn.direccion_completa, pj.direccion_completa) AS direccion,
                   u.nombres as usu_nombres, u.apellidos as usu_apellidos
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN areas a ON t.fk_area_actual_id = a.id
            JOIN personas p ON t.fk_ciudadano_id = p.id
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            LEFT JOIN usuarios u ON t.fk_usuario_asignado_id = u.id
            $where ORDER BY t.fecha_registro DESC LIMIT 50
        ");
        $stmt->execute($params);
        $tramites = $stmt->fetchAll();

        $estados = $db->query("SELECT DISTINCT estado FROM tramites ORDER BY estado")->fetchAll(\PDO::FETCH_COLUMN);
        $areas = $db->query("SELECT * FROM areas WHERE estado = 1")->fetchAll();

        $alertas = $db->query("SELECT COUNT(*) FROM tramites WHERE alerta_retraso = 1 AND estado NOT IN ('FINALIZADO','APROBADO','RECHAZADO','ARCHIVADO')")->fetchColumn();
        $tiposTramite = $db->query("SELECT * FROM tipo_tramites WHERE estado = 1 ORDER BY nombre")->fetchAll();

        $this->view('tramites/index', compact('tramites', 'estados', 'areas', 'rol', 'alertas', 'tiposTramite'));
    }

    public function create(): void {
        $this->requireRole(['MESA_PARTES', 'ADMINISTRADOR', 'JEFE_AREA', 'SECRETARIA_GENERAL']);
        $db = Database::getInstance();
        $tipos = $db->query("SELECT * FROM tipo_tramites WHERE estado = 1 ORDER BY nombre")->fetchAll();
        $areas = $db->query("SELECT * FROM areas WHERE estado = 1 ORDER BY nombre")->fetchAll();
        $this->view('tramites/create', compact('tipos', 'areas'));
    }

    public function store(): void {
        $this->requireRole(['MESA_PARTES', 'ADMINISTRADOR', 'JEFE_AREA', 'SECRETARIA_GENERAL']);
        $db = Database::getInstance();

        // Generar código de expediente
        $fecha = date('Ymd');
        $stmt = $db->query("SELECT COUNT(*) FROM tramites WHERE DATE(fecha_registro) = CURDATE()");
        $count = (int)$stmt->fetchColumn() + 1;
        $codigo = "EXP-$fecha-" . str_pad($count, 4, '0', STR_PAD_LEFT);

        $tipoTramiteId = $this->request->input('fk_tipo_tramite_id');
        $areaId = $this->request->input('fk_area_actual_id');
        $ciudadanoId = $this->request->input('fk_ciudadano_id');
        $asunto = $this->request->input('asunto');
        $complejidad = $this->request->input('complejidad', 1);

        $db->beginTransaction();
        try {
            $stmt = $db->prepare("
                INSERT INTO tramites (codigo_expediente, fk_ciudadano_id, fk_tipo_tramite_id,
                    fk_area_actual_id, fk_usuario_registro_id, asunto, complejidad, prioridad_manual)
                VALUES (?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([$codigo, $ciudadanoId, $tipoTramiteId, $areaId,
                $this->currentUser['id'], $asunto, $complejidad,
                $this->request->input('prioridad_manual', 'MEDIA')
            ]);
            $tramiteId = $db->lastInsertId();

            // Registrar seguimiento
            $stmt = $db->prepare("INSERT INTO seguimiento (fk_tramite_id, fk_usuario_id, fk_area_id, accion, estado_nuevo) VALUES (?,?,?,?,?)");
            $stmt->execute([$tramiteId, $this->currentUser['id'], $areaId, 'REGISTRO', 'PENDIENTE']);

            $db->commit();
            SessionController::setFlash('success', "Trámite $codigo registrado exitosamente");
            $this->json(['success' => true, 'id' => $tramiteId, 'codigo' => $codigo]);
        } catch (\Exception $e) {
            $db->rollback();
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function show(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();

        $stmt = $db->prepare("
            SELECT t.*, tt.nombre as tipo_tramite, tt.codigo as tipo_codigo,
                   a.nombre as area_actual,
                   p.tipo_persona, p.num_documento, p.email AS c_email, p.telefono AS c_telefono,
                   p.tipo_documento,
                   pn.nombres, pn.ape_paterno, pn.ape_materno,
                   CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno) AS apellidos,
                   pj.razon_social,
                   COALESCE(pn.direccion_completa, pj.direccion_completa) AS direccion,
                   u_reg.nombres as reg_nombres, u_reg.apellidos as reg_apellidos,
                   u_asig.nombres as asig_nombres, u_asig.apellidos as asig_apellidos
            FROM tramites t
            JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
            JOIN areas a ON t.fk_area_actual_id = a.id
            JOIN personas p ON t.fk_ciudadano_id = p.id
            LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
            LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
            LEFT JOIN usuarios u_reg ON t.fk_usuario_registro_id = u_reg.id
            LEFT JOIN usuarios u_asig ON t.fk_usuario_asignado_id = u_asig.id
            WHERE t.id = ?
        ");
        $stmt->execute([$params['id']]);
        $tramite = $stmt->fetch();
        if (!$tramite) { $this->redirect('/Muni-IA/tramites'); }

        // Seguimiento
        $stmt = $db->prepare("
            SELECT s.*, u.nombres, u.apellidos, a.nombre as area_nombre
            FROM seguimiento s
            LEFT JOIN usuarios u ON s.fk_usuario_id = u.id
            LEFT JOIN areas a ON s.fk_area_id = a.id
            WHERE s.fk_tramite_id = ? ORDER BY s.created_at DESC
        ");
        $stmt->execute([$params['id']]);
        $seguimiento = $stmt->fetchAll();

        // Documentos
        $stmt = $db->prepare("
            SELECT d.*, u.nombres, u.apellidos FROM documentos d
            LEFT JOIN usuarios u ON d.fk_usuario_subio_id = u.id
            WHERE d.fk_tramite_id = ? AND d.estado = 1 ORDER BY d.created_at DESC
        ");
        $stmt->execute([$params['id']]);
        $documentos = $stmt->fetchAll();

        $areas = $db->query("SELECT * FROM areas WHERE estado = 1 ORDER BY nombre")->fetchAll();

        // BUG FIX #2: Personal filtrado por el área actual del trámite, no todos
        $stmtPersonal = $db->prepare(
            "SELECT id, nombres, apellidos FROM usuarios
             WHERE rol_id = 6 AND area_id = ? AND estado = 1
             ORDER BY apellidos, nombres"
        );
        $stmtPersonal->execute([$tramite['fk_area_actual_id']]);
        $personal = $stmtPersonal->fetchAll();

        // Ruta de áreas (historial de derivación)
        $stmt = $db->prepare("
            SELECT ta.*, a.nombre as area_nombre, u.nombres, u.apellidos
            FROM tramite_areas ta
            LEFT JOIN areas a ON ta.fk_area_id = a.id
            LEFT JOIN usuarios u ON ta.fk_usuario_derivo_id = u.id
            WHERE ta.fk_tramite_id = ?
            ORDER BY ta.fecha_ingreso ASC
        ");
        $stmt->execute([$params['id']]);
        $rutaAreas = $stmt->fetchAll();

        if ($this->request->isAjax()) {
            $html = $this->renderPartial('tramites/show', compact('tramite', 'seguimiento', 'documentos', 'areas', 'personal', 'rutaAreas'));
            $this->json(['html' => $html]);
        }

        $this->view('tramites/show', compact('tramite', 'seguimiento', 'documentos', 'areas', 'personal', 'rutaAreas'));
    }

    public function derivar(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $areaDestino = $this->request->input('area_destino_id');
        $observacion = trim($this->request->input('observacion', ''));

        if (!$areaDestino) {
            $msg = 'Seleccione un área de destino';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites/' . $params['id']);
        }

        // BUG FIX #1: Leer el estado actual real del trámite antes de registrar en seguimiento
        $stmtActual = $db->prepare("SELECT estado, fk_area_actual_id FROM tramites WHERE id = ?");
        $stmtActual->execute([$params['id']]);
        $tramiteActual = $stmtActual->fetch();

        if (!$tramiteActual) {
            $msg = 'Trámite no encontrado';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites');
        }

        // No permitir derivar al mismo área donde ya está
        if ((int)$tramiteActual['fk_area_actual_id'] === (int)$areaDestino) {
            $msg = 'No puede derivar el trámite al área donde ya se encuentra';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites/' . $params['id']);
        }

        $estadoAnterior = $tramiteActual['estado'];

        $db->beginTransaction();
        try {
            // Marcar área anterior como inactiva en tramite_areas
            $db->prepare("UPDATE tramite_areas SET fecha_salida = NOW(), activo = 0 WHERE fk_tramite_id = ? AND activo = 1")
               ->execute([$params['id']]);

            $stmt = $db->prepare("UPDATE tramites SET fk_area_actual_id = ?, fk_usuario_asignado_id = NULL, veces_derivado = veces_derivado + 1, estado = 'DERIVADO', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$areaDestino, $params['id']]);

            $stmt = $db->prepare("INSERT INTO tramite_areas (fk_tramite_id, fk_area_id, fk_usuario_derivo_id, fecha_ingreso, observacion, activo) VALUES (?,?,?,NOW(),?,1)");
            $stmt->execute([$params['id'], $areaDestino, $this->currentUser['id'], $observacion]);

            // BUG FIX #1: Usar el estado real anterior, no hardcoded 'EN_REVISION'
            $stmt = $db->prepare("INSERT INTO seguimiento (fk_tramite_id, fk_usuario_id, fk_area_id, accion, descripcion, estado_anterior, estado_nuevo) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$params['id'], $this->currentUser['id'], $areaDestino, 'DERIVACION', $observacion, $estadoAnterior, 'DERIVADO']);

            // Notificar al jefe del área destino
            $this->notificarJefeArea($db, $params['id'], $areaDestino);

            $db->commit();
            if ($this->request->isAjax()) { $this->json(['success' => true, 'message' => 'Trámite derivado correctamente']); }
            SessionController::setFlash('success', 'Trámite derivado correctamente');
        } catch (\Exception $e) {
            $db->rollback();
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => 'Error al derivar el trámite: ' . $e->getMessage()]); }
            SessionController::setFlash('error', 'Error al derivar el trámite.');
        }
        $this->redirect('/Muni-IA/tramites/' . $params['id']);
    }

    public function asignar(array $params): void {
        $this->requireRole(['JEFE_AREA', 'SECRETARIA_GENERAL', 'ADMINISTRADOR']);
        $db = Database::getInstance();
        $usuarioAsignar = $this->request->input('usuario_asignado_id');

        if (!$usuarioAsignar) {
            $msg = 'Seleccione un personal para asignar';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites/' . $params['id']);
        }

        // BUG FIX #2: Leer el estado actual real antes de registrar en seguimiento
        $stmtActual = $db->prepare("SELECT estado, fk_area_actual_id FROM tramites WHERE id = ?");
        $stmtActual->execute([$params['id']]);
        $tramiteActual = $stmtActual->fetch();

        if (!$tramiteActual) {
            $msg = 'Trámite no encontrado';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites');
        }

        // BUG FIX #2: Verificar que el personal asignado pertenece al área del trámite
        // (JEFE_AREA solo puede asignar personal de su propia área)
        $rol = $this->currentUser['rol_nombre'];
        if ($rol === 'JEFE_AREA') {
            $stmtVerif = $db->prepare(
                "SELECT id FROM usuarios WHERE id = ? AND area_id = ? AND rol_id = 6 AND estado = 1"
            );
            $stmtVerif->execute([$usuarioAsignar, $tramiteActual['fk_area_actual_id']]);
            if (!$stmtVerif->fetch()) {
                $msg = 'Solo puede asignar personal que pertenezca al área actual del trámite';
                if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
                SessionController::setFlash('error', $msg);
                $this->redirect('/Muni-IA/tramites/' . $params['id']);
            }
        }

        $estadoAnterior = $tramiteActual['estado'];

        try {
            $stmt = $db->prepare("UPDATE tramites SET fk_usuario_asignado_id = ?, estado = 'EN_REVISION', fecha_asignacion = NOW(), updated_at = NOW() WHERE id = ?");
            $stmt->execute([$usuarioAsignar, $params['id']]);

            // Obtener nombre del personal para el mensaje
            $stmtUsr = $db->prepare("SELECT nombres, apellidos FROM usuarios WHERE id = ?");
            $stmtUsr->execute([$usuarioAsignar]);
            $personal = $stmtUsr->fetch();
            $nombrePersonal = $personal ? $personal['nombres'] . ' ' . $personal['apellidos'] : '';

            // BUG FIX #2: Usar el estado real anterior, no hardcoded 'DERIVADO'
            $stmt = $db->prepare("INSERT INTO seguimiento (fk_tramite_id, fk_usuario_id, fk_area_id, accion, descripcion, estado_anterior, estado_nuevo) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([
                $params['id'], $this->currentUser['id'],
                $tramiteActual['fk_area_actual_id'],
                'ASIGNACION',
                "Asignado a: $nombrePersonal",
                $estadoAnterior,
                'EN_REVISION'
            ]);

            // Notificar al personal asignado
            $this->notificarPersonalAsignado($db, $params['id'], $usuarioAsignar);

            if ($this->request->isAjax()) { $this->json(['success' => true, 'message' => "Trámite asignado a $nombrePersonal"]); }
            SessionController::setFlash('success', "Trámite asignado a $nombrePersonal");
        } catch (\Exception $e) {
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => 'Error al asignar el trámite: ' . $e->getMessage()]); }
            SessionController::setFlash('error', 'Error al asignar el trámite.');
        }
        $this->redirect('/Muni-IA/tramites/' . $params['id']);
    }

    public function observar(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $observacion = trim($this->request->input('motivo', ''));

        if (!$observacion) {
            $msg = 'Ingrese el motivo de la observación';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites/' . $params['id']);
        }

        // BUG FIX #3: Leer estado actual real
        $stmtActual = $db->prepare("SELECT estado, fk_area_actual_id FROM tramites WHERE id = ?");
        $stmtActual->execute([$params['id']]);
        $tramiteActual = $stmtActual->fetch();

        if (!$tramiteActual) {
            $msg = 'Trámite no encontrado';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites');
        }

        $estadoAnterior = $tramiteActual['estado'];

        try {
            $stmt = $db->prepare("UPDATE tramites SET estado = 'OBSERVADO', veces_observado = veces_observado + 1, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$params['id']]);

            $stmt = $db->prepare("INSERT INTO seguimiento (fk_tramite_id, fk_usuario_id, fk_area_id, accion, descripcion, estado_anterior, estado_nuevo) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([
                $params['id'], $this->currentUser['id'],
                $tramiteActual['fk_area_actual_id'],
                'OBSERVACION', $observacion,
                $estadoAnterior, 'OBSERVADO'
            ]);

            // Notificar al ciudadano sobre la observación
            $this->notificarCiudadanoObservacion($db, $params['id'], $observacion);

            if ($this->request->isAjax()) { $this->json(['success' => true, 'message' => 'Observación registrada']); }
            SessionController::setFlash('success', 'Observación registrada');
        } catch (\Exception $e) {
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => 'Error al registrar la observación: ' . $e->getMessage()]); }
            SessionController::setFlash('error', 'Error al registrar la observación.');
        }
        $this->redirect('/Muni-IA/tramites/' . $params['id']);
    }

    public function finalizar(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $estadoFinal = $this->request->input('resultado');

        $estadosPermitidos = ['APROBADO', 'RECHAZADO', 'ARCHIVADO', 'FINALIZADO'];
        if (!$estadoFinal || !in_array($estadoFinal, $estadosPermitidos)) {
            $msg = 'Seleccione un resultado válido para finalizar';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites/' . $params['id']);
        }

        // BUG FIX #4: Leer estado actual real
        $stmtActual = $db->prepare("SELECT estado, fk_area_actual_id, fk_ciudadano_id FROM tramites WHERE id = ?");
        $stmtActual->execute([$params['id']]);
        $tramiteActual = $stmtActual->fetch();

        if (!$tramiteActual) {
            $msg = 'Trámite no encontrado';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites');
        }

        // No permitir volver a finalizar un trámite ya finalizado
        if (in_array($tramiteActual['estado'], ['APROBADO', 'RECHAZADO', 'ARCHIVADO', 'FINALIZADO'])) {
            $msg = 'El trámite ya fue finalizado con estado: ' . $tramiteActual['estado'];
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => $msg]); }
            SessionController::setFlash('error', $msg);
            $this->redirect('/Muni-IA/tramites/' . $params['id']);
        }

        $estadoAnterior = $tramiteActual['estado'];

        try {
            $stmt = $db->prepare("UPDATE tramites SET estado = ?, fecha_finalizacion = NOW(), updated_at = NOW() WHERE id = ?");
            $stmt->execute([$estadoFinal, $params['id']]);

            $stmt = $db->prepare("INSERT INTO seguimiento (fk_tramite_id, fk_usuario_id, fk_area_id, accion, descripcion, estado_anterior, estado_nuevo) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([
                $params['id'], $this->currentUser['id'],
                $tramiteActual['fk_area_actual_id'],
                'FINALIZACION',
                'Trámite finalizado como: ' . $estadoFinal,
                $estadoAnterior, $estadoFinal
            ]);

            // Cerrar registro activo en tramite_areas
            $db->prepare("UPDATE tramite_areas SET fecha_salida = NOW(), activo = 0 WHERE fk_tramite_id = ? AND activo = 1")
               ->execute([$params['id']]);

            // Notificar al ciudadano la resolución final
            $this->notificarCiudadanoFinalizacion($db, $params['id'], $estadoFinal);

            if ($this->request->isAjax()) { $this->json(['success' => true, 'message' => 'Trámite finalizado como ' . $estadoFinal]); }
            SessionController::setFlash('success', 'Trámite finalizado como ' . $estadoFinal);
        } catch (\Exception $e) {
            if ($this->request->isAjax()) { $this->json(['success' => false, 'error' => 'Error al finalizar el trámite: ' . $e->getMessage()]); }
            SessionController::setFlash('error', 'Error al finalizar el trámite.');
        }
        $this->redirect('/Muni-IA/tramites/' . $params['id']);
    }

    public function seguimiento(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT s.*, u.nombres, u.apellidos, a.nombre as area_nombre
            FROM seguimiento s
            LEFT JOIN usuarios u ON s.fk_usuario_id = u.id
            LEFT JOIN areas a ON s.fk_area_id = a.id
            WHERE s.fk_tramite_id = ? ORDER BY s.created_at ASC
        ");
        $stmt->execute([$params['id']]);
        $this->json($stmt->fetchAll());
    }

    public function consultaPublica(): void {
        $codigo = trim((string)($this->request->input('codigo') ?? ''));
        $doc = trim((string)($this->request->input('documento') ?? ''));
        if ($codigo !== '' || $doc !== '') {
            $this->buscarTramite();
            return;
        }
        $codigoBuscado = '';
        $docBuscado = '';
        require __DIR__ . '/../../resources/views/tramites/consulta.php';
    }

    /**
     * BUG FIX #2: Devuelve el personal filtrado por el área del trámite
     * Usado por el select de "Asignar a personal" en la vista show
     */
    public function personalPorArea(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();

        // Obtener el área actual del trámite
        $stmtTramite = $db->prepare("SELECT fk_area_actual_id FROM tramites WHERE id = ?");
        $stmtTramite->execute([$params['id']]);
        $tramite = $stmtTramite->fetch();

        if (!$tramite) {
            $this->json(['success' => false, 'error' => 'Trámite no encontrado']);
        }

        $stmt = $db->prepare(
            "SELECT id, nombres, apellidos FROM usuarios
             WHERE rol_id = 6 AND area_id = ? AND estado = 1
             ORDER BY apellidos, nombres"
        );
        $stmt->execute([$tramite['fk_area_actual_id']]);
        $personal = $stmt->fetchAll();

        $this->json(['success' => true, 'personal' => $personal]);
    }

    public function buscarTramite(): void {
        $codigo = trim((string)($this->request->input('codigo') ?? ''));
        $doc = trim((string)($this->request->input('documento') ?? ''));
        $codigoBuscado = $codigo;
        $docBuscado = $doc;
        $db = Database::getInstance();

        $sql = "SELECT t.*, tt.nombre as tipo_tramite, a.nombre as area_actual,
                       p.tipo_persona, p.num_documento,
                       pn.nombres, pn.ape_paterno, pn.ape_materno,
                       CONCAT_WS(' ', pn.ape_paterno, pn.ape_materno) AS apellidos,
                       pj.razon_social
                FROM tramites t
                JOIN tipo_tramites tt ON t.fk_tipo_tramite_id = tt.id
                JOIN areas a ON t.fk_area_actual_id = a.id
                JOIN personas p ON t.fk_ciudadano_id = p.id
                LEFT JOIN personas_naturales pn ON pn.fk_persona_id = p.id
                LEFT JOIN personas_juridicas pj ON pj.fk_persona_id = p.id
                WHERE 1=1";
        $params = [];

        if ($codigo !== '') { $sql .= " AND t.codigo_expediente LIKE ?"; $params[] = "%$codigo%"; }
        if ($doc !== '') {
            $sql .= " AND p.num_documento = ?";
            $params[] = $doc;
        }

        $stmt = $db->prepare($sql . " ORDER BY t.fecha_registro DESC LIMIT 20");
        $stmt->execute($params);
        $resultados = $stmt->fetchAll();

        // Adjuntar últimos movimientos del seguimiento para transparencia ciudadana
        if (!empty($resultados)) {
            $stmtSeg = $db->prepare("
                SELECT s.accion, s.descripcion, s.created_at, a.nombre AS area_nombre
                FROM seguimiento s
                LEFT JOIN areas a ON s.fk_area_id = a.id
                WHERE s.fk_tramite_id = ?
                ORDER BY s.created_at DESC
                LIMIT 4
            ");
            foreach ($resultados as &$res) {
                $stmtSeg->execute([$res['id']]);
                $res['historial'] = $stmtSeg->fetchAll();
            }
            unset($res);
        }

        if ($this->request->isAjax()) {
            $this->json($resultados);
        }

        require __DIR__ . '/../../resources/views/tramites/consulta.php';
    }

    // ─────────────────────────────────────────────
    // MÉTODOS PRIVADOS DE NOTIFICACIÓN
    // ─────────────────────────────────────────────

    /**
     * Notifica al jefe del área destino cuando se deriva un trámite
     */
    private function notificarJefeArea(Database $db, int $tramiteId, int $areaId): void {
        try {
            // Obtener datos del trámite
            $stmtT = $db->prepare("SELECT codigo_expediente FROM tramites WHERE id = ?");
            $stmtT->execute([$tramiteId]);
            $tramite = $stmtT->fetch();

            // Obtener jefe del área
            $stmtA = $db->prepare("SELECT jefe_id, nombre FROM areas WHERE id = ?");
            $stmtA->execute([$areaId]);
            $area = $stmtA->fetch();

            if (!$area || !$area['jefe_id']) return;

            $stmt = $db->prepare("
                INSERT INTO notificaciones (fk_usuario_id, fk_tramite_id, tipo, asunto, mensaje, estado_envio)
                VALUES (?, ?, 'SISTEMA', ?, ?, 'ENVIADO')
            ");
            $stmt->execute([
                $area['jefe_id'],
                $tramiteId,
                'Nuevo trámite derivado a su área',
                "El trámite {$tramite['codigo_expediente']} ha sido derivado al área {$area['nombre']}. Por favor asígnelo al personal correspondiente."
            ]);
        } catch (\Exception $e) {
            // Notificación no crítica, no interrumpir el flujo principal
        }
    }

    /**
     * Notifica al personal cuando se le asigna un trámite
     */
    private function notificarPersonalAsignado(Database $db, int $tramiteId, int $usuarioId): void {
        try {
            $stmtT = $db->prepare("SELECT codigo_expediente, asunto FROM tramites WHERE id = ?");
            $stmtT->execute([$tramiteId]);
            $tramite = $stmtT->fetch();

            if (!$tramite) return;

            $stmt = $db->prepare("
                INSERT INTO notificaciones (fk_usuario_id, fk_tramite_id, tipo, asunto, mensaje, estado_envio)
                VALUES (?, ?, 'SISTEMA', ?, ?, 'ENVIADO')
            ");
            $stmt->execute([
                $usuarioId,
                $tramiteId,
                'Trámite asignado a usted',
                "Se le ha asignado el trámite {$tramite['codigo_expediente']}: {$tramite['asunto']}. Por favor revíselo y tome las acciones correspondientes."
            ]);
        } catch (\Exception $e) {
            // Notificación no crítica
        }
    }

    /**
     * Notifica al ciudadano cuando su trámite es observado (necesita corrección)
     */
    private function notificarCiudadanoObservacion(Database $db, int $tramiteId, string $observacion): void {
        try {
            $stmtT = $db->prepare("SELECT codigo_expediente, fk_ciudadano_id FROM tramites WHERE id = ?");
            $stmtT->execute([$tramiteId]);
            $tramite = $stmtT->fetch();

            if (!$tramite) return;

            $stmt = $db->prepare("
                INSERT INTO notificaciones (fk_ciudadano_id, fk_tramite_id, tipo, asunto, mensaje, estado_envio)
                VALUES (?, ?, 'SISTEMA', ?, ?, 'ENVIADO')
            ");
            $stmt->execute([
                $tramite['fk_ciudadano_id'],
                $tramiteId,
                'Su trámite requiere corrección',
                "Su trámite {$tramite['codigo_expediente']} ha sido observado. Motivo: $observacion. Por favor subsane las observaciones indicadas."
            ]);
        } catch (\Exception $e) {
            // Notificación no crítica
        }
    }

    /**
     * Notifica al ciudadano cuando su trámite es finalizado
     */
    private function notificarCiudadanoFinalizacion(Database $db, int $tramiteId, string $estadoFinal): void {
        try {
            $stmtT = $db->prepare("SELECT codigo_expediente, fk_ciudadano_id FROM tramites WHERE id = ?");
            $stmtT->execute([$tramiteId]);
            $tramite = $stmtT->fetch();

            if (!$tramite) return;

            $mensajes = [
                'APROBADO'   => "Su trámite {$tramite['codigo_expediente']} fue APROBADO. Puede acercarse a la municipalidad para recoger su resolución.",
                'RECHAZADO'  => "Su trámite {$tramite['codigo_expediente']} fue RECHAZADO. Puede presentar un recurso de apelación dentro de los plazos establecidos.",
                'ARCHIVADO'  => "Su trámite {$tramite['codigo_expediente']} fue ARCHIVADO por inactividad o desistimiento.",
                'FINALIZADO' => "Su trámite {$tramite['codigo_expediente']} ha concluido su proceso de gestión.",
            ];

            $stmt = $db->prepare("
                INSERT INTO notificaciones (fk_ciudadano_id, fk_tramite_id, tipo, asunto, mensaje, estado_envio)
                VALUES (?, ?, 'SISTEMA', ?, ?, 'ENVIADO')
            ");
            $stmt->execute([
                $tramite['fk_ciudadano_id'],
                $tramiteId,
                'Resolución de su trámite: ' . $estadoFinal,
                $mensajes[$estadoFinal] ?? "Su trámite {$tramite['codigo_expediente']} cambió de estado a $estadoFinal."
            ]);
        } catch (\Exception $e) {
            // Notificación no crítica
        }
    }
}
