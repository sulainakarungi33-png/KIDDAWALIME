<?php
$page = 'about';
$pageTitle = 'About Us';
$pageDesc = 'About Kidawalime Bakery: our history since 1976, mission, vision, values and the cakes, bread and bakery products we make.';
require __DIR__ . '/includes/header.php';

$blocks = [
    ['about_intro', 'bi-shop'], ['about_history', 'bi-hourglass-split'], ['about_mission', 'bi-bullseye'],
    ['about_vision', 'bi-eye'], ['about_services', 'bi-basket2'],
];
$values = pipe_list(content('about_values')['content']);
$why = pipe_list(content('about_why')['content']);
?>
<div class="page-banner"><div class="container"><h1>About Us</h1></div></div>

<?php foreach ($blocks as $i => [$key, $icon]): $c = content($key); ?>
<section class="section <?= $i % 2 ? 'bg-cream' : '' ?>">
  <div class="container">
    <div class="row align-items-center g-4 <?= $key === 'about_history' ? 'flex-lg-row-reverse' : '' ?>">
      <div class="col-lg-7">
        <h2><?= e($c['title']) ?></h2>
        <p class="lead"><?= nl2br(e($c['content'])) ?></p>
        <?php if ($key === 'about_intro'): ?>
        <p class="mt-3 mb-0"><strong>Mr Kagame</strong></p>
        <?php endif; ?>
        <?php if ($key === 'about_history'): ?>
        <p class="mt-3 mb-0"><strong>Mr MUGIMBA SIMON</strong> <span class="text-muted">(Operation secretary)</span></p>
        <?php endif; ?>
      </div>
      <div class="col-lg-5"><img class="welcome-img" src="<?= e(img_url($c['image'] ?? null, 'content')) ?>" alt="<?= e($c['title']) ?>" loading="lazy"></div>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="section">
  <div class="container">
    <div class="section-title"><h2><?= e(content('about_values')['title']) ?></h2></div>
    <div class="row g-3 justify-content-center">
      <?php foreach ($values as $v): ?>
        <div class="col-6 col-md-4 col-lg-2"><div class="why-card"><h6 class="mt-2 text-maroon"><?= e($v) ?></h6></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-cream">
  <div class="container">
    <div class="section-title"><h2><?= e(content('about_why')['title']) ?></h2></div>
    <div class="row g-3">
      <?php foreach ($why as $w): ?>
        <div class="col-md-6 col-lg-4"><div class="why-card"><h6 class="mt-2 text-maroon"><?= e($w) ?></h6></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta"><div class="container">
  <h2><?= e(content('home_cta')['title']) ?></h2>
  <a href="<?= url('contact.php') ?>" class="btn btn-gold btn-lg rounded-pill px-5 mt-2">Contact Us</a>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
