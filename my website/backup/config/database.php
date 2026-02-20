<?php
/**
 * Database Configuration
 * 
 * Establishes a MySQLi connection to the event_booking database.
 * Uses XAMPP default settings. Update credentials if needed.
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Default XAMPP user
define('DB_PASS', '');              // Default XAMPP password (empty)
define('DB_NAME', 'event_booking');

// Site configuration
define('SITE_NAME', 'EventHub');
define('SITE_URL', 'http://localhost/my%20website');

// Establish database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die('<div style="text-align:center;padding:50px;font-family:sans-serif;">
        <h2>Database Connection Error</h2>
        <p>Please ensure MySQL is running in XAMPP and the <code>event_booking</code> database exists.</p>
        <p>Import <code>database.sql</code> via phpMyAdmin to create the database.</p>
    </div>');
}

// Set charset to utf8mb4 for full Unicode support
$conn->set_charset('utf8mb4');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
