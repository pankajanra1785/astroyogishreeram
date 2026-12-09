<?php
/**
 * Bootstrap — load all configs once
 */
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/../config/services.php';
require_once __DIR__ . '/../config/zodiac.php';
require_once __DIR__ . '/../config/blogs.php';
require_once __DIR__ . '/../config/locations.php';
require_once __DIR__ . '/../config/seo-helpers.php';

/** Default page meta (override per page before including header) */
if (!isset($page_title)) $page_title = 'Best Astrologer in Greater Noida, Noida & Ghaziabad | ' . $site['brand'];
if (!isset($page_description)) $page_description = 'Consult Jyotishacharya Shree Ram Sharma for Vedic astrology, Janam Kundli, marriage matching, career astrology, Vastu and pooja in Greater Noida, Noida and Ghaziabad. Online & offline consultation.';
if (!isset($page_keywords)) $page_keywords = 'Best Astrologer in Greater Noida, Best Astrologer in Noida, Best Astrologer in Ghaziabad, Vedic Astrologer Greater Noida, Online Astrology Consultation, Janam Kundli Expert';
if (!isset($page_canonical)) $page_canonical = '';
if (!isset($page_image)) $page_image = $site['og_image'];
if (!isset($body_class)) $body_class = '';
if (!isset($breadcrumb)) $breadcrumb = [];
if (!isset($faqs)) $faqs = [];
if (!isset($schema_service)) $schema_service = null;
if (!isset($schema_article)) $schema_article = null;
