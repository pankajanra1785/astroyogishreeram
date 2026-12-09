<?php
/**
 * Breadcrumb — expects $breadcrumb = [['label'=>'Home','url'=>'index.php'], ...]
 */
if (empty($breadcrumb) || !is_array($breadcrumb)) return;
?>
<nav class="breadcrumb" aria-label="Breadcrumb">
  <?php foreach ($breadcrumb as $i => $crumb): ?>
    <?php if ($i > 0): ?><span class="sep" aria-hidden="true">›</span><?php endif; ?>
    <?php if (!empty($crumb['url']) && $i < count($breadcrumb) - 1): ?>
      <a href="<?= aysr_url($crumb['url']) ?>"><?= htmlspecialchars($crumb['label']) ?></a>
    <?php else: ?>
      <span aria-current="page"><?= htmlspecialchars($crumb['label']) ?></span>
    <?php endif; ?>
  <?php endforeach; ?>
</nav>
