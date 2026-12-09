<?php
require_once __DIR__ . '/includes/bootstrap.php';
$q = trim($_GET['q'] ?? '');
$page_title = ($q ? 'Search: ' . $q : 'Search') . ' | ' . $site['name'];
$page_description = 'Search services, blogs and guidance on AstroYogiShreeRam.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Search','url'=>'']];
$banner_title = 'Search';
$banner_sub = 'Find services, articles and zodiac insights';
$banner_image = 'assets/images/guru/guru-namaste.jpg';

$results = [];
if ($q !== '') {
  $ql = strtolower($q);
  foreach ($services as $slug => $svc) {
    if (str_contains(strtolower($svc['title'] . ' ' . $svc['short'] . ' ' . $svc['category']), $ql)) {
      $results[] = ['type'=>'Service','title'=>$svc['title'],'url'=>($svc['folder']??'services').'/'.$slug.'.php','ex'=>$svc['short']];
    }
  }
  foreach ($blogs as $slug => $blog) {
    if (str_contains(strtolower($blog['title'] . ' ' . $blog['excerpt']), $ql)) {
      $results[] = ['type'=>'Blog','title'=>$blog['title'],'url'=>'blogs/'.$slug.'.php','ex'=>$blog['excerpt']];
    }
  }
  foreach ($zodiac_signs as $slug => $z) {
    if (str_contains(strtolower($z['title'] . ' ' . $z['sanskrit']), $ql)) {
      $results[] = ['type'=>'Zodiac','title'=>$z['title'].' Horoscope','url'=>'horoscope/zodiac/'.$slug.'.php','ex'=>$z['overview']];
    }
  }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';
?>
<section class="section">
  <div class="container-ay" style="max-width:800px;">
    <form action="<?= aysr_url('search.php') ?>" method="get" class="search-box reveal" style="margin-bottom:2.5rem;">
      <input type="search" name="q" class="form-control" value="<?= htmlspecialchars($q) ?>" placeholder="Search Kundli, Pooja, Aries..." required>
      <button class="btn btn-primary" type="submit">Search</button>
    </form>
    <?php if ($q === ''): ?>
      <p class="text-muted text-center">Enter a keyword to explore services and articles.</p>
    <?php elseif (!$results): ?>
      <p class="text-center">No results for “<?= htmlspecialchars($q) ?>”. Try another term or <a href="<?= aysr_url('contact.php') ?>">contact us</a>.</p>
    <?php else: ?>
      <p class="text-muted" style="margin-bottom:1.5rem;"><?= count($results) ?> result(s) for “<?= htmlspecialchars($q) ?>”</p>
      <?php foreach ($results as $r): ?>
        <a href="<?= aysr_url($r['url']) ?>" class="card card-body hover-lift" style="display:block;margin-bottom:1rem;">
          <span style="font-size:0.7rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold-dark);"><?= htmlspecialchars($r['type']) ?></span>
          <h3 style="font-size:1.1rem;margin:0.35rem 0;"><?= htmlspecialchars($r['title']) ?></h3>
          <p class="text-muted" style="font-size:0.9rem;margin:0;"><?= htmlspecialchars(substr($r['ex'], 0, 140)) ?>…</p>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
