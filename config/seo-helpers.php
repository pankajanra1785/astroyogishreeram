<?php
/**
 * SEO helpers — meta builders, alt text, service page enrichment
 */

function aysr_service_seo(string $slug, array $svc): array
{
    global $site;
    $title = $svc['title'];
    $guru = $site['guru_name'];
    $brand = $site['brand'];

    $seo_title = $svc['seo_title'] ?? "{$title} in Greater Noida, Noida & Ghaziabad | {$brand}";
    if (strlen($seo_title) > 65) {
        $seo_title = "{$title} | Best Astrologer Greater Noida | {$brand}";
    }

    $meta = $svc['meta_description'] ?? "Consult {$guru} for {$title} in Greater Noida, Noida and Ghaziabad. Online, phone and offline Vedic astrology consultation with ethical, personalised guidance.";
    if (strlen($meta) > 160) {
        $meta = substr($meta, 0, 157) . '...';
    }

    $h1 = $svc['h1'] ?? "{$title} in Greater Noida, Noida & Ghaziabad";

    $intro = $svc['intro_long'] ?? [
        "{$title} at AstroYogiShreeRam is guided by {$guru}, a Vedic astrologer serving families and professionals across Greater Noida, Noida and Ghaziabad. The focus is clarity — understanding planetary patterns, timing and practical remedies that support thoughtful decisions.",
        "Whether you prefer online astrology consultation, phone consultation, WhatsApp video or an offline meeting by appointment, each session begins with accurate birth details and your real-life questions. Guidance remains personalised, confidential and free from fear-based pressure.",
        "Seekers from Pari Chowk, Knowledge Park, Sector 62, Indirapuram and nearby localities often combine {$title} with related support such as Kundli review, muhurat selection or remedial pooja when the chart indicates a need.",
    ];

    $who = $svc['who_should'] ?? [
        'Individuals seeking clear direction before major life or career decisions',
        'Couples and families planning marriage matching or relationship clarity',
        'Business owners looking for muhurat, partnership or growth-related insights',
        'Anyone wanting ethical Vedic guidance with online or offline consultation options in NCR',
    ];

    $keywords = $svc['meta_keywords'] ?? implode(', ', [
        $title,
        "Best Astrologer in Greater Noida",
        "Vedic Astrologer Greater Noida",
        "Online Astrology Consultation",
        "Astrology Consultation Noida",
        "Astrologer Ghaziabad",
        $svc['category'] ?? 'Vedic Astrology',
    ]);

    $alt = $svc['image_alt'] ?? "{$title} consultation with {$guru} — AstroYogiShreeRam Greater Noida";
    $image_title = $svc['image_title'] ?? "{$title} | {$brand}";
    $image_caption = $svc['image_caption'] ?? "Personalised {$title} for seekers in Greater Noida, Noida and Ghaziabad.";
    $slug_suggest = $svc['slug_suggest'] ?? '/services/' . $slug;

    $faqs = $svc['faqs'] ?? [];
    $default_faqs = [
        ['q' => "Do you offer {$title} online for clients outside Greater Noida?", 'a' => 'Yes. Phone, video and WhatsApp consultations are available for clients across Noida, Ghaziabad and beyond, with the same depth as an in-person session.'],
        ['q' => 'What birth details are required?', 'a' => 'Date of birth, exact time of birth and place of birth help create an accurate Janam Kundli. If birth time is uncertain, share what you know and we will guide the next step.'],
        ['q' => 'Are remedies mandatory?', 'a' => 'No. Remedies such as mantra, daan, pooja, gemstone or Rudraksha suggestions are optional and recommended only when the chart supports them.'],
        ['q' => 'How long is a typical consultation?', 'a' => 'Most focused sessions last 30–60 minutes depending on the questions discussed. Premium Kundli reviews may take longer.'],
        ['q' => 'Is my information kept private?', 'a' => 'Yes. Birth details and personal discussions are treated confidentially and used only for your consultation.'],
        ['q' => "Can {$title} guarantee specific outcomes?", 'a' => 'Astrology offers timing insights and supportive remedies. Life outcomes also depend on effort, circumstances and free will — we never promise guaranteed results.'],
        ['q' => 'Do you serve Noida and Ghaziabad as well?', 'a' => 'Yes. AstroYogiShreeRam regularly consults clients from Greater Noida, Noida, Ghaziabad and nearby areas including Indirapuram, Vaishali and Sector 137.'],
        ['q' => 'How do I book a session?', 'a' => 'Use the contact form, call, or WhatsApp to share your preferred slot and service interest. You will receive a confirmation with next steps.'],
        ['q' => 'Is offline consultation available?', 'a' => 'Offline appointments can be arranged in Greater Noida by prior booking, subject to schedule availability.'],
        ['q' => 'What payment or follow-up process do you follow?', 'a' => 'The frontend currently collects enquiry details. Consultation packages and follow-up notes are confirmed personally after booking — keeping the process transparent.'],
    ];
    // Merge unique FAQs (service first)
    $seen = [];
    $merged = [];
    foreach (array_merge($faqs, $default_faqs) as $f) {
        $k = strtolower($f['q']);
        if (isset($seen[$k])) continue;
        $seen[$k] = true;
        $merged[] = $f;
        if (count($merged) >= 14) break;
    }

    return [
        'seo_title' => $seo_title,
        'meta_description' => $meta,
        'h1' => $h1,
        'intro_long' => $intro,
        'who_should' => $who,
        'meta_keywords' => $keywords,
        'image_alt' => $alt,
        'image_title' => $image_title,
        'image_caption' => $image_caption,
        'slug_suggest' => $slug_suggest,
        'faqs' => $merged,
    ];
}
