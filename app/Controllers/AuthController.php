<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;

class AuthController extends Controller {

    public function showLoginForm(): void {
        if ($this->currentUser) {
            $this->redirect('/Muni-IA/dashboard');
        }
        $error = Session::getFlash('error');
        require __DIR__ . '/../../resources/views/auth/login.php';
    }

    public function login(): void {
        $email = $this->request->input('email');
        $password = $this->request->input('password');

        if (!$email || !$password) {
            Session::setFlash('error', 'Ingrese email y contraseña');
            $this->redirect('/Muni-IA/login');
        }

        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? AND estado = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Session::setFlash('error', 'Credenciales incorrectas');
            $this->redirect('/Muni-IA/login');
        }

        Session::set('user_id', $user['id']);

        $stmt = $db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);

        $this->redirect('/Muni-IA/dashboard');
    }

    public function logout(): void {
        Session::destroy();
        $this->redirect('/Muni-IA/login');
    }
}
