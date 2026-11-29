<?php
$id = (int)($_GET['id'] ?? $_POST['product_id'] ?? 0);
$adminPage = 'products';
$adminTitle = $id ? 'Edit Product' : 'Add Product';
require __DIR__ . '/_top.php';

$p = ['product_name' => '', 'category_id' => '', 'description' => '', 'price' => '', 'availability' => 'available', 'is_featured' => 0, 'image' => null];
if ($id) {
    $st = db()->prepare('SELECT * FROM products WHERE product_id = ?'); $st->execute([$id]);
    $p = $st->fetch();
    if (!$p) { flash('danger', 'Product not found.'); redirect('admin/products.php'); }
}
$cats = db()->query('SELECT * FROM categories ORDER BY category_name')->fetchAll();
$catIds = array_map('intval', array_column($cats, 'category_id'));
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in = [
        'product_name' => post('product_name'), 'category_id' => (int)post('category_id'), 'description' => post('description'),
        'price' => post('price'), 'availability' => post('availability'), 'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
    ];
    if ($in['product_name'] === '' || mb_strlen($in['product_name']) > 150) $errors[] = 'Product name is required (max 150 characters).';
    if (!in_array($in['category_id'], $catIds, true)) $errors[] = 'Please choose a valid category.';
    if ($in['description'] === '') $errors[] = 'Description is required.';
    if (!is_numeric($in['price']) || (float)$in['price'] < 0 || (float)$in['price'] > 9999999999) $errors[] = 'Price must be a number of 0 or more.';
    if (!in_array($in['availability'], ['available', 'out_of_stock', 'made_to_order'], true)) $errors[] = 'Invalid availability.';
    [$newImg, $imgErr] = upload_image($_FILES['image'] ?? [], 'products');
    if ($imgErr) $errors[] = $imgErr;

    $oldImage = $p['image'];
    $p = array_merge($p, $in);
    if (!$errors) {
        if ($id) {
            db()->prepare('UPDATE products SET category_id=?, product_name=?, description=?, price=?, image=?, availability=?, is_featured=? WHERE product_id=?')
                ->execute([$in['category_id'], $in['product_name'], $in['description'], $in['price'], $newImg ?: $oldImage, $in['availability'], $in['is_featured'], $id]);
            if ($newImg) { delete_image($oldImage, 'products'); }
            flash('success', 'Product updated.');
        } else {
            db()->prepare('INSERT INTO products (category_id, product_name, description, price, image, availability, is_featured) VALUES (?,?,?,?,?,?,?)')
                ->execute([$in['category_id'], $in['product_name'], $in['description'], $in['price'], $newImg, $in['availability'], $in['is_featured']]);
            flash('success', 'Product added.');
        }
        redirect('admin/products.php');
    }
}
?>
<?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm"><div class="card-body">
  <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= $id ?>">
  <div class="row g-3">
    <div class="col-md-8">
      <div class="mb-3"><label class="form-label">Product name *</label><input class="form-control" name="product_name" maxlength="150" required value="<?= e($p['product_name']) ?>"></div>
      <div class="row g-3 mb-3">
        <div class="col-md-6"><label class="form-label">Category *</label>
          <select class="form-select" name="category_id" required><option value="">Choose…</option>
            <?php foreach ($cats as $c): ?><option value="<?= (int)$c['category_id'] ?>" <?= (int)$p['category_id'] === (int)$c['category_id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?>
          </select></div>
        <div class="col-md-3"><label class="form-label">Price (UGX) *</label><input type="number" min="0" step="100" class="form-control" name="price" required value="<?= e($p['price']) ?>"></div>
        <div class="col-md-3"><label class="form-label">Availability</label>
          <select class="form-select" name="availability"><?php foreach (['available', 'out_of_stock', 'made_to_order'] as $a): ?><option value="<?= $a ?>" <?= $p['availability'] === $a ? 'selected' : '' ?>><?= e(availability_label($a)) ?></option><?php endforeach; ?></select></div>
      </div>
      <div class="mb-3"><label class="form-label">Description *</label><textarea class="form-control" rows="5" name="description" required><?= e($p['description']) ?></textarea></div>
      <div class="form-check"><input class="form-check-input" type="checkbox" id="feat" name="is_featured" <?= $p['is_featured'] ? 'checked' : '' ?>><label class="form-check-label" for="feat">Show in homepage "Featured Products"</label></div>
    </div>
    <div class="col-md-4">
      <label class="form-label">Photograph (JPG/PNG/WEBP, max 3 MB)</label>
      <img id="preview" class="img-fluid rounded mb-2" src="<?= e(img_url($p['image'], 'products')) ?>" alt="Preview">
      <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="#preview">
    </div>
  </div>
  <div class="mt-4"><button class="btn btn-maroon px-4">Save Product</button> <a class="btn btn-outline-secondary" href="<?= url('admin/products.php') ?>">Cancel</a></div>
</div></form>
<?php require __DIR__ . '/_bottom.php'; ?>
