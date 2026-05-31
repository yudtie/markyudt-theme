<?php

/**
 * Mark Yudt Portfolio Theme
 * functions.php
 *
 * — Custom Post Type: project
 * — Taxonomy: project_type
 * — ACF Options Page
 * — Theme Supports
 * — Enqueue Styles & Scripts
 * — Nav Menus
 */

/**
 * Underscores default includes
 */
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';

/* =============================================================================
   1. THEME SETUP
   ============================================================================= */

function markyudt_theme_setup()
{

	// Let WordPress manage the document title
	add_theme_support('title-tag');

	// Enable post thumbnail support
	add_theme_support('post-thumbnails');

	// HTML5 markup for core elements
	add_theme_support('html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'script',
		'style',
	));

	// Register nav menus
	register_nav_menus(array(
		'primary' => __('Primary Navigation', 'markyudt'),
	));
}
add_action('after_setup_theme', 'markyudt_theme_setup');


/* =============================================================================
   2. ENQUEUE STYLES & SCRIPTS
   ============================================================================= */

function markyudt_enqueue_assets()
{
	// Google Fonts — preconnect + non-blocking load (trimmed weights only)
	add_action('wp_head', function () {
		echo '<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap" media="print" onload="this.media=\'all\'">';
	}, 1);

	// Main stylesheet
	wp_enqueue_style(
		'markyudt-style',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		wp_get_theme()->get('Version')
	);

	// Main JS
	wp_enqueue_script(
		'markyudt-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		wp_get_theme()->get('Version'),
		true
	);
}
add_action('wp_enqueue_scripts', 'markyudt_enqueue_assets');


/* =============================================================================
   3. CUSTOM POST TYPE — PROJECT
   ============================================================================= */

function markyudt_register_cpt_project()
{

	$labels = array(
		'name'               => 'Projects',
		'singular_name'      => 'Project',
		'add_new'            => 'Add New Project',
		'add_new_item'       => 'Add New Project',
		'edit_item'          => 'Edit Project',
		'new_item'           => 'New Project',
		'view_item'          => 'View Project',
		'search_items'       => 'Search Projects',
		'not_found'          => 'No projects found',
		'not_found_in_trash' => 'No projects found in Trash',
		'menu_name'          => 'Projects',
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array('slug' => 'work'),
		'capability_type'    => 'post',
		'has_archive'        => false,   // No archive page — work grid lives on homepage
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array('title', 'thumbnail', 'revisions'),
		'show_in_rest'       => false,   // Not using block editor for this CPT
	);

	register_post_type('project', $args);
}
add_action('init', 'markyudt_register_cpt_project');


/* =============================================================================
   4. TAXONOMY — PROJECT TYPE
   Used to group projects on the homepage work grid:
   e.g. "Web Design & Development", "Global Conference", "Pharma", "Apps", etc.
   ============================================================================= */

function markyudt_register_taxonomy_project_type()
{

	$labels = array(
		'name'              => 'Project Types',
		'singular_name'     => 'Project Type',
		'search_items'      => 'Search Project Types',
		'all_items'         => 'All Project Types',
		'edit_item'         => 'Edit Project Type',
		'update_item'       => 'Update Project Type',
		'add_new_item'      => 'Add New Project Type',
		'new_item_name'     => 'New Project Type Name',
		'menu_name'         => 'Project Types',
	);

	$args = array(
		'hierarchical'      => true,   // True = category-like (not tag-like)
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array('slug' => 'project-type'),
		'show_in_rest'      => false,
	);

	register_taxonomy('project_type', array('project'), $args);
}
add_action('init', 'markyudt_register_taxonomy_project_type');


/* =============================================================================
   5. ACF OPTIONS PAGE
   Registers a global options page for site-wide editable content:
   hero text, about text, brand logos, etc.
   ============================================================================= */

if (function_exists('acf_add_options_page')) {

	acf_add_options_page(array(
		'page_title' => 'Site Options',
		'menu_title' => 'Site Options',
		'menu_slug'  => 'site-options',
		'capability' => 'edit_posts',
		'redirect'   => false,
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 2,
	));
}


/* =============================================================================
   6. FLUSH REWRITE RULES
   Runs once on theme activation so the /work/ slug works immediately.
   ============================================================================= */

function markyudt_rewrite_flush()
{
	markyudt_register_cpt_project();
	markyudt_register_taxonomy_project_type();
	flush_rewrite_rules();
}
add_action('after_switch_theme', 'markyudt_rewrite_flush');


/* =============================================================================
   7. HELPER: GET PROJECT TYPE TERMS (ordered)
   Returns project_type terms in menu_order so you control the section order
   on the homepage work grid by setting term order in the admin.
   ============================================================================= */

function markyudt_get_project_types()
{
	$slugs = array(
		'web-design-development',
		'woocommerce',
		'global-conference-websites',
		'more-web-designs',
		'development-support',
		'pharmaceutical-video-carousels',
		'apps-stuff',
		'emails-banners',
		'afterfx-compositing',
	);

	$ordered = array();
	foreach ($slugs as $slug) {
		$term = get_term_by('slug', $slug, 'project_type');
		if ($term && !is_wp_error($term)) {
			$ordered[] = $term;
		}
	}

	return $ordered;
}


/* =============================================================================
   8. YOUR TESTIMONIAL COLLECTOR PLUGIN
   No code needed here — just make sure the plugin is active.
   Reference its output functions in template-parts/testimonials.php
   ============================================================================= */


