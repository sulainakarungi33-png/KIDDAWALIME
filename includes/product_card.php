<?php
// Expects $p (product row joined with category_name)
$badge = ['available' => 'badge-avail', 'out_of_stock' => 'badge-out', 'made_to_order' => 'badge-order'][$p['availability']] ?? 'badge-avail';
?>
<div class="card product-card">
  <img src="<?= e(img_url($p['image'], 'products')) ?>" alt="<?= e($p['product_name']) ?>" loading="lazy">
  <div class="card-body d-flex flex-column">
    <div class="d-flex justify-content-between align-items-start mb-1">
      <small class="text-green fw-semibold"><?= e($p['category_name']) ?></small>
      <span class="badge <?= $badge ?>"><?= e(availability_label($p['availability'])) ?></span>
    </div>
    <h5 class="card-title"><?= e($p['product_name']) ?></h5>
    <p class="card-text text-muted small flex-grow-1"><?= e(mb_strimwidth($p['description'], 0, 90, '…')) ?></p>
    <div class="d-flex justify-content-between align-items-center mt-2">
      <span class="price"><?= e(money($p['price'])) ?></span>
      <a class="btn btn-sm btn-maroon rounded-pill px-3" href="<?= product_url($p) ?>">View Details</a>
    </div>
  </div>
</div>
