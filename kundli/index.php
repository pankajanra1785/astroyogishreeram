<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$page_title = 'Kundli Services Greater Noida | Janam Kundli, Matching & Manglik | ' . $site['name'];
$page_description = 'Explore Janam Kundli, birth chart reading, free & premium Kundli reports, marriage matching and Manglik Dosha analysis by ' . $site['guru_name'] . ' in Greater Noida, Noida & Ghaziabad.';
$page_keywords = 'Janam Kundli Greater Noida, Birth Chart Reading Noida, Kundli Matching Ghaziabad, Manglik Dosha, Premium Kundli Report, Free Kundli';
$page_canonical = aysr_canonical('kundli/index.php');

$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Kundli', 'url' => ''],
];
$banner_title = 'Kundli Reports & Matching';
$banner_sub = 'Precise Vedic charts for clarity, compatibility and life direction';
$banner_image = 'assets/images/kundli/janam-kundli.jpg';

$kundli_services = aysr_services_by_category('Kundli');

$faqs = [
    [
        'q' => 'Which Kundli service should I choose first?',
        'a' => 'If you are new to Vedic astrology, start with Birth Chart Reading or Janam Kundli. Couples planning marriage should book Marriage Matching. Those specifically concerned about Mars influence can choose Manglik Dosha analysis.',
    ],
    [
        'q' => 'What birth details are required for an accurate Kundli?',
        'a' => 'Date of birth, exact time of birth and place of birth are essential for Lagna, house placements and Dasha timing. If birth time is uncertain, mention what you know — rectification options can be discussed.',
    ],
    [
        'q' => 'Is Free Kundli enough for major decisions?',
        'a' => 'Free Kundli gives a reliable basic overview. For marriage, career timing, remedies or detailed Dasha guidance, Premium Kundli or a personal consultation with Guru Ji is recommended.',
    ],
    [
        'q' => 'Do you offer Kundli matching for families in Noida and Ghaziabad?',
        'a' => 'Yes. Ashta Koot Guna Milan and related dosha review are available online, by phone/video and through offline appointments in Greater Noida for families across Noida and Ghaziabad.',
    ],
    [
        'q' => 'Are remedies compulsory after a Kundli reading?',
        'a' => 'No. Mantra, daan, pooja, Rudraksha or gemstone suggestions are offered only when your chart supports them and you are comfortable. Nothing is forced.',
    ],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal" style="max-width:720px;margin:0 auto 2.75rem;">
      <p class="section-eyebrow" style="justify-content:center;">Vedic Birth Charts</p>
      <h2 class="section-title">Your Janam Kundli, Explained with Clarity</h2>
      <p class="section-sub mx-auto">
        Your birth chart is the celestial blueprint of personality, timing and life themes.
        <?= htmlspecialchars($site['guru_name']) ?> prepares and interprets Kundli reports with classical Parashara methods —
        plain language, ethical guidance, and no fear-based pressure.
      </p>
    </div>

    <div class="grid-3">
      <?php foreach ($kundli_services as $svc_slug => $svc): ?>
        <?php include __DIR__ . '/../components/service-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:2rem;">
      <p class="section-eyebrow" style="justify-content:center;">How It Helps</p>
      <h2 class="section-title">What You Gain from a Proper Kundli</h2>
    </div>
    <div class="grid-3">
      <article class="card card-body reveal hover-lift">
        <h3 style="font-size:1.1rem;color:var(--maroon);">Life Path Clarity</h3>
        <p class="text-muted" style="margin:0;">Understand strengths, challenges, planetary periods and favourable windows for career, education and personal growth.</p>
      </article>
      <article class="card card-body reveal hover-lift">
        <h3 style="font-size:1.1rem;color:var(--maroon);">Marriage Compatibility</h3>
        <p class="text-muted" style="margin:0;">Ashta Koot matching with balanced Manglik and Nadi review — family-friendly discussion without unnecessary alarm.</p>
      </article>
      <article class="card card-body reveal hover-lift">
        <h3 style="font-size:1.1rem;color:var(--maroon);">Remedial Direction</h3>
        <p class="text-muted" style="margin:0;">Optional mantra, pooja, gemstone or Rudraksha guidance only when your chart supports it — explained clearly, never forced.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay about-split">
    <div class="reveal">
      <p class="section-eyebrow">Process</p>
      <h2 class="section-title">Simple Steps to Get Your Kundli</h2>
      <ul class="list-check">
        <li>Share accurate birth date, time and place</li>
        <li>Choose Free overview, Premium report or Matching service</li>
        <li>Receive chart preparation and clear interpretation</li>
        <li>Ask questions online, by phone, WhatsApp or offline in Greater Noida</li>
      </ul>
      <div class="btn-group" style="margin-top:1.5rem;">
        <a href="<?= aysr_url('contact.php') ?>" class="btn btn-primary">Book Kundli Consultation</a>
        <a href="<?= aysr_url('kundli/janam-kundli.php') ?>" class="btn btn-outline">View Janam Kundli</a>
      </div>
    </div>
    <div class="reveal">
      <p class="section-eyebrow">Serving NCR</p>
      <h2 class="section-title" style="font-size:clamp(1.4rem,3vw,1.85rem);">Greater Noida • Noida • Ghaziabad</h2>
      <p>Whether you need a first-time Janam Kundli, detailed Premium Kundli, or marriage matching for your family, sessions are available online and offline. Seekers from Pari Chowk, Knowledge Park, Sector 62, Sector 137, Indirapuram, Vaishali and nearby areas regularly consult with <?= htmlspecialchars($site['guru_short']) ?>.</p>
      <p style="margin-bottom:0;">Call <a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>"><?= htmlspecialchars($site['phone']) ?></a> or visit our <a href="<?= aysr_url('contact.php') ?>">contact page</a> to confirm your preferred format.</p>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay" style="max-width:840px;">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">FAQs</p>
      <h2 class="section-title">Kundli Services — Common Questions</h2>
    </div>
    <div class="reveal" style="margin-top:1.5rem;">
      <?php include __DIR__ . '/../components/faq.php'; ?>
    </div>
  </div>
</section>

<?php
$cta_title = 'Ready for Your Kundli Reading?';
$cta_text = 'Book a Janam Kundli, Premium report or marriage matching session with ' . $site['guru_name'] . ' — online or offline in Greater Noida.';
include __DIR__ . '/../components/cta.php';
include __DIR__ . '/../includes/footer.php';
?>
