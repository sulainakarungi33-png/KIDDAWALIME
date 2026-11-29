<?php
require_once __DIR__ . '/includes/auth.php';
if (current_user()) { redirect('admin/index.php'); }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (attempt_login(post('login'), (string)($_POST['password'] ?? ''), isset($_POST['remember']), $error)) {
        redirect('admin/index.php');
    }
}
$page = 'login';
$pageTitle = 'Staff Login';
$noindex = true;
require __DIR__ . '/includes/header.php';
?>
<section class="login-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-5">
        <div class="card login-card"><div class="card-body p-4 p-md-5">
          <div class="text-center mb-4"><i class="bi bi-person-lock fs-1 text-maroon"></i><h2 class="h3">Staff Login</h2><p class="text-muted small mb-0">Authorised staff only.</p></div>
          <?= flash_render() ?>
          <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
          <form method="post" autocomplete="off">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label" for="login">Username or email</label>
              <div class="input-group"><input type="password" class="form-control" id="login" name="login" required autofocus autocomplete="off">
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#login" aria-label="Show or hide username"><i class="bi bi-eye"></i></button></div></div>
            <div class="mb-3"><label class="form-label" for="password">Password</label>
              <div class="input-group"><input type="password" class="form-control" id="password" name="password" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Show or hide password"><i class="bi bi-eye"></i></button></div></div>
            <div class="d-flex justify-content-between mb-3">
              <div class="form-check"><input class="form-check-input" type="checkbox" id="remember" name="remember"><label class="form-check-label" for="remember">Remember me</label></div>
              <a href="<?= url('forgot-password.php') ?>" class="small">Forgot password?</a>
            </div>
            <div class="d-grid"><button class="btn btn-maroon btn-lg">Login</button></div>
          </form>
        </div></div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
