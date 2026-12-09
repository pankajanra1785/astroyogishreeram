<?php
/**
 * Component: Gallery strip
 * Expects $gallery_items = [['img'=>'','cap'=>''], ...]
 */
if (empty($gallery_items)) return;
?>
<div class="gallery-grid">
  <?php foreach ($gallery_items as $g): ?>
    <div class="gallery-item">
      <img src="<?= aysr_asset($g['img']) ?>" alt="<?= htmlspecialchars($g['cap'] ?? 'Gallery') ?>" loading="lazy" decoding="async">
      <?php if (!empty($g['cap'])): ?>
        <div class="cap"><?= htmlspecialchars($g['cap']) ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
