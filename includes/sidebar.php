<?php
/**
 * Optional sidebar — recent blogs / services
 */
$side_blogs = aysr_recent_blogs(5);
$side_services = aysr_featured_services(6);
?>
<aside class="sidebar">
  <div class="sidebar-widget glass">
    <h4>Search</h4>
    <form action="<?= aysr_url('search.php') ?>" method="get" class="search-box" style="max-width:none;">
      <input type="search" name="q" class="form-control" placeholder="Search..." aria-label="Search">
    </form>
  </div>
  <div class="sidebar-widget glass">
    <h4>Recent Articles</h4>
    <div class="sidebar-list">
      <?php foreach ($side_blogs as $slug => $post): ?>
        <a href="<?= aysr_url('blogs/' . $slug . '.php') ?>"><?= htmlspecialchars($post['title']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="sidebar-widget glass">
    <h4>Popular Services</h4>
    <div class="sidebar-list">
      <?php foreach ($side_services as $slug => $svc): ?>
        <a href="<?= aysr_url(($svc['folder'] ?? 'services') . '/' . $slug . '.php') ?>"><?= htmlspecialchars($svc['title']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="sidebar-widget" style="background:linear-gradient(135deg,var(--maroon),var(--maroon-dark));color:#fff;border-radius:var(--radius);">
    <h4 style="color:var(--gold);border-color:rgba(212,175,55,0.3);">Need Guidance?</h4>
    <p style="font-size:0.9rem;opacity:0.9;margin-bottom:1rem;">Book a personal consultation with <?= htmlspecialchars($site['guru_name']) ?>.</p>
    <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-sm">Book Now</a>
  </div>
</aside>
