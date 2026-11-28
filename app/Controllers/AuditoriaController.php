<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AuditoriaController extends Controller {

    public function index(): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();

        $stmt = $db->query("
            SELECT a.*, u.nombres, u.apellidos, u.email
            FROM auditoria a
            LEFT JOIN usuarios u ON a.fk_usuario_id = u.id
            ORDER BY a.created_at DESC LIMIT 100
        ");
        $logs = $stmt->fetchAll();

        $this->view('auditoria/index', compact('logs'));
    }
}
