<?php
namespace App\Core;

class Database {
    private static ?Database $instance = null;
    private \PDO $pdo;

    private function __construct() {
        $config = require __DIR__ . '/../../config/database.php';
        $dsn = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s',
            $config['driver'], $config['host'], $config['port'], $config['database'], $config['charset']);
        $this->pdo = new \PDO($dsn, $config['username'], $config['password'], $config['options']);
    }
    public static function getInstance(): self {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }
    public function getConnection(): \PDO { return $this->pdo; }
    public function prepare(string $sql): \PDOStatement { return $this->pdo->prepare($sql); }
    public function query(string $sql): \PDOStatement { return $this->pdo->query($sql); }
    public function lastInsertId(): string { return $this->pdo->lastInsertId(); }
    public function beginTransaction(): bool { return $this->pdo->beginTransaction(); }
    public function commit(): bool { return $this->pdo->commit(); }
    public function rollback(): bool { return $this->pdo->rollBack(); }
}
