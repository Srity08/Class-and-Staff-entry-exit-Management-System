<?php
require __DIR__ . '/includes/auth.php';
require_login();

$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = $_POST['old'] ?? ''; $new = $_POST['new'] ?? ''; $new2 = $_POST['new2'] ?? '';
    $st = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
    $st->bind_param('i', $_SESSION['uid']); $st->execute();
    $row = $st->get_result()->fetch_assoc();

    if (!password_verify($old, $row['password_hash'])) $err = 'Current password is wrong.';
    elseif (strlen($new) < 8) $err = 'New password must be at least 8 characters.';
    elseif ($new !== $new2) $err = 'New passwords do not match.';
    else {
        $h = password_hash($new, PASSWORD_DEFAULT);
        $u = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $u->bind_param('si', $h, $_SESSION['uid']); $u->execute();
        $msg = 'Password changed successfully.';
    }
}
$page_title = 'Change Password';
include __DIR__ . '/includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>
<form method="POST" style="max-width:360px">
  <?= csrf_field() ?>
  <label>Current Password</label><input type="password" name="old" required>
  <label>New Password</label><input type="password" name="new" required>
  <label>Confirm New Password</label><input type="password" name="new2" required>
  <button type="submit" style="margin-top:15px">Change Password</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
