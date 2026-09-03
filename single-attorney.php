<?php get_header(); ?>

<main id="primary" class="attorney-cv-page">

    <?php if (have_posts()): ?>

        <?php while (have_posts()):
            the_post(); ?>

            <?php
            $professional_summary = get_field('professional_summary');
            $academic_qualifications = get_field('academic_qualifications');
            $legal_practice = get_field('legal_practice_&_affiliations');
            $training_certification = get_field('training_&_certification');
            $resource_engagements = get_field('resource_person_engagements');
            $awards_recognition = get_field('awards_&_recognition');
            $international_travel = get_field('international_travel');
            $cv_publications = get_field('publications');
            ?>

            <!-- CV HEADER -->
            <section class="attorney-cv-header">

                <div class="container">

                    <div class="attorney-cv-header-inner">

                        <div class="attorney-cv-photo">

                            <?php if (has_post_thumbnail()): ?>

                                <?php
                                the_post_thumbnail(
                                    'large',
                                    array(
                                        'alt' => esc_attr(get_the_title())
                                    )
                                );
                                ?>

                            <?php endif; ?>

                        </div>

                        <div class="attorney-cv-intro">

                            <span class="section-label">
                                Curriculum Vitae
                            </span>

                            <h1 class="attorney-cv-name">
                                <?php the_title(); ?>
                            </h1>

                            <p class="attorney-cv-position">
                                Founder &amp; Advocate
                            </p>

                            <p class="attorney-cv-firm">
                                Nyayashree Legal Service and Research Centre
                            </p>

                            <p class="attorney-cv-location">
                                Kathmandu, Nepal
                            </p>

                        </div>

                    </div>

                </div>

            </section>


            <!-- CV CONTENT -->
            <section class="attorney-cv-content">

                <div class="container">

                    <div class="attorney-cv-layout">

                        <article class="attorney-cv-main">


                            <?php if ($professional_summary): ?>

                                <section class="cv-section">

                                    <h2>Professional Summary</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($professional_summary)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                            <?php if ($academic_qualifications): ?>

                                <section class="cv-section">

                                    <h2>Academic Qualifications</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($academic_qualifications)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                            <?php if ($legal_practice): ?>

                                <section class="cv-section">

                                    <h2>Legal Practice &amp; Affiliations</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($legal_practice)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                            <?php if ($training_certification): ?>

                                <section class="cv-section">

                                    <h2>Training &amp; Certification</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($training_certification)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                            <?php if ($resource_engagements): ?>

                                <section class="cv-section">

                                    <h2>Resource Person Engagements</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($resource_engagements)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                            <?php if ($awards_recognition): ?>

                                <section class="cv-section">

                                    <h2>Awards &amp; Recognition</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($awards_recognition)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                            <?php if ($international_travel): ?>

                                <section class="cv-section">

                                    <h2>International Travel</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($international_travel)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                            <?php if ($cv_publications): ?>

                                <section class="cv-section">

                                    <h2>Publications</h2>

                                    <div class="gold-line"></div>

                                    <div class="cv-text">
                                        <?php echo wpautop(esc_html($cv_publications)); ?>
                                    </div>

                                </section>

                            <?php endif; ?>


                        </article>


                        <!-- SIDEBAR -->
                        <aside class="attorney-cv-sidebar">

                            <a href="<?php echo esc_url(home_url('/#attorneys')); ?>" class="btn btn-outline">
                                &larr; Back to Attorneys
                            </a>

                            <div class="cv-sidebar-box">

                                <span class="section-label">
                                    Nyayashree Legal
                                </span>

                                <p>
                                    Legal services, research and advocacy
                                    with integrity and professionalism.
                                </p>

                            </div>

                        </aside>

                    </div>

                </div>

            </section>

        <?php endwhile; ?>

    <?php endif; ?>

</main>

<?php get_footer(); ?>