<?php
require_once __DIR__ . '/includes/auth.php';
// Logout must be a POST with a valid CSRF token so other sites can't log users out.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    do_logout();
    session_start();
    flash('success', 'You have been logged out.');
}
redirect('login.php');
