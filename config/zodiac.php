<?php
/**
 * Zodiac signs & horoscope period types
 */

$zodiac_signs = [
    'aries' => [
        'title' => 'Aries',
        'sanskrit' => 'Mesha',
        'dates' => 'March 21 – April 19',
        'element' => 'Fire',
        'ruler' => 'Mars',
        'symbol' => '♈',
        'lucky_number' => '9, 6',
        'lucky_color' => 'Red, Scarlet',
        'lucky_day' => 'Tuesday',
        'lucky_gemstone' => 'Red Coral',
        'nature' => 'Aries natives are pioneering, courageous and action-oriented. Ruled by Mars, they lead with passion, independence and a competitive spirit.',
        'overview' => 'Aries marks the beginning of the zodiac — a sign of initiative, vitality and bold new chapters. Mesha Rashi individuals thrive when challenged and inspired.',
        'career' => 'Leadership roles, entrepreneurship, defence, sports, engineering and dynamic sales suit Aries energy. Bold decisions during Mars-friendly periods bring breakthroughs.',
        'love' => 'In love, Aries is passionate and direct. They seek excitement and loyalty. Patience and softer communication deepen long-term bonds.',
        'finance' => 'Financial growth comes through courage and calculated risks. Avoid impulsive spends during fiery transits; structured savings amplify Mars-driven gains.',
        'health' => 'Watch head, eyes and inflammation. Regular physical activity channels Mars energy positively. Rest is as vital as action.',
    ],
    'taurus' => [
        'title' => 'Taurus',
        'sanskrit' => 'Vrishabha',
        'dates' => 'April 20 – May 20',
        'element' => 'Earth',
        'ruler' => 'Venus',
        'symbol' => '♉',
        'lucky_number' => '6, 15',
        'lucky_color' => 'Green, Pink',
        'lucky_day' => 'Friday',
        'lucky_gemstone' => 'Diamond / White Sapphire',
        'nature' => 'Taurus is steady, sensual and devoted. Venus blesses them with aesthetic taste, patience and a love for comfort and loyalty.',
        'overview' => 'Vrishabha Rashi natives build lasting foundations — in career, relationships and wealth — through consistency and refined values.',
        'career' => 'Banking, arts, hospitality, real estate, design and finance align well. Steady effort outperforms haste.',
        'love' => 'Romantic, loyal and affectionate. They value security and sincere partnership over fleeting passion.',
        'finance' => 'Natural wealth builders. Property and long-term investments favor Taurus when Venus is strong.',
        'health' => 'Throat, neck and metabolic balance need care. Grounding routines and mindful eating support vitality.',
    ],
    'gemini' => [
        'title' => 'Gemini',
        'sanskrit' => 'Mithuna',
        'dates' => 'May 21 – June 20',
        'element' => 'Air',
        'ruler' => 'Mercury',
        'symbol' => '♊',
        'lucky_number' => '5, 14',
        'lucky_color' => 'Yellow, Light Green',
        'lucky_day' => 'Wednesday',
        'lucky_gemstone' => 'Emerald',
        'nature' => 'Curious, witty and adaptable, Gemini thrives on ideas, conversation and variety under Mercury\'s agile influence.',
        'overview' => 'Mithuna Rashi individuals are communicators and connectors — gifted at learning, networking and multi-tasking.',
        'career' => 'Media, writing, teaching, sales, IT and consulting suit Gemini. Dual skill sets become a superpower.',
        'love' => 'They need mental chemistry. Playful bonds flourish; boredom is the only real rival.',
        'finance' => 'Multiple income streams appeal. Discipline around scattered spending protects Mercury\'s gains.',
        'health' => 'Nervous system, lungs and restlessness need balance. Breathwork and digital detox restore calm.',
    ],
    'cancer' => [
        'title' => 'Cancer',
        'sanskrit' => 'Karka',
        'dates' => 'June 21 – July 22',
        'element' => 'Water',
        'ruler' => 'Moon',
        'symbol' => '♋',
        'lucky_number' => '2, 7',
        'lucky_color' => 'White, Silver',
        'lucky_day' => 'Monday',
        'lucky_gemstone' => 'Pearl',
        'nature' => 'Nurturing, intuitive and protective, Cancer leads with heart and memory. The Moon gifts emotional intelligence.',
        'overview' => 'Karka Rashi natives create safe harbors for family and community while quietly pursuing deep ambitions.',
        'career' => 'Healthcare, hospitality, real estate, psychology, food and public service resonate strongly.',
        'love' => 'Devoted and caring partners. Emotional security unlocks their fullest warmth.',
        'finance' => 'Home-related investments and savings habits favor Cancer. Mood-based spending should be watched.',
        'health' => 'Digestive and emotional wellness are linked. Hydration, sleep and lunar rhythm awareness help.',
    ],
    'leo' => [
        'title' => 'Leo',
        'sanskrit' => 'Simha',
        'dates' => 'July 23 – August 22',
        'element' => 'Fire',
        'ruler' => 'Sun',
        'symbol' => '♌',
        'lucky_number' => '1, 10',
        'lucky_color' => 'Gold, Orange',
        'lucky_day' => 'Sunday',
        'lucky_gemstone' => 'Ruby',
        'nature' => 'Radiant, generous and proud, Leo shines in leadership and creative expression under the Sun\'s blessing.',
        'overview' => 'Simha Rashi individuals inspire others. Recognition fuels them — humility keeps that light sustainable.',
        'career' => 'Entertainment, politics, management, education and entrepreneurship suit Leo\'s regal energy.',
        'love' => 'Loyal and dramatic romantics. They give wholeheartedly and appreciate sincere admiration.',
        'finance' => 'Generous spenders who attract wealth through visibility. Budgeting preserves royal comfort.',
        'health' => 'Heart, spine and vitality need sunshine, play and ego-rest days.',
    ],
    'virgo' => [
        'title' => 'Virgo',
        'sanskrit' => 'Kanya',
        'dates' => 'August 23 – September 22',
        'element' => 'Earth',
        'ruler' => 'Mercury',
        'symbol' => '♍',
        'lucky_number' => '5, 14',
        'lucky_color' => 'Beige, Navy',
        'lucky_day' => 'Wednesday',
        'lucky_gemstone' => 'Emerald',
        'nature' => 'Precise, service-oriented and analytical, Virgo refines life through detail and devotion.',
        'overview' => 'Kanya Rashi natives excel at improvement — of systems, health and craft — with quiet excellence.',
        'career' => 'Analytics, healthcare, research, editing, accounting and quality roles fit beautifully.',
        'love' => 'Thoughtful and loyal. Acts of service are their love language; over-critique is the growth edge.',
        'finance' => 'Careful planners. Incremental investments and skill-based income reward Virgo discipline.',
        'health' => 'Digestion and anxiety need routine, clean diet and nature time.',
    ],
    'libra' => [
        'title' => 'Libra',
        'sanskrit' => 'Tula',
        'dates' => 'September 23 – October 22',
        'element' => 'Air',
        'ruler' => 'Venus',
        'symbol' => '♎',
        'lucky_number' => '6, 15',
        'lucky_color' => 'Pastel Blue, Pink',
        'lucky_day' => 'Friday',
        'lucky_gemstone' => 'Diamond',
        'nature' => 'Graceful, diplomatic and aesthetic, Libra seeks balance and beautiful partnerships.',
        'overview' => 'Tula Rashi individuals mediate, design and connect — bringing harmony wherever they go.',
        'career' => 'Law, design, diplomacy, fashion, counseling and arts align with Libra gifts.',
        'love' => 'Partnership is central. Fairness and romance keep Libra relationships glowing.',
        'finance' => 'Venus favors luxury and art investments; balanced budgets prevent indecision drains.',
        'health' => 'Kidneys, skin and lower back benefit from balance in diet, rest and relationships.',
    ],
    'scorpio' => [
        'title' => 'Scorpio',
        'sanskrit' => 'Vrishchika',
        'dates' => 'October 23 – November 21',
        'element' => 'Water',
        'ruler' => 'Mars',
        'symbol' => '♏',
        'lucky_number' => '9, 18',
        'lucky_color' => 'Maroon, Black',
        'lucky_day' => 'Tuesday',
        'lucky_gemstone' => 'Red Coral / Hessonite',
        'nature' => 'Intense, magnetic and transformative, Scorpio dives deep where others skim the surface.',
        'overview' => 'Vrishchika Rashi natives regenerate through crisis and emerge wiser, stronger and more purposeful.',
        'career' => 'Research, surgery, investigation, finance, occult sciences and crisis leadership suit Scorpio.',
        'love' => 'All-or-nothing devotion. Trust is sacred; betrayal is rarely forgotten.',
        'finance' => 'Strategic wealth builders. Joint finances and investments need transparency.',
        'health' => 'Reproductive and eliminative systems — detox and emotional release support healing.',
    ],
    'sagittarius' => [
        'title' => 'Sagittarius',
        'sanskrit' => 'Dhanu',
        'dates' => 'November 22 – December 21',
        'element' => 'Fire',
        'ruler' => 'Jupiter',
        'symbol' => '♐',
        'lucky_number' => '3, 12',
        'lucky_color' => 'Purple, Blue',
        'lucky_day' => 'Thursday',
        'lucky_gemstone' => 'Yellow Sapphire',
        'nature' => 'Optimistic, philosophical and freedom-loving, Sagittarius expands horizons under Jupiter.',
        'overview' => 'Dhanu Rashi individuals are seekers — of truth, travel and higher meaning.',
        'career' => 'Teaching, law, publishing, travel, spirituality and international business shine.',
        'love' => 'Honest and adventurous partners. Space and shared growth keep love alive.',
        'finance' => 'Lucky breaks arrive, yet over-optimism needs a practical anchor.',
        'health' => 'Hips, liver and restless energy — outdoor movement and mindful diet help.',
    ],
    'capricorn' => [
        'title' => 'Capricorn',
        'sanskrit' => 'Makara',
        'dates' => 'December 22 – January 19',
        'element' => 'Earth',
        'ruler' => 'Saturn',
        'symbol' => '♑',
        'lucky_number' => '8, 10',
        'lucky_color' => 'Brown, Dark Green',
        'lucky_day' => 'Saturday',
        'lucky_gemstone' => 'Blue Sapphire',
        'nature' => 'Ambitious, disciplined and responsible, Capricorn climbs steadily toward lasting achievement.',
        'overview' => 'Makara Rashi natives respect time, duty and structure — building legacies brick by brick.',
        'career' => 'Management, government, engineering, finance and long-term enterprises suit Capricorn.',
        'love' => 'Loyal and reserved. Commitment deepens slowly but sincerely.',
        'finance' => 'Excellent long-term investors. Patience compounds Saturn\'s rewards.',
        'health' => 'Bones, knees and stress — rest, posture and warmth matter.',
    ],
    'aquarius' => [
        'title' => 'Aquarius',
        'sanskrit' => 'Kumbha',
        'dates' => 'January 20 – February 18',
        'element' => 'Air',
        'ruler' => 'Saturn',
        'symbol' => '♒',
        'lucky_number' => '4, 8',
        'lucky_color' => 'Electric Blue, Silver',
        'lucky_day' => 'Saturday',
        'lucky_gemstone' => 'Blue Sapphire / Amethyst',
        'nature' => 'Visionary, humanitarian and original, Aquarius innovates for the collective good.',
        'overview' => 'Kumbha Rashi natives think ahead of their time — bridging technology, community and ideals.',
        'career' => 'Tech, science, NGOs, aviation, astrology and reform movements fit Aquarius.',
        'love' => 'Friendship-first romance. Intellectual freedom is non-negotiable.',
        'finance' => 'Unconventional income paths. Network and innovation create wealth.',
        'health' => 'Circulation, ankles and nervous energy — community and creativity heal.',
    ],
    'pisces' => [
        'title' => 'Pisces',
        'sanskrit' => 'Meena',
        'dates' => 'February 19 – March 20',
        'element' => 'Water',
        'ruler' => 'Jupiter',
        'symbol' => '♓',
        'lucky_number' => '3, 7',
        'lucky_color' => 'Sea Green, Lavender',
        'lucky_day' => 'Thursday',
        'lucky_gemstone' => 'Yellow Sapphire / Pearl',
        'nature' => 'Compassionate, imaginative and spiritually attuned, Pisces dissolves boundaries with empathy.',
        'overview' => 'Meena Rashi individuals are artists of the soul — drawn to healing, music and mystical paths.',
        'career' => 'Healing arts, film, spirituality, charity, music and counseling resonate deeply.',
        'love' => 'Romantic dreamers. Clear boundaries protect their soft hearts.',
        'finance' => 'Intuitive money moves work when grounded by advisors or systems.',
        'health' => 'Feet, immunity and emotional overwhelm — water, rest and creative outlets restore.',
    ],
];

