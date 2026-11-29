<?php
require_once __DIR__ . '/includes/functions.php';
$articles = db()->query("SELECT a.*, u.full_name AS author FROM articles a LEFT JOIN users u ON u.user_id = a.author_id
                         WHERE a.status='published' ORDER BY a.published_at DESC, a.article_id DESC")->fetchAll();
$page = 'blog'; $pageTitle = 'Blog';
$pageDesc = 'Baking tips and news from Kidawalime Bakery: cake advice, bread and celebration ideas.';
require __DIR__ . '/includes/header.php';
?>
<div class="page-banner"><div class="container"><h1>Our Blog</h1></div></div>
<section class="section"><div class="container">
  <?php if (!$articles): ?><div class="alert alert-info">No articles yet. Please check back soon.</div><?php endif; ?>
  <div class="row g-4">
  <?php foreach ($articles as $a): ?>
    <div class="col-md-6 col-lg-4"><div class="card product-card">
      <?php if ($a['image']): ?><img src="<?= e(img_url($a['image'], 'articles')) ?>" alt="<?= e($a['title']) ?>" loading="lazy"><?php endif; ?>
      <div class="card-body d-flex flex-column">
        <small class="text-muted"><?= e(date('j F Y', strtotime($a['published_at'] ?: $a['created_at']))) ?></small>
        <h2 class="h5 mt-1"><a class="text-decoration-none" href="<?= e(article_url($a)) ?>"><?= e($a['title']) ?></a></h2>
        <p class="text-muted fs-5 flex-grow-1"><?= e($a['excerpt']) ?></p>
        <a class="btn btn-sm btn-maroon rounded-pill align-self-start px-3" href="<?= e(article_url($a)) ?>">Read more</a>
      </div>
    </div></div>
  <?php endforeach; ?>
  </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
