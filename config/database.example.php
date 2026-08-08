<?php
/**
 * Database Connection Setup (Sample Snippet)
 * Configures connection using environment variables for elevated security.
 */

declare(strict_types=1);

$db_host    = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
$db_user    = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
$db_pass    = getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? '');
$db_name    = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'news_cms');
$db_port    = (int)(getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? 3306));
$db_charset = getenv('DB_CHARSET') ?: ($_ENV['DB_CHARSET'] ?? 'utf8mb4');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    $db->set_charset($db_charset);
} catch (\mysqli_sql_exception $e) {
    error_log(sprintf('[News Database Error] [%s] %s', date('Y-m-d H:i:s'), $e->getMessage()));
    die("Database connection failure.");
}

return $db;