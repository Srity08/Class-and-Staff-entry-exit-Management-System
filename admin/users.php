<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');

$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'add') {
            $uid = trim($_POST['user_id'] ?? ''); $name = trim($_POST['full_name'] ?? '');
            $role = $_POST['role'] ?? ''; $sem = trim($_POST['semester'] ?? ''); $pw = $_POST['password'] ?? '';
            if ($uid === '' || $name === '' || !in_array($role, ['student','teacher','staff','admin'], true)) throw new Exception('Fill all required fields.');
            if (strlen($pw) < 8) throw new Exception('Password must be at least 8 characters.');
            if ($role === 'student' && $sem === '') throw new Exception('Semester is required for students.');
            if ($role !== 'student') $sem = null;
            $h = password_hash($pw, PASSWORD_DEFAULT);
            $st = $conn->prepare("INSERT INTO users (user_id, full_name, role, semester, password_hash) VALUES (?,?,?,?,?)");
            $st->bind_param('sssss', $uid, $name, $role, $sem, $h); $st->execute();
            $msg = 'User added.';
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            if ($id === $_SESSION['uid']) throw new Exception('You cannot delete yourself.');
            $st = $conn->prepare("DELETE FROM users WHERE id = ?"); $st->bind_param('i', $id); $st->execute();
            $msg = 'User deleted.';
        } elseif ($action === 'reset') {
            $id = (int)$_POST['id']; $pw = $_POST['new_password'] ?? '';
            if (strlen($pw) < 8) throw new Exception('Password must be at least 8 characters.');
            $h = password_hash($pw, PASSWORD_DEFAULT);
            $st = $conn->prepare("UPDATE users SET password_hash = ?, failed_attempts = 0, locked_until = NULL WHERE id = ?");
            $st->bind_param('si', $h, $id); $st->execute();
            $msg = 'Password reset.';
        }
    } catch (mysqli_sql_exception $ex) {
        $err = ($ex->getCode() == 1062) ? 'This User ID already exists.' : 'Database error.';
    } catch (Exception $ex) { $err = $ex->getMessage(); }
}

$filter = $_GET['role'] ?? '';
if (in_array($filter, ['student','teacher','staff','admin'], true)) {
    $st = $conn->prepare("SELECT * FROM users WHERE role = ? ORDER BY user_id"); $st->bind_param('s', $filter); $st->execute();
    $users = $st->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $users = $conn->query("SELECT * FROM users ORDER BY role, user_id")->fetch_all(MYSQLI_ASSOC);
}
$page_title = 'Manage Users';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>

<form method="POST" class="card">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="row">
    <div><label>User ID</label><input name="user_id" required></div>
    <div><label>Full Name</label><input name="full_name" required></div>
    <div><label>Role</label>
      <select name="role"><option>student</option><option>teacher</option><option>staff</option><option>admin</option></select></div>
    <div><label>Semester (student)</label><input name="semester" placeholder="3rd"></div>
    <div><label>Password</label><input name="password" type="password" required></div>
    <div><button type="submit">Add User</button></div>
  </div>
</form>

<p>Filter:
  <a href="?">All</a> | <a href="?role=student">Students</a> | <a href="?role=teacher">Teachers</a> |
  <a href="?role=staff">Staff</a> | <a href="?role=admin">Admins</a></p>

<table>
<tr><th>ID</th><th>Name</th><th>Role</th><th>Sem</th><th>Reset Password</th><th></th></tr>
<?php foreach ($users as $u): ?>
<tr>
  <td><?= e($u['user_id']) ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['semester']) ?></td>
  <td>
    <form method="POST" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="reset"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
      <input type="password" name="new_password" placeholder="new password" required style="width:130px"> <button>Reset</button></form>
  </td>
  <td>
    <?php if ($u['id'] != $_SESSION['uid']): ?>
    <form method="POST" class="inline" onsubmit="return confirm('Delete this user?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="danger">Delete</button></form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
