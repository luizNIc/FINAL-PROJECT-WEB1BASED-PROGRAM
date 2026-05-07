<?php
// config/session.php — Session & Auth helpers

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

function requireAuth() {
    if (empty($_SESSION['user'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Unauthorized. Please log in.']);
        exit();
    }
    return $_SESSION['user'];
}

function requireAdmin() {
    $user = requireAuth();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['message' => 'Forbidden. Admins only.']);
        exit();
    }
    return $user;
}

function getBody() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit();
}
?>
