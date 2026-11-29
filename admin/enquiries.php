<?php
$adminPage = 'enquiries'; $adminTitle = 'Customer Enquiries';
require __DIR__ . '/_top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['enquiry_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        db()->prepare('DELETE FROM enquiries WHERE enquiry_id=?')->execute([$id]); flash('success', 'Enquiry deleted.'); redirect('admin/enquiries.php');
    }
    if (in_array($action, ['new', 'read', 'responded'], true)) {
        db()->prepare('UPDATE enquiries SET status=? WHERE enquiry_id=?')->execute([$action, $id]);
        flash('success', 'Marked as ' . $action . '.');
        redirect('admin/enquiries.php?view=' . $id);
    }
}

$view = (int)($_GET['view'] ?? 0);
if ($view) {
    $st = db()->prepare('SELECT * FROM enquiries WHERE enquiry_id=?'); $st->execute([$view]); $enq = $st->fetch();
    if ($enq && $enq['status'] === 'new') { db()->prepare("UPDATE enquiries SET status='read' WHERE enquiry_id=?")->execute([$view]); $enq['status'] = 'read'; }
}
$filter = $_GET['status'] ?? '';
$sql = 'SELECT * FROM enquiries'; $args = [];
if (in_array($filter, ['new', 'read', 'responded'], true)) { $sql .= ' WHERE status=?'; $args[] = $filter; }
$st = db()->prepare($sql . ' ORDER BY submitted_at DESC'); $st->execute($args); $rows = $st->fetchAll();
$badge = ['new' => 'danger', 'read' => 'secondary', 'responded' => 'success'];
?>
<?php if ($view && !empty($enq)): ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
  <div class="d-flex justify-content-between"><h2 class="h5"><?= e($enq['subject']) ?></h2><span class="badge bg-<?= $badge[$enq['status']] ?>"><?= e($enq['status']) ?></span></div>
  <p class="text-muted small mb-2"><?= e($enq['customer_name']) ?> &middot; <a href="mailto:<?= e($enq['email']) ?>"><?= e($enq['email']) ?></a><?= $enq['phone'] ? ' &middot; ' . e($enq['phone']) : '' ?> &middot; <?= e($enq['submitted_at']) ?></p>
  <p style="white-space:pre-wrap"><?= e($enq['message']) ?></p>
  <form method="post" class="d-flex flex-wrap gap-2"><?= csrf_field() ?><input type="hidden" name="enquiry_id" value="<?= (int)$enq['enquiry_id'] ?>">
    <button class="btn btn-sm btn-outline-secondary" name="action" value="read">Mark as read</button>
    <button class="btn btn-sm btn-success" name="action" value="responded">Mark as responded</button>
    <button class="btn btn-sm btn-outline-danger" name="action" value="delete" onclick="return confirm('Delete this enquiry permanently?')">Delete</button>
    <a class="btn btn-sm btn-outline-maroon ms-auto" href="mailto:<?= e($enq['email']) ?>?subject=<?= rawurlencode('Re: ' . $enq['subject']) ?>">Reply by email</a>
  </form>
</div></div>
<?php endif; ?>

<div class="mb-3 d-flex gap-2">
  <?php foreach (['' => 'All', 'new' => 'New', 'read' => 'Read', 'responded' => 'Responded'] as $k => $l): ?>
    <a class="btn btn-sm <?= $filter === $k ? 'btn-maroon' : 'btn-outline-maroon' ?>" href="?status=<?= $k ?>"><?= $l ?></a>
  <?php endforeach; ?>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-admin table-hover align-middle mb-0">
  <thead><tr><th>Date</th><th>From</th><th>Subject</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr class="<?= $r['status'] === 'new' ? 'fw-semibold' : '' ?>">
      <td class="text-nowrap small"><?= e($r['submitted_at']) ?></td><td><?= e($r['customer_name']) ?></td><td><?= e($r['subject']) ?></td>
      <td><span class="badge bg-<?= $badge[$r['status']] ?>"><?= e($r['status']) ?></span></td>
      <td class="text-end"><a class="btn btn-sm btn-outline-maroon" href="?view=<?= (int)$r['enquiry_id'] ?>">Open</a></td>
    </tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="5" class="text-center text-muted py-4">No enquiries.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<?php require __DIR__ . '/_bottom.php'; ?>
