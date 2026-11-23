<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');

$days = ['Sat','Sun','Mon','Tue','Wed','Thu','Fri'];

// "9", "9:30", "9:30 AM", "2 PM", "2:15pm" সব চলবে, database এর জন্য 24 ঘণ্টার format এ বদলে দেয়
function fix_time($t) {
    $t = strtoupper(trim($t));
    if ($t === '') return '00:00';
    if (preg_match('/^(\d{1,2})(?::(\d{1,2}))?\s*(AM|PM)?$/', $t, $m)) {
        $h  = (int)$m[1];
        $mi = isset($m[2]) && $m[2] !== '' ? (int)$m[2] : 0;
        $ap = $m[3] ?? '';
        if ($ap === 'PM' && $h < 12) $h += 12;
        if ($ap === 'AM' && $h == 12) $h = 0;
        return sprintf('%02d:%02d', $h, $mi);
    }
    return $t;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['action'] ?? '') === 'add') {
        $cname = trim($_POST['course_name'] ?? '');
        $code  = trim($_POST['new_code'] ?? '');
        $sem   = trim($_POST['new_semester'] ?? '');
        $day   = $_POST['day'] ?? 'Sat';
        $s     = fix_time($_POST['start_time'] ?? '');
        $en    = fix_time($_POST['end_time'] ?? '');
        $room  = trim($_POST['room'] ?? '');
        if ($code === '') $code = $cname;   // কোড না দিলে নামই কোড হবে

        // এই কোডের কোর্স আগে থেকে থাকলে সেটাই ব্যবহার হবে, না থাকলে নতুন তৈরি হবে
        $cs = $conn->prepare("SELECT id FROM courses WHERE code = ? LIMIT 1");
        $cs->bind_param('s', $code); $cs->execute();
        $old = $cs->get_result()->fetch_assoc();
        $cs->close();

        if ($old) {
            $cid = (int)$old['id'];
        } else {
            $ci = $conn->prepare("INSERT INTO courses (code, name, semester) VALUES (?,?,?)");
            $ci->bind_param('sss', $code, $cname, $sem); $ci->execute();
            $cid = (int)$conn->insert_id;
            $ci->close();
        }

        $st = $conn->prepare("INSERT INTO routines (course_id, day, start_time, end_time, room) VALUES (?,?,?,?,?)");
        $st->bind_param('issss', $cid, $day, $s, $en, $room); $st->execute();
        $msg = 'Routine added.';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $st = $conn->prepare("DELETE FROM routines WHERE id = ?"); $st->bind_param('i', $id); $st->execute();
        $msg = 'Routine deleted.';
    }
}

$rows = $conn->query("SELECT r.*, c.code, c.name, c.semester FROM routines r JOIN courses c ON c.id = r.course_id
  ORDER BY c.semester, FIELD(r.day,'Sat','Sun','Mon','Tue','Wed','Thu','Fri'), r.start_time")->fetch_all(MYSQLI_ASSOC);
$page_title = 'Manage Routines';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>

<form method="POST" class="card">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="row">
    <div><label>Course Name</label><input name="course__name"></div>
    <div><label>Course Code</label><input name="new_code" placeholder="CSE-301"></div>
    <div><label>Semester</label><input name="new_semester" placeholder="3rd"></div>
    <div><label>Day</label><select name="day"><?php foreach ($days as $d): ?><option><?= $d ?></option><?php endforeach; ?></select></div>
    <div><label>Start (For example 9:30 AM)</label><input name="start_time" placeholder="9:30 AM" style="width:100px"></div>
    <div><label>End (For example 10:30 AM)</label><input name="end_time" placeholder="10:30 AM" style="width:100px"></div>
    <div><label>Room</label><input name="room"></div>
    <div><button type="submit">Add</button></div>
  </div>
</form> 

<table>
<tr><th>Sem</th><th>Course</th><th>Day</th><th>Time</th><th>Room</th><th></th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['semester']) ?></td><td><?= e($r['code']) ?> - <?= e($r['name']) ?></td><td><?= e($r['day']) ?></td>
<td><?= e(date('g:i A', strtotime($r['start_time']))) ?> - <?= e(date('g:i A', strtotime($r['end_time']))) ?></td><td><?= e($r['room']) ?></td>
<td><form method="POST" class="inline" onsubmit="return confirm('Delete?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="danger">Delete</button></form></td></tr>
<?php endforeach; ?>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>