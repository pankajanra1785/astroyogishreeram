<?php
/**
 * Component: Service Card — image-based (no icons)
 * Expects $svc_slug, $svc (array)
 */
$folder = $svc['folder'] ?? 'services';
$img = $svc['card_image'] ?? $svc['image'] ?? aysr_service_image($svc_slug, $svc);
$alt = ($svc['title'] ?? 'Service') . ' — AstroYogiShreeRam Greater Noida';
?>
<a href="<?= aysr_url($folder . '/' . $svc_slug . '.php') ?>" class="card service-card hover-lift">
  <div class="service-card-media">
    <img
      src="<?= aysr_asset($img) ?>"
      alt="<?= htmlspecialchars($alt) ?>"
      title="<?= htmlspecialchars($svc['title'] ?? '') ?>"
      loading="lazy"
      decoding="async"
      width="800"
      height="560"
    >
  </div>
  <div class="service-card-body">
    <h3><?= htmlspecialchars($svc['title']) ?></h3>
    <p><?= htmlspecialchars($svc['short']) ?></p>
    <span class="btn btn-outline btn-sm">Learn More</span>
  </div>
</a>
