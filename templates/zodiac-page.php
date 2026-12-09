<?php
/**
 * Template: Zodiac Sign Page
 * Requires: $zodiac_slug
 */
require_once __DIR__ . '/../includes/bootstrap.php';

$z = aysr_get_zodiac($zodiac_slug);
if (!$z) {
    header('Location: ' . aysr_url('404.php'));
    exit;
}

$page_title = $z['title'] . ' Horoscope (' . $z['sanskrit'] . ') | ' . $site['name'];
$page_description = $z['overview'];
$page_keywords = $z['title'] . ', ' . $z['sanskrit'] . ', horoscope, rasifal, vedic astrology';
$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Horoscope', 'url' => 'horoscope/index.php'],
    ['label' => $z['title'], 'url' => ''],
];
$banner_title = $z['symbol'] . ' ' . $z['title'];
$banner_sub = $z['sanskrit'] . ' • ' . $z['dates'] . ' • Ruled by ' . $z['ruler'];
$banner_image = 'assets/images/guru/guru-cosmic.jpg';
$related_blogs = aysr_recent_blogs(3);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal" style="max-width:720px;margin:0 auto 3rem;">
      <p class="section-eyebrow" style="justify-content:center;"><?= htmlspecialchars($z['element']) ?> Sign</p>
      <h2 class="section-title">Overview</h2>
      <p><?= htmlspecialchars($z['overview']) ?></p>
    </div>

    <div class="lucky-grid reveal" style="margin-bottom:3rem;">
      <div class="lucky-chip"><div class="lbl">Lucky Number</div><div class="val"><?= htmlspecialchars($z['lucky_number']) ?></div></div>
      <div class="lucky-chip"><div class="lbl">Lucky Color</div><div class="val"><?= htmlspecialchars($z['lucky_color']) ?></div></div>
      <div class="lucky-chip"><div class="lbl">Lucky Day</div><div class="val"><?= htmlspecialchars($z['lucky_day']) ?></div></div>
      <div class="lucky-chip"><div class="lbl">Lucky Gemstone</div><div class="val"><?= htmlspecialchars($z['lucky_gemstone']) ?></div></div>
    </div>

    <div class="grid-2">
      <div class="card card-body reveal">
        <h3>Nature & Personality</h3>
        <p class="text-muted"><?= htmlspecialchars($z['nature']) ?></p>
      </div>
      <div class="card card-body reveal">
        <h3>Career</h3>
        <p class="text-muted"><?= htmlspecialchars($z['career']) ?></p>
      </div>
      <div class="card card-body reveal">
        <h3>Love & Relationships</h3>
        <p class="text-muted"><?= htmlspecialchars($z['love']) ?></p>
      </div>
      <div class="card card-body reveal">
        <h3>Finance</h3>
        <p class="text-muted"><?= htmlspecialchars($z['finance']) ?></p>
      </div>
      <div class="card card-body reveal" style="grid-column:1/-1;">
        <h3>Health</h3>
        <p class="text-muted"><?= htmlspecialchars($z['health']) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Insights</p>
      <h2 class="section-title">Related Articles</h2>
    </div>
    <div class="grid-3">
      <?php foreach ($related_blogs as $blog_slug => $blog): ?>
        <?php include __DIR__ . '/../components/blog-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
$cta_title = 'Personal ' . $z['title'] . ' Reading';
$cta_text = 'Receive a customized Kundli-based forecast for ' . $z['title'] . ' (' . $z['sanskrit'] . ') from ' . $site['guru_name'] . '.';
include __DIR__ . '/../components/cta.php';
include __DIR__ . '/../includes/footer.php';
?>
