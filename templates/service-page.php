<?php
/**
 * Template: Service / Pooja / Kundli Page — Local SEO + EEAT structure
 * Requires: $service_slug
 */
require_once __DIR__ . '/../includes/bootstrap.php';

$svc = aysr_get_service($service_slug);
if (!$svc) {
    header('Location: ' . aysr_url('404.php'));
    exit;
}

$folder = $svc['folder'] ?? 'services';
$seo = aysr_service_seo($service_slug, $svc);

$page_title = $seo['seo_title'];
$page_description = $seo['meta_description'];
$page_keywords = $seo['meta_keywords'];
$page_image = $svc['image'];
$page_image_alt = $seo['image_alt'];
$page_canonical = aysr_canonical($folder . '/' . $service_slug . '.php');
$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services', 'url' => 'services/index.php'],
    ['label' => $svc['category'], 'url' => $folder . '/index.php'],
    ['label' => $svc['title'], 'url' => ''],
];
$banner_title = $seo['h1'];
$banner_sub = 'Online & offline consultation · Greater Noida · Noida · Ghaziabad';
$banner_image = $svc['image'];
$faqs = $seo['faqs'];
$related = aysr_related_services($service_slug, 3);
$service_title_fixed = $svc['title'];
$schema_service = [
    'name' => $svc['title'],
    'description' => $seo['meta_description'],
];
$related_blogs = aysr_recent_blogs(3);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>

<!-- Introduction -->
<section class="section">
  <div class="container-ay">
    <div class="about-split">
      <div class="about-image reveal">
        <img
          src="<?= aysr_asset($svc['image']) ?>"
          alt="<?= htmlspecialchars($seo['image_alt']) ?>"
          title="<?= htmlspecialchars($seo['image_title']) ?>"
          loading="lazy"
          decoding="async"
        >
        <div class="frame"></div>
        <p class="text-muted" style="font-size:0.8rem;margin-top:0.75rem;"><?= htmlspecialchars($seo['image_caption']) ?> · Prefer WebP derivative in production CDN</p>
      </div>
      <div class="reveal">
        <p class="section-eyebrow"><?= htmlspecialchars($svc['category']) ?> · Vedic Guidance</p>
        <h2>About <?= htmlspecialchars($svc['title']) ?></h2>
        <?php foreach ($seo['intro_long'] as $para): ?>
          <p><?= htmlspecialchars($para) ?></p>
        <?php endforeach; ?>
        <p style="font-size:0.85rem;color:var(--text-muted);">Suggested URL: <code><?= htmlspecialchars($seo['slug_suggest']) ?></code></p>
        <div class="btn-group" style="margin-top:1.5rem;">
          <a href="<?= aysr_url('contact.php') ?>" class="btn btn-primary">Book Consultation</a>
          <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>?text=Namaste%2C%20I%20want%20<?= urlencode($svc['title']) ?>%20consultation" class="btn btn-outline" target="_blank" rel="noopener">WhatsApp</a>
          <a href="<?= aysr_url('about.php') ?>" class="btn btn-ghost" style="color:var(--maroon)!important;border-color:rgba(123,17,19,0.3);">About Guru Ji</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Benefits -->
<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Benefits</p>
      <h2 class="section-title">How <?= htmlspecialchars($svc['title']) ?> Can Help</h2>
    </div>
    <div class="benefit-grid reveal">
      <?php foreach ($svc['benefits'] as $b): ?>
        <div class="benefit-item"><span class="check">✓</span><span><?= htmlspecialchars($b) ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Who should -->
<section class="section">
  <div class="container-ay">
    <div class="reveal" style="max-width:800px;margin:0 auto;">
      <p class="section-eyebrow">Suitability</p>
      <h2 class="section-title">Who Should Take This Service</h2>
      <ul class="list-check">
        <?php foreach ($seo['who_should'] as $w): ?>
          <li><?= htmlspecialchars($w) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- Process -->
<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Transparent Process</p>
      <h2 class="section-title">How Consultation Works</h2>
      <p class="section-sub mx-auto">Online, phone, WhatsApp or offline by appointment — privacy respected throughout.</p>
    </div>
    <div class="process-steps reveal">
      <?php foreach ($svc['process'] as $step): ?>
        <div class="process-step card"><h3 style="font-size:1rem;"><?= htmlspecialchars($step) ?></h3></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Location content unique per city -->
<section class="section">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:2rem;">
      <h2 class="section-title"><?= htmlspecialchars($svc['title']) ?> Near You</h2>
    </div>
    <div class="grid-3">
      <?php foreach (aysr_all_locations() as $loc): ?>
        <article class="card card-body reveal">
          <h3 style="font-size:1.05rem;"><?= htmlspecialchars($svc['title']) ?> in <?= htmlspecialchars($loc['name']) ?></h3>
          <p class="text-muted" style="font-size:0.9rem;"><?= htmlspecialchars($loc['intro']) ?></p>
          <p style="font-size:0.88rem;"><?= htmlspecialchars($loc['body'][0]) ?></p>
          <p class="text-muted" style="font-size:0.8rem;"><?= htmlspecialchars($loc['cta']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Internal links strip -->
<section class="section-sm" style="background:var(--cream-dark);">
  <div class="container-ay" style="display:flex;flex-wrap:wrap;gap:0.75rem;justify-content:center;">
    <a href="<?= aysr_url('about.php') ?>" class="btn btn-outline btn-sm">About</a>
    <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-sm">Book Consultation</a>
    <a href="<?= aysr_url('blogs/index.php') ?>" class="btn btn-outline btn-sm">Related Blogs</a>
    <a href="<?= aysr_url('services/index.php') ?>" class="btn btn-outline btn-sm">All Services</a>
    <a href="<?= aysr_url('faq.php') ?>" class="btn btn-outline btn-sm">FAQs</a>
  </div>
</section>

<!-- FAQs -->
<section class="section">
  <div class="container-ay" style="max-width:840px;">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">FAQs</p>
      <h2 class="section-title">Frequently Asked Questions</h2>
    </div>
    <div class="reveal"><?php include __DIR__ . '/../components/faq.php'; ?></div>
  </div>
</section>

<!-- Related services -->
<?php if ($related): ?>
<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal"><h2 class="section-title">Related Services</h2></div>
    <div class="grid-3">
      <?php foreach ($related as $svc_slug => $rel): $svc = $rel; include __DIR__ . '/../components/service-card.php'; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Related blogs -->
<section class="section">
  <div class="container-ay">
    <div class="text-center reveal"><h2 class="section-title">Helpful Articles</h2></div>
    <div class="grid-3">
      <?php foreach ($related_blogs as $blog_slug => $blog): include __DIR__ . '/../components/blog-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<?php
$cta_title = 'Begin Your ' . $service_title_fixed . ' Consultation';
$cta_text = 'Speak with ' . $site['guru_name'] . ' for personalised guidance serving Greater Noida, Noida and Ghaziabad — online or offline.';
include __DIR__ . '/../components/cta.php';
include __DIR__ . '/../includes/footer.php';
?>
