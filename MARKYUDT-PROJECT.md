# markyudt.com — Portfolio Rebuild Reference

## Stack
- **WordPress** — custom theme, no page builders
- **Theme:** Underscores-based, named `markyudt`
- **ACF Free** — custom fields for project CPT
- **SCSS** — compiled via Live Sass Compiler (VS Code extension by Glenn Marks)
- **JavaScript** — vanilla JS only, no jQuery
- **Forms** — Ninja Forms
- **Local dev** — Local by Flywheel (site: `Portfolio-from-scratch`)
- **Live hosting** — IONOS
- **Permalinks** — Post name

---

## Environment
- VS Code + Claude extension (use Sonnet model)
- Browser Claude for architecture/planning decisions
- Live Sass Compiler savePath: `~/../css` in VS Code settings.json
- Compiles to: `assets/css/main.css`

---

## Deployments
- **Production:** `markyudt.com` — custom theme (live)
- **Archive:** `elementor.markyudt.com` — original Elementor site (preserved for comparison)
- **Staging was:** `scratch.markyudt.com` — no longer in use after go-live

### Deployment Workflow
- Theme file changes: FTP theme folder via FileZilla to IONOS
- CSS-only changes: FTP just `assets/css/main.css`
- After any FTP: clear WP Fastest Cache (important — cached static files bypass PHP entirely)
- DB/content changes: All-in-One WP Migration export/import

### URL Swap Lessons Learned
- When swapping domains, always update `siteurl` and `home` directly in `wp_options` table via phpMyAdmin — Better Search Replace sometimes misses these
- Use `wp-config.php` defines as a temporary override to regain admin access if locked out
- WP Fastest Cache rewrites `.htaccess` and can wipe custom rules — use `functions.php` for security headers instead

---

## Theme File Structure
```
wp-content/themes/markyudt/
├── style.css
├── functions.php
├── index.php
├── front-page.php
├── single-project.php
├── page-case-study.php          ← Performance case study page template
├── header.php
├── footer.php
├── inc/
│   ├── template-tags.php
│   └── template-functions.php
├── assets/
│   ├── css/
│   │   └── main.css              ← compiled, never edit directly
│   ├── scss/
│   │   ├── main.scss             ← imports only, entry point
│   │   ├── _variables.scss
│   │   ├── _mixins.scss
│   │   ├── _reset.scss
│   │   ├── _typography.scss
│   │   ├── _base.scss
│   │   ├── _components.scss
│   │   ├── _nav.scss
│   │   ├── _hero.scss
│   │   ├── _about.scss
│   │   ├── _work-grid.scss
│   │   ├── _single-project.scss
│   │   ├── _testimonials.scss
│   │   ├── _contact.scss
│   │   ├── _footer.scss
│   │   ├── _case-study.scss      ← full case study page styles
│   │   ├── _case-study-cta.scss  ← homepage teaser block styles
│   │   └── _vimeo-lightbox.scss  ← AfterFX video card + lightbox styles
│   ├── js/
│   │   └── main.js
│   └── images/
│       ├── favicon.png
│       └── apple-icon-touch.png
└── template-parts/
    └── sections/
        ├── hero.php
        ├── about.php
        ├── work-grid.php
        ├── case-study-cta.php    ← homepage teaser block
        ├── testimonials.php
        └── contact.php
```

---

## Design Tokens (`_variables.scss`)
```scss
// Colors
$color-bg:          #0a0a0a;
$color-text:        #ffffff;
$color-accent:      #ecea54;
$color-accent-dark: #c9c83d;
$color-muted:       #888888;

// Typography
$font-primary:      'Poppins', sans-serif;
$font-display:      'EB Garamond', serif;

// Font Weights
$weight-light:      300;
$weight-regular:    400;
$weight-medium:     500;
$weight-semibold:   600;
$weight-bold:       700;

// Spacing
$spacing-xs:        0.5rem;
$spacing-sm:        1rem;
$spacing-md:        2rem;
$spacing-lg:        4rem;
$spacing-xl:        8rem;

// Breakpoints
$bp-mobile:         480px;
$bp-tablet:         768px;
$bp-desktop:        1024px;
$bp-wide:           1280px;

// Layout
$max-width:         1200px;
$nav-height:        80px;
$transition:        all 0.3s ease;
```

---

