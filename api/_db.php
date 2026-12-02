
<?php
require_once __DIR__ . '/_helpers.php';

// Check server config first, then local config.
$serverConfig = __DIR__ . '/../../config.php';
$localConfig = __DIR__ . '/config.local.php';
$exampleConfig = __DIR__ . '/config.local.example.php';

if (file_exists($serverConfig)) {
    $config = require $serverConfig;
} elseif (file_exists($localConfig)) {
    $config = require $localConfig;
} else {
    $config = require $exampleConfig;
}

// Support both config naming formats.
$host = $config['db_host'] ?? $config['host'] ?? '';
$database = $config['db_name'] ?? $config['database'] ?? '';
$username = $config['db_user'] ?? $config['username'] ?? '';
$password = $config['db_pass'] ?? $config['password'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    jsonResponse([
        'error' => 'Database connection failed. Check the database configuration.'
    ], 500);
}
    