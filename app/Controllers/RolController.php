<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class RolController extends Controller {

    public function index(): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        $roles = $db->query("
            SELECT r.*, (SELECT COUNT(*) FROM usuarios u WHERE u.rol_id = r.id) as total_usuarios
            FROM roles r ORDER BY r.nivel ASC
        ")->fetchAll();
        $this->view('roles/index', compact('roles'));
    }

    public function store(): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        try {
            $stmt = $db->prepare("INSERT INTO roles (nombre, descripcion, nivel) VALUES (?,?,?)");
            $stmt->execute([
                $this->request->input('nombre'),
                $this->request->input('descripcion'),
                $this->request->input('nivel', 0)
            ]);
            if ($this->request->isAjax()) {
                $this->json(['success' => true, 'message' => 'Rol creado']);
            }
        } catch (\Exception $e) {
            if ($this->request->isAjax()) {
                $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        }
        $this->redirect('/Muni-IA/roles');
    }

    public function edit(array $params): void {
        if ($this->request->isAjax()) {
            $db = Database::getInstance();
            $stmt = $db->prepare("SELECT * FROM roles WHERE id = ?");
            $stmt->execute([$params['id']]);
            $this->json($stmt->fetch() ?: []);
        }
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM roles WHERE id = ?");
        $stmt->execute([$params['id']]);
        $rol = $stmt->fetch();
        if (!$rol) { $this->redirect('/Muni-IA/roles'); }
        $this->view('roles/edit', compact('rol'));
    }

    public function update(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        try {
            $stmt = $db->prepare("UPDATE roles SET nombre=?, descripcion=?, nivel=? WHERE id=?");
            $stmt->execute([
                $this->request->input('nombre'),
                $this->request->input('descripcion'),
                $this->request->input('nivel', 0),
                $params['id']
            ]);
            if ($this->request->isAjax()) {
                $this->json(['success' => true, 'message' => 'Rol actualizado']);
            }
        } catch (\Exception $e) {
            if ($this->request->isAjax()) {
                $this->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        }
        $this->redirect('/Muni-IA/roles');
    }

    public function permisos(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM roles WHERE id = ?");
        $stmt->execute([$params['id']]);
        $rol = $stmt->fetch();
        if (!$rol) { $this->redirect('/Muni-IA/roles'); }

        $permisos = $db->query("SELECT * FROM permisos ORDER BY modulo, accion")->fetchAll();
        $stmt = $db->prepare("SELECT permiso_id FROM roles_permisos WHERE rol_id = ?");
        $stmt->execute([$params['id']]);
        $rolPermisos = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        $this->view('roles/permisos', compact('rol', 'permisos', 'rolPermisos'));
    }

    public function updatePermisos(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        $permisos = $_POST['permisos'] ?? [];

        $db->beginTransaction();
        $db->prepare("DELETE FROM roles_permisos WHERE rol_id = ?")->execute([$params['id']]);
        $stmt = $db->prepare("INSERT INTO roles_permisos (rol_id, permiso_id) VALUES (?,?)");
        foreach ($permisos as $pId) {
            $stmt->execute([$params['id'], $pId]);
        }
        $db->commit();

        $this->redirect('/Muni-IA/roles');
    }
}
