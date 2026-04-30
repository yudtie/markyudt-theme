<?php

/**
 * Template Name: Case Study — Kadence vs Custom Theme (PTBH)
 */
get_header(); ?>

<!-- ── Hero ─────────────────────────────────────────────── -->
<section class="cs-hero">
    <div class="cs-hero__bg"></div>
    <div class="cs-hero__content container">
        <p class="cs-hero__eyebrow">Performance Case Study</p>
        <h1 class="cs-hero__title">Kadence vs.<br><strong>Custom Theme</strong></h1>
        <p class="cs-hero__sub">A full rebuild of planningtobehappy.com from a Kadence page builder setup to a custom Underscores-based theme with WooCommerce. No drag-and-drop, no bloat, just clean PHP, SCSS, and vanilla JS.</p>
    </div>
</section>

<!-- ── The Why ──────────────────────────────────────────── -->
<section class="cs-section cs-why">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">The Problem</span>
            <h2>Page builders add up.<br><em>Especially</em> with WooCommerce.</h2>
        </div>
        <div class="cs-why__grid">
            <div class="cs-why__card">
                <span class="cs-why__icon">⚡</span>
                <h3>85 HTTP requests on load</h3>
                <p>Kadence Blocks, multiple plugin stylesheets, Bootstrap, block styles, and jQuery all loaded before a single pixel of content appeared 6.24MB total page weight.</p>
            </div>
            <div class="cs-why__card">
                <span class="cs-why__icon">🐌</span>
                <h3>25.8 second mobile LCP</h3>
                <p>The largest contentful paint on mobile took nearly half a minute. Users on phones were staring at a blank screen while the page builder framework loaded its dependencies.</p>
            </div>
            <div class="cs-why__card">
                <span class="cs-why__icon">🔓</span>
                <h3>Zero security headers</h3>
                <p>The original site scored an F on securityheaders.com no HSTS, no content security policy, no X-Frame-Options. The page builder didn't address any of it.</p>
            </div>
        </div>
    </div>
</section>

<!-- ── The Build ────────────────────────────────────────── -->
<section class="cs-section cs-build">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">The Build</span>
            <h2>The stack that <em>replaced</em> it.</h2>
        </div>
        <div class="cs-build__stack">
            <div class="cs-build__item">
                <span class="cs-build__tech">Underscores (_s)</span>
                <span class="cs-build__desc">Starter theme, minimal, no opinions, just the WordPress template hierarchy done right</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">SCSS</span>
                <span class="cs-build__desc">Single compiled stylesheet via Live Sass Compiler replaces dozens of plugin CSS files</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">Vanilla JS</span>
                <span class="cs-build__desc">No jQuery dependency, custom JS only for features the site actually uses</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">WooCommerce Overrides</span>
                <span class="cs-build__desc">Custom shop, product, cart & checkout templates via the woocommerce/ theme directory + hook architecture</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">ACF</span>
                <span class="cs-build__desc">Custom fields where needed, no Pro required, no page builder dependency</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">WP Fastest Cache</span>
                <span class="cs-build__desc">Minify HTML/CSS, Combine CSS, Gzip, Browser Caching, Preload, plus WooCommerce styles conditionally loaded only on shop pages</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">Security Headers</span>
                <span class="cs-build__desc">HSTS, CSP, X-Frame-Options, Referrer-Policy, and Permissions-Policy via send_headers hook IONOS-compatible</span>
            </div>
            <div class="cs-build__item">
                <span class="cs-build__tech">PayPal Payments</span>
                <span class="cs-build__desc">PayPal, Venmo, Pay Later, credit/debit cards, clean gateway integration without page builder interference</span>
            </div>
        </div>
    </div>
</section>

<!-- ── PageSpeed Results ────────────────────────────── -->
<section class="cs-section cs-pagespeed">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">Google PageSpeed Insights</span>
            <h2>The numbers <em>don't</em> lie.</h2>
        </div>

        <div class="cs-scores">
            <!-- Site labels -->
            <div class="cs-scores__label-row">
                <span></span>
                <span class="cs-scores__site-label cs-scores__site-label--new">
                    <a href="https://planningtobehappy.com" target="_blank" rel="noopener noreferrer" class="cs-link cs-link--new">planningtobehappy.com</a>
                </span>
                <span class="cs-scores__site-label cs-scores__site-label--old">
                    <a href="https://staging.planningtobehappy.com" target="_blank" rel="noopener noreferrer" class="cs-link cs-link--old">staging.planningtobehappy.com</a>
                </span>
            </div>

            <!-- Mobile -->
            <p class="cs-scores__device">📱 Mobile</p>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">Performance</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 80%;">
                        <span>80</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 55%;">
                        <span>55</span>
                    </div>
                </div>
            </div>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">Accessibility</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 96%;">
                        <span>96</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 88%;">
                        <span>88</span>
                    </div>
                </div>
            </div>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">Best Practices</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 100%;">
                        <span>100</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 96%;">
                        <span>96</span>
                    </div>
                </div>
            </div>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">SEO</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 92%;">
                        <span>92</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 85%;">
                        <span>85</span>
                    </div>
                </div>
            </div>

            <!-- Desktop -->
            <p class="cs-scores__device">🖥 Desktop</p>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">Performance</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 97%;">
                        <span>97</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 76%;">
                        <span>76</span>
                    </div>
                </div>
            </div>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">Accessibility</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 96%;">
                        <span>96</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 91%;">
                        <span>91</span>
                    </div>
                </div>
            </div>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">Best Practices</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 100%;">
                        <span>100</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 100%;">
                        <span>100</span>
                    </div>
                </div>
            </div>

            <div class="cs-score-row">
                <span class="cs-score-row__metric">SEO</span>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--new" style="width: 92%;">
                        <span>92</span>
                    </div>
                </div>
                <div class="cs-score-row__bar-wrap">
                    <div class="cs-score-row__bar cs-score-row__bar--old" style="width: 85%;">
                        <span>85</span>
                    </div>
                </div>
            </div>

        </div><!-- .cs-scores -->
    </div>
