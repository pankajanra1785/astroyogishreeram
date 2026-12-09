<?php
/**
 * Template: Single Blog Post
 * Requires: $blog_slug
 */
require_once __DIR__ . '/../includes/bootstrap.php';

$blog = aysr_get_blog($blog_slug);
if (!$blog) {
    header('Location: ' . aysr_url('404.php'));
    exit;
}

$cat_slug = $blog['category'] ?? '';
$cat_label = $blog_categories[$cat_slug] ?? $cat_slug;
$post_url = aysr_canonical('blogs/' . $blog_slug . '.php');
$post_url_enc = rawurlencode($post_url);
$share_text = rawurlencode($blog['title'] . ' — ' . $site['brand']);

$page_title = $blog['title'] . ' | ' . $site['name'];
$page_description = $blog['excerpt'];
$page_keywords = implode(', ', $blog['tags'] ?? []) . ', astrology blog, Vedic astrology';
$page_image = $blog['image'];
$page_image_alt = $blog['title'];
$page_canonical = $post_url;

$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Blog', 'url' => 'blogs/index.php'],
    ['label' => $cat_label, 'url' => 'blogs/category/' . $cat_slug . '.php'],
    ['label' => $blog['title'], 'url' => ''],
];
$banner_title = $blog['title'];
$banner_sub = $cat_label . ' • ' . ($blog['read_time'] ?? '5 min') . ' read';
$banner_image = $blog['image'];

$schema_article = [
    'headline' => $blog['title'],
    'description' => $blog['excerpt'],
];

$related = aysr_recent_blogs(3, $blog_slug);
$tags = $blog['tags'] ?? [];
$content_paras = $blog['content'] ?? [];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/page-banner.php';
?>

<section class="section blog-single">
  <div class="container-ay blog-layout">
    <article class="blog-article reveal">
      <div class="blog-article-meta">
        <a class="blog-cat" href="<?= aysr_url('blogs/category/' . $cat_slug . '.php') ?>"><?= htmlspecialchars($cat_label) ?></a>
        <span><?= date('F j, Y', strtotime($blog['date'])) ?></span>
        <span><?= htmlspecialchars($blog['read_time'] ?? '5 min') ?> read</span>
      </div>

      <figure class="blog-article-hero">
        <img
          src="<?= aysr_asset($blog['image']) ?>"
          alt="<?= htmlspecialchars($blog['title']) ?>"
          width="1200"
          height="675"
          loading="eager"
          decoding="async"
        >
      </figure>

      <p class="blog-article-byline">
        By <strong><?= htmlspecialchars($blog['author'] ?? $site['guru_name']) ?></strong>
        · <?= htmlspecialchars($site['brand']) ?>
      </p>

      <p class="blog-article-lead"><?= htmlspecialchars($blog['excerpt']) ?></p>

      <div class="prose blog-prose">
        <?php foreach ($content_paras as $i => $para): ?>
          <?php if ($i === 1 && count($content_paras) > 2): ?>
            <aside class="blog-callout">
              <strong>Guru Ji’s note</strong>
              <p>Astrology illuminates tendencies and timing — it does not replace effort, medical advice or personal responsibility. Read with awareness, not fear.</p>
            </aside>
          <?php endif; ?>
          <p><?= htmlspecialchars($para) ?></p>
        <?php endforeach; ?>
      </div>

      <?php if ($tags): ?>
        <div class="blog-tags">
          <span class="blog-tags-label">Tags</span>
          <?php foreach ($tags as $tag): ?>
            <span class="blog-tag"><?= htmlspecialchars($tag) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="blog-share">
        <span class="blog-share-label">Share this article</span>
        <div class="share-btns">
          <a href="https://wa.me/?text=<?= $share_text ?>%20<?= $post_url_enc ?>" target="_blank" rel="noopener">WhatsApp</a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $post_url_enc ?>" target="_blank" rel="noopener">Facebook</a>
          <a href="https://twitter.com/intent/tweet?text=<?= $share_text ?>&url=<?= $post_url_enc ?>" target="_blank" rel="noopener">Twitter</a>
          <a href="#" class="blog-share-native" data-share-title="<?= htmlspecialchars($blog['title'], ENT_QUOTES) ?>" data-share-url="<?= htmlspecialchars($post_url, ENT_QUOTES) ?>">Share</a>
        </div>
      </div>

      <div class="blog-author-box">
        <div class="blog-author-avatar" aria-hidden="true">ॐ</div>
        <div>
          <h3><?= htmlspecialchars($site['guru_name']) ?></h3>
          <p><?= htmlspecialchars($site['guru_title']) ?>. Writing practical Vedic guidance for families across Greater Noida, Noida and Ghaziabad — with ethical, fear-free Jyotish.</p>
          <a href="<?= aysr_url('about.php') ?>" class="btn btn-outline btn-sm">About Guru Ji</a>
        </div>
      </div>

      <div class="blog-nav-links">
        <a href="<?= aysr_url('blogs/index.php') ?>">← All Articles</a>
        <a href="<?= aysr_url('blogs/category/' . $cat_slug . '.php') ?>"><?= htmlspecialchars($cat_label) ?> →</a>
      </div>
    </article>

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>
  </div>
</section>

<?php if ($related): ?>
<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:1.75rem;">
      <p class="section-eyebrow" style="justify-content:center;">Keep Reading</p>
      <h2 class="section-title">Related Articles</h2>
    </div>
    <div class="blog-grid reveal">
      <?php foreach ($related as $rel_slug => $rel_blog): ?>
        <?php
        $blog_slug = $rel_slug;
        $blog = $rel_blog;
        $blog_card_featured = false;
        include __DIR__ . '/../components/blog-card.php';
        ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$cta_title = 'Need Personal Guidance on This Topic?';
$cta_text = 'Book a consultation with ' . $site['guru_name'] . ' for chart-based clarity — online, phone or offline in Greater Noida.';
include __DIR__ . '/../components/cta.php';
?>
<script>
document.querySelectorAll('.blog-share-native').forEach(function (btn) {
  btn.addEventListener('click', function (e) {
    e.preventDefault();
    var title = btn.getAttribute('data-share-title') || document.title;
    var url = btn.getAttribute('data-share-url') || location.href;
    if (navigator.share) {
      navigator.share({ title: title, url: url }).catch(function () {});
    } else if (navigator.clipboard) {
      navigator.clipboard.writeText(url);
      btn.textContent = 'Link Copied';
      setTimeout(function () { btn.textContent = 'Share'; }, 1600);
    }
  });
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
