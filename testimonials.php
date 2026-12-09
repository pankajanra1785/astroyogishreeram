<?php
require_once __DIR__ . '/includes/bootstrap.php';
$page_title = 'Testimonials & Success Stories | ' . $site['name'];
$page_description = 'Read client testimonials, Google reviews and success stories from consultations with ' . $site['guru_name'] . '.';
$breadcrumb = [['label'=>'Home','url'=>'index.php'],['label'=>'Testimonials','url'=>'']];
$banner_title = 'Testimonials';
$banner_sub = 'Real journeys. Real transformation.';
$banner_image = 'assets/images/guru/guru-namaste.jpg';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';

$testimonials = [
  ['name'=>'Ananya Sharma','place'=>'Delhi','initial'=>'A','text'=>'Guru Ji explained my Kundli with such clarity. Career remedies worked beautifully.'],
  ['name'=>'Rahul Mehta','place'=>'Mumbai','initial'=>'R','text'=>'Honest marriage matching — we felt guided, never pressured.'],
  ['name'=>'Priya Nair','place'=>'Bengaluru','initial'=>'P','text'=>'Online video consultation felt deeply personal and accurate.'],
  ['name'=>'Vikram Singh','place'=>'Jaipur','initial'=>'V','text'=>'Business muhurat changed our launch momentum completely.'],
  ['name'=>'Sneha Patel','place'=>'Ahmedabad','initial'=>'S','text'=>'Gemstone advice after proper analysis — tangible results.'],
  ['name'=>'Arjun Kapoor','place'=>'Chandigarh','initial'=>'A','text'=>'Sade Sati guidance brought calm and disciplined focus.'],
];
$reviews = [
  ['name'=>'Neha G.','text'=>'Best astrologer we have consulted. Precise and kind.'],
  ['name'=>'Karan D.','text'=>'Detailed Kundli report, easy to understand.'],
  ['name'=>'Meera S.','text'=>'Pooja arrangements were seamless and sacred.'],
  ['name'=>'Amit R.','text'=>'Foreign settlement timing guidance was excellent.'],
];
$before_after = [
  ['title'=>'Career Clarity','before'=>'Confused job switches','after'=>'Aligned role & timing'],
  ['title'=>'Marriage Harmony','before'=>'Matching anxiety','after'=>'Confident, peaceful union'],
  ['title'=>'Business Growth','before'=>'Stalled cash flow','after'=>'Fresh momentum & muhurat'],
];
?>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal"><p class="section-eyebrow" style="justify-content:center;">Stories</p><h2 class="section-title">Client Testimonials</h2></div>
    <div class="grid-3">
      <?php foreach ($testimonials as $t): include __DIR__ . '/components/testimonial-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal"><h2 class="section-title">Google Reviews</h2></div>
    <div class="grid-4">
      <?php foreach ($reviews as $r): include __DIR__ . '/components/review-card.php'; endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal"><h2 class="section-title">Before & After</h2></div>
    <div class="grid-3">
      <?php foreach ($before_after as $ba): ?>
        <div class="card card-body reveal text-center">
          <h3 style="font-size:1.1rem;"><?= htmlspecialchars($ba['title']) ?></h3>
          <p class="text-muted" style="font-size:0.9rem;"><strong>Before:</strong> <?= htmlspecialchars($ba['before']) ?></p>
          <div class="ornament">↓</div>
          <p style="color:var(--maroon);font-size:0.95rem;"><strong>After:</strong> <?= htmlspecialchars($ba['after']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container-ay">
    <div class="text-center reveal"><h2 class="section-title">Video Testimonials</h2></div>
    <div class="grid-2 reveal">
      <div class="video-thumb"><img src="<?= aysr_asset('assets/images/guru/guru-temple.jpg') ?>" alt="Video testimonial" loading="lazy"><div class="play"><span>▶</span></div></div>
      <div class="video-thumb"><img src="<?= aysr_asset('assets/images/guru/guru-cosmic.jpg') ?>" alt="Client success story video" loading="lazy"><div class="play"><span>▶</span></div></div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/components/cta.php'; include __DIR__ . '/includes/footer.php'; ?>