// Security Headers
add_action('send_headers', function () {
	header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
	header('X-Content-Type-Options: nosniff');
	header('X-Frame-Options: SAMEORIGIN');
	header('X-XSS-Protection: 1; mode=block');
	header('Referrer-Policy: strict-origin-when-cross-origin');
	header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
	header('Content-Security-Policy: upgrade-insecure-requests');
});

// Hide WordPress version
remove_action('wp_head', 'wp_generator');

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// Remove X-Pingback header
add_filter('wp_headers', function ($headers) {
	unset($headers['X-Pingback']);
	return $headers;
});

// Disable file editing from WP admin
define('DISALLOW_FILE_EDIT', true);

// Remove WordPress emoji scripts and styles
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');


/**
 * Output JSON-LD structured data in <head>
 */
function markyudt_json_ld_schema()
{

	// -----------------------------------------
	// HOMEPAGE — Person + WebSite schema
	// -----------------------------------------
	if (is_front_page()) {
		$person = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Person',
			'name'        => 'Mark Yudt',
			'url'         => 'https://markyudt.com',
			'jobTitle'    => 'WordPress Developer & Designer',
			'description' => 'WordPress developer specializing in custom theme development, performance optimization, and hand-coded solutions without page builders.',
			'knowsAbout'  => array(
				'WordPress Development',
				'Custom WordPress Themes',
				'Web Performance Optimization',
				'PHP',
				'SCSS',
				'JavaScript',
				'WooCommerce',
				'ACF (Advanced Custom Fields)',
				'Responsive Web Design',
			),
			'sameAs' => array(
				// UPDATE THESE with your actual profile URLs
				'https://www.linkedin.com/in/mark-yudt-2129822b4/',
				// 'https://github.com/markyudt',
			),
		);

		$website = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'WebSite',
			'name'        => 'Mark Yudt — WordPress Developer & Designer',
			'url'         => 'https://markyudt.com',
			'description' => 'Portfolio of Mark Yudt, a WordPress developer who builds custom themes from scratch for dramatically better performance than page builders.',
			'author'      => array(
				'@type' => 'Person',
				'name'  => 'Mark Yudt',
			),
		);

		echo '<script type="application/ld+json">' . wp_json_encode($person, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
		echo '<script type="application/ld+json">' . wp_json_encode($website, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
	}

	// -----------------------------------------
	// CASE STUDY PAGE — Article schema
	// -----------------------------------------
	if (is_page('performance-case-study')) {
		$article = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'Article',
			'headline'      => 'Performance Case Study: Custom WordPress Theme vs Elementor',
			'description'   => 'A side-by-side performance comparison showing how a custom-coded WordPress theme achieved a 96 mobile PageSpeed score vs 62 for Elementor, with 5x faster Largest Contentful Paint.',
			'author'        => array(
				'@type' => 'Person',
				'name'  => 'Mark Yudt',
				'url'   => 'https://markyudt.com',
			),
			'publisher'     => array(
				'@type' => 'Person',
				'name'  => 'Mark Yudt',
			),
			'url'           => 'https://markyudt.com/performance-case-study/',
			'mainEntityOfPage' => 'https://markyudt.com/performance-case-study/',
			'datePublished' => get_the_date('c'),          // pulled from the page itself
			'dateModified'  => get_the_modified_date('c'), // updates when the page is edited
			'about'         => array(
				array(
					'@type' => 'Thing',
					'name'  => 'WordPress Performance Optimization',
				),
				array(
					'@type' => 'Thing',
					'name'  => 'Elementor vs Custom Theme',
				),
				array(
					'@type' => 'Thing',
					'name'  => 'Google PageSpeed Insights',
				),
				array(
					'@type' => 'Thing',
					'name'  => 'GTmetrix',
				),
			),
			'keywords'      => 'WordPress performance, custom theme vs Elementor, PageSpeed, GTmetrix, LCP, web performance optimization',
		);

		echo '<script type="application/ld+json">' . wp_json_encode($article, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
	}

	// -----------------------------------------
	// SINGLE PROJECT PAGES — CreativeWork schema
	// -----------------------------------------
	if (is_singular('project')) {
		$project_year     = get_field('project_year');
		$project_category = get_field('project_category');
		$project_tags     = get_field('project_tags');
		$project_url      = get_field('live_site_url');
		$project_overview = get_field('project_overview');
		$thumbnail_url    = get_the_post_thumbnail_url(get_the_ID(), 'full');

		$creative_work = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'CreativeWork',
			'name'        => get_the_title(),
			'url'         => get_permalink(),
			'description' => $project_overview ? wp_trim_words(wp_strip_all_tags($project_overview), 30) : '',
			'author'      => array(
				'@type' => 'Person',
				'name'  => 'Mark Yudt',
				'url'   => 'https://markyudt.com',
			),
			'creator'     => array(
				'@type' => 'Person',
				'name'  => 'Mark Yudt',
			),
		);

		if ($project_year) {
			$creative_work['dateCreated'] = $project_year;
		}

		if ($project_category) {
			$creative_work['genre'] = $project_category;
		}

		if ($project_tags) {
			$creative_work['keywords'] = $project_tags;
		}

		if ($project_url) {
			$creative_work['isBasedOn'] = $project_url;
		}

		if ($thumbnail_url) {
			$creative_work['image'] = $thumbnail_url;
		}

		echo '<script type="application/ld+json">' . wp_json_encode($creative_work, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
	}
}
add_action('wp_head', 'markyudt_json_ld_schema');
