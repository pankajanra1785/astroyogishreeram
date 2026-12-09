<?php
/**
 * Homepage — AstroYogiShreeRam.com
 * Local SEO: Greater Noida, Noida & Ghaziabad
 */
require_once __DIR__ . '/includes/bootstrap.php';

$page_title = 'Best Astrologer in Greater Noida, Noida & Ghaziabad | AstroYogiShreeRam';
$page_description = 'Consult Jyotishacharya Shree Ram Sharma for Vedic astrology, Kundli matching, Vastu & pooja in Greater Noida, Noida & Ghaziabad. Online & offline sessions.';
$page_keywords = 'Best Astrologer in Greater Noida, Best Astrologer in Noida, Best Astrologer in Ghaziabad, Vedic Astrologer Greater Noida, Janam Kundli Expert Noida, Online Astrology Consultation NCR, Marriage Matching Astrologer Ghaziabad, Vastu Consultant Greater Noida, Jyotishacharya Shree Ram Sharma';
$page_canonical = aysr_canonical('');
$header_transparent = true;
$body_class = 'page-home';

$faqs = [
    [
        'q' => 'Who is the best astrologer in Greater Noida for a first-time consultation?',
        'a' => 'Jyotishacharya Shree Ram Sharma at AstroYogiShreeRam offers structured first sessions for newcomers — birth chart overview, clear explanation of Dasha periods and space to ask your questions without jargon or pressure. You may book online, by phone or offline by appointment.',
    ],
    [
        'q' => 'Do you provide astrology consultation in Noida and Ghaziabad as well?',
        'a' => 'Yes. Clients from Noida, Ghaziabad and across the NCR connect regularly through video, phone and WhatsApp. Offline meetings in Greater Noida can also be arranged when your schedule permits.',
    ],
    [
        'q' => 'What birth details are needed for an accurate Janam Kundli?',
        'a' => 'Please share date of birth, exact time of birth and place of birth. If the time is approximate, mention what you know — we will discuss whether birth-time rectification may help before drawing conclusions.',
    ],
    [
        'q' => 'Can I book an online astrology consultation if I live outside Uttar Pradesh?',
        'a' => 'Absolutely. Online and phone consultations are available for seekers anywhere in India or abroad. The session format and depth remain the same as an in-person meeting.',
    ],
    [
        'q' => 'How long does a typical Vedic astrology session last?',
        'a' => 'Most focused consultations run between thirty and sixty minutes depending on the topics you wish to cover. Detailed Kundli reviews or marriage matching may require a longer slot, which we confirm at booking.',
    ],
    [
        'q' => 'Is marriage matching (Kundli Milan) available for families in Greater Noida?',
        'a' => 'Yes. We offer Ashtakoot and broader compatibility review for couples and families, with practical discussion of Manglik factors, Dasha timing and muhurat guidance when you are planning the next steps.',
    ],
    [
        'q' => 'Are remedies such as gemstones or pooja compulsory after consultation?',
        'a' => 'No remedy is compulsory. Mantra, daan, pooja, Rudraksha or gemstone suggestions are offered only when your chart supports them and you are comfortable proceeding. We explain the reasoning behind every recommendation.',
    ],
    [
        'q' => 'Do you offer same-day or urgent astrology slots in Noida?',
        'a' => 'Limited priority slots may be available on weekdays. Share your urgency when you contact us via phone, WhatsApp or the enquiry form and we will confirm what is possible.',
    ],
    [
        'q' => 'Is offline consultation available near Greater Noida?',
        'a' => 'Yes. In-person appointments can be scheduled in Greater Noida by prior booking, subject to Guru Ji’s availability. Many local clients prefer a face-to-face session for their first detailed Kundli reading.',
    ],
    [
        'q' => 'How private is my birth information and personal discussion?',
        'a' => 'Your details are treated confidentially and used solely for your consultation. We do not share birth data or personal matters with third parties.',
    ],
    [
        'q' => 'Can astrology help with career or business decisions for Noida professionals?',
        'a' => 'Vedic astrology can highlight favourable periods, partnership dynamics and timing for launches or job changes. It supports thoughtful planning — it does not replace professional advice, hard work or due diligence.',
    ],
    [
        'q' => 'What is the difference between phone and video consultation?',
        'a' => 'Both formats follow the same analytical process. Video allows screen sharing of charts when helpful; phone sessions suit those who prefer audio only. WhatsApp video is also available for convenience.',
    ],
    [
        'q' => 'Do you perform poojas on behalf of clients in Ghaziabad and nearby areas?',
        'a' => 'Sacred poojas such as Navgraha, Grah Shanti and deity-specific rituals can be arranged with proper sankalp. We explain the purpose, duration and any participation expected from your side.',
    ],
    [
        'q' => 'How do I prepare before my first astrology appointment?',
        'a' => 'Note your accurate birth details, list two or three priority questions, and gather any prior Kundli reports you may have. Arriving with clarity helps us use the session time effectively.',
    ],
    [
        'q' => 'Does AstroYogiShreeRam guarantee specific results or predictions?',
        'a' => 'Astrology offers timing insights and supportive remedies based on classical principles. Outcomes also depend on effort, circumstances and free will — we never promise guaranteed results or create fear to sell remedies.',
    ],
];

