<?php
/**
 * First-run setup: creates the first administrator. Works ONLY while the users table is empty,
 * so there is no default admin username/password. Afterwards it shows "not found".
 */
require_once __DIR__ . '/includes/auth.php';
$count = (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($count > 0) { http_response_code(404); exit('Not found.'); }

$errors = [];
$in = ['full_name' => '', 'username' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in = ['full_name' => post('full_name'), 'username' => post('username'), 'email' => post('email')];
    $pw = (string)($_POST['password'] ?? ''); $pw2 = (string)($_POST['password2'] ?? '');
    if ($in['full_name'] === '' || mb_strlen($in['full_name']) > 120) $errors[] = 'Enter your full name.';
    if (!preg_match('/^[A-Za-z0-9._-]{4,50}$/', $in['username'])) $errors[] = 'Username must be 4-50 letters, numbers or . _ -';
    if (in_array(strtolower($in['username']), ['admin', 'administrator', 'root', 'test', 'user', 'staff', 'webmaster'], true)) $errors[] = 'Choose a username that is not a common default (not admin, root, test...).';
    if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!strong_password($pw)) $errors[] = 'Password needs ' . PASSWORD_RULE . '.';
    if ($pw !== $pw2) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        db()->prepare("INSERT INTO users (full_name, username, email, password_hash, role, status) VALUES (?,?,?,?, 'administrator', 'active')")
            ->execute([$in['full_name'], $in['username'], $in['email'], password_hash($pw, PASSWORD_DEFAULT)]);
        flash('success', 'Administrator created. You can now log in.');
        redirect('login.php');
    }
}
$page = 'login'; $pageTitle = 'First-time Setup'; $noindex = true;
require __DIR__ . '/includes/header.php';
?>
<section class="login-wrap"><div class="container"><div class="row justify-content-center"><div class="col-md-8 col-lg-6">
  <div class="card login-card"><div class="card-body p-4 p-md-5">
    <h1 class="h3 text-center">Create the first administrator</h1>
    <p class="text-muted small text-center">This page only works once, while no accounts exist.</p>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" autocomplete="off"><?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="full_name" required value="<?= e($in['full_name']) ?>"></div>
      <div class="mb-3"><label class="form-label">Username (not "admin")</label><input class="form-control" name="username" required value="<?= e($in['username']) ?>"></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required value="<?= e($in['email']) ?>"></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required autocomplete="new-password"><div class="form-text">Use <?= e(PASSWORD_RULE) ?>.</div></div>
      <div class="mb-3"><label class="form-label">Confirm password</label><input type="password" class="form-control" name="password2" required autocomplete="new-password"></div>
      <div class="d-grid"><button class="btn btn-maroon btn-lg">Create administrator</button></div>
    </form>
  </div></div>
</div></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
