<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$page_title = 'Sacred Poojas Greater Noida | Navgraha, Ganesh, Lakshmi & Dosha Rituals | ' . $site['name'];
$page_description = 'Book authentic Navgraha, Ganesh, Lakshmi, Hanuman, Mahamrityunjaya, Satyanarayan and business growth poojas with ' . $site['guru_name'] . ' in Greater Noida, Noida & Ghaziabad. Dosha & protection rituals available.';
$page_keywords = 'Navgraha Pooja Greater Noida, Ganesh Pooja Noida, Lakshmi Pooja Ghaziabad, Mahamrityunjaya Jaap, Satyanarayan Katha, Kaal Sarp Dosh Pooja, Grah Shanti';
$page_canonical = aysr_canonical('pooja/index.php');

$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Pooja', 'url' => ''],
];
$banner_title = 'Sacred Poojas & Rituals';
$banner_sub = 'Divine sankalp, classical vidhi and sincere intention — online coordination or offline by appointment';
$banner_image = is_file(AYSR_ROOT . '/assets/images/pooja/navgraha-pooja.jpg')
    ? 'assets/images/pooja/navgraha-pooja.jpg'
    : 'assets/images/guru/guru-temple.jpg';

$pooja_services = aysr_services_by_category('Pooja');
$dosha_services = aysr_services_by_category('Dosha');
$protection_services = aysr_services_by_category('Protection');

