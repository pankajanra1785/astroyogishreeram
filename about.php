<?php
require_once __DIR__ . '/includes/bootstrap.php';

$page_title = 'About Jyotishacharya Shree Ram Sharma | Best Astrologer Greater Noida';
$page_description = 'Meet Jyotishacharya Shree Ram Sharma — trusted Vedic astrologer in Greater Noida, Noida & Ghaziabad. EEAT-backed expertise, ethical Jyotish, 15+ years serving NCR families.';
$page_keywords = 'About Jyotishacharya Shree Ram Sharma, Best Astrologer Greater Noida, Vedic Astrologer Noida, Jyotish Expert Ghaziabad, Ethical Astrology Consultation NCR';
$page_canonical = aysr_canonical('about.php');
$page_image = 'assets/images/guru/guru-namaste.jpg';
$page_image_alt = $site['guru_name'] . ' — Vedic astrologer in Greater Noida';

$breadcrumb = [['label' => 'Home', 'url' => 'index.php'], ['label' => 'About', 'url' => '']];
$banner_title = 'About Guru Ji';
$banner_sub = $site['guru_title'] . ' • ' . $site['experience'] . ' Years of Sacred Practice';
$banner_image = 'assets/images/guru/guru-temple.jpg';

$faqs = [
    [
        'q' => 'Who is Jyotishacharya Shree Ram Sharma?',
        'a' => 'He is the founder and lead astrologer at AstroYogiShreeRam, practising classical Vedic Jyotish from Greater Noida. With more than ' . $site['experience'] . ' years of chart analysis, remedial guidance and spiritual counselling, he serves families and professionals across Greater Noida, Noida, Ghaziabad and beyond.',
    ],
    [
        'q' => 'What qualifications and experience does Guru Ji bring to consultations?',
        'a' => 'Guru Ji trained in Parashara-based Jyotish, numerology, remedial sciences and Vastu principles. He has completed ' . $site['consultations'] . ' consultations for ' . $site['clients'] . ' clients, maintaining a ' . $site['rating'] . '-star average rating built on consistent, experience-backed guidance rather than sensational claims.',
    ],
    [
        'q' => 'Does Guru Ji consult clients outside Greater Noida?',
        'a' => 'Yes. While based in Greater Noida, he regularly consults seekers from Noida, Ghaziabad, Delhi NCR and international locations through phone, video and WhatsApp sessions — with the same analytical depth as an in-person meeting.',
    ],
    [
        'q' => 'What can I expect during my first consultation with Guru Ji?',
        'a' => 'Your birth details are verified, the Janam Kundli is prepared, and current Dasha periods are explained in plain language. You may ask about career, marriage, health awareness, property, business or spiritual growth. The session focuses on clarity and practical next steps, not fear or pressure.',
    ],
    [
        'q' => 'Are remedies always suggested after a reading?',
        'a' => 'No. Mantra, daan, pooja, Rudraksha or gemstone suggestions are offered only when your chart supports them and you are comfortable proceeding. Every recommendation is explained — nothing is compulsory.',
    ],
    [
        'q' => 'How does Guru Ji maintain ethical standards in astrology?',
        'a' => 'AstroYogiShreeRam follows a strict no-fear, no-guarantee policy. Predictions are framed as timing insights and tendencies, not certainties. Remedies are never used to create anxiety, and confidential birth details are handled with respect.',
    ],
    [
        'q' => 'Can families book marriage matching (Kundli Milan) with Guru Ji?',
        'a' => 'Yes. Couples and families from Greater Noida, Noida and Ghaziabad often consult for Ashtakoot matching, Manglik review and muhurat guidance. Discussions are balanced, family-friendly and free from unnecessary alarm.',
    ],
    [
        'q' => 'Is offline consultation available in Greater Noida?',
        'a' => 'In-person appointments can be scheduled in Greater Noida by prior booking, subject to Guru Ji\'s availability. Many local clients prefer a face-to-face session for their first detailed Kundli reading.',
    ],
    [
        'q' => 'How should I prepare before meeting Guru Ji?',
        'a' => 'Keep accurate birth details (date, time and place), note two or three priority questions, and gather any prior Kundli reports you may have. If birth time is uncertain, mention what you know — rectification options can be discussed where appropriate.',
    ],
    [
        'q' => 'Does Guru Ji guarantee specific outcomes or miracles?',
        'a' => 'No. Astrology illuminates planetary patterns, favourable periods and supportive remedies based on classical principles. Life outcomes also depend on effort, circumstances and free will — guaranteed results are never promised.',
    ],
];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';
?>