## Mixins (`_mixins.scss`)
```scss
@mixin for-mobile  { @media ( max-width: $bp-mobile  ) { @content; } }
@mixin for-tablet  { @media ( max-width: $bp-tablet  ) { @content; } }
@mixin for-desktop { @media ( min-width: $bp-desktop ) { @content; } }
```

---

## Custom Post Type
- **Name:** `project`
- **Slug:** `/work/`
- **Archive:** disabled (work grid lives on homepage)
- **Supports:** title, thumbnail, revisions
- **Registered in:** `functions.php`

## Taxonomy
- **Name:** `project_type`
- **Hierarchical:** true (category-like)
- **Slug:** `project-type`

### Project Type Terms (in order)
1. Web Design & Development
2. WooCommerce
3. Global Conference Websites
4. More Web Designs
5. Pharmaceutical Video Carousels
6. Development & Support
7. Apps & Stuff
8. Emails & Banners
9. AfterFX Compositing

---

## ACF Field Group: Project Details
**Location:** Post Type = Project

| Label | Field Name | Type | Notes |
|---|---|---|---|
| Project Overview | `project_overview` | Textarea | Body copy |
| Project Year | `project_year` | Text | e.g. 2023 |
| Project Category | `project_category` | Text | e.g. WordPress |
| Project Tags | `project_tags` | Text | Comma separated |
| Live Site URL | `live_site_url` | URL | |
| Hero Image | `project_hero_image` | Image | Full page screenshot |
| Page Hero Background | `page_hero_bg` | Image | Blurred bg on project page |
| Project Video | `project_video` | File | Self-hosted mp4 |
| Slider Image 1 | `slider_image_1` | Image | Gallery slot 1 |
| Slider Image 2 | `slider_image_2` | Image | Gallery slot 2 |
| Slider Image 3 | `slider_image_3` | Image | Gallery slot 3 |
| Slider Image 4 | `slider_image_4` | Image | Gallery slot 4 |
| Vimeo Video ID | `vimeo_id` | Text | Numeric ID only (e.g. `272648958`). Triggers lightbox on work grid card click for AfterFX projects. |

---

## Homepage Sections (`front-page.php`)
```php
get_template_part( 'template-parts/sections/hero' );
get_template_part( 'template-parts/sections/about' );
get_template_part( 'template-parts/sections/work-grid' );
get_template_part( 'template-parts/sections/case-study-cta' );  // ← performance teaser
get_template_part( 'template-parts/sections/testimonials' );
get_template_part( 'template-parts/sections/contact' );
```

### Hero Section
- Sticky full-viewport hero with blurred bg image
- Floating glassmorphism pill nav
- EB Garamond headline with accent italic
- Logo carousel (single logo, slides in from right, 2.5s interval)
- Blue light image (`blue_light.webp`) as logo strip background

### About Section
- Text overlays 3 horizontal parallax image rows
- Rows use `.portfolio-parallax-row` + `.parallax-track` + `data-parallax-direction`
- Images referenced directly from `/wp-content/uploads/` as `.webp`
- Radial gradient overlay behind text for readability

### Work Grid Section
- Loops through `project_type` taxonomy terms via `markyudt_get_project_types()`
- Groups projects by taxonomy — each group has a label + grid
- Shows 3 cards per group, "View More" button reveals hidden cards
- Card hover: image blurs, "click to view" pill overlay appears
- Show more state persists in URL hash
- **Video cards (AfterFX Compositing):** if a project has a `vimeo_id` value, the card renders as a `<button>` with `.project-card--video` modifier and a `.project-card__play` icon overlay. Clicking opens the Vimeo lightbox instead of navigating to single-project page.

### Case Study CTA Section
- Homepage teaser block between work grid and testimonials
- Shows 4 stat cards: Mobile Performance (96 vs 62), Desktop Performance (98 vs 77), GTmetrix Grade (A vs C), LCP (5×)
- Links to `/performance-case-study/` full page

### Testimonials Section
- Rendered via custom Testimonial Collector plugin
- `if ( function_exists( 'display_testimonials' ) ) display_testimonials();`
- `markyudt_force_testimonial_assets()` force-enqueues plugin assets in `functions.php`

### Contact Section
- Ninja Forms shortcode: `echo do_shortcode( '[ninja_form id=1]' );`
- Blue radial glow on bottom via `::after` pseudo-element

