<?php
$adminPage = 'dashboard'; $adminTitle = 'Dashboard Overview';
require __DIR__ . '/_top.php';

$count = fn(string $t) => (int)db()->query("SELECT COUNT(*) FROM $t")->fetchColumn();
$stats = [
    ['Total products', $count('products'), 'bi-cake2'],
    ['Product categories', $count('categories'), 'bi-tags'],
    ['Total enquiries', $count('enquiries'), 'bi-envelope'],
    ['Staff accounts', $count('users'), 'bi-people'],
    ['Orders', $count('orders'), 'bi-bag-check'],
    ['Blog articles', $count('articles'), 'bi-newspaper'],
];
$newEnq = (int)db()->query("SELECT COUNT(*) FROM enquiries WHERE status='new'")->fetchColumn();
$recentEnq = db()->query('SELECT * FROM enquiries ORDER BY submitted_at DESC LIMIT 5')->fetchAll();
$recentProd = db()->query('SELECT p.*, c.category_name FROM products p JOIN categories c USING(category_id) ORDER BY p.created_at DESC, p.product_id DESC LIMIT 5')->fetchAll();
?>
<p class="text-muted">Welcome, <?= e($user['full_name']) ?>.<?php if ($newEnq): ?> You have <strong><?= $newEnq ?></strong> new enquir<?= $newEnq === 1 ? 'y' : 'ies' ?>.<?php endif; ?></p>
<div class="row g-3 mb-4">
  <?php foreach ($stats as [$label, $n, $icon]): ?>
    <div class="col-sm-6 col-xl-2"><div class="card stat-card"><div class="card-body d-flex justify-content-between align-items-center">
      <div><div class="text-muted small"><?= e($label) ?></div><div class="num"><?= $n ?></div></div><i class="bi <?= $icon ?> fs-1 text-green"></i>
    </div></div></div>
  <?php endforeach; ?>
</div>
<div class="row g-4">
  <div class="col-xl-6"><div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold text-maroon">Recent enquiries</div>
    <div class="list-group list-group-flush">
      <?php foreach ($recentEnq as $r): ?>
        <a class="list-group-item list-group-item-action" href="<?= url('admin/enquiries.php?view=' . (int)$r['enquiry_id']) ?>">
          <div class="d-flex justify-content-between"><strong><?= e($r['subject']) ?></strong><span class="badge bg-<?= $r['status'] === 'new' ? 'danger' : ($r['status'] === 'read' ? 'secondary' : 'success') ?>"><?= e($r['status']) ?></span></div>
          <small class="text-muted"><?= e($r['customer_name']) ?> &middot; <?= e($r['submitted_at']) ?></small>
        </a>
      <?php endforeach; if (!$recentEnq): ?><div class="list-group-item text-muted">No enquiries yet.</div><?php endif; ?>
    </div></div></div>
  <div class="col-xl-6"><div class="card border-0 shadow-sm"><div class="card-header bg-white fw-semibold text-maroon">Recently added products</div>
    <div class="list-group list-group-flush">
      <?php foreach ($recentProd as $p): ?>
        <a class="list-group-item list-group-item-action d-flex align-items-center gap-3" href="<?= url('admin/product-form.php?id=' . (int)$p['product_id']) ?>">
          <img class="thumb" src="<?= e(img_url($p['image'], 'products')) ?>" alt="">
          <div class="flex-grow-1"><strong><?= e($p['product_name']) ?></strong><br><small class="text-muted"><?= e($p['category_name']) ?></small></div>
          <span class="price"><?= e(money($p['price'])) ?></span>
        </a>
      <?php endforeach; ?>
    </div></div></div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
