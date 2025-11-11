<?php
/**
 * Database Configuration
 */

// Using config file for database credentials
$config = parse_ini_file('/var/www/private/db-config.ini');
try {
    $pdo = new PDO(
        "mysql:host=" . $config['servername'] . ";dbname=" . $config['dbname'] . ";charset=utf8mb4",
        $config['username'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_PERSISTENT => true,  // Add persistent connections HERE
        ]
    );
    echo "<script>console.log('Database connection successful!');</script>";
} catch (PDOException $e) {
    die("<p style='color:red;'>Database connection failed: " . $e->getMessage() . "</p>");
}

// Load database functions
require_once __DIR__ . '/../data/db-functions.php';
?>
