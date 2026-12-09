/**
 * AstroYogiShreeRam — Main JavaScript
 * GSAP animations, Swiper, forms, UI interactions
 */

(function () {
  'use strict';

  /* ---------- Hero video ready ---------- */
  const hero = document.querySelector('.hero');
  const heroVideo = document.querySelector('.hero-video');
  if (hero && heroVideo) {
    const markReady = function () {
      hero.classList.add('is-video-ready');
    };
    const keepFallback = function () {
      hero.classList.remove('is-video-ready');
      heroVideo.style.display = 'none';
    };

    if (heroVideo.readyState >= 2) markReady();
    heroVideo.addEventListener('loadeddata', markReady);
    heroVideo.addEventListener('playing', markReady);
    heroVideo.addEventListener('error', keepFallback);

    const tryPlay = heroVideo.play();
    if (tryPlay && typeof tryPlay.then === 'function') {
      tryPlay.then(markReady).catch(keepFallback);
    }
  }

  /* ---------- Preloader ---------- */
  window.addEventListener('load', function () {
    const pre = document.getElementById('preloader');
    if (pre) {
      setTimeout(function () {
        pre.classList.add('is-done');
      }, 600);
    }
  });

  /* ---------- Sticky header ---------- */
  const header = document.querySelector('.site-header');
  function onScroll() {
    if (!header) return;
    // Homepage transparent hero: toggle glass on scroll
    // Inner pages: keep solid header always (do not strip is-scrolled)
    if (!header.classList.contains('is-transparent')) return;
    if (window.scrollY > 40) header.classList.add('is-scrolled');
    else header.classList.remove('is-scrolled');
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Mobile drawer ---------- */
  const toggle = document.querySelector('.menu-toggle');
  const drawer = document.querySelector('.mobile-drawer');
  const drawerClose = document.querySelectorAll('[data-close-drawer]');

  if (toggle && drawer) {
    toggle.addEventListener('click', function () {
      drawer.classList.toggle('is-open');
      document.body.style.overflow = drawer.classList.contains('is-open') ? 'hidden' : '';
    });
    drawerClose.forEach(function (el) {
      el.addEventListener('click', function () {
        drawer.classList.remove('is-open');
        document.body.style.overflow = '';
      });
    });
  }

  /* ---------- FAQ accordion ---------- */
  document.querySelectorAll('.faq-question').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const item = btn.closest('.faq-item');
      const parent = item.parentElement;
      parent.querySelectorAll('.faq-item').forEach(function (sib) {
        if (sib !== item) sib.classList.remove('is-open');
      });
      item.classList.toggle('is-open');
    });
  });

  /* ---------- Tabs ---------- */
  document.querySelectorAll('[data-tabs]').forEach(function (wrap) {
    const btns = wrap.querySelectorAll('.tab-btn');
    const panels = wrap.querySelectorAll('.tab-panel');
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        const id = btn.getAttribute('data-tab');
        btns.forEach(function (b) { b.classList.remove('is-active'); });
        panels.forEach(function (p) { p.classList.remove('is-active'); });
        btn.classList.add('is-active');
        const panel = wrap.querySelector('[data-panel="' + id + '"]');
        if (panel) panel.classList.add('is-active');
      });
    });
  });

  /* ---------- Mouse glow ---------- */
  const glow = document.querySelector('.mouse-glow');
  if (glow && window.matchMedia('(pointer:fine)').matches) {
    window.addEventListener('mousemove', function (e) {
      glow.style.left = e.clientX + 'px';
      glow.style.top = e.clientY + 'px';
    }, { passive: true });
  }

  /* ---------- Scroll reveal (fallback if no GSAP) ---------- */
  function revealInit() {
    const els = document.querySelectorAll('.reveal');
    if (!els.length) return;
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      els.forEach(function (el) { io.observe(el); });
    } else {
      els.forEach(function (el) { el.classList.add('is-visible'); });
    }
  }
  revealInit();

  /* ---------- GSAP animations ---------- */
  if (typeof gsap !== 'undefined') {
    if (typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
    }

    gsap.utils.toArray('.hero-content > *').forEach(function (el, i) {
      gsap.from(el, {
        y: 40,
        opacity: 0,
        duration: 0.9,
        delay: 0.15 * i,
        ease: 'power3.out',
      });
    });

    document.querySelectorAll('.planet').forEach(function (p, i) {
      gsap.to(p, {
        y: '+=18',
        x: i % 2 === 0 ? '+=10' : '-=10',
        duration: 4 + i,
        repeat: -1,
        yoyo: true,
        ease: 'sine.inOut',
      });
    });

    if (typeof ScrollTrigger !== 'undefined') {
      gsap.utils.toArray('.stat-box .num[data-count]').forEach(function (num) {
        const target = parseFloat(num.getAttribute('data-count') || '0');
        if (!target && target !== 0) return;
        const suffix = num.getAttribute('data-suffix') || '';
        const obj = { val: 0 };
        ScrollTrigger.create({
          trigger: num,
          start: 'top 85%',
          once: true,
          onEnter: function () {
            gsap.to(obj, {
              val: target,
              duration: 1.8,
              ease: 'power2.out',
              onUpdate: function () {
                num.textContent = (target % 1 === 0 ? Math.round(obj.val) : obj.val.toFixed(1)) + suffix;
              },
            });
          },
        });
      });
    }
  }

  /* ---------- Swiper ---------- */
  if (typeof Swiper !== 'undefined') {
    document.querySelectorAll('.testimonials-swiper').forEach(function (el) {
      new Swiper(el, {
        slidesPerView: 1,
        spaceBetween: 24,
        loop: true,
        autoplay: { delay: 4500, disableOnInteraction: false },
        pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
        breakpoints: {
          700: { slidesPerView: 2 },
          1024: { slidesPerView: 3 },
        },
      });
    });

    document.querySelectorAll('.services-swiper').forEach(function (el) {
      new Swiper(el, {
        slidesPerView: 1.15,
        spaceBetween: 16,
        loop: true,
        autoplay: { delay: 3500, disableOnInteraction: false },
        pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
        breakpoints: {
          640: { slidesPerView: 2 },
          960: { slidesPerView: 3 },
          1200: { slidesPerView: 4 },
        },
      });
    });

    document.querySelectorAll('.gallery-swiper').forEach(function (el) {
      new Swiper(el, {
        slidesPerView: 1.2,
        spaceBetween: 14,
        loop: true,
        autoplay: { delay: 3000 },
        breakpoints: {
          640: { slidesPerView: 2 },
          960: { slidesPerView: 3 },
        },
      });
    });
  }

  /* ---------- Form validation (static) ---------- */
  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      let valid = true;
      form.querySelectorAll('[required]').forEach(function (field) {
        const empty = !field.value.trim();
        const emailBad = field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value);
        const phoneBad = field.type === 'tel' && field.value && !/^[\d\s+\-]{8,15}$/.test(field.value.replace(/\s/g, ''));
        if (empty || emailBad || phoneBad) {
          field.classList.add('is-invalid');
          valid = false;
        } else {
          field.classList.remove('is-invalid');
        }
      });
      if (valid) {
        const redirect = form.getAttribute('data-success') || 'thank-you.php';
        window.location.href = redirect;
      }
    });

    form.querySelectorAll('input, textarea, select').forEach(function (field) {
      field.addEventListener('input', function () {
        field.classList.remove('is-invalid');
      });
    });
  });

  /* ---------- Smooth anchor ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      const id = a.getAttribute('href');
      if (id.length > 1) {
        const target = document.querySelector(id);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  });

  /* ---------- Chakra section EN / HI language toggle ---------- */
  (function initChakraLang() {
    const section = document.getElementById('chakra-meditation');
    if (!section) return;

    const buttons = section.querySelectorAll('[data-set-lang]');
    const storageKey = 'aysr_chakra_lang';

    function applyLang(lang) {
      if (lang !== 'en' && lang !== 'hi') lang = 'en';
      section.setAttribute('data-lang', lang);
      section.querySelectorAll('[data-en][data-hi]').forEach(function (el) {
        const text = el.getAttribute('data-' + lang);
        if (text != null) el.textContent = text;
      });
      buttons.forEach(function (btn) {
        const active = btn.getAttribute('data-set-lang') === lang;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      try {
        localStorage.setItem(storageKey, lang);
      } catch (e) { /* ignore */ }
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        applyLang(btn.getAttribute('data-set-lang'));
      });
    });

    section.querySelectorAll('[data-lang-trigger]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        const next = section.getAttribute('data-lang') === 'hi' ? 'en' : 'hi';
        applyLang(next);
        const toggle = document.getElementById('chakra-lang-toggle');
        if (toggle) toggle.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    });

    let saved = 'en';
    try {
      saved = localStorage.getItem(storageKey) || 'en';
    } catch (e) { /* ignore */ }
    applyLang(saved);
  })();
})();
