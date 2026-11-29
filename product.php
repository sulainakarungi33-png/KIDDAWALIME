<?php
require_once __DIR__ . '/includes/functions.php';
$st = db()->prepare('SELECT p.*, c.category_name FROM products p JOIN categories c ON c.category_id = p.category_id WHERE p.product_id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) { http_response_code(404); }
$page = 'products';
$pageTitle = $p ? $p['product_name'] : 'Product not found';
$pageDesc = $p ? mb_strimwidth($p['product_name'] . ' - ' . $p['description'], 0, 155, '…') : 'Product not found.';
if ($p) { $canonical = site_origin() . product_url($p); if ($p['image']) $ogImage = site_origin() . img_url($p['image'], 'products'); }
require __DIR__ . '/includes/header.php';
?>
<div class="page-banner"><div class="container"><h1><?= $p ? e($p['product_name']) : 'Product not found' ?></h1></div></div>
<section class="section">
  <div class="container">
  <?php if (!$p): ?>
    <div class="alert alert-warning">That product could not be found.</div>
    <a class="btn btn-maroon" href="<?= url('products.php') ?>">Back to products</a>
  <?php else: ?>
    <div class="row g-4">
      <div class="col-md-6"><img class="welcome-img" style="max-height:480px" src="<?= e(img_url($p['image'], 'products')) ?>" alt="<?= e($p['product_name']) ?>"></div>
      <div class="col-md-6">
        <p class="text-green fw-semibold mb-1"><?= e($p['category_name']) ?></p>
        <h2><?= e($p['product_name']) ?></h2>
        <p class="price fs-3"><?= e(money($p['price'])) ?></p>
        <p><strong>Availability:</strong> <?= e(availability_label($p['availability'])) ?></p>
        <p class="lead"><?= nl2br(e($p['description'])) ?></p>
        <?php if ($p['availability'] !== 'out_of_stock'): ?><a class="btn btn-gold btn-lg rounded-pill px-4" href="<?= url('order.php?product=' . (int)$p['product_id']) ?>">Order Now</a><?php endif; ?>
        <a class="btn btn-outline-maroon btn-lg rounded-pill px-4" href="<?= url('contact.php?subject=' . rawurlencode('Enquiry: ' . $p['product_name'])) ?>">Enquire</a>
        <a class="btn btn-outline-maroon btn-lg rounded-pill px-4" href="<?= url('products.php') ?>">Back to products</a>
      </div>
    </div>
  <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
