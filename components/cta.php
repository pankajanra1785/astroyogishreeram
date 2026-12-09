<?php
/**
 * Component: CTA Band
 */
$cta_title = $cta_title ?? 'Begin Your Journey of Clarity';
$cta_text = $cta_text ?? 'Book a personal consultation with ' . $site['guru_name'] . ' and receive authentic Vedic guidance tailored to your life path.';
?>
<section class="cta-band">
  <div class="container-ay reveal">
    <p class="section-eyebrow" style="color:var(--gold);justify-content:center;">Divine Guidance Awaits</p>
    <h2><?= htmlspecialchars($cta_title) ?></h2>
    <p><?= htmlspecialchars($cta_text) ?></p>
    <div class="btn-group" style="justify-content:center;">
      <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-lg">Book Consultation</a>
      <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>" class="btn btn-ghost btn-lg" target="_blank" rel="noopener">WhatsApp Now</a>
    </div>
  </div>
</section>
