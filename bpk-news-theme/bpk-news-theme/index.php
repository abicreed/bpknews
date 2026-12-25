
<?php
/**
 * Bagh Pani Khabar - Newspaper Homepage
 * Online newspaper-inspired original layout.
 */

get_header();
?>

<main id="main-content" class="bpk-container">

<?php if (is_front_page() || is_home()) : ?>

    <!-- BPK 1.3 Advanced Breaking News Ticker -->
    <?php echo do_shortcode('[bpk_breaking_ticker]'); ?>

    <!-- Advertisement -->
    <?php if (is_active_sidebar('bpk-ad-below-ticker') || (function_exists('bpk13_has_ad') && bpk13_has_ad('below_ticker'))) : ?>

        <div class="bpk-ad bpk-ad-below-ticker">
            <?php dynamic_sidebar('bpk-ad-below-ticker'); ?>
            <?php echo do_shortcode('[bpk_ad position="below_ticker"]'); ?>
        </div>

    <?php endif; ?>


    <!-- Main Headlines -->
    <?php

    $bpk_excluded_ids = array();

    $bpk_lead = new WP_Query(array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 1,
        'ignore_sticky_posts' => false,
        'no_found_rows'       => true,
    ));

    ?>

    <?php if ($bpk_lead->have_posts()) : ?>

        <section class="bpk-section bpk-main-headlines">

            <div class="bpk-section-heading">

                <h2>मुख्य समाचार</h2>

                <span>आजका प्रमुख खबर</span>

            </div>


            <div class="bpk-grid bpk-lead-grid">

                <!-- Lead Story -->
                <div class="bpk-lead-column">

                    <?php
                    $bpk_lead->the_post();

                    $bpk_lead_id = get_the_ID();

                    $bpk_excluded_ids[] = $bpk_lead_id;
                    ?>

                    <article class="bpk-lead-card">

                        <a href="<?php echo esc_url(get_permalink()); ?>">

                            <?php if (has_post_thumbnail()) : ?>

                                <?php
                                the_post_thumbnail(
                                    'bpk-lead',
                                    array(
                                        'fetchpriority' => 'high',
                                        'loading'       => 'eager',
                                        'decoding'      => 'async',
                                    )
                                );
                                ?>

                            <?php else : ?>

                                <div class="bpk-empty-image"></div>

                            <?php endif; ?>

                            <div class="bpk-lead-overlay">

                                <span class="bpk-cat-label">

                                    <?php
                                    $bpk_categories = get_the_category();

                                    if (!empty($bpk_categories)) {
                                        echo esc_html($bpk_categories[0]->name);
                                    }
                                    ?>

                                </span>

                                <h2>
                                    <?php echo esc_html(get_the_title()); ?>
                                </h2>

                                <?php bpk_news_meta(); ?>

                            </div>

                        </a>

                    </article>

                </div>


                <!-- Supporting Headlines -->
                <div class="bpk-side-leads">

                    <?php
                    $bpk_side = new WP_Query(array(
                        'post_type'           => 'post',
                        'post_status'         => 'publish',
                        'posts_per_page'      => 4,
                        'post__not_in'        => $bpk_excluded_ids,
                        'ignore_sticky_posts' => true,
                        'no_found_rows'       => true,
                    ));
                    ?>

                    <?php while ($bpk_side->have_posts()) : ?>

                        <?php
                        $bpk_side->the_post();

                        $bpk_excluded_ids[] = get_the_ID();
                        ?>

                        <article class="bpk-horizontal-card">

                            <a href="<?php echo esc_url(get_permalink()); ?>">
                                <?php bpk_news_image(); ?>
                            </a>

                            <div>

                                <span class="bpk-mini-category">

                                    <?php
                                    $bpk_categories = get_the_category();

                                    if (!empty($bpk_categories)) {
                                        echo esc_html($bpk_categories[0]->name);
                                    }
                                    ?>

                                </span>

                                <h3>
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php echo esc_html(get_the_title()); ?>
                                    </a>
                                </h3>

                                <?php bpk_news_meta(); ?>

                            </div>

                        </article>

                    <?php endwhile; ?>

                    <?php wp_reset_postdata(); ?>

                </div>

            </div>

        </section>

    <?php endif; ?>

    <?php wp_reset_postdata(); ?>


    <!-- Advertisement After Headlines -->
    <?php if (is_active_sidebar('bpk-ad-below-lead') || (function_exists('bpk13_has_ad') && bpk13_has_ad('below_lead'))) : ?>

        <div class="bpk-ad bpk-ad-below-lead">
            <?php dynamic_sidebar('bpk-ad-below-lead'); ?>
            <?php echo do_shortcode('[bpk_ad position="below_lead"]'); ?>
        </div>

    <?php endif; ?>


    <!-- Latest News -->
    <?php if (!function_exists('bpk13_enabled') || bpk13_enabled('homepage_latest')) : ?>
    <?php

    $bpk_latest = new WP_Query(array(
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 8,
        'post__not_in'        => $bpk_excluded_ids,
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ));

    ?>

    <?php if ($bpk_latest->have_posts()) : ?>

        <section class="bpk-section bpk-latest-strip">

            <div class="bpk-section-heading">

                <h2>ताजा समाचार</h2>

                <span>हालै प्रकाशित समाचारहरू</span>

            </div>


            <div class="bpk-grid bpk-card-grid">

                <?php while ($bpk_latest->have_posts()) : ?>

                    <?php
                    $bpk_latest->the_post();

                    $bpk_excluded_ids[] = get_the_ID();
                    ?>

                    <article class="bpk-news-card">

                        <a href="<?php echo esc_url(get_permalink()); ?>">
                            <?php bpk_news_image(); ?>
                        </a>

                        <div class="bpk-news-card-body">

                            <span class="bpk-mini-category">

                                <?php
                                $bpk_categories = get_the_category();

                                if (!empty($bpk_categories)) {
                                    echo esc_html($bpk_categories[0]->name);
                                }
                                ?>

                            </span>

                            <h3>
                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                    <?php echo esc_html(get_the_title()); ?>
                                </a>
                            </h3>

                            <?php bpk_news_meta(); ?>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

        </section>

    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
    <?php endif; ?>

    <!-- Most Read and Weekly Trending -->
    <?php if (function_exists('bpk13_render_popular')) { bpk13_render_popular(); } ?>
    <?php if (function_exists('bpk13_enabled') && bpk13_enabled('trending_enabled')) echo do_shortcode('[bpk_trending]'); ?>

    <!-- Video and Photo Sections -->
    <?php echo do_shortcode('[bpk_video_gallery]'); ?>
    <?php echo do_shortcode('[bpk_photo_gallery]'); ?>

    <!-- Advertisement Between Sections -->
    <?php if (is_active_sidebar('bpk-ad-between-sections') || (function_exists('bpk13_has_ad') && bpk13_has_ad('between'))) : ?>

        <div class="bpk-ad bpk-ad-between-sections">
            <?php dynamic_sidebar('bpk-ad-between-sections'); ?>
            <?php echo do_shortcode('[bpk_ad position="between"]'); ?>
        </div>

    <?php endif; ?>


    <!-- Category-wise News Sections -->
    <?php if (!function_exists('bpk13_enabled') || bpk13_enabled('homepage_categories')) : ?>
    <?php

    $bpk_categories = get_categories(array(
        'hide_empty' => true,
        'number'     => 6,
        'orderby'    => 'count',
        'order'      => 'DESC',
    ));

    $bpk_category_count = 0;

    foreach ($bpk_categories as $bpk_category) :

        if (!($bpk_category instanceof WP_Term)) {
            continue;
        }

        bpk_news_category_section(
            $bpk_category->term_id,
            $bpk_category->name,
            4
        );

        $bpk_category_count++;

        // Additional advertisement after every two category sections.
        if (
            $bpk_category_count % 2 === 0 &&
            (is_active_sidebar('bpk-ad-between-sections') || (function_exists('bpk13_has_ad') && bpk13_has_ad('between')))
        ) :

            ?>

            <div class="bpk-ad bpk-ad-between-sections">
                <?php dynamic_sidebar('bpk-ad-between-sections'); ?>
            <?php echo do_shortcode('[bpk_ad position="between"]'); ?>
            </div>

            <?php

        endif;

    endforeach;

    ?>
    <?php endif; ?>

    <!-- Bottom Advertisement -->
    <?php if (is_active_sidebar('bpk-ad-footer-ad') || (function_exists('bpk13_has_ad') && bpk13_has_ad('footer'))) : ?>

        <div class="bpk-bottom-ad">
            <?php dynamic_sidebar('bpk-ad-footer-ad'); ?>
            <?php echo do_shortcode('[bpk_ad position="footer"]'); ?>
        </div>

    <?php endif; ?>


