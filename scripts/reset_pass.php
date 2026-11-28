<?php
/**
 * Restablece la contraseña de los usuarios de SIGDOC-YAU a "admin123"
 * Uso: C:\xampp\php\php.exe scripts\reset_pass.php
 */
$config = require __DIR__ . '/../config/database.php';

$dsn = sprintf(
    '%s:host=%s;port=%s;dbname=%s;charset=%s',
    $config['driver'],
    $config['host'],
    $config['port'],
    $config['database'],
    $config['charset']
);

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('UPDATE usuarios SET password_hash = ?');
    $stmt->execute([$hash]);

    echo "OK: Contrasena actualizada a 'admin123' para " . $stmt->rowCount() . " usuario(s).\n";
    echo "Ingresa en http://localhost/Muni-IA con:\n";
    echo "  Correo: admin@muniyauyos.gob.pe\n";
    echo "  Clave : admin123\n";
} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
