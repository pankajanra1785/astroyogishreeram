<?php
/**
 * Location landing page template
 * Expects $location_key before include, e.g. 'greater-noida'
 */
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$loc = aysr_location_block($location_key);
if (!$loc) {
    http_response_code(404);
    include dirname(__DIR__) . '/404.php';
    exit;
}

$city = $loc['name'];
$page_title = 'Best Astrologer in ' . $city . ' | ' . $site['guru_name'] . ' | AstroYogiShreeRam';
$page_description = 'Trusted Vedic astrology, Kundli, marriage matching, Vastu & pooja services in ' . $city . ' by ' . $site['guru_name'] . '. Online, phone & offline consultations.';
$page_keywords = 'Best Astrologer in ' . $city . ', Vedic Astrologer ' . $city . ', Kundli ' . $city . ', Vastu Consultant ' . $city . ', Astrology Consultation ' . $city;
$page_canonical = aysr_canonical('locations/' . $location_key . '.php');
$page_image = 'assets/images/guru/guru-namaste.jpg';
$page_image_alt = $site['guru_name'] . ' — Astrologer serving ' . $city;

$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Locations', 'url' => 'locations/index.php'],
    ['label' => $city, 'url' => ''],
];
$banner_title = $loc['heading'];
$banner_sub = 'Ethical Vedic guidance for families & professionals in ' . $city;
$banner_image = 'assets/images/guru/guru-temple.jpg';

$nearby_services = [
    'kundli/janam-kundli.php' => 'Janam Kundli',
    'kundli/marriage-matching.php' => 'Marriage Matching',
    'services/career-astrology.php' => 'Career Astrology',
    'services/business-astrology.php' => 'Business Astrology',
    'services/home-vastu.php' => 'Home Vastu',
    'services/online-consultation.php' => 'Online Consultation',
    'pooja/navgraha-pooja.php' => 'Navgraha Pooja',
    'services/gemstone-consultation.php' => 'Gemstone Consultation',
];

$faqs = [
    [
        'q' => 'Is there a Vedic astrologer available for ' . $city . ' residents?',
        'a' => 'Yes. ' . $site['guru_name'] . ' provides astrology consultation for seekers in ' . $city . ' through online, phone, video and offline appointments by prior booking from Greater Noida.',
    ],
    [
        'q' => 'Which astrology services are popular in ' . $city . '?',
        'a' => 'Janam Kundli, marriage matching, career and business astrology, home/office Vastu, gemstone guidance and remedial poojas are frequently requested by families and professionals in ' . $city . '.',
    ],
    [
        'q' => 'Can I book an online consultation if I live in ' . $city . '?',
        'a' => 'Absolutely. Phone, WhatsApp video and online consultations are available for ' . $city . ' clients who prefer remote sessions without travelling.',
    ],
    [
        'q' => 'Do you cover nearby areas around ' . $city . '?',
        'a' => 'Yes. Service coverage includes nearby localities such as ' . implode(', ', $loc['nearby']) . ', along with Greater Noida, Noida and Ghaziabad.',
    ],
    [
        'q' => 'Are remedies compulsory after a reading?',
        'a' => 'No. Mantra, daan, pooja, Rudraksha or gemstone suggestions are offered only when your chart supports them and you are comfortable. Nothing is forced.',
    ],
];

include dirname(__DIR__) . '/includes/header.php';
include dirname(__DIR__) . '/includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay blog-layout">
    <div class="reveal">
      <article class="prose">
        <p><?= htmlspecialchars($loc['intro']) ?></p>
        <?php foreach ($loc['body'] as $para): ?>
          <p><?= htmlspecialchars($para) ?></p>
        <?php endforeach; ?>
        <p><strong>Nearby areas:</strong> <?= htmlspecialchars(implode(', ', $loc['nearby'])) ?></p>
        <p><?= htmlspecialchars($loc['cta']) ?></p>

        <h2>Popular Astrology Services for <?= htmlspecialchars($city) ?></h2>
        <p>Choose a service below or <a href="<?= aysr_url('contact.php') ?>">book a personalised consultation</a> with <?= htmlspecialchars($site['guru_name']) ?>.</p>
        <div class="grid-2" style="margin:1.5rem 0;">
          <?php foreach ($nearby_services as $path => $label): ?>
            <a class="card card-body hover-lift" href="<?= aysr_url($path) ?>" style="display:block;text-decoration:none;">
              <strong style="color:var(--maroon);"><?= htmlspecialchars($label) ?></strong>
              <span class="text-muted" style="display:block;font-size:0.85rem;margin-top:0.35rem;">Available for <?= htmlspecialchars($city) ?> seekers</span>
            </a>
          <?php endforeach; ?>
        </div>

        <h2>Other Service Cities</h2>
        <p>
          <?php foreach (aysr_all_locations() as $key => $other): ?>
            <?php if ($key === $location_key) continue; ?>
            <a href="<?= aysr_url('locations/' . $key . '.php') ?>">Astrologer in <?= htmlspecialchars($other['name']) ?></a>
            &nbsp;·&nbsp;
          <?php endforeach; ?>
          <a href="<?= aysr_url('locations/index.php') ?>">All locations</a>
        </p>
      </article>

      <?php if (!empty($faqs)): ?>
        <?php $faq_title = $faq_title ?? ('FAQs — Astrology in ' . $city); ?>
        <h2 style="margin-top:2.5rem;"><?= htmlspecialchars($faq_title) ?></h2>
        <?php include dirname(__DIR__) . '/components/faq.php'; ?>
      <?php endif; ?>
    </div>
    <?php include dirname(__DIR__) . '/includes/sidebar.php'; ?>
  </div>
</section>
<?php
include dirname(__DIR__) . '/components/cta.php';
include dirname(__DIR__) . '/includes/footer.php';
