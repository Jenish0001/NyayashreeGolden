<?php get_header(); ?>

<main id="primary">

    <?php while (have_posts()):
        the_post(); ?>

        <?php
        $gallery_photos = get_field('gallery_photos');
        $short_description = get_field('short_description');
        $event_date = get_field('event_date');
        ?>

        <!-- Album Header -->
        <section class="page-hero gallery-single-hero">
            <div class="container">

                <span class="section-label">
                    Gallery
                </span>

                <h1 class="section-heading">
                    <?php the_title(); ?>
                </h1>

                <div class="gold-line"></div>

                <?php if ($short_description): ?>

                    <p class="section-sub">
                        <?php echo esc_html($short_description); ?>
                    </p>

                <?php endif; ?>

                <?php if ($event_date): ?>

                    <div class="gallery-single-date">
                        <?php echo esc_html(
                            wp_date('F j, Y', strtotime($event_date))
                        ); ?>
                    </div>

                <?php endif; ?>

            </div>
        </section>


        <!-- Album Photos -->
        <section class="gallery gallery-single">
            <div class="container">

                <?php if (!empty($gallery_photos) && is_array($gallery_photos)): ?>

                    <div class="gallery-photo-grid">

                        <?php foreach ($gallery_photos as $photo): ?>

                            <a href="<?php echo esc_url($photo['url']); ?>" class="gallery-photo">

                                <img src="<?php echo esc_url($photo['sizes']['large']); ?>" alt="<?php echo esc_attr(
                                       $photo['alt'] ?: get_the_title()
                                   ); ?>" loading="lazy">

                            </a>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <p class="section-sub">
                        No photos are available in this album.
                    </p>

                <?php endif; ?>

                <div class="gallery-back">
                    <a href="<?php echo esc_url(get_post_type_archive_link('gallery')); ?>" class="btn btn-outline">
                        &larr; Back to Gallery
                    </a>
                </div>

            </div>
        </section>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>