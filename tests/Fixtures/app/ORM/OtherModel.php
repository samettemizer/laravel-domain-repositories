<?php

namespace App\ORM;

use PDO;

/**
 * Simple SQLite-based fake ORM model for testing non-Eloquent ORM drivers.
 */
class OtherModel
{
    public static PDO $pdo;
    protected static string $table = 'examples';
    protected array $attributes = [];
    protected array $original = [];

    public static function setPdo(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
        $this->original = $attributes;
    }

    public static function query()
    {
        return new OtherModelQuery(static::class);
    }

    public static function find(int|string $id): ?static
    {
        return static::query()->find($id);
    }

    public static function create(array $attributes): static
    {
        $instance = new static($attributes);
        $instance->save();
        return $instance;
    }

    public function fill(array $attributes): static
    {
        $this->attributes = array_merge($this->attributes, $attributes);
        return $this;
    }

    public function save(): bool
    {
        if (isset($this->attributes['id'])) {
            // Update
            $cols = [];
            $values = [];
            foreach ($this->attributes as $key => $value) {
                if ($key !== 'id') {
                    $cols[] = "$key = ?";
                    $values[] = $value;
                }
            }
            $values[] = $this->attributes['id'];
            $sql = 'UPDATE ' . static::$table . ' SET ' . implode(', ', $cols) . ' WHERE id = ?';
            $stmt = self::$pdo->prepare($sql);
            $stmt->execute($values);
        } else {
            // Insert
            $cols = array_keys($this->attributes);
            $placeholders = implode(',', array_fill(0, count($cols), '?'));
            $colList = implode(',', $cols);
            $sql = "INSERT INTO " . static::$table . " ($colList) VALUES ($placeholders)";
            $stmt = self::$pdo->prepare($sql);
            $stmt->execute(array_values($this->attributes));
            $this->attributes['id'] = self::$pdo->lastInsertId();
        }
        $this->original = $this->attributes;
        return true;
    }

    public function delete(): bool
    {
        if (!isset($this->attributes['id'])) {
            return false;
        }
        $sql = 'DELETE FROM ' . static::$table . ' WHERE id = ?';
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute([$this->attributes['id']]);
    }

    public function refresh(): static
    {
        if (!isset($this->attributes['id'])) {
            return $this;
        }
        $sql = 'SELECT * FROM ' . static::$table . ' WHERE id = ? LIMIT 1';
        $stmt = self::$pdo->prepare($sql);
        $stmt->execute([$this->attributes['id']]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            $this->attributes = $data;
            $this->original = $data;
        }
        return $this;
    }

    public function __get(string $name)
    {
        return $this->attributes[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    public function toArray(): array
    {
        return $this->attributes;
    }
}

class OtherModelQuery
{
    protected string $modelClass;
    protected string $table = 'examples';
    protected array $wheres = [];
    protected array $whereValues = [];

    public function __construct(string $modelClass)
    {
        $this->modelClass = $modelClass;
    }

    public function where(array $conditions): static
    {
        foreach ($conditions as $key => $value) {
            $this->wheres[] = "$key = ?";
            $this->whereValues[] = $value;
        }
        return $this;
    }

    public function find(int|string $id): ?object
    {
        $sql = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 1';
        $stmt = OtherModel::$pdo->prepare($sql);
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        $class = $this->modelClass;
        return new $class($data);
    }

    public function first(): ?object
    {
        $sql = 'SELECT * FROM ' . $this->table;
        if ($this->wheres) {
            $sql .= ' WHERE ' . implode(' AND ', $this->wheres);
        }
        $sql .= ' LIMIT 1';

        $stmt = OtherModel::$pdo->prepare($sql);
        $stmt->execute($this->whereValues);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        $class = $this->modelClass;
        return new $class($data);
    }

    public function get(): array
    {
        $sql = 'SELECT * FROM ' . $this->table;
        if ($this->wheres) {
            $sql .= ' WHERE ' . implode(' AND ', $this->wheres);
        }

        $stmt = OtherModel::$pdo->prepare($sql);
        $stmt->execute($this->whereValues);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $class = $this->modelClass;
        return array_map(fn($data) => new $class($data), $results);
    }

    public function create(array $attributes): object
    {
        $cols = array_keys($attributes);
        $placeholders = implode(',', array_fill(0, count($cols), '?'));
        $colList = implode(',', $cols);
        $sql = "INSERT INTO " . $this->table . " ($colList) VALUES ($placeholders)";
        $stmt = OtherModel::$pdo->prepare($sql);
        $stmt->execute(array_values($attributes));

        $attributes['id'] = OtherModel::$pdo->lastInsertId();
        $class = $this->modelClass;
        return new $class($attributes);
    }
}


