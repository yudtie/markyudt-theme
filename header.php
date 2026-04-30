<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package markyudt
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
	<link rel="icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/favicon.png'); ?>">
	<?php wp_head(); ?>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-78Y78BMNXJ"></script>
	<script>
		window.dataLayer = window.dataLayer || [];

		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());
		gtag('config', 'G-78Y78BMNXJ');
	</script>
	<meta name="google-site-verification" content="cu4Fx60mSELjZKRMQ2zgmTDUhojQ94ABZNUi-MQm_FU" />
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<a class="skip-link screen-reader-text" href="#maincontent">
		<?php esc_html_e('Skip to content', 'markyudt'); ?>
	</a>

	<header id="site-header" class="site-header" role="banner">

		<div class="nav-container">

			<a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo">
				Mark<strong>Yudt</strong>
			</a>

			<button class="nav-toggle" type="button" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation', 'markyudt'); ?>">
				<span class="nav-toggle__bar"></span>
				<span class="nav-toggle__bar"></span>
				<span class="nav-toggle__bar"></span>
			</button>

			<nav class="nav-menu" id="primary-menu" role="navigation" aria-label="<?php esc_attr_e('Primary Navigation', 'markyudt'); ?>">
				<ul class="nav-menu__list">
					<li class="nav-menu__item">
						<a href="<?php echo esc_url(home_url('/#about')); ?>" class="nav-menu__link">About Me</a>
					</li>
					<li class="nav-menu__item">
						<a href="<?php echo esc_url(home_url('/#work')); ?>" class="nav-menu__link">My Work</a>
					</li>
					<li class="nav-menu__item nav-menu__item--has-dropdown">
						<a href="#" class="nav-menu__link">Case Studies</a>
						<ul class="nav-dropdown">
							<li class="nav-dropdown__item">
								<a href="<?php echo esc_url(home_url('/performance-case-study/')); ?>" class="nav-dropdown__link">Portfolio — Elementor vs Custom</a>
							</li>
							<li class="nav-dropdown__item">
								<a href="<?php echo esc_url(home_url('/planning-to-be-happy-case-study/')); ?>" class="nav-dropdown__link">PTBH — Kadence vs Custom</a>
							</li>
						</ul>
					</li>
					<li class="nav-menu__item">
						<a href="<?php echo esc_url(home_url('/#contact')); ?>" class="nav-menu__link">Let's Connect</a>
					</li>
				</ul>
			</nav>

		</div><!-- .nav-container -->

	</header><!-- .site-header -->