<?php
/**
 * Component: Blog Card
 * Expects $blog_slug, $blog
 * Optional: $blog_card_featured = true for large featured layout
 */
$cat_label = $blog_categories[$blog['category']] ?? $blog['category'];
$is_featured = !empty($blog_card_featured);
$card_class = 'card blog-card hover-lift' . ($is_featured ? ' blog-card-featured' : '');
?>
<article class="<?= $card_class ?>">
  <a href="<?= aysr_url('blogs/' . $blog_slug . '.php') ?>" class="thumb">
    <img
      src="<?= aysr_asset($blog['image']) ?>"
      alt="<?= htmlspecialchars($blog['title']) ?>"
      loading="<?= $is_featured ? 'eager' : 'lazy' ?>"
      decoding="async"
      width="800"
      height="500"
    >
  </a>
  <div class="blog-card-body">
    <div class="meta">
      <span class="blog-cat"><?= htmlspecialchars($cat_label) ?></span>
      <span><?= date('M j, Y', strtotime($blog['date'])) ?></span>
      <?php if (!empty($blog['read_time'])): ?>
        <span><?= htmlspecialchars($blog['read_time']) ?> read</span>
      <?php endif; ?>
    </div>
    <h3>
      <a href="<?= aysr_url('blogs/' . $blog_slug . '.php') ?>"><?= htmlspecialchars($blog['title']) ?></a>
    </h3>
    <p class="blog-excerpt"><?= htmlspecialchars($blog['excerpt']) ?></p>
    <a href="<?= aysr_url('blogs/' . $blog_slug . '.php') ?>" class="btn btn-outline btn-sm">Read Article</a>
  </div>
</article>
<?php
$blog_card_featured = false;
?>
