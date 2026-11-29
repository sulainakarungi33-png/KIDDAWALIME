<?php
$adminPage = 'password'; $adminTitle = 'Change My Password';
require __DIR__ . '/_top.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $current = (string)($_POST['current_password'] ?? '');
    $new     = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    $st = db()->prepare('SELECT password_hash FROM users WHERE user_id = ?');
    $st->execute([$user['user_id']]);
    $hash = (string)$st->fetchColumn();

    if (login_locked('pwchange-' . $user['user_id'])) {
        $errors[] = 'Too many wrong attempts. Please wait 15 minutes and try again.';
    } else {
        if (!password_verify($current, $hash)) {
            db()->prepare('INSERT INTO login_attempts (ip_address, login_name) VALUES (?,?)')->execute([client_ip(), 'pwchange-' . $user['user_id']]);
            $errors[] = 'Your current password is incorrect.';
        }
        if (!strong_password($new)) $errors[] = 'New password needs ' . PASSWORD_RULE . '.';
        if ($new !== $confirm) $errors[] = 'The new passwords do not match.';
        if ($current !== '' && $new === $current) $errors[] = 'The new password must be different from the current one.';
    }

    if (!$errors) {
        db()->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['user_id']]);
        db()->prepare('DELETE FROM login_attempts WHERE login_name = ?')->execute(['pwchange-' . $user['user_id']]);
        session_regenerate_id(true);
        flash('success', 'Your password has been changed.');
        redirect('admin/change-password.php');
    }
}
?>
<div class="row"><div class="col-md-8 col-lg-5">
  <div class="card border-0 shadow-sm"><div class="card-body p-4">
    <p class="text-muted small">Logged in as <strong><?= e($user['username']) ?></strong>. Passwords need <?= e(PASSWORD_RULE) ?>.</p>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" autocomplete="off"><?= csrf_field() ?>
      <?php foreach (['current_password' => 'Current password', 'new_password' => 'New password', 'confirm_password' => 'Confirm new password'] as $n => $label): ?>
        <div class="mb-3"><label class="form-label" for="<?= $n ?>"><?= $label ?></label>
          <div class="input-group"><input type="password" class="form-control" id="<?= $n ?>" name="<?= $n ?>" required autocomplete="<?= $n === 'current_password' ? 'current-password' : 'new-password' ?>">
            <button class="btn btn-outline-secondary" type="button" data-toggle-password="#<?= $n ?>" aria-label="Show or hide"><i class="bi bi-eye"></i></button></div></div>
      <?php endforeach; ?>
      <button class="btn btn-maroon">Change password</button>
    </form>
  </div></div>
</div></div>
<?php require __DIR__ . '/_bottom.php'; ?>
