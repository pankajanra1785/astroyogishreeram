<?php
require_once __DIR__ . '/includes/bootstrap.php';

$page_title = 'Book Astrology Consultation in Greater Noida | Contact AstroYogiShreeRam';
$page_description = 'Book online, phone, WhatsApp or offline Vedic astrology consultation in Greater Noida, Noida & Ghaziabad. Contact Jyotishacharya Shree Ram Sharma — ethical, confidential guidance.';
$page_keywords = 'Book Astrologer Greater Noida, Astrology Consultation Noida, Contact Vedic Astrologer Ghaziabad, Online Astrology Booking NCR, WhatsApp Astrologer Greater Noida, Phone Consultation Jyotish';
$page_canonical = aysr_canonical('contact.php');
$page_image = 'assets/images/guru/guru-namaste.jpg';
$page_image_alt = 'Contact ' . $site['guru_name'] . ' — astrology consultation Greater Noida';

$breadcrumb = [['label' => 'Home', 'url' => 'index.php'], ['label' => 'Contact', 'url' => '']];
$banner_title = 'Contact Us';
$banner_sub = 'Book your consultation — online, phone, WhatsApp or offline in Greater Noida';
$banner_image = 'assets/images/guru/guru-namaste.jpg';

$faqs = [
    [
        'q' => 'How do I book an astrology consultation in Greater Noida?',
        'a' => 'Use the enquiry form on this page, call ' . $site['phone'] . ', or message us on WhatsApp. Share your name, contact number, preferred service and convenient time slot. Our team confirms availability and next steps, usually within a few business hours during office timings.',
    ],
    [
        'q' => 'Do you offer online consultation for clients in Noida and Ghaziabad?',
        'a' => 'Yes. Phone, video and WhatsApp sessions are available for clients across Noida, Ghaziabad, Delhi NCR and beyond. The analytical process matches an in-person meeting — accurate birth details and your priority questions are all that is required.',
    ],
    [
        'q' => 'Is offline or in-person consultation available in Greater Noida?',
        'a' => 'Yes. Face-to-face appointments can be scheduled in Greater Noida by prior booking, subject to Guru Ji\'s availability. Mention your preference for an offline session when you submit the form or call.',
    ],
    [
        'q' => 'What information should I include in the contact form?',
        'a' => 'Please provide your full name, email, phone number, service interest and a brief message describing your questions. Date of birth helps us prepare, though you may also share exact birth time and place during confirmation.',
    ],
    [
        'q' => 'How soon will I receive a reply after submitting the form?',
        'a' => 'We typically respond within a few business hours during ' . $site['office_hours'] . '. For faster assistance, WhatsApp or call directly — especially if you need a same-day or priority slot.',
    ],
    [
        'q' => 'Can I share birth details securely through WhatsApp or the form?',
        'a' => 'Yes. Birth details and personal discussions are treated confidentially and used solely for your consultation. We do not share your information with third parties. Share only through our official form, phone or WhatsApp number listed on this page.',
    ],
    [
        'q' => 'What are your office hours for calls and bookings?',
        'a' => $site['office_hours'] . '. Enquiries received outside these hours are answered on the next working window. Limited evening slots may be available for online sessions — mention your preference when you contact us.',
    ],
    [
        'q' => 'Do you offer urgent or same-day astrology slots?',
        'a' => 'Limited priority slots may be available on weekdays. Mention urgency when you reach out via phone, WhatsApp or the form and we will confirm what is possible without compromising session quality.',
    ],
    [
        'q' => 'Which areas do you serve besides Greater Noida?',
        'a' => 'We regularly consult clients from Noida, Ghaziabad and neighbourhoods including Noida Extension, Pari Chowk, Knowledge Park, Sector 62, Indirapuram, Vaishali, Crossings Republik and nearby localities — online or offline by appointment.',
    ],
    [
        'q' => 'What happens after I submit the consultation request?',
        'a' => 'You are redirected to our thank-you page confirming receipt. Our team reviews your enquiry, confirms the slot and consultation format (online, phone or offline), and shares any preparation notes. Payment and package details are discussed transparently at booking — no hidden pressure or fear-based upselling.',
    ],
];

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page-banner.php';
?>

