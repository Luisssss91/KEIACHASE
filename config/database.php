<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'keia_chase_store');

// Create connection
function getDBConnection() {
    $conn = new mysqli('localhost', 'root', '', 'keia_chase_store');
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Close connection
function closeDBConnection($conn) {
    $conn->close();
}
?>