<section class="section">
  <div class="container-ay about-split">
    <div class="about-image reveal">
      <img src="<?= aysr_asset('assets/images/guru/guru-namaste.jpg') ?>" alt="<?= htmlspecialchars($site['guru_name']) ?> — Vedic astrologer in Greater Noida, Noida and Ghaziabad" loading="lazy" width="600" height="750">
      <div class="frame"></div>
    </div>
    <div class="reveal">
      <p class="section-eyebrow">About Guru Ji</p>
      <h2 class="section-title"><?= htmlspecialchars($site['guru_name']) ?></h2>
      <p class="section-sub">Classical Jyotish with compassion — serving Greater Noida, Noida and Ghaziabad since the early years of his practice.</p>
      <p><?= htmlspecialchars($site['guru_name']) ?> is a respected Vedic astrologer, numerologist and Vastu consultant known for precise Janam Kundli analysis, thoughtful remedial guidance and heartfelt spiritual counselling. Based in <?= htmlspecialchars($site['city']) ?>, he has guided <?= htmlspecialchars($site['clients']) ?> seekers through marriage decisions, career transitions, health timing, business muhurats and sacred rituals — always with dignity and clarity.</p>
      <p>Rooted in classical shastra yet fluent in the language of modern life, Guru Ji makes cosmic wisdom accessible without superstition or fear. His approach reflects genuine <strong>Experience</strong> from thousands of readings, deep <strong>Expertise</strong> in Parashara tradition, recognised <strong>Authoritativeness</strong> within the NCR Jyotish community, and <strong>Trustworthiness</strong> built on transparent, confidential consultations. Families searching for the best astrologer in Greater Noida, Noida or Ghaziabad often value this balance of tradition and practicality.</p>
      <p>Whether you connect for a <a href="<?= aysr_url('kundli/index.php') ?>">Janam Kundli reading</a>, marriage matching or a broader life review, every session at <?= htmlspecialchars($site['brand']) ?> is structured to respect your time, beliefs and budget. <a href="<?= aysr_url('contact.php') ?>">Book a consultation</a> online, by phone or in person when your schedule allows.</p>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay grid-2">
    <div class="card card-body reveal">
      <h3 class="text-maroon">Mission</h3>
      <p class="text-muted">To illuminate every seeker’s path with authentic Vedic insight — empowering clear decisions, inner peace and dharmic prosperity for households across Greater Noida, Noida and Ghaziabad. We believe Jyotish should support life, not dominate it.</p>
      <p class="text-muted" style="margin-bottom:0;">Our mission extends beyond chart reading: we aim to restore confidence in ethical astrology, where guidance is offered with humility, scripture-aligned methods and respect for your agency.</p>
    </div>
    <div class="card card-body reveal">
      <h3 class="text-maroon">Vision</h3>
      <p class="text-muted">A world where ancient Jyotish wisdom guides modern lives with compassion, accuracy and spiritual integrity — locally rooted in the NCR, globally accessible through online consultation.</p>
      <p class="text-muted" style="margin-bottom:0;">We envision families in Pari Chowk, Sector 62, Indirapuram and beyond finding an astrologer they can trust for generations — one who explains the why behind every observation and never trades on anxiety.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">The Journey</p>
      <h2 class="section-title">Timeline of Devotion</h2>
      <p class="section-sub mx-auto">From early study to a practice trusted across the National Capital Region — a path shaped by seva, shastra and sincere client care.</p>
    </div>
    <div class="timeline reveal" style="max-width:720px;margin:0 auto;">
      <div class="timeline-item">
        <div class="year">Early Years</div>
        <h4>Sacred Initiation</h4>
        <p class="text-muted">Immersed in mantra, scripture and the living tradition of Vedic learning under respected mentors. Foundations in Sanskrit, Panchang and classical chart calculation were laid during formative years of disciplined study.</p>
      </div>
      <div class="timeline-item">
        <div class="year">Formal Training</div>
        <h4>Jyotish &amp; Remedial Sciences</h4>
        <p class="text-muted">Deepened expertise in Kundli analysis, numerology, palmistry and Vastu. Completed structured training in remedial methods — mantra, ratna, Rudraksha and ritual — always emphasising ethical application over commercial pressure.</p>
      </div>
      <div class="timeline-item">
        <div class="year">Practice Begins</div>
        <h4>First Consultations in NCR</h4>
        <p class="text-muted">Began guiding families with Kundli matching, career charts and remedial advice. Word spread across Greater Noida and neighbouring Noida as clients appreciated clear explanations without fear-based selling.</p>
      </div>
      <div class="timeline-item">
        <div class="year">Expansion</div>
        <h4>Pooja, Vastu &amp; Online Reach</h4>
        <p class="text-muted">Established structured <a href="<?= aysr_url('pooja/index.php') ?>">pooja services</a>, gemstone counsel and Vastu guidance for homes and offices. Introduced phone and video formats so Ghaziabad and outstation clients could access the same quality of analysis.</p>
      </div>
      <div class="timeline-item">
        <div class="year">Today</div>
        <h4>AstroYogiShreeRam — <?= htmlspecialchars($site['city']) ?></h4>
        <p class="text-muted"><?= htmlspecialchars($site['clients']) ?> devotees served through online and in-person consultations. Guru Ji continues daily shastra study while mentoring seekers who value classical integrity alongside modern convenience.</p>
      </div>
    </div>
  </div>
