<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$page_title = 'Terms of Service | ' . $site['name'];
$page_description = 'Terms of service for consultations and website use at AstroYogiShreeRam.com.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Terms of Service','url'=>'']];
$banner_title = 'Terms of Service';
$banner_sub = 'Guidance offered with integrity';
$banner_image = 'assets/images/guru/guru-cosmic.jpg';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay prose" style="max-width:800px;">
    <p>By using <?= htmlspecialchars($site['domain']) ?>, you agree to these Terms of Service.</p>
    <h2>Nature of Guidance</h2>
    <p>Astrology consultations are spiritual and advisory in nature. They do not replace medical, legal, financial or psychological professional advice.</p>
    <h2>Accuracy of Birth Details</h2>
    <p>Clients are responsible for providing accurate birth information. Incorrect details may affect the quality of analysis.</p>
    <h2>Bookings & Communication</h2>
    <p>Consultation slots are confirmed after mutual agreement via call, WhatsApp or email. Frontend forms collect intent; payment systems may be added later.</p>
    <h2>Intellectual Property</h2>
    <p>Website content, branding and materials remain the property of <?= htmlspecialchars($site['legal_name']) ?>.</p>
    <h2>Limitation of Liability</h2>
    <p>We provide guidance in good faith. Outcomes in life depend on many factors beyond astrology alone.</p>
    <h2>Contact</h2>
    <p>Questions about these terms: <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>.</p>
    <p class="text-muted" style="font-size:0.85rem;">Last updated: July 2026. Replace with counsel-approved terms before commercial launch.</p>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
