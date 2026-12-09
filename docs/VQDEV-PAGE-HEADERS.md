# VisionQuest per-page Small headers

Each page below uses the Pegasus parent theme's built-in **Additional Header Options** metabox (page edit screen) set to **Small Header**. The visible content is the page's **Header Content wysiwyg** field. Styling is in `style.css` (block `PAGE HEADERS`, classes `.vq-ph`, `.vq-ph--{page}`); GSAP entrances are in the child theme's `js/pegasus_custom.js` (the "VisionQuest per-page Small header GSAP entrances" block), which `functions.php` enqueues site-wide as `visionquest_custom_js` with `gsap-js` and `gsap-scrolltrigger` as dependencies. That block no-ops on pages without a `.vq-ph` header.

## How it hooks in

- `vq_page_has_ph()` is true when the page's `pegasus_page_header_select` is `sml-header` **and** its Header Content contains `vq-ph`.
- Then `body.vq-ph-active` is added. That class resets the parent theme's Small-header padding and absolute centering, hides the overlay, and hides the template's old generic `.vq-page-hero` block (Design, Development, Portfolio, Get Started, Contact templates).
- The JS is only enqueued on those pages. It reuses GSAP 3.11.2 and ScrollTrigger (`gsap-js`, `gsap-scrolltrigger`), respects `prefers-reduced-motion`, and sets every hidden state from JS. If JS fails, the header stays fully visible.

## Meta keys (same for every page)

| Meta key | Value | Metabox label |
|---|---|---|
| `pegasus_page_header_select` | `sml-header` | Additional Header → Small Header - With Parallax |
| `pegasus_add_header_disable_parralax_chk` | `on` | Disable Parallax (the jQuery background-image parallax; the header has no image, and GSAP does a scrubbed parallax instead) |
| `pegasus_add_header_disable_overlay_chk` | `on` | Disable Overlay |
| `pegasus_page_header_wysiwyg` | HTML below | Header Content wysiwyg |

To undo a page, set `pegasus_page_header_select` back to `no-header`. The old template hero comes back automatically.

**Editing note:** edit the Header Content in the editor's **Text** (HTML) tab. The decorative motif `<span>`s hold placeholder glyphs so the Visual (TinyMCE) tab keeps them. Even so, switching to Visual and saving can rewrite the markup. Don't add `style=""` attributes; all styling lives in `style.css`.

Restore WP-CLI example (run from `~/Projects/vagrant-local`):

```bash
vagrant ssh -c "cd /srv/www/visionquest/public_html && wp post meta update 3091 pegasus_page_header_wysiwyg \"\$(cat /path/to/services.html)\""
```

## Pages

