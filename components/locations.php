<?php
/**
 * Location coverage sections — unique content per city
 */
$all_locs = aysr_all_locations();
?>
<section class="section" id="locations" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Service Areas</p>
      <h2 class="section-title">Astrology Across Greater Noida, Noida &amp; Ghaziabad</h2>
      <p class="section-sub mx-auto">Local presence with online convenience — ethical Vedic guidance for NCR families and professionals.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($all_locs as $key => $loc): ?>
        <article class="card card-body reveal hover-lift">
          <h3 style="font-size:1.15rem;color:var(--maroon);"><?= htmlspecialchars($loc['heading']) ?></h3>
          <p class="text-muted" style="font-size:0.92rem;"><?= htmlspecialchars($loc['intro']) ?></p>
          <?php foreach (array_slice($loc['body'], 0, 1) as $para): ?>
            <p style="font-size:0.9rem;"><?= htmlspecialchars($para) ?></p>
          <?php endforeach; ?>
          <p class="text-muted" style="font-size:0.8rem;margin-top:0.75rem;"><strong>Nearby:</strong> <?= htmlspecialchars(implode(', ', $loc['nearby'])) ?></p>
          <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-top:1rem;">
            <a href="<?= aysr_url('locations/' . $key . '.php') ?>" class="btn btn-outline btn-sm">Explore <?= htmlspecialchars($loc['name']) ?></a>
            <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-sm">Book</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
