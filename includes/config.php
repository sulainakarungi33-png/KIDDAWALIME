<?php
/**
 * Kidawalime Bakery - configuration
 * Edit the DB_* values if your WampServer MySQL user/password differ.
 */
define('DB_HOST', 'localhost:3308');
define('DB_NAME', 'kidawalime_bakery_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // WampServer default is an empty password

define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_PATH . '/uploads');
define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024); // 3 MB

// Auto-detect the URL path of the project folder (e.g. /kidawalime-bakery)
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: '') : '';
$rootNorm = str_replace('\\', '/', ROOT_PATH);
define('BASE_URL', ($docRoot !== '' && strpos($rootNorm, $docRoot) === 0)
    ? rtrim(substr($rootNorm, strlen($docRoot)), '/') : '');

// Clean URLs (/about, /product/3-white-bread) need mod_rewrite + the root .htaccess.
// Off on localhost so WampServer works without extra setup; on a live server it is on.
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('CLEAN_URLS', !preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/i', $host));

// Security headers
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; "
        . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; "
        . "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net; "
        . "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; "
        . "frame-src https://www.google.com; form-action 'self'; base-uri 'self'; frame-ancestors 'self'");
    if (!empty($_SERVER['HTTPS'])) { header('Strict-Transport-Security: max-age=31536000'); }
    header_remove('X-Powered-By');
}

// Secure session settings
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.gc_maxlifetime', (string)(30 * 24 * 3600));
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Africa/Kampala');