</section>

<section class="section-sm section-stats">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:2rem;">
      <h2 class="section-title">Achievements &amp; Recognition</h2>
      <p class="section-sub mx-auto">Measured not by sensational headlines, but by consistent results, repeat referrals and the trust of NCR families.</p>
    </div>
    <div class="grid-4">
      <div class="stat-box reveal"><div class="num" data-count="15" data-suffix="+">0</div><div class="label">Years Experience</div></div>
      <div class="stat-box reveal"><div class="num" data-count="25000" data-suffix="+">0</div><div class="label">Happy Clients</div></div>
      <div class="stat-box reveal"><div class="num" data-count="50000" data-suffix="+">0</div><div class="label">Consultations</div></div>
      <div class="stat-box reveal"><div class="num" data-count="4.9" data-suffix="★">0</div><div class="label">Client Rating</div></div>
    </div>
    <div class="grid-3 reveal" style="margin-top:2.5rem;">
      <div class="card card-body text-center"><div style="font-size:2rem;color:var(--gold);margin-bottom:0.75rem;">ॐ</div><h3 style="font-size:1rem;">Vedic Astrology Studies</h3><p class="text-muted" style="font-size:0.85rem;">Classical Jyotish training, ongoing shastra study and Panchang precision</p></div>
      <div class="card card-body text-center"><div style="font-size:2rem;color:var(--gold);margin-bottom:0.75rem;">✦</div><h3 style="font-size:1rem;">Remedial Sciences</h3><p class="text-muted" style="font-size:0.85rem;">Mantra, Ratna, Rudraksha and ritual expertise applied ethically</p></div>
      <div class="card card-body text-center"><div style="font-size:2rem;color:var(--gold);margin-bottom:0.75rem;">❀</div><h3 style="font-size:1rem;">Community Seva</h3><p class="text-muted" style="font-size:0.85rem;">Thousands guided across Greater Noida, Noida and Ghaziabad with compassionate care</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay" style="max-width:900px;">
    <div class="reveal">
      <p class="section-eyebrow">Our Approach</p>
      <h2 class="section-title">Ethical Jyotish — No Guarantees, No Fear</h2>
      <p class="section-sub">Astrology is a lamp on the path, not a contract for fixed outcomes. <?= htmlspecialchars($site['guru_name']) ?> follows principles that protect your dignity and decision-making freedom.</p>
      <p>Vedic astrology reveals planetary tendencies, favourable and challenging periods, and remedial support that may align your efforts with cosmic rhythm. It does not replace hard work, medical advice, legal counsel or personal responsibility. At AstroYogiShreeRam, we state this openly because trust begins with honesty.</p>
      <p>Guru Ji never promises guaranteed marriage dates, lottery wins, job placements or miracle cures. Observations are grounded in chart logic — Lagna, Dasha, transits and relevant divisional charts — and explained so you can weigh them alongside practical factors. When remedies are suggested, they arise from your unique pattern, not a one-size-fits-all package.</p>
      <ul class="list-check">
        <li>Plain-language explanations — no intimidating jargon unless you wish to learn it</li>
        <li>Optional remedies with clear reasoning; never compulsory or fear-driven</li>
        <li>Confidential handling of birth details, relationship and business matters</li>
        <li>Respect for your faith, budget and pace — including the choice to decline remedies</li>
      </ul>
      <p style="margin-top:1.25rem;">Explore our full range of <a href="<?= aysr_url('services/index.php') ?>">Vedic astrology services</a>, read practical insights on the <a href="<?= aysr_url('blogs/index.php') ?>">blog</a>, or <a href="<?= aysr_url('contact.php') ?>">reach out directly</a> to discuss your questions before booking.</p>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Service Areas</p>
      <h2 class="section-title">Serving Greater Noida, Noida &amp; Ghaziabad</h2>
      <p class="section-sub mx-auto">Local presence with online convenience — in-person appointments in Greater Noida and flexible phone, WhatsApp and video sessions for the wider NCR.</p>
    </div>
    <div class="reveal" style="max-width:880px;margin:0 auto;">
      <p>Clients connect from <?= htmlspecialchars(implode(', ', array_slice($site['service_areas'], 0, 8))) ?> and many more neighbourhoods across Gautam Buddha Nagar and Ghaziabad district. Whether you are near Pari Chowk, commuting from Sector 137, or based in Indirapuram, the consultation format adapts to your schedule — including evening slots for working professionals.</p>
      <p style="margin-bottom:0;">Offline meetings are arranged by appointment in <?= htmlspecialchars($site['city']) ?>. Online astrology consultation remains equally detailed for seekers anywhere in India or abroad. <a href="<?= aysr_url('contact.php') ?>">Contact us</a> to confirm availability for your preferred format.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Gallery</p>
      <h2 class="section-title">Moments of Devotion &amp; Guidance</h2>
      <p class="section-sub mx-auto">Glimpses from Guru Ji’s spiritual practice and consultation journey across Greater Noida and the NCR.</p>
    </div>
    <?php
    $gallery_items = [
        ['img' => 'assets/images/guru/guru-cosmic.jpg', 'cap' => $site['guru_name'] . ' — Vedic astrologer Greater Noida, celestial Jyotish portrait'],
        ['img' => 'assets/images/guru/guru-temple.jpg', 'cap' => $site['guru_name'] . ' at temple — spiritual astrologer Noida Ghaziabad NCR'],
        ['img' => 'assets/images/guru/guru-namaste.jpg', 'cap' => $site['guru_name'] . ' — Namaste blessings, best astrologer Greater Noida'],
        ['img' => 'assets/images/guru/guru-cosmic.jpg', 'cap' => 'Vedic zodiac wisdom by ' . $site['guru_short'] . ' — Jyotish consultation Greater Noida'],
        ['img' => 'assets/images/guru/guru-temple.jpg', 'cap' => 'Sacred space and pooja guidance — AstroYogiShreeRam Greater Noida'],
        ['img' => 'assets/images/guru/guru-namaste.jpg', 'cap' => $site['guru_name'] . ' — ethical astrology consultation Noida and Ghaziabad'],
    ];
    include __DIR__ . '/components/gallery.php';
    ?>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay" style="max-width:840px;">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Questions</p>
      <h2 class="section-title">About Guru Ji — FAQs</h2>
      <p class="section-sub mx-auto">Common questions from families and professionals considering their first Vedic astrology consultation.</p>
    </div>
    <div class="reveal"><?php include __DIR__ . '/components/faq.php'; ?></div>
  </div>
</section>

<?php
$cta_title = 'Ready to Consult Guru Ji?';
$cta_text = 'Book a personal session with ' . $site['guru_name'] . ' in Greater Noida or online — ethical Vedic guidance tailored to your birth chart and life questions.';
include __DIR__ . '/components/cta.php';
include __DIR__ . '/includes/footer.php';
?>
