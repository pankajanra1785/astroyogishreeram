<?php
/**
 * Component: Seven Chakra Meditation + Services (EN / HI toggle)
 * Production-safe layout — equal image/text height, mobile + desktop
 */
$chakra_lang = 'en';
$chakra_v = '3';

$chakras = [
  ['color' => '#9B30FF', 'en' => ['name' => 'Sahasrara (Crown)', 'desc' => 'Spiritual Connection'], 'hi' => ['name' => 'सहस्रार (मुकुट)', 'desc' => 'आध्यात्मिक जुड़ाव']],
  ['color' => '#3F51B5', 'en' => ['name' => 'Ajna (Third Eye)', 'desc' => 'Clarity & Intuition'], 'hi' => ['name' => 'आज्ञा (तीसरा नेत्र)', 'desc' => 'स्पष्टता और अंतर्ज्ञान']],
  ['color' => '#039BE5', 'en' => ['name' => 'Vishuddha (Throat)', 'desc' => 'Expression & Truth'], 'hi' => ['name' => 'विशुद्ध (कंठ)', 'desc' => 'अभिव्यक्ति और सत्य']],
  ['color' => '#43A047', 'en' => ['name' => 'Anahata (Heart)', 'desc' => 'Love & Compassion'], 'hi' => ['name' => 'अनाहत (हृदय)', 'desc' => 'प्रेम और करुणा']],
  ['color' => '#F9A825', 'en' => ['name' => 'Manipura (Solar Plexus)', 'desc' => 'Confidence & Power'], 'hi' => ['name' => 'मणिपुर (नाभि)', 'desc' => 'आत्मविश्वास और शक्ति']],
  ['color' => '#FB8C00', 'en' => ['name' => 'Swadhisthana (Sacral)', 'desc' => 'Creativity & Joy'], 'hi' => ['name' => 'स्वाधिष्ठान (त्रिक)', 'desc' => 'रचनात्मकता और आनंद']],
  ['color' => '#E53935', 'en' => ['name' => 'Muladhara (Root)', 'desc' => 'Stability & Security'], 'hi' => ['name' => 'मूलाधार (मूल)', 'desc' => 'स्थिरता और सुरक्षा']],
];

$chakra_services = [
  [
    'slug' => 'lal-kitab',
    'img'  => 'assets/images/chakra/lal-kitab.jpg',
    'bg'   => '#f3ebe0',
    'en'   => ['title' => 'Lal Kitab Remedies', 'desc' => 'Practical and effective remedies for a better life.'],
    'hi'   => ['title' => 'लाल किताब उपाय', 'desc' => 'बेहतर जीवन के लिए व्यावहारिक और प्रभावी उपाय।'],
    'href' => aysr_url('services/index.php'),
  ],
  [
    'slug' => 'kp-astrology',
    'img'  => 'assets/images/chakra/kp-astrology.jpg',
    'bg'   => '#0a1630',
    'en'   => ['title' => 'KP Astrology', 'desc' => 'Accurate predictions with KP system for your future.'],
    'hi'   => ['title' => 'केपी ज्योतिष', 'desc' => 'केपी प्रणाली से आपके भविष्य की सटीक भविष्यवाणी।'],
    'href' => aysr_url('services/index.php'),
  ],
  [
    'slug' => 'kundli-making',
    'img'  => 'assets/images/chakra/kundli.jpg',
    'bg'   => '#e8d9b8',
    'en'   => ['title' => 'Kundli Making', 'desc' => 'Detailed and personalized birth chart analysis.'],
    'hi'   => ['title' => 'कुंडली निर्माण', 'desc' => 'विस्तृत और व्यक्तिगत जन्म कुंडली विश्लेषण।'],
    'href' => aysr_url('kundli/index.php'),
  ],
  [
    'slug' => 'lang-converter',
    'img'  => 'assets/images/chakra/lang-convert.jpg',
    'bg'   => '#dce9f7',
    'en'   => ['title' => 'Hindi English Language Converter', 'desc' => 'Easily convert Hindi to English and English to Hindi.'],
    'hi'   => ['title' => 'हिंदी अंग्रेज़ी भाषा कन्वर्टर', 'desc' => 'आसानी से हिंदी से अंग्रेज़ी और अंग्रेज़ी से हिंदी में बदलें।'],
    'href' => '#chakra-lang-toggle',
  ],
];

$chakra_features = [
  ['icon' => '❀', 'en' => 'Guidance for Mind & Soul', 'hi' => 'मन और आत्मा का मार्गदर्शन'],
  ['icon' => '✦', 'en' => 'Astrology for Better Decisions', 'hi' => 'बेहतर निर्णयों के लिए ज्योतिष'],
  ['icon' => '✓', 'en' => 'Trusted & Authentic Remedies', 'hi' => 'विश्वसनीय और प्रामाणिक उपाय'],
  ['icon' => 'अA', 'en' => 'Simple & Accurate Language Conversion', 'hi' => 'सरल और सटीक भाषा रूपांतरण'],
];
?>

