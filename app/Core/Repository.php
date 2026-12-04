<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Thin, safe query layer over PDO prepared statements.
 *
 * Deliberately small: repositories compose these helpers. No string
 * concatenation of user input into SQL anywhere in the application.
 */
abstract class Repository
{
    protected \PDO $db;

    public function __construct(? \PDO $db = null)
    {
        $this->db = $db ?? Database::pdo();
    }

    /** @param array<string,mixed> $params */
    protected function run(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** @param array<string,mixed> $params */
    protected function fetch(string $sql, array $params = []): ?array
    {
        $row = $this->run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @param array<string,mixed> $params
     * @return array<int,array<string,mixed>>
     */
    protected function fetchAll(string $sql, array $params = []): array
    {
        return $this->run($sql, $params)->fetchAll();
    }

    /** @param array<string,mixed> $params */
    protected function fetchValue(string $sql, array $params = []): mixed
    {
        $value = $this->run($sql, $params)->fetchColumn();
        return $value === false ? null : $value;
    }

    /** @param array<string,mixed> $params */
    protected function execute(string $sql, array $params = []): int
    {
        return $this->run($sql, $params)->rowCount();
    }

    /**
     * Quote a table or column name for the active driver.
     * Identifiers cannot be bound as parameters, so every identifier is
     * whitelisted to [a-zA-Z0-9_] before quoting — never raw user input.
     */
    protected function qi(string $name): string
    {
        $name = preg_replace('/[^a-zA-Z0-9_]/', '', $name) ?? '';
        return Database::driver() === 'sqlite' ? '"' . $name . '"' : '`' . $name . '`';
    }

    /** @param array<string,mixed> $data */
    public function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->qi($table),
            implode(', ', array_map(fn ($c) => $this->qi((string) $c), $columns)),
            implode(', ', array_map(static fn ($c) => ':' . $c, $columns))
        );

        $params = [];
        foreach ($data as $key => $value) {
            $params[':' . $key] = $value;
        }

        $this->run($sql, $params);

        return (int) $this->db->lastInsertId();
    }

    /** @param array<string,mixed> $data */
    public function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $sets = implode(', ', array_map(
            fn ($c) => $this->qi((string) $c) . ' = :' . $c,
            array_keys($data)
        ));

        $params = [];
        foreach ($data as $key => $value) {
            $params[':' . $key] = $value;
        }
        foreach ($whereParams as $key => $value) {
            $params[':' . ltrim((string) $key, ':')] = $value;
        }

        $sql = sprintf('UPDATE %s SET %s WHERE %s', $this->qi($table), $sets, $where);
        return $this->execute($sql, $params);
    }

    public function transaction(callable $callback): mixed
    {
        $this->db->beginTransaction();
        try {
            $result = $callback();
            $this->db->commit();
            return $result;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
