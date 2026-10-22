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
