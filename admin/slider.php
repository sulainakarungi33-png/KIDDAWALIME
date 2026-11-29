<?php
$adminOnly = true; $adminPage = 'slider'; $adminTitle = 'Manage Homepage Slider';
require __DIR__ . '/_top.php';

/** Only allow internal page links (e.g. products.php) or http(s) links */
function valid_link(string $l): bool { return $l === '' || preg_match('~^(https?://[^\s]+|[A-Za-z0-9_\-./?=&#]+)$~', $l) === 1; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['slide_id'] ?? 0);
    if ($action === 'delete' && $id) {
        $st = db()->prepare('SELECT image FROM slider_images WHERE slide_id=?'); $st->execute([$id]);
        if ($r = $st->fetch()) { db()->prepare('DELETE FROM slider_images WHERE slide_id=?')->execute([$id]); delete_image($r['image'], 'slider'); flash('success', 'Slide deleted.'); }
    } elseif ($action === 'add' || $action === 'edit') {
        $title = post('title'); $desc = post('description'); $btn = post('button_text'); $link = post('button_link');
        $order = (int)post('display_order'); $status = post('status') === 'inactive' ? 'inactive' : 'active';
        [$img, $imgErr] = upload_image($_FILES['image'] ?? [], 'slider');
        if ($title === '' || mb_strlen($title) > 150 || mb_strlen($desc) > 255 || mb_strlen($btn) > 50 || mb_strlen($link) > 255) {
            flash('danger', 'Please check the slide fields (heading required; length limits apply).');
        } elseif (!valid_link($link)) { flash('danger', 'Button link must be a page such as products.php or a full http(s) URL.'); }
        elseif ($imgErr) { flash('danger', $imgErr); }
        elseif ($action === 'add') {
            db()->prepare('INSERT INTO slider_images (title, description, image, button_text, button_link, display_order, status) VALUES (?,?,?,?,?,?,?)')
                ->execute([$title, $desc ?: null, $img, $btn ?: null, $link ?: null, $order, $status]);
            flash('success', 'Slide added.');
        } else {
            $st = db()->prepare('SELECT image FROM slider_images WHERE slide_id=?'); $st->execute([$id]); $old = $st->fetchColumn();
            db()->prepare('UPDATE slider_images SET title=?, description=?, image=?, button_text=?, button_link=?, display_order=?, status=? WHERE slide_id=?')
                ->execute([$title, $desc ?: null, $img ?: $old, $btn ?: null, $link ?: null, $order, $status, $id]);
            if ($img) delete_image($old ?: null, 'slider');
            flash('success', 'Slide updated.');
        }
    }
    redirect('admin/slider.php');
}
$slides = db()->query('SELECT * FROM slider_images ORDER BY display_order, slide_id')->fetchAll();

function slide_form(array $s, string $action): void { ?>
  <form method="post" enctype="multipart/form-data" class="row g-2">
    <?= csrf_field() ?><input type="hidden" name="action" value="<?= e($action) ?>"><input type="hidden" name="slide_id" value="<?= (int)($s['slide_id'] ?? 0) ?>">
    <div class="col-md-6"><label class="form-label small">Heading *</label><input class="form-control" name="title" maxlength="150" required value="<?= e($s['title'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label small">Description</label><input class="form-control" name="description" maxlength="255" value="<?= e($s['description'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label small">Button text</label><input class="form-control" name="button_text" maxlength="50" value="<?= e($s['button_text'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label small">Button link</label><input class="form-control" name="button_link" maxlength="255" placeholder="products.php" value="<?= e($s['button_link'] ?? '') ?>"></div>
    <div class="col-md-2"><label class="form-label small">Order</label><input type="number" class="form-control" name="display_order" value="<?= (int)($s['display_order'] ?? 0) ?>"></div>
    <div class="col-md-2"><label class="form-label small">Status</label><select class="form-select" name="status"><option value="active" <?= ($s['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($s['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
    <div class="col-md-2"><label class="form-label small">Image</label><input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp,image/gif"></div>
    <div class="col-12"><button class="btn btn-maroon btn-sm"><?= $action === 'add' ? 'Add slide' : 'Save slide' ?></button></div>
  </form>
<?php } ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body"><h2 class="h5">Add slide</h2><?php slide_form([], 'add'); ?></div></div>
<?php foreach ($slides as $s): ?>
  <div class="card border-0 shadow-sm mb-3"><div class="card-body">
    <div class="d-flex gap-3 align-items-start">
      <img class="thumb" style="width:90px;height:60px" src="<?= e(img_url($s['image'], 'slider')) ?>" alt="">
      <div class="flex-grow-1"><?php slide_form($s, 'edit'); ?></div>
      <form method="post" data-confirm="Delete this slide?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="slide_id" value="<?= (int)$s['slide_id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
    </div>
  </div></div>
<?php endforeach; ?>
<?php require __DIR__ . '/_bottom.php'; ?>
