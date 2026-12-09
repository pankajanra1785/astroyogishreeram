<?php
require_once __DIR__ . '/includes/bootstrap.php';
$page_title = 'Gallery | ' . $site['name'];
$page_description = 'Explore photos from temple visits, poojas, consultations and spiritual moments with ' . $site['guru_name'] . '.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Gallery','url'=>'']];
$banner_title = 'Gallery';
$banner_sub = 'Sacred moments, blessings and divine presence';
$banner_image = 'assets/images/guru/guru-temple.jpg';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';

$tabs = [
  'all' => 'All',
  'poojas' => 'Poojas',
  'temple' => 'Temple Visits',
  'events' => 'Events',
  'meetings' => 'Client Meetings',
];
$items = [
  ['cat'=>'poojas','img'=>'assets/images/guru/guru-temple.jpg','cap'=>'Sacred Pooja'],
  ['cat'=>'temple','img'=>'assets/images/guru/guru-temple.jpg','cap'=>'Temple Sanctum'],
  ['cat'=>'events','img'=>'assets/images/guru/guru-cosmic.jpg','cap'=>'Spiritual Gathering'],
  ['cat'=>'meetings','img'=>'assets/images/guru/guru-namaste.jpg','cap'=>'Blessing Session'],
  ['cat'=>'poojas','img'=>'assets/images/guru/guru-namaste.jpg','cap'=>'Ritual Offering'],
  ['cat'=>'temple','img'=>'assets/images/guru/guru-cosmic.jpg','cap'=>'Divine Atmosphere'],
  ['cat'=>'events','img'=>'assets/images/guru/guru-temple.jpg','cap'=>'Community Seva'],
  ['cat'=>'meetings','img'=>'assets/images/guru/guru-cosmic.jpg','cap'=>'Guidance Moment'],
  ['cat'=>'poojas','img'=>'assets/images/guru/guru-cosmic.jpg','cap'=>'Navgraha Energy'],
];
?>

<section class="section">
  <div class="container-ay" data-tabs>
    <div class="tabs reveal">
      <?php $first=true; foreach ($tabs as $id => $label): ?>
        <button type="button" class="tab-btn<?= $first?' is-active':'' ?>" data-tab="<?= $id ?>"><?= htmlspecialchars($label) ?></button>
      <?php $first=false; endforeach; ?>
    </div>
    <?php foreach ($tabs as $id => $label): ?>
      <div class="tab-panel<?= $id==='all'?' is-active':'' ?>" data-panel="<?= $id ?>">
        <div class="gallery-grid">
          <?php foreach ($items as $g):
            if ($id !== 'all' && $g['cat'] !== $id) continue;
          ?>
            <div class="gallery-item">
              <img src="<?= aysr_asset($g['img']) ?>" alt="<?= htmlspecialchars($g['cap']) ?>" loading="lazy">
              <div class="cap"><?= htmlspecialchars($g['cap']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/components/cta.php'; include __DIR__ . '/includes/footer.php'; ?>