</section>

<!-- ── Core Web Vitals ──────────────────────────────────── -->
<section class="cs-section cs-vitals">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">Core Web Vitals</span>
            <h2>Where it <em>really</em> matters.</h2>
        </div>

        <div class="cs-vitals__grid">
            <div class="cs-vitals__card">
                <span class="cs-vitals__label">Mobile LCP</span>
                <span class="cs-vitals__before">25.8s</span>
                <span class="cs-vitals__arrow">→</span>
                <span class="cs-vitals__after">4.5s</span>
                <span class="cs-vitals__change">82% faster</span>
            </div>
            <div class="cs-vitals__card">
                <span class="cs-vitals__label">Desktop LCP</span>
                <span class="cs-vitals__before">3.2s</span>
                <span class="cs-vitals__arrow">→</span>
                <span class="cs-vitals__after">1.1s</span>
                <span class="cs-vitals__change">66% faster</span>
            </div>
            <div class="cs-vitals__card">
                <span class="cs-vitals__label">Mobile TBT</span>
                <span class="cs-vitals__before">200ms</span>
                <span class="cs-vitals__arrow">→</span>
                <span class="cs-vitals__after">0ms</span>
                <span class="cs-vitals__change">Eliminated</span>
            </div>
            <div class="cs-vitals__card">
                <span class="cs-vitals__label">Speed Index</span>
                <span class="cs-vitals__before">11.4s</span>
                <span class="cs-vitals__arrow">→</span>
                <span class="cs-vitals__after">2.8s</span>
                <span class="cs-vitals__change">75% faster</span>
            </div>
            <div class="cs-vitals__card">
                <span class="cs-vitals__label">Mobile FCP</span>
                <span class="cs-vitals__before">4.1s</span>
                <span class="cs-vitals__arrow">→</span>
                <span class="cs-vitals__after">2.6s</span>
                <span class="cs-vitals__change">37% faster</span>
            </div>
            <div class="cs-vitals__card">
                <span class="cs-vitals__label">Desktop FCP</span>
                <span class="cs-vitals__before">1.0s</span>
                <span class="cs-vitals__arrow">→</span>
                <span class="cs-vitals__after">0.7s</span>
                <span class="cs-vitals__change">30% faster</span>
            </div>
        </div>
    </div>
</section>

<!-- ── Security ─────────────────────────────────────────── -->
<section class="cs-section cs-security">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">Security</span>
            <h2>Performance isn't the <em>whole</em> story.</h2>
        </div>

        <div class="cs-security__comparison">
            <div class="cs-security__card cs-security__card--before">
                <span class="cs-security__grade cs-security__grade--f">F</span>
                <span class="cs-security__site">Before</span>
                <p class="cs-security__desc">No security headers. No HSTS. No content security policy. The Kadence setup didn't address any of it.</p>
            </div>
            <div class="cs-security__card cs-security__card--after">
                <span class="cs-security__grade cs-security__grade--a">A+</span>
                <span class="cs-security__site">After</span>
                <p class="cs-security__desc">Full security header suite implemented via WordPress send_headers hook HSTS, CSP, X-Frame-Options, Referrer-Policy, and Permissions-Policy.</p>
            </div>
        </div>

        <div class="cs-security__callouts">
            <div class="cs-callout">
                <span class="cs-callout__number">7</span>
                <span class="cs-callout__text">Security headers added</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">XML-RPC</span>
                <span class="cs-callout__text">Disabled</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">SSL</span>
                <span class="cs-callout__text">Forced via wp-config</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">Wordfence</span>
                <span class="cs-callout__text">Firewall + malware scan</span>
            </div>
        </div>
    </div>
</section>

<!-- ── GTmetrix ─────────────────────────────────────────── -->
<section class="cs-section cs-gtmetrix">
    <div class="container">
        <div class="cs-section__header">
            <span class="cs-label">GTmetrix</span>
            <h2>Before baseline.</h2>
            <p class="cs-section__note">GTmetrix "after" scores pending retest on the new live site. Before scores captured April 13, 2026.</p>
        </div>

        <div class="cs-gtmetrix__callouts">
            <div class="cs-callout">
                <span class="cs-callout__number">B</span>
                <span class="cs-callout__text">GTmetrix Grade</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">93%</span>
                <span class="cs-callout__text">Performance</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">72%</span>
                <span class="cs-callout__text">Structure</span>
            </div>
            <div class="cs-callout">
                <span class="cs-callout__number">1.4s</span>
                <span class="cs-callout__text">LCP</span>
            </div>
        </div>
    </div>
</section>

<!-- ── Takeaway ─────────────────────────────────────────── -->
<section class="cs-section cs-takeaway">
    <div class="container">
        <div class="cs-takeaway__inner">
            <span class="cs-label">The Takeaway</span>
            <blockquote class="cs-takeaway__quote">
                "Page builders get you started fast. Custom themes keep you fast."
            </blockquote>
            <p class="cs-takeaway__body">
                Planning to Be Happy needed a site that loaded quickly on mobile, handled WooCommerce without the overhead of a page builder framework, and met modern security standards. The rebuild delivered a 82% faster mobile LCP, eliminated all blocking time, jumped desktop performance from 76 to 97, and took security headers from an F to an A+. No page builder, no shortcodes — just clean WordPress templates and exactly the code the site needs.
            </p>
            <a href="https://planningtobehappy.com" target="_blank" rel="noopener" class="cs-takeaway__cta">
                Visit the live site
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>