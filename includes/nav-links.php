<?php
/**
 * Desktop nav links
 */
if (!isset($nav_items)) return;
?>
<nav class="nav-desktop" aria-label="Primary">
  <?php foreach ($nav_items as $item): ?>
    <?php if (isset($item['desktop']) && $item['desktop'] === false) continue; ?>
    <a href="<?= aysr_url($item['url']) ?>" class="<?= aysr_active($item['key'] === 'home' ? 'home' : $item['key']) ?>"><?= htmlspecialchars($item['label']) ?></a>
  <?php endforeach; ?>
</nav>
