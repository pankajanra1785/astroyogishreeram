<?php
require_once __DIR__ . '/includes/bootstrap.php';
$page_title = 'Thank You | ' . $site['name'];
$page_description = 'Your consultation request has been received.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Thank You','url'=>'']];
$banner_title = 'Thank You';
$banner_sub = 'Your message has been received with gratitude';
$banner_image = 'assets/images/guru/guru-namaste.jpg';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay text-center" style="max-width:640px;">
    <div class="ornament">✦</div>
    <h2 class="section-title">We Will Connect Soon</h2>
    <p class="section-sub mx-auto">Namaste. Our team will review your request and reach out during office hours. For faster assistance, WhatsApp or call us.</p>
    <div class="btn-group" style="justify-content:center;">
      <a href="<?= aysr_url('index.php') ?>" class="btn btn-primary">Back to Home</a>
      <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>" class="btn btn-gold" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
