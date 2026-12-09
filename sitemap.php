<?php
require_once __DIR__ . '/includes/bootstrap.php';
$page_title = 'Sitemap | ' . $site['name'];
$page_description = 'HTML sitemap for AstroYogiShreeRam.com';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Sitemap','url'=>'']];
$banner_title = 'Sitemap';
$banner_sub = 'Find every page on the website';
$banner_image = 'assets/images/guru/guru-namaste.jpg';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay grid-3">
    <div>
      <h3>Main</h3>
      <div class="sidebar-list">
        <a href="<?= aysr_url('index.php') ?>">Home</a>
        <a href="<?= aysr_url('about.php') ?>">About</a>
        <a href="<?= aysr_url('contact.php') ?>">Contact</a>
        <a href="<?= aysr_url('gallery.php') ?>">Gallery</a>
        <a href="<?= aysr_url('videos.php') ?>">Videos</a>
        <a href="<?= aysr_url('testimonials.php') ?>">Testimonials</a>
        <a href="<?= aysr_url('faq.php') ?>">FAQs</a>
        <a href="<?= aysr_url('search.php') ?>">Search</a>
        <a href="<?= aysr_url('locations/index.php') ?>">Service Areas</a>
        <?php foreach (aysr_all_locations() as $key => $loc): ?>
          <a href="<?= aysr_url('locations/' . $key . '.php') ?>">Astrologer in <?= htmlspecialchars($loc['name']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <div>
      <h3>Services</h3>
      <div class="sidebar-list">
        <?php foreach ($services as $slug => $svc): ?>
          <a href="<?= aysr_url(($svc['folder']??'services').'/'.$slug.'.php') ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <div>
      <h3>Horoscope & Blog</h3>
      <div class="sidebar-list">
        <a href="<?= aysr_url('horoscope/index.php') ?>">Horoscope Home</a>
        <?php foreach ($horoscope_types as $slug => $h): ?>
          <a href="<?= aysr_url('horoscope/'.$slug.'.php') ?>"><?= htmlspecialchars($h['title']) ?></a>
        <?php endforeach; ?>
        <?php foreach ($zodiac_signs as $slug => $z): ?>
          <a href="<?= aysr_url('horoscope/zodiac/'.$slug.'.php') ?>"><?= htmlspecialchars($z['title']) ?></a>
        <?php endforeach; ?>
        <a href="<?= aysr_url('blogs/index.php') ?>">All Blogs</a>
        <?php foreach ($blogs as $slug => $b): ?>
          <a href="<?= aysr_url('blogs/'.$slug.'.php') ?>"><?= htmlspecialchars($b['title']) ?></a>
        <?php endforeach; ?>
        <a href="<?= aysr_url('privacy/index.php') ?>">Privacy</a>
        <a href="<?= aysr_url('terms/index.php') ?>">Terms</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
