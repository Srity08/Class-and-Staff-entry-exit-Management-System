<?php
require __DIR__ . '/../includes/auth.php';
require_role('staff');

$today = date('Y-m-d'); $now = date('H:i:s'); $msg = ''; $err = '';
$get = function() use ($conn, $today) {
    $st = $conn->prepare("SELECT entry_time, exit_time FROM staff_logs WHERE staff_id = ? AND log_date = ?");
    $st->bind_param('is', $_SESSION['uid'], $today); $st->execute();
    return $st->get_result()->fetch_assoc();
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $log = $get();
    if (($_POST['action'] ?? '') === 'entry') {
        if ($log) $err = 'Entry already recorded today.';
        else {
            $st = $conn->prepare("INSERT INTO staff_logs (staff_id, log_date, entry_time) VALUES (?,?,?)");
            $st->bind_param('iss', $_SESSION['uid'], $today, $now); $st->execute(); $msg = 'Entry recorded.';
        }
    } elseif (($_POST['action'] ?? '') === 'exit') {
        if (!$log) $err = 'Record entry first.';
        elseif ($log['exit_time']) $err = 'Exit already recorded today.';
        else {
            $st = $conn->prepare("UPDATE staff_logs SET exit_time = ? WHERE staff_id = ? AND log_date = ?");
            $st->bind_param('sis', $now, $_SESSION['uid'], $today); $st->execute(); $msg = 'Exit recorded.';
        }
    }
}
$log = $get();
$page_title = 'Entry / Exit';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>

<div class="card">
  <strong>Today: <?= e($today) ?></strong><br>
  Entry: <?= e($log['entry_time'] ?? 'Not recorded') ?><br>
  Exit: <?= e($log['exit_time'] ?? 'Not recorded') ?>
</div>
<form method="POST" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="entry"><button <?= $log ? 'disabled' : '' ?>>Record Entry</button></form>
<form method="POST" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="exit"><button <?= (!$log || $log['exit_time']) ? 'disabled' : '' ?>>Record Exit</button></form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
