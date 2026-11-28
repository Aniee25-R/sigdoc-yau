<?php
namespace App\Core;

abstract class Model {
    protected static string $table;
    protected static string $primaryKey = 'id';
    protected array $attributes = [];

    public function __get(string $name) { return $this->attributes[$name] ?? null; }
    public function __set(string $name, $value): void { $this->attributes[$name] = $value; }

    public static function find(int $id): ?static {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE " . static::$primaryKey . " = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        return $data ? new static($data) : null;
    }

    public static function all(): array {
        $db = Database::getInstance();
        return $db->query("SELECT * FROM " . static::$table . " WHERE estado = 1 ORDER BY id DESC")->fetchAll();
    }

    public static function where(string $column, $value): array {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE $column = ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public function save(): bool {
        $db = Database::getInstance();
        if (isset($this->attributes[static::$primaryKey])) {
            $sets = []; $params = [];
            foreach ($this->attributes as $key => $value) {
                if ($key === static::$primaryKey) continue;
                $sets[] = "$key = ?"; $params[] = $value;
            }
            $params[] = $this->attributes[static::$primaryKey];
            $stmt = $db->prepare("UPDATE " . static::$table . " SET " . implode(', ', $sets) . " WHERE " . static::$primaryKey . " = ?");
        } else {
            $keys = array_keys($this->attributes);
            $vals = array_fill(0, count($keys), '?');
            $stmt = $db->prepare("INSERT INTO " . static::$table . " (" . implode(',', $keys) . ") VALUES (" . implode(',', $vals) . ")");
        }
        return $stmt->execute(array_values($this->attributes));
    }

    public function delete(): bool {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM " . static::$table . " WHERE " . static::$primaryKey . " = ?");
        return $stmt->execute([$this->attributes[static::$primaryKey]]);
    }

    public function toArray(): array { return $this->attributes; }
}
