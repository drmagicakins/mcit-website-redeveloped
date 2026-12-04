<?php
/**
 * MCIT Client Area — database migration runner.
 * Usage:  php database/migrate.php [--fresh] [--seed]
 * Applied migrations are recorded in the `migrations` table.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require __DIR__ . '/schema.php';

use App\Core\Database;

$fresh     = in_array('--fresh', $argv ?? [], true);
$seedAfter = in_array('--seed', $argv ?? [], true);
$pdo       = Database::pdo();

echo 'Driver: ' . DB_DRIVER . PHP_EOL;

$ledgerSql = "CREATE TABLE IF NOT EXISTS migrations (
  id INTEGER PRIMARY KEY " . (DB_DRIVER === 'sqlite' ? 'AUTOINCREMENT' : 'AUTO_INCREMENT') . ",
  migration VARCHAR(190) NOT NULL,
  batch INTEGER NOT NULL DEFAULT 1,
  applied_at " . (DB_DRIVER === 'sqlite' ? 'TEXT' : 'DATETIME') . " NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (migration)
)";
$pdo->exec($ledgerSql);

if ($fresh) {
    echo 'Dropping all tables...' . PHP_EOL;
    if (DB_DRIVER === 'sqlite') {
        $pdo->exec('PRAGMA foreign_keys = OFF');
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $t) {
            $pdo->exec('DROP TABLE IF EXISTS "' . $t . '"');
        }
        $pdo->exec('PRAGMA foreign_keys = ON');
    } else {
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $t) {
            $pdo->exec('DROP TABLE IF EXISTS `' . $t . '`');
        }
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    }
    $pdo->exec($ledgerSql);
}

$applied = $pdo->query('SELECT migration FROM migrations')->fetchAll(PDO::FETCH_COLUMN);
$files   = glob(__DIR__ . '/migrations/*.sql.php');
sort($files);

$batch = 1 + (int) $pdo->query('SELECT COALESCE(MAX(batch),0) FROM migrations')->fetchColumn();

foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $applied, true)) {
        echo "  skip  {$name}" . PHP_EOL;
        continue;
    }

    echo "  run   {$name} ... ";
    $migration = require $file;
    $pdo->beginTransaction();
    try {
        schema_execute($pdo, $migration);
        $stmt = $pdo->prepare('INSERT INTO migrations (migration, batch) VALUES (?, ?)');
        $stmt->execute([$name, $batch]);
        $pdo->commit();
        echo 'OK' . PHP_EOL;
    } catch (Throwable $e) {
        $pdo->rollBack();
        echo 'FAILED' . PHP_EOL;
        fwrite(STDERR, $e->getMessage() . PHP_EOL);
        exit(1);
    }
}

echo PHP_EOL . 'Migrations complete.' . PHP_EOL;

if ($seedAfter) {
    echo PHP_EOL . 'Seeding...' . PHP_EOL;
    require __DIR__ . '/seed.php';
}
