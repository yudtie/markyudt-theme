<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package markyudt
 */

get_header();
?>

	<main id="primary" class="site-main error-404-main">

		<section class="error-404 not-found"
			style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/404-bg.webp' ); ?>');">

			<div class="error-404__content">
				<h1 class="error-404__title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'markyudt' ); ?></h1>
				<p class="error-404__text"><?php esc_html_e( 'The page you&rsquo;re looking for doesn&rsquo;t exist or has moved.', 'markyudt' ); ?></p>
				<a class="error-404__home-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to home', 'markyudt' ); ?>
				</a>
			</div><!-- .error-404__content -->

		</section><!-- .error-404 -->

	</main><!-- #primary -->

<?php
get_footer();
