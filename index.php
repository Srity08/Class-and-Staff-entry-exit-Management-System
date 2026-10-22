<<<<<<< HEAD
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
=======

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Department Management System</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #243047;
        }

        header {
            background: #173b68;
            color: white;
            text-align: center;
            padding: 25px 15px;
        }

        header h1 {
            margin: 0 0 10px;
            font-size: 27px;
        }

        header p {
            margin: 0;
        }

        .container {
            max-width: 420px;
            margin: 45px auto;
            padding: 28px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px #00000012;
        }

        h2 {
            text-align: center;
            margin-top: 0;
        }

        label {
            display: block;
            margin: 16px 0 7px;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            font-size: 15px;
        }

        input, select {
            border: 1px solid #ccd3df;
            background: white;
        }

        button {
            margin-top: 22px;
            border: none;
            background: #1764aa;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #104b83;
        }

        footer {
            text-align: center;
            color: #667085;
            padding: 15px;
        }
    </style>
</head>
<body>

<header>
    <h1>Smart Department</h1>
    <p>Department Management System</p>
</header>

<div class="container">
    <h2>Login</h2>

    <form action="login.php" method="POST">
        <label for="role">Select Your Role</label>
        <select id="role" name="role" required>
            <option value="">-- Select Role --</option>
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="staff">Staff</option>
        </select>

        <label for="user_id">User ID</label>
        <input
            type="text"
            id="user_id"
            name="user_id"
            placeholder="Enter your ID"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">Login</button>
    </form>
</div>

<footer>
    CSE Department | Smart Department Management System
</footer>

</body>
</html>
>>>>>>> 642846400ae202611d93c518e3934fd2b0b7d28e
