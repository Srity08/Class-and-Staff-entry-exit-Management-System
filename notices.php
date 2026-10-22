<?php
require __DIR__ . '/includes/auth.php';
require_login();
$canPost = in_array($_SESSION['role'], ['teacher', 'admin'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canPost) {
    csrf_check();
    if (($_POST['action'] ?? '') === 'add') {
        $t = trim($_POST['title'] ?? ''); $b = trim($_POST['body'] ?? '');
        if ($t !== '' && $b !== '') {
            $st = $conn->prepare("INSERT INTO notices (title, body, posted_by) VALUES (?, ?, ?)");
            $st->bind_param('ssi', $t, $b, $_SESSION['uid']); $st->execute();
        }
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($_SESSION['role'] === 'admin') {
            $st = $conn->prepare("DELETE FROM notices WHERE id = ?"); $st->bind_param('i', $id);
        } else {
            $st = $conn->prepare("DELETE FROM notices WHERE id = ? AND posted_by = ?"); $st->bind_param('ii', $id, $_SESSION['uid']);
        }
        $st->execute();
    }
    redirect('notices.php');
}

$rows = $conn->query("SELECT n.*, u.full_name FROM notices n JOIN users u ON u.id = n.posted_by ORDER BY n.created_at DESC LIMIT 50")->fetch_all(MYSQLI_ASSOC);
$page_title = 'Notices';
include __DIR__ . '/includes/header.php';
?>
<?php if ($canPost): ?>
<form method="POST" class="card">
  <?= csrf_field() ?><input type="hidden" name="action" value="add">
  <label>Title</label><input name="title" maxlength="150" required>
  <label>Notice</label><textarea name="body" rows="3" required></textarea>
  <button type="submit" style="margin-top:12px">Post Notice</button>
</form>
<?php endif; ?>

<?php foreach ($rows as $n): ?>
<div class="card">
  <strong><?= e($n['title']) ?></strong>
  <div class="muted"><?= e($n['full_name']) ?> | <?= e($n['created_at']) ?></div>
  <p><?= nl2br(e($n['body'])) ?></p>
  <?php if ($canPost && ($_SESSION['role'] === 'admin' || $n['posted_by'] == $_SESSION['uid'])): ?>
  <form method="POST" class="inline" onsubmit="return confirm('Delete this notice?')">
    <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
    <button class="danger">Delete</button>
  </form>
  <?php endif; ?>
</div>
<?php endforeach; if (!$rows) echo '<p class="muted">No notices yet.</p>'; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