$faqs = [
    [
        'q' => 'Which pooja should I book first?',
        'a' => 'Navgraha Pooja or Grah Shanti is often chosen for overall planetary pacification. For new beginnings, Ganesh Pooja is preferred. Prosperity intentions may suit Lakshmi Pooja or Satyanarayan Katha. Guru Ji can guide the right choice after reviewing your chart and sankalp.',
    ],
    [
        'q' => 'Do I need a Kundli before booking a pooja?',
        'a' => 'A birth chart helps tailor the sankalp and remedial focus, but it is not always mandatory for every ritual. Share your intention and available birth details when you enquire — we will advise what is appropriate.',
    ],
    [
        'q' => 'Can poojas be arranged for clients in Noida and Ghaziabad?',
        'a' => 'Yes. Families across Greater Noida, Noida and Ghaziabad can book rituals with clear guidance on muhurat, materials and process. Online coordination and offline appointments are both available.',
    ],
    [
        'q' => 'Are dosha poojas guaranteed to remove all problems?',
        'a' => 'No. Vedic rituals support harmony and spiritual alignment; they do not guarantee specific worldly outcomes. We explain the purpose of each ritual honestly and never sell fear-based packages.',
    ],
    [
        'q' => 'What is the difference between pooja and protection rituals?',
        'a' => 'Sacred poojas (Navgraha, Ganesh, Lakshmi, etc.) are sankalp-based worship rituals. Dosha and protection services address specific chart concerns such as Kaal Sarp, Pitru, Shani, Rahu-Ketu, or energetic protection — recommended only when relevant.',
    ],
    [
        'q' => 'How do I book a pooja with Guru Ji?',
        'a' => 'Use the contact form, call ' . $site['phone'] . ', or WhatsApp us with your preferred ritual, preferred dates and birth details if available. We confirm muhurat, process and next steps transparently.',
    ],
];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal" style="max-width:720px;margin:0 auto 2.75rem;">
      <p class="section-eyebrow" style="justify-content:center;">Sacred Rituals</p>
      <h2 class="section-title">Poojas Performed with Pure Intention</h2>
      <p class="section-sub mx-auto">
        At <?= htmlspecialchars($site['brand']) ?>, every pooja begins with clear sankalp and classical vidhi —
        never pressure, never unrealistic promises.
        <?= htmlspecialchars($site['guru_name']) ?> guides families across Greater Noida, Noida and Ghaziabad
        with dignity, transparency and spiritual sincerity.
      </p>
    </div>

    <div class="grid-3">
      <?php foreach ($pooja_services as $svc_slug => $svc): ?>
        <?php include __DIR__ . '/../components/service-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:2rem;">
      <p class="section-eyebrow" style="justify-content:center;">Dosha Rituals</p>
      <h2 class="section-title">Grah Shanti &amp; Dosha Support</h2>
      <p class="section-sub mx-auto">Chart-aligned remedial rituals when planetary patterns call for focused spiritual support — explained clearly, never fear-driven.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($dosha_services as $svc_slug => $svc): ?>
        <?php include __DIR__ . '/../components/service-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:2rem;">
      <p class="section-eyebrow" style="justify-content:center;">Protection</p>
      <h2 class="section-title">Energetic Protection Guidance</h2>
      <p class="section-sub mx-auto">Supportive rituals and counselling for those seeking protection-related guidance — with ethical assessment first.</p>
    </div>
    <div class="grid-3" style="max-width:820px;margin:0 auto;">
      <?php foreach ($protection_services as $svc_slug => $svc): ?>
        <?php include __DIR__ . '/../components/service-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:2rem;">
      <p class="section-eyebrow" style="justify-content:center;">Why Book With Us</p>
      <h2 class="section-title">Ethical Ritual Guidance</h2>
    </div>
    <div class="grid-3">
      <article class="card card-body reveal hover-lift">
        <h3 style="font-size:1.1rem;color:var(--maroon);">Sankalp First</h3>
        <p class="text-muted" style="margin:0;">Every ritual begins with your intention and, where helpful, chart context — so the pooja matches your real need.</p>
      </article>
      <article class="card card-body reveal hover-lift">
        <h3 style="font-size:1.1rem;color:var(--maroon);">Classical Vidhi</h3>
        <p class="text-muted" style="margin:0;">Mantra, offerings and procedure follow traditional understanding, explained in plain language for the family.</p>
      </article>
      <article class="card card-body reveal hover-lift">
        <h3 style="font-size:1.1rem;color:var(--maroon);">No Fear Selling</h3>
        <p class="text-muted" style="margin:0;">No guaranteed miracles, no compulsory packages. You always retain the freedom to proceed or pause.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay about-split">
    <div class="reveal">
      <p class="section-eyebrow">Process</p>
      <h2 class="section-title">How Pooja Booking Works</h2>
      <ul class="list-check">
        <li>Share your sankalp, preferred ritual and available dates</li>
        <li>Optionally share birth details for chart-aligned guidance</li>
        <li>Receive muhurat, preparation notes and transparent next steps</li>
        <li>Complete the ritual with devotion — online coordination or offline appointment</li>
      </ul>
      <div class="btn-group" style="margin-top:1.5rem;">
        <a href="<?= aysr_url('contact.php') ?>" class="btn btn-primary">Book a Pooja</a>
        <a href="<?= aysr_url('pooja/navgraha-pooja.php') ?>" class="btn btn-outline">Navgraha Pooja</a>
      </div>
    </div>
    <div class="reveal">
      <p class="section-eyebrow">Serving NCR</p>
      <h2 class="section-title" style="font-size:clamp(1.4rem,3vw,1.85rem);">Greater Noida • Noida • Ghaziabad</h2>
      <p>Families from Pari Chowk, Knowledge Park, Sector 62, Sector 137, Indirapuram, Vaishali, Vasundhara and nearby areas regularly book poojas and dosha rituals with <?= htmlspecialchars($site['guru_short']) ?>.</p>
      <p style="margin-bottom:0;">Call <a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>"><?= htmlspecialchars($site['phone']) ?></a> or visit our <a href="<?= aysr_url('contact.php') ?>">contact page</a> to confirm muhurat and format.</p>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay" style="max-width:840px;">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">FAQs</p>
      <h2 class="section-title">Pooja &amp; Rituals — Common Questions</h2>
    </div>
    <div class="reveal" style="margin-top:1.5rem;">
      <?php include __DIR__ . '/../components/faq.php'; ?>
    </div>
  </div>
</section>

<?php
$cta_title = 'Ready to Book a Sacred Pooja?';
$cta_text = 'Connect with ' . $site['guru_name'] . ' for Navgraha, Ganesh, Lakshmi, dosha or protection rituals — ethical guidance in Greater Noida, Noida and Ghaziabad.';
include __DIR__ . '/../components/cta.php';
include __DIR__ . '/../includes/footer.php';
?>
