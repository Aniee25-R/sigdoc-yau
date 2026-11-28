<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class NotificacionController extends Controller {

    public function index(): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT n.*, t.codigo_expediente
            FROM notificaciones n
            LEFT JOIN tramites t ON n.fk_tramite_id = t.id
            WHERE n.fk_usuario_id = ?
            ORDER BY n.fecha_envio DESC LIMIT 50
        ");
        $stmt->execute([$this->currentUser['id']]);
        $notificaciones = $stmt->fetchAll();

        $stmt = $db->prepare("UPDATE notificaciones SET leido = 1 WHERE fk_usuario_id = ? AND leido = 0");
        $stmt->execute([$this->currentUser['id']]);

        $this->view('notificaciones/index', compact('notificaciones'));
    }

    public function marcarLeida(array $params): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE notificaciones SET leido = 1, fecha_lectura = NOW() WHERE id = ? AND fk_usuario_id = ?");
        $stmt->execute([$params['id'], $this->currentUser['id']]);
        $this->json(['success' => true]);
    }

    public function noLeidas(): void {
        $this->requireAuth();
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT COUNT(*) FROM notificaciones WHERE fk_usuario_id = ? AND leido = 0");
        $stmt->execute([$this->currentUser['id']]);
        $count = $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT n.*, t.codigo_expediente FROM notificaciones n LEFT JOIN tramites t ON n.fk_tramite_id = t.id WHERE n.fk_usuario_id = ? AND n.leido = 0 ORDER BY n.fecha_envio DESC LIMIT 5");
        $stmt->execute([$this->currentUser['id']]);
        $items = $stmt->fetchAll();

        $this->json(['count' => $count, 'items' => $items]);
    }
}
