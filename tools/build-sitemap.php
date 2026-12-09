<?php
$root = dirname(__DIR__);
require $root . '/config/site.php';
require $root . '/config/services.php';
require $root . '/config/zodiac.php';
require $root . '/config/blogs.php';

$domain = rtrim($site['domain'], '/');
$urls = [
    ['loc' => '/', 'pri' => '1.0', 'freq' => 'weekly'],
    ['loc' => '/about.php', 'pri' => '0.8', 'freq' => 'monthly'],
    ['loc' => '/contact.php', 'pri' => '0.9', 'freq' => 'monthly'],
    ['loc' => '/gallery.php', 'pri' => '0.5', 'freq' => 'monthly'],
    ['loc' => '/videos.php', 'pri' => '0.5', 'freq' => 'monthly'],
    ['loc' => '/testimonials.php', 'pri' => '0.6', 'freq' => 'monthly'],
    ['loc' => '/faq.php', 'pri' => '0.7', 'freq' => 'monthly'],
    ['loc' => '/services/index.php', 'pri' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/kundli/index.php', 'pri' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/pooja/index.php', 'pri' => '0.9', 'freq' => 'weekly'],
    ['loc' => '/horoscope/index.php', 'pri' => '0.8', 'freq' => 'daily'],
    ['loc' => '/horoscope/daily.php', 'pri' => '0.7', 'freq' => 'daily'],
    ['loc' => '/horoscope/weekly.php', 'pri' => '0.7', 'freq' => 'weekly'],
    ['loc' => '/horoscope/monthly.php', 'pri' => '0.7', 'freq' => 'monthly'],
    ['loc' => '/horoscope/yearly.php', 'pri' => '0.7', 'freq' => 'yearly'],
    ['loc' => '/blogs/index.php', 'pri' => '0.8', 'freq' => 'weekly'],
    ['loc' => '/privacy/index.php', 'pri' => '0.3', 'freq' => 'yearly'],
    ['loc' => '/terms/index.php', 'pri' => '0.3', 'freq' => 'yearly'],
];

foreach ($services as $slug => $svc) {
    $folder = $svc['folder'] ?? 'services';
    $urls[] = ['loc' => "/{$folder}/{$slug}.php", 'pri' => '0.8', 'freq' => 'monthly'];
}
foreach ($zodiac_signs as $slug => $z) {
    $urls[] = ['loc' => "/horoscope/zodiac/{$slug}.php", 'pri' => '0.6', 'freq' => 'weekly'];
}
foreach ($blogs as $slug => $b) {
    $urls[] = ['loc' => "/blogs/{$slug}.php", 'pri' => '0.6', 'freq' => 'monthly'];
}

$today = date('Y-m-d');
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
$xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    $xml .= "  <url>\n";
    $xml .= '    <loc>' . htmlspecialchars($domain . $u['loc']) . "</loc>\n";
    $xml .= "    <lastmod>{$today}</lastmod>\n";
    $xml .= '    <changefreq>' . $u['freq'] . "</changefreq>\n";
    $xml .= '    <priority>' . $u['pri'] . "</priority>\n";
    $xml .= "  </url>\n";
}
$xml .= "</urlset>\n";
file_put_contents($root . '/sitemap.xml', $xml);
echo 'Sitemap URLs: ' . count($urls) . "\n";
