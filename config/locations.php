<?php
/**
 * Unique local SEO location content — Greater Noida, Noida, Ghaziabad
 * Do not duplicate paragraphs across locations.
 */

$locations = [
    'greater-noida' => [
        'name' => 'Greater Noida',
        'heading' => 'Astrology Services in Greater Noida',
        'intro' => 'Greater Noida has become a preferred home for professionals, entrepreneurs and growing families across Knowledge Park, Alpha, Beta, Gamma, Delta and Pari Chowk. Amid busy careers and important life decisions, many residents look for calm, ethical and classical Vedic guidance close to home.',
        'body' => [
            'At AstroYogiShreeRam, Jyotishacharya Shree Ram Sharma offers personalised Janam Kundli analysis, marriage matching, career and business astrology, Vastu consultation and remedial poojas for seekers across Greater Noida. Consultations are available online, by phone, on WhatsApp video and through offline appointments by prior booking.',
            'Whether you live near Knowledge Park, are planning a wedding after settling in Delta, or need muhurat guidance for a new venture around Pari Chowk, every reading begins with accurate birth details and a clear discussion of your questions — never fear-based predictions.',
            'Families from Noida Extension and nearby Dadri also visit for Kundli matching, Manglik assessment, Grah Shanti and gemstone or Rudraksha recommendations when planetary support is indicated by the chart.',
        ],
        'nearby' => ['Knowledge Park', 'Pari Chowk', 'Alpha', 'Beta', 'Gamma', 'Delta', 'Noida Extension', 'Dadri'],
        'cta' => 'Book an astrology consultation in Greater Noida — online or offline — and receive guidance rooted in classical Jyotish with modern clarity.',
    ],
    'noida' => [
        'name' => 'Noida',
        'heading' => 'Astrology Services in Noida',
        'intro' => 'Noida’s corporate corridors and residential sectors — from Sector 18 and Sector 62 to Sector 63 and Sector 137 — create unique pressures around career timing, partnerships, property decisions and family harmony. Thoughtful astrology can support clearer choices without replacing your own effort and judgement.',
        'body' => [
            'Jyotishacharya Shree Ram Sharma provides Vedic astrology consultation for Noida residents seeking career direction, business muhurat, relationship clarity, health-awareness periods and Vastu alignment for homes and offices. Sessions can be scheduled as phone consultation, video consultation or WhatsApp consultation for busy professionals.',
            'Many clients from Sector 15, Sector 16 and Sector 10 begin with a detailed birth chart reading, then explore targeted services such as Numerology, name correction support, palm reading or Navgraha Pooja when remedies are appropriate.',
            'Privacy is respected at every step. Birth details are used only for your consultation, and remedial suggestions — including gemstone consultation or Rudraksha guidance — are recommended only after proper chart analysis.',
        ],
        'nearby' => ['Sector 18', 'Sector 62', 'Sector 63', 'Sector 137', 'Sector 10', 'Sector 15', 'Sector 16'],
        'cta' => 'If you are searching for a trusted Vedic astrologer serving Noida, connect with AstroYogiShreeRam for a transparent and personalised consultation.',
    ],
    'ghaziabad' => [
        'name' => 'Ghaziabad',
        'heading' => 'Astrology Services in Ghaziabad',
        'intro' => 'Across Indirapuram, Vaishali, Vasundhara, Crossings Republik, Raj Nagar Extension and Wave City, families often seek guidance for marriage matching, education timing, property Vastu and planetary dosha remedies. Local accessibility combined with online convenience makes consistent follow-up easier.',
        'body' => [
            'AstroYogiShreeRam supports Ghaziabad seekers with Kundli matching, Manglik Dosh assessment, Pitru Dosh guidance, Shani Dosh counselling, Kaal Sarp Dosh pooja coordination and Mahamrityunjaya Jaap when spiritually aligned with the chart and sankalp.',
            'Working professionals in Indirapuram and Vaishali frequently prefer evening phone or video consultations, while families planning griha pravesh or wedding muhurat around Vasundhara and Crossings Republik often request detailed Panchang-based timing.',
            'Every recommendation remains ethical: no unrealistic promises, no pressure to buy remedies, and clear explanation of what astrology can — and cannot — reasonably support in practical life.',
        ],
        'nearby' => ['Indirapuram', 'Vaishali', 'Vasundhara', 'Crossings Republik', 'Raj Nagar Extension', 'Wave City'],
        'cta' => 'Looking for astrology consultation in Ghaziabad with online and offline options? Book a session with Jyotishacharya Shree Ram Sharma today.',
    ],
];

function aysr_location_block(string $key): ?array
{
    global $locations;
    return $locations[$key] ?? null;
}

function aysr_all_locations(): array
{
    global $locations;
    return $locations;
}
