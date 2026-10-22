<?php
require __DIR__ . '/../includes/auth.php';
require_role('student');

$st = $conn->prepare("SELECT c.code, c.name, SUM(a.status='present') AS p, COUNT(a.id) AS t
  FROM attendance a JOIN courses c ON c.id = a.course_id WHERE a.student_id = ? GROUP BY c.id ORDER BY c.code");
$st->bind_param('i', $_SESSION['uid']); $st->execute();
$rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);

$page_title = 'My Attendance';
include __DIR__ . '/../includes/header.php';
?>
<?php if (!$rows): ?><p class="muted">No attendance recorded yet.</p><?php else: ?>
<table>
<tr><th>Course</th><th>Present</th><th>Total Classes</th><th>Percentage</th></tr>
<?php foreach ($rows as $r): $pct = $r['t'] ? round($r['p'] * 100 / $r['t'], 1) : 0; ?>
<tr><td><?= e($r['code']) ?> - <?= e($r['name']) ?></td><td><?= (int)$r['p'] ?></td><td><?= (int)$r['t'] ?></td>
<td><?= $pct ?>%<?= $pct < 75 ? ' <span class="tag cancelled">Low</span>' : '' ?></td></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
