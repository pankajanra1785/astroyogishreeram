<?php
/**
 * All services, poojas, kundli & consultation offerings.
 * Each slug maps to a dedicated page under services/, kundli/, or pooja/.
 */

$services = [

    /* ---------- Kundli & Charts ---------- */
    'birth-chart-reading' => [
        'title' => 'Birth Chart Reading',
        'seo_title' => 'Birth Chart Reading Greater Noida | Janam Kundli Expert',
        'meta_description' => 'Get a detailed birth chart reading with Jyotishacharya Shree Ram Sharma in Greater Noida, Noida & Ghaziabad. Online and offline Vedic astrology consultation.',
        'h1' => 'Birth Chart Reading in Greater Noida, Noida & Ghaziabad',
        'short' => 'Decode your complete natal chart with precision Vedic analysis.',
        'category' => 'Kundli',
        'folder' => 'kundli',
        'icon' => 'chart',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => [
            'Clarity on personality, strengths and life purpose',
            'Insight into planetary periods (Dasha) and timing',
            'Guidance for career, relationships and health',
            'Remedial measures tailored to your chart',
        ],
        'process' => [
            'Share your birth date, time and place',
            'Accurate Kundli casting by Guru Ji',
            'Detailed planetary and house analysis',
            'Personalized remedies and consultation notes',
        ],
        'faqs' => [
            ['q' => 'What details are required for a birth chart reading?', 'a' => 'Exact date of birth, time of birth and place of birth are essential for an accurate Janam Kundli.'],
            ['q' => 'How long does the consultation take?', 'a' => 'A comprehensive birth chart session typically lasts 45–60 minutes, followed by written remedies.'],
            ['q' => 'Is this based on Vedic astrology?', 'a' => 'Yes. All readings follow classical Vedic principles including Rashi, Nakshatra, Dasha and Yogas.'],
        ],
    ],
    'janam-kundli' => [
        'title' => 'Janam Kundli',
        'short' => 'Authentic Vedic Janam Kundli prepared with classical precision.',
        'category' => 'Kundli',
        'folder' => 'kundli',
        'icon' => 'kundli',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => true,
        'benefits' => [
            'Complete Lagna, Rashi and Navamsa charts',
            'Nakshatra and planetary strength analysis',
            'Yoga and Dosha identification',
            'Life-path roadmap with remedies',
        ],
        'process' => [
            'Submit accurate birth details',
            'Kundli generation and cross-verification',
            'In-depth interpretation session',
            'Remedial roadmap delivery',
        ],
        'faqs' => [
            ['q' => 'What is Janam Kundli?', 'a' => 'Janam Kundli is your Vedic birth chart — a celestial map of planetary positions at the moment of your birth.'],
            ['q' => 'Can Kundli be made without birth time?', 'a' => 'Approximate charts are possible, but exact birth time gives the most reliable Lagna and house placements.'],
        ],
    ],
    'free-kundli' => [
        'title' => 'Free Kundli',
        'short' => 'Generate a basic Kundli overview and explore key planetary insights.',
        'category' => 'Kundli',
        'folder' => 'kundli',
        'icon' => 'gift',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => [
            'Instant basic chart overview',
            'Moon sign and Lagna insights',
            'Introductory planetary highlights',
            'Pathway to premium detailed reports',
        ],
        'process' => [
            'Enter birth details in the form',
            'Receive basic Kundli summary',
            'Review key planetary notes',
            'Upgrade for full consultation if needed',
        ],
        'faqs' => [
            ['q' => 'Is the free Kundli accurate?', 'a' => 'The free version provides a reliable basic overview. Premium reports include deeper Dasha, Yoga and remedy analysis.'],
        ],
    ],
    'premium-kundli' => [
        'title' => 'Premium Kundli',
        'short' => 'In-depth premium Kundli report with remedies, dashas and life guidance.',
        'category' => 'Kundli',
        'folder' => 'kundli',
        'icon' => 'crown',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => [
            'Multi-chart analysis (Rashi, Navamsa, Dashamsha)',
            'Vimshottari Dasha timeline',
            'Personalized gemstone & mantra remedies',
            'Priority consultation with Guru Ji',
        ],
        'process' => [
            'Book premium Kundli package',
            'Detailed chart preparation',
            'One-to-one interpretation call',
            'Written report with remedies',
        ],
        'faqs' => [
            ['q' => 'What is included in Premium Kundli?', 'a' => 'Full chart set, Dasha timeline, Yoga/Dosha analysis, career & marriage insights, and customized remedies.'],
        ],
    ],
    'marriage-matching' => [
        'title' => 'Marriage Matching',
        'seo_title' => 'Kundli Matching Greater Noida | Marriage Astrology',
        'meta_description' => 'Ashta Koot Guna Milan and marriage astrology by Jyotishacharya Shree Ram Sharma for couples in Greater Noida, Noida and Ghaziabad.',
        'h1' => 'Kundli Matching & Marriage Astrology in Greater Noida',
        'short' => 'Ashta Koot Guna Milan for harmonious and lasting married life.',
        'category' => 'Kundli',
        'folder' => 'kundli',
        'icon' => 'heart',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => [
            'Traditional 36-point Guna Milan',
            'Manglik and Nadi Dosha review',
            'Compatibility across love, finance and family',
            'Remedies for dosha imbalances',
        ],
        'process' => [
            'Share both birth details',
            'Guna Milan and Dosha analysis',
            'Compatibility consultation',
            'Remedial guidance if required',
        ],
        'faqs' => [
            ['q' => 'What is a good Guna Milan score?', 'a' => 'Generally 18+ out of 36 is considered acceptable, but Manglik, Nadi and overall chart harmony matter equally.'],
        ],
    ],
    'manglik-dosh' => [
        'title' => 'Manglik Dosh',
        'short' => 'Identify Manglik Dosha and receive authentic Vedic remedies.',
        'category' => 'Kundli',
        'folder' => 'kundli',
        'icon' => 'mars',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => [
            'Accurate Manglik assessment',
            'Impact on marriage and relationships',
            'Time-tested Vedic remedies',
            'Guidance for Manglik–non-Manglik matches',
        ],
        'process' => [
            'Birth chart evaluation',
            'Manglik intensity analysis',
            'Remedy recommendation',
            'Follow-up guidance',
        ],
        'faqs' => [
            ['q' => 'Is Manglik Dosha always harmful?', 'a' => 'Not always. Cancellation Yogas and proper remedies can neutralize its effects significantly.'],
        ],
    ],

    /* ---------- Life Astrology ---------- */
    'career-astrology' => [
        'title' => 'Career Astrology',
        'seo_title' => 'Career Astrology Noida & Greater Noida | Job Guidance',
        'meta_description' => 'Career astrology consultation for professionals in Noida, Greater Noida and Ghaziabad — timing, direction and ethical Vedic guidance.',
        'h1' => 'Career Astrology in Noida, Greater Noida & Ghaziabad',
        'short' => 'Discover ideal career paths and timing for professional growth.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'briefcase',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => [
            'Best career fields for your chart',
            'Job change and promotion timing',
            'Business vs job suitability',
            'Remedies for career obstacles',
        ],
        'process' => ['Share goals and birth details', '10th house & Dasha analysis', 'Career roadmap session', 'Remedial action plan'],
        'faqs' => [
            ['q' => 'Can astrology predict my exact job?', 'a' => 'Astrology highlights suitable domains and timing; your skills and effort complete the picture.'],
        ],
    ],
    'business-astrology' => [
        'title' => 'Business Astrology',
        'short' => 'Strategic planetary guidance for entrepreneurs and business leaders.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'growth',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Ideal business muhurat', 'Partnership compatibility', 'Cash-flow & risk periods', 'Growth remedies'],
        'process' => ['Business & birth details', 'Chart & muhurat study', 'Strategy consultation', 'Remedies & follow-up'],
        'faqs' => [['q' => 'Do you suggest muhurat for launch?', 'a' => 'Yes. Auspicious muhurat selection is a core part of business astrology consultations.']],
    ],
    'love-astrology' => [
        'title' => 'Love Astrology',
        'short' => 'Understand romantic compatibility, timing and relationship destiny.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'love',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => true,
        'benefits' => ['Love compatibility insights', 'Marriage timing windows', 'Healing relationship patterns', 'Personalized remedies'],
        'process' => ['Share relationship concerns', 'Venus & 7th house analysis', 'Guidance session', 'Remedial practices'],
        'faqs' => [['q' => 'Can love astrology help existing relationships?', 'a' => 'Absolutely. It reveals strengths, friction points and remedies to nurture harmony.']],
    ],
    'relationship-guidance' => [
        'title' => 'Relationship Guidance',
        'short' => 'Holistic astrological counsel for marriage, family and partnerships.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'users',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => false,
        'benefits' => ['Family harmony insights', 'Communication patterns', 'Conflict resolution timing', 'Spiritual bonding remedies'],
        'process' => ['Discuss concerns', 'Synastry / chart review', 'Guidance & remedies', 'Progress check-in'],
        'faqs' => [['q' => 'Is this only for couples?', 'a' => 'No. Guidance covers family, in-laws, friendships and business partnerships too.']],
    ],
    'health-astrology' => [
        'title' => 'Health Astrology',
        'short' => 'Planetary insights for wellness awareness and preventive care.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'health',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => false,
        'benefits' => ['Health-sensitive periods', 'Lifestyle alignment tips', 'Mantra & gemstone support', 'Preventive awareness'],
        'process' => ['Birth details & health focus', '6th/8th/12th house review', 'Wellness guidance', 'Supportive remedies'],
        'faqs' => [['q' => 'Does this replace medical advice?', 'a' => 'No. Health astrology is complementary guidance and never a substitute for professional medical care.']],
    ],
    'education-astrology' => [
        'title' => 'Education Astrology',
        'short' => 'Academic direction, exam timing and higher-study guidance.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'book',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => ['Best fields of study', 'Exam success periods', 'Abroad education timing', 'Focus & memory remedies'],
        'process' => ['Share academic goals', 'Mercury & 4th/5th/9th analysis', 'Study roadmap', 'Remedies'],
        'faqs' => [['q' => 'Can astrology help with competitive exams?', 'a' => 'Yes — timing, focus remedies and planetary support can complement dedicated preparation.']],
    ],
    'foreign-settlement' => [
        'title' => 'Foreign Settlement',
        'short' => 'Astrological guidance for visas, relocation and life abroad.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'globe',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['Relocation timing', 'Country suitability clues', 'Visa & travel periods', 'Settlement remedies'],
        'process' => ['Share relocation goals', '12th house & Dasha review', 'Guidance session', 'Remedial support'],
        'faqs' => [['q' => 'Which planets indicate foreign settlement?', 'a' => 'Strong 12th house, Rahu influences and supportive Dashas often indicate opportunities abroad.']],
    ],
    'child-astrology' => [
        'title' => 'Child Astrology',
        'short' => 'Nurture your child\'s potential with gentle Vedic insights.',
        'category' => 'Astrology',
        'folder' => 'services',
        'icon' => 'child',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => false,
        'benefits' => ['Personality & talent map', 'Education guidance', 'Health awareness periods', 'Parenting alignment tips'],
        'process' => ['Child birth details', 'Gentle chart reading', 'Parent guidance session', 'Supportive remedies'],
        'faqs' => [['q' => 'From what age is child astrology useful?', 'a' => 'Even from birth — early insights help parents nurture strengths with care and patience.']],
    ],

    /* ---------- Palmistry & Numerology ---------- */
    'palm-reading' => [
        'title' => 'Palm Reading',
        'short' => 'Classical Hastrekha analysis for destiny, career and relationships.',
        'category' => 'Palmistry',
        'folder' => 'services',
        'icon' => 'palm',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Life, heart & head line insights', 'Career & wealth indicators', 'Relationship patterns', 'Practical life guidance'],
        'process' => ['Clear palm photos or live session', 'Line & mount analysis', 'Interpretation', 'Guidance notes'],
        'faqs' => [['q' => 'Can palmistry be done online?', 'a' => 'Yes. High-quality photos of both palms allow accurate online Hastrekha readings.']],
    ],
    'numerology' => [
        'title' => 'Numerology',
        'short' => 'Unlock destiny numbers, name vibrations and lucky cycles.',
        'category' => 'Numerology',
        'folder' => 'services',
        'icon' => 'numbers',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['Life path & destiny numbers', 'Lucky dates & years', 'Name vibration analysis', 'Personal year forecasts'],
        'process' => ['Share full name & DOB', 'Number calculation', 'Interpretation session', 'Correction suggestions'],
        'faqs' => [['q' => 'Is numerology different from astrology?', 'a' => 'Yes. Numerology studies number vibrations; we often combine both for richer guidance.']],
    ],
    'name-correction' => [
        'title' => 'Name Correction',
        'short' => 'Harmonize your name vibration for success and well-being.',
        'category' => 'Numerology',
        'folder' => 'services',
        'icon' => 'edit',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => ['Balanced name numerology', 'Career & relationship support', 'Minimal spelling changes', 'Auspicious implementation timing'],
        'process' => ['Current name & DOB analysis', 'Vibration diagnosis', 'Corrected options', 'Usage guidance'],
        'faqs' => [['q' => 'Will I need to change my legal name?', 'a' => 'Not always. Sometimes signature style or spelling tweaks are enough.']],
    ],
    'signature-analysis' => [
        'title' => 'Signature Analysis',
        'short' => 'Graphology-inspired signature insights for confidence and success.',
        'category' => 'Numerology',
        'folder' => 'services',
        'icon' => 'pen',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => false,
        'benefits' => ['Personality from signature', 'Confidence & clarity tips', 'Lucky signature style', 'Alignment with name numbers'],
        'process' => ['Submit signature samples', 'Style analysis', 'Recommendations', 'Practice guidance'],
        'faqs' => [['q' => 'How many signature samples are needed?', 'a' => 'Two or three natural signatures on plain paper work best.']],
    ],

    /* ---------- Gemstones & Rudraksha ---------- */
    'gemstone-consultation' => [
        'title' => 'Gemstone Consultation',
        'short' => 'Personalized Ratna recommendations based on your Vedic chart.',
        'category' => 'Remedies',
        'folder' => 'services',
        'icon' => 'gem',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['Chart-based gemstone selection', 'Correct weight & metal', 'Wearing muhurat', 'Care & energizing tips'],
        'process' => ['Kundli review', 'Gemstone suitability', 'Purchase guidance', 'Energizing ritual advice'],
        'faqs' => [['q' => 'Should everyone wear gemstones?', 'a' => 'No. Only suitable stones after proper analysis should be worn.']],
    ],
    'rudraksha-recommendation' => [
        'title' => 'Rudraksha Recommendation',
        'short' => 'Sacred Rudraksha beads matched to your planetary needs.',
        'category' => 'Remedies',
        'folder' => 'services',
        'icon' => 'rudraksha',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Mukhi selection by chart', 'Wearing rules & mantras', 'Authenticity guidance', 'Spiritual & material support'],
        'process' => ['Birth chart study', 'Mukhi recommendation', 'Wearing instructions', 'Mantra initiation notes'],
        'faqs' => [['q' => 'Can I wear multiple Rudraksha?', 'a' => 'Yes, when correctly combined as per planetary requirements.']],
    ],

    /* ---------- Vastu ---------- */
    'home-vastu' => [
        'title' => 'Home Vastu',
        'short' => 'Harmonize your home energy for peace, health and prosperity.',
        'category' => 'Vastu',
        'folder' => 'services',
        'icon' => 'home',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Room-wise Vastu audit', 'Simple corrective remedies', 'Prosperity zone activation', 'Family harmony tips'],
        'process' => ['Share floor plan / photos', 'Vastu assessment', 'Remedy plan', 'Implementation support'],
        'faqs' => [['q' => 'Do remedies require reconstruction?', 'a' => 'Most remedies are non-invasive — placement, colors and sacred corrections.']],
    ],
    'office-vastu' => [
        'title' => 'Office Vastu',
        'short' => 'Optimize workspace energy for focus, growth and team success.',
        'category' => 'Vastu',
        'folder' => 'services',
        'icon' => 'office',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => false,
        'benefits' => ['Cabin & seating guidance', 'Cash & growth zones', 'Team productivity layout', 'Easy office remedies'],
        'process' => ['Office layout review', 'Vastu diagnosis', 'Actionable plan', 'Follow-up'],
        'faqs' => [['q' => 'Is online office Vastu possible?', 'a' => 'Yes, with clear floor plans and workstation photos.']],
    ],
    'factory-vastu' => [
        'title' => 'Factory Vastu',
        'short' => 'Industrial Vastu for production flow, safety and profits.',
        'category' => 'Vastu',
        'folder' => 'services',
        'icon' => 'factory',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => ['Plant layout alignment', 'Machinery placement tips', 'Workforce harmony', 'Profit zone activation'],
        'process' => ['Site/plan review', 'Industrial Vastu audit', 'Phased remedies', 'Monitoring guidance'],
        'faqs' => [['q' => 'Do factories need different Vastu rules?', 'a' => 'Yes. Industrial spaces emphasize flow, directions of heavy machinery and storage zones.']],
    ],
    'commercial-vastu' => [
        'title' => 'Commercial Vastu',
        'short' => 'Retail and commercial space Vastu for footfall and sales.',
        'category' => 'Vastu',
        'folder' => 'services',
        'icon' => 'shop',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => false,
        'benefits' => ['Entrance & display guidance', 'Cash counter placement', 'Customer flow energy', 'Sales-boosting remedies'],
        'process' => ['Shop/layout photos', 'Commercial audit', 'Remedy checklist', 'Support'],
        'faqs' => [['q' => 'Can Vastu increase sales?', 'a' => 'Aligned energy often supports better footfall and decision-making when combined with good business practices.']],
    ],
    'vehicle-vastu' => [
        'title' => 'Vehicle Vastu',
        'short' => 'Auspicious vehicle selection, number and energizing rituals.',
        'category' => 'Vastu',
        'folder' => 'services',
        'icon' => 'car',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => false,
        'benefits' => ['Lucky number guidance', 'Color suitability', 'Purchase muhurat', 'Protection remedies'],
        'process' => ['Owner chart review', 'Number/color advice', 'Muhurat selection', 'Energizing tips'],
        'faqs' => [['q' => 'Is vehicle number astrology accurate?', 'a' => 'Numerology of registration combined with owner chart offers meaningful guidance.']],
    ],

    /* ---------- Consultations & Muhurat ---------- */
    'muhurat-consultation' => [
        'title' => 'Muhurat Consultation',
        'short' => 'Select auspicious timings for weddings, launches and rituals.',
        'category' => 'Consultation',
        'folder' => 'services',
        'icon' => 'clock',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => true,
        'benefits' => ['Wedding muhurat', 'Business & griha pravesh timings', 'Travel & surgery windows', 'Personal calendar planning'],
        'process' => ['Event details', 'Panchang & chart check', 'Muhurat shortlist', 'Final confirmation'],
        'faqs' => [['q' => 'How early should I book muhurat?', 'a' => 'Ideally 2–8 weeks ahead for weddings and major events.']],
    ],
    'online-consultation' => [
        'title' => 'Online Consultation',
        'short' => 'Premium astrology guidance from anywhere in the world.',
        'category' => 'Consultation',
        'folder' => 'services',
        'icon' => 'online',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Secure video/chat session', 'Same depth as in-person', 'Written summary notes', 'Global accessibility'],
        'process' => ['Book preferred slot', 'Share birth details', 'Live consultation', 'Remedies & follow-up'],
        'faqs' => [['q' => 'Which platforms do you use?', 'a' => 'WhatsApp video, Zoom or Google Meet — whichever is convenient for you.']],
    ],
    'phone-consultation' => [
        'title' => 'Phone Consultation',
        'short' => 'Direct voice guidance with Guru Ji for focused clarity.',
        'category' => 'Consultation',
        'folder' => 'services',
        'icon' => 'phone',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => ['Immediate clarity', 'Private & convenient', 'Focused Q&A', 'Quick remedy notes'],
        'process' => ['Schedule call', 'Brief on concerns', 'Phone session', 'Follow-up message'],
        'faqs' => [['q' => 'How long is a phone session?', 'a' => 'Usually 20–40 minutes depending on the package.']],
    ],
    'video-consultation' => [
        'title' => 'Video Consultation',
        'short' => 'Face-to-face digital darshan and detailed chart discussion.',
        'category' => 'Consultation',
        'folder' => 'services',
        'icon' => 'video',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['Visual chart walkthrough', 'Personal connection', 'Screen-shared insights', 'Recording optional notes'],
        'process' => ['Book video slot', 'Join secure link', 'Detailed session', 'Written remedies'],
        'faqs' => [['q' => 'Can family join the video call?', 'a' => 'Yes, with prior mention so the session can be structured accordingly.']],
    ],

    /* ---------- Protection & Dosha ---------- */
    'black-magic-protection' => [
        'title' => 'Black Magic Protection',
        'short' => 'Spiritual shielding and Vedic remedies against negative forces.',
        'category' => 'Protection',
        'folder' => 'services',
        'icon' => 'shield',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => false,
        'benefits' => ['Energy assessment', 'Protective mantras & rituals', 'Home cleansing guidance', 'Ongoing spiritual shield'],
        'process' => ['Concern discussion', 'Chart & symptom review', 'Protection plan', 'Ritual guidance'],
        'faqs' => [['q' => 'How do I know if I need protection?', 'a' => 'Sudden unexplained setbacks, fear or disturbances — assessed carefully without fear-mongering.']],
    ],
    'evil-eye-protection' => [
        'title' => 'Evil Eye Protection',
        'short' => 'Nazar nivariyan remedies for individuals and families.',
        'category' => 'Protection',
        'folder' => 'services',
        'icon' => 'eye',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => ['Nazar diagnosis', 'Simple home remedies', 'Protective yantra guidance', 'Child & business protection'],
        'process' => ['Describe symptoms', 'Assessment', 'Remedy kit guidance', 'Maintenance tips'],
        'faqs' => [['q' => 'Are evil eye remedies safe for children?', 'a' => 'Yes. We recommend gentle, traditional practices suitable for all ages.']],
    ],
    'grah-shanti' => [
        'title' => 'Grah Shanti',
        'short' => 'Pacify afflicted planets with authentic Grah Shanti rituals.',
        'category' => 'Dosha',
        'folder' => 'services',
        'icon' => 'planet',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['Planet-specific shanti', 'Reduced affliction effects', 'Mantra & daan guidance', 'Peace & stability'],
        'process' => ['Identify afflicted grahas', 'Select ritual package', 'Perform / guide pooja', 'Post-ritual care'],
        'faqs' => [['q' => 'Is Grah Shanti done online?', 'a' => 'Sankalp can be taken online; rituals may be performed on your behalf with video proof.']],
    ],
    'kaal-sarp-dosh' => [
        'title' => 'Kaal Sarp Dosh',
        'short' => 'Identify Kaal Sarp Yoga and receive classical remedies.',
        'category' => 'Dosha',
        'folder' => 'services',
        'icon' => 'snake',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Accurate yoga type', 'Life-area impact study', 'Kaal Sarp pooja guidance', 'Mantra remedies'],
        'process' => ['Kundli check', 'Yoga classification', 'Remedy plan', 'Pooja coordination'],
        'faqs' => [['q' => 'Does everyone with Rahu-Ketu have Kaal Sarp?', 'a' => 'No. Specific planetary placements define true Kaal Sarp Yoga.']],
    ],
    'pitru-dosh' => [
        'title' => 'Pitru Dosh',
        'short' => 'Ancestral dosha analysis with Shraddha and remedial guidance.',
        'category' => 'Dosha',
        'folder' => 'services',
        'icon' => 'ancestors',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => ['Pitru Dosha confirmation', 'Family harmony support', 'Tarpan & charity guidance', 'Spiritual peace'],
        'process' => ['Chart analysis', 'Dosha explanation', 'Remedial rites', 'Ongoing practices'],
        'faqs' => [['q' => 'Can Pitru Dosha affect career?', 'a' => 'It may create obstacles; proper ancestral remedies often bring relief.']],
    ],
    'shani-dosh' => [
        'title' => 'Shani Dosh',
        'short' => 'Navigate Saturn\'s lessons with discipline, remedies and grace.',
        'category' => 'Dosha',
        'folder' => 'services',
        'icon' => 'saturn',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['Sade Sati / Dhaiya guidance', 'Career & delay remedies', 'Shani mantra & daan', 'Patience practices'],
        'process' => ['Saturn placement review', 'Period analysis', 'Remedy schedule', 'Support calls'],
        'faqs' => [['q' => 'Is Sade Sati always negative?', 'a' => 'It is a transformative period — with remedies it can build lasting strength.']],
    ],
    'rahu-ketu-dosh' => [
        'title' => 'Rahu Ketu Dosh',
        'short' => 'Balance shadow planets for clarity, karma and progress.',
        'category' => 'Dosha',
        'folder' => 'services',
        'icon' => 'nodes',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => false,
        'benefits' => ['Node affliction clarity', 'Confusion & fear remedies', 'Mantra & yantra support', 'Karmic guidance'],
        'process' => ['Node analysis', 'Impact mapping', 'Remedies', 'Spiritual practices'],
        'faqs' => [['q' => 'Are Rahu-Ketu always malefic?', 'a' => 'They are karmic teachers — balanced correctly they can unlock unique success.']],
    ],

    /* ---------- Poojas ---------- */
    'navgraha-pooja' => [
        'title' => 'Navgraha Pooja',
        'short' => 'Complete nine-planet pacification for balance and blessings.',
        'category' => 'Pooja',
        'folder' => 'pooja',
        'icon' => 'navgraha',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['All nine grahas honored', 'Chart-aligned sankalp', 'Peace & prosperity', 'Video of ritual available'],
        'process' => ['Sankalp details', 'Muhurat selection', 'Pooja performance', 'Prasad / report'],
        'faqs' => [['q' => 'How long does Navgraha Pooja take?', 'a' => 'Typically 2–3 hours depending on the elaborate package chosen.']],
    ],
    'mahamrityunjaya-jaap' => [
        'title' => 'Mahamrityunjaya Jaap',
        'short' => 'Powerful life-protecting mantra jaap for health and longevity.',
        'category' => 'Pooja',
        'folder' => 'pooja',
        'icon' => 'om',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Healing vibrations', 'Fear & illness relief support', 'Counted mantra sankalp', 'Family protection energy'],
        'process' => ['Sankalp', 'Jaap count selection', 'Performance', 'Completion report'],
        'faqs' => [['q' => 'What jaap counts are offered?', 'a' => 'Common packages include 11,000, 21,000 and 1,25,000 mantra repetitions.']],
    ],
    'ganesh-pooja' => [
        'title' => 'Ganesh Pooja',
        'short' => 'Invoke Lord Ganesha to remove obstacles and bless new beginnings.',
        'category' => 'Pooja',
        'folder' => 'pooja',
        'icon' => 'ganesh',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => true,
        'benefits' => ['Obstacle removal', 'Auspicious starts', 'Wisdom & focus', 'Family blessings'],
        'process' => ['Intent & sankalp', 'Muhurat', 'Pooja', 'Ashirwad notes'],
        'faqs' => [['q' => 'When should Ganesh Pooja be done?', 'a' => 'Before new ventures, homes, weddings or whenever obstacles feel heavy.']],
    ],
    'lakshmi-pooja' => [
        'title' => 'Lakshmi Pooja',
        'short' => 'Invite abundance, grace and financial harmony into your life.',
        'category' => 'Pooja',
        'folder' => 'pooja',
        'icon' => 'lakshmi',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Wealth consciousness', 'Home prosperity', 'Business flow', 'Gratitude rituals'],
        'process' => ['Sankalp', 'Ritual date', 'Pooja', 'Prosperity guidance'],
        'faqs' => [['q' => 'Is Diwali the only time for Lakshmi Pooja?', 'a' => 'No. It can be performed on Fridays and other auspicious muhurats year-round.']],
    ],
    'hanuman-pooja' => [
        'title' => 'Hanuman Pooja',
        'short' => 'Strength, courage and protection through Hanuman worship.',
        'category' => 'Pooja',
        'folder' => 'pooja',
        'icon' => 'hanuman',
        'image' => 'assets/images/guru/guru-cosmic.jpg',
        'featured' => true,
        'benefits' => ['Courage & vitality', 'Protection from fear', 'Saturn relief support', 'Devotional strength'],
        'process' => ['Sankalp', 'Pooja / path', 'Completion', 'Daily practice tips'],
        'faqs' => [['q' => 'Is Tuesday best for Hanuman Pooja?', 'a' => 'Tuesdays and Saturdays are traditionally favored; muhurat confirmation is ideal.']],
    ],
    'satyanarayan-katha' => [
        'title' => 'Satyanarayan Katha',
        'short' => 'Sacred katha for gratitude, fulfillment of wishes and family peace.',
        'category' => 'Pooja',
        'folder' => 'pooja',
        'icon' => 'katha',
        'image' => 'assets/images/guru/guru-namaste.jpg',
        'featured' => false,
        'benefits' => ['Wish fulfillment energy', 'Family unity', 'Gratitude & dharma', 'Auspicious celebrations'],
        'process' => ['Book katha', 'Prepare sankalp', 'Katha & pooja', 'Prasad distribution guidance'],
        'faqs' => [['q' => 'Can Satyanarayan Katha be done at home?', 'a' => 'Yes. We guide home setups or perform on your behalf.']],
    ],
    'business-growth-pooja' => [
        'title' => 'Business Growth Pooja',
        'short' => 'Sacred rituals to energize enterprise, clients and cash flow.',
        'category' => 'Pooja',
        'folder' => 'pooja',
        'icon' => 'business',
        'image' => 'assets/images/guru/guru-temple.jpg',
        'featured' => true,
        'benefits' => ['Business energizing', 'Client attraction support', 'Obstacle clearing', 'Team harmony prayers'],
        'process' => ['Business details', 'Custom sankalp', 'Pooja', 'Growth remedies'],
        'faqs' => [['q' => 'Which deities are invoked?', 'a' => 'Typically Ganesha, Lakshmi and Navgraha as per chart needs.']],
    ],
];

