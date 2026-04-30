<section id="work" class="section-work">
	<div class="container">

		<h2 class="section-title">My <strong>Work</strong></h2>
		<p class="section-intro">I build compelling websites and marketing materials that
			communicate brand identity and engage audiences across digital and print platforms.</p>

		<?php
		$project_types = markyudt_get_project_types();

		if (! is_wp_error($project_types) && ! empty($project_types)) :
			foreach ($project_types as $type) :

				// Query projects for this type
				$projects = new WP_Query(array(
					'post_type'      => 'project',
					'posts_per_page' => -1,
					'tax_query'      => array(
						array(
							'taxonomy' => 'project_type',
							'field'    => 'term_id',
							'terms'    => $type->term_id,
						),
					),
				));

				// Skip empty groups
				if (! $projects->have_posts()) {
					wp_reset_postdata();
					continue;
				}

				$total    = $projects->post_count;
				$show_max = 4; // Cards visible before "view more"
				$has_more = $total > $show_max;
		?>

				<div class="work-group expandable-sections"
					id="group-<?php echo esc_attr($type->slug); ?>">

					<h3 class="work-group__label"><?php echo esc_html($type->name); ?></h3>

					<div class="work-grid">
						<?php
						$count = 0;
						while ($projects->have_posts()) : $projects->the_post();
							$count++;
							$hidden = $has_more && $count > $show_max;

							$vimeo_id  = get_field('vimeo_id');
							$has_vimeo = ! empty($vimeo_id);
						?>
							<article class="project-card<?php echo $hidden ? ' project-card--hidden' : ''; ?><?php echo $has_vimeo ? ' project-card--video' : ''; ?>">

								<?php if ($has_vimeo) : ?>

									<button type="button"
										class="project-card__link project-card__trigger"
										data-vimeo-id="<?php echo esc_attr($vimeo_id); ?>"
										aria-label="Play <?php echo esc_attr(get_the_title()); ?>">
										<?php if (has_post_thumbnail()) : ?>
											<div class="project-card__image">
												<?php the_post_thumbnail('large', array('class' => 'project-card__thumb')); ?>
												<div class="project-card__overlay">
													<span class="project-card__play" aria-hidden="true">
														<svg viewBox="0 0 24 24" fill="currentColor">
															<path d="M8 5v14l11-7z" />
														</svg>
													</span>
												</div>
											</div>
										<?php endif; ?>
										<h4 class="project-card__title"><?php the_title(); ?></h4>
									</button>

								<?php else : ?>

									<a href="<?php the_permalink(); ?>" class="project-card__link">
										<?php if (has_post_thumbnail()) : ?>
											<div class="project-card__image">
												<?php the_post_thumbnail('large', array('class' => 'project-card__thumb')); ?>
												<div class="project-card__overlay">
													<span>click to view</span>
												</div>
											</div>
										<?php endif; ?>
										<h4 class="project-card__title"><?php the_title(); ?></h4>
									</a>

								<?php endif; ?>

							</article>

						<?php endwhile;
						wp_reset_postdata(); ?>
					</div><!-- .work-grid -->

					<?php if ($has_more) : ?>
						<div class="work-group__more">
							<button class="show-more-btn"
								data-group="group-<?php echo esc_attr($type->slug); ?>">
								View More
							</button>
						</div>
					<?php endif; ?>

				</div><!-- .work-group -->

		<?php
			endforeach;
		endif;
		?>

	</div><!-- .container -->
</section>