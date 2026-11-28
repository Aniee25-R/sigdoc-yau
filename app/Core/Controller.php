<?php
namespace App\Core;

abstract class Controller {
    protected Request $request;
    protected ?array $currentUser = null;

    public function __construct() {
        $this->request = new Request();
        Session::init();
        $this->loadCurrentUser();
    }

    protected function loadCurrentUser(): void {
        if (Session::has('user_id')) {
            $db = Database::getInstance();
            $stmt = $db->prepare("
                SELECT u.*, r.nombre as rol_nombre, a.nombre as area_nombre
                FROM usuarios u
                JOIN roles r ON u.rol_id = r.id
                LEFT JOIN areas a ON u.area_id = a.id
                WHERE u.id = ? AND u.estado = 1
            ");
            $stmt->execute([Session::get('user_id')]);
            $this->currentUser = $stmt->fetch();
        }
    }

    protected function view(string $view, array $data = []): void {
        extract($data);
        $currentUser = $this->currentUser;
        $viewPath = __DIR__ . '/../../resources/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            throw new \Exception("Vista no encontrada: $view");
        }
        ob_start();
        require $viewPath;
        $content = ob_get_clean();
        require __DIR__ . '/../../resources/views/layouts/main.php';
    }

    protected function renderPartial(string $view, array $data = []): string {
        extract($data);
        $viewPath = __DIR__ . '/../../resources/views/' . $view . '.php';
        ob_start();
        require $viewPath;
        return ob_get_clean();
    }

    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void {
        header("Location: $url");
        exit;
    }

    protected function requireAuth(): void {
        if (!$this->currentUser) {
            Session::setFlash('error', 'Debe iniciar sesión para acceder');
            $this->redirect('/Muni-IA/login');
        }
    }

    protected function requireRole(string|array $roles): void {
        $this->requireAuth();
        $roles = is_array($roles) ? $roles : [$roles];
        if (!in_array($this->currentUser['rol_nombre'] ?? '', $roles)) {
            http_response_code(403);
            echo "Acceso denegado";
            exit;
        }
    }
}
