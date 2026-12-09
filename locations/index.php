<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$page_title = 'Astrology Service Areas | Greater Noida, Noida & Ghaziabad | AstroYogiShreeRam';
$page_description = 'AstroYogiShreeRam serves Greater Noida, Noida and Ghaziabad with Vedic astrology, Kundli, Vastu and pooja consultations — online and offline.';
$page_keywords = 'Astrologer Greater Noida, Astrologer Noida, Astrologer Ghaziabad, Local Astrology NCR, Vedic Consultation NCR';
$page_canonical = aysr_canonical('locations/index.php');
$page_image = 'assets/images/guru/guru-namaste.jpg';

$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Locations', 'url' => ''],
];
$banner_title = 'Service Areas';
$banner_sub = 'Greater Noida • Noida • Ghaziabad — local presence with online convenience';
$banner_image = 'assets/images/guru/guru-temple.jpg';

include dirname(__DIR__) . '/includes/header.php';
include dirname(__DIR__) . '/includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay">
    <div class="text-center reveal" style="max-width:720px;margin:0 auto 2.5rem;">
      <h1 class="section-title">Astrology Across Greater Noida, Noida &amp; Ghaziabad</h1>
      <p class="section-sub">Choose your city to explore local guidance options with <?= htmlspecialchars($site['guru_name']) ?>.</p>
    </div>
    <div class="grid-3">
      <?php foreach (aysr_all_locations() as $key => $loc): ?>
        <article class="card card-body reveal hover-lift">
          <h2 style="font-size:1.2rem;color:var(--maroon);"><?= htmlspecialchars($loc['heading']) ?></h2>
          <p class="text-muted" style="font-size:0.92rem;"><?= htmlspecialchars($loc['intro']) ?></p>
          <p class="text-muted" style="font-size:0.8rem;"><strong>Nearby:</strong> <?= htmlspecialchars(implode(', ', $loc['nearby'])) ?></p>
          <a href="<?= aysr_url('locations/' . $key . '.php') ?>" class="btn btn-outline btn-sm" style="margin-top:1rem;">Explore <?= htmlspecialchars($loc['name']) ?></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
include dirname(__DIR__) . '/components/cta.php';
include dirname(__DIR__) . '/includes/footer.php';
