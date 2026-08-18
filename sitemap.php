<?php
header("Content-Type: text/xml;charset=UTF-8");
require_once 'data/projects.php';

$domain = 'https://monkeypunchfilms.com';
$date = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

$pages = ['/', '/about', '/portfolio'];
foreach ($pages as $page) {
    echo "  <url>\n";
    echo "    <loc>{$domain}{$page}</loc>\n";
    echo "    <lastmod>{$date}</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>" . ($page == '/' ? '1.0' : '0.8') . "</priority>\n";
    echo "  </url>\n";
}

foreach ($projects as $project) {
    echo "  <url>\n";
    echo "    <loc>{$domain}/work/{$project['id']}</loc>\n";
    echo "    <lastmod>{$date}</lastmod>\n";
    echo "    <changefreq>monthly</changefreq>\n";
    echo "    <priority>0.6</priority>\n";
    echo "  </url>\n";
}

echo '</urlset>';
