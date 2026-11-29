<?php
$adminPage = 'products'; $adminTitle = 'Manage Products';
require __DIR__ . '/_top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['product_id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete' && $id) {
        $st = db()->prepare('SELECT image FROM products WHERE product_id = ?'); $st->execute([$id]);
        if ($row = $st->fetch()) {
            try {
                db()->prepare('DELETE FROM products WHERE product_id = ?')->execute([$id]);
                delete_image($row['image'], 'products');
                flash('success', 'Product deleted.');
            } catch (PDOException $e) {
                flash('danger', 'This product has orders, so it cannot be deleted. Set it to "Out of stock" instead.');
            }
        }
    } elseif (($_POST['action'] ?? '') === 'availability' && $id) {
        $a = $_POST['availability'] ?? '';
        if (in_array($a, ['available', 'out_of_stock', 'made_to_order'], true)) {
            db()->prepare('UPDATE products SET availability = ? WHERE product_id = ?')->execute([$a, $id]);
            flash('success', 'Availability updated.');
        }
    }
    redirect('admin/products.php');
}

$q = trim((string)($_GET['q'] ?? ''));
$sql = 'SELECT p.*, c.category_name FROM products p JOIN categories c USING(category_id)';
$args = [];
if ($q !== '') { $sql .= ' WHERE p.product_name LIKE ?'; $args[] = '%' . $q . '%'; }
$st = db()->prepare($sql . ' ORDER BY c.category_name, p.product_name');
$st->execute($args);
$rows = $st->fetchAll();
?>
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
  <form class="d-flex gap-2" method="get"><input class="form-control" type="search" name="q" placeholder="Search…" value="<?= e($q) ?>"><button class="btn btn-outline-maroon">Search</button></form>
  <a class="btn btn-maroon" href="<?= url('admin/product-form.php') ?>"><i class="bi bi-plus-lg me-1"></i>Add Product</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
<table class="table table-admin align-middle mb-0">
  <thead><tr><th></th><th>Product</th><th>Category</th><th>Price</th><th>Availability</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $p): ?>
    <tr>
      <td><img class="thumb" src="<?= e(img_url($p['image'], 'products')) ?>" alt=""></td>
      <td><strong><?= e($p['product_name']) ?></strong><?= $p['is_featured'] ? ' <span class="badge bg-warning text-dark">Featured</span>' : '' ?></td>
      <td><?= e($p['category_name']) ?></td>
      <td><?= e(money($p['price'])) ?></td>
      <td>
        <form method="post" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="action" value="availability"><input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>">
          <select name="availability" class="form-select form-select-sm" data-autosubmit>
            <?php foreach (['available', 'out_of_stock', 'made_to_order'] as $a): ?><option value="<?= $a ?>" <?= $p['availability'] === $a ? 'selected' : '' ?>><?= e(availability_label($a)) ?></option><?php endforeach; ?>
          </select></form>
      </td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-maroon" href="<?= url('admin/product-form.php?id=' . (int)$p['product_id']) ?>"><i class="bi bi-pencil"></i> Edit</a>
        <form method="post" class="d-inline" data-confirm="Delete this product permanently?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
      </td>
    </tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">No products found.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>
<?php require __DIR__ . '/_bottom.php'; ?>
