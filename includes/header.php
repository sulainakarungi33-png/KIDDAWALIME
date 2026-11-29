<?php
require_once __DIR__ . '/functions.php';
$page = $page ?? '';
$pageTitle = $pageTitle ?? 'Kidawalime Bakery';
$pageDesc  = $pageDesc ?? 'Kidawalime Bakery - quality cakes, bread and bakery products, baked fresh since 1976.';
$nav = ['home' => ['index.php', 'Home'], 'about' => ['about.php', 'About Us'], 'products' => ['products.php', 'Products'],
        'order' => ['order.php', 'Place an Order'], 'blog' => ['blog.php', 'Blog'], 'contact' => ['contact.php', 'Contact Us']];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Kidawalime Bakery</title>
<meta name="description" content="<?= e($pageDesc) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>
<?php $canonical = $canonical ?? (site_origin() . strtok($_SERVER['REQUEST_URI'] ?? '/', '?')); ?>
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
<meta property="og:site_name" content="Kidawalime Bakery">
<meta property="og:title" content="<?= e($pageTitle) ?> | Kidawalime Bakery">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage ?? (site_origin() . url('assets/img/og-default.jpg'))) ?>">
<meta name="theme-color" content="#7b1e2b">
<?php if ($page === 'home'): ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'Bakery', 'name' => 'Kidawalime Bakery',
    'url' => site_origin() . url(''), 'logo' => site_origin() . url('assets/img/logo.jpg'), 'foundingDate' => '1976',
    'description' => $pageDesc], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<link rel="icon" href="<?= url('assets/img/logo.jpg') ?>" type="image/jpeg">
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
<style>
/* Brand name beside the logo */
.site-header .brand-link{display:flex;align-items:center;gap:.75rem;white-space:normal;margin-right:1rem}
.brand-name{font-family:'Playfair Display',Georgia,serif;font-weight:700;color:#8a5a24;font-size:1.05rem;line-height:1.2;letter-spacing:.02em;max-width:12rem}
@media(min-width:1200px){.brand-name{font-size:1.2rem;max-width:15rem}}
@media(max-width:575px){.brand-name{font-size:.8rem;max-width:8.5rem}}
/* Green slider words on a light fade */
.hero-slide .caption{color:var(--green);background:linear-gradient(90deg,rgba(255,255,255,.90) 0%,rgba(255,255,255,.72) 70%,rgba(255,255,255,0) 100%)}
.hero-slide h2{color:var(--green)}
.hero-slide p{color:var(--green);font-weight:500}
</style>
</head>
<body>
<a class="skip-link visually-hidden-focusable" href="#main-content">Skip to main content</a>
<header class="site-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand brand-link" href="<?= url('index.php') ?>"><img src="<?= url('assets/img/logo.jpg') ?>" alt="Kidawalime Bakery logo - established 1976"><span class="brand-name">FORT-PORTAL KIDDAWALIME BAKERY</span></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <?php foreach ($nav as $key => [$file, $label]): ?>
            <li class="nav-item"><a class="nav-link <?= $page === $key ? 'active' : '' ?>" href="<?= url($file) ?>"><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
<main id="main-content">
