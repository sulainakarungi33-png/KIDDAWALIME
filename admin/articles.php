<?php
$adminPage = 'articles'; $adminTitle = 'Blog Articles';
require __DIR__ . '/_top.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['article_id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $st = db()->prepare('SELECT image FROM articles WHERE article_id=?'); $st->execute([$id]);
        if ($r = $st->fetch()) { db()->prepare('DELETE FROM articles WHERE article_id=?')->execute([$id]); delete_image($r['image'], 'articles'); flash('success', 'Article deleted.'); }
    } elseif ($action === 'toggle') {
        db()->prepare("UPDATE articles SET status = IF(status='published','draft','published'), published_at = IF(published_at IS NULL, NOW(), published_at) WHERE article_id=?")->execute([$id]);
        flash('success', 'Article status changed.');
    }
    redirect('admin/articles.php');
}
// JOIN: articles + author
$rows = db()->query('SELECT a.*, u.full_name AS author FROM articles a LEFT JOIN users u ON u.user_id = a.author_id ORDER BY a.created_at DESC')->fetchAll();
?>
<div class="d-flex justify-content-between mb-3"><p class="text-muted mb-0">Write keyword-focused articles (500+ words) to help the bakery appear in search results.</p>
  <a class="btn btn-maroon" href="<?= url('admin/article-form.php') ?>"><i class="bi bi-plus-lg me-1"></i>New article</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-admin align-middle mb-0">
  <thead><tr><th>Title</th><th>Author</th><th>Words</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
  <?php foreach ($rows as $a): ?>
    <tr><td><strong><?= e($a['title']) ?></strong><br><small class="text-muted">/<?= e($a['slug']) ?></small></td>
      <td><?= e($a['author'] ?? '—') ?></td><td><?= str_word_count(strip_tags($a['body'])) ?></td>
      <td><span class="badge bg-<?= $a['status'] === 'published' ? 'success' : 'secondary' ?>"><?= e($a['status']) ?></span></td>
      <td class="text-end text-nowrap">
        <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="article_id" value="<?= (int)$a['article_id'] ?>"><button class="btn btn-sm btn-outline-secondary"><?= $a['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button></form>
        <a class="btn btn-sm btn-outline-maroon" href="<?= url('admin/article-form.php?id=' . (int)$a['article_id']) ?>"><i class="bi bi-pencil"></i></a>
        <form method="post" class="d-inline" data-confirm="Delete this article?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="article_id" value="<?= (int)$a['article_id'] ?>"><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
      </td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="5" class="text-center text-muted py-4">No articles yet.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<?php require __DIR__ . '/_bottom.php'; ?>
