# AstroYogiShreeRam — Frontend Website

Premium **frontend-only** PHP website for [AstroYogiShreeRam.com](https://www.astroyogishreeram.com).

## Stack

- Core PHP includes & components
- Custom CSS (maroon / gold luxury system)
- GSAP + ScrollTrigger
- Swiper.js
- Google Fonts: Cinzel, Cormorant Garamond, Poppins

## No backend

No database, login, booking engine, or payments. Forms validate in the browser and redirect to `thank-you.php` — ready to wire to APIs later.

## Local URL (MAMP)

`http://localhost:8888/yogi/` (port may vary)

## Structure

- `includes/` — header, footer, navbar, SEO, bottom nav
- `components/` — hero, cards, FAQ, CTA, gallery
- `config/` — site, services, zodiac, blogs data
- `templates/` — shared service / zodiac / blog / horoscope layouts
- `services/`, `kundli/`, `pooja/`, `horoscope/`, `blogs/` — pages

## Regenerate service/blog/zodiac wrappers

```bash
php tools/generate-pages.php
```

## Contact placeholders

Update phone, WhatsApp, email and address in `config/site.php` before launch.
