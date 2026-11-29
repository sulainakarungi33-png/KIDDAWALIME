<?php
require_once __DIR__ . '/functions.php';
$page = $page ?? '';
$pageTitle = $pageTitle ?? 'Kidawalime Bakery';
$pageDesc  = $pageDesc ?? 'Kidawalime Bakery - quality cakes, bread and bakery products, baked fresh since 1976.';
$nav = ['home' => ['index.php', 'Home'], 'about' => ['about.php', 'About Us'], 'products' => ['products.php', 'Products'],
        'contact' => ['contact.php', 'Contact Us'], 'login' => ['login.php', 'Staff Login']];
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
<meta property="og:image" content="<?= e($ogImage ?? (site_origin() . url('assets/img/placeholder.jpg'))) ?>">
<meta name="theme-color" content="#7b1e2b">
<?php if ($page === 'home'): ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'Bakery', 'name' => 'Kidawalime Bakery',
    'url' => site_origin() . url(''), 'logo' => site_origin() . url('assets/img/logo.jpg'), 'foundingDate' => '1976',
    'description' => $pageDesc], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<?php endif; ?>
<link rel="icon" href="<?= url('assets/img/logo.jpg') ?>" type="image/jpeg">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<header class="site-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="<?= url('index.php') ?>"><img src="<?= url('assets/img/logo.jpg') ?>" alt="Kidawalime Bakery logo - established 1976"></a>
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
<main>
