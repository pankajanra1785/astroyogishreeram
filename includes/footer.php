<?php
/**
 * SEO Mega Footer — internal links, NAP, locations, services
 * All hrefs point to existing pages only.
 */
$footer_blogs = function_exists('aysr_recent_blogs') ? aysr_recent_blogs(5) : [];
$footer_zodiac = $zodiac_signs ?? [];
$kundli_svcs = aysr_services_by_category('Kundli');
$astro_svcs = aysr_services_by_category('Astrology');
$vastu_svcs = aysr_services_by_category('Vastu');
$num_svcs = array_merge(
    aysr_services_by_category('Numerology'),
    aysr_services_by_category('Palmistry'),
    aysr_services_by_category('Remedies')
);
$pooja_svcs = aysr_services_by_category('Pooja');
$dosha_svcs = array_merge(
    aysr_services_by_category('Dosha'),
    aysr_services_by_category('Protection')
);
$consult_svcs = aysr_services_by_category('Consultation');

$footer_link = static function (string $slug, array $svc): string {
    return aysr_url(($svc['folder'] ?? 'services') . '/' . $slug . '.php');
};
?>
<footer class="site-footer" id="site-footer">
  <div class="container-ay">

    <div class="footer-top">
      <div class="footer-brand">
        <a href="<?= aysr_url('index.php') ?>">
          <img src="<?= aysr_asset($site['logo']) ?>" srcset="<?= aysr_asset($site['logo']) ?> 1x, <?= aysr_asset($site['logo_2x']) ?> 2x" alt="<?= htmlspecialchars($site['brand']) ?> — Best Astrologer in Greater Noida" width="220" height="auto" class="footer-logo" loading="lazy">
        </a>
        <p class="footer-about">
          <?= htmlspecialchars($site['brand']) ?> is the official platform of
          <strong><?= htmlspecialchars($site['guru_name']) ?></strong>,
          <?= htmlspecialchars($site['guru_title']) ?>.
          We provide ethical Vedic astrology, Janam Kundli, marriage matching, career &amp; business astrology,
          Vastu, numerology, gemstone &amp; Rudraksha guidance, and sacred pooja support for families across
          <strong>Greater Noida</strong>, <strong>Noida</strong> and <strong>Ghaziabad</strong>.
        </p>
        <p class="footer-about">
          Consultations are available online, by phone, via WhatsApp video and offline by appointment.
          Guidance remains personalised, confidential and free from unrealistic promises.
        </p>
        <ul class="footer-nap">
          <li><strong>Address:</strong> <a href="<?= aysr_url('contact.php') ?>"><?= htmlspecialchars($site['address_full'] ?? $site['address']) ?></a></li>
          <li><strong>Phone:</strong> <a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>"><?= htmlspecialchars($site['phone']) ?></a></li>
          <li><strong>WhatsApp:</strong> <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>" target="_blank" rel="noopener">Chat Now</a></li>
          <li><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></li>
          <li><strong>Hours:</strong> <?= htmlspecialchars($site['office_hours']) ?></li>
        </ul>
        <div class="social-links">
          <a href="<?= htmlspecialchars($site['social']['facebook']) ?>" aria-label="Facebook" rel="noopener" target="_blank">f</a>
          <a href="<?= htmlspecialchars($site['social']['instagram']) ?>" aria-label="Instagram" rel="noopener" target="_blank">ig</a>
          <a href="<?= htmlspecialchars($site['social']['youtube']) ?>" aria-label="YouTube" rel="noopener" target="_blank">yt</a>
          <a href="<?= htmlspecialchars($site['social']['twitter']) ?>" aria-label="Twitter" rel="noopener" target="_blank">x</a>
        </div>
        <div class="footer-cta-row">
          <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-sm">Book Consultation</a>
          <a href="<?= aysr_url('about.php') ?>" class="btn btn-outline btn-sm footer-btn-light">About Guru Ji</a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Quick Links</h4>
        <a href="<?= aysr_url('index.php') ?>">Home</a>
        <a href="<?= aysr_url('about.php') ?>">About Jyotishacharya Shree Ram Sharma</a>
        <a href="<?= aysr_url('services/index.php') ?>">All Astrology Services</a>
        <a href="<?= aysr_url('kundli/index.php') ?>">Kundli Services</a>
        <a href="<?= aysr_url('pooja/index.php') ?>">Pooja &amp; Remedies</a>
        <a href="<?= aysr_url('horoscope/index.php') ?>">Daily Horoscope</a>
        <a href="<?= aysr_url('blogs/index.php') ?>">Astrology Blog</a>
        <a href="<?= aysr_url('gallery.php') ?>">Gallery</a>
        <a href="<?= aysr_url('videos.php') ?>">Videos</a>
        <a href="<?= aysr_url('testimonials.php') ?>">Testimonials &amp; Reviews</a>
        <a href="<?= aysr_url('faq.php') ?>">FAQs</a>
        <a href="<?= aysr_url('search.php') ?>">Search</a>
        <a href="<?= aysr_url('contact.php') ?>">Contact / Book Appointment</a>
      </div>

      <div class="footer-col">
        <h4>Local SEO Areas</h4>
        <a href="<?= aysr_url('locations/index.php') ?>">All Service Areas</a>
        <a href="<?= aysr_url('locations/greater-noida.php') ?>">Best Astrologer in Greater Noida</a>
        <a href="<?= aysr_url('locations/noida.php') ?>">Best Astrologer in Noida</a>
        <a href="<?= aysr_url('locations/ghaziabad.php') ?>">Best Astrologer in Ghaziabad</a>
        <a href="<?= aysr_url('services/online-consultation.php') ?>">Online Consultation</a>
        <a href="<?= aysr_url('services/phone-consultation.php') ?>">Phone Consultation</a>
        <a href="<?= aysr_url('services/video-consultation.php') ?>">Video Consultation</a>
        <a href="<?= aysr_url('services/muhurat-consultation.php') ?>">Muhurat Consultation</a>
        <p class="footer-note">Also guiding seekers from Pari Chowk, Knowledge Park, Sector 62, Sector 137, Indirapuram, Vaishali, Vasundhara, Crossings Republik, Raj Nagar Extension, Wave City &amp; Dadri.</p>
      </div>
    </div>

    <div class="footer-mega">
      <div class="footer-col">
        <h4>Kundli &amp; Matching</h4>
        <?php foreach ($kundli_svcs as $slug => $svc): ?>
          <a href="<?= $footer_link($slug, $svc) ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
      </div>
      <div class="footer-col">
        <h4>Life Astrology</h4>
        <?php foreach ($astro_svcs as $slug => $svc): ?>
          <a href="<?= $footer_link($slug, $svc) ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
      </div>
      <div class="footer-col">
        <h4>Vastu, Numerology &amp; Remedies</h4>
        <?php foreach ($vastu_svcs as $slug => $svc): ?>
          <a href="<?= $footer_link($slug, $svc) ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
        <?php foreach ($num_svcs as $slug => $svc): ?>
          <a href="<?= $footer_link($slug, $svc) ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
      </div>
      <div class="footer-col">
        <h4>Pooja, Dosha &amp; Protection</h4>
        <?php foreach ($pooja_svcs as $slug => $svc): ?>
          <a href="<?= $footer_link($slug, $svc) ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
        <?php foreach ($dosha_svcs as $slug => $svc): ?>
          <a href="<?= $footer_link($slug, $svc) ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
        <?php foreach ($consult_svcs as $slug => $svc): ?>
          <?php if (in_array($slug, ['online-consultation', 'phone-consultation', 'video-consultation', 'muhurat-consultation'], true)) continue; ?>
          <a href="<?= $footer_link($slug, $svc) ?>"><?= htmlspecialchars($svc['title']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="footer-mega footer-mega-2">
      <div class="footer-col">
        <h4>Horoscope</h4>
        <a href="<?= aysr_url('horoscope/index.php') ?>">Horoscope Home</a>
        <a href="<?= aysr_url('horoscope/daily.php') ?>">Daily Horoscope</a>
        <a href="<?= aysr_url('horoscope/weekly.php') ?>">Weekly Horoscope</a>
        <a href="<?= aysr_url('horoscope/monthly.php') ?>">Monthly Horoscope</a>
        <a href="<?= aysr_url('horoscope/yearly.php') ?>">Yearly Horoscope</a>
      </div>
      <div class="footer-col">
        <h4>Zodiac Signs</h4>
        <div class="footer-zodiac">
          <?php foreach ($footer_zodiac as $zslug => $z): ?>
            <a href="<?= aysr_url('horoscope/zodiac/' . $zslug . '.php') ?>"><?= htmlspecialchars($z['title']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="footer-col">
        <h4>Blog Categories</h4>
        <?php if (!empty($blog_categories)): foreach ($blog_categories as $cs => $cn): ?>
          <a href="<?= aysr_url('blogs/category/' . $cs . '.php') ?>"><?= htmlspecialchars($cn) ?></a>
        <?php endforeach; endif; ?>
        <a href="<?= aysr_url('blogs/index.php') ?>">All Articles</a>
      </div>
      <div class="footer-col">
        <h4>Recent Articles</h4>
        <?php foreach ($footer_blogs as $bslug => $b): ?>
          <a href="<?= aysr_url('blogs/' . $bslug . '.php') ?>"><?= htmlspecialchars($b['title']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="footer-seo-copy">
      <h4>Why Choose AstroYogiShreeRam in NCR</h4>
      <p>
        Looking for a trusted <strong>Vedic Astrologer in Greater Noida</strong>? AstroYogiShreeRam offers classical Janam Kundli analysis,
        <a href="<?= aysr_url('kundli/marriage-matching.php') ?>">Kundli matching</a>,
        <a href="<?= aysr_url('services/career-astrology.php') ?>">career astrology</a>,
        <a href="<?= aysr_url('services/business-astrology.php') ?>">business astrology</a>,
        <a href="<?= aysr_url('services/home-vastu.php') ?>">home Vastu</a> and remedial poojas with a transparent process.
        Clients from Noida and Ghaziabad can book
        <a href="<?= aysr_url('services/online-consultation.php') ?>">online</a>,
        <a href="<?= aysr_url('services/phone-consultation.php') ?>">phone</a> or
        <a href="<?= aysr_url('services/video-consultation.php') ?>">video consultation</a>
        without compromising privacy or authenticity.
      </p>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($site['brand']) ?>. All rights reserved. | <?= htmlspecialchars($site['guru_name']) ?></p>
      <div class="footer-bottom-links">
        <a href="<?= aysr_url('privacy/index.php') ?>">Privacy Policy</a>
        <a href="<?= aysr_url('terms/index.php') ?>">Terms of Service</a>
        <a href="<?= aysr_url('sitemap.php') ?>">HTML Sitemap</a>
        <a href="<?= aysr_url('sitemap.xml') ?>">XML Sitemap</a>
        <a href="<?= aysr_url('robots.txt') ?>">Robots.txt</a>
        <a href="<?= aysr_url('contact.php') ?>">Contact</a>
      </div>
    </div>
  </div>
</footer>

<?php include __DIR__ . '/mobile-bottom-nav.php'; ?>

<div class="float-actions">
  <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>?text=Namaste%20Guru%20Ji%2C%20I%20would%20like%20to%20book%20a%20consultation." class="float-btn float-whatsapp" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
  </a>
  <a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>" class="float-btn float-call" aria-label="Call Now">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
  </a>
</div>

<?php include __DIR__ . '/scripts.php'; ?>
</body>
</html>
