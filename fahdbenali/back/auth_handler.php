<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

$action = $_POST['action'] ?? '';

function jsonOut(bool $ok, string $message, array $extra = []): void
{
    echo json_encode(array_merge(['ok' => $ok, 'message' => $message], $extra));
    exit;
}

if ($action === 'register') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        jsonOut(false, 'All fields are required.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonOut(false, 'Invalid e-mail address.');
    }
    if (strlen($password) < 8) {
        jsonOut(false, 'Password must be at least 8 characters.');
    }

    $db = getDB();

    $stmt = $db->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
    $stmt->execute([$email, $username]);
    if ($stmt->fetch()) {
        jsonOut(false, 'Username or e-mail already taken.');
    }

    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    $ins  = $db->prepare(
        'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
    );
    $ins->execute([$username, $email, $hash]);

    $userId = $db->lastInsertId();
    $_SESSION['user_id']   = $userId;
    $_SESSION['username']  = $username;
    $_SESSION['role']      = 'customer';

    jsonOut(true, 'Account created! Welcome, ' . htmlspecialchars($username) . '.', [
        'redirect' => '../index.php'
    ]);
}

if ($action === 'login') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (empty($email) || empty($password)) {
        jsonOut(false, 'E-mail and password are required.');
    }

    $db   = getDB();
    $stmt = $db->prepare('SELECT id, username, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        jsonOut(false, 'Invalid credentials. Please try again.');
    }

    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];

    jsonOut(true, 'Welcome back, ' . htmlspecialchars($user['username']) . '!', [
        'redirect' => '../index.php'
    ]);
}

if ($action === 'logout') {
    session_destroy();
    jsonOut(true, 'Logged out.', ['redirect' => '../auth.php']);
}

jsonOut(false, 'Unknown action.');
