<?php
namespace App\Core;

use PDO;
use App\Core\Database;

class QueryBuilder
{
    protected PDO $pdo;
    protected string $table;
    protected string $select = '*';
    protected array $wheres = [];
    protected array $bindings = [];
    protected ?int $limit = null;
    protected ?int $offset = null; 
    protected array $orderBys = [];
    protected array $joins = [];

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    protected function reset(): void
    {
        $this->select = '*';
        $this->limit = null;
        $this->offset = null;
        $this->orderBys = [];
        $this->joins = [];
        $this->wheres = [];
        $this->bindings = [];
    }

    public function table(string $table): self
    {
        $this->table = $table;
        return $this;
    }

    public function select(array|string $columns = '*'): self
    {
        $this->select = is_array($columns) ? implode(', ', $columns) : $columns;
        return $this;
    }

    public function where(string $column, string $operator, mixed $value): self
    {
        $this->wheres[] = "$column $operator ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
        
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBys[] = "$column $direction";
        return $this;
    }

    public function joins(string $table, string $first, string $operator, string $second, string $type = 'INNER'): self
    {
        $this->joins[] = "$type JOIN $table ON $first $operator $second";
        return $this;
    }

    protected function buildWhereSql(): string
    {
        return !empty($this->wheres) ? " WHERE " . implode(' AND ', $this->wheres) : '';
    }

    public function get(): array
    {
        $sql = "SELECT {$this->select} FROM {$this->table}";

        if (!empty($this->joins)) {
            $sql .= " " . implode(' ', $this->joins);
        }

        $sql .= $this->buildWhereSql();

        if (!empty($this->orderBys)) {
            $sql .= " ORDER BY " . implode(', ', $this->orderBys);
        }

        if ($this->limit) {
            $sql .= " LIMIT " . $this->limit;
        }

        if ($this->offset) {
            $sql .= " OFFSET " . $this->offset;
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($this->bindings);
        
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $this->reset();
        return $result;
    }

    public function first()
    {
        $this->limit(1);
        $result = $this->get();
        return $result[0] ?? null;
    }

    public function insert(array $data): string|false
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_values($data));
        
        $this->reset();
        return $this->pdo->lastInsertId();
    }

    public function update(array $data): int
    {
        $fields = array_map(fn($col) => "$col = ?", array_keys($data));
        $setClause = implode(', ', $fields);
        
        $sql = "UPDATE {$this->table} SET {$setClause}";
        $sql .= $this->buildWhereSql();

        // Объединяем значения для SET и значения для WHERE
        $allBindings = array_merge(array_values($data), $this->bindings);
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($allBindings);
    
        $this->reset();
        return $stmt->rowCount();
    }

    public function delete(): int
    {
        $sql = "DELETE FROM {$this->table}";
        $sql .= $this->buildWhereSql();

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        
        $this->reset();
        return $stmt->rowCount();
    }
}
