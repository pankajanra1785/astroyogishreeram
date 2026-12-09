<?php
require_once __DIR__ . '/includes/bootstrap.php';
$page_title = 'Frequently Asked Questions | ' . $site['name'];
$page_description = 'Answers about Vedic consultations, Kundli, poojas, remedies and booking with ' . $site['guru_name'] . '.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'FAQs','url'=>'']];
$banner_title = 'FAQs';
$banner_sub = 'Clear answers for your spiritual journey';
$banner_image = 'assets/images/guru/guru-cosmic.jpg';
$faqs = [
  ['q'=>'What makes AstroYogiShreeRam different?','a'=>'We combine classical Vedic precision with ethical, fear-free guidance and premium personal care.'],
  ['q'=>'How accurate is online Kundli reading?','a'=>'With correct birth details, online analysis is as accurate as in-person. Charts are cast with the same methods.'],
  ['q'=>'Do remedies guarantee results?','a'=>'Remedies support planetary balance and intention. Results vary; we never promise miracles — only sincere guidance.'],
  ['q'=>'Can I book pooja remotely?','a'=>'Yes. Sankalp can be taken in your name; rituals are performed with devotion and optional video updates.'],
  ['q'=>'Which is better — Moon sign or Sun sign horoscope?','a'=>'Vedic tradition prioritizes Moon sign (Rashi) for daily forecasts, while full Kundli uses Lagna and more.'],
  ['q'=>'How do I prepare for a consultation?','a'=>'Keep birth details ready, note your top 3 questions, and sit in a calm space for the call.'],
  ['q'=>'Are gemstones mandatory?','a'=>'No. Gemstones are optional and only recommended when your chart truly supports them.'],
  ['q'=>'Do you help with manglik / dosha concerns?','a'=>'Yes — with careful analysis, cancellation yogas and appropriate remedies rather than fear.'],
];
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay" style="max-width:840px;">
    <div class="reveal"><?php include __DIR__ . '/components/faq.php'; ?></div>
  </div>
</section>
<?php include __DIR__ . '/components/cta.php'; include __DIR__ . '/includes/footer.php'; ?>
