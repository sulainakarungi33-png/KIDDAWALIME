<?php
$adminOnly = true; $adminPage = 'categories'; $adminTitle = 'Manage Categories';
require __DIR__ . '/_top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['category_id'] ?? 0);
    $name = post('category_name'); $desc = post('description');
    try {
        if ($action === 'add' || $action === 'edit') {
            if ($name === '' || mb_strlen($name) > 100 || mb_strlen($desc) > 255) {
                flash('danger', 'Category name is required (max 100 characters); description max 255.');
            } elseif ($action === 'add') {
                db()->prepare('INSERT INTO categories (category_name, description) VALUES (?,?)')->execute([$name, $desc ?: null]);
                flash('success', 'Category added.');
            } else {
                db()->prepare('UPDATE categories SET category_name=?, description=? WHERE category_id=?')->execute([$name, $desc ?: null, $id]);
                flash('success', 'Category updated.');
            }
        } elseif ($action === 'delete') {
            $n = db()->prepare('SELECT COUNT(*) FROM products WHERE category_id=?'); $n->execute([$id]);
            if ($n->fetchColumn() > 0) { flash('danger', 'Cannot delete a category that still has products. Move or delete those products first.'); }
            else { db()->prepare('DELETE FROM categories WHERE category_id=?')->execute([$id]); flash('success', 'Category deleted.'); }
        }
    } catch (PDOException $e) {
        flash('danger', $e->getCode() === '23000' ? 'A category with that name already exists.' : 'Database error.');
    }
    redirect('admin/categories.php');
}
$cats = db()->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.category_id) AS n FROM categories c ORDER BY category_name')->fetchAll();
?>
<div class="row g-4">
  <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body">
    <h2 class="h5">Add category</h2>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add">
      <div class="mb-2"><input class="form-control" name="category_name" placeholder="Category name" maxlength="100" required></div>
      <div class="mb-2"><input class="form-control" name="description" placeholder="Description (optional)" maxlength="255"></div>
      <button class="btn btn-maroon">Add</button></form>
  </div></div></div>
  <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-admin align-middle mb-0">
    <thead><tr><th>Category</th><th>Description</th><th>Products</th><th class="text-end">Actions</th></tr></thead><tbody>
    <?php foreach ($cats as $c): ?>
      <tr>
        <td><form id="f<?= (int)$c['category_id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="category_id" value="<?= (int)$c['category_id'] ?>"></form>
          <input form="f<?= (int)$c['category_id'] ?>" class="form-control form-control-sm" name="category_name" maxlength="100" value="<?= e($c['category_name']) ?>" required></td>
        <td><input form="f<?= (int)$c['category_id'] ?>" class="form-control form-control-sm" name="description" maxlength="255" value="<?= e($c['description']) ?>"></td>
        <td><?= (int)$c['n'] ?></td>
        <td class="text-end text-nowrap">
          <button form="f<?= (int)$c['category_id'] ?>" class="btn btn-sm btn-outline-maroon" name="action" value="edit">Save</button>
          <button form="f<?= (int)$c['category_id'] ?>" class="btn btn-sm btn-outline-danger" name="action" value="delete" onclick="return confirm('Delete this category?')"><i class="bi bi-trash"></i></button>
        </td>
      </tr>
    <?php endforeach; ?></tbody></table></div></div></div>
</div>
<?php require __DIR__ . '/_bottom.php'; ?>
