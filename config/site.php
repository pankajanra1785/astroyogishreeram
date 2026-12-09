<?php
/**
 * AstroYogiShreeRam — Site Configuration
 * Local SEO focus: Greater Noida | Noida | Ghaziabad
 */

if (!defined('AYSR_ROOT')) {
    define('AYSR_ROOT', dirname(__DIR__));
}

$site = [
    'name'            => 'AstroYogiShreeRam',
    'legal_name'      => 'AstroYogiShreeRam — Jyotishacharya Shree Ram Sharma',
    'brand'           => 'AstroYogiShreeRam',
    'tagline'         => 'Ancient Wisdom • Divine Guidance • Positive Transformation',
    'domain'          => 'https://astroyogishreeram.com',
    'phone'           => '+91 92192 17717',
    'phone_raw'       => '919219217717',
    'whatsapp'        => '919219217717',
    'email'           => 'consult@astroyogishreeram.com',
    'address'         => '3-SF, Block - 47, Shree Ram Apartment, Sector-10, Vaidpura, Greater Noida',
    'address_full'    => '3-SF, Block - 47, Shree Ram Apartment, Sector-10, Vaidpura, Greater Noida, Uttar Pradesh, India',
    'street_address'  => '3-SF, Block - 47, Shree Ram Apartment, Sector-10, Vaidpura',
    'city'            => 'Greater Noida',
    'region'          => 'Uttar Pradesh',
    'postal_code'      => '201306',
    'country'         => 'IN',
    'geo'             => ['lat' => '28.4744', 'lng' => '77.5040'],
    'office_hours'    => 'Mon – Sun: 9:00 AM – 9:00 PM IST',
    'guru_name'       => 'Jyotishacharya Shree Ram Sharma',
    'guru_short'      => 'Shree Ram Sharma',
    'guru_title'      => 'Vedic Astrologer, Numerologist & Vastu Consultant',
    'experience'      => '15+',
    'clients'         => '25,000+',
    'consultations'   => '50,000+',
    'rating'          => '4.9',
    'reviews'         => '2,800+',
    // Master brand mark: logo-ram.png (user-provided). Do not swap with AI variants.
    'logo'            => 'assets/images/brand/logo.png',
    'logo_2x'         => 'assets/images/brand/logo@2x.png',
    'logo_sm'         => 'assets/images/brand/logo-sm.png',
    'og_image'        => 'assets/images/hero/hero-poster.jpg',
    'favicon'         => 'assets/images/brand/favicon.png',
    'primary_locations' => ['Greater Noida', 'Noida', 'Ghaziabad'],
    'service_areas'   => [
        'Greater Noida', 'Noida', 'Ghaziabad', 'Noida Extension', 'Pari Chowk',
        'Knowledge Park', 'Alpha', 'Beta', 'Gamma', 'Delta',
        'Sector 18', 'Sector 62', 'Sector 63', 'Sector 137',
        'Crossings Republik', 'Indirapuram', 'Vaishali', 'Vasundhara',
        'Raj Nagar Extension', 'Wave City', 'Dadri',
    ],
    'social' => [
        'facebook'  => 'https://www.facebook.com/',
        'instagram' => 'https://www.instagram.com/',
        'youtube'   => 'https://www.youtube.com/',
        'twitter'   => 'https://twitter.com/',
    ],
];

/**
 * Web path to project root from domain (e.g. "/" or "/yogi/").
 * Prefer this over relative ../ so assets never break in nested pages.
 */
function aysr_web_root(): string
{
    static $web = null;
    if ($web !== null) {
        return $web;
    }

    $docRoot = str_replace('\\', '/', rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/'));
    $appRoot = str_replace('\\', '/', rtrim(AYSR_ROOT, '/'));

    if ($docRoot !== '' && str_starts_with(strtolower($appRoot), strtolower($docRoot))) {
        $rel = trim(substr($appRoot, strlen($docRoot)), '/');
        $web = $rel === '' ? '/' : '/' . $rel . '/';
        return $web;
    }

    // Fallback: depth from script location (local / odd hosts)
    $scriptFile = strtolower(str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? __FILE__));
    $root = strtolower($appRoot);
    $scriptDir = rtrim(dirname($scriptFile), '/');
    $relative = '';
    if (str_starts_with($scriptDir, $root)) {
        $relative = trim(substr($scriptDir, strlen($root)), '/');
    }
    $depth = $relative === '' ? 0 : substr_count($relative, '/') + 1;
    $web = $depth > 0 ? str_repeat('../', $depth) : './';
    return $web;
}

/** @deprecated use aysr_web_root() — kept for compatibility */
function aysr_base_path(): string
{
    return aysr_web_root();
}

function aysr_url(string $path = ''): string
{
    $base = aysr_web_root();
    $path = ltrim(str_replace('\\', '/', $path), '/');
    if ($path === '') {
        return $base;
    }
    // Absolute web root style: /yogi/assets/... or /assets/...
    if (str_starts_with($base, '/')) {
        return $base . $path;
    }
    return $base . $path;
}

function aysr_asset(string $path): string
{
    return aysr_url(ltrim(str_replace('\\', '/', $path), '/'));
}

function aysr_active(string $needle): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if ($needle === 'home' && (basename($script) === 'index.php' || preg_match('#/(yogi)?/?$#', $uri))) {
        return 'is-active';
    }
    return (stripos($uri, $needle) !== false || stripos($script, $needle) !== false) ? 'is-active' : '';
}

/** Absolute canonical URL helper */
function aysr_canonical(string $path = ''): string
{
    global $site;
    $path = ltrim($path, '/');
    return rtrim($site['domain'], '/') . '/' . $path;
}
