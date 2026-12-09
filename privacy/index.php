<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$page_title = 'Privacy Policy | ' . $site['name'];
$page_description = 'Privacy policy for AstroYogiShreeRam.com — how we handle your information.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Privacy Policy','url'=>'']];
$banner_title = 'Privacy Policy';
$banner_sub = 'Your trust is sacred';
$banner_image = 'assets/images/guru/guru-namaste.jpg';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay prose" style="max-width:800px;">
    <p>This Privacy Policy explains how <?= htmlspecialchars($site['legal_name']) ?> collects and uses information when you interact with our website and consultation forms.</p>
    <h2>Information We Collect</h2>
    <p>We may collect your name, email, phone number, birth details and messages you voluntarily submit through contact forms or messaging channels.</p>
    <h2>How We Use Information</h2>
    <p>Information is used solely to respond to enquiries, deliver consultations, improve our services and communicate updates you request.</p>
    <h2>Data Protection</h2>
    <p>We treat birth details and personal communications with confidentiality. We do not sell personal data to third parties.</p>
    <h2>Cookies</h2>
    <p>Basic analytics or functional cookies may be used when backend services are connected. You can control cookies via your browser settings.</p>
    <h2>Contact</h2>
    <p>For privacy requests, email <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>.</p>
    <p class="text-muted" style="font-size:0.85rem;">Last updated: July 2026. This is a frontend placeholder policy — replace with legal counsel-approved text before production launch.</p>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
