<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>

    <?php
    $layout         = get_field('project_layout') ?: 'default';
    $overview       = get_field('project_overview');
    $year           = get_field('project_year');
    $category       = get_field('project_category');
    $tags           = get_field('project_tags');
    $url            = get_field('live_site_url');
    $hero_image     = get_field('project_hero_image');
    $video          = get_field('project_video');
    $page_hero_bg   = get_field('page_hero_bg');

    // Default layout — slider images
    $gallery = array_filter(array(
        get_field('slider_image_1'),
        get_field('slider_image_2'),
        get_field('slider_image_3'),
        get_field('slider_image_4'),
        get_field('slider_image_5'),
        get_field('slider_image_6'),
        get_field('slider_image_7'),
    ));

    // Gallery layout — grid images
    $gallery_images = array();
    if ($layout === 'gallery') {
        for ($i = 1; $i <= 12; $i++) {
            $img = get_field('gallery_image_' . $i);
            if ($img) $gallery_images[] = $img;
        }
    }

    // Brands layout — logo + description pairs
    $brands = array();
    if ($layout === 'brands') {
        for ($i = 1; $i <= 12; $i++) {
            $logo = get_field('brand_logo_' . $i);
            $desc = get_field('brand_description_' . $i);
            if ($logo && $desc) {
                $brands[] = array('logo' => $logo, 'description' => $desc);
            }
        }
    }
    ?>

    <!-- ── Hero ─────────────────────────────────────────────── -->
    <section class="project-hero">

        <?php if ($page_hero_bg) : ?>
            <div class="project-hero__bg">
                <img src="<?php echo esc_url($page_hero_bg['url']); ?>"
                    alt="<?php echo esc_attr($page_hero_bg['alt']); ?>">
            </div>
        <?php elseif (has_post_thumbnail()) : ?>
            <div class="project-hero__bg">
                <?php the_post_thumbnail('full'); ?>
            </div>
        <?php endif; ?>

        <div class="project-hero__content">
            <a href="<?php echo esc_url(home_url('/#work')); ?>" class="project-hero__back">
                ← My Work
            </a>
            <h1 class="project-hero__title"><?php the_title(); ?></h1>
        </div>

    </section>

    <!-- ── Content scrolls over hero ────────────────────────── -->
    <div class="project-content">

        <section class="project-overview">
            <div class="container">

                <?php if ($overview) : ?>
                    <div class="project-overview__content">
                        <p class="project-overview__label">Project Overview:</p>
                        <div class="project-overview__text">
                            <?php echo wp_kses_post(nl2br($overview)); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="project-meta">

                    <?php if ($year) : ?>
                        <span class="project-meta__item"><?php echo esc_html($year); ?></span>
                    <?php endif; ?>

                    <?php if ($category) :
                        $cats = explode(',', $category);
                        foreach ($cats as $cat) : ?>
                            <span class="project-meta__item"><?php echo esc_html(trim($cat)); ?></span>
                    <?php endforeach;
                    endif; ?>

                    <?php if ($tags) :
                        $tag_list = explode(',', $tags);
                        foreach ($tag_list as $tag) : ?>
                            <span class="project-meta__item"><?php echo esc_html(trim($tag)); ?></span>
                    <?php endforeach;
                    endif; ?>

                    <?php if ($url) : ?>
                        <a href="<?php echo esc_url($url); ?>"
                            class="project-meta__link"
                            target="_blank"
                            rel="noopener noreferrer">
                            View Live Site ↗
                        </a>
                    <?php endif; ?>

                </div>

            </div>
        </section>

        <section class="project-media">
            <div class="container">

                <?php if ($layout === 'gallery' && !empty($gallery_images)) : ?>

                    <!-- ── Gallery Grid Layout ──────────────────── -->
                    <div class="project-media__image-grid">
                        <?php foreach ($gallery_images as $image) : ?>
                            <div class="project-media__image-grid-item">
                                <img src="<?php echo esc_url($image['url']); ?>"
                                    alt="<?php echo esc_attr($image['alt']); ?>"
                                    loading="lazy" decoding="async">
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php elseif ($layout === 'brands' && !empty($brands)) : ?>

                    <!-- ── Brands List Layout ───────────────────── -->
                    <div class="project-media__brands">
                        <?php foreach ($brands as $brand) : ?>
                            <div class="project-media__brand-row">
                                <div class="project-media__brand-logo">
                                    <img src="<?php echo esc_url($brand['logo']['url']); ?>"
                                        alt="<?php echo esc_attr($brand['logo']['alt']); ?>"
                                        loading="lazy" decoding="async">
                                </div>
                                <div class="project-media__brand-desc">
                                    <?php echo wp_kses_post(nl2br($brand['description'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php else : ?>

                    <!-- ── Default Layout ───────────────────────── -->
                    <?php if ($video) :
                        $video_url = is_array($video) ? $video['url'] : $video;
                    ?>
                        <div class="project-media__video">
                            <video autoplay muted loop playsinline>
                                <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                            </video>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($gallery)) : ?>
                        <div class="project-media__gallery">
                            <div class="project-media__gallery-track">
                                <?php foreach ($gallery as $image) : ?>
                                    <div class="project-media__gallery-item">
                                        <img src="<?php echo esc_url($image['url']); ?>"
                                            alt="<?php echo esc_attr($image['alt']); ?>"
                                            loading="lazy" decoding="async">
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($gallery) > 3) : ?>
                                    <?php foreach ($gallery as $image) : ?>
                                        <div class="project-media__gallery-item">
                                            <img src="<?php echo esc_url($image['url']); ?>"
                                                alt="<?php echo esc_attr($image['alt']); ?>"
                                                loading="lazy" decoding="async">
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($hero_image) : ?>
                        <div class="project-media__hero-image">
                            <img src="<?php echo esc_url($hero_image['url']); ?>"
                                alt="<?php echo esc_attr($hero_image['alt']); ?>"
                                loading="lazy" decoding="async">
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

            </div>
        </section>

    </div><!-- .project-content -->

<?php endwhile; ?>

<?php get_footer(); ?>