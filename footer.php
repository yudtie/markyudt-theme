</main><!-- #primary -->

<footer class="site-footer">
	<div class="container">

		<!-- <div class="footer__top">

			<div class="footer__brand">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo">
					Mark <strong>Yudt</strong>
				</a>
				<p class="footer__tagline">Crafting digital experiences for distinguished brands.</p>
			</div>

			<nav class="footer__nav">
				<a href="/#about">About Me</a>
				<a href="/#work">My Work</a>
				<a href="/#testimonials">Testimonials</a>
				<a href="/#contact">Let's Connect</a>
			</nav>

			<div class="footer__social">
				<a href="https://www.linkedin.com/in/markyudt/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
						<path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
					</svg>
				</a>
			</div>

		</div> -->

		<div class="footer__bottom">
			<p>&copy; <?php echo esc_html( wp_date('Y') ); ?> Mark Yudt &mdash; Website Management Specialist</p>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>

<div class="vimeo-lightbox" id="vimeo-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Video player">
	<button type="button" class="vimeo-lightbox__close" aria-label="Close video">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
			<line x1="18" y1="6" x2="6" y2="18" />
			<line x1="6" y1="6" x2="18" y2="18" />
		</svg>
	</button>
	<div class="vimeo-lightbox__frame">
		<div class="vimeo-lightbox__embed"></div>
	</div>
</div>

</body>

</html>