<?php
/**
 * JSON-LD Schema placeholders — Organization, LocalBusiness, Website, Service, FAQ, Breadcrumb, Article
 * Expects page variables already set. Outputs <script type="application/ld+json"> blocks.
 */
global $site, $page_title, $page_description, $breadcrumb, $faqs, $schema_type, $schema_service, $schema_article;

$domain = rtrim($site['domain'], '/');
$logo_abs = $domain . '/assets/images/brand/logo.png';
$img_abs = $domain . '/' . ltrim($page_image ?? $site['og_image'], '/');
$page_url = !empty($page_canonical) ? $page_canonical : ($domain . ($_SERVER['REQUEST_URI'] ?? '/'));

$org = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $site['brand'],
    'legalName' => $site['legal_name'],
    'url' => $domain,
    'logo' => $logo_abs,
    'email' => $site['email'],
    'telephone' => $site['phone'],
    'sameAs' => array_values(array_filter($site['social'])),
    'founder' => [
        '@type' => 'Person',
        'name' => $site['guru_name'],
        'jobTitle' => $site['guru_title'],
    ],
];

$local = [
    '@context' => 'https://schema.org',
    '@type' => ['LocalBusiness', 'ProfessionalService'],
    'name' => $site['brand'] . ' — ' . $site['guru_short'],
    'image' => [$logo_abs, $domain . '/assets/images/hero/hero-poster.jpg'],
    'url' => $domain,
    'telephone' => $site['phone'],
    'email' => $site['email'],
    'priceRange' => '₹₹',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $site['street_address'] ?? $site['address'],
        'addressLocality' => $site['city'],
        'addressRegion' => $site['region'],
        'postalCode' => $site['postal_code'],
        'addressCountry' => $site['country'] ?? 'IN',
    ],
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => $site['geo']['lat'],
        'longitude' => $site['geo']['lng'],
    ],
    'areaServed' => array_map(fn($a) => ['@type' => 'City', 'name' => $a], $site['primary_locations']),
    'openingHoursSpecification' => [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
        'opens' => '09:00',
        'closes' => '21:00',
    ],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => $site['rating'],
        'reviewCount' => '2800',
    ],
];

$website = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => $site['brand'],
    'url' => $domain,
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => $domain . '/search.php?q={search_term_string}',
        'query-input' => 'required name=search_term_string',
    ],
];

echo '<script type="application/ld+json">' . json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
echo '<script type="application/ld+json">' . json_encode($local, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
echo '<script type="application/ld+json">' . json_encode($website, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";

if (!empty($breadcrumb) && is_array($breadcrumb)) {
    $bc_items = [];
    $pos = 1;
    foreach ($breadcrumb as $crumb) {
        $entry = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $crumb['label']];
        if (!empty($crumb['url'])) {
            $entry['item'] = $domain . '/' . ltrim($crumb['url'], '/');
        }
        $bc_items[] = $entry;
    }
    $bc = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $bc_items];
    echo '<script type="application/ld+json">' . json_encode($bc, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

if (!empty($faqs) && is_array($faqs)) {
    $faq_entities = [];
    foreach ($faqs as $f) {
        $faq_entities[] = [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ];
    }
    $faq_schema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faq_entities];
    echo '<script type="application/ld+json">' . json_encode($faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

if (!empty($schema_service) && is_array($schema_service)) {
    $svc_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $schema_service['name'],
        'description' => $schema_service['description'],
        'provider' => ['@type' => 'LocalBusiness', 'name' => $site['brand']],
        'areaServed' => $site['primary_locations'],
        'url' => $page_url,
    ];
    echo '<script type="application/ld+json">' . json_encode($svc_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

if (!empty($schema_article) && is_array($schema_article)) {
    $art = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $schema_article['headline'],
        'description' => $schema_article['description'] ?? $page_description,
        'author' => ['@type' => 'Person', 'name' => $site['guru_name']],
        'publisher' => ['@type' => 'Organization', 'name' => $site['brand'], 'logo' => ['@type' => 'ImageObject', 'url' => $logo_abs]],
        'image' => $img_abs,
        'mainEntityOfPage' => $page_url,
    ];
    echo '<script type="application/ld+json">' . json_encode($art, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}
?>
