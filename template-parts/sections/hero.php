<section id="hero" class="section-hero">

	<div class="container">
		<h1 class="hero__headline">
			Crafting <strong>Digital Experiences</strong><br>
			for Distinguished Brands
		</h1>
		<p class="hero__subhead">
			As an Orlando-based designer/developer with 10+ years of experience working with industry leaders like Hard Rock, Earl Enterprises, SharkNinja, and Fujifilm I bring together art, business, and technology to create compelling digital solutions. From design thinking to technical implementation to operational excellence.
		</p>
		<div class="hero-logos">
			<div class="hero-logos__bg"></div>
			<div class="hero-logos__carousel">
				<?php
				$uploads = content_url('uploads/');
				$logos = array(
					array('file' => 'seaside-on-the-pier-shadow.webp', 'alt' => 'Seaside on the Pier'),
					array('file' => 'mixology101-shadow.webp',         'alt' => 'Mixology 101'),
					array('file' => 'hard-rock-shadow.webp',           'alt' => 'Hard Rock'),
					array('file' => 'nyy-steak-shadow.webp',           'alt' => 'NYY Steak'),
					array('file' => 'planet-hollywood-shadow.webp',    'alt' => 'Planet Hollywood'),
					array('file' => 'buca-di-beppo-shadow.webp',       'alt' => 'Buca di Beppo'),
					array('file' => 'earl-of-sandwich-r-shadow.webp',  'alt' => 'Earl of Sandwich'),
					array('file' => 'bertuccis-shadow.webp',           'alt' => 'Bertuccis'),
					array('file' => 'chicken-guy-shadow.webp',         'alt' => 'Chicken Guy'),
					array('file' => 'cafe-hollywood-shadow.webp',      'alt' => 'Cafe Hollywood'),
					array('file' => 'tequila-taqueria-shadow.webp',    'alt' => 'Tequila Taqueria'),
				);
				foreach ($logos as $index => $logo) : ?>
					<div class="hero-logos__slide<?php echo $index === 0 ? ' is-active' : ''; ?>">
						<img src="<?php echo esc_url($uploads . $logo['file']); ?>"
							alt="<?php echo esc_attr($logo['alt']); ?>"
							decoding="async"
							loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>">
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

</section><!-- #hero -->