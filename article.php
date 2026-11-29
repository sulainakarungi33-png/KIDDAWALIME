<?php
require_once __DIR__ . '/includes/functions.php';
$st = db()->prepare("SELECT a.*, u.full_name AS author FROM articles a LEFT JOIN users u ON u.user_id = a.author_id WHERE a.slug = ? AND a.status = 'published'");
$st->execute([(string)($_GET['slug'] ?? '')]);
$a = $st->fetch();
if (!$a) { http_response_code(404); }
$page = 'blog';
$pageTitle = $a ? $a['title'] : 'Article not found';
$pageDesc = $a ? ($a['excerpt'] ?: mb_strimwidth(strip_tags($a['body']), 0, 155, '…')) : 'Article not found.';
if ($a) { $canonical = site_origin() . article_url($a); $ogType = 'article'; if ($a['image']) $ogImage = site_origin() . img_url($a['image'], 'articles'); }
require __DIR__ . '/includes/header.php';
?>
<div class="page-banner"><div class="container"><h1><?= $a ? e($a['title']) : 'Article not found' ?></h1></div></div>
<section class="section"><div class="container"><div class="row justify-content-center"><div class="col-lg-8">
<?php if (!$a): ?>
  <div class="alert alert-warning">That article could not be found.</div><a class="btn btn-maroon" href="<?= url('blog.php') ?>">Back to blog</a>
<?php else: ?>
  <p class="text-muted"><?= e(date('j F Y', strtotime($a['published_at'] ?: $a['created_at']))) ?><?= $a['author'] ? ' &middot; ' . e($a['author']) : '' ?></p>
  <?php if ($a['image']): ?><img class="welcome-img mb-4" src="<?= e(img_url($a['image'], 'articles')) ?>" alt="<?= e($a['title']) ?>"><?php endif; ?>
  <article class="fs-5"><?= render_article($a['body']) ?></article>
  <div class="mt-4 d-flex gap-2 flex-wrap">
    <a class="btn btn-gold rounded-pill px-4" href="<?= url('order.php') ?>">Place an Order</a>
    <a class="btn btn-outline-maroon rounded-pill px-4" href="<?= url('blog.php') ?>">More articles</a>
  </div>
<?php endif; ?>
</div></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
