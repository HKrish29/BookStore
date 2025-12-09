<?php
/**
 * Database Configuration File
 * Secure PDO connection for BookStore
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'bookstore_db');  // Your database name
define('DB_USER', 'root');          // XAMPP default
define('DB_PASS', '');              // XAMPP default (empty)
define('DB_CHARSET', 'utf8mb4');

// Create PDO connection
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}

// Set timezone
date_default_timezone_set('Asia/Kolkata');
?>