<?php
/**
 * Component: Zodiac Card
 * Expects $z_slug, $z
 */
?>
<a href="<?= aysr_url('horoscope/zodiac/' . $z_slug . '.php') ?>" class="card zodiac-card hover-lift">
  <div class="symbol"><?= $z['symbol'] ?></div>
  <h3><?= htmlspecialchars($z['title']) ?></h3>
  <div class="dates"><?= htmlspecialchars($z['dates']) ?></div>
  <div class="text-muted" style="font-size:0.75rem;margin-top:0.35rem;"><?= htmlspecialchars($z['sanskrit']) ?></div>
</a>