$testimonials = [
    ['name' => 'Ananya Sharma', 'place' => 'Greater Noida', 'initial' => 'A', 'text' => 'Guru Ji explained my Kundli with remarkable clarity. The career remedies were simple to follow and aligned well with the Dasha period he described.'],
    ['name' => 'Rahul Mehta', 'place' => 'Sector 62, Noida', 'initial' => 'R', 'text' => 'Marriage matching for our family was handled with patience and honesty. We felt informed at every step, never pushed toward unnecessary rituals.'],
    ['name' => 'Priya Nair', 'place' => 'Indirapuram, Ghaziabad', 'initial' => 'P', 'text' => 'Video consultation felt personal and unhurried. Accurate insights about my Sade Sati phase helped me plan work and health priorities calmly.'],
    ['name' => 'Vikram Singh', 'place' => 'Knowledge Park', 'initial' => 'V', 'text' => 'Business muhurat and office Vastu suggestions gave us a structured starting point for our new venture. Grateful for ethical, practical guidance.'],
    ['name' => 'Sneha Patel', 'place' => 'Crossings Republik', 'initial' => 'S', 'text' => 'Gemstone recommendation came only after a thorough chart review. The explanation of why a particular stone was suggested built real trust.'],
    ['name' => 'Arjun Kapoor', 'place' => 'Vaishali, Ghaziabad', 'initial' => 'A', 'text' => 'From Pitru Dosh counselling to follow-up pooja guidance, every interaction reflected authentic Vedic knowledge with warmth and respect.'],
];

$featured = aysr_featured_services(8);
$featured_poojas = aysr_services_by_category('Pooja');
$featured_kundli = aysr_services_by_category('Kundli');
$recent_blogs = aysr_recent_blogs(3);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/components/hero.php';
?>