<section class="chakra-section" id="chakra-meditation" data-lang="<?= $chakra_lang ?>" aria-labelledby="chakra-heading">
  <div class="container-ay chakra-inner">

    <header class="chakra-topbar">
      <div class="chakra-topbar-left">
        <p class="chakra-eyebrow"
           data-en="Sacred Energy Practice"
           data-hi="पवित्र ऊर्जा साधना">Sacred Energy Practice</p>
      </div>
      <div class="chakra-lang-toggle" id="chakra-lang-toggle" role="group" aria-label="Language switcher">
        <span class="chakra-lang-label">Language / भाषा</span>
        <button type="button" class="chakra-lang-btn is-active" data-set-lang="en" aria-pressed="true">English</button>
        <button type="button" class="chakra-lang-btn" data-set-lang="hi" aria-pressed="false">हिंदी</button>
      </div>
    </header>

    <div class="chakra-grid">
      <div class="chakra-col-left">
        <figure class="chakra-hero">
          <img
            src="<?= htmlspecialchars(aysr_asset('assets/images/chakra/meditation-hero.jpg')) ?>?v=<?= $chakra_v ?>"
            alt="Seven chakra meditation — yog sadhak in lotus pose"
            width="720"
            height="960"
            loading="lazy"
            decoding="async"
          >
        </figure>

        <div class="chakra-info">
          <h2 class="chakra-title" id="chakra-heading"
              data-en="Seven Chakra Meditation Yog Sadhak"
              data-hi="सात चक्र ध्यान योग साधक">Seven Chakra Meditation Yog Sadhak</h2>

          <div class="chakra-divider" aria-hidden="true"><span></span><i>❀</i><span></span></div>

          <p class="chakra-desc"
             data-en="Balance your mind, body and soul through the power of 7 chakras. Guided meditation helps you release stress, increase positive energy, and bring harmony in your life."
             data-hi="सात चक्रों की शक्ति से अपने मन, शरीर और आत्मा को संतुलित करें। मार्गदर्शित ध्यान तनाव दूर करने, सकारात्मक ऊर्जा बढ़ाने और जीवन में सामंजस्य लाने में सहायता करता है।">Balance your mind, body and soul through the power of 7 chakras. Guided meditation helps you release stress, increase positive energy, and bring harmony in your life.</p>

          <ul class="chakra-legend">
            <?php foreach ($chakras as $ch): ?>
            <li>
              <span class="chakra-dot" style="--dot:<?= htmlspecialchars($ch['color']) ?>;background:<?= htmlspecialchars($ch['color']) ?>"></span>
              <div class="chakra-legend-txt">
                <strong data-en="<?= htmlspecialchars($ch['en']['name']) ?>" data-hi="<?= htmlspecialchars($ch['hi']['name']) ?>"><?= htmlspecialchars($ch['en']['name']) ?></strong>
                <span data-en="<?= htmlspecialchars($ch['en']['desc']) ?>" data-hi="<?= htmlspecialchars($ch['hi']['desc']) ?>"><?= htmlspecialchars($ch['en']['desc']) ?></span>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="chakra-col-right">
        <div class="chakra-services-head">
          <h3 class="chakra-ribbon"
              data-en="Our Services"
              data-hi="हमारी सेवाएँ">Our Services</h3>
        </div>

        <div class="chakra-cards">
          <?php foreach ($chakra_services as $svc): ?>
          <a
            href="<?= htmlspecialchars($svc['href']) ?>"
            class="chakra-card<?= $svc['slug'] === 'lang-converter' ? ' is-lang' : '' ?>"
            <?= $svc['slug'] === 'lang-converter' ? ' data-lang-trigger' : '' ?>
          >
            <div class="chakra-card-img" style="background:<?= htmlspecialchars($svc['bg']) ?>">
              <img
                src="<?= htmlspecialchars(aysr_asset($svc['img'])) ?>?v=<?= $chakra_v ?>"
                alt="<?= htmlspecialchars($svc['en']['title']) ?>"
                width="640"
                height="480"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="chakra-card-body">
              <h4 data-en="<?= htmlspecialchars($svc['en']['title']) ?>" data-hi="<?= htmlspecialchars($svc['hi']['title']) ?>"><?= htmlspecialchars($svc['en']['title']) ?></h4>
              <p data-en="<?= htmlspecialchars($svc['en']['desc']) ?>" data-hi="<?= htmlspecialchars($svc['hi']['desc']) ?>"><?= htmlspecialchars($svc['en']['desc']) ?></p>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="chakra-features">
    <svg class="chakra-wave" viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true">
      <path fill="currentColor" d="M0,28 C180,48 360,8 540,22 C720,36 900,48 1080,28 C1260,8 1350,18 1440,28 L1440,48 L0,48 Z"></path>
    </svg>
    <div class="container-ay">
      <div class="chakra-features-row">
        <?php foreach ($chakra_features as $feat): ?>
        <div class="chakra-feat">
          <div class="chakra-feat-icon" aria-hidden="true"><?= $feat['icon'] ?></div>
          <p data-en="<?= htmlspecialchars($feat['en']) ?>" data-hi="<?= htmlspecialchars($feat['hi']) ?>"><?= htmlspecialchars($feat['en']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
