<?php
namespace App\Core;

class Request {
    public function get(string $key = null, $default = null) {
        if ($key === null) return $_GET;
        return $_GET[$key] ?? $default;
    }
    public function post(string $key = null, $default = null) {
        if ($key === null) return $_POST;
        return $_POST[$key] ?? $default;
    }
    public function input(string $key = null, $default = null) {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8') : $value;
    }
    public function all(): array { return array_merge($_GET, $_POST); }
    public function file(string $key): ?array {
        return isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK ? $_FILES[$key] : null;
    }
    public function method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
    public function isPost(): bool { return $this->method() === 'POST'; }
    public function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
    }
    public function uri(): string { return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH); }
    public function ip(): string { return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'; }
}
