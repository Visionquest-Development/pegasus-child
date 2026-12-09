
	// responsive-tables.js
	jQuery(document).ready(function($) {
		var switched = false;
		var updateTables = function() {
			if (($(window).width() < 767) && !switched ){
			  switched = true;
			  $("table.responsive").each(function(i, element) {
				splitTable($(element));
			  });
			  return true;
			}
			else if (switched && ($(window).width() > 767)) {
			  switched = false;
			  $("table.responsive").each(function(i, element) {
				unsplitTable($(element));
			  });
			}
		};

		$(window).load(updateTables);
		$(window).on("redraw",function(){switched=false;updateTables();}); // An event to listen for
		$(window).on("resize", updateTables);


		function splitTable(original) {
			original.wrap("<div class='table-wrapper' />");

			var copy = original.clone();
			copy.find("td:not(:first-child), th:not(:first-child)").css("display", "none");
			copy.removeClass("responsive");

			original.closest(".table-wrapper").append(copy);
			copy.wrap("<div class='pinned' />");
			original.wrap("<div class='scrollable' />");

			setCellHeights(original, copy);
		}

		function unsplitTable(original) {
			original.closest(".table-wrapper").find(".pinned").remove();
			original.unwrap();
			original.unwrap();
		}

		function setCellHeights(original, copy) {
			var tr = original.find('tr'),
				tr_copy = copy.find('tr'),
				heights = [];

			tr.each(function (index) {
			  var self = $(this),
				  tx = self.find('th, td');

			  tx.each(function () {
				var height = $(this).outerHeight(true);
				heights[index] = heights[index] || 0;
				if (height > heights[index]) heights[index] = height;
			  });

			});

			tr_copy.each(function (index) {
			  $(this).height(heights[index]);
			});
		}
	});

	jQuery(window).on('load resize', function ($) {
		if (jQuery(this).width() < 767) {
			jQuery('table tfoot').hide();
		} else {
			jQuery('table tfoot').show();
		}
	});

	

	jQuery(document).ready(function($) {

		/* THE FLOATING BUTTON ON ABOUT US PAGE */

		$("#expand-button").on("click", function(event){
			//first open the container with the social stuff
			$("#expand-past-container").slideToggle();
			// Then add a class to the button to give it a hover
			$("#expand-button").toggleClass("current-menu-item");
			event.preventDefault();
		});
		
		/* MS CLOSE BUTTON - JS LIB AND RESUME PAGE */
		
		$('.page-template-tpl_js .legend .ms-close-btn').on( 'click', function(){
			$(this).toggleClass( 'closed' );
			$('.page-template-tpl_js .legend ul').fadeToggle(700);
		});
		
		
		
		  $('.carousel-orbit .slick-carousel').slick({
			centerMode: true,
			centerPadding: '0px',
			slidesToShow: 5,
			infinite: true,
			autoplay: true,
			autoplaySpeed: 3000,
			speed: 800,
			arrows: false,
			dots: false,
			pauseOnHover: false,
			variableWidth: false, // for cards to align well
			responsive: [
			  {
				breakpoint: 768,
				settings: {
				  slidesToShow: 3
				}
			  },
			  {
				breakpoint: 480,
				settings: {
				  slidesToShow: 1
				}
			  }
			]
		  });

		  // OPTIONAL: Click a card to bring it forward
		  $('.planet-card').on('click', function() {
			const index = $(this).parent().data('slick-index');
			$('.slick-carousel').slick('slickGoTo', index);
		  });
		
		
		
		// executes when complete page is fully loaded, including all frames, objects and images
		//alert("window is loaded");
		//let VQDEVselector = jQuery('.page-template-tpl_resume #large-header .pegasus-header-content');
		//var headerContent = VQDEVselector.html();
		
		//jQuery('.page-template-tpl_resume #large-header canvas').remove();
		//jQuery('#large-header').append('<video autoplay loop muted id="bgvid"><source src="https://www.youtube.com/embed/4aTS5iATUQc?rel=0&controls=0&autoplay=1&mute=1&start=60');
		
		/*let largeHeader = jQuery('.page-template-tpl_resume #page-wrap').prepend(
			'<div class="vqdev-background-container"><div class="w-embed-youtubevideo youtube fullheightwidth ">' + 
			'<video autoplay muted loop preload="auto">' +
				'<source src="https://visionquestdevelopment.com/storage/vqdev_background.mp4" type="video/mp4">' + 
				'Your browser does not support the video tag.' +
			'</video>' +  
			//'<iframe ' +
			//'src="https://www.youtube.com/embed/4aTS5iATUQc?rel=0&amp;controls=0&amp;autoplay=1&amp;mute=1&amp;start=60" ' +
			////'src="https://qbiqcamp.com/wp-content/uploads/2024/11/QBIQ-WEB-BANNER-VIDEO.mp4" ' +
			////'src="https://www.youtube.com/embed/2s4qYVu9itY?rel=0&amp;controls=0&amp;autoplay=1&amp;mute=1&amp;start=60" ' +
			//'frameborder="0" style="position:absolute;left:0;top:0;width:100%;height:100%;pointer-events:none"' +
			//' allow="autoplay; encrypted-media" allowfullscreen="" title="Front Page"></iframe>' + 
			'</div></div>');*/
		//largeHeader.append('<div class="pegasus-header-content d-block" data-wow-delay="2s">' + headerContent + '</div>');
		
		
		
		
		var dark_switch = ".page-template-tpl_resume .switch.dark-theme";
		var dark_theme_button = "#toggle-dark-theme";
		
		
		
		
		function toggleButtonClasses( element ) {
			$( element ).toggleClass('btn-default').toggleClass('btn-primary');
			//console.log( "jim" );
		}
		
		function getThemeValue( ) {
			//console.log( 'current theme color: ', $( dark_switch ).data('theme') );
			let outputValue = $( dark_switch ).attr('data-theme');
			return outputValue;
		}
		
		function changeThemeColor() {
			var currentTheme = getThemeValue();
			var newTheme = currentTheme === 'light' ? 'dark' : 'light';
			$(dark_switch).attr('data-theme', newTheme);
			/* if (  'light' === getThemeValue() ) {
				$(dark_switch).attr('data-theme', 'dark');
			}
			if ( 'dark' === getThemeValue() ) {
				$(dark_switch).attr('data-theme', 'light');
			} */
			//console.log( 'data attr changed to: ', getThemeValue() );
		}

		function toggleVideoBackground() {
			var container = $('.page-template-tpl_resume #page-wrap');
			var body = $( 'body' );
			var header = $('.page-template-tpl_resume .page-header');
			var resume = $('#resume-container');
			var theme = getThemeValue();
			
			if ('dark' === theme) {
				if (container.find('.vqdev-background-container').length === 0) {
					container.prepend(
						'<div class="vqdev-background-container"><div class="w-embed-youtubevideo youtube fullheightwidth">' +
						'<video autoplay muted loop preload="auto">' +
						'<source src="https://visionquestdevelopment.com/storage/vqdev_background.mp4" type="video/mp4">' +
						'Your browser does not support the video tag.' +
						'</video></div></div>'
					);
					body.addClass('black');
					header.addClass('white');
					resume.addClass('reverse');
				}
			} else {
				container.find('.vqdev-background-container').remove();
				body.removeClass('black');
				header.removeClass('white');
				resume.removeClass('reverse');
			}
		}
		
		//dark theme button
		$(dark_theme_button).on('click', function() {
			
			//toggleButtonClasses( this );
			//$(this).toggleClass('btn-default').toggleClass('btn-primary');
			
			//changeThemeColor();		
			
			//toggleVideoBackground();
			
			$(dark_switch).trigger('click');
		});
		
		//dark theme switch
		$(dark_switch).on('change', function() {
			//var currentTheme = getThemeValue();
			
			changeThemeColor();
			
			toggleButtonClasses( dark_theme_button );
			
			toggleVideoBackground();
			
			//$(dark_theme_button).trigger('click');
		});
		
		
		
		
		
		/* MATCHHEIGHT */

		$('.page-template-tpl_portfolio .mix-container .mix .card').matchHeight();
		
		$('.page-template-tpl_get_started .get-started-pricing .card h3').matchHeight();
		$('.page-template-tpl_get_started .get-started-pricing .card p').matchHeight();
		$('.page-template-tpl_get_started .get-started-pricing .card img').matchHeight();
		$('.page-template-tpl_get_started .get-started-pricing .card').matchHeight();
		
		
		/* HOME PAGE */
		$('.home #design .card h3').matchHeight();
		$('.home #design .card h4').matchHeight();
		$('.home #design .card').matchHeight();
		
		
		$('.home #development .card').matchHeight();
		
		
		
		
		



		
		
		
		//$('.page-template-tpl_portfolio .mix-container .mix .card .card-info').matchHeight();
		//$('#portfolio-list .portfolio-item').matchHeight();
		//$('.sow-slider-base .sow-slider-images li').matchHeight();
		
		/* */ 
		//var vqdev_grid = document.querySelector('.page-template-tpl_get_started .grid');
		//var pckry = new Packery( vqdev_grid, {
			//itemSelector: '.grid-item',
			//gutter: 10
		//});
		
		//var elem = document.querySelector('.page-template-tpl_get_started .grid');
		//var msnry = new Masonry(elem, {
		  //itemSelector: '.grid-item',
		  //columnWidth: '.grid-item', // This ensures all columns have the same width
		  //percentPosition: true,
		  //gutter: 30
		//});
		

		console.log( '██    ██ ██ ███████ ██  ██████  ███    ██  ██████  ██    ██ ███████  ███████ ████████' );
		console.log( '██    ██ ██ ██      ██ ██    ██ ████   ██ ██    ██ ██    ██ ██       ██         ██   ' );
		console.log( '██    ██ ██ ███████ ██ ██    ██ ██ ██  ██ ██    ██ ██    ██ █████    ███████    ██   ' );
		console.log( '██  ██  ██      ██ ██ ██    ██ ██  ██ ██ ██  █ ██ ██    ██ ██            ██    ██   ' );
		console.log( '████   ██ ███████ ██  ██████  ██   ████  ██████   ██████  ███████  ███████    ██   ' );
		
		
	}); //end document ready function



/* ==========================================================================
   VisionQuest homepage GSAP ScrollTrigger effects
   Moved from assets/js/vq-home-gsap.js. Runs only on the homepage (#vq-home).
   ========================================================================== */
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

  /* Wait for DOM ready in case this file is ever printed before the markup it animates. */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
    return;
  }
  init();

  function init() {
    /* No-op when GSAP / ScrollTrigger are not loaded. */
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
  }
})();


/* ==========================================================================
   VisionQuest per-page Small header GSAP entrances (.vq-ph)
   Moved from assets/js/vq-page-headers.js. Runs only on pages with a .vq-ph header.
   ========================================================================== */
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

  /* Wait for DOM ready in case this file is ever printed before the markup it animates. */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
    return;
  }
  init();

  function init() {
    /* No-op when GSAP / ScrollTrigger are not loaded. */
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
  }
})();