<?php else : ?>


    <!-- Archive, Search and Category Pages -->
    <div class="bpk-columns">

        <section class="bpk-section bpk-archive-section">

            <h1 class="bpk-archive-title">

                <?php
                if (is_search()) {

                    printf(
                        '“%s” का खोज परिणाम',
                        esc_html(get_search_query())
                    );

                } elseif (is_category() || is_tag() || is_tax()) {

                    the_archive_title();

                } elseif (is_author()) {

                    echo 'लेखकका समाचार';

                } elseif (is_date()) {

                    echo 'मितिअनुसार समाचार';

                } else {

                    echo 'सबै समाचार';

                }
                ?>

            </h1>


            <?php if (have_posts()) : ?>

                <div class="bpk-archive-list">

                    <?php while (have_posts()) : ?>

                        <?php the_post(); ?>

                        <article class="bpk-archive-card">

                            <a href="<?php echo esc_url(get_permalink()); ?>">
                                <?php bpk_news_image(); ?>
                            </a>

                            <div>

                                <span class="bpk-mini-category">

                                    <?php
                                    $bpk_categories = get_the_category();

                                    if (!empty($bpk_categories)) {
                                        echo esc_html($bpk_categories[0]->name);
                                    }
                                    ?>

                                </span>

                                <h2>
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php echo esc_html(get_the_title()); ?>
                                    </a>
                                </h2>

                                <?php bpk_news_meta(); ?>

                                <p>
                                    <?php echo esc_html(get_the_excerpt()); ?>
                                </p>

                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>


                <!-- Pagination -->
                <div class="bpk-pagination">

                    <?php
                    the_posts_pagination(array(
                        'mid_size'           => 2,
                        'prev_text'          => '← अघिल्लो',
                        'next_text'          => 'अर्को →',
                        'screen_reader_text' => 'समाचार पृष्ठहरू',
                    ));
                    ?>

                </div>


            <?php else : ?>

                <div class="bpk-no-results">

                    <h2>समाचार भेटिएन।</h2>

                    <p>
                        कृपया अर्को शब्द प्रयोग गरेर खोज्नुहोस्।
                    </p>

                    <?php get_search_form(); ?>

                </div>

            <?php endif; ?>

        </section>


        <!-- Sidebar -->
        <?php get_sidebar(); ?>

    </div>

<?php endif; ?>

</main>

<?php get_footer(); ?>
