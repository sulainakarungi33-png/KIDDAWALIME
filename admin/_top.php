<?php
ob_start(); // buffer output so pages can still redirect after this layout has been included
require_once __DIR__ . '/../includes/auth.php';
$user = require_login($adminOnly ?? false);
$isAdmin = $user['role'] === 'administrator';
$adminPage = $adminPage ?? '';
$menu = [
    'dashboard' => ['index.php', 'bi-speedometer2', 'Dashboard', false],
    'products'  => ['products.php', 'bi-cake2', 'Products', false],
    'categories'=> ['categories.php', 'bi-tags', 'Categories', true],
    'content'   => ['content.php', 'bi-file-text', 'Website Content', true],
    'slider'    => ['slider.php', 'bi-images', 'Homepage Slider', true],
    'orders'    => ['orders.php', 'bi-bag-check', 'Orders', false],
    'articles'  => ['articles.php', 'bi-newspaper', 'Blog Articles', false],
    'enquiries' => ['enquiries.php', 'bi-envelope', 'Enquiries', false],
    'staff'     => ['staff.php', 'bi-people', 'Staff', true],
    'password'  => ['change-password.php', 'bi-key', 'Change Password', false],
];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($adminTitle ?? 'Dashboard') ?> | Kidawalime Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="admin-body">
<div class="container-fluid">
  <div class="row">
    <aside class="col-lg-2 admin-sidebar p-3">
      <div class="logo-box text-center"><img src="<?= url('assets/img/logo.jpg') ?>" alt="Kidawalime Bakery" style="height:42px"></div>
      <nav class="nav flex-column">
        <?php foreach ($menu as $key => [$file, $icon, $label, $adminOnlyItem]):
          if ($adminOnlyItem && !$isAdmin) continue; ?>
          <a class="nav-link <?= $adminPage === $key ? 'active' : '' ?>" href="<?= url('admin/' . $file) ?>"><i class="bi <?= $icon ?> me-2"></i><?= e($label) ?></a>
        <?php endforeach; ?>
        <a class="nav-link" href="<?= url('index.php') ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>View Website</a>
      </nav>
      <hr class="border-light">
      <p class="small text-white-50 mb-2"><?= e($user['full_name']) ?><br><span class="badge bg-warning text-dark"><?= e(ucfirst($user['role'])) ?></span></p>
      <form method="post" action="<?= url('logout.php') ?>"><?= csrf_field() ?><button class="btn btn-gold btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</button></form>
    </aside>
    <main class="col-lg-10 p-4">
      <h1 class="h3 mb-3"><?= e($adminTitle ?? 'Dashboard') ?></h1>
      <?= flash_render() ?>
