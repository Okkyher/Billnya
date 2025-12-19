<?php
// Project configuration
// Update these values for your environment

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'billnya');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL of the application (used for redirects / asset links if needed)
define('BASE_URL', '/billnya');

// PDO helper (lazy connection)
function get_db(): ?PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        
        // Set SQL mode for compatibility - allows skipping columns with defaults
        $smt_set_session = $pdo->prepare("SET SESSION sql_mode = 'ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION'");
        $smt_set_session->execute();
        
    } catch (PDOException $e) {
        // On development you may want to see the error; in production log it.
        error_log('DB connection error: ' . $e->getMessage());
        return null;
    }

    return $pdo;
}
