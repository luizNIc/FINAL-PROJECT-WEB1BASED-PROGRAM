<?php
// api/auth/index.php
require_once '../../config/session.php';
require_once '../../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// ── POST /api/auth/?action=register ──────────────────────────
if ($method === 'POST' && $action === 'register') {
    $body = getBody();
    $reg_number = trim($body['reg_number'] ?? '');
    $full_name  = trim($body['full_name']  ?? '');
    $email      = trim($body['email']      ?? '');
    $password   =      $body['password']   ?? '';

    if (!$reg_number || !$full_name || !$email || !$password)
        respond(['message' => 'All fields are required.'], 400);
    if (strlen($password) < 6)
        respond(['message' => 'Password must be at least 6 characters.'], 400);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        respond(['message' => 'Invalid email address.'], 400);

    $db = getDB();

    $stmt = $db->prepare('SELECT id FROM users WHERE email=? OR reg_number=?');
    $stmt->bind_param('ss', $email, $reg_number);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0)
        respond(['message' => 'Email or registration number already exists.'], 400);

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $db->prepare('INSERT INTO users (reg_number, full_name, email, password, role) VALUES (?,?,?,?,"student")');
    $stmt->bind_param('ssss', $reg_number, $full_name, $email, $hash);

    if ($stmt->execute())
        respond(['message' => 'Registration successful! You can now log in.'], 201);
    else
        respond(['message' => 'Registration failed. Try again.'], 500);
}

// ── POST /api/auth/?action=login ─────────────────────────────
if ($method === 'POST' && $action === 'login') {
    $body     = getBody();
    $email    = trim($body['email']    ?? '');
    $password =      $body['password'] ?? '';

    if (!$email || !$password)
        respond(['message' => 'Email and password are required.'], 400);

    $db   = getDB();
    $stmt = $db->prepare('SELECT * FROM users WHERE email=?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || !password_verify($password, $user['password']))
        respond(['message' => 'Invalid email or password.'], 401);

    $_SESSION['user'] = [
        'id'         => $user['id'],
        'reg_number' => $user['reg_number'],
        'full_name'  => $user['full_name'],
        'email'      => $user['email'],
        'role'       => $user['role'],
    ];

    respond(['message' => 'Login successful.', 'user' => $_SESSION['user']]);
}

// ── POST /api/auth/?action=logout ────────────────────────────
if ($method === 'POST' && $action === 'logout') {
    session_destroy();
    respond(['message' => 'Logged out successfully.']);
}

// ── GET /api/auth/?action=me ─────────────────────────────────
if ($method === 'GET' && $action === 'me') {
    $user = requireAuth();
    respond(['user' => $user]);
}

respond(['message' => 'Invalid request.'], 400);
?>
