<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');

$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        if (($_POST['action'] ?? '') === 'add') {
            $code = trim($_POST['code'] ?? ''); $name = trim($_POST['name'] ?? ''); $sem = trim($_POST['semester'] ?? '');
            $tid = (int)($_POST['teacher_id'] ?? 0) ?: null;
            if ($code === '' || $name === '' || $sem === '') throw new Exception('Fill all required fields.');
            $st = $conn->prepare("INSERT INTO courses (code, name, semester, teacher_id) VALUES (?,?,?,?)");
            $st->bind_param('sssi', $code, $name, $sem, $tid); $st->execute();
            $msg = 'Course added.';
        } elseif (($_POST['action'] ?? '') === 'delete') {
            $id = (int)$_POST['id'];
            $st = $conn->prepare("DELETE FROM courses WHERE id = ?"); $st->bind_param('i', $id); $st->execute();
            $msg = 'Course deleted.';
        }
    } catch (mysqli_sql_exception $ex) {
        $err = ($ex->getCode() == 1062) ? 'Course code already exists.' : 'Database error.';
    } catch (Exception $ex) { $err = $ex->getMessage(); }
}

$teachers = $conn->query("SELECT id, user_id, full_name FROM users WHERE role='teacher' ORDER BY full_name")->fetch_all(MYSQLI_ASSOC);
$courses = $conn->query("SELECT c.*, u.full_name AS teacher FROM courses c LEFT JOIN users u ON u.id = c.teacher_id ORDER BY c.semester, c.code")->fetch_all(MYSQLI_ASSOC);
$page_title = 'Manage Courses';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>

<form method="POST" class="card">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="row">
    <div><label>Code</label><input name="code" placeholder="CSE-301" required></div>
    <div><label>Course Name</label><input name="name" required></div>
    <div><label>Semester</label><input name="semester" placeholder="3rd" required></div>
    <div><label>Teacher</label>
      <select name="teacher_id"><option value="">-- none --</option>
      <?php foreach ($teachers as $t): ?><option value="<?= (int)$t['id'] ?>"><?= e($t['full_name']) ?> (<?= e($t['user_id']) ?>)</option><?php endforeach; ?>
      </select></div>
    <div><button type="submit">Add Course</button></div>
  </div>
</form>

<table>
<tr><th>Code</th><th>Name</th><th>Semester</th><th>Teacher</th><th></th></tr>
<?php foreach ($courses as $c): ?>
<tr><td><?= e($c['code']) ?></td><td><?= e($c['name']) ?></td><td><?= e($c['semester']) ?></td><td><?= e($c['teacher'] ?? '-') ?></td>
<td><form method="POST" class="inline" onsubmit="return confirm('Delete course and its routines?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="danger">Delete</button></form></td></tr>
<?php endforeach; ?>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
