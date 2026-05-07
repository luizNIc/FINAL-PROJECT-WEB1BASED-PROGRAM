<?php
// config/db.php — Database Connection
// WAMP default settings (no password)

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Leave blank for WAMP default
define('DB_NAME', 'library_db');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode(['message' => 'Database connection failed: ' . $conn->connect_error]);
        exit();
    }
    $conn->set_charset('utf8');
    return $conn;
}
?>
