<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/xml; charset=utf-8');
$origin = site_origin();
$urls = [];
foreach (['index.php', 'about.php', 'products.php', 'order.php', 'blog.php', 'contact.php'] as $pg) {
    $urls[] = [$origin . url($pg), null];
}
foreach (db()->query('SELECT product_id, product_name, updated_at FROM products ORDER BY product_id') as $p) {
    $urls[] = [$origin . product_url($p), $p['updated_at']];
}
foreach (db()->query("SELECT slug, updated_at FROM articles WHERE status='published' ORDER BY article_id") as $a) {
    $urls[] = [$origin . article_url($a), $a['updated_at']];
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $mod]) {
    echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1) . '</loc>';
    if ($mod) echo '<lastmod>' . date('c', strtotime($mod)) . '</lastmod>';
    echo "</url>\n";
}
echo '</urlset>';
