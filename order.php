<?php
require_once __DIR__ . '/includes/functions.php';
$products = db()->query("SELECT p.product_id, p.product_name, p.price, p.availability, c.category_name
                         FROM products p JOIN categories c ON c.category_id = p.category_id
                         WHERE p.availability <> 'out_of_stock' ORDER BY c.category_name, p.product_name")->fetchAll();
$ids = array_map('intval', array_column($products, 'product_id'));
$errors = [];
$old = ['product_id' => (int)($_GET['product'] ?? 0), 'name' => '', 'email' => '', 'phone' => '', 'quantity' => '1', 'needed_by' => '', 'notes' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (post('website') !== '') { redirect('order.php'); } // honeypot
    $old = ['product_id' => (int)post('product_id'), 'name' => post('name'), 'email' => post('email'), 'phone' => post('phone'),
            'quantity' => post('quantity'), 'needed_by' => post('needed_by'), 'notes' => post('notes')];
    if (!in_array($old['product_id'], $ids, true)) $errors[] = 'Please choose an available product.';
    if ($old['name'] === '' || mb_strlen($old['name']) > 120) $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^[0-9+()\-\s]{6,30}$/', $old['phone'])) $errors[] = 'Please enter a valid telephone number.';
    if (!ctype_digit($old['quantity']) || (int)$old['quantity'] < 1 || (int)$old['quantity'] > 1000) $errors[] = 'Quantity must be between 1 and 1000.';
    $d = DateTime::createFromFormat('Y-m-d', $old['needed_by']);
    if (!$d || $d->format('Y-m-d') !== $old['needed_by'] || $old['needed_by'] < date('Y-m-d')) $errors[] = 'Please choose a date from today onwards.';
    if (mb_strlen($old['notes']) > 2000) $errors[] = 'Notes are too long (max 2000 characters).';
    if (!$errors) {
        db()->prepare('INSERT INTO orders (product_id, customer_name, email, phone, quantity, needed_by, notes) VALUES (?,?,?,?,?,?,?)')
            ->execute([$old['product_id'], $old['name'], $old['email'], $old['phone'], (int)$old['quantity'], $old['needed_by'], $old['notes'] ?: null]);
        flash('success', 'Thank you! Your order request has been received. We will contact you to confirm the details.');
        redirect('order.php');
    }
}
$page = 'products'; $pageTitle = 'Place an Order';
$pageDesc = 'Order cakes, bread and other bakery products from Kidawalime Bakery. Choose your product, quantity and date and we will confirm with you.';
require __DIR__ . '/includes/header.php';
?>
<div class="page-banner"><div class="container"><h1>Place an Order</h1></div></div>
<section class="section"><div class="container"><div class="row justify-content-center"><div class="col-lg-8">
  <?= flash_render() ?>
  <p class="lead">Tell us what you need and when. This is an order request: we will contact you to confirm availability, design details and payment.</p>
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" novalidate><?= csrf_field() ?>
    <div style="position:absolute;left:-9999px" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label" for="product_id">Product *</label>
        <select class="form-select" id="product_id" name="product_id" required><option value="">Choose a product…</option>
          <?php foreach ($products as $p): ?><option value="<?= (int)$p['product_id'] ?>" <?= $old['product_id'] === (int)$p['product_id'] ? 'selected' : '' ?>><?= e($p['category_name'] . ' - ' . $p['product_name'] . ' (' . money($p['price']) . ')') ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-md-4"><label class="form-label" for="quantity">Quantity *</label><input type="number" min="1" max="1000" class="form-control" id="quantity" name="quantity" required value="<?= e($old['quantity']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="name">Your name *</label><input class="form-control" id="name" name="name" maxlength="120" required value="<?= e($old['name']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="needed_by">Needed by *</label><input type="date" class="form-control" id="needed_by" name="needed_by" min="<?= date('Y-m-d') ?>" required value="<?= e($old['needed_by']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="email">Email *</label><input type="email" class="form-control" id="email" name="email" maxlength="150" required value="<?= e($old['email']) ?>"></div>
      <div class="col-md-6"><label class="form-label" for="phone">Telephone *</label><input type="tel" class="form-control" id="phone" name="phone" maxlength="30" required value="<?= e($old['phone']) ?>"></div>
      <div class="col-12"><label class="form-label" for="notes">Notes (size, flavour, message on cake, delivery or pick-up)</label><textarea class="form-control" id="notes" name="notes" rows="4" maxlength="2000"><?= e($old['notes']) ?></textarea></div>
      <div class="col-12"><button class="btn btn-maroon btn-lg rounded-pill px-5">Send Order Request</button></div>
    </div>
  </form>
</div></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
