<?php
require __DIR__ . '/../includes/auth.php';
require_role('staff', 'admin');

$isAdmin = $_SESSION['role'] === 'admin';
$month = $_GET['month'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $month)) $month = date('Y-m');
$from = $month . '-01';
$to = date('Y-m-t', strtotime($from));

$sql = "SELECT l.log_date, l.entry_time, l.exit_time, u.user_id, u.full_name
        FROM staff_logs l JOIN users u ON u.id = l.staff_id
        WHERE l.log_date BETWEEN ? AND ?" . ($isAdmin ? '' : ' AND l.staff_id = ?') . " ORDER BY l.log_date, u.user_id";
$st = $conn->prepare($sql);
if ($isAdmin) $st->bind_param('ss', $from, $to); else $st->bind_param('ssi', $from, $to, $_SESSION['uid']);
$st->execute();
$rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);

function worked($in, $out) {
    if (!$in || !$out) return '-';
    $m = (strtotime($out) - strtotime($in)) / 60;
    return floor($m / 60) . 'h ' . ($m % 60) . 'm';
}

if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="staff_report_' . $month . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Staff ID', 'Name', 'Entry', 'Exit', 'Worked']);
    foreach ($rows as $r) fputcsv($out, [$r['log_date'], $r['user_id'], $r['full_name'], $r['entry_time'], $r['exit_time'], worked($r['entry_time'], $r['exit_time'])]);
    exit;
}

$page_title = $isAdmin ? 'Staff Report (All)' : 'My Monthly Report';
include __DIR__ . '/../includes/header.php';
?>
<form method="GET" class="row">
  <div style="max-width:200px"><label>Month</label><input type="month" name="month" value="<?= e($month) ?>"></div>
  <div><button>Show</button> <button name="export" value="1">Export CSV</button></div>
</form>

<table>
<tr><th>Date</th><?php if ($isAdmin): ?><th>Staff</th><?php endif; ?><th>Entry</th><th>Exit</th><th>Worked</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['log_date']) ?></td><?php if ($isAdmin): ?><td><?= e($r['user_id']) ?> - <?= e($r['full_name']) ?></td><?php endif; ?>
<td><?= e($r['entry_time'] ?? '-') ?></td><td><?= e($r['exit_time'] ?? '-') ?></td><td><?= e(worked($r['entry_time'], $r['exit_time'])) ?></td></tr>
<?php endforeach; ?>
</table>
<?php if (!$rows): ?><p class="muted">No records for this month.</p><?php endif; ?>
<p class="muted">Total days: <?= count($rows) ?></p>
<?php include __DIR__ . '/../includes/footer.php'; ?>
