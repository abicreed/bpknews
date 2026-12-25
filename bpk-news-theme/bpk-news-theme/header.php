
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main-content">
    मुख्य सामग्रीमा जानुहोस्
</a>

<!-- TOP DATE AND TIME BAR -->
<div class="bpk-topbar">
    <div class="bpk-container bpk-topbar-inner">

        <div class="bpk-date-time">
            <span class="bpk-date-label">आज</span>

            <time
                class="bpk-nepali-date"
                data-bpk-date
                datetime="<?php echo esc_attr(wp_date('c')); ?>"
            >
                <?php echo esc_html(wp_date('l, j F Y')); ?>
            </time>

            <span class="bpk-date-calendar" data-bpk-calendar>
                ई.सं.
            </span>

            <span
                class="bpk-top-clock"
                data-bpk-clock
                aria-label="नेपालको स्थानीय समय"
            ></span>
        </div>

        <span class="bpk-topbar-right">
            सत्य, निष्पक्षता र विश्वसनीय समाचार
        </span>

    </div>
</div>


<!-- TOP ADVERTISEMENT -->
<?php if (is_active_sidebar('bpk-ad-top') || (function_exists('bpk13_has_ad') && bpk13_has_ad('header'))) : ?>
    <div class="bpk-container bpk-ad bpk-top-ad">
        <?php dynamic_sidebar('bpk-ad-top'); ?>
        <?php echo do_shortcode('[bpk_ad position="header"]'); ?>
    </div>
<?php endif; ?>


<!-- WEBSITE MASTHEAD -->
<header class="bpk-masthead">
    <div class="bpk-container bpk-masthead-inner">

        <div class="bpk-brand bpk-logo-only">

            <?php if (has_custom_logo()) : ?>

                <?php echo get_custom_logo(); ?>

            <?php else : ?>

                <a
                    class="bpk-logo-link"
                    href="<?php echo esc_url(home_url('/')); ?>"
                    rel="home"
                    aria-label="बाघपानी खबर गृहपृष्ठ"
                >
                    <span class="bpk-logo-missing">
                        Appearance → Customize → Site Identity मा लोगो राख्नुहोस्
                    </span>
                </a>

            <?php endif; ?>

        </div>

        <!-- HEADER ADVERTISEMENT -->
        <?php if (is_active_sidebar('bpk-ad-header')) : ?>
            <div class="bpk-head-ad">
                <?php dynamic_sidebar('bpk-ad-header'); ?>
            </div>
        <?php endif; ?>

    </div>
</header>


<!-- MAIN NAVIGATION -->
<nav class="bpk-nav-wrap" aria-label="मुख्य नेभिगेसन">

    <div class="bpk-container bpk-nav-inner">

        <!-- MOBILE MENU -->
        <button
            type="button"
            class="bpk-mobile-toggle"
            aria-expanded="false"
            aria-controls="bpk-primary-menu"
            aria-label="मेनु खोल्नुहोस्"
        >
            ☰ <span>मेनु</span>
        </button>


        <!-- HOME BUTTON -->
        <a
            class="bpk-home-link"
            href="<?php echo esc_url(home_url('/')); ?>"
            aria-label="गृहपृष्ठ"
        >
            ⌂
        </a>


        <!-- WORDPRESS MENU -->
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_id'        => 'bpk-primary-menu',
            'menu_class'     => 'bpk-menu',
            'fallback_cb'    => false,
            'depth'          => 2,
        ));
        ?>


        <!-- LATEST NEWS BUTTON -->
        <button
            type="button"
            class="bpk-trend-toggle"
            aria-expanded="false"
            aria-controls="bpk-trending-drawer"
        >
            पछिल्ला
        </button>


        <!-- SEARCH BUTTON -->
        <button
            type="button"
            class="bpk-search-toggle"
            aria-expanded="false"
            aria-controls="bpk-search-panel"
            aria-label="खोज्नुहोस्"
        >
            ⌕
        </button>

    </div>


    <!-- SEARCH PANEL: HIDDEN BY DEFAULT -->
    <div
        class="bpk-search-form"
        id="bpk-search-panel"
        aria-hidden="true"
        hidden
    >
        <div class="bpk-container">
            <?php get_search_form(); ?>
        </div>
    </div>

</nav>


<!-- LATEST NEWS DRAWER -->
<?php
$bpk_latest_query = new WP_Query(array(
    'post_type'              => 'post',
    'post_status'            => 'publish',
    'posts_per_page'         => 7,
    'ignore_sticky_posts'    => true,
    'no_found_rows'          => true,
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
));
?>

<?php if ($bpk_latest_query->have_posts()) : ?>

    <section
        class="bpk-trending-drawer"
        id="bpk-trending-drawer"
        aria-hidden="true"
        aria-label="पछिल्ला समाचार"
    >

        <div class="bpk-container">

            <div class="bpk-drawer-heading">
                <h2>पछिल्ला समाचार</h2>

                <button
                    type="button"
                    class="bpk-drawer-close"
                    aria-label="बन्द गर्नुहोस्"
                >
                    ×
                </button>
            </div>

            <ol>

                <?php while ($bpk_latest_query->have_posts()) : ?>
                    <?php $bpk_latest_query->the_post(); ?>

                    <li>
                        <a href="<?php echo esc_url(get_permalink()); ?>">

                            <?php if (has_post_thumbnail()) : ?>

                                <?php
                                the_post_thumbnail(
                                    'thumbnail',
                                    array(
                                        'loading' => 'lazy',
                                        'alt'     => esc_attr(get_the_title()),
                                    )
                                );
                                ?>

                            <?php endif; ?>

                            <span>
                                <?php echo esc_html(get_the_title()); ?>
                            </span>

                        </a>
                    </li>

                <?php endwhile; ?>

            </ol>

        </div>

    </section>

<?php endif; ?>

<?php
wp_reset_postdata();
?>


<!-- READING PROGRESS BAR -->
<div
    class="bpk-reading-progress"
    data-bpk-progress
    aria-hidden="true"
></div>

