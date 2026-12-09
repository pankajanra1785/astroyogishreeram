<?php
/**
 * SEO Meta Tags, Open Graph, Twitter Cards, Geo, Canonical
 */
$og_img_path = $page_image ?? $site['og_image'];
$og_img = (str_starts_with($og_img_path, 'http') ? $og_img_path : (rtrim($site['domain'], '/') . '/' . ltrim($og_img_path, '/')));
$canon = !empty($page_canonical) ? $page_canonical : (rtrim($site['domain'], '/') . preg_replace('#^/yogi#', '', $_SERVER['REQUEST_URI'] ?? '/'));
$og_type = $page_og_type ?? 'website';
$robots = $page_robots ?? 'index, follow, max-image-preview:large';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?= htmlspecialchars($page_title) ?></title>
<meta name="description" content="<?= htmlspecialchars($page_description) ?>">
<meta name="keywords" content="<?= htmlspecialchars($page_keywords) ?>">
<meta name="author" content="<?= htmlspecialchars($site['guru_name']) ?>">
<meta name="robots" content="<?= htmlspecialchars($robots) ?>">
<meta name="geo.region" content="IN-UP">
<meta name="geo.placename" content="Greater Noida, Noida, Ghaziabad">
<meta name="geo.position" content="<?= htmlspecialchars($site['geo']['lat'] . ';' . $site['geo']['lng']) ?>">
<meta name="ICBM" content="<?= htmlspecialchars($site['geo']['lat'] . ', ' . $site['geo']['lng']) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canon) ?>">
<link rel="manifest" href="<?= aysr_asset('manifest.json') ?>">
<meta name="theme-color" content="#7B1113">
<meta name="msapplication-config" content="<?= aysr_asset('browserconfig.xml') ?>">

<!-- Open Graph -->
<meta property="og:type" content="<?= htmlspecialchars($og_type) ?>">
<meta property="og:site_name" content="<?= htmlspecialchars($site['brand']) ?>">
<meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($page_description) ?>">
<meta property="og:image" content="<?= htmlspecialchars($og_img) ?>">
<meta property="og:image:alt" content="<?= htmlspecialchars($page_image_alt ?? $site['brand'] . ' — Vedic Astrology Greater Noida') ?>">
<meta property="og:url" content="<?= htmlspecialchars($canon) ?>">
<meta property="og:locale" content="en_IN">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($page_title) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($page_description) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($og_img) ?>">

<!-- Favicon -->
<link rel="icon" type="image/png" href="<?= aysr_asset($site['favicon']) ?>">
<link rel="apple-touch-icon" href="<?= aysr_asset($site['favicon']) ?>">

<?php include __DIR__ . '/schema.php'; ?>
