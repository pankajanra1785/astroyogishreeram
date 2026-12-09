<?php
/**
 * Component: Hero — full-bleed video + fallback image
 */
$hero_video    = aysr_asset('assets/videos/hero-bg.mp4');
$hero_fallback = aysr_asset('assets/images/hero/hero-poster.jpg');
?>
<section class="hero" id="hero">
  <div class="hero-bg" aria-hidden="true">
    <!-- Fallback image (always present; shown until video plays / if video fails) -->
    <img
      class="hero-fallback"
      src="<?= $hero_fallback ?>"
      alt="Astro Yogi Shree Ram — Vedic Astrologer"
      width="1920"
      height="1080"
      fetchpriority="high"
      decoding="async"
    >

    <video
      class="hero-video"
      autoplay
      muted
      loop
      playsinline
      preload="metadata"
      poster="<?= $hero_fallback ?>"
    >
      <source src="<?= $hero_video ?>" type="video/mp4">
    </video>
  </div>

  <div class="hero-overlay" aria-hidden="true"></div>

  <div class="hero-content">
    <h1 class="hero-title">
      Ancient Wisdom for<br>
      <span>Modern Lives</span>
    </h1>

    <p class="hero-lead">
      Premium Vedic astrology with <?= htmlspecialchars($site['guru_name']) ?> —
      Greater Noida, Noida &amp; Ghaziabad.
    </p>

    <div class="hero-actions">
      <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-lg">Book Consultation</a>
      <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>" class="btn btn-ghost btn-lg" target="_blank" rel="noopener">WhatsApp Now</a>
    </div>
  </div>

  <a href="#about-preview" class="hero-scroll" aria-label="Scroll down">
    <span class="hero-scroll-line"></span>
  </a>
</section>
