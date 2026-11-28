<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;

class UsuarioController extends Controller {

    public function index(): void {
        $this->requireRole(['ADMINISTRADOR', 'SECRETARIA_GENERAL']);
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT u.*, r.nombre as rol_nombre, a.nombre as area_nombre
            FROM usuarios u
            JOIN roles r ON u.rol_id = r.id
            LEFT JOIN areas a ON u.area_id = a.id
            ORDER BY u.created_at DESC
        ");
        $usuarios = $stmt->fetchAll();
        $roles = $db->query("SELECT * FROM roles WHERE estado = 1")->fetchAll();
        $areas = $db->query("SELECT * FROM areas WHERE estado = 1")->fetchAll();
        $this->view('usuarios/index', compact('usuarios', 'roles', 'areas'));
    }

    public function store(): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();

        // Validaciones básicas
        $nombres  = trim($this->request->input('nombres', ''));
        $apellidos= trim($this->request->input('apellidos', ''));
        $email    = trim($this->request->input('email', ''));
        $dni      = trim($this->request->input('dni', ''));
        $password = $this->request->input('password', '');

        if (!$nombres || !$apellidos || !$email || !$dni || !$password) {
            $msg = 'Todos los campos obligatorios deben completarse.';
            if ($this->request->isAjax()) { $this->json(['success' => false, 'message' => $msg], 422); }
            Session::setFlash('error', $msg);
            $this->redirect('/Muni-IA/usuarios');
        }

        try {
            // Verificar duplicados
            $chk = $db->prepare("SELECT id FROM usuarios WHERE email = ? OR dni = ? LIMIT 1");
            $chk->execute([$email, $dni]);
            if ($chk->fetch()) {
                $msg = 'Ya existe un usuario con ese email o DNI.';
                if ($this->request->isAjax()) { $this->json(['success' => false, 'message' => $msg], 409); }
                Session::setFlash('error', $msg);
                $this->redirect('/Muni-IA/usuarios');
            }

            $stmt = $db->prepare("INSERT INTO usuarios (nombres, apellidos, email, password_hash, dni, telefono, rol_id, area_id) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $nombres, $apellidos, $email,
                password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
                $dni,
                $this->request->input('telefono') ?: null,
                $this->request->input('rol_id'),
                $this->request->input('area_id') ?: null,
            ]);
            $msg = "Usuario $nombres $apellidos creado correctamente.";
            if ($this->request->isAjax()) { $this->json(['success' => true, 'message' => $msg]); }
            Session::setFlash('success', $msg);
        } catch (\Exception $e) {
            $msg = 'Error al crear el usuario: ' . $e->getMessage();
            if ($this->request->isAjax()) { $this->json(['success' => false, 'message' => $msg], 500); }
            Session::setFlash('error', $msg);
        }
        $this->redirect('/Muni-IA/usuarios');
    }

    public function edit(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$params['id']]);
        $this->json($stmt->fetch() ?: []);
    }

    public function update(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();

        $nombres  = trim($this->request->input('nombres', ''));
        $apellidos= trim($this->request->input('apellidos', ''));

        try {
            $sql = "UPDATE usuarios SET nombres=?, apellidos=?, email=?, dni=?, telefono=?, rol_id=?, area_id=?, estado=? WHERE id=?";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $nombres,
                $apellidos,
                $this->request->input('email'),
                $this->request->input('dni'),
                $this->request->input('telefono') ?: null,
                $this->request->input('rol_id'),
                $this->request->input('area_id') ?: null,
                $this->request->input('estado', 1),
                $params['id']
            ]);
            if ($this->request->input('password')) {
                $stmt = $db->prepare("UPDATE usuarios SET password_hash = ? WHERE id = ?");
                $stmt->execute([password_hash($this->request->input('password'), PASSWORD_BCRYPT, ['cost' => 12]), $params['id']]);
            }
            $msg = "Usuario $nombres $apellidos actualizado correctamente.";
            // FIX: return después de json() para no ejecutar el redirect
            if ($this->request->isAjax()) { $this->json(['success' => true, 'message' => $msg]); }
            Session::setFlash('success', $msg);
        } catch (\Exception $e) {
            $msg = 'Error al actualizar: ' . $e->getMessage();
            if ($this->request->isAjax()) { $this->json(['success' => false, 'message' => $msg], 500); }
            Session::setFlash('error', $msg);
        }
        $this->redirect('/Muni-IA/usuarios');
    }

    public function delete(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        try {
            $stmt = $db->prepare("UPDATE usuarios SET estado = 0 WHERE id = ?");
            $stmt->execute([$params['id']]);
            $this->json(['success' => true, 'message' => 'Usuario desactivado correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error al eliminar: ' . $e->getMessage()], 400);
        }
    }

    public function reactivar(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        try {
            $stmt = $db->prepare("UPDATE usuarios SET estado = 1 WHERE id = ?");
            $stmt->execute([$params['id']]);
            $this->json(['success' => true, 'message' => 'Usuario reactivado correctamente']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error al reactivar: ' . $e->getMessage()], 400);
        }
    }

    public function destroy(array $params): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        try {
            // Solo se puede eliminar permanentemente si está inactivo
            $chk = $db->prepare("SELECT estado, nombres, apellidos FROM usuarios WHERE id = ?");
            $chk->execute([$params['id']]);
            $usuario = $chk->fetch();

            if (!$usuario) {
                $this->json(['success' => false, 'message' => 'Usuario no encontrado'], 404);
            }
            if ($usuario['estado'] == 1) {
                $this->json(['success' => false, 'message' => 'Solo se pueden eliminar permanentemente usuarios inactivos'], 400);
            }

            $stmt = $db->prepare("DELETE FROM usuarios WHERE id = ? AND estado = 0");
            $stmt->execute([$params['id']]);
            $this->json(['success' => true, 'message' => "Usuario {$usuario['nombres']} {$usuario['apellidos']} eliminado permanentemente"]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Error al eliminar: ' . $e->getMessage()], 400);
        }
    }
}