### Vimeo Lightbox (`footer.php`)
- Fixed-position modal with glassmorphism backdrop, accent-yellow circular close button
- Markup lives in `footer.php` so it's available site-wide (single instance, reused by all video cards)
- Iframe is **injected on open, removed on close** — this is what stops video playback (no API needed)
- Triggered by `.project-card--video .project-card__trigger` click in `main.js`
- Closes on: close button click, backdrop click, or Escape key
- Body gets `.lightbox-open` class to lock scroll while open
- Vimeo player params: `autoplay=1&title=0&byline=0&portrait=0` for clean playback

---

## Single Project Template (`single-project.php`)
```
├── Hero — sticky, 60vh, blurred bg (page_hero_bg or featured image fallback)
├── project-content (scrolls over hero, black bg, blue radial glow)
│   ├── Project Overview label + body text
│   ├── Meta bar — year | category | tags | URL pill
│   └── Media (conditional)
│       ├── if project_video → autoplay muted loop mp4, 60% width
│       ├── if slider images → 3-up grid, slides left if 4+ images
│       └── if project_hero_image → full page screenshot centered
```

### Project Layout Types (ACF select field)
- `default` — video + slider gallery + hero image
- `gallery` — up to 12 images in CSS columns grid
- `brands` — logo + description pairs (up to 12)

---

## Performance Case Study Page (`page-case-study.php`)
- **Template Name:** Case Study — Elementor vs Custom Theme
- **WordPress Page slug:** `/performance-case-study/`
- **Sections:** Hero, The Problem, The Build Stack, PageSpeed Results, GTmetrix Results, Takeaway
- **Links to:** `markyudt.com` and `elementor.markyudt.com` for live comparison

### PageSpeed Results (markyudt.com vs elementor.markyudt.com)
| Metric | Custom Theme | Elementor |
|---|---|---|
| Mobile Performance | 96 | 62 |
| Mobile SEO | 100 | 61 |
| Desktop Performance | 98 | 77 |
| Desktop SEO | 100 | 61 |

### GTmetrix Results
| Metric | Custom Theme | Elementor |
|---|---|---|
| Grade | A (95%) | C (74%) |
| Performance | 99% | 68% |
| LCP | 707ms | 3.6s |
| Total Blocking Time | 74ms | 11ms |
| Page Size | 2.81MB | 4.03MB |
| Requests | 63 | 83 |

---

## Nav (`header.php` + `_nav.scss`)
- Floating pill: `position: fixed; top: 20px; left: 50%; transform: translateX(-50%)`
- Glassmorphism: `background: rgba(0,0,0,0.2); backdrop-filter: blur(10px)`
- Width: `1000px`, max: `calc(100% - 40px)`, height: `50px`
- Border radius: `50px`
- Mobile breakpoint: `$bp-desktop` (1024px) — full width, no border-radius
- Mobile menu: slides in from left, triggered by `.site-header.open`
- Hamburger animates to X via CSS keyframes

---

## JavaScript Features (`main.js`)
| Feature | Selector | Notes |
|---|---|---|
| Mobile nav toggle | `.site-header` | Adds/removes `.open` class |
| Fade in on scroll | `.fade-in-section` | Intersection Observer |
| Smooth scroll | `a[href^="#"]` | Handles `/#anchor` format too |
| Horizontal parallax | `.portfolio-parallax-row` | About section image rows |
| Show more work | `.show-more-btn` | Reveals `.project-card--hidden` |
| Logo carousel | `.hero-logos__slide` | Slides in from right, 2.5s |
| Project gallery slider | `.project-media__gallery` | 3-up, slides left if 4+ images |
| Project hero blur | `.project-hero` | Increases blur on scroll |
| Vimeo lightbox | `.project-card--video .project-card__trigger` | Click injects iframe into `#vimeo-lightbox`; close removes iframe to stop playback |

---

## functions.php Key Registrations
```php
// Theme supports: title-tag, post-thumbnails, html5
// Nav menu: primary
// Enqueue: Google Fonts (preconnect + non-blocking) + main.css + main.js
// CPT: project (slug: work, no archive)
// Taxonomy: project_type
// ACF Options Page: Site Options
// Helper: markyudt_get_project_types() — hardcoded slug order
// Includes: inc/template-tags.php + inc/template-functions.php
// Flush rewrites on theme activation
// Security headers via send_headers action
// Hide WP version: remove_action wp_generator
// Disable XML-RPC: xmlrpc_enabled filter
// Remove X-Pingback header
// Disable file editing: DISALLOW_FILE_EDIT
// Remove emoji scripts
// Force Ninja Forms assets: ninja_forms_force_load_scripts filter
// Testimonial assets: markyudt_force_testimonial_assets()
```

