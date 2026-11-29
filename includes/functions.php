<?php
require_once __DIR__ . '/db.php';

/* ---------- Output / navigation helpers ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    if (CLEAN_URLS) {
        // pretty URLs for public pages: about.php -> about, index.php -> /
        $path = preg_replace('~^index\.php(?=$|\?)~', '', $path);
        if (!preg_match('~^(admin/|assets/|uploads/)~', $path)) { $path = preg_replace('~\.php(?=$|\?)~', '', $path); }
    }
    return BASE_URL . '/' . $path;
}
function slugify(string $s): string
{
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s), '-'));
    return $s !== '' ? mb_substr($s, 0, 80) : 'item';
}
function product_url(array $p): string
{
    return CLEAN_URLS ? url('product/' . (int)$p['product_id'] . '-' . slugify($p['product_name']))
                      : url('product.php?id=' . (int)$p['product_id']);
}
function article_url(array $a): string
{
    return CLEAN_URLS ? url('blog/' . $a['slug']) : url('article.php?slug=' . rawurlencode($a['slug']));
}
function site_origin(): string
{
    $https = !empty($_SERVER['HTTPS']) || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}
/** Password policy: at least 10 characters with upper case, lower case and a digit. */
function strong_password(string $p): bool
{
    return strlen($p) >= 10 && preg_match('/[a-z]/', $p) && preg_match('/[A-Z]/', $p) && preg_match('/\d/', $p);
}
const PASSWORD_RULE = 'at least 10 characters with upper case, lower case and a number';
/** Render article text: blank-line separated paragraphs, "## " lines become headings. */
function render_article(string $text): string
{
    $out = '';
    foreach (preg_split('/\R{2,}/', trim($text)) as $block) {
        $block = trim($block);
        if ($block === '') continue;
        $lines = preg_split('/\R/', $block);
        $buf = [];
        foreach ($lines as $ln) {
            if (strpos($ln, '## ') === 0) {
                if ($buf) { $out .= '<p>' . nl2br(e(implode("\n", $buf))) . '</p>'; $buf = []; }
                $out .= '<h2 class="h4 mt-4">' . e(substr($ln, 3)) . '</h2>';
            } else { $buf[] = $ln; }
        }
        if ($buf) { $out .= '<p>' . nl2br(e(implode("\n", $buf))) . '</p>'; }
    }
    return $out;
}
function redirect(string $path): void
{
    while (ob_get_level() > 0) { ob_end_clean(); } // drop any buffered page output
    header('Location: ' . url($path));
    exit;
}
function money($n): string { return 'UGX ' . number_format((float)$n, 0); }

/* ---------- Settings & content (all from MySQL) ---------- */
function settings(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT setting_name, setting_value FROM site_settings') as $r) {
            $cache[$r['setting_name']] = $r['setting_value'];
        }
    }
    return $cache;
}
function setting(string $name, string $default = ''): string
{
    $s = settings();
    return isset($s[$name]) && $s[$name] !== '' ? $s[$name] : $default;
}
function content(string $section): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT * FROM website_content') as $r) { $cache[$r['section_name']] = $r; }
    }
    return $cache[$section] ?? ['title' => '', 'content' => '', 'image' => null];
}
function pipe_list(string $s): array
{
    return array_values(array_filter(array_map('trim', explode('|', $s)), 'strlen'));
}

/* ---------- Images ---------- */
function img_url(?string $file, string $folder): string
{
    if ($file && is_file(UPLOAD_DIR . "/$folder/" . basename($file))) {
        return url("uploads/$folder/" . rawurlencode(basename($file)));
    }
    return url('assets/img/placeholder.svg');
}

/**
 * Validate, optimise and store an uploaded image. Returns [filename|null, error|null].
 * Checks real MIME type and size, resizes to max 1400px wide and recompresses (WebP/JPEG)
 * when the GD extension is available, and uses a random file name.
 */
function upload_image(array $file, string $folder): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) { return [null, null]; }
    if ($file['error'] !== UPLOAD_ERR_OK) { return [null, 'Image upload failed (error ' . (int)$file['error'] . ').']; }
    if ($file['size'] > MAX_UPLOAD_BYTES) { return [null, 'Image is larger than 3 MB.']; }
    $info = @getimagesize($file['tmp_name']);
    $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($allowed[$info[2]])) { return [null, 'Only JPG, PNG, WEBP or GIF images are allowed.']; }
    $dir = UPLOAD_DIR . "/$folder";
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }
    $base = bin2hex(random_bytes(10));
    $type = $info[2];

    $loaders = [IMAGETYPE_JPEG => 'imagecreatefromjpeg', IMAGETYPE_PNG => 'imagecreatefrompng', IMAGETYPE_WEBP => 'imagecreatefromwebp'];
    if ($type !== IMAGETYPE_GIF && function_exists('imagecreatetruecolor') && isset($loaders[$type]) && function_exists($loaders[$type])) {
        $src = @$loaders[$type]($file['tmp_name']);
        if ($src) {
            $w = imagesx($src); $h = imagesy($src);
            $maxW = 1400;
            if ($w > $maxW) {
                $nh = (int)round($h * $maxW / $w);
                $dst = imagecreatetruecolor($maxW, $nh);
                imagealphablending($dst, false); imagesavealpha($dst, true);
                imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 255, 255, 255, 127));
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxW, $nh, $w, $h);
                imagedestroy($src); $src = $dst;
            } else { imagepalettetotruecolor($src); imagealphablending($src, false); imagesavealpha($src, true); }
            if (function_exists('imagewebp')) { $name = "$base.webp"; $ok = imagewebp($src, "$dir/$name", 80); }
            elseif ($type === IMAGETYPE_PNG) { $name = "$base.png"; $ok = imagepng($src, "$dir/$name", 8); }
            else { $name = "$base.jpg"; $ok = imagejpeg($src, "$dir/$name", 82); }
            imagedestroy($src);
            if ($ok) { return [$name, null]; }
        }
    }
    $name = "$base." . $allowed[$type];
    if (!move_uploaded_file($file['tmp_name'], "$dir/$name")) { return [null, 'Could not save the uploaded image.']; }
    return [$name, null];
}
function delete_image(?string $file, string $folder): void
{
    if ($file) { $p = UPLOAD_DIR . "/$folder/" . basename($file); if (is_file($p)) { @unlink($p); } }
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
    if (!$ok) { http_response_code(419); exit('Security token invalid or expired. Go back, refresh the page and try again.'); }
}

/* ---------- Flash messages ---------- */
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flash_render(): string
{
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) {
        $out .= '<div class="alert alert-' . e($t) . ' alert-dismissible fade show" role="alert">' . e($m)
              . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    unset($_SESSION['flash']);
    return $out;
}

/* ---------- Input helpers ---------- */
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }
/** Email the bakery when a new order/enquiry arrives. Silent if the server cannot send mail (e.g. localhost). */
function notify_staff(string $subject, string $body, string $replyTo = ''): void
{
    $to = setting('email');
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) { return; }
    $clean = static fn(string $s): string => trim(preg_replace('/[\r\n]+/', ' ', $s));
    $headers = 'Content-Type: text/plain; charset=UTF-8';
    if (filter_var($replyTo, FILTER_VALIDATE_EMAIL)) { $headers .= "\r\nReply-To: " . $replyTo; }
    @mail($to, '=?UTF-8?B?' . base64_encode($clean($subject)) . '?=', $body, $headers);
}
function availability_label(string $a): string
{
    return ['available' => 'Available', 'out_of_stock' => 'Out of stock', 'made_to_order' => 'Made to order'][$a] ?? $a;
}
