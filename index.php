<?php
$page = 'home';
$pageTitle = 'Fresh Cakes, Bread & Bakery Products';
$pageDesc = 'Kidawalime Bakery bakes birthday, wedding and celebration cakes, bread, buns, doughnuts, cupcakes and cookies, freshly baked since 1976.';
require __DIR__ . '/includes/header.php';

$slides = db()->query("SELECT * FROM slider_images WHERE status='active' ORDER BY display_order, slide_id")->fetchAll();
$featured = db()->query("SELECT p.*, c.category_name FROM products p JOIN categories c ON c.category_id = p.category_id
                         WHERE p.is_featured = 1 ORDER BY p.product_id LIMIT 12")->fetchAll();
$welcome = content('home_welcome');
$cta = content('home_cta');
$latest = db()->query("SELECT * FROM articles WHERE status='published' ORDER BY published_at DESC, article_id DESC LIMIT 3")->fetchAll();
$why = pipe_list(content('about_why')['content']);
$whyIcons = ['bi-clock-history', 'bi-award', 'bi-basket', 'bi-cake2', 'bi-emoji-smile', 'bi-grid-3x3-gap'];
?>

<?php if ($slides): ?>
<section class="hero-slider">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
      <?php foreach ($slides as $i => $s): ?>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
    <div class="carousel-inner">
      <?php foreach ($slides as $i => $s):
        $hasImg = $s['image'] && is_file(UPLOAD_DIR . '/slider/' . basename($s['image']));
        $style = $hasImg ? "background-image:url('" . e(img_url($s['image'], 'slider')) . "')" : '';
      ?>
      <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
        <div class="hero-slide <?= $hasImg ? '' : 'grad-' . ($i % 4) ?>" style="<?= $style ?>">
          <div class="caption">
            <h2><?= e($s['title']) ?></h2>
            <p><?= e($s['description']) ?></p>
            <?php if ($s['button_text']): ?>
              <div><a class="btn btn-gold btn-lg rounded-pill px-4" href="<?= e(preg_match('~^(https?:)?//|^#~', (string)$s['button_link']) ? $s['button_link'] : url((string)$s['button_link'])) ?>"><?= e($s['button_text']) ?></a></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <button type="button" class="carousel-toggle" data-carousel-toggle aria-label="Pause slideshow"><i class="bi bi-pause-fill"></i></button>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Previous</span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="row align-items-center g-4">
    <div class="col-lg-6">
        <h2><?= e($welcome['title']) ?></h2>
        <p class="lead"><?= nl2br(e($welcome['content'])) ?></p>
        <a href="<?= url('about.php') ?>" class="btn btn-outline-maroon rounded-pill px-4">Learn More About Us</a>
      </div>
      <div class="col-lg-6">
        <img class="welcome-img" src="<?= e(img_url($welcome['image'] ?? null, 'content')) ?>" alt="Fresh bread, buns and cakes from Kidawalime Bakery" width="800" height="800">
      </div>
    </div>
  </div>
</section>

<section class="section bg-cream">
  <div class="container">
    <div class="section-title"><h2>Our Featured Products</h2></div>
    <div class="row g-4">
      <?php foreach ($featured as $p): ?>
        <div class="col-sm-6 col-lg-4"><?php include __DIR__ . '/includes/product_card.php'; ?></div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4"><a href="<?= url('products.php') ?>" class="btn btn-maroon rounded-pill px-4">See All Products</a></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-title"><h2>Why Choose Kidawalime Bakery?</h2></div>
    <div class="row g-4">
      <?php foreach ($why as $i => $w): ?>
        <div class="col-6 col-lg-4"><div class="why-card"><i class="bi <?= $whyIcons[$i % 6] ?>"></i><h5 class="mt-2 h6 text-maroon"><?= e($w) ?></h5></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($latest): ?>
<section class="section bg-cream">
  <div class="container">
    <div class="section-title"><h2>From Our Blog</h2></div>
    <div class="row g-4">
      <?php foreach ($latest as $a): ?>
        <div class="col-md-6 col-lg-4"><div class="card product-card"><div class="card-body d-flex flex-column">
          <h3 class="h5"><a class="text-decoration-none" href="<?= e(article_url($a)) ?>"><?= e($a['title']) ?></a></h3>
          <p class="text-muted fs-4 flex-grow-1"><?= e($a['excerpt']) ?></p>
          <a class="btn btn-sm btn-outline-maroon rounded-pill align-self-start px-3" href="<?= e(article_url($a)) ?>">Read more</a>
        </div></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cta">
  <div class="container">
    <h2><?= e($cta['title']) ?></h2>
    <p class="lead"><?= e($cta['content']) ?></p>
    <a href="<?= url('contact.php') ?>" class="btn btn-gold btn-lg rounded-pill px-5">Contact Us</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
