<?php
/**
 * Component: Testimonial Card
 * Expects $t = ['name','text','place','initial']
 */
?>
<div class="card testimonial-card">
  <div class="stars" aria-label="5 star rating">★★★★★</div>
  <blockquote>“<?= htmlspecialchars($t['text']) ?>”</blockquote>
  <div class="author">
    <div class="avatar"><?= htmlspecialchars($t['initial'] ?? substr($t['name'], 0, 1)) ?></div>
    <div>
      <strong><?= htmlspecialchars($t['name']) ?></strong>
      <div class="text-muted" style="font-size:0.8rem;"><?= htmlspecialchars($t['place'] ?? '') ?></div>
    </div>
  </div>
</div>
