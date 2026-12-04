<?php
/**
 * Migration 005: reserved for future index additions.
 *
 * All current indexes are declared inline in their CREATE TABLE
 * statements (see schema.php::index()/unique()) so there is only one
 * definition per index. This file exists as a numbered slot for future
 * ALTER TABLE ... ADD INDEX migrations on the production MySQL database.
 */

declare(strict_types=1);

return static function (PDO $db): array {
    return [];
};
