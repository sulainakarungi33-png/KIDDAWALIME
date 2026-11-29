<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: text/plain; charset=utf-8');
$base = site_origin() . BASE_URL;
echo "User-agent: *\n";
echo "Disallow: " . BASE_URL . "/admin/\n";
echo "Disallow: " . BASE_URL . "/login\n";
echo "Disallow: " . BASE_URL . "/setup\n";
echo "Disallow: " . BASE_URL . "/includes/\n";
echo "Allow: " . BASE_URL . "/uploads/\n\n";
echo "Sitemap: " . $base . "/sitemap.xml\n";
