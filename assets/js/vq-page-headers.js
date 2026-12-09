/*
 * VisionQuest per-page Small headers (Pegasus "Additional header" > Header Content) — GSAP entrances.
 *
 * - Markup comes from each page's Header Content WYSIWYG (.vq-ph / .vq-ph--{page}).
 * - GSAP 3 + ScrollTrigger are enqueued by the child theme (functions.php).
 * - Hidden "from" states are set here, so the header stays fully visible if JS/GSAP fails.
 * - Everything runs inside gsap.matchMedia() for (prefers-reduced-motion: no-preference).
 */
(function () {
  'use strict';

  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') { return; }
  var gsap = window.gsap;
  var ScrollTrigger = window.ScrollTrigger;
  gsap.registerPlugin(ScrollTrigger);

  var root = document.querySelector('.vq-ph');
  if (!root) { return; }

  var $  = function (sel) { return root.querySelector(sel); };
  var $$ = function (sel) { return Array.prototype.slice.call(root.querySelectorAll(sel)); };
  var CLEAR = 'opacity,visibility,transform,clipPath';
  var page = (root.className.match(/vq-ph--([a-z-]+)/) || [])[1] || '';

  var mm = gsap.matchMedia();

  mm.add('(prefers-reduced-motion: no-preference)', function () {
    var restore = [];
    var isNarrow = window.matchMedia('(max-width: 767px)').matches;

    /* ---- title: split into words that slide up out of a mask ---- */
    function splitWords(el) {
      var original = el.innerHTML;
      var text = el.textContent.replace(/\s+/g, ' ').trim();
      el.textContent = '';
      el.classList.add('is-split');
      text.split(' ').forEach(function (w, i, all) {
        var line = document.createElement('span');
        line.className = 'vq-ph-wl';
        var word = document.createElement('span');
        word.className = 'vq-ph-w';
        word.textContent = w;
        line.appendChild(word);
        el.appendChild(line);
        if (i < all.length - 1) { el.appendChild(document.createTextNode(' ')); }
      });
      restore.push(function () { el.innerHTML = original; el.classList.remove('is-split'); });
      return Array.prototype.slice.call(el.querySelectorAll('.vq-ph-w'));
    }

    /* ---- typewriter for plain-text elements ---- */
    function typeText(el, perChar) {
      var full = el.textContent;
      var state = { n: 0 };
      el.textContent = '';
      restore.push(function () { el.textContent = full; });
      return gsap.to(state, {
        n: full.length,
        duration: Math.max(0.3, full.length * (perChar || 0.045)),
        ease: 'none',
        onUpdate: function () { el.textContent = full.slice(0, Math.round(state.n)); },
        onComplete: function () { el.textContent = full; }
      });
    }

    var tl = gsap.timeline({ defaults: { ease: 'power3.out' }, delay: 0.15 });

    var crumbs = $('.vq-ph-crumbs');
    if (crumbs) { tl.from(crumbs, { autoAlpha: 0, y: -10, duration: 0.5, clearProps: CLEAR }, 0); }

    var kicker = $('.vq-ph-kicker-text');
    if (kicker) {
      tl.from($('.vq-ph-kicker'), { autoAlpha: 0, duration: 0.2, clearProps: CLEAR }, 0.1);
      tl.add(typeText(kicker), 0.15);
    }

    var title = $('.vq-ph-title-text');
    if (title) {
      var words = splitWords(title);
      tl.from(words, { yPercent: 115, duration: 0.9, stagger: 0.09, ease: 'power4.out', clearProps: CLEAR }, 0.25);
    }

    var sub = $$('.vq-ph-sub, .vq-ph-ctas');
    if (sub.length) { tl.from(sub, { autoAlpha: 0, y: 18, duration: 0.7, stagger: 0.1, clearProps: CLEAR }, 0.55); }

    var hud = $$('.vq-ph-hud');
    if (hud.length) { tl.from(hud, { autoAlpha: 0, scale: 0.4, duration: 0.5, stagger: 0.08, clearProps: CLEAR }, 0.3); }

    /* ---- per-page motif entrances ---- */
    var M = 0.45; // motif start
    switch (page) {
      case 'services':
        tl.from($('.vq-ph-grid-floor'), { autoAlpha: 0, duration: 1.2, ease: 'power2.out', clearProps: 'opacity,visibility' }, 0);
        tl.from($('.vq-ph-grid-glow'), { scaleX: 0, duration: 1, ease: 'power2.inOut', clearProps: CLEAR }, 0.1);
        tl.from($$('.vq-ph-icon'), { autoAlpha: 0, y: 24, scale: 0.85, duration: 0.6, stagger: 0.1, ease: 'back.out(1.8)', clearProps: CLEAR }, 0.75);
        break;

      case 'design':
        tl.from($('.vq-ph-motif--bezier'), { autoAlpha: 0, duration: 0.4, clearProps: 'opacity,visibility' }, M);
        tl.from($$('.vq-ph-curve'), { clipPath: 'inset(0 100% 0 0)', duration: 0.8, stagger: 0.55, ease: 'power2.inOut', clearProps: CLEAR }, M + 0.1);
        tl.from($$('.vq-ph-node'), { scale: 0, duration: 0.35, stagger: 0.4, ease: 'back.out(3)', clearProps: CLEAR }, M + 0.1);
        tl.from($$('.vq-ph-handle'), { scale: 0, autoAlpha: 0, duration: 0.4, stagger: 0.1, ease: 'back.out(3)', clearProps: CLEAR }, M + 0.75);
        tl.from($('.vq-ph-pen'), { x: -340, y: 30, autoAlpha: 0, duration: 1.4, ease: 'power2.inOut', clearProps: CLEAR }, M + 0.05);
        break;

      case 'development':
        tl.from($('.vq-ph-term'), { autoAlpha: 0, y: 30, scale: 0.94, duration: 0.7, clearProps: CLEAR }, M);
        var cmd = $('.vq-ph-term-cmd');
        if (cmd) { tl.add(typeText(cmd, 0.05), M + 0.6); }
        tl.from($('.vq-ph-term-out'), { autoAlpha: 0, x: -10, duration: 0.4, clearProps: CLEAR }, '>+0.15');
        break;

      case 'portfolio':
        tl.from($$('.vq-ph-tile'), {
          autoAlpha: 0, y: 40, scale: 0.7, duration: 0.7, ease: 'back.out(1.6)',
          stagger: { each: 0.08, grid: [2, 3], from: 'start' }, clearProps: CLEAR
        }, M);
        break;

      case 'resume':
        tl.from($('.vq-ph-tl-line'), { scaleX: 0, duration: 1.1, ease: 'power2.inOut', clearProps: CLEAR }, M);
        tl.from($$('.vq-ph-tl-node'), { scale: 0, duration: 0.4, stagger: 0.25, ease: 'back.out(3)', clearProps: CLEAR }, M + 0.15);
        tl.from($$('.vq-ph-tl-label'), { autoAlpha: 0, y: 10, duration: 0.4, stagger: 0.25, clearProps: CLEAR }, M + 0.3);
        break;

      case 'get-started':
        tl.from($('.vq-ph-sun'), { yPercent: 70, autoAlpha: 0, duration: 1.4, ease: 'power2.out', clearProps: CLEAR }, M - 0.2);
        tl.from($('.vq-ph-sun-grid'), { autoAlpha: 0, duration: 0.8, clearProps: 'opacity,visibility' }, M - 0.2);
        break;

      case 'contact':
        tl.from($('.vq-ph-radar'), { scale: 0.6, autoAlpha: 0, duration: 0.8, ease: 'back.out(1.6)', clearProps: CLEAR }, M);
        tl.from($('.vq-ph-blip'), { scale: 0, duration: 0.4, ease: 'back.out(3)', clearProps: CLEAR }, M + 0.7);
        var rings = $$('.vq-ph-ring');
        if (rings.length) {
          var pulse = gsap.fromTo(rings, { scale: 0.15, opacity: 0.9 }, {
            scale: 1.35, opacity: 0, duration: 2.4, ease: 'power1.out',
            stagger: { each: 0.8, repeat: -1 }
          });
          restore.push(function () { pulse.kill(); gsap.set(rings, { clearProps: 'opacity,transform' }); });
        }
        var blip = gsap.to($('.vq-ph-blip'), { opacity: 0.25, duration: 0.8, repeat: -1, yoyo: true, ease: 'sine.inOut', delay: 1.5 });
        restore.push(function () { blip.kill(); });
        break;
    }

    /* ---- subtle scrubbed parallax as the header scrolls away ---- */
    var section = root.closest('#small-header') || root;
    var motif = $('.vq-ph-motif');
    var text = $('.vq-ph-text');
    if (!isNarrow && motif && page !== 'services') {
      gsap.to(motif, { yPercent: -18, ease: 'none',
        scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: 0.6 } });
    }
    if (text) {
      gsap.to(text, { y: isNarrow ? 30 : 60, autoAlpha: 0.35, ease: 'none',
        scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: 0.6 } });
    }

    return function () { restore.forEach(function (fn) { fn(); }); };
  });

  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
  if (document.fonts && document.fonts.ready) { document.fonts.ready.then(function () { ScrollTrigger.refresh(); }); }
})();
