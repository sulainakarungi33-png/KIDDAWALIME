<?php
$adminPage = 'orders'; $adminTitle = 'Manage Orders';
require __DIR__ . '/_top.php';

$statuses = ['new', 'confirmed', 'completed', 'cancelled'];
$products = db()->query('SELECT product_id, product_name, price FROM products ORDER BY product_name')->fetchAll();
$pids = array_map('intval', array_column($products, 'product_id'));

/** Validate order fields; returns [data, errors] */
function read_order(array $pids, array $statuses): array
{
    $d = ['product_id' => (int)post('product_id'), 'customer_name' => post('customer_name'), 'email' => post('email'), 'phone' => post('phone'),
          'quantity' => post('quantity'), 'needed_by' => post('needed_by'), 'notes' => post('notes'), 'status' => post('status')];
    $err = [];
    if (!in_array($d['product_id'], $pids, true)) $err[] = 'Choose a product.';
    if ($d['customer_name'] === '' || mb_strlen($d['customer_name']) > 120) $err[] = 'Customer name is required.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Valid email is required.';
    if (!preg_match('/^[0-9+()\-\s]{6,30}$/', $d['phone'])) $err[] = 'Valid phone is required.';
    if (!ctype_digit($d['quantity']) || (int)$d['quantity'] < 1 || (int)$d['quantity'] > 1000) $err[] = 'Quantity must be 1-1000.';
    $dt = DateTime::createFromFormat('Y-m-d', $d['needed_by']);
    if (!$dt || $dt->format('Y-m-d') !== $d['needed_by']) $err[] = 'Choose a valid date.';
    if (!in_array($d['status'], $statuses, true)) $d['status'] = 'new';
    return [$d, $err];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['order_id'] ?? 0);
    if ($action === 'status' && in_array(post('status'), $statuses, true)) {
        db()->prepare('UPDATE orders SET status=? WHERE order_id=?')->execute([post('status'), $id]); flash('success', 'Order status updated.');
    } elseif ($action === 'delete') {
        db()->prepare('DELETE FROM orders WHERE order_id=?')->execute([$id]); flash('success', 'Order deleted.');
    } elseif ($action === 'create' || $action === 'update') {
        [$d, $err] = read_order($pids, $statuses);
        if ($err) { flash('danger', implode(' ', $err)); redirect('admin/orders.php' . ($action === 'update' ? '?edit=' . $id : '?new=1')); }
        if ($action === 'create') {
            db()->prepare('INSERT INTO orders (product_id, customer_name, email, phone, quantity, needed_by, notes, status) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$d['product_id'], $d['customer_name'], $d['email'], $d['phone'], (int)$d['quantity'], $d['needed_by'], $d['notes'] ?: null, $d['status']]);
            flash('success', 'Order created.');
        } else {
            db()->prepare('UPDATE orders SET product_id=?, customer_name=?, email=?, phone=?, quantity=?, needed_by=?, notes=?, status=? WHERE order_id=?')
                ->execute([$d['product_id'], $d['customer_name'], $d['email'], $d['phone'], (int)$d['quantity'], $d['needed_by'], $d['notes'] ?: null, $d['status'], $id]);
            flash('success', 'Order updated.');
        }
    }
    redirect('admin/orders.php');
}

$editId = (int)($_GET['edit'] ?? 0);
$form = null;
if ($editId) { $st = db()->prepare('SELECT * FROM orders WHERE order_id=?'); $st->execute([$editId]); $form = $st->fetch() ?: null; }
elseif (isset($_GET['new'])) { $form = ['order_id' => 0, 'product_id' => '', 'customer_name' => '', 'email' => '', 'phone' => '', 'quantity' => 1, 'needed_by' => date('Y-m-d'), 'notes' => '', 'status' => 'new']; }

$filter = $_GET['status'] ?? '';
// JOIN: orders + products + categories
$sql = 'SELECT o.*, p.product_name, p.price, c.category_name, (o.quantity * p.price) AS total
        FROM orders o JOIN products p ON p.product_id = o.product_id JOIN categories c ON c.category_id = p.category_id';
