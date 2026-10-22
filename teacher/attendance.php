<?php
require __DIR__ . '/../includes/auth.php';
require_role('teacher');

$date = $_GET['date'] ?? $_POST['class_date'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) $date = date('Y-m-d');
$course_id = (int)($_GET['course_id'] ?? $_POST['course_id'] ?? 0);

$ct = $conn->prepare("SELECT id, code, name, semester FROM courses WHERE teacher_id = ? ORDER BY code");
$ct->bind_param('i', $_SESSION['uid']); $ct->execute();
$courses = $ct->get_result()->fetch_all(MYSQLI_ASSOC);

$course = null;
foreach ($courses as $c) if ($c['id'] == $course_id) $course = $c;

$students = []; $existing = []; $msg = '';
if ($course) {
    $s = $conn->prepare("SELECT id, user_id, full_name FROM users WHERE role='student' AND semester = ? ORDER BY user_id");
    $s->bind_param('s', $course['semester']); $s->execute();
    $students = $s->get_result()->fetch_all(MYSQLI_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $up = $conn->prepare("INSERT INTO attendance (course_id, student_id, class_date, status) VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)");
        foreach ($students as $stu) {
            $val = $_POST['status'][$stu['id']] ?? 'absent';
            if (!in_array($val, ['present','absent'], true)) $val = 'absent';
            $up->bind_param('iiss', $course_id, $stu['id'], $date, $val); $up->execute();
        }
        $msg = 'Attendance saved.';
    }
    $e = $conn->prepare("SELECT student_id, status FROM attendance WHERE course_id = ? AND class_date = ?");
    $e->bind_param('is', $course_id, $date); $e->execute();
    foreach ($e->get_result() as $row) $existing[$row['student_id']] = $row['status'];
}

$page_title = 'Take Attendance';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
<form method="GET" class="row">
  <div><label>Course</label><select name="course_id" required>
    <option value="">-- select --</option>
    <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $c['id'] == $course_id ? 'selected' : '' ?>><?= e($c['code']) ?> - <?= e($c['name']) ?> (<?= e($c['semester']) ?>)</option><?php endforeach; ?>
  </select></div>
  <div><label>Date</label><input type="date" name="date" value="<?= e($date) ?>"></div>
  <div><button>Load</button></div>
</form>

<?php if ($course): ?>
<form method="POST">
  <?= csrf_field() ?><input type="hidden" name="course_id" value="<?= (int)$course_id ?>"><input type="hidden" name="class_date" value="<?= e($date) ?>">
  <table>
    <tr><th>ID</th><th>Name</th><th>Present</th><th>Absent</th></tr>
    <?php foreach ($students as $stu): $cur = $existing[$stu['id']] ?? 'present'; ?>
    <tr><td><?= e($stu['user_id']) ?></td><td><?= e($stu['full_name']) ?></td>
      <td><input type="radio" name="status[<?= (int)$stu['id'] ?>]" value="present" <?= $cur === 'present' ? 'checked' : '' ?> style="width:auto"></td>
      <td><input type="radio" name="status[<?= (int)$stu['id'] ?>]" value="absent" <?= $cur === 'absent' ? 'checked' : '' ?> style="width:auto"></td></tr>
    <?php endforeach; ?>
  </table>
  <?php if (!$students): ?><p class="muted">No students in this semester.</p><?php else: ?>
  <button type="submit" style="margin-top:15px">Save Attendance</button><?php endif; ?>
</form>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