<section class="section">
  <div class="container-ay">
    <div class="text-center reveal" style="margin-bottom:2.5rem;">
      <p class="section-eyebrow" style="justify-content:center;">Get in Touch</p>
      <h2 class="section-title">Book Your Consultation</h2>
      <p class="section-sub mx-auto">Reach <?= htmlspecialchars($site['guru_name']) ?> for Vedic astrology, Kundli, Vastu and pooja guidance. Choose the channel that suits you — call, WhatsApp, email or the form below.</p>
    </div>

    <div class="grid-3" style="margin-bottom:3rem;">
      <div class="card contact-card reveal">
        <div class="icon">☎</div>
        <h3 style="font-size:1.05rem;">Call</h3>
        <p class="text-muted">Speak directly during <?= htmlspecialchars($site['office_hours']) ?>.</p>
        <p class="text-muted"><a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>"><?= htmlspecialchars($site['phone']) ?></a></p>
      </div>
      <div class="card contact-card reveal">
        <div class="icon">💬</div>
        <h3 style="font-size:1.05rem;">WhatsApp</h3>
        <p class="text-muted">Quick replies for booking, birth details and slot confirmation.</p>
        <p class="text-muted"><a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></p>
      </div>
      <div class="card contact-card reveal">
        <div class="icon">✉</div>
        <h3 style="font-size:1.05rem;">Email</h3>
        <p class="text-muted">For detailed enquiries and follow-up correspondence.</p>
        <p class="text-muted"><a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></p>
      </div>
    </div>

    <div class="about-split">
      <div class="reveal">
        <p class="section-eyebrow">Send a Message</p>
        <h2 class="section-title">Consultation Request</h2>
        <p class="text-muted" style="margin-bottom:1rem;">Complete the form below to request an online, phone, WhatsApp or offline consultation in Greater Noida. Fields marked with * are required.</p>
        <p class="text-muted" style="margin-bottom:1.5rem;font-size:0.9rem;">Your birth details and personal questions are handled confidentially and used only for your session. We follow an ethical process — no guaranteed outcomes, no fear-based remedy selling. Read our <a href="<?= aysr_url('privacy/index.php') ?>">privacy policy</a> for more.</p>
        <form action="#" method="post" data-validate data-success="<?= aysr_url('thank-you.php') ?>" novalidate>
          <div class="form-group">
            <label for="name">Full Name *</label>
            <input class="form-control" type="text" id="name" name="name" required placeholder="Your full name" autocomplete="name">
            <div class="form-error">Please enter your name.</div>
          </div>
          <div class="form-group">
            <label for="email">Email *</label>
            <input class="form-control" type="email" id="email" name="email" required placeholder="you@example.com" autocomplete="email">
            <div class="form-error">Enter a valid email.</div>
          </div>
          <div class="form-group">
            <label for="phone">Phone *</label>
            <input class="form-control" type="tel" id="phone" name="phone" required placeholder="+91 XXXXX XXXXX" autocomplete="tel">
            <div class="form-error">Enter a valid phone number.</div>
          </div>
          <div class="form-group">
            <label for="service">Service Interest</label>
            <select class="form-control" id="service" name="service">
              <option value="">Select a service</option>
              <?php foreach ($services as $slug => $svc): ?>
                <option value="<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($svc['title']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="consultation_type">Preferred Format</label>
            <select class="form-control" id="consultation_type" name="consultation_type">
              <option value="">Select format</option>
              <option value="online">Online / Video Consultation</option>
              <option value="phone">Phone Consultation</option>
              <option value="whatsapp">WhatsApp Consultation</option>
              <option value="offline">Offline — Greater Noida</option>
            </select>
          </div>
          <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input class="form-control" type="date" id="dob" name="dob">
          </div>
          <div class="form-group">
            <label for="message">Message *</label>
            <textarea class="form-control" id="message" name="message" required placeholder="Share your questions, birth time and place if known, and preferred date or time..."></textarea>
            <div class="form-error">Please write a short message.</div>
          </div>
          <button type="submit" class="btn btn-gold btn-lg">Submit Request</button>
        </form>
      </div>
      <div class="reveal">
        <div class="glass" style="padding:1.75rem;">
          <h3 style="font-size:1.1rem;">Office Hours</h3>
          <p class="text-muted"><?= htmlspecialchars($site['office_hours']) ?></p>
          <h3 style="font-size:1.1rem;margin-top:1.25rem;">Location</h3>
          <p class="text-muted"><?= htmlspecialchars($site['address_full']) ?></p>
          <h3 style="font-size:1.1rem;margin-top:1.25rem;">Service Areas</h3>
          <p class="text-muted" style="font-size:0.9rem;line-height:1.7;"><?= htmlspecialchars(implode(' • ', $site['service_areas'])) ?></p>
          <div class="btn-group" style="margin-top:1.25rem;">
            <a href="https://wa.me/<?= htmlspecialchars($site['whatsapp']) ?>" class="btn btn-primary" target="_blank" rel="noopener">WhatsApp</a>
            <a href="tel:<?= htmlspecialchars($site['phone_raw']) ?>" class="btn btn-outline">Call Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:var(--cream-dark);">
  <div class="container-ay" style="max-width:900px;">
    <div class="reveal">
      <p class="section-eyebrow">Before You Book</p>
      <h2 class="section-title">Privacy &amp; Ethical Consultation</h2>
      <p>At <?= htmlspecialchars($site['brand']) ?>, every enquiry is reviewed personally. We do not share your birth details, relationship concerns or business questions with third parties. Consultations are structured to inform and support — not to create anxiety or sell unnecessary remedies.</p>
      <p>Astrology offers timing insights based on classical Vedic principles; outcomes also depend on effort, circumstances and free will. We never promise guaranteed results. If you are unsure which <a href="<?= aysr_url('services/index.php') ?>">service</a> fits your needs, mention your situation in the form and we will guide you. You may also read <a href="<?= aysr_url('about.php') ?>">about Guru Ji</a> or explore our <a href="<?= aysr_url('blogs/index.php') ?>">blog</a> for preparation tips.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container-ay" style="max-width:840px;">
    <div class="text-center reveal">
      <p class="section-eyebrow" style="justify-content:center;">Booking Help</p>
      <h2 class="section-title">Contact &amp; Booking FAQs</h2>
      <p class="section-sub mx-auto">Answers about online, phone, WhatsApp and offline consultation across Greater Noida, Noida and Ghaziabad.</p>
    </div>
    <div class="reveal"><?php include __DIR__ . '/components/faq.php'; ?></div>
  </div>
</section>

<?php
$cta_title = 'Prefer to Talk Now?';
$cta_text = 'Call or WhatsApp for faster booking — online, phone and offline Vedic astrology consultation with ' . $site['guru_name'] . ' in Greater Noida.';
include __DIR__ . '/components/cta.php';
include __DIR__ . '/includes/footer.php';
?>
