<?php
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page_title = 'Page Not Found | ' . $site['name'];
$page_description = 'The page you are looking for could not be found.';
$header_transparent = false;
include __DIR__ . '/includes/header.php';
?>
<section class="error-page">
  <div>
    <div class="code">404</div>
    <h1>Path Not Found</h1>
    <p class="text-muted" style="max-width:420px;margin:0.75rem auto 1.75rem;">This page has drifted from the cosmic map. Let us guide you back.</p>
    <div class="btn-group" style="justify-content:center;">
      <a href="<?= aysr_url('index.php') ?>" class="btn btn-gold">Go Home</a>
      <a href="<?= aysr_url('contact.php') ?>" class="btn btn-outline">Contact</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
