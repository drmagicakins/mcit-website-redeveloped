<?php
/**
 * MCIT Client Area — schema helpers.
 * ---------------------------------------------------------------------
 * Produces SQL that runs unchanged on MySQL (production) and SQLite
 * (local test database). Type names are chosen to mean the same thing
 * on both engines. Indexes are declared inline in CREATE TABLE so there
 * is only one definition per index.
 */

declare(strict_types=1);

final class Schema
{
    public static function isSqlite(): bool
    {
        return DB_DRIVER === 'sqlite';
    }

    /** Auto-increment primary key. */
    public static function pk(string $name = 'id'): string
    {
        return self::isSqlite()
            ? "{$name} INTEGER PRIMARY KEY AUTOINCREMENT"
            : "{$name} BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY";
    }

    /** String column. */
    public static function string(string $name, int $length = 255, bool $nullable = false, ?string $default = null): string
    {
        $sql = "{$name} VARCHAR({$length})" . ($nullable ? ' NULL' : ' NOT NULL');
        if ($default !== null) {
            $sql .= " DEFAULT '" . str_replace("'", "''", $default) . "'";
        }
        return $sql;
    }

    public static function text(string $name, bool $nullable = true): string
    {
        return "{$name} TEXT" . ($nullable ? ' NULL' : ' NOT NULL');
    }

    public static function int(string $name, bool $nullable = false, ?int $default = null): string
    {
        $sql = "{$name} INTEGER" . ($nullable ? ' NULL' : ' NOT NULL');
        if ($default !== null) {
            $sql .= ' DEFAULT ' . $default;
        }
        return $sql;
    }

    public static function bigInt(string $name, bool $nullable = false): string
    {
        return "{$name} BIGINT" . ($nullable ? ' NULL' : ' NOT NULL') . (self::isSqlite() ? '' : ' UNSIGNED');
    }

    public static function bool(string $name, bool $default = false): string
    {
        return self::isSqlite()
            ? "{$name} INTEGER NOT NULL DEFAULT " . ($default ? '1' : '0')
            : "{$name} TINYINT(1) NOT NULL DEFAULT " . ($default ? '1' : '0');
    }

    public static function decimal(string $name, int $precision = 14, int $scale = 2, bool $nullable = false): string
    {
        return "{$name} DECIMAL({$precision},{$scale})" . ($nullable ? ' NULL' : ' NOT NULL');
    }

    public static function dateTime(string $name, bool $nullable = true): string
    {
        // SQLite has no native datetime; TEXT holds ISO-8601 fine.
        return $name . (self::isSqlite() ? ' TEXT' : ' DATETIME') . ($nullable ? ' NULL' : ' NOT NULL');
    }

    public static function timestamps(bool $softDeletes = false): string
    {
        $cols = [
            self::dateTime('created_at', false) . " DEFAULT CURRENT_TIMESTAMP",
            self::dateTime('updated_at'),
        ];
        if ($softDeletes) {
            $cols[] = self::dateTime('deleted_at');
        }
        return implode(",\n  ", $cols);
    }

    public static function foreignKey(string $column, string $refTable, string $refColumn = 'id', string $onDelete = 'CASCADE'): string
    {
        if (self::isSqlite()) {
            return "FOREIGN KEY ({$column}) REFERENCES {$refTable}({$refColumn}) ON DELETE {$onDelete}";
        }
        return "CONSTRAINT fk_{$refTable}_{$column} FOREIGN KEY ({$column}) REFERENCES {$refTable}({$refColumn}) ON DELETE {$onDelete} ON UPDATE CASCADE";
    }

    /** Inline index declaration usable by both engines. */
    public static function index(string $name, string ...$columns): string
    {
        return 'INDEX ' . $name . ' (' . implode(', ', $columns) . ')';
    }

    public static function unique(string $name, string ...$columns): string
    {
        return 'UNIQUE INDEX ' . $name . ' (' . implode(', ', $columns) . ')';
    }
}

/**
 * Translate a CREATE TABLE statement written with inline INDEX/UNIQUE
 * INDEX clauses into the forms the active driver accepts.
 *
 * MySQL understands the inline clauses. SQLite does not, so they are
 * pulled out as separate CREATE [UNIQUE] INDEX statements.
 *
 * @return array{0:string,1:array<int,string>}
 */
function schema_dialect(?string $sql = null): array
{
    $sql = $sql ?? '';
    if (!Schema::isSqlite() || stripos($sql, 'CREATE TABLE') !== 0) {
        return [$sql, []];
    }

    if (!preg_match('/^CREATE TABLE\s+([a-zA-Z0-9_]+)\s*\((.*)\)\s*$/s', $sql, $m)) {
        return [$sql, []];
    }

    $table   = $m[1];
    $lines   = preg_split('/,\n\s*/', $m[2]) ?: [];
    $columns = [];
    $indexes = [];

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (preg_match('/^UNIQUE INDEX\s+([a-zA-Z0-9_]+)\s*\(([^)]+)\)$/i', $line, $idx)) {
            $indexes[] = sprintf('CREATE UNIQUE INDEX %s ON %s (%s)', $idx[1], $table, $idx[2]);
            continue;
        }
        if (preg_match('/^INDEX\s+([a-zA-Z0-9_]+)\s*\(([^)]+)\)$/i', $line, $idx)) {
            $indexes[] = sprintf('CREATE INDEX %s ON %s (%s)', $idx[1], $table, $idx[2]);
            continue;
        }
        $columns[] = $line;
    }

    return ['CREATE TABLE ' . $table . " (\n  " . implode(",\n  ", $columns) . "\n)", $indexes];
}

/**
 * Execute a migration's statements, translating inline indexes where the
 * active database engine requires it. Returns the statement count.
 */
function schema_execute(PDO $pdo, callable $migration): int
{
    $statements = $migration($pdo);
    $count      = 0;

    foreach ($statements as $statement) {
        [$main, $indexes] = schema_dialect($statement);
        $pdo->exec($main);
        $count++;
        foreach ($indexes as $index) {
            $pdo->exec($index);
            $count++;
        }
    }

    return $count;
}
