<?php

/**
 * Template Name: Case Study — Elementor vs Custom Theme
 */
get_header(); ?>

<!-- ── Hero ─────────────────────────────────────────────── -->
<section class="cs-hero">
    <div class="cs-hero__bg"></div>
    <div class="cs-hero__content container">
        <p class="cs-hero__eyebrow">Performance Case Study</p>
        <h1 class="cs-hero__title">Elementor vs.<br><strong>Custom Theme</strong></h1>
        <p class="cs-hero__sub">What happens when you strip a WordPress site down to its studs and rebuild it from scratch no page builders, no bloat, just clean PHP, SCSS, and vanilla JS.</p>
    </div>
    <!-- <div class="cs-hero__scroll-hint">↓</div> -->
</section>

<!-- ── The Why ──────────────────────────────────────────── -->
<section class="cs-section cs-why">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">The Problem</span>
            <h2>Page builders are <em>convenient.</em><br>They're not <em>fast.</em></h2>
        </div>
        <div class="cs-why__grid">
            <div class="cs-why__card">
                <span class="cs-why__icon">⚡</span>
                <h3>Elementor loads dozens of scripts</h3>
                <p>Even on a simple portfolio page, Elementor enqueues Slick, Swiper, Bootstrap, multiple widget CSS files, and its own frontend JS — regardless of whether you use those features.</p>
            </div>
            <div class="cs-why__card">
                <span class="cs-why__icon">📦</span>
                <h3>Unused code everywhere</h3>
                <p>Every Elementor widget you don't use still ships its CSS. The render-blocking resources pile up before a single pixel of your content loads.</p>
            </div>
            <div class="cs-why__card">
                <span class="cs-why__icon">🔧</span>
                <h3>The fix: build it yourself</h3>
                <p>A custom theme loads exactly what it needs one CSS file, one JS file, and nothing else. No framework overhead. No widget bloat. Just your code.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── The Build ─────────────────────────────────────────── -->
<section class="cs-section cs-build">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">The Approach</span>
            <h2>Built from <em>scratch</em>.<br>Zero compromises.</h2>
        </div>
        <div class="cs-build__stack">
            <div class="cs-build__item">
                <span class="cs-build__tech">WordPress</span>
                <span class="cs-build__desc">Custom theme, Underscores base, no page builder</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">SCSS</span>
                <span class="cs-build__desc">Modular partials, design tokens (variables for color, spacing, typography), and breakpoint mixins</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">Vanilla JS</span>
                <span class="cs-build__desc">No jQuery, no libraries, custom slider, parallax, nav</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">ACF</span>
                <span class="cs-build__desc">Custom fields for project CPT, no Gutenberg dependency</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">WP Fastest Cache</span>
                <span class="cs-build__desc">Minify HTML/CSS, Gzip, Browser Caching, Preload</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">Custom Plugin</span>
                <span class="cs-build__desc">Built a bespoke Testimonial Collector plugin with admin UI, shortcode output, and vanilla JS carousel</span>
            </div>
        </div>
    </div>
</section>

<!-- ── PageSpeed Results ─────────────────────────────────── -->
<section class="cs-section cs-pagespeed">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">Google PageSpeed Insights</span>
            <h2>The numbers <em>don't</em> lie.</h2>
        </div>


        <!-- Mobile -->
        <div class="cs-scores">

            <div class="cs-scores__label-row">
                <span></span>
                <span class="cs-scores__site-label cs-scores__site-label--new">
                    <a href="https://markyudt.com" class="cs-link cs-link--new" target="_blank" rel="noopener noreferrer">
                        View Custom Theme
                    </a></span>
                <span class="cs-scores__site-label cs-scores__site-label--old">
                    <a href="https://elementor.markyudt.com" class="cs-link cs-link--old" target="_blank" rel="noopener noreferrer">
                        View Elementor Site
                    </a>
                </span>
            </div>
            <p class="cs-scores__device">📱 Mobile</p>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">Performance</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 96%">
                        <span>96</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 62%">
                        <span>62</span>
                    </div>
                </div>
            </div>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">Accessibility</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 93%">
                        <span>93</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 93%">
                        <span>93</span>
                    </div>
                </div>
            </div>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">Best Practices</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 96%">
                        <span>96</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 96%">
                        <span>96</span>
                    </div>
                </div>
            </div>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">SEO</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 100%">
                        <span>100</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 61%">
                        <span>61</span>
                    </div>
                </div>
            </div>

            <p class="cs-scores__device">🖥 Desktop</p>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">Performance</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 98%">
                        <span>98</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 77%">
                        <span>77</span>
                    </div>
                </div>
            </div>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">Accessibility</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 93%">
                        <span>93</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 92%">
                        <span>92</span>
                    </div>
                </div>
            </div>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">Best Practices</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 96%">
                        <span>96</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 100%">
                        <span>100</span>
                    </div>
                </div>
            </div>
            <div class="cs-score-row">
                <span class="cs-score-row__metric">SEO</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 100%">
                        <span>100</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 61%">
                        <span>61</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── GTmetrix Stats ─────────────────────────────────────── -->
