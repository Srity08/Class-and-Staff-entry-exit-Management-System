<<<<<<< HEAD
<?php
require __DIR__ . '/includes/auth.php';
require_login();

$role = $_SESSION['role'];
$uid  = $_SESSION['uid'];
$page_title = 'Welcome, ' . $_SESSION['full_name'];
include __DIR__ . '/includes/header.php';
?>
<div class="card"><strong>Role:</strong> <?= e(ucfirst($role)) ?>
<?php if ($role === 'student'): ?> | <strong>Semester:</strong> <?= e($_SESSION['semester']) ?><?php endif; ?>
 | <strong>Today:</strong> <?= date('D, d M Y') ?></div>

<?php if ($role === 'student'): ?>
  <h3>Today's Classes</h3>
  <?php routine_table(fetch_routine($conn, 'semester', $_SESSION['semester'], date('D')), true); ?>

<?php elseif ($role === 'teacher'): ?>
  <h3>Today's Classes</h3>
  <?php routine_table(fetch_routine($conn, 'teacher', $uid, date('D')), false); ?>

<?php elseif ($role === 'staff'):
  $st = $conn->prepare("SELECT entry_time, exit_time FROM staff_logs WHERE staff_id = ? AND log_date = ?");
  $d = date('Y-m-d'); $st->bind_param('is', $uid, $d); $st->execute();
  $log = $st->get_result()->fetch_assoc(); ?>
  <h3>Today</h3>
  <p>Entry: <?= e($log['entry_time'] ?? 'Not recorded') ?> | Exit: <?= e($log['exit_time'] ?? 'Not recorded') ?></p>
  <a class="btn" href="<?= url('staff/entry_exit.php') ?>">Go to Entry / Exit</a>

<?php elseif ($role === 'admin'):
  $c = $conn->query("SELECT
     (SELECT COUNT(*) FROM users WHERE role='student') s,
     (SELECT COUNT(*) FROM users WHERE role='teacher') t,
     (SELECT COUNT(*) FROM users WHERE role='staff') f,
     (SELECT COUNT(*) FROM courses) c")->fetch_assoc(); ?>
  <div class="card">Students: <?= $c['s'] ?> | Teachers: <?= $c['t'] ?> | Staff: <?= $c['f'] ?> | Courses: <?= $c['c'] ?></div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
=======

<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$name = htmlspecialchars($_SESSION["full_name"]);
$role = htmlspecialchars($_SESSION["role"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Department</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #243047;
        }

        header {
            background: #173b68;
            color: white;
            padding: 25px;
            text-align: center;
        }

        main {
            max-width: 650px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px #00000012;
        }

        .card {
            background: #f3f6fb;
            padding: 18px;
            margin-top: 15px;
            border-radius: 8px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            color: #1764aa;
        }
    </style>
</head>
<body>

<header>
    <h1>Smart Department</h1>
    <p>Dashboard</p>
</header>

<main>
    <h2>Welcome, <?php echo $name; ?>!</h2>

    <div class="card">
        <strong>Your Role:</strong>
        <?php echo ucfirst($role); ?>
    </div>

    <?php if ($role === "student"): ?>
        <div class="card">
            <h3>Student Dashboard</h3>
            <p>Your class routine and class status will appear here.</p>
        </div>

    <?php elseif ($role === "teacher"): ?>
        <div class="card">
            <h3>Teacher Dashboard</h3>
            <p>Your class routine and class status controls will appear here.</p>
        </div>

    <?php elseif ($role === "staff"): ?>
        <div class="card">
            <h3>Staff Dashboard</h3>
            <p>Entry, exit and report features will appear here.</p>
        </div>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</main>

</body>
</html>
>>>>>>> 642846400ae202611d93c518e3934fd2b0b7d28e