/**
 * Card / page image for a service.
 * Looks in folder matching service type:
 *   assets/images/kundli/{slug}.jpg
 *   assets/images/pooja/{slug}.jpg
 *   assets/images/services/{slug}.jpg
 */
function aysr_service_image(string $slug, ?array $svc = null): string
{
    global $services;
    $svc = $svc ?? ($services[$slug] ?? []);
    $root = defined('AYSR_ROOT') ? AYSR_ROOT : dirname(__DIR__);

    $folders = [];
    $svcFolder = $svc['folder'] ?? 'services';
    if ($svcFolder === 'kundli') {
        $folders[] = 'kundli';
    } elseif ($svcFolder === 'pooja') {
        $folders[] = 'pooja';
    }
    $folders[] = 'services';
    $folders[] = 'kundli';
    $folders[] = 'pooja';
    $folders = array_values(array_unique($folders));

    foreach ($folders as $dir) {
        foreach (['.jpg', '.webp', '.png'] as $ext) {
            $rel = 'assets/images/' . $dir . '/' . $slug . $ext;
            $abs = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
            if (is_file($abs)) {
                return $rel;
            }
        }
    }

    return $svc['image'] ?? 'assets/images/hero/hero-poster.jpg';
}

/** Apply dedicated service images onto the global $services map */
function aysr_normalize_service_images(): void
{
    global $services;
    if (empty($services) || !is_array($services)) return;
    foreach ($services as $slug => &$svc) {
        $svc['image'] = aysr_service_image($slug, $svc);
        $svc['card_image'] = $svc['image'];
    }
    unset($svc);
}
aysr_normalize_service_images();

/** Helper: get service by slug */
function aysr_get_service(string $slug): ?array
{
    global $services;
    return $services[$slug] ?? null;
}

/** Helper: related services (same category, exclude self) */
function aysr_related_services(string $slug, int $limit = 3): array
{
    global $services;
    $current = $services[$slug] ?? null;
    if (!$current) return [];
    $related = [];
    foreach ($services as $s => $data) {
        if ($s === $slug) continue;
        if ($data['category'] === $current['category']) {
            $related[$s] = $data;
        }
    }
    if (count($related) < $limit) {
        foreach ($services as $s => $data) {
            if ($s === $slug || isset($related[$s])) continue;
            $related[$s] = $data;
            if (count($related) >= $limit) break;
        }
    }
    return array_slice($related, 0, $limit, true);
}

function aysr_featured_services(int $limit = 8): array
{
    global $services;
    $out = [];
    foreach ($services as $slug => $data) {
        if (!empty($data['featured'])) {
            $out[$slug] = $data;
            if (count($out) >= $limit) break;
        }
    }
    return $out;
}

function aysr_services_by_category(string $cat): array
{
    global $services;
    return array_filter($services, fn($s) => ($s['category'] ?? '') === $cat);
}
