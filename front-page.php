<?php

/**
 * The front page template
 *
 * @package markyudt
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php get_template_part('template-parts/sections/hero'); ?>
	<?php get_template_part('template-parts/sections/about'); ?>
	<?php get_template_part('template-parts/sections/work-grid'); ?>
	<?php get_template_part('template-parts/sections/case-study-cta'); ?>
	<?php get_template_part('template-parts/sections/testimonials'); ?>
	<?php get_template_part('template-parts/sections/contact'); ?>
</main><!-- #primary -->

<?php get_footer(); ?>