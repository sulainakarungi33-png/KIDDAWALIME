<?php
$id = (int)($_GET['id'] ?? $_POST['article_id'] ?? 0);
$adminPage = 'articles';
$adminTitle = $id ? 'Edit Article' : 'New Article';
require __DIR__ . '/_top.php';

$a = ['title' => '', 'slug' => '', 'excerpt' => '', 'body' => '', 'image' => null, 'status' => 'draft', 'published_at' => null];
if ($id) {
    $st = db()->prepare('SELECT * FROM articles WHERE article_id=?'); $st->execute([$id]); $a = $st->fetch();
    if (!$a) { flash('danger', 'Article not found.'); redirect('admin/articles.php'); }
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in = ['title' => post('title'), 'excerpt' => post('excerpt'), 'body' => trim((string)($_POST['body'] ?? '')), 'status' => post('status') === 'published' ? 'published' : 'draft'];
    $slug = slugify(post('slug') !== '' ? post('slug') : $in['title']);
    if ($in['title'] === '' || mb_strlen($in['title']) > 200) $errors[] = 'Title is required (max 200 characters).';
    if (mb_strlen($in['excerpt']) > 300) $errors[] = 'Excerpt must be 300 characters or fewer (used as the meta description).';
    if (str_word_count($in['body']) < 500) $errors[] = 'Article body must be at least 500 words (currently ' . str_word_count($in['body']) . ').';
    [$img, $imgErr] = upload_image($_FILES['image'] ?? [], 'articles');
    if ($imgErr) $errors[] = $imgErr;
    $chk = db()->prepare('SELECT COUNT(*) FROM articles WHERE slug=? AND article_id<>?'); $chk->execute([$slug, $id]);
    if ($chk->fetchColumn() > 0) $errors[] = 'Another article already uses that URL slug.';
    $old = $a['image']; $a = array_merge($a, $in, ['slug' => $slug]);
    if (!$errors) {
        $pub = ($in['status'] === 'published') ? ($a['published_at'] ?: date('Y-m-d H:i:s')) : $a['published_at'];
        if ($id) {
            db()->prepare('UPDATE articles SET title=?, slug=?, excerpt=?, body=?, image=?, status=?, published_at=? WHERE article_id=?')
                ->execute([$in['title'], $slug, $in['excerpt'] ?: null, $in['body'], $img ?: $old, $in['status'], $pub, $id]);
            if ($img) delete_image($old, 'articles');
            flash('success', 'Article updated.');
        } else {
            db()->prepare('INSERT INTO articles (author_id, title, slug, excerpt, body, image, status, published_at) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$user['user_id'], $in['title'], $slug, $in['excerpt'] ?: null, $in['body'], $img, $in['status'], $pub]);
            flash('success', 'Article saved.');
        }
        redirect('admin/articles.php');
    }
}
?>
<?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm"><div class="card-body"><?= csrf_field() ?><input type="hidden" name="article_id" value="<?= $id ?>">
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Title (include your main keyword) *</label><input class="form-control" name="title" maxlength="200" required value="<?= e($a['title']) ?>"></div>
    <div class="col-md-4"><label class="form-label">URL slug (auto if empty)</label><input class="form-control" name="slug" maxlength="80" value="<?= e($a['slug']) ?>"></div>
    <div class="col-12"><label class="form-label">Short summary / meta description (max 300)</label><textarea class="form-control" name="excerpt" rows="2" maxlength="300"><?= e($a['excerpt']) ?></textarea></div>
    <div class="col-12"><label class="form-label">Body * <small class="text-muted">(blank line = new paragraph; start a line with "## " for a heading)</small></label><textarea class="form-control" name="body" rows="16" required><?= e($a['body']) ?></textarea>
      <div class="form-text">Current length: <?= str_word_count($a['body']) ?> words (aim for 500+).</div></div>
    <div class="col-md-6"><label class="form-label">Featured image (optional)</label><?php if ($a['image']): ?><img class="img-fluid rounded mb-2 d-block" style="max-height:120px" src="<?= e(img_url($a['image'], 'articles')) ?>" alt=""><?php endif; ?>
      <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp,image/gif"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="draft" <?= $a['status'] === 'draft' ? 'selected' : '' ?>>Draft</option><option value="published" <?= $a['status'] === 'published' ? 'selected' : '' ?>>Published</option></select></div>
  </div>
  <div class="mt-4"><button class="btn btn-maroon px-4">Save</button> <a class="btn btn-outline-secondary" href="<?= url('admin/articles.php') ?>">Cancel</a></div>
</div></form>
<?php require __DIR__ . '/_bottom.php'; ?>
