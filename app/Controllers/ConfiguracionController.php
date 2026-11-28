<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ConfiguracionController extends Controller {

    public function index(): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        $stmt = $db->query("SELECT * FROM configuraciones ORDER BY grupo, clave");
        $configuraciones = $stmt->fetchAll();
        $this->view('configuracion/index', compact('configuraciones'));
    }

    public function update(): void {
        $this->requireRole('ADMINISTRADOR');
        $db = Database::getInstance();
        $datos = $_POST['config'] ?? [];

        $stmt = $db->prepare("UPDATE configuraciones SET valor = ? WHERE clave = ?");
        foreach ($datos as $clave => $valor) {
            $stmt->execute([$valor, $clave]);
        }

        \App\Core\Session::setFlash('success', 'Configuración actualizada correctamente');
        $this->redirect('/Muni-IA/configuracion');
    }
}
