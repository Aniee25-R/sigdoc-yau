<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class DocumentoController extends Controller {

    public function upload(array $params): void {
        $this->requireAuth();
        $file = $this->request->file('archivo');
        $tramiteId = $params['id'];
        $tipoDoc = $this->request->input('tipo_documento', 'OTRO');

        if (!$file) {
            $this->json(['success' => false, 'error' => 'No se seleccionó archivo'], 400);
        }

        $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $this->json(['success' => false, 'error' => 'Tipo de archivo no permitido'], 400);
        }

        $nombreArchivo = uniqid('doc_') . '_' . time() . '.' . $ext;
        $ruta = 'public/uploads/documentos/' . $nombreArchivo;

        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../../' . $ruta)) {
            $this->json(['success' => false, 'error' => 'Error al subir archivo'], 500);
        }

        $hash = hash_file('sha256', __DIR__ . '/../../' . $ruta);

        $db = Database::getInstance();
        $stmt = $db->prepare("INSERT INTO documentos (fk_tramite_id, fk_usuario_subio_id, nombre_original, nombre_archivo, ruta, tipo_mime, tamano_bytes, tipo_documento, hash_sha256) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$tramiteId, $this->currentUser['id'], $file['name'], $nombreArchivo, $ruta, $file['type'], $file['size'], $tipoDoc, $hash]);

        $this->json(['success' => true, 'id' => $db->lastInsertId()]);
    }

    public function download(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM documentos WHERE id = ? AND estado = 1");
        $stmt->execute([$params['id']]);
        $doc = $stmt->fetch();

        if (!$doc) { http_response_code(404); exit; }

        $filePath = __DIR__ . '/../../' . $doc['ruta'];
        if (!file_exists($filePath)) { http_response_code(404); exit; }

        header('Content-Type: ' . $doc['tipo_mime']);
        header('Content-Disposition: attachment; filename="' . $doc['nombre_original'] . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    public function delete(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE documentos SET estado = 0 WHERE id = ?");
        $stmt->execute([$params['id']]);
        $this->json(['success' => true]);
    }
}
