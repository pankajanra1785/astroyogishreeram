<?php
/**
 * Navbar + Mobile Drawer
 */
$nav_items = [
    ['label' => 'Home', 'url' => 'index.php', 'key' => 'home', 'desktop' => true],
    ['label' => 'About', 'url' => 'about.php', 'key' => 'about', 'desktop' => true],
    ['label' => 'Services', 'url' => 'services/index.php', 'key' => 'services', 'desktop' => true],
    ['label' => 'Kundli', 'url' => 'kundli/index.php', 'key' => 'kundli', 'desktop' => true],
    ['label' => 'Pooja', 'url' => 'pooja/index.php', 'key' => 'pooja', 'desktop' => true],
    ['label' => 'Horoscope', 'url' => 'horoscope/index.php', 'key' => 'horoscope', 'desktop' => true],
    ['label' => 'Blogs', 'url' => 'blogs/index.php', 'key' => 'blogs', 'desktop' => true],
    ['label' => 'Gallery', 'url' => 'gallery.php', 'key' => 'gallery', 'desktop' => false],
    ['label' => 'Testimonials', 'url' => 'testimonials.php', 'key' => 'testimonials', 'desktop' => false],
    ['label' => 'Contact', 'url' => 'contact.php', 'key' => 'contact', 'desktop' => true],
];
// Inner pages: solid header. Homepage: transparent until scroll.
$header_class = 'site-header' . (!empty($header_transparent) ? ' is-transparent' : '');
?>
<header class="<?= $header_class ?>" id="siteHeader">
  <div class="container-ay header-inner">
    <a href="<?= aysr_url('index.php') ?>" class="brand-logo" aria-label="<?= htmlspecialchars($site['name']) ?> Home">
      <img
        class="brand-logo-img"
        src="<?= aysr_asset($site['logo']) ?>"
        srcset="<?= aysr_asset($site['logo_sm']) ?> 320w, <?= aysr_asset($site['logo']) ?> 480w, <?= aysr_asset($site['logo_2x']) ?> 900w"
        sizes="(max-width: 480px) 300px, (max-width: 1100px) 400px, 520px"
        alt="<?= htmlspecialchars($site['legal_name']) ?> Logo"
        width="520"
        height="128"
        decoding="async"
      >
    </a>

    <?php include __DIR__ . '/nav-links.php'; ?>

    <div class="header-actions">
      <a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>" class="btn btn-primary btn-sm header-btn-call">Call Now</a>
      <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-sm">Book Consultation</a>
      <button class="menu-toggle" type="button" aria-label="Open menu">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Drawer -->
<div class="mobile-drawer" aria-hidden="true">
  <div class="mobile-drawer-backdrop" data-close-drawer></div>
  <nav class="mobile-drawer-panel" aria-label="Mobile menu">
    <?php foreach ($nav_items as $item): ?>
      <a href="<?= aysr_url($item['url']) ?>" class="<?= aysr_active($item['key']) ?>" data-close-drawer><?= htmlspecialchars($item['label']) ?></a>
    <?php endforeach; ?>
    <div class="mobile-drawer-ctas">
      <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold mobile-drawer-btn" data-close-drawer>Book Consultation</a>
      <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>?text=Namaste%20Guru%20Ji%2C%20I%20would%20like%20to%20book%20a%20consultation." class="btn btn-primary mobile-drawer-btn" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </nav>
</div>