### Google Fonts Loading (non-blocking)
```php
// Preconnect + preload pattern in wp_head — NOT wp_enqueue_style
// Poppins weights trimmed to: 300, 400, 500, 600, 700 only
// media="print" onload="this.media='all'" pattern for non-render-blocking load
```

---

## Security
- WP version hidden
- XML-RPC disabled
- X-Pingback header removed
- File editing disabled (DISALLOW_FILE_EDIT)
- Force SSL (FORCE_SSL_ADMIN in wp-config.php)
- Security headers via functions.php send_headers hook (not .htaccess — IONOS ignores mod_headers)
- Wordfence installed
- securityheaders.com grade: **A**
- Admin username is not 'admin'

---

## SEO
- **Plugin:** Yoast SEO
- **Sitemap:** `markyudt.com/sitemap_index.xml` — submitted to Google Search Console
- **GA4:** tracking code in header.php (manual, not plugin)
- All project pages have SEO title, meta description, focus keyphrase, and OG fields set
- Case study page has SEO set
- `elementor.markyudt.com` set to discourage search engine indexing (Settings → Reading)

---

## Plugins (markyudt.com)
- ACF Free
- Ninja Forms
- Yoast SEO
- Wordfence
- WP Fastest Cache — settings: Minify HTML, Minify CSS, Combine CSS, Gzip, Browser Caching, Preload enabled
- Enable Media Replace
- Testimonial Collector (custom plugin by Mark)

---

## Performance Optimization
- Google Fonts: preconnect + non-blocking load (trimmed weights)
- WP Fastest Cache: Minify HTML/CSS, Combine CSS, Gzip, Browser Caching, Preload
- **Important:** Always clear WP Fastest Cache after any theme/functions.php changes — cached static files bypass PHP entirely
- Emoji scripts removed via functions.php

---

## Key Learnings & Principles
- Slick Carousel via CDN is unreliable in Local by Flywheel (CDN blocking); vanilla JS carousel is the robust fallback
- WordPress's `has_shortcode()` detection doesn't fire when shortcodes are placed directly in template files rather than `post_content`; assets must be force-enqueued via `functions.php`
- Blanket `overflow: hidden` on block-level elements can cause hard-to-trace mobile layout bugs
- WP Fastest Cache rewrites `.htaccess` on save — never rely on `.htaccess` for security headers on IONOS; use `functions.php` `send_headers` hook instead
- WP Fastest Cache serving cached pages means PHP never runs — always clear cache after server-side changes
- When swapping WordPress domains: edit `siteurl` and `home` directly in `wp_options` via phpMyAdmin for guaranteed fix
- Better Search Replace sometimes misses `siteurl`/`home` rows — always verify in phpMyAdmin after a domain change
- **IONOS plugin update failures**: "Could not create directory" / "Could not copy file" errors during plugin updates indicate file ownership mismatch (FTP user vs PHP user) — files uploaded via FTP are owned by FTP user, but PHP runs as a different user and can't overwrite/delete them. Quick fix per plugin: deactivate via WP admin → FTP delete its folder entirely → reinstall via WP admin → Add New (settings persist in DB). After this fix, future updates of that plugin work because the new folder is owned by PHP. Permanent fix: IONOS support ticket requesting normalized file ownership across `/wp-content/`.
- **Wordfence reinstall caution**: Always deactivate via WP admin *before* FTP-deleting the plugin folder. Wordfence's deactivation hook cleans up files it places outside its plugin folder (`wordfence-waf.php` in WP root, `.user.ini` with `auto_prepend_file` directive, `.htaccess` rules). Direct FTP deletion without prior deactivation leaves orphaned references that cause fatal PHP errors and lock you out of admin.
- **Renaming a plugin folder doesn't break WP's awareness of it** — WP scans plugin headers, so a renamed `[plugin-name]-old/` folder still registers as the same plugin and "Add New" shows "Update Now" instead of "Install Now". Delete the folder entirely (don't rename) before reinstalling.

---

## Still To Do
- [ ] Open IONOS support ticket to normalize file ownership across `/wp-content/` (permanent fix for plugin update failures)
- [ ] Add Performance Case Study to site navigation
- [ ] Request indexing on case study page in Google Search Console
- [ ] Run PageSpeed on case study page itself
- [x] Build 404.php
- [ ] Test and fix all responsive/mobile layouts
