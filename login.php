<?php
require __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
if (!csrf_valid()) redirect('index.php?error=3');

$user_id  = trim($_POST['user_id'] ?? '');
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

$stmt = $conn->prepare(
    "SELECT id, user_id, full_name, role, semester, password_hash, failed_attempts, locked_until
     FROM users WHERE user_id = ? AND role = ?"
);
$stmt->bind_param('ss', $user_id, $role);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($user && $user['locked_until'] && strtotime($user['locked_until']) > time()) {
    redirect('index.php?error=2');
}

if ($user && password_verify($password, $user['password_hash'])) {
    $u = $conn->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?");
    $u->bind_param('i', $user['id']);
    $u->execute();

    session_regenerate_id(true);
    $_SESSION['uid']       = (int)$user['id'];
    $_SESSION['login_id']  = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role']      = $user['role'];
    $_SESSION['semester']  = $user['semester'];
    redirect('dashboard.php');
}

if ($user) {
    $attempts = $user['failed_attempts'] + 1;
    $lock = null;
    if ($attempts >= 5) { $lock = date('Y-m-d H:i:s', time() + 600); $attempts = 0; }
    $u = $conn->prepare("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?");
    $u->bind_param('isi', $attempts, $lock, $user['id']);
    $u->execute();
}
redirect('index.php?error=1 ');