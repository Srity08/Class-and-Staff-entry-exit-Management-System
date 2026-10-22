<?php
require __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['uid'])) redirect('dashboard.php');

$errors = [
  '1' => 'Invalid User ID, password, or role.',
  '2' => 'Too many failed attempts. Try again after 10 minutes.',
  '3' => 'Invalid request. Please try again.',
];
$error = $errors[$_GET['error'] ?? ''] ?? '';
$page_title = 'Login';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Department Management System</title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<header><h1>Smart Department</h1><p style="margin:0">Department Management System</p></header>

<div class="login-box">
  <h2 style="text-align:center">Login</h2>
  <?php if ($error): ?><div class="msg err"><?= e($error) ?></div><?php endif; ?>

  <form action="<?= url('login.php') ?>" method="POST">
    <?= csrf_field() ?>
    <label for="role">Select Your Role</label>
    <select id="role" name="role" required>
      <option value="">-- Select Role --</option>
      <option value="student">Student</option>
      <option value="teacher">Teacher</option>
      <option value="staff">Staff</option>
      <option value="admin">Admin</option>
    </select>

    <label for="user_id">User ID</label>
    <input type="text" id="user_id" name="user_id" placeholder="Enter your ID" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" required>

    <button type="submit" style="width:100%;margin-top:20px">Login</button>
  </form>
</div>
<footer>CSE Department | Smart Department Management System</footer>
</body>
</html>
