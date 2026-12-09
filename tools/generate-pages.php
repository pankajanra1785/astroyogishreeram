<?php
/**
 * One-time page generator — creates thin wrappers for all services, zodiac, blogs
 * Run: php tools/generate-pages.php
 */
$root = dirname(__DIR__);
require_once $root . '/config/services.php';
require_once $root . '/config/zodiac.php';
require_once $root . '/config/blogs.php';

$created = 0;

foreach ($services as $slug => $svc) {
    $folder = $svc['folder'] ?? 'services';
    $dir = $root . DIRECTORY_SEPARATOR . $folder;
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $content = "<?php\n\$service_slug = '{$slug}';\nrequire_once __DIR__ . '/../templates/service-page.php';\n";
    file_put_contents($dir . DIRECTORY_SEPARATOR . $slug . '.php', $content);
    $created++;
}

foreach ($zodiac_signs as $slug => $z) {
    $dir = $root . DIRECTORY_SEPARATOR . 'horoscope' . DIRECTORY_SEPARATOR . 'zodiac';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $content = "<?php\n\$zodiac_slug = '{$slug}';\nrequire_once __DIR__ . '/../../templates/zodiac-page.php';\n";
    file_put_contents($dir . DIRECTORY_SEPARATOR . $slug . '.php', $content);
    $created++;
}

foreach ($blogs as $slug => $b) {
    $dir = $root . DIRECTORY_SEPARATOR . 'blogs';
    $content = "<?php\n\$blog_slug = '{$slug}';\nrequire_once __DIR__ . '/../templates/blog-single.php';\n";
    file_put_contents($dir . DIRECTORY_SEPARATOR . $slug . '.php', $content);
    $created++;
}

foreach ($blog_categories as $cat_slug => $cat_name) {
    $dir = $root . DIRECTORY_SEPARATOR . 'blogs' . DIRECTORY_SEPARATOR . 'category';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $safe_name = var_export($cat_name, true);
    $content = <<<PHP
<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
\$cat_slug = '{$cat_slug}';
\$cat_name = {$safe_name};
\$page_title = \$cat_name . ' Articles | ' . \$site['name'];
\$page_description = 'Read expert articles on ' . \$cat_name . ' by ' . \$site['guru_name'] . '.';
\$breadcrumb = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Blogs', 'url' => 'blogs/index.php'],
    ['label' => \$cat_name, 'url' => ''],
];
\$banner_title = \$cat_name;
\$banner_sub = 'Insights & guidance from AstroYogiShreeRam';
\$banner_image = 'assets/images/guru/guru-namaste.jpg';
\$posts = aysr_blogs_by_category(\$cat_slug);
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay blog-layout">
    <div>
      <?php if (empty(\$posts)): ?>
        <p class="text-muted">Articles coming soon in this category.</p>
      <?php else: ?>
        <div class="grid-2">
          <?php foreach (\$posts as \$blog_slug => \$blog): ?>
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

PHP;
    file_put_contents($dir . DIRECTORY_SEPARATOR . $cat_slug . '.php', $content);
    $created++;
}

echo "Generated {$created} pages.\n";
