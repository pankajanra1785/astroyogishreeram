<?php
/**
 * Component: FAQ Accordion
 * Expects $faqs = [['q'=>'','a'=>''], ...]
 */
if (empty($faqs)) return;
?>
<div class="faq-list">
  <?php foreach ($faqs as $i => $faq): ?>
    <div class="faq-item<?= $i === 0 ? ' is-open' : '' ?>">
      <button type="button" class="faq-question" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
        <span><?= htmlspecialchars($faq['q']) ?></span>
        <span class="chevron" aria-hidden="true">+</span>
      </button>
      <div class="faq-answer">
        <p><?= htmlspecialchars($faq['a']) ?></p>
      </div>
    </div>
  <?php endforeach; ?>
</div>
