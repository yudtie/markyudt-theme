<?php

/**
 * template-parts/sections/case-study-cta.php
 * Homepage teaser block linking to the full performance case study page
 */
?>

<section id="case-study" class="section-case-study-cta fade-in-section">
    <div class="container">

        <div class="cscta__inner">

            <div class="cscta__text">
                <span class="cscta__eyebrow">Performance Case Study</span>
                <h2 class="cscta__title">Page Builders vs.<br><strong>Custom Theme</strong></h2>
                <p class="cscta__body">I've rebuilt two sites from scratch — no page builders, no bloat, just clean PHP, SCSS, and vanilla JS. The results speak for themselves.</p>
                <div class="cscta__buttons">
                    <a href="<?php echo esc_url(home_url('/performance-case-study/')); ?>" class="cscta__btn">
                        Elementor vs Custom
                    </a>
                    <a href="<?php echo esc_url(home_url('/planning-to-be-happy-case-study/')); ?>" class="cscta__btn">
                        Kadence vs Custom
                    </a>
                </div>
            </div>

            <div class="cscta__stats">
                <div class="cscta__stat">
                    <span class="cscta__stat-value">96</span>
                    <span class="cscta__stat-vs">vs 62</span>
                    <span class="cscta__stat-label">Mobile Performance</span>
                </div>
                <div class="cscta__stat">
                    <span class="cscta__stat-value">98</span>
                    <span class="cscta__stat-vs">vs 77</span>
                    <span class="cscta__stat-label">Desktop Performance</span>
                </div>
                <div class="cscta__stat">
                    <span class="cscta__stat-value">A</span>
                    <span class="cscta__stat-vs">vs C</span>
                    <span class="cscta__stat-label">GTmetrix Grade</span>
                </div>
                <div class="cscta__stat">
                    <span class="cscta__stat-value">5×</span>
                    <span class="cscta__stat-vs">&nbsp;</span>
                    <span class="cscta__stat-label">Faster LCP</span>
                </div>
            </div>

        </div>

    </div>
</section>