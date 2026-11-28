<?php
namespace App\Middleware;

use App\Core\Session;

class AuthMiddleware {
    public static function handle(): void {
        Session::init();
        if (!Session::has('user_id')) {
            header('Location: /Muni-IA/login');
            exit;
        }
    }
}

class CsrfMiddleware {
    public static function handle(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_token'] ?? '';
            if (!Session::has('_token') || $token !== Session::get('_token')) {
                http_response_code(419);
                echo "CSRF token inválido";
                exit;
            }
        }
    }

    public static function generateToken(): string {
        $token = bin2hex(random_bytes(32));
        Session::set('_token', $token);
        return $token;
    }
}
