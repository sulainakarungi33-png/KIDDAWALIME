<?php
$adminOnly = true; $adminPage = 'staff'; $adminTitle = 'Manage Staff';
require __DIR__ . '/_top.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['user_id'] ?? 0);
    $me = (int)$user['user_id'];
    try {
        if ($action === 'create' || $action === 'edit') {
            $full = post('full_name'); $uname = post('username'); $email = post('email');
            $role = post('role') === 'administrator' ? 'administrator' : 'staff';
            $status = post('status') === 'inactive' ? 'inactive' : 'active';
            $pw = (string)($_POST['password'] ?? '');
            $bad = $full === '' || mb_strlen($full) > 120 || !preg_match('/^[A-Za-z0-9._-]{3,50}$/', $uname) || !filter_var($email, FILTER_VALIDATE_EMAIL);
            if ($bad) { flash('danger', 'Check the details: name required, username 3-50 letters/numbers/._- and a valid email.'); }
            elseif ($action === 'create') {
                if (!strong_password($pw)) { flash('danger', 'Password needs ' . PASSWORD_RULE . '.'); }
                else {
                    db()->prepare('INSERT INTO users (full_name, username, email, password_hash, role, status) VALUES (?,?,?,?,?,?)')
                        ->execute([$full, $uname, $email, password_hash($pw, PASSWORD_DEFAULT), $role, $status]);
                    flash('success', 'Staff account created.');
                }
            } else {
                if ($id === $me && ($role !== 'administrator' || $status !== 'active')) { flash('danger', 'You cannot demote or deactivate your own account.'); }
                else {
                    db()->prepare('UPDATE users SET full_name=?, username=?, email=?, role=?, status=? WHERE user_id=?')->execute([$full, $uname, $email, $role, $status, $id]);
                    if ($pw !== '') {
                        if (strong_password($pw)) { db()->prepare('UPDATE users SET password_hash=? WHERE user_id=?')->execute([password_hash($pw, PASSWORD_DEFAULT), $id]); }
                        else { flash('danger', 'Details saved, but the new password was too weak (needs ' . PASSWORD_RULE . ').'); redirect('admin/staff.php'); }
                    }
                    flash('success', 'Staff account updated.');
                }
            }
        } elseif ($action === 'delete') {
            if ($id === $me) { flash('danger', 'You cannot delete your own account.'); }
            else { db()->prepare('DELETE FROM users WHERE user_id=?')->execute([$id]); flash('success', 'Account deleted.'); }
        }
    } catch (PDOException $e) {
        flash('danger', $e->getCode() === '23000' ? 'That username or email is already in use.' : 'Database error.');
    }
    redirect('admin/staff.php');
}
$users = db()->query('SELECT * FROM users ORDER BY role, full_name')->fetchAll();
?>
<div class="alert alert-info small"><strong>Roles:</strong> Administrators have full access. Staff can manage products, customer orders, enquiries and blog articles (categories, website content, the homepage slider and staff accounts are administrator-only). To reset a password, enter a new one in the row and press Save.</div>
<div class="card border-0 shadow-sm mb-4"><div class="card-body"><h2 class="h5">Create account</h2>
  <form method="post" class="row g-2"><?= csrf_field() ?><input type="hidden" name="action" value="create">
    <div class="col-md-3"><input class="form-control" name="full_name" placeholder="Full name" required></div>
    <div class="col-md-2"><input class="form-control" name="username" placeholder="Username" required></div>
    <div class="col-md-3"><input type="email" class="form-control" name="email" placeholder="Email" required></div>
    <div class="col-md-2"><input type="password" class="form-control" name="password" placeholder="Password" autocomplete="new-password" required></div>
    <div class="col-md-1"><select class="form-select" name="role"><option value="staff">Staff</option><option value="administrator">Admin</option></select></div>
    <div class="col-md-1 d-grid"><button class="btn btn-maroon">Create</button></div>
  </form></div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-admin align-middle mb-0">
  <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>New password</th><th></th></tr></thead><tbody>
  <?php foreach ($users as $u): ?>
    <tr><td class="d-none"><form id="u<?= (int)$u['user_id'] ?>" method="post"><?= csrf_field() ?><input type="hidden" name="user_id" value="<?= (int)$u['user_id'] ?>"></form></td>
      <td><input form="u<?= (int)$u['user_id'] ?>" class="form-control form-control-sm" name="full_name" value="<?= e($u['full_name']) ?>" required></td>
      <td><input form="u<?= (int)$u['user_id'] ?>" class="form-control form-control-sm" name="username" value="<?= e($u['username']) ?>" required></td>
      <td><input form="u<?= (int)$u['user_id'] ?>" type="email" class="form-control form-control-sm" name="email" value="<?= e($u['email']) ?>" required></td>
      <td><select form="u<?= (int)$u['user_id'] ?>" class="form-select form-select-sm" name="role"><option value="staff" <?= $u['role'] === 'staff' ? 'selected' : '' ?>>Staff</option><option value="administrator" <?= $u['role'] === 'administrator' ? 'selected' : '' ?>>Administrator</option></select></td>
      <td><select form="u<?= (int)$u['user_id'] ?>" class="form-select form-select-sm" name="status"><option value="active" <?= $u['status'] === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $u['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></td>
      <td><input form="u<?= (int)$u['user_id'] ?>" type="password" class="form-control form-control-sm" name="password" placeholder="(unchanged)" autocomplete="new-password"></td>
      <td class="text-end text-nowrap"><button form="u<?= (int)$u['user_id'] ?>" class="btn btn-sm btn-outline-maroon" name="action" value="edit">Save</button>
        <button form="u<?= (int)$u['user_id'] ?>" class="btn btn-sm btn-outline-danger" name="action" value="delete" data-confirm-click="Delete this account?"><i class="bi bi-trash"></i></button></td>
    </tr>
  <?php endforeach; ?></tbody></table></div></div>
<?php require __DIR__ . '/_bottom.php'; ?>
