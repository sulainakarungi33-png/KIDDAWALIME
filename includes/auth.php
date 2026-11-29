<?php
require_once __DIR__ . '/functions.php';

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) { return null; }
    static $u = false;
    if ($u === false) {
        $st = db()->prepare('SELECT user_id, full_name, username, email, role, status FROM users WHERE user_id = ?');
        $st->execute([$_SESSION['user_id']]);
        $u = $st->fetch() ?: null;
        if ($u && $u['status'] !== 'active') { $u = null; }
    }
    return $u;
}

/** Block access unless logged in (and optionally an administrator). */
function require_login(bool $adminOnly = false): array
{
    $u = current_user();
    if (!$u) { $_SESSION = []; redirect('login.php'); }
    if ($adminOnly && $u['role'] !== 'administrator') {
        http_response_code(403);
        flash('danger', 'That section is for administrators only.');
        redirect('admin/index.php');
    }
    return $u;
}

/** Client IP (REMOTE_ADDR only; forwarded headers can be spoofed). */
function client_ip(): string { return substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45); }

/** Too many failed logins from this IP or for this account in the last 15 minutes? */
function login_locked(string $login): bool
{
    $st = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE attempted_at > (NOW() - INTERVAL 15 MINUTE) AND (ip_address = ? OR login_name = ?)');
    $st->execute([client_ip(), mb_strtolower($login)]);
    return (int)$st->fetchColumn() >= 5;
}

/** Returns true on success. Failed attempts are stored in MySQL and lock out after 5 in 15 minutes. */
function attempt_login(string $login, string $password, bool $remember, ?string &$error): bool
{
    $now = time();
    if (login_locked($login)) {
        $error = 'Too many failed attempts. Please wait 15 minutes and try again.';
        return false;
    }
    $st = db()->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
    $st->execute([$login, $login]);
    $u = $st->fetch();

    // Always run a hash check so timing is similar whether or not the user exists
    $hash = $u['password_hash'] ?? '$2y$10$usesomesillystringforsalt.invalidinvalidinvalidinvalidinva';
    $passOk = password_verify($password, $hash);
    $valid = $passOk && $u && $u['status'] === 'active';

    if (!$valid) {
        db()->prepare('INSERT INTO login_attempts (ip_address, login_name) VALUES (?,?)')->execute([client_ip(), mb_strtolower(mb_substr($login, 0, 150))]);
        $error = ($u && $passOk && $u['status'] === 'inactive')
            ? 'This account is deactivated. Contact an administrator.'
            : 'Invalid username/email or password.';
        return false;
    }

    db()->prepare('DELETE FROM login_attempts WHERE ip_address = ? OR login_name = ?')->execute([client_ip(), mb_strtolower($login)]);
    db()->exec('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');
    if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
        db()->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $u['user_id']]);
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$u['user_id'];
    if ($remember) {
        setcookie(session_name(), session_id(), [
            'expires' => $now + 30 * 24 * 3600, 'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax',
        ]);
    }
    return true;
}

function do_logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
