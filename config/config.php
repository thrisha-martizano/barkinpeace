
<?php

// Start PHP session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include function files
require_once(__DIR__ . '/../functions/activity.php');
require_once(__DIR__ . '/../functions/auth.php');
require_once(__DIR__ . '/../functions/redirect.php');
require_once(__DIR__ . '/../functions/sessions.php');

// Project URL
define('BASE_URL', 'http://localhost/it3a');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'barkinpeace_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {

    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch(PDOException $e) {

    die("Connection failed: " . $e->getMessage());

}

?>
