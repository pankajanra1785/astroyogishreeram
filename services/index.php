<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$page_title = 'All Services | ' . $site['name'];
$page_description = 'Explore Vedic astrology services — Kundli, career, love, Vastu, numerology, gemstones, consultations and more.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Services','url'=>'']];
$banner_title = 'Our Services';
$banner_sub = 'Premium guidance for every chapter of life';
$banner_image = 'assets/images/guru/guru-cosmic.jpg';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';

$categories = [];
foreach ($services as $slug => $svc) {
  if (($svc['folder'] ?? '') === 'pooja') continue; // shown on pooja index primarily, but include astrology/remedies here
  $categories[$svc['category']][$slug] = $svc;
}
?>
<section class="section">
  <div class="container-ay">
    <?php foreach ($categories as $cat => $items): ?>
      <div style="margin-bottom:3rem;" class="reveal">
        <h2 class="section-title" style="font-size:1.5rem;"><?= htmlspecialchars($cat) ?></h2>
        <div class="grid-3" style="margin-top:1.25rem;">
          <?php foreach ($items as $svc_slug => $svc): include __DIR__ . '/../components/service-card.php'; endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/../components/cta.php'; include __DIR__ . '/../includes/footer.php'; ?>
