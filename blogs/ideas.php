<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/blog-ideas.php';

$page_robots = 'noindex, follow';
$page_title = 'Blog Ideas (Internal) | ' . $site['name'];
$page_description = 'Internal editorial list of planned blog topics for AstroYogiShreeRam — not for public indexing.';
$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Blogs', 'url' => 'blogs/index.php'],
    ['label' => 'Ideas', 'url' => ''],
];
$banner_title = 'Blog Ideas';
$banner_sub = count($blog_ideas) . ' editorial topics for AstroYogiShreeRam';
$banner_image = 'assets/images/guru/guru-cosmic.jpg';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay">
    <p class="text-muted reveal" style="margin-bottom:2rem;">
      Internal editorial pipeline — <?= count($blog_ideas) ?> planned articles across astrology, Kundli, marriage, career, Vastu, pooja and more.
    </p>
    <div class="grid-2">
      <?php foreach ($blog_ideas as $idea): ?>
        <article class="glass reveal blog-idea-card" style="padding:1.5rem;">
          <div style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:center;margin-bottom:0.75rem;">
            <span class="badge" style="font-size:0.75rem;text-transform:capitalize;">
              <?= htmlspecialchars(str_replace('-', ' ', $idea['category'])) ?>
            </span>
            <code style="font-size:0.8rem;opacity:0.85;"><?= htmlspecialchars($idea['slug']) ?></code>
          </div>
          <h2 style="font-size:1.15rem;margin-bottom:0.5rem;"><?= htmlspecialchars($idea['h1']) ?></h2>
          <p style="font-size:0.85rem;margin-bottom:0.35rem;"><strong>SEO title:</strong> <?= htmlspecialchars($idea['seo_title']) ?></p>
          <p class="text-muted" style="font-size:0.85rem;margin-bottom:1rem;"><?= htmlspecialchars($idea['meta_description']) ?></p>
          <h3 style="font-size:0.95rem;margin-bottom:0.5rem;">Outline</h3>
          <ul style="font-size:0.88rem;padding-left:1.25rem;margin:0;">
            <?php foreach ($idea['outline'] as $heading): ?>
              <li style="margin-bottom:0.35rem;"><?= htmlspecialchars($heading) ?></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
