<?php
namespace App\Helpers;

class Validator {
    public static function validate(array $data, array $rules): array {
        $errors = [];
        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? '';
            foreach (explode('|', $fieldRules) as $rule) {
                if ($rule === 'required' && empty($value)) {
                    $errors[$field][] = "El campo $field es obligatorio";
                }
                if (str_starts_with($rule, 'min:') && is_string($value) && strlen($value) < (int)substr($rule, 4)) {
                    $errors[$field][] = "Mínimo " . substr($rule, 4) . " caracteres";
                }
                if (str_starts_with($rule, 'max:') && is_string($value) && strlen($value) > (int)substr($rule, 4)) {
                    $errors[$field][] = "Máximo " . substr($rule, 4) . " caracteres";
                }
                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "Email inválido";
                }
                if ($rule === 'numeric' && !is_numeric($value)) {
                    $errors[$field][] = "Debe ser numérico";
                }
            }
        }
        return $errors;
    }
}

class DateHelper {
    public static function formatDate(string $date, string $format = 'd/m/Y'): string {
        return date($format, strtotime($date));
    }
    public static function timeAgo(string $date): string {
        $diff = time() - strtotime($date);
        if ($diff < 60) return 'hace ' . $diff . 's';
        if ($diff < 3600) return 'hace ' . floor($diff / 60) . 'min';
        if ($diff < 86400) return 'hace ' . floor($diff / 3600) . 'h';
        if ($diff < 2592000) return 'hace ' . floor($diff / 86400) . 'días';
        return date('d/m/Y', strtotime($date));
    }
}

class SecurityHelper {
    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
    public static function sanitize(string $input): string {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    public static function generateToken(): string {
        return bin2hex(random_bytes(32));
    }
}
