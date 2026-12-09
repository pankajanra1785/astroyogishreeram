<?php
/**
 * Page Banner
 * Expects: $banner_title, optional $banner_sub, $banner_image, $breadcrumb
 */
if (!isset($banner_title)) $banner_title = $page_title ?? $site['name'];
if (!isset($banner_sub)) $banner_sub = '';
if (!isset($banner_image)) $banner_image = 'assets/images/guru/guru-cosmic.jpg';
?>
<section class="page-banner">
  <div class="page-banner-bg">
    <img src="<?= aysr_asset($banner_image) ?>" alt="" loading="eager" decoding="async">
  </div>
  <div class="container-ay">
    <?php include __DIR__ . '/breadcrumb.php'; ?>
    <h1><?= htmlspecialchars($banner_title) ?></h1>
    <?php if ($banner_sub): ?>
      <p><?= htmlspecialchars($banner_sub) ?></p>
    <?php endif; ?>
  </div>
</section>