| Page | ID | URL | Modifier | Accent | Motif | Kicker |
|---|---|---|---|---|---|---|
| Services | 3091 | `/services/` | `.vq-ph--services` | brand gradient / green | synthwave grid floor + icon row | SERVICES |
| Design | 2517 | `/design/` | `.vq-ph--design` | purple (violet #7B3FE4, lavender) | pen / bezier wireframe | SERVICES / DESIGN |
| Development | 69 | `/web-development/` | `.vq-ph--development` | green / lime | terminal with typing line | SERVICES / DEVELOPMENT |
| Portfolio | 131 | `/portfolio/` | `.vq-ph--portfolio` | cyan | framed window tiles | RECENT WORK |
| Résumé | 73 | `/resume/` | `.vq-ph--resume` | brand green #2BB673 | timeline | PLAYER 1 PROFILE |
| Get Started | 2610 | `/get-started/` | `.vq-ph--get-started` | yellow-orange sun | small sun on the horizon | PRESS START |
| Contact | 75 | `/contact/` | `.vq-ph--contact` | teal | radar pulse | GET IN TOUCH |

### Services (ID 3091, `/services/`)

```html
<div class="vq-ph vq-ph--services">
<div class="vq-ph-inner">
<div class="vq-ph-text">
<nav class="vq-ph-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="vq-ph-sep" aria-hidden="true">/</span><span aria-current="page">Services</span></nav>
<p class="vq-ph-kicker"><span class="vq-ph-kicker-dot" aria-hidden="true">&#9656;</span> <span class="vq-ph-kicker-text">SERVICES</span></p>
<h1 class="vq-ph-title"><span class="vq-ph-title-text">Design &middot; Dev &middot; SEO</span></h1>
<p class="vq-ph-sub">Website design, development, and SEO &mdash; pick the service you need below.</p>
<ul class="vq-ph-icons">
<li class="vq-ph-icon"><span class="vq-ph-icon-glyph" aria-hidden="true">&#9998;</span><span class="vq-ph-icon-label">Design</span></li>
<li class="vq-ph-icon"><span class="vq-ph-icon-glyph" aria-hidden="true">&#10094;&#10095;</span><span class="vq-ph-icon-label">Development</span></li>
<li class="vq-ph-icon"><span class="vq-ph-icon-glyph" aria-hidden="true">&#9906;</span><span class="vq-ph-icon-label">SEO</span></li>
</ul>
</div>
<div class="vq-ph-motif vq-ph-motif--grid" aria-hidden="true"><span class="vq-ph-grid-floor">&#9638;</span><span class="vq-ph-grid-glow">&#9675;</span></div>
</div>
<span class="vq-ph-hud vq-ph-hud--tl" aria-hidden="true">&#9484;</span><span class="vq-ph-hud vq-ph-hud--tr" aria-hidden="true">&#9488;</span>
</div>
```

### Design (ID 2517, `/design/`)

```html
<div class="vq-ph vq-ph--design">
<div class="vq-ph-inner">
<div class="vq-ph-text">
<nav class="vq-ph-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="vq-ph-sep" aria-hidden="true">/</span><a href="/services/">Services</a><span class="vq-ph-sep" aria-hidden="true">/</span><span aria-current="page">Design</span></nav>
<p class="vq-ph-kicker"><span class="vq-ph-kicker-dot" aria-hidden="true">&#9656;</span> <span class="vq-ph-kicker-text">SERVICES / DESIGN</span></p>
<h1 class="vq-ph-title"><span class="vq-ph-title-text">Design</span></h1>
<p class="vq-ph-sub">UI &amp; UX design, prototyping, and brand strategy &mdash; built for your customers, not just your stakeholders.</p>
<p class="vq-ph-ctas"><a href="/get-started" class="vq-btn vq-btn--primary">&#9658; Get Started</a> <a href="/contact" class="vq-btn">Contact Us</a></p>
</div>
<div class="vq-ph-motif vq-ph-motif--bezier" aria-hidden="true"><span class="vq-ph-curve vq-ph-curve--a">&#8765;</span><span class="vq-ph-curve vq-ph-curve--b">&#8765;</span><span class="vq-ph-handle vq-ph-handle--a">&#9679;</span><span class="vq-ph-handle vq-ph-handle--b">&#9679;</span><span class="vq-ph-node vq-ph-node--a">&#9632;</span><span class="vq-ph-node vq-ph-node--b">&#9632;</span><span class="vq-ph-node vq-ph-node--c">&#9632;</span><span class="vq-ph-pen">&#10002;</span></div>
</div>
<span class="vq-ph-hud vq-ph-hud--tl" aria-hidden="true">&#9484;</span><span class="vq-ph-hud vq-ph-hud--tr" aria-hidden="true">&#9488;</span>
</div>
```

### Development (ID 69, `/web-development/`)

```html
<div class="vq-ph vq-ph--development">
<div class="vq-ph-inner">
<div class="vq-ph-text">
<nav class="vq-ph-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="vq-ph-sep" aria-hidden="true">/</span><a href="/services/">Services</a><span class="vq-ph-sep" aria-hidden="true">/</span><span aria-current="page">Development</span></nav>
<p class="vq-ph-kicker"><span class="vq-ph-kicker-dot" aria-hidden="true">&#9656;</span> <span class="vq-ph-kicker-text">SERVICES / DEVELOPMENT</span></p>
<h1 class="vq-ph-title"><span class="vq-ph-title-text">Development</span></h1>
<p class="vq-ph-sub">From concept to launch &mdash; websites, web apps, e-commerce, and custom software built for your business goals.</p>
<p class="vq-ph-ctas"><a href="/get-started" class="vq-btn vq-btn--primary">&#9658; Get Started</a> <a href="/contact" class="vq-btn">Contact Us</a></p>
</div>
<div class="vq-ph-motif vq-ph-motif--term" aria-hidden="true">
<div class="vq-ph-term">
<div class="vq-ph-term-bar"><span class="vq-ph-term-dot">&#9679;</span><span class="vq-ph-term-dot">&#9679;</span><span class="vq-ph-term-dot">&#9679;</span><span class="vq-ph-term-title">~/visionquest</span></div>
<div class="vq-ph-term-body">
<p class="vq-ph-term-line"><span class="vq-ph-term-prompt">$</span> <span class="vq-ph-term-cmd">build --web --apps --ecommerce</span><span class="vq-ph-term-cursor">_</span></p>
<p class="vq-ph-term-line vq-ph-term-out">&#10003; concept &rarr; launch</p>
</div>
</div>
</div>
</div>
<span class="vq-ph-hud vq-ph-hud--tl" aria-hidden="true">&#9484;</span><span class="vq-ph-hud vq-ph-hud--tr" aria-hidden="true">&#9488;</span>
</div>
```

### Portfolio (ID 131, `/portfolio/`)

```html
<div class="vq-ph vq-ph--portfolio">
<div class="vq-ph-inner">
<div class="vq-ph-text">
<nav class="vq-ph-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="vq-ph-sep" aria-hidden="true">/</span><span aria-current="page">Portfolio</span></nav>
<p class="vq-ph-kicker"><span class="vq-ph-kicker-dot" aria-hidden="true">&#9656;</span> <span class="vq-ph-kicker-text">RECENT WORK</span></p>
<h1 class="vq-ph-title"><span class="vq-ph-title-text">Portfolio</span></h1>
<p class="vq-ph-sub">A slice of what we&#8217;ve built for clients across Atlanta and beyond.</p>
</div>
<div class="vq-ph-motif vq-ph-motif--tiles" aria-hidden="true"><span class="vq-ph-tile">&#9635;</span><span class="vq-ph-tile">&#9635;</span><span class="vq-ph-tile">&#9635;</span><span class="vq-ph-tile">&#9635;</span><span class="vq-ph-tile">&#9635;</span><span class="vq-ph-tile">&#9635;</span></div>
</div>
<span class="vq-ph-hud vq-ph-hud--tl" aria-hidden="true">&#9484;</span><span class="vq-ph-hud vq-ph-hud--tr" aria-hidden="true">&#9488;</span>
</div>
```

### Résumé (ID 73, `/resume/`)

```html
<div class="vq-ph vq-ph--resume">
<div class="vq-ph-inner">
<div class="vq-ph-text">
<nav class="vq-ph-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="vq-ph-sep" aria-hidden="true">/</span><span aria-current="page">R&eacute;sum&eacute;</span></nav>
<p class="vq-ph-kicker"><span class="vq-ph-kicker-dot" aria-hidden="true">&#9656;</span> <span class="vq-ph-kicker-text">PLAYER 1 PROFILE</span></p>
<h2 class="vq-ph-title"><span class="vq-ph-title-text">R&eacute;sum&eacute;</span></h2>
<p class="vq-ph-sub">Software Engineer &middot; Web Developer &middot; DevOps</p>
</div>
<div class="vq-ph-motif vq-ph-motif--timeline" aria-hidden="true">
<span class="vq-ph-tl-line">&#9472;</span>
<ol class="vq-ph-tl">
<li class="vq-ph-tl-item"><span class="vq-ph-tl-node">&#9670;</span><span class="vq-ph-tl-label">Experience</span></li>
<li class="vq-ph-tl-item"><span class="vq-ph-tl-node">&#9670;</span><span class="vq-ph-tl-label">Education</span></li>
<li class="vq-ph-tl-item"><span class="vq-ph-tl-node">&#9670;</span><span class="vq-ph-tl-label">Technical</span></li>
<li class="vq-ph-tl-item"><span class="vq-ph-tl-node">&#9670;</span><span class="vq-ph-tl-label">References</span></li>
</ol>
</div>
</div>
<span class="vq-ph-hud vq-ph-hud--tl" aria-hidden="true">&#9484;</span><span class="vq-ph-hud vq-ph-hud--tr" aria-hidden="true">&#9488;</span>
</div>
```

### Get Started (ID 2610, `/get-started/`)

```html
<div class="vq-ph vq-ph--get-started">
<div class="vq-ph-inner">
<div class="vq-ph-text">
<nav class="vq-ph-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="vq-ph-sep" aria-hidden="true">/</span><span aria-current="page">Get Started</span></nav>
<p class="vq-ph-kicker"><span class="vq-ph-kicker-dot" aria-hidden="true">&#9656;</span> <span class="vq-ph-kicker-text">PRESS START</span></p>
<h1 class="vq-ph-title"><span class="vq-ph-title-text">Get Started</span></h1>
<p class="vq-ph-sub">Transparent pricing, clear process, no surprises &mdash; here&#8217;s how a project works from inquiry to launch.</p>
</div>
<div class="vq-ph-motif vq-ph-motif--sun" aria-hidden="true"><span class="vq-ph-sun">&#9679;</span><span class="vq-ph-sun-grid">&#9638;</span></div>
</div>
<span class="vq-ph-hud vq-ph-hud--tl" aria-hidden="true">&#9484;</span><span class="vq-ph-hud vq-ph-hud--tr" aria-hidden="true">&#9488;</span>
</div>
```

### Contact (ID 75, `/contact/`)

```html
<div class="vq-ph vq-ph--contact">
<div class="vq-ph-inner">
<div class="vq-ph-text">
<nav class="vq-ph-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span class="vq-ph-sep" aria-hidden="true">/</span><span aria-current="page">Contact</span></nav>
<p class="vq-ph-kicker"><span class="vq-ph-kicker-dot" aria-hidden="true">&#9656;</span> <span class="vq-ph-kicker-text">GET IN TOUCH</span></p>
<h1 class="vq-ph-title"><span class="vq-ph-title-text">Contact</span></h1>
<p class="vq-ph-sub">Questions, quotes, or just a quick hello &mdash; we respond within 1&ndash;2 business days.</p>
</div>
<div class="vq-ph-motif vq-ph-motif--radar" aria-hidden="true"><span class="vq-ph-radar">&#9678;</span><span class="vq-ph-ring">&#9675;</span><span class="vq-ph-ring">&#9675;</span><span class="vq-ph-ring">&#9675;</span><span class="vq-ph-sweep">&#9698;</span><span class="vq-ph-blip">&#9679;</span></div>
</div>
<span class="vq-ph-hud vq-ph-hud--tl" aria-hidden="true">&#9484;</span><span class="vq-ph-hud vq-ph-hud--tr" aria-hidden="true">&#9488;</span>
</div>
```
