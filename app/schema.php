<?php
/**
 * Entity təriflərindən verilənlər bazası sxemini yaradır (MySQL və SQLite).
 */
defined('ROOT') || exit;

function schema_column_type(array $f, string $driver): string
{
    $my = $driver !== 'sqlite';
    switch ($f['type']) {
        case 'number':
        case 'bool':
            return $my ? 'INT NOT NULL DEFAULT ' . (int)($f['default'] ?? 0) : 'INTEGER NOT NULL DEFAULT ' . (int)($f['default'] ?? 0);
        case 'color':
            return $my ? "VARCHAR(20) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
        case 'select':
            if (!empty($f['table'])) {
                return $my ? 'INT NOT NULL DEFAULT 0' : 'INTEGER NOT NULL DEFAULT 0';
            }
            return $my ? "VARCHAR(100) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
        case 'datetime':
            return $my ? 'DATETIME NULL' : 'TEXT NULL';
        case 'html':
        case 'textarea':
        case 'lines':
        case 'code':
            return $my ? 'MEDIUMTEXT NULL' : 'TEXT NULL';
        case 'slug':
            return $my ? "VARCHAR(191) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
        default:
            return $my ? "VARCHAR(500) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
    }
}

/** Sahənin sütunları: i18n sahədə title (əsas dil) + title_en */
function i18n_columns(array $f): array
{
    if ($f['type'] === 'heading') return [];
    $cols = [$f['name']];
    if (!empty($f['i18n'])) {
        foreach (array_keys(LANGS) as $l) {
            if ($l !== DEFAULT_LANG) $cols[] = $f['name'] . '_' . $l;
        }
    }
    return $cols;
}

/**
 * Mövcud bazaya çatışmayan sütunları əlavə edir (yeni dil və ya sahə əlavə olunanda).
 * @return int əlavə olunan sütun sayı
 */
function schema_upgrade(array $entities): int
{
    $n = 0;
    $driver = DB::$driver;
    foreach ($entities as $table => $def) {
        try {
            $have = [];
            if ($driver === 'sqlite') {
                foreach (DB::all('PRAGMA table_info(' . $table . ')') as $c) $have[$c['name']] = 1;
            } else {
                foreach (DB::all('SHOW COLUMNS FROM ' . DB::ident($table)) as $c) $have[$c['Field']] = 1;
            }
        } catch (Throwable $e) {
            continue;
        }
        if (!$have) continue;
        foreach ($def['fields'] as $f) {
            foreach (i18n_columns($f) as $col) {
                if (isset($have[$col])) continue;
                DB::pdo()->exec('ALTER TABLE ' . DB::ident($table) . ' ADD COLUMN ' . $col . ' ' . schema_column_type($f, $driver));
                $n++;
            }
        }
    }
    return $n;
}

/** @return string[] SQL əmrləri */
function schema_sql(array $entities, string $driver): array
{
    $my = $driver !== 'sqlite';
    $pk = $my ? 'id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'id INTEGER PRIMARY KEY AUTOINCREMENT';
    $tail = $my ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    $ts = $my ? 'DATETIME NULL' : 'TEXT NULL';
    $sql = [];

    foreach ($entities as $table => $def) {
        $cols = [$pk];
        $idx = [];
        foreach ($def['fields'] as $f) {
            if ($f['type'] === 'heading') continue;
            foreach (i18n_columns($f) as $n) {
                $cols[] = $n . ' ' . schema_column_type($f, $driver);
            }
            if ($f['type'] === 'slug') {
                $idx[] = $f['name'];
            }
        }
        $cols[] = 'created_at ' . $ts;
        $cols[] = 'updated_at ' . $ts;
        $sql[] = "CREATE TABLE IF NOT EXISTS $table (\n  " . implode(",\n  ", $cols) . "\n)$tail";
        foreach ($idx as $c) {
            $sql[] = "CREATE INDEX idx_{$table}_{$c} ON $table ($c)";
        }
    }

    $text = $my ? 'MEDIUMTEXT NULL' : 'TEXT NULL';
    $vc = function (int $n) use ($my): string {
        return $my ? "VARCHAR($n) NOT NULL DEFAULT ''" : "TEXT NOT NULL DEFAULT ''";
    };
    $v45 = $vc(45); $v60 = $vc(60); $v100 = $vc(100); $v150 = $vc(150); $v190 = $vc(190);
    $v200 = $vc(200); $v255 = $vc(255); $v300 = $vc(300); $v500 = $vc(500); $v5 = $vc(5);
    $int = $my ? 'INT NOT NULL DEFAULT 0' : 'INTEGER NOT NULL DEFAULT 0';

    $sql[] = "CREATE TABLE IF NOT EXISTS users (\n  $pk,\n  name $v150,\n  email $v190,\n  password $v255,\n  last_login $ts,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE UNIQUE INDEX idx_users_email ON users (email)";
    $sql[] = "CREATE TABLE IF NOT EXISTS settings (\n  k " . ($my ? 'VARCHAR(100) NOT NULL PRIMARY KEY' : 'TEXT PRIMARY KEY') . ",\n  v $text\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS messages (\n  $pk,\n  name $v200,\n  company $v200,\n  email $v200,\n  phone $v60,\n  subject $v300,\n  message $text,\n  source $v300,\n  lang $v5,\n  ip $v45,\n  is_read $int,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS login_attempts (\n  $pk,\n  ip $v45,\n  created_at $ts\n)$tail";
    $sql[] = "CREATE TABLE IF NOT EXISTS media (\n  $pk,\n  path $v500,\n  name $v300,\n  mime $v100,\n  size $int,\n  created_at $ts\n)$tail";

    return $sql;
}
