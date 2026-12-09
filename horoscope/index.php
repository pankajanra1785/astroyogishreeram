<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$today_key = aysr_horoscope_day_key();
$today_label = aysr_today_label();
$today_short = date('j M Y');

$page_title = "Today's Horoscope {$today_short} | Daily Rasifal for All 12 Signs | " . $site['name'];
$page_description = "Read today's horoscope ({$today_label}) for all 12 zodiac signs — love, career, health and tips by {$site['guru_name']}. Fresh daily rasifal for Greater Noida, Noida & Ghaziabad seekers.";
$page_keywords = "Today Horoscope, Aaj Ka Rashifal, Daily Horoscope {$today_short}, Daily Rasifal, Vedic Horoscope Today";
$page_canonical = aysr_canonical('horoscope/index.php');

$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Horoscope', 'url' => ''],
];
$banner_title = "Today's Horoscope";
$banner_sub = $today_label . ' — fresh guidance for every Rashi';
$banner_image = 'assets/images/guru/guru-cosmic.jpg';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>

<section class="section horoscope-today">
  <div class="container-ay">
    <div class="horoscope-today-bar reveal">
      <div class="horoscope-today-live">
        <span class="horoscope-pulse" aria-hidden="true"></span>
        <span>Live for today</span>
      </div>
      <div class="horoscope-today-date">
        <strong><?= htmlspecialchars($today_label) ?></strong>
        <span>Updated at midnight · Valid all day</span>
      </div>
      <a href="<?= aysr_url('horoscope/daily.php') ?>" class="btn btn-gold btn-sm">Full Daily View</a>
    </div>

    <div class="text-center reveal" style="max-width:720px;margin:0 auto 2.25rem;">
      <p class="section-eyebrow" style="justify-content:center;">Aaj Ka Rashifal</p>
      <h2 class="section-title">Today's Horoscope for All 12 Signs</h2>
      <p class="section-sub mx-auto">
        Open your Rashi below for today's love, career, health and tip —
        guidance refreshed every day so it always feels like you are reading <strong>today's</strong> planetary weather.
      </p>
    </div>

    <div class="horoscope-today-grid">
      <?php foreach ($zodiac_signs as $z_slug => $z): ?>
        <?php $horo = aysr_daily_horoscope($z_slug, $z, $today_key); ?>
        <article class="card horoscope-day-card reveal hover-lift" id="today-<?= htmlspecialchars($z_slug) ?>">
          <header class="horoscope-day-head">
            <span class="horoscope-day-symbol" aria-hidden="true"><?= $z['symbol'] ?></span>
            <div>
              <h3><?= htmlspecialchars($z['title']) ?> <span>(<?= htmlspecialchars($z['sanskrit']) ?>)</span></h3>
              <p class="horoscope-day-meta">
                Mood: <strong><?= htmlspecialchars($horo['mood']) ?></strong>
                · Lucky no. <strong><?= htmlspecialchars($horo['lucky_number']) ?></strong>
                · <?= htmlspecialchars($today_short) ?>
              </p>
            </div>
          </header>
          <p class="horoscope-day-summary"><?= htmlspecialchars($horo['summary']) ?></p>
          <ul class="horoscope-day-points">
            <li><strong>Love</strong><?= htmlspecialchars($horo['love']) ?></li>
            <li><strong>Career</strong><?= htmlspecialchars($horo['career']) ?></li>
            <li><strong>Health</strong><?= htmlspecialchars($horo['health']) ?></li>
            <li><strong>Tip</strong><?= htmlspecialchars($horo['tip']) ?></li>
          </ul>
          <a href="<?= aysr_url('horoscope/zodiac/' . $z_slug . '.php') ?>" class="btn btn-outline btn-sm">Full <?= htmlspecialchars($z['title']) ?> Guide</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:1.75rem;">
      <p class="section-eyebrow" style="justify-content:center;">More Forecasts</p>
      <h2 class="section-title">Weekly, Monthly &amp; Yearly</h2>
      <p class="section-sub mx-auto">Need a longer view? Explore extended rasifal after reading today's guidance.</p>
    </div>
    <div class="grid-4">
      <?php foreach ($horoscope_types as $slug => $h): ?>
        <a href="<?= aysr_url('horoscope/' . $slug . '.php') ?>" class="card card-body hover-lift text-center reveal">
          <div style="font-size:1.35rem;color:var(--gold);margin-bottom:0.45rem;"><?= $slug === 'daily' ? '☀' : '☽' ?></div>
          <h3 style="font-size:1.05rem;"><?= htmlspecialchars($h['title']) ?></h3>
          <p class="text-muted" style="font-size:0.85rem;margin:0;"><?= htmlspecialchars($h['short']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Choose Your Rashi</p>
      <h2 class="section-title">Zodiac Sign Guides</h2>
      <p class="section-sub mx-auto">Detailed nature, career, love and remedy notes for every sign — beyond today's snapshot.</p>
    </div>
    <div class="grid-4">
      <?php foreach ($zodiac_signs as $z_slug => $z): include __DIR__ . '/../components/zodiac-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<?php
$cta_title = "Want a Personal Reading Beyond Today's Horoscope?";
$cta_text = 'Book a private consultation with ' . $site['guru_name'] . ' for chart-based guidance tailored to your birth details — online or in Greater Noida.';
include __DIR__ . '/../components/cta.php';
include __DIR__ . '/../includes/footer.php';
?>
