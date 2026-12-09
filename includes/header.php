<?php
/**
 * Global Header — sticky glass morphism
 * Set $header_transparent = true on hero pages
 */
if (!isset($header_transparent)) $header_transparent = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/seo.php'; ?>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Swiper -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<!-- Main CSS -->
<link rel="stylesheet" href="<?= aysr_asset('assets/css/main.css') ?>?v=3">
<link rel="stylesheet" href="<?= aysr_asset('assets/css/chakra.css') ?>?v=3">
</head>
<body class="has-bottom-nav <?= htmlspecialchars($body_class) ?>">

<!-- Premium Loading Screen -->
<div id="preloader" aria-hidden="true">
  <img src="<?= aysr_asset($site['logo']) ?>" srcset="<?= aysr_asset($site['logo']) ?> 1x, <?= aysr_asset($site['logo_2x']) ?> 2x" alt="<?= htmlspecialchars($site['name']) ?>" class="preloader-logo" width="180" height="auto">
  <div class="preloader-bar"><span></span></div>
</div>

<div class="mouse-glow" aria-hidden="true"></div>

<?php include __DIR__ . '/navbar.php'; ?>
