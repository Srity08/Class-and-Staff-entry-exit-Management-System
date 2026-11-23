<?php
require __DIR__ . '/../includes/auth.php';
require_role('admin');

$days = ['Sat','Sun','Mon','Tue','Wed','Thu','Fri'];
$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        if (($_POST['action'] ?? '') === 'add') {
            $cname = trim($_POST['course_name'] ?? ''); $day = $_POST['day'] ?? ''; $s = $_POST['start_time'] ?? ''; $en = $_POST['end_time'] ?? ''; $room = trim($_POST['room'] ?? '');
            $ncode = trim($_POST['new_code'] ?? ''); $nsem = trim($_POST['new_semester'] ?? '');
            if ($cname === '' || !in_array($day, $days, true) || $s === '' || $en === '' || $room === '') throw new Exception('Fill all fields.');
            if ($en <= $s) throw new Exception('End time must be after start time.');

            // আগে থেকে কোর্স আছে কিনা (নাম বা কোড দিয়ে)
            $cs = $conn->prepare("SELECT id FROM courses WHERE name = ? OR code = ?");
            $cs->bind_param('ss', $cname, $cname); $cs->execute();
            $found = $cs->get_result()->fetch_all(MYSQLI_ASSOC);
            $cs->close();

            if (count($found) > 1) {
                throw new Exception('There are multiple courses with this name. Please provide the course code');
            } elseif (count($found) === 1) {
                $cid = (int)$found[0]['id'];
            } else {
                // কোর্স নেই, নতুন তৈরি হবে
                if ($ncode === '' || $nsem === '') throw new Exception('For a new course, both the Course Code and Semester must be provided.।');
                $ci = $conn->prepare("INSERT INTO courses (code, name, semester) VALUES (?,?,?)");
                $ci->bind_param('sss', $ncode, $cname, $nsem); $ci->execute();
                $cid = (int)$conn->insert_id;
                $ci->close();
            }

            $st = $conn->prepare("INSERT INTO routines (course_id, day, start_time, end_time, room) VALUES (?,?,?,?,?)");
            $st->bind_param('issss', $cid, $day, $s, $en, $room); $st->execute();
            $msg = count($found) === 1 ? 'Routine added.' : 'Both the new course and the routine have been added.';
        } elseif (($_POST['action'] ?? '') === 'delete') {
            $id = (int)$_POST['id'];
            $st = $conn->prepare("DELETE FROM routines WHERE id = ?"); $st->bind_param('i', $id); $st->execute();
            $msg = 'Routine deleted.';
        }
    } catch (mysqli_sql_exception $ex) {
        $err = ($ex->getCode() == 1062) ? 'Already Exist' : 'Database error.';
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
    <div><label>Course name</label>
      <input type="text" name="course_name" list="course_list" placeholder="Enter the name " autocomplete="off" required>
      <datalist id="course_list">
        <?php foreach ($courses as $c): ?>
          <option value="<?= e($c['name']) ?>"><?= e($c['semester']) ?> | <?= e($c['code']) ?></option>
        <?php endforeach; ?>
      </datalist></div>
    <div><label>Course Code </label><input name="new_code" placeholder="CSE-301"></div>
    <div><label>Semester </label><input name="new_semester" placeholder="3rd"></div>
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