<?php
require __DIR__ . '/../includes/auth.php';
require_role('teacher');

$date = $_GET['date'] ?? $_POST['class_date'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) $date = date('Y-m-d');
$day = date('D', strtotime($date));

$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $rid = (int)($_POST['routine_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $note = trim($_POST['note'] ?? '');

    // routine ta ei teacher er kina check
    $chk = $conn->prepare("SELECT r.id FROM routines r JOIN courses c ON c.id = r.course_id WHERE r.id = ? AND c.teacher_id = ? AND r.day = ?");
    $chk->bind_param('iis', $rid, $_SESSION['uid'], $day); $chk->execute();
    if (!$chk->get_result()->fetch_assoc()) $err = 'Invalid class.';
    elseif (!in_array($status, ['held','cancelled','postponed'], true)) $err = 'Invalid status.';
    else {
        $st = $conn->prepare("INSERT INTO class_status (routine_id, class_date, status, note, updated_by) VALUES (?,?,?,?,?)
           ON DUPLICATE KEY UPDATE status = VALUES(status), note = VALUES(note), updated_by = VALUES(updated_by)");
        $st->bind_param('isssi', $rid, $date, $status, $note, $_SESSION['uid']); $st->execute();
        $msg = 'Class status updated.';
    }
}

$rows = fetch_routine($conn, 'teacher', $_SESSION['uid'], $day, $date);
$page_title = 'Class Status';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="msg err"><?= e($err) ?></div><?php endif; ?>

<form method="GET" class="row"><div style="max-width:200px"><label>Date</label><input type="date" name="date" value="<?= e($date) ?>"></div><div><button>Show</button></div></form>
<p><strong><?= e($day) ?>, <?= e($date) ?></strong></p>

<?php if (!$rows): ?><p class="muted">No classes on this day.</p><?php endif; ?>
<?php foreach ($rows as $r): ?>
<form method="POST" class="card">
  <?= csrf_field() ?><input type="hidden" name="routine_id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="class_date" value="<?= e($date) ?>">
  <strong><?= e($r['code']) ?> - <?= e($r['course']) ?></strong>
  <span class="muted"><?= e(substr($r['start_time'],0,5)) ?>-<?= e(substr($r['end_time'],0,5)) ?>, Room <?= e($r['room']) ?></span>
  <div class="row">
    <div style="max-width:160px"><label>Status</label>
      <select name="status">
        <?php foreach (['held','cancelled','postponed'] as $s): ?>
        <option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label>Note / Reason</label><input name="note" maxlength="255" value="<?= e($r['note']) ?>"></div>
    <div style="max-width:90px"><button>Save</button></div>
  </div>
</form>
<?php endforeach; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