$horoscope_types = [
    'daily' => [
        'title' => 'Daily Horoscope',
        'short' => 'Today\'s planetary guidance for all twelve zodiac signs.',
        'intro' => 'Begin each day with clarity. Our daily rasifal blends classical Vedic principles with practical guidance for love, career, health and decisions.',
    ],
    'weekly' => [
        'title' => 'Weekly Horoscope',
        'short' => 'Seven-day forecast to plan your week with cosmic wisdom.',
        'intro' => 'A thoughtful weekly outlook helps you schedule important conversations, travel and financial moves in harmony with planetary rhythms.',
    ],
    'monthly' => [
        'title' => 'Monthly Horoscope',
        'short' => 'Month-ahead insights for goals, relationships and growth.',
        'intro' => 'Monthly horoscopes reveal broader themes — ideal for aligning projects, remedies and family milestones.',
    ],
    'yearly' => [
        'title' => 'Yearly Horoscope',
        'short' => 'Annual Varshphal-style guidance for long-range planning.',
        'intro' => 'Explore the year\'s major opportunities, caution windows and spiritual focus areas for your Moon sign and Sun sign.',
    ],
];

function aysr_get_zodiac(string $slug): ?array
{
    global $zodiac_signs;
    return $zodiac_signs[$slug] ?? null;
}

