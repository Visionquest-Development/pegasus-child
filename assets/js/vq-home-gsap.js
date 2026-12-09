/*
 * VisionQuest homepage — GSAP ScrollTrigger effects (replaces WOW.js on tpl_twentysix_home.php).
 *
 * - GSAP 3 + ScrollTrigger are enqueued by the child theme (functions.php).
 * - All hidden "from" states are applied from JS (gsap.from / gsap.set), so content is
 *   visible if this script or GSAP fails to load.
 * - Everything lives inside gsap.matchMedia() for (prefers-reduced-motion: no-preference);
 *   with reduced motion nothing is animated or hidden.
 * - Only transforms / opacity / clip-path are animated.
 */
(function () {
  'use strict';

  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') { return; }
  var gsap = window.gsap;
  var ScrollTrigger = window.ScrollTrigger;
  gsap.registerPlugin(ScrollTrigger);
  ScrollTrigger.config({ ignoreMobileResize: true });

  var root = document.getElementById('vq-home');
  if (!root) { return; }

  var $  = function (sel, ctx) { return (ctx || root).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || root).querySelectorAll(sel)); };

  var mm = gsap.matchMedia();

  mm.add('(prefers-reduced-motion: no-preference)', function () {
    var restore = [];                 // DOM clean-ups for when the query stops matching
    var isNarrow = window.matchMedia('(max-width: 767px)').matches;
    var CLEAR = 'opacity,visibility,transform,clipPath,transition';

    /* ---- helpers ------------------------------------------------------ */
    function splitWords(el) {
      var original = el.innerHTML;
      var text = el.textContent.replace(/\s+/g, ' ').trim();
      el.setAttribute('aria-label', text);
      el.textContent = '';
      var words = text.split(' ');
      words.forEach(function (w, i) {
        var line = document.createElement('span');
        line.className = 'vq-split-line';
        line.setAttribute('aria-hidden', 'true');
        var word = document.createElement('span');
        word.className = 'vq-split-word';
        word.textContent = w;
        line.appendChild(word);
        el.appendChild(line);
        if (i < words.length - 1) { el.appendChild(document.createTextNode(' ')); }
      });
      restore.push(function () { el.innerHTML = original; el.removeAttribute('aria-label'); });
      return $$('.vq-split-word', el);
    }

    // Cards: hidden state from JS, then batched stagger-in as they enter the viewport.
    function batchCards(selector, opts) {
      var items = $$(selector);
      if (!items.length) { return; }
      opts = opts || {};
      gsap.set(items, { autoAlpha: 0, y: opts.y || 60, scale: opts.scale || 0.94, transition: 'none' });
      ScrollTrigger.batch(items, {
        start: 'top 88%',
        once: true,
        onEnter: function (batch) {
          gsap.to(batch, {
            autoAlpha: 1, y: 0, scale: 1,
            duration: 0.85, ease: 'power3.out',
            stagger: { each: opts.stagger || 0.1, from: 'start' },
            overwrite: true,
            clearProps: CLEAR
          });
        }
      });
    }

    // Single elements: fade + slide in from a direction.
    function slideIn(el, dir) {
      var from = { autoAlpha: 0, duration: 0.95, ease: 'power3.out', clearProps: CLEAR,
        scrollTrigger: { trigger: el, start: 'top 88%', once: true } };
      if (dir === 'left'  && !isNarrow) { from.x = -70; }
      else if (dir === 'right' && !isNarrow) { from.x = 70; }
      else { from.y = 50; }
      gsap.from(el, from);
    }

    /* ---- hero: light scrubbed parallax as you scroll out ---------------- */
    var hero = $('.vq-hero');
    if (hero) {
      var heroTl = gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.6 }
      });
      var sunParts = $$('.vq-sun-orb, .vq-sun-glow', hero);
      if (sunParts.length) { heroTl.to(sunParts, { y: isNarrow ? 150 : 230 }, 0); }   // sun sinks behind the grid
      var mtn = $('.vq-mtn-far', hero);
      if (mtn) { heroTl.to(mtn, { y: 26 }, 0); }
      var stars = $('.vq-starfield', hero);
      if (stars) { heroTl.to(stars, { y: 70 }, 0); }
      var inner = $('.vq-hero-inner', hero);
      if (inner) { heroTl.to(inner, { y: -70, autoAlpha: 0.15 }, 0); }
    }

    /* ---- section headings: word-by-word slide-up + kicker / sub ---------- */
    $$('.vq-section-head').forEach(function (head) {
      var kicker = $('.vq-kicker', head);
      var h2 = $('.vq-h2', head);
      var sub = $('.vq-sub', head);
      var tl = gsap.timeline({
        defaults: { ease: 'power3.out' },
        scrollTrigger: { trigger: head, start: 'top 82%', once: true }
      });
      if (kicker) { tl.from(kicker, { autoAlpha: 0, x: -24, duration: 0.6, clearProps: CLEAR }, 0); }
      if (h2) {
        var words = splitWords(h2);
        tl.from(words, { yPercent: 115, duration: 0.9, ease: 'power4.out', stagger: 0.07, clearProps: 'transform' }, 0.1);
      }
      if (sub) { tl.from(sub, { autoAlpha: 0, y: 22, duration: 0.8, clearProps: CLEAR }, 0.45); }
    });

    // Big headings with gradient spans: whole-block clip + lift (keeps background-clip text intact).
    $$('.vq-ai-title, .vq-cta-title').forEach(function (title) {
      gsap.from(title, {
        clipPath: 'inset(0 0 100% 0)', y: 40, autoAlpha: 0,
        duration: 1.1, ease: 'power3.out', clearProps: CLEAR,
        scrollTrigger: { trigger: title, start: 'top 85%', once: true }
      });
    });

    /* ---- generic slide-ins (CTA rows, AI copy / panel, Pegasus, final CTA) --- */
    $$('[data-gs]').forEach(function (el) {
      slideIn(el, el.getAttribute('data-gs'));
    });

    /* ---- cards / grids --------------------------------------------------- */
    batchCards('.vq-svc, .vq-svc-cta', { y: 70, scale: 0.92, stagger: 0.09 });
    batchCards('.vq-ai-pillar', { y: 40, scale: 0.96, stagger: 0.12 });
    batchCards('.vq-process-step', { y: 60, scale: 0.95, stagger: 0.14 });
    batchCards('.vq-work-card', { y: 80, scale: 0.94, stagger: 0.1 });
    batchCards('.vq-start-step', { y: 40, scale: 0.95, stagger: 0.12 });

    // Process: progress bars fill left → right as the grid comes into view.
    var fills = $$('.vq-process-fill');
    if (fills.length) {
      gsap.from(fills, {
        scaleX: 0, transformOrigin: 'left center', duration: 1.3, ease: 'power3.out',
        stagger: 0.18, clearProps: 'transform',
        scrollTrigger: { trigger: '.vq-process-grid', start: 'top 75%', once: true }
      });
    }

    // Work: thumbnails wipe open as their card lands.
    var thumbs = $$('.vq-work-img');
    thumbs.forEach(function (t) {
      gsap.from(t, {
        clipPath: 'inset(0 0 100% 0)', duration: 1, ease: 'power3.out', clearProps: 'clipPath',
        scrollTrigger: { trigger: t, start: 'top 90%', once: true }
      });
    });

    /* ---- images: subtle scrubbed parallax -------------------------------- */
    var peg = $('.vq-pegasus-img');
    if (peg) {
      gsap.fromTo(peg, { yPercent: -7 }, {
        yPercent: 7, ease: 'none',
        scrollTrigger: { trigger: '#pegasus', start: 'top bottom', end: 'bottom top', scrub: true }
      });
    }

    return function () { restore.forEach(function (fn) { fn(); }); };
  });

  /* Recalculate once everything that can shift layout has loaded. */
  var refresh = function () { ScrollTrigger.refresh(); };
  if (document.readyState === 'complete') { refresh(); } else { window.addEventListener('load', refresh); }
  if (document.fonts && document.fonts.ready) { document.fonts.ready.then(refresh); }
  $$('img').forEach(function (img) { if (!img.complete) { img.addEventListener('load', refresh, { once: true }); } });
})();
