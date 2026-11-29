<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'login';
$pageTitle = 'Forgot Password';
$noindex = true;
require __DIR__ . '/includes/header.php';
?>
<section class="login-wrap">
  <div class="container"><div class="row justify-content-center"><div class="col-md-7 col-lg-5">
    <div class="card login-card"><div class="card-body p-4 p-md-5 text-center">
      <i class="bi bi-key fs-1 text-maroon"></i>
      <h2 class="h3">Forgot your password?</h2>
      <p>For security, staff passwords are reset by a Kidawalime Bakery administrator. Please contact your administrator and ask them to reset your password in <strong>Dashboard &rarr; Manage Staff</strong>. You will then be given a temporary password.</p>
      <a class="btn btn-maroon rounded-pill px-4" href="<?= url('login.php') ?>">Back to login</a>
    </div></div>
  </div></div></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
