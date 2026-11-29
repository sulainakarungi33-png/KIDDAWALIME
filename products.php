<?php
$page = 'products';
$pageTitle = 'Cakes, Bread & Bakery Products';
$pageDesc = 'Browse Kidawalime Bakery products: birthday, wedding and celebration cakes, bread, buns, doughnuts, cupcakes, cookies and biscuits.';
require __DIR__ . '/includes/header.php';

$q   = trim((string)($_GET['q'] ?? ''));
$cat = (int)($_GET['category'] ?? 0);

$sql = 'SELECT p.*, c.category_name FROM products p JOIN categories c ON c.category_id = p.category_id WHERE 1=1';
$args = [];
if ($q !== '') {
    $sql .= ' AND (p.product_name LIKE ? OR p.description LIKE ?)';
    $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $q) . '%';
    array_push($args, $like, $like);
}
if ($cat > 0) { $sql .= ' AND p.category_id = ?'; $args[] = $cat; }
$sql .= ' ORDER BY c.category_id, p.product_name';
$st = db()->prepare($sql);
$st->execute($args);
$products = $st->fetchAll();
$cats = db()->query('SELECT * FROM categories ORDER BY category_id')->fetchAll();
?>
<div class="page-banner"><div class="container"><h1>Our Products</h1></div></div>
<section class="section">
  <div class="container">
    <form class="row g-2 mb-3" method="get">
      <div class="col-md-6"><input type="search" name="q" class="form-control" placeholder="Search products…" value="<?= e($q) ?>" aria-label="Search products"></div>
      <div class="col-md-4">
        <select name="category" class="form-select" aria-label="Filter by category">
          <option value="0">All categories</option>
          <?php foreach ($cats as $c): ?><option value="<?= (int)$c['category_id'] ?>" <?= $cat === (int)$c['category_id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 d-grid"><button class="btn btn-maroon">Search</button></div>
    </form>
    <div class="mb-4 d-flex flex-wrap gap-2">
      <a class="btn btn-sm <?= $cat === 0 ? 'btn-gold' : 'btn-outline-maroon' ?>" href="<?= url('products.php') ?>">All</a>
      <?php foreach ($cats as $c): ?>
        <a class="btn btn-sm <?= $cat === (int)$c['category_id'] ? 'btn-gold' : 'btn-outline-maroon' ?>" href="<?= url('products.php?category=' . (int)$c['category_id']) ?>"><?= e($c['category_name']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php if (!$products): ?>
      <div class="alert alert-warning">No products found. Try a different search or category.</div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($products as $p): ?><div class="col-sm-6 col-lg-4 col-xl-3"><?php include __DIR__ . '/includes/product_card.php'; ?></div><?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