/**
 * Deterministic daily seed — same all day, changes at midnight IST.
 */
function aysr_horoscope_timezone(): void
{
    static $set = false;
    if ($set) return;
    date_default_timezone_set('Asia/Kolkata');
    $set = true;
}

function aysr_horoscope_day_key(?string $date = null): string
{
    aysr_horoscope_timezone();
    return $date ?: date('Y-m-d');
}

function aysr_horoscope_rng(string $seed): int
{
    return (int) sprintf('%u', crc32($seed));
}

/**
 * Generate "today's" horoscope copy for a zodiac sign (no API needed).
 * Content rotates daily so the page always feels current.
 */
function aysr_daily_horoscope(string $slug, ?array $z = null, ?string $date = null): array
{
    global $zodiac_signs;
    $z = $z ?? ($zodiac_signs[$slug] ?? null);
    if (!$z) {
        return ['summary' => '', 'love' => '', 'career' => '', 'health' => '', 'tip' => ''];
    }

    $day = aysr_horoscope_day_key($date);
    $base = aysr_horoscope_rng($day . '|' . $slug);
    $pick = static function (array $pool, int $n) use ($base): string {
        return $pool[abs($base + $n * 17) % count($pool)];
    };

    $name = $z['title'];
    $ruler = $z['ruler'];

    $summaries = [
        "Today brings a clearer mind for {$name}. {$ruler}'s influence favours honest priorities over scattered effort.",
        "A supportive tone marks {$name}'s day — small, consistent actions create more progress than dramatic leaps.",
        "{$name} natives may feel an inner nudge to reset routines. Listen early; the day rewards disciplined calm.",
        "Planetary weather for {$name} leans practical. Finish one important task before chasing new ideas.",
        "Emotional balance helps {$name} today. Pause before reacting — wisdom arrives in the second thought.",
        "Opportunity for {$name} appears through conversation and timing. Stay open, yet selective with commitments.",
        "A steady day for {$name}: protect your energy, honour promises, and let sincerity guide choices.",
        "Cosmic support for {$name} grows when you simplify. Clear one cluttered area — desk, schedule or mind.",
    ];
    $love = [
        "Love favours warmth without pressure. A sincere message strengthens bonds more than grand gestures.",
        "Relationship harmony improves through listening. Avoid assumptions; ask gently and stay present.",
        "Romance feels lighter when you share appreciation. Single natives: authentic interest beats clever talk.",
        "Family or partnership themes ask for patience. Soft words today prevent unnecessary distance.",
        "Emotional honesty opens doors. Keep pride aside and let care lead the conversation.",
    ];
    $career = [
        "Career moves improve with preparation. Document your ideas before presenting them.",
        "Workplace clarity comes from focus. Complete pending work; visibility follows reliability.",
        "A useful connection or insight may surface mid-day. Stay professional and solution-oriented.",
        "Leadership shows in calm decisions. Avoid gossip; channel energy into measurable progress.",
        "Financial sense is sharper if you review details twice. Delay impulsive purchases till evening.",
    ];
    $health = [
        "Health responds to rhythm — hydrate, stretch, and protect sleep quality tonight.",
        "Nervous energy settles with a short walk or breathwork. Do not skip meals under stress.",
        "Body asks for moderation. Light food and early rest restore tomorrow's momentum.",
        "Eye and posture care matter if screens dominate your day. Take mindful micro-breaks.",
        "Vitality rises when you finish one grounding habit: prayer, journaling or gentle exercise.",
    ];
    $tips = [
        "Lucky focus: {$z['lucky_color']}. Keep intentions simple and kind.",
        "Favourable reminder: {$z['lucky_day']} energy still guides weekly rhythm — plan key calls wisely.",
        "Carry the spirit of {$z['lucky_gemstone']} — clarity, courage and composure.",
        "Mantra of the day: act with faith, speak with care, rest without guilt.",
        "Offer a small prayer or gratitude pause before major decisions.",
    ];

    return [
        'date' => $day,
        'summary' => $pick($summaries, 1),
        'love' => $pick($love, 2),
        'career' => $pick($career, 3),
        'health' => $pick($health, 4),
        'tip' => $pick($tips, 5),
        'mood' => $pick(['Balanced', 'Focused', 'Optimistic', 'Reflective', 'Energised', 'Steady', 'Intuitive'], 6),
        'lucky_number' => (string) (1 + (aysr_horoscope_rng($day . '|num|' . $slug) % 9)),
    ];
}

function aysr_today_label(?string $date = null): string
{
    aysr_horoscope_timezone();
    $ts = strtotime(aysr_horoscope_day_key($date) . ' 12:00:00');
    return date('l, j F Y', $ts ?: time());
}

