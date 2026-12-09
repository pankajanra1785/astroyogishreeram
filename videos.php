<?php
require_once __DIR__ . '/includes/bootstrap.php';
$page_title = 'Videos | ' . $site['name'];
$page_description = 'Watch spiritual insights, pooja glimpses and guidance videos from ' . $site['guru_name'] . '.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Videos','url'=>'']];
$banner_title = 'Videos';
$banner_sub = 'Wisdom you can watch and feel';
$banner_image = 'assets/images/guru/guru-cosmic.jpg';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';
$videos = [
  ['img'=>'assets/images/guru/guru-cosmic.jpg','title'=>'Introduction to Vedic Astrology','sub'=>'Foundations of Jyotish'],
  ['img'=>'assets/images/guru/guru-temple.jpg','title'=>'Temple Blessings & Pooja','sub'=>'Sacred ritual atmosphere'],
  ['img'=>'assets/images/guru/guru-namaste.jpg','title'=>'Message from Guru Ji','sub'=>'Peace, clarity & faith'],
  ['img'=>'assets/images/guru/guru-cosmic.jpg','title'=>'Understanding Your Kundli','sub'=>'Beginner-friendly insights'],
];
?>
<section class="section">
  <div class="container-ay grid-2">
    <?php foreach ($videos as $v): ?>
      <div class="reveal">
        <div class="video-thumb">
          <img src="<?= aysr_asset($v['img']) ?>" alt="<?= htmlspecialchars($v['title']) ?>" loading="lazy">
          <div class="play"><span>▶</span></div>
        </div>
        <h3 style="margin-top:1rem;font-size:1.15rem;"><?= htmlspecialchars($v['title']) ?></h3>
        <p class="text-muted"><?= htmlspecialchars($v['sub']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/components/cta.php'; include __DIR__ . '/includes/footer.php'; ?>
