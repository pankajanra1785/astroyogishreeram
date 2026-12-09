<?php
/**
 * Mobile App-style Bottom Navigation — premium maroon/gold bar
 */
?>
<nav class="mobile-bottom-nav" aria-label="Mobile bottom navigation">
  <div class="mbn-inner">
    <a href="<?= aysr_url('index.php') ?>" class="mbn-item <?= aysr_active('home') ?>">
      <span class="mbn-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M4.5 10.8L12 4.5l7.5 6.3V19a1.5 1.5 0 01-1.5 1.5h-3.75v-5.25h-4.5V20.5H6A1.5 1.5 0 014.5 19v-8.2z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
          <path d="M9.75 20.5h4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
        </svg>
      </span>
      <span class="mbn-label">Home</span>
    </a>

    <a href="<?= aysr_url('services/index.php') ?>" class="mbn-item <?= aysr_active('services') ?>">
      <span class="mbn-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
          <path d="M12 3.5l1.55 3.95L17.5 9l-3.95 1.55L12 14.5l-1.55-3.95L6.5 9l3.95-1.55L12 3.5z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
          <path d="M18.2 14.2l.9 2.3 2.3.9-2.3.9-.9 2.3-.9-2.3-2.3-.9 2.3-.9.9-2.3z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
          <path d="M5.2 15.2l.7 1.75 1.75.7-1.75.7-.7 1.75-.7-1.75-1.75-.7 1.75-.7.7-1.75z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
        </svg>
      </span>
      <span class="mbn-label">Services</span>
    </a>

    <a href="<?= aysr_url('contact.php') ?>" class="mbn-item mbn-consult <?= aysr_active('contact') ?>" aria-label="Book Consultation">
      <span class="mbn-consult-ring">
        <span class="mbn-consult-btn">
          <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M8.5 10.5h7M8.5 13.5h4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
            <path d="M6 18.5l-2.2 2.2V7.5A2.5 2.5 0 016.3 5h11.4A2.5 2.5 0 0120.2 7.5v8a2.5 2.5 0 01-2.5 2.5H6z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
          </svg>
        </span>
      </span>
      <span class="mbn-label">Consult</span>
    </a>

    <a href="<?= aysr_url('horoscope/index.php') ?>" class="mbn-item <?= aysr_active('horoscope') ?>">
      <span class="mbn-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
          <circle cx="12" cy="12" r="7.25" stroke="currentColor" stroke-width="1.6"/>
          <path d="M12 4.75v14.5M4.75 12h14.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.85"/>
          <path d="M7.1 7.1l9.8 9.8M16.9 7.1l-9.8 9.8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" opacity="0.55"/>
          <circle cx="12" cy="12" r="2.1" fill="currentColor"/>
        </svg>
      </span>
      <span class="mbn-label">Horoscope</span>
    </a>

    <a href="<?= aysr_url('about.php') ?>" class="mbn-item <?= aysr_active('about') ?>">
      <span class="mbn-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none">
          <circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.7"/>
          <path d="M5.5 19.2c.7-3.4 3.4-5.2 6.5-5.2s5.8 1.8 6.5 5.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
          <path d="M17.8 6.2l.55 1.4 1.4.55-1.4.55-.55 1.4-.55-1.4-1.4-.55 1.4-.55.55-1.4z" fill="currentColor"/>
        </svg>
      </span>
      <span class="mbn-label">About</span>
    </a>
  </div>
</nav>
