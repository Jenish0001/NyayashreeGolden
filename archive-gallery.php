<?php get_header(); ?>

<main id="primary">

    <section class="page-hero">
        <div class="container">

            <span class="section-label">
                Our Gallery
            </span>

            <h1 class="section-heading">
                Gallery
            </h1>

            <div class="gold-line"></div>

            <p class="section-sub">
                Explore moments from legal seminars, client engagements, workshops,
                and events conducted by Nyayashree Legal Services.
            </p>

        </div>
    </section>

    <section class="gallery">
        <div class="container">

            <div class="gallery-grid">

                <?php if (have_posts()): ?>

                    <?php while (have_posts()):
                        the_post(); ?>

                        <?php
                        $gallery_photos = get_field('gallery_photos');
                        $short_description = get_field('short_description');

                        // Count photos in this album
                        $photo_count = is_array($gallery_photos)
                            ? count($gallery_photos)
                            : 0;
                        ?>

                        <article class="gallery-card reveal">

                            <a href="<?php the_permalink(); ?>" class="gallery-card-link">

                                <div class="gallery-img">

                                    <?php if (has_post_thumbnail()): ?>

                                        <?php
                                        the_post_thumbnail(
                                            'large',
                                            array(
                                                'loading' => 'lazy',
                                                'alt' => esc_attr(get_the_title())
                                            )
                                        );
                                        ?>

                                    <?php endif; ?>

                                </div>

                                <div class="gallery-body">

                                    <h3 class="gallery-title">
                                        <?php the_title(); ?>
                                    </h3>

                                    <?php if ($short_description): ?>

                                        <p class="gallery-description">
                                            <?php echo esc_html($short_description); ?>
                                        </p>

                                    <?php endif; ?>

                                    <div class="gallery-meta">


                                        <?php if ($photo_count > 0): ?>

                                            <span class="gallery-view">
                                                <?php echo esc_html($photo_count); ?>
                                                <?php echo $photo_count === 1 ? 'Photo' : 'Photos'; ?>
                                                &rarr;
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </a>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p class="section-sub">
                        No gallery albums are currently available.
                    </p>

                <?php endif; ?>

            </div>

            <?php if ($wp_query->max_num_pages > 1): ?>

                <div class="pagination">

                    <?php
                    echo paginate_links(array(
                        'total' => $wp_query->max_num_pages,
                        'current' => max(1, get_query_var('paged')),
                        'mid_size' => 2,
                        'prev_text' => '&laquo; Previous',
                        'next_text' => 'Next &raquo;',
                    ));
                    ?>

                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>