$args = [];
if (in_array($filter, $statuses, true)) { $sql .= ' WHERE o.status = ?'; $args[] = $filter; }
$st = db()->prepare($sql . ' ORDER BY o.needed_by ASC, o.order_id DESC'); $st->execute($args); $rows = $st->fetchAll();
$badge = ['new' => 'danger', 'confirmed' => 'primary', 'completed' => 'success', 'cancelled' => 'secondary'];
?>
<?php if ($form): ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
  <h2 class="h5"><?= $form['order_id'] ? 'Edit order #' . (int)$form['order_id'] : 'New order' ?></h2>
  <form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="<?= $form['order_id'] ? 'update' : 'create' ?>"><input type="hidden" name="order_id" value="<?= (int)$form['order_id'] ?>">
    <div class="col-md-5"><label class="form-label small">Product</label><select class="form-select" name="product_id" required><option value="">Choose…</option>
      <?php foreach ($products as $p): ?><option value="<?= (int)$p['product_id'] ?>" <?= (int)$form['product_id'] === (int)$p['product_id'] ? 'selected' : '' ?>><?= e($p['product_name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label small">Quantity</label><input type="number" min="1" max="1000" class="form-control" name="quantity" value="<?= e($form['quantity']) ?>" required></div>
    <div class="col-md-3"><label class="form-label small">Needed by</label><input type="date" class="form-control" name="needed_by" value="<?= e($form['needed_by']) ?>" required></div>
    <div class="col-md-2"><label class="form-label small">Status</label><select class="form-select" name="status"><?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= $form['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label small">Customer name</label><input class="form-control" name="customer_name" maxlength="120" value="<?= e($form['customer_name']) ?>" required></div>
    <div class="col-md-4"><label class="form-label small">Email</label><input type="email" class="form-control" name="email" maxlength="150" value="<?= e($form['email']) ?>" required></div>
    <div class="col-md-4"><label class="form-label small">Phone</label><input class="form-control" name="phone" maxlength="30" value="<?= e($form['phone']) ?>" required></div>
    <div class="col-12"><label class="form-label small">Notes</label><textarea class="form-control" name="notes" rows="3"><?= e($form['notes']) ?></textarea></div>
    <div class="col-12"><button class="btn btn-maroon">Save order</button> <a class="btn btn-outline-secondary" href="<?= url('admin/orders.php') ?>">Cancel</a></div>
  </form>
</div></div>
<?php endif; ?>

<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
  <div class="d-flex gap-2 flex-wrap">
    <?php foreach (['' => 'All'] + array_combine($statuses, array_map('ucfirst', $statuses)) as $k => $l): ?>
      <a class="btn btn-sm <?= $filter === (string)$k ? 'btn-maroon' : 'btn-outline-maroon' ?>" href="?status=<?= $k ?>"><?= $l ?></a>
    <?php endforeach; ?>
  </div>
  <a class="btn btn-maroon" href="?new=1"><i class="bi bi-plus-lg me-1"></i>New order</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-admin align-middle mb-0">
  <thead><tr><th>#</th><th>Customer</th><th>Product</th><th>Qty</th><th>Total</th><th>Needed by</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
  <?php foreach ($rows as $o): ?>
    <tr>
      <td><?= (int)$o['order_id'] ?></td>
      <td><strong><?= e($o['customer_name']) ?></strong><br><small class="text-muted"><?= e($o['phone']) ?> &middot; <?= e($o['email']) ?></small><?= $o['notes'] ? '<br><small>' . e(mb_strimwidth($o['notes'], 0, 80, '…')) . '</small>' : '' ?></td>
      <td><?= e($o['product_name']) ?><br><small class="text-muted"><?= e($o['category_name']) ?></small></td>
      <td><?= (int)$o['quantity'] ?></td><td class="text-nowrap"><?= e(money($o['total'])) ?></td><td class="text-nowrap"><?= e($o['needed_by']) ?></td>
      <td><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="order_id" value="<?= (int)$o['order_id'] ?>">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()"><?php foreach ($statuses as $s): ?><option value="<?= $s ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></form></td>
      <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-maroon" href="?edit=<?= (int)$o['order_id'] ?>"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" data-confirm="Delete this order?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="order_id" value="<?= (int)$o['order_id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td>
    </tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="8" class="text-center text-muted py-4">No orders.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<?php require __DIR__ . '/_bottom.php'; ?>
