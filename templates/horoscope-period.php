<?php
/**
 * Shared horoscope period pages — daily/weekly/monthly/yearly
 * Expects $horoscope_type key
 */
require_once __DIR__ . '/../includes/bootstrap.php';
if (!isset($horoscope_type) || !isset($horoscope_types[$horoscope_type])) {
  header('Location: ' . aysr_url('horoscope/index.php'));
  exit;
}
$h = $horoscope_types[$horoscope_type];
$today_key = aysr_horoscope_day_key();
$today_label = aysr_today_label();
$today_short = date('j M Y');

$is_daily = $horoscope_type === 'daily';
$page_title = $is_daily
  ? "Today's Horoscope {$today_short} | Daily Rasifal | " . $site['name']
  : ($h['title'] . ' | ' . $site['name']);
$page_description = $is_daily
  ? "Today's daily horoscope for all 12 zodiac signs — {$today_label}. Love, career, health & tips by {$site['guru_name']}."
  : $h['intro'];
$breadcrumb = [
  ['label'=>'Home','url'=>'index.php'],
  ['label'=>'Horoscope','url'=>'horoscope/index.php'],
  ['label'=>$is_daily ? "Today's Horoscope" : $h['title'],'url'=>''],
];
$banner_title = $is_daily ? "Today's Horoscope" : $h['title'];
$banner_sub = $is_daily ? ($today_label . ' — aaj ka rashifal for every sign') : $h['short'];
$banner_image = 'assets/images/guru/guru-cosmic.jpg';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';

$week_lines = [
  'This week favours steady planning — schedule important talks after mid-week clarity arrives.',
  'Collaboration improves when you share credit. Avoid rushing financial commitments early in the week.',
  'Emotional themes settle by the weekend; protect rest and keep evenings lighter.',
  'A useful professional opening may appear through a familiar contact — follow up politely.',
  'Home and routine adjustments support bigger goals. Small discipline compounds quickly.',
  'Creative energy rises; capture ideas daily and refine them before presenting.',
];
$month_lines = [
  'The month highlights responsibility and reputation — finish what you start.',
  'Relationship harmony grows through consistency rather than dramatic gestures.',
  'Money sense improves with a written budget review in the first fortnight.',
  'Learning or certification efforts receive supportive timing — invest in skills.',
  'Health stabilises with sleep discipline and moderate movement most days.',
  'Spiritual practice keeps decisions clean amid busy worldly demands.',
];
$year_lines = [
  'Annual themes point to growth through patience, skill-building and sincere relationships.',
  'Career chapters expand when you document achievements and ask for clear roles.',
  'Family duties and personal ambitions can balance if priorities are named early.',
  'Financial foundations matter more than speculative leaps this year.',
  'Health is a long game — seasonal routines beat short intense bursts.',
  'Remedial focus: gratitude, charity aligned to your chart, and regular mantra practice.',
];
?>
<section class="section">
  <div class="container-ay">
    <?php if ($is_daily): ?>
      <div class="horoscope-today-bar reveal">
        <div class="horoscope-today-live">
          <span class="horoscope-pulse" aria-hidden="true"></span>
          <span>Today's rasifal</span>
        </div>
        <div class="horoscope-today-date">
          <strong><?= htmlspecialchars($today_label) ?></strong>
          <span>Fresh daily guidance · Changes every midnight</span>
        </div>
        <a href="<?= aysr_url('horoscope/index.php') ?>" class="btn btn-outline btn-sm">Back to Horoscope Hub</a>
      </div>
      <div class="text-center reveal" style="max-width:700px;margin:0 auto 2rem;">
        <p><?= htmlspecialchars($h['intro']) ?></p>
      </div>
      <div class="horoscope-today-grid">
        <?php foreach ($zodiac_signs as $z_slug => $z): ?>
          <?php $horo = aysr_daily_horoscope($z_slug, $z, $today_key); ?>
          <article class="card horoscope-day-card reveal hover-lift">
            <header class="horoscope-day-head">
              <span class="horoscope-day-symbol" aria-hidden="true"><?= $z['symbol'] ?></span>
              <div>
                <h3><?= htmlspecialchars($z['title']) ?> <span>(<?= htmlspecialchars($z['sanskrit']) ?>)</span></h3>
                <p class="horoscope-day-meta">
                  Mood: <strong><?= htmlspecialchars($horo['mood']) ?></strong>
                  · Lucky no. <strong><?= htmlspecialchars($horo['lucky_number']) ?></strong>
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
    <?php else: ?>
      <?php
        $pool = $horoscope_type === 'weekly' ? $week_lines : ($horoscope_type === 'monthly' ? $month_lines : $year_lines);
        $period_seed = $horoscope_type === 'weekly'
          ? date('o-W')
          : ($horoscope_type === 'monthly' ? date('Y-m') : date('Y'));
      ?>
      <div class="text-center reveal" style="max-width:700px;margin:0 auto 2.5rem;">
        <p><?= htmlspecialchars($h['intro']) ?></p>
        <p class="text-muted" style="font-size:0.9rem;margin-top:0.75rem;">Period focus: <strong><?= htmlspecialchars($period_seed) ?></strong></p>
      </div>
      <div class="grid-3">
        <?php $i = 0; foreach ($zodiac_signs as $z_slug => $z): ?>
          <?php
            $idx = abs((int) sprintf('%u', crc32($period_seed . '|' . $z_slug))) % count($pool);
            $line = $pool[$idx];
          ?>
          <div class="card card-body reveal hover-lift">
            <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.75rem;">
              <span style="font-size:1.5rem;color:var(--gold);"><?= $z['symbol'] ?></span>
              <div>
                <h3 style="font-size:1.05rem;margin:0;"><?= htmlspecialchars($z['title']) ?></h3>
                <span class="text-muted" style="font-size:0.75rem;"><?= htmlspecialchars($z['sanskrit']) ?></span>
              </div>
            </div>
            <p class="text-muted" style="font-size:0.9rem;"><?= htmlspecialchars($line) ?></p>
            <a href="<?= aysr_url('horoscope/zodiac/' . $z_slug . '.php') ?>" class="btn btn-outline btn-sm">Full <?= htmlspecialchars($z['title']) ?> Guide</a>
          </div>
        <?php $i++; endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../components/cta.php'; include __DIR__ . '/../includes/footer.php'; ?>
