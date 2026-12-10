
<?php
declare(strict_types=1);

// EthioDeploy production database connection.
// DATABASE_URL is supplied by the MySQL addon.

$databaseUrl = getenv('DATABASE_URL');

// Optional private configuration for local XAMPP development.
if ((!$databaseUrl || trim($databaseUrl) === '')
    && is_file(__DIR__ . '/db.local.php')) {

    require_once __DIR__ . '/db.local.php';

    if (!isset($conn) || !($conn instanceof mysqli)) {
        error_log('Invalid local database configuration.');
        http_response_code(500);
        exit('Database configuration error.');
    }

    return;
}

if (!$databaseUrl) {
    error_log('DATABASE_URL is missing.');
    http_response_code(500);
    exit('Database is not configured.');
}

$parts = parse_url($databaseUrl);

if (
    $parts === false ||
    empty($parts['host']) ||
    empty($parts['user']) ||
    !isset($parts['pass']) ||
    empty($parts['path']) ||
    $parts['path'] === '/'
) {
    error_log('Invalid DATABASE_URL format.');
    http_response_code(500);
    exit('Database configuration error.');
}

$dbHost = $parts['host'];
$dbUser = rawurldecode($parts['user']);
$dbPass = rawurldecode($parts['pass']);
$dbName = rawurldecode(ltrim($parts['path'], '/'));
$dbPort = $parts['port'] ?? 3306;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli(
        $dbHost,
        $dbUser,
        $dbPass,
        $dbName,
        (int) $dbPort
    );

    $conn->set_charset('utf8mb4');

} catch (Throwable $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Unable to connect to the database.');
}