<!-- About Preview -->
<section class="section" id="about-preview">
  <div class="container-ay about-split">
    <div class="about-image reveal">
      <img src="<?= aysr_asset('assets/images/guru/guru-temple.jpg') ?>" alt="<?= htmlspecialchars($site['guru_name']) ?> — Vedic astrologer at temple, Greater Noida" loading="lazy" width="600" height="750">
      <div class="frame"></div>
    </div>
    <div class="reveal">
      <p class="section-eyebrow">About Guru Ji</p>
      <h2 class="section-title">Trusted Vedic Guidance for NCR Families</h2>
      <p class="section-sub about-meet">
        Meet <strong><?= htmlspecialchars($site['guru_name']) ?></strong>
        <span class="about-meet-sep">—</span>
        <span class="about-meet-role"><?= htmlspecialchars($site['guru_title']) ?></span>
      </p>
      <p>For more than <?= htmlspecialchars($site['experience']) ?> years, <?= htmlspecialchars($site['guru_name']) ?> has served seekers across Greater Noida, Noida, Ghaziabad and beyond with classical Jyotish rooted in Parashara tradition. His practice combines precise Janam Kundli analysis, compassionate counselling and remedial support that respects your beliefs, budget and pace of life.</p>
      <p>Whether you are a young professional navigating career transitions, a parent seeking clarity for a child’s education, or a couple planning marriage with family involvement, every session is structured to deliver experience-backed insight — not vague predictions or fear-based selling.</p>
      <p>As <?= htmlspecialchars($site['legal_name']) ?>, AstroYogiShreeRam maintains transparent consultation formats, documented follow-up where appropriate, and a reputation built on <?= htmlspecialchars($site['clients']) ?> satisfied clients and <?= htmlspecialchars($site['consultations']) ?> completed readings. Expertise spans Kundli, numerology, palmistry, Vastu and sacred poojas; authority comes from continuous shastra study; trust comes from ethical conduct in every interaction.</p>
      <ul class="list-check">
        <li>Scripture-aligned chart analysis with plain-language explanation</li>
        <li>Personalised remedies — optional, never forced</li>
        <li>Online, phone, WhatsApp and offline consultation in Greater Noida</li>
        <li>Confidential handling of birth details and family matters</li>
      </ul>
      <div class="btn-group" style="margin-top:1.5rem;">
        <a href="<?= aysr_url('about.php') ?>" class="btn btn-primary">Know More About Guru Ji</a>
        <a href="<?= aysr_url('contact.php') ?>" class="btn btn-outline">Book Consultation</a>
      </div>
    </div>
  </div>
</section>

