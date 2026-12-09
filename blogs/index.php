<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$page_title = 'Astrology Blog | Kundli, Remedies, Vastu & Horoscope Articles | ' . $site['name'];
$page_description = 'Read expert Vedic astrology articles on Kundli, Manglik Dosha, Vastu, numerology, gemstones and spirituality by ' . $site['guru_name'] . ' — practical Jyotish wisdom for Greater Noida, Noida & Ghaziabad.';
$page_keywords = 'Astrology Blog, Vedic Astrology Articles, Janam Kundli Guide, Vastu Tips, Numerology Blog, Horoscope Tips, Remedies';
$page_canonical = aysr_canonical('blogs/index.php');

$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Blog', 'url' => ''],
];
$banner_title = 'Astrology Blog';
$banner_sub = 'Practical Jyotish wisdom — Kundli, remedies, Vastu, numerology and spiritual living';
$banner_image = 'assets/images/guru/guru-namaste.jpg';

$sorted_blogs = $blogs;
uasort($sorted_blogs, fn($a, $b) => strcmp($b['date'], $a['date']));
$featured_slug = array_key_first($sorted_blogs);
$featured = $sorted_blogs[$featured_slug] ?? null;
$rest_blogs = $sorted_blogs;
if ($featured_slug) {
    unset($rest_blogs[$featured_slug]);
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>

<section class="section blog-index">
  <div class="container-ay">
    <div class="text-center reveal" style="max-width:720px;margin:0 auto 2.25rem;">
      <p class="section-eyebrow" style="justify-content:center;">Knowledge Hub</p>
      <h2 class="section-title">Guides for Seekers &amp; Students of Jyotish</h2>
      <p class="section-sub mx-auto">
        Clear, ethical articles from <?= htmlspecialchars($site['guru_name']) ?> —
        so ancient wisdom becomes useful in everyday decisions across Greater Noida, Noida and Ghaziabad.
      </p>
    </div>

    <nav class="blog-cats reveal" aria-label="Blog categories">
      <a href="<?= aysr_url('blogs/index.php') ?>" class="blog-cat-chip is-active">All Articles</a>
      <?php foreach ($blog_categories as $cs => $cn): ?>
        <a href="<?= aysr_url('blogs/category/' . $cs . '.php') ?>" class="blog-cat-chip"><?= htmlspecialchars($cn) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="blog-layout">
      <div class="blog-main">
        <?php if ($featured): ?>
          <div class="reveal" style="margin-bottom:2rem;">
            <p class="blog-featured-label">Latest Article</p>
            <?php
            $blog_slug = $featured_slug;
            $blog = $featured;
            $blog_card_featured = true;
            include __DIR__ . '/../components/blog-card.php';
            ?>
          </div>
        <?php endif; ?>

        <?php if ($rest_blogs): ?>
          <div class="blog-grid">
            <?php foreach ($rest_blogs as $blog_slug => $blog): ?>
              <?php include __DIR__ . '/../components/blog-card.php'; ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="blog-newsletter reveal">
          <div>
            <h3>Stay Connected with Jyotish Insights</h3>
            <p>Get occasional guidance notes and article updates. Frontend form — connect your email tool later.</p>
          </div>
          <form data-validate data-success="<?= aysr_url('thank-you.php') ?>" class="blog-newsletter-form" novalidate>
            <label class="sr-only" for="blog-email">Email</label>
            <input class="form-control" type="email" id="blog-email" name="email" required placeholder="Your email address" autocomplete="email">
            <button class="btn btn-gold" type="submit">Subscribe</button>
          </form>
        </div>
      </div>

      <?php include __DIR__ . '/../includes/sidebar.php'; ?>
    </div>
  </div>
</section>

<?php
$cta_title = 'Have a Personal Question Beyond the Blog?';
$cta_text = 'Book a consultation with ' . $site['guru_name'] . ' for chart-based guidance tailored to your life — online or in Greater Noida.';
include __DIR__ . '/../components/cta.php';
include __DIR__ . '/../includes/footer.php';
?>
