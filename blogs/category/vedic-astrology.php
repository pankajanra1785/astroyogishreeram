<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$cat_slug = 'vedic-astrology';
$cat_name = 'Vedic Astrology';
$page_title = $cat_name . ' Articles | ' . $site['name'];
$page_description = 'Read expert articles on ' . $cat_name . ' by ' . $site['guru_name'] . '.';
$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Blogs', 'url' => 'blogs/index.php'],
    ['label' => $cat_name, 'url' => ''],
];
$banner_title = $cat_name;
$banner_sub = 'Insights & guidance from AstroYogiShreeRam';
$banner_image = 'assets/images/guru/guru-namaste.jpg';
$posts = aysr_blogs_by_category($cat_slug);
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay blog-layout">
    <div>
      <?php if (empty($posts)): ?>
        <p class="text-muted">Articles coming soon in this category.</p>
      <?php else: ?>
        <div class="grid-2">
          <?php foreach ($posts as $blog_slug => $blog): ?>
            <?php include __DIR__ . '/../../components/blog-card.php'; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
  </div>
</section>
<?php include __DIR__ . '/../../components/cta.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
