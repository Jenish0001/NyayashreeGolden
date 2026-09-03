<?php
/**
 * Fallback template.
 *
 * Used for any request WordPress can't match to a more specific
 * template (blog listing, search results, 404s, and any single
 * post/page type that doesn't have its own template file).
 */
get_header();
?>

<main id="primary" class="site-content">

    <section class="page-hero">
        <div class="container">

            <span class="section-label">
                <?php
                if (is_search()) {
                    echo 'Search Results';
                } elseif (is_404()) {
                    echo 'Error 404';
                } elseif (is_singular()) {
                    echo 'Nyayashree Legal';
                } else {
                    echo 'Latest Updates';
                }
                ?>
            </span>

            <h1 class="section-heading">
                <?php
                if (is_search()) {
                    echo 'Search Results for "' . esc_html(get_search_query()) . '"';
                } elseif (is_404()) {
                    echo 'Page Not Found';
                } elseif (is_singular()) {
                    the_title();
                } elseif (is_archive()) {
                    the_archive_title('', '');
                } else {
                    echo 'Latest Updates';
                }
                ?>
            </h1>

            <div class="gold-line"></div>

            <?php if (is_404()): ?>
                <p class="section-sub">
                    The page you're looking for doesn't exist or may have been moved.
                    Head back to the homepage or get in touch with our team.
                </p>
            <?php endif; ?>

        </div>
    </section>

    <section class="generic-content">
        <div class="container">

            <?php if (is_404()): ?>

                <div class="no-results">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-gold">Back to Homepage</a>
                    <a href="<?php echo esc_url(home_url('/#contact')); ?>" class="btn btn-outline">Contact Us</a>
                </div>

            <?php elseif (have_posts()): ?>

                <?php if (is_singular()): ?>

                    <?php while (have_posts()):
                        the_post(); ?>

                        <article <?php post_class('single-article'); ?>>

                            <?php if (has_post_thumbnail()): ?>
                                <div class="single-article-img">
                                    <?php
                                    the_post_thumbnail(
                                        'large',
                                        array(
                                            'loading' => 'lazy',
                                            'alt' => get_the_title()
                                        )
                                    );
                                    ?>
                                </div>
                            <?php endif; ?>

                            <div class="single-article-body">
                                <?php the_content(); ?>
                            </div>

                        </article>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="content-grid">

                        <?php while (have_posts()):
                            the_post(); ?>

                            <article <?php post_class('content-card'); ?>>

                                <?php if (has_post_thumbnail()): ?>
                                    <a href="<?php the_permalink(); ?>" class="content-card-img">
                                        <?php
                                        the_post_thumbnail(
                                            'large',
                                            array(
                                                'loading' => 'lazy',
                                                'alt' => get_the_title()
                                            )
                                        );
                                        ?>
                                    </a>
                                <?php endif; ?>

                                <div class="content-card-body">

                                    <h2 class="content-card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2>

                                    <div class="content-card-excerpt">
                                        <?php the_excerpt(); ?>
                                    </div>

                                    <a href="<?php the_permalink(); ?>" class="service-link">Read More &rarr;</a>

                                </div>

                            </article>

                        <?php endwhile; ?>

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

                <?php endif; ?>

            <?php else: ?>

                <div class="no-results">
                    <p class="section-sub">
                        <?php
                        echo is_search()
                            ? 'No results matched your search. Try different keywords.'
                            : 'Nothing to show here yet.';
                        ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-gold">Back to Homepage</a>
                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>