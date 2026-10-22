<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');

$days = ['Sat','Sun','Mon','Tue','Wed','Thu','Fri'];
$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        if (($_POST['action'] ?? '') === 'add') {
            $cid = (int)$_POST['course_id']; $day = $_POST['day'] ?? ''; $s = $_POST['start_time'] ?? ''; $en = $_POST['end_time'] ?? ''; $room = trim($_POST['room'] ?? '');
            if (!$cid || !in_array($day, $days, true) || $s === '' || $en === '' || $room === '') throw new Exception('Fill all fields.');
            if ($en <= $s) throw new Exception('End time must be after start time.');
            $st = $conn->prepare("INSERT INTO routines (course_id, day, start_time, end_time, room) VALUES (?,?,?,?,?)");
            $st->bind_param('issss', $cid, $day, $s, $en, $room); $st->execute();
            $msg = 'Routine added.';
        } elseif (($_POST['action'] ?? '') === 'delete') {
            $id = (int)$_POST['id'];
            $st = $conn->prepare("DELETE FROM routines WHERE id = ?"); $st->bind_param('i', $id); $st->execute();
            $msg = 'Routine deleted.';
        }
    } catch (Exception $ex) { $err = $ex->getMessage(); }
}

$courses = $conn->query("SELECT id, code, name, semester FROM courses ORDER BY semester, code")->fetch_all(MYSQLI_ASSOC);
$rows = $conn->query("SELECT r.*, c.code, c.name, c.semester FROM routines r JOIN courses c ON c.id = r.course_id
  ORDER BY c.semester, FIELD(r.day,'Sat','Sun','Mon','Tue','Wed','Thu','Fri'), r.start_time")->fetch_all(MYSQLI_ASSOC);
$page_title = 'Manage Routines';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>

<form method="POST" class="card">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="row">
    <div><label>Course</label><select name="course_id" required>
      <?php foreach ($courses as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['semester']) ?> | <?= e($c['code']) ?> - <?= e($c['name']) ?></option><?php endforeach; ?></select></div>
    <div><label>Day</label><select name="day"><?php foreach ($days as $d): ?><option><?= $d ?></option><?php endforeach; ?></select></div>
    <div><label>Start</label><input type="time" name="start_time" required></div>
    <div><label>End</label><input type="time" name="end_time" required></div>
    <div><label>Room</label><input name="room" required></div>
    <div><button type="submit">Add</button></div>
  </div>
</form>

<table>
<tr><th>Sem</th><th>Course</th><th>Day</th><th>Time</th><th>Room</th><th></th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['semester']) ?></td><td><?= e($r['code']) ?> - <?= e($r['name']) ?></td><td><?= e($r['day']) ?></td>
<td><?= e(substr($r['start_time'],0,5)) ?>-<?= e(substr($r['end_time'],0,5)) ?></td><td><?= e($r['room']) ?></td>
<td><form method="POST" class="inline" onsubmit="return confirm('Delete?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="danger">Delete</button></form></td></tr>
<?php endforeach; ?>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>
