<?php get_header(); ?>

<main id="primary">

    <section class="page-hero">
        <div class="container">

            <span class="section-label">
                Knowledge Hub
            </span>

            <h1 class="section-heading">
                Publications &amp; Legal Articles
            </h1>

            <div class="gold-line"></div>

            <p class="section-sub">
                Browse our complete collection of legal articles, publications and downloadable resources.
            </p>

        </div>
    </section>
    <section class="publications">
        <div class="container">

            <div class="pub-grid">

                <?php

                $paged = max(1, get_query_var('paged'));

                $publications = new WP_Query(array(
                    'post_type' => 'publication',
                    'posts_per_page' => 9,
                    'paged' => $paged
                ));

                $delay = 0;

                if ($publications->have_posts()):

                    while ($publications->have_posts()):

                        $publications->the_post();

                        $law_type = get_field('law_type');
                        $short_description = get_field('short_description');
                        $publication_date = get_field('publication_date');
                        $pdf_file = get_field('pdf_file');

                        ?>

                        <article class="pub-card reveal <?php echo ($delay > 0) ? 'reveal-delay-' . $delay : ''; ?>" itemscope
                            itemtype="https://schema.org/Article">

                            <div class="pub-img">

                                <?php
                                if (has_post_thumbnail()) {

                                    the_post_thumbnail(
                                        'large',
                                        array(
                                            'loading' => 'lazy',
                                            'itemprop' => 'image',
                                            'alt' => get_the_title()
                                        )
                                    );

                                }
                                ?>

                            </div>

                            <div class="pub-body">

                                <div class="pub-category" itemprop="articleSection">
                                    <?php echo esc_html($law_type); ?>
                                </div>

                                <h3 class="pub-title" itemprop="headline">
                                    <?php the_title(); ?>
                                </h3>

                                <p class="pub-excerpt" itemprop="description">
                                    <?php echo esc_html($short_description); ?>
                                </p>

                                <div class="pub-meta">

                                    <time class="pub-date" itemprop="datePublished">
                                        <?php echo esc_html($publication_date); ?>
                                    </time>

                                    <?php
                                    if ($pdf_file):

                                        $pdf_url = is_array($pdf_file) ? $pdf_file['url'] : $pdf_file;
                                        ?>

                                        <a href="<?php echo esc_url($pdf_url); ?>" class="pub-read" target="_blank" rel="noopener">
                                            Download PDF &rarr;
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </article>

                        <?php

                        $delay += 2;

                    endwhile;

                    wp_reset_postdata();

                endif;

                ?>
            </div>

            <div class="pagination">

                <?php
                echo paginate_links(array(
                    'total' => $publications->max_num_pages,
                    'current' => $paged,
                    'mid_size' => 2,
                    'prev_text' => '&laquo; Previous',
                    'next_text' => 'Next &raquo;',
                ));
                ?>

            </div>

        </div>
    </section>
</main>

<?php get_footer(); ?>