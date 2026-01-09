<?php
/**
 * Database Configuration
 * 
 * This file contains database connection parameters
 * Modify these values according to your environment
 */

// Database credentials
define('DB_HOST', 'mysql-liza.alwaysdata.net');          // Database host
define('DB_NAME', 'liza_touak');          // Database name
define('DB_USER', 'liza');                // Database username
define('DB_PASS', 'BugTracker2025');      // Database password
define('DB_CHARSET', 'utf8mb4');          // Character set

/**
 * Get database connection
 * 
 * @return PDO Database connection object
 * @throws PDOException If connection fails
 */
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
        
    } catch (PDOException $e) {
        // Log error and show user-friendly message
        error_log("Database connection error: " . $e->getMessage());
        die("Database connection failed. Please contact administrator.");
    }
}
?>