<!-- Achievements -->
<section class="section-sm section-stats">
  <div class="container-ay">
    <div class="grid-4">
      <div class="stat-box reveal"><div class="num" data-count="15" data-suffix="+">0</div><div class="label">Years of Experience</div></div>
      <div class="stat-box reveal"><div class="num" data-count="25000" data-suffix="+">0</div><div class="label">Happy Clients</div></div>
      <div class="stat-box reveal"><div class="num" data-count="50000" data-suffix="+">0</div><div class="label">Consultations Completed</div></div>
      <div class="stat-box reveal"><div class="num" data-count="4.9" data-suffix="★">0</div><div class="label">Average Client Rating</div></div>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="section">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Why Choose Us</p>
      <h2 class="section-title">Ethical Astrology You Can Rely On</h2>
      <p class="section-sub mx-auto">In a field often clouded by sensational claims, AstroYogiShreeRam stands for clarity, dignity and classical integrity — especially for families searching for the best astrologer in Greater Noida, Noida and Ghaziabad.</p>
    </div>
    <div class="grid-3">
      <?php
      $whys = [
        ['t' => 'No Fear, No Pressure', 'd' => 'We do not use alarming language to sell remedies. Every suggestion — mantra, daan, pooja or gemstone — is explained calmly and left to your discretion.'],
        ['t' => 'Classical Methods, Modern Communication', 'd' => 'Chart work follows established Vedic principles. Explanations are delivered in clear English or Hindi so you understand the logic behind each observation.'],
        ['t' => 'Honest Scope of Astrology', 'd' => 'We discuss what Jyotish can reasonably illuminate — timing, tendencies, remedial support — and what remains in the realm of effort, choice and circumstance.'],
        ['t' => 'Confidential & Respectful', 'd' => 'Birth details, relationship concerns and business questions are handled privately. Judgment-free listening is central to every consultation format.'],
        ['t' => 'Remedies Matched to Your Chart', 'd' => 'Generic prescriptions are avoided. Mantras, Rudraksha, ratna and ritual recommendations arise only from your unique planetary pattern and current Dasha.'],
        ['t' => 'Local Access, Global Reach', 'd' => 'Meet in Greater Noida when convenient, or connect from Noida, Ghaziabad or anywhere via phone and video — same depth, flexible scheduling including evenings.'],
      ];
      foreach ($whys as $w): ?>
        <div class="card card-body reveal hover-lift">
          <div class="icon-wrap" style="width:48px;height:48px;border-radius:50%;background:var(--maroon-soft);display:flex;align-items:center;justify-content:center;color:var(--maroon);margin-bottom:1rem;">✦</div>
          <h3 style="font-size:1.1rem;"><?= htmlspecialchars($w['t']) ?></h3>
          <p class="text-muted" style="font-size:0.9rem;margin:0;"><?= htmlspecialchars($w['d']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/components/chakra-meditation.php'; ?>

<!-- Services -->
<section class="section" style="background:var(--cream-dark);" id="services">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Our Services</p>
      <h2 class="section-title">Vedic Astrology &amp; Spiritual Support</h2>
      <p class="section-sub mx-auto">From Janam Kundli and marriage matching to Vastu, numerology and sacred poojas — curated pathways for every stage of life across the NCR.</p>
    </div>
    <div class="swiper services-swiper aysr-swiper reveal">
      <div class="swiper-wrapper">
        <?php foreach ($featured as $svc_slug => $svc): ?>
          <div class="swiper-slide">
            <?php include __DIR__ . '/components/service-card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>
    <div class="text-center" style="margin-top:1.5rem;">
      <a href="<?= aysr_url('services/index.php') ?>" class="btn btn-primary">View All Services</a>
    </div>
  </div>
</section>

<!-- Long-form SEO Content -->
<section class="section" id="local-guidance">
  <div class="container-ay" style="max-width:900px;">
    <div class="reveal">
      <p class="section-eyebrow">Local Expertise</p>
      <h2 class="section-title">Vedic Astrology Across Greater Noida, Noida &amp; Ghaziabad</h2>
      <p class="section-sub">Thoughtful Jyotish for modern households — online convenience with offline warmth when you need it.</p>

      <p>The National Capital Region moves quickly. New townships rise, careers shift between sectors, weddings are planned across cities, and families juggle tradition with contemporary expectations. In that rhythm, many residents look for an astrologer who listens carefully, reads the chart methodically, and speaks without drama. <?= htmlspecialchars($site['guru_name']) ?> established AstroYogiShreeRam to offer exactly that: premium Vedic astrology consultation for Greater Noida, Noida and Ghaziabad with the same ethical standard whether you sit across the table or connect on a video call.</p>

      <p>A meaningful consultation begins long before remedies are discussed. Your birth details — date, time and place — are verified. The Lagna chart, Navamsa and relevant divisional charts are studied. Current Mahadasha, Antardasha and transits are mapped against the questions you bring: career direction, marriage timing, health awareness, property purchase, business partnership or spiritual growth. The objective is not to impress with mystical language but to leave you with actionable clarity — what planetary support looks like now, what patience may be required, and which practical steps align with your values.</p>

      <h2 style="font-size:1.5rem;margin-top:2.5rem;color:var(--maroon);">Best Astrologer in Greater Noida — Thoughtful Guidance</h2>

      <p>Greater Noida has evolved into a hub for education, manufacturing, IT parks and residential townships. Professionals settling near Pari Chowk, young couples in Alpha and Beta, and multigenerational families across Gamma and Delta often share similar concerns: when to change jobs, how to support a child’s education abroad, whether a proposed match feels astrologically harmonious, or if a new shop or office needs muhurat and Vastu review. Searching for the best astrologer in Greater Noida can feel overwhelming when every listing promises miracles. AstroYogiShreeRam differentiates through process and posture — structured sessions, classical references, and recommendations that respect your autonomy.</p>

      <p>For Greater Noida clients, <?= htmlspecialchars($site['guru_short']) ?> provides Janam Kundli preparation and interpretation, Manglik and dosha assessment where relevant, Grah Shanti and Navgraha pooja coordination, gemstone and Rudraksha guidance after full chart review, and ongoing phone support during sensitive Dasha periods. Offline appointments may be scheduled for those who prefer face-to-face discussion before major decisions such as marriage or property investment. Others combine an initial in-person visit with follow-up video sessions — a pattern that suits busy commuters and parents alike.</p>

      <p>Residents of Noida Extension and Dadri frequently enquire about Kaal Sarp Dosh, Pitru Dosh and Shani Sade Sati. These topics deserve nuance. Not every difficult phase indicates a severe dosha; not every dosha requires expensive ritual. Guru Ji explains the chart indicators, contextualises intensity, and outlines proportionate remedial paths — mantra and seva, structured pooja, or simple lifestyle adjustments — without attaching unrealistic guarantees. That measured approach has earned trust among Greater Noida families who value tradition but reject superstition.</p>

      <h2 style="font-size:1.5rem;margin-top:2.5rem;color:var(--maroon);">Vedic Astrology for Noida Professionals</h2>

      <p>Noida’s corporate corridors — Sector 18’s commercial energy, Sector 62 and Sector 63’s tech and BPO clusters, Sector 137’s residential towers — create distinct astrological questions. Promotion timing, visa and foreign assignment windows, startup launch dates, partnership compatibility, and work-life balance during demanding transits are common themes. <?= htmlspecialchars($site['guru_name']) ?> supports Noida professionals with career astrology, business astrology, muhurat consultation and numerology for name correction or brand alignment where appropriate.</p>

      <p>Many clients first book a birth chart reading to establish baseline planetary strengths. Subsequent sessions may focus on a single domain: relationship guidance for dual-career couples, education astrology for parents evaluating boards and universities, or health astrology for awareness of periods that call for extra rest and medical prudence. Evening and weekend phone consultations accommodate shift workers and international callers. WhatsApp video allows screen sharing when walking through Kundli divisions is helpful.</p>

      <p>Vastu consultation for Noida homes and offices — including factory and commercial layouts — often complements astrology when property decisions coincide with Dasha shifts. Rather than prescribing fear, Vastu suggestions aim at practical adjustments: entrance clarity, workspace orientation, placement of water and fire elements, and remedies that fit rented flats as well as owned villas. Sector 10 and Sector 15 families frequently combine Vastu review with griha pravesh muhurat selection for a coordinated approach to new beginnings.</p>

      <p>For entrepreneurs, business muhurat and partnership charts clarify when to sign agreements, open accounts, or pause expansion. Astrology does not replace legal and financial diligence; it adds a timing lens rooted in Panchang and planetary strength. Noida clients appreciate that transparency — guidance as one input among many, not a substitute for professional advice.</p>

      <h2 style="font-size:1.5rem;margin-top:2.5rem;color:var(--maroon);">Trusted Astrology Support in Ghaziabad</h2>

      <p>Ghaziabad’s neighbourhoods — from Indirapuram and Vaishali to Vasundhara, Crossings Republik, Raj Nagar Extension and Wave City — host diverse communities with strong family networks. Marriage matching remains a thoughtful process here: Ashtakoot points are reviewed, but so are Navamsa harmony, longevity indicators, and Dasha compatibility for both partners. Families appreciate candid conversation about Manglik status, Nadi dosha, and whether differences are manageable through understanding and remedial support rather than automatic rejection.</p>

      <p><?= htmlspecialchars($site['brand']) ?> assists Ghaziabad seekers with Kundli Milan, child astrology for education planning, love and relationship guidance for younger couples, and Pitru Paksha or ancestor-related concerns when chart patterns suggest Pitru Dosh themes. Poojas such as Mahamrityunjaya Jaap, Hanuman Pooja, Lakshmi Pooja and Satyanarayan Katha may be recommended when sankalp aligns with client readiness — always with explanation of purpose, duration and participation.</p>

      <p>Health-related worries often prompt urgent searches for an astrologer in Ghaziabad. While Jyotish can highlight periods requiring caution and supportive remedies, it is not a replacement for medical diagnosis or treatment. Guru Ji maintains that boundary clearly. Clients receive spiritually grounded perspective — fasting or mantra discipline where suitable, emphasis on seva and gratitude — alongside encouragement to follow qualified healthcare guidance.</p>

      <p>Cross-border families split between Ghaziabad and overseas locations use online consultation to stay connected with one trusted advisor. Recorded summaries and follow-up messages help maintain continuity across time zones. Whether you seek clarity on property in Vasundhara, education choices in Indirapuram, or business expansion from Raj Nagar Extension, the consultation ethos remains consistent: listen first, analyse thoroughly, recommend ethically, and respect the pace at which you choose to act.</p>

      <p>AstroYogiShreeRam welcomes enquiries from every part of the NCR and beyond. If you have been comparing options and want a consultation that feels calm, premium and principled, <?= htmlspecialchars($site['guru_short']) ?> invites you to share your birth details and questions. Together we can explore what the chart reveals — and what your own wisdom and effort will shape in the chapters ahead.</p>

      <div class="btn-group" style="margin-top:2rem;">
        <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold">Schedule Your Session</a>
        <a href="<?= aysr_url('about.php') ?>" class="btn btn-outline">Learn About Our Approach</a>
      </div>
    </div>
  </div>
</section>

<!-- Process -->
<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Simple Steps</p>
      <h2 class="section-title">How Your Consultation Works</h2>
      <p class="section-sub mx-auto">A transparent four-step journey from enquiry to guidance — designed for busy professionals and families across Greater Noida, Noida and Ghaziabad.</p>
    </div>
    <div class="process-steps reveal">
      <div class="process-step card">
        <h3 style="font-size:1rem;">1. Share Your Details</h3>
        <p class="text-muted" style="font-size:0.9rem;margin:0.5rem 0 0;">Contact us via form, phone or WhatsApp with birth date, time and place, plus your priority questions and preferred consultation mode.</p>
      </div>
      <div class="process-step card">
        <h3 style="font-size:1rem;">2. Confirm Your Slot</h3>
        <p class="text-muted" style="font-size:0.9rem;margin:0.5rem 0 0;">We confirm availability, session duration and format — online, phone, WhatsApp video or offline appointment in Greater Noida.</p>
      </div>
      <div class="process-step card">
        <h3 style="font-size:1rem;">3. Personalised Reading</h3>
        <p class="text-muted" style="font-size:0.9rem;margin:0.5rem 0 0;"><?= htmlspecialchars($site['guru_name']) ?> analyses your chart, explains findings in clear language, and addresses your questions with classical Jyotish principles.</p>
      </div>
      <div class="process-step card">
        <h3 style="font-size:1rem;">4. Remedies &amp; Follow-Up</h3>
        <p class="text-muted" style="font-size:0.9rem;margin:0.5rem 0 0;">Optional remedies, pooja or gemstone guidance is shared when appropriate. Follow-up support helps you stay aligned during important Dasha periods.</p>
      </div>
    </div>
  </div>
</section>

<!-- Online & Offline Consultation Types -->
<section class="section">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Consultation Formats</p>
      <h2 class="section-title">Online &amp; Offline — Your Choice</h2>
      <p class="section-sub mx-auto">Flexible formats for NCR residents and clients worldwide. Every mode receives the same analytical care and ethical guidance.</p>
    </div>
    <div class="grid-2 reveal">
      <div class="card card-body">
        <h3 style="font-size:1.15rem;color:var(--maroon);">Online Consultation</h3>
        <p>Ideal for Noida and Ghaziabad professionals with tight schedules, NRIs, and anyone who prefers consulting from home. Choose video call for chart walkthroughs, phone for focused audio sessions, or WhatsApp video for quick connectivity. Share birth details securely before the slot; receive summary notes where applicable.</p>
        <ul class="list-check" style="margin-top:1rem;">
          <li>Video consultation with screen sharing</li>
          <li>Phone consultation — evening slots available</li>
          <li>WhatsApp consultation for NCR and global clients</li>
          <li>Same depth as in-person sessions</li>
        </ul>
        <a href="<?= aysr_url('services/online-consultation.php') ?>" class="btn btn-outline btn-sm" style="margin-top:1rem;">Online Consultation Details</a>
      </div>
      <div class="card card-body">
        <h3 style="font-size:1.15rem;color:var(--maroon);">Offline Consultation</h3>
        <p>In-person meetings in Greater Noida suit first-time seekers, marriage discussions involving elders, and detailed Kundli reviews where a face-to-face conversation builds comfort. Appointments are scheduled in advance; please arrive with birth details written clearly and questions noted for efficient use of time.</p>
        <ul class="list-check" style="margin-top:1rem;">
          <li>Personal meeting by prior booking</li>
          <li>Comfortable setting for family consultations</li>
          <li>Combine with pooja or remedy planning</li>
          <li>Follow-up online between visits</li>
        </ul>
        <a href="<?= aysr_url('contact.php') ?>" class="btn btn-outline btn-sm" style="margin-top:1rem;">Book Offline Appointment</a>
      </div>
    </div>
    <p class="text-center text-muted reveal" style="margin-top:2rem;max-width:720px;margin-left:auto;margin-right:auto;font-size:0.95rem;">Office hours: <?= htmlspecialchars($site['office_hours']) ?>. Reach us at <a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>"><?= htmlspecialchars($site['phone']) ?></a> or <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>.</p>
  </div>
</section>

<!-- Featured Kundli & Pooja -->
<section class="section section-dark">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Sacred Offerings</p>
      <h2 class="section-title">Featured Kundli &amp; Pooja Services</h2>
      <p class="section-sub mx-auto">Detailed birth chart reports and Vedic poojas performed with proper sankalp — among the most requested services for families in Greater Noida, Noida and Ghaziabad.</p>
    </div>
    <div class="reveal" style="margin-bottom:2.5rem;">
      <h3 style="font-size:1.2rem;text-align:center;margin-bottom:1.5rem;color:var(--gold);">Janam Kundli &amp; Chart Analysis</h3>
      <p style="text-align:center;max-width:760px;margin:0 auto 1.5rem;font-size:0.95rem;opacity:0.92;">Your Janam Kundli is the foundation of Vedic guidance. From free Kundli generation to premium life-path reports, marriage matching and Manglik assessment, each service is tailored to the depth of insight you need. Reports explain Lagna, planetary strengths, Dasha timelines and practical themes for career, relationship and health — without overwhelming jargon.</p>
      <div class="grid-3">
        <?php $ki = 0; foreach ($featured_kundli as $svc_slug => $svc): if ($ki++ >= 3) break; ?>
          <?php include __DIR__ . '/components/service-card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="text-center" style="margin-top:1.5rem;">
        <a href="<?= aysr_url('kundli/index.php') ?>" class="btn btn-gold btn-sm">All Kundli Services</a>
      </div>
    </div>
    <div class="reveal">
      <h3 style="font-size:1.2rem;text-align:center;margin-bottom:1.5rem;color:var(--gold);">Vedic Poojas &amp; Rituals</h3>
      <p style="text-align:center;max-width:760px;margin:0 auto 1.5rem;font-size:0.95rem;opacity:0.92;">Poojas are recommended when your chart and intention align — Navgraha for planetary harmony, Grah Shanti for domestic peace, deity-specific rituals for Lakshmi, Ganesh or Hanuman blessings, and Mahamrityunjaya Jaap for health-related sankalp. Each arrangement includes clear communication about procedure, timing and your participation.</p>
      <div class="grid-3">
        <?php $pi = 0; foreach ($featured_poojas as $svc_slug => $svc): if ($pi++ >= 3) break; ?>
          <?php include __DIR__ . '/components/service-card.php'; ?>
        <?php endforeach; ?>
      </div>
      <div class="text-center" style="margin-top:1.5rem;">
        <a href="<?= aysr_url('pooja/index.php') ?>" class="btn btn-outline btn-sm">All Pooja Services</a>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="section" style="background:var(--cream-dark);" id="testimonials">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Client Experiences</p>
      <h2 class="section-title">Voices from Greater Noida, Noida &amp; Ghaziabad</h2>
      <p class="section-sub mx-auto"><?= htmlspecialchars($site['rating']) ?>★ average from <?= htmlspecialchars($site['reviews']) ?> reviews — real feedback from seekers who valued ethical, personalised guidance.</p>
    </div>
    <div class="swiper testimonials-swiper aysr-swiper reveal">
      <div class="swiper-wrapper">
        <?php foreach ($testimonials as $t): ?>
          <div class="swiper-slide">
            <?php include __DIR__ . '/components/testimonial-card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="swiper-pagination"></div>
    </div>
    <div class="text-center" style="margin-top:1.5rem;">
      <a href="<?= aysr_url('testimonials.php') ?>" class="btn btn-outline">Read More Testimonials</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/components/locations.php'; ?>

<!-- Blog -->
<section class="section" id="blog">
  <div class="container-ay">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Jyotish Knowledge</p>
      <h2 class="section-title">Latest Articles from the Blog</h2>
      <p class="section-sub mx-auto">Practical insights on Kundli, remedies, Vastu, numerology and horoscope — written to educate, not alarm.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($recent_blogs as $blog_slug => $blog): ?>
        <?php include __DIR__ . '/components/blog-card.php'; ?>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:2rem;">
      <a href="<?= aysr_url('blogs/index.php') ?>" class="btn btn-outline">Read All Articles</a>
    </div>
  </div>
</section>

<!-- FAQs -->
<section class="section" style="background:var(--cream-dark);" id="faqs">
  <div class="container-ay" style="max-width:800px;">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">FAQs</p>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <p class="section-sub mx-auto">Common questions about astrology consultation in Greater Noida, Noida and Ghaziabad — answered clearly and honestly.</p>
    </div>
    <div class="reveal">
      <?php include __DIR__ . '/components/faq.php'; ?>
    </div>
    <div class="text-center" style="margin-top:1.5rem;">
      <a href="<?= aysr_url('faq.php') ?>" class="btn btn-outline btn-sm">View All FAQs</a>
    </div>
  </div>
</section>

<!-- Internal Links -->
<section class="section-sm">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:1.5rem;">
      <p class="section-eyebrow" style="justify-content:center;">Explore</p>
      <h2 class="section-title" style="font-size:1.35rem;">Navigate AstroYogiShreeRam</h2>
      <p class="section-sub mx-auto" style="font-size:0.95rem;">Discover services, horoscope updates, sacred rituals and more — everything you need for informed spiritual and astrological support in one trusted place.</p>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:0.75rem;justify-content:center;" class="reveal">
      <a href="<?= aysr_url('about.php') ?>" class="btn btn-outline btn-sm">About Guru Ji</a>
      <a href="<?= aysr_url('contact.php') ?>" class="btn btn-gold btn-sm">Contact &amp; Book</a>
      <a href="<?= aysr_url('services/index.php') ?>" class="btn btn-outline btn-sm">All Services</a>
      <a href="<?= aysr_url('blogs/index.php') ?>" class="btn btn-outline btn-sm">Blog Articles</a>
      <a href="<?= aysr_url('kundli/index.php') ?>" class="btn btn-outline btn-sm">Kundli Services</a>
      <a href="<?= aysr_url('pooja/index.php') ?>" class="btn btn-outline btn-sm">Pooja &amp; Rituals</a>
      <a href="<?= aysr_url('horoscope/index.php') ?>" class="btn btn-outline btn-sm">Daily Horoscope</a>
      <a href="<?= aysr_url('testimonials.php') ?>" class="btn btn-outline btn-sm">Testimonials</a>
      <a href="<?= aysr_url('faq.php') ?>" class="btn btn-outline btn-sm">Full FAQ Page</a>
    </div>
  </div>
</section>

<?php
include __DIR__ . '/components/cta.php';
include __DIR__ . '/includes/footer.php';
?>