<section class="cs-section cs-gtmetrix">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">GTmetrix Results</span>
            <h2>Under the hood, <em>the gap</em> is huge.</h2>
        </div>
        <div class="cs-gtmetrix__grid">
            <div class="cs-gtmetrix__col cs-gtmetrix__col--new">
                <p class="cs-gtmetrix__site">Custom Theme</p>
                <div class="cs-gtmetrix__grade">A</div>
                <div class="cs-gtmetrix__stats">
                    <div class="cs-stat">
                        <span class="cs-stat__value">99%</span>
                        <span class="cs-stat__label">Performance</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value">707ms</span>
                        <span class="cs-stat__label">Largest Contentful Paint</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value">74ms</span>
                        <span class="cs-stat__label">Total Blocking Time</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value">0</span>
                        <span class="cs-stat__label">Cumulative Layout Shift</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value">2.81MB</span>
                        <span class="cs-stat__label">Total Page Size</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value">63</span>
                        <span class="cs-stat__label">Total Requests</span>
                    </div>
                </div>
            </div>
            <div class="cs-gtmetrix__vs">VS</div>
            <div class="cs-gtmetrix__col cs-gtmetrix__col--old">
                <p class="cs-gtmetrix__site">Elementor</p>
                <div class="cs-gtmetrix__grade cs-gtmetrix__grade--bad">C</div>
                <div class="cs-gtmetrix__stats">
                    <div class="cs-stat">
                        <span class="cs-stat__value cs-stat__value--bad">68%</span>
                        <span class="cs-stat__label">Performance</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value cs-stat__value--bad">3.6s</span>
                        <span class="cs-stat__label">Largest Contentful Paint</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value cs-stat__value--bad">11ms</span>
                        <span class="cs-stat__label">Total Blocking Time</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value cs-stat__value--bad">0.01</span>
                        <span class="cs-stat__label">Cumulative Layout Shift</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value cs-stat__value--bad">4.03MB</span>
                        <span class="cs-stat__label">Total Page Size</span>
                    </div>
                    <div class="cs-stat">
                        <span class="cs-stat__value cs-stat__value--bad">83</span>
                        <span class="cs-stat__label">Total Requests</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Headline callouts -->
        <div class="cs-callouts">
            <div class="cs-callout">
                <span class="cs-callout__number">5×</span>
                <span class="cs-callout__text">faster Largest Contentful Paint</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">20</span>
                <span class="cs-callout__text">fewer HTTP requests</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">1.2MB</span>
                <span class="cs-callout__text">less page weight</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">A vs C</span>
                <span class="cs-callout__text">GTmetrix grade</span>
            </div>
        </div>
    </div>
</section>

<!-- ── Takeaway ──────────────────────────────────────────── -->
<section class="cs-section cs-takeaway">
    <div class="container">
        <div class="cs-takeaway__inner">
            <span class="cs-label">The Takeaway</span>
            <blockquote class="cs-takeaway__quote">
                "Page builders trade performance for convenience. When performance matters, and for SEO and user experience it always does, a custom-built theme is the right tool for the job."
            </blockquote>
            <p class="cs-takeaway__body">This site is the proof. Every interaction, animation, and layout is purpose-built no widget overhead, no unused CSS, no render-blocking scripts. Just fast, clean, intentional code.</p>
            <a href="<?php echo esc_url(home_url('/#work')); ?>" class="cs-takeaway__cta">Back to My Work</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>