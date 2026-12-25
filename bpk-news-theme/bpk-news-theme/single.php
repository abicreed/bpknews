<?php
get_header();
?>
<main id="main-content" class="bpk-container">
<?php while (have_posts()) : the_post(); ?>
<header class="bpk-single-header">
    <div class="bpk-breadcrumbs"><a href="<?php echo esc_url(home_url('/')); ?>">गृहपृष्ठ</a> › <?php if (get_post_type()==='post') the_category(' › '); else echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?></div>
    <h1 class="bpk-single-title"><?php the_title(); ?></h1>
    <div class="bpk-byline">
        <span class="bpk-author-byline"><?php echo get_avatar(get_the_author_meta('ID'),32); ?> लेखक: <?php the_author_posts_link(); ?></span>
        · प्रकाशित: <?php echo esc_html(get_the_date('j F Y, g:i a')); ?>
        · <?php echo esc_html(bpk_news_reading_time()); ?>
        · <?php echo esc_html(number_format_i18n(bpk_news_views_count(get_the_ID()))); ?> पटक हेरिएको
    </div>
    <?php if (get_the_modified_time('U') > get_the_time('U') + DAY_IN_SECONDS) : ?>
    <p class="bpk-updated-date">अपडेट: <?php echo esc_html(get_the_modified_date('j F Y, g:i a')); ?></p>
    <?php endif; ?>
</header>

<?php if (get_post_type()==='bpk_video') :
    $video_url=get_post_meta(get_the_ID(),'_bpk13_video_url',true);
    if ($video_url) : ?>
    <div class="bpk-video-player"><?php echo wp_oembed_get(esc_url($video_url)); ?></div>
    <?php endif;
endif; ?>

<?php if (has_post_thumbnail()) : ?>
<figure class="bpk-featured-image">
    <?php the_post_thumbnail('full',array('fetchpriority'=>'high','loading'=>'eager','decoding'=>'async')); ?>
    <?php if (get_the_post_thumbnail_caption()) : ?><figcaption class="bpk-meta"><?php the_post_thumbnail_caption(); ?></figcaption><?php endif; ?>
</figure>
<?php endif; ?>

<div class="bpk-single-layout">
<article>
    <div class="bpk-share">
        <a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode(get_permalink()); ?>">Facebook मा शेयर</a>
        <a target="_blank" rel="noopener noreferrer" href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode(get_permalink()); ?>">X मा शेयर</a>
        <a target="_blank" rel="noopener noreferrer" href="https://wa.me/?text=<?php echo rawurlencode(get_the_title().' '.get_permalink()); ?>">WhatsApp</a>
        <button type="button" data-bpk-copy="<?php echo esc_url(get_permalink()); ?>">लिङ्क कपी</button>
        <button type="button" onclick="window.print()">प्रिन्ट</button>
    </div>
    <div class="bpk-entry-content">
        <?php the_content(); wp_link_pages(); ?>
    </div>
    <?php echo do_shortcode('[bpk_ad position="in_article"]'); ?>
    <?php if (is_active_sidebar('bpk-ad-in-content')) dynamic_sidebar('bpk-ad-in-content'); ?>
    <?php if (has_tag()) : ?><div class="bpk-tags"><?php the_tags('ट्याग: ',' ',''); ?></div><?php endif; ?>
    <?php if (get_post_type()==='post') bpk_news_related_posts(); ?>
    <section class="bpk-author-box">
        <?php echo get_avatar(get_the_author_meta('ID'),72); ?>
        <div><strong><?php the_author_posts_link(); ?></strong>
        <?php $bio=get_the_author_meta('description'); if ($bio) : ?><p><?php echo esc_html($bio); ?></p><?php endif; ?>
        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">लेखकका सबै समाचार →</a></div>
    </section>
    <div class="bpk-share"><a href="mailto:?subject=<?php echo rawurlencode(get_the_title()); ?>&body=<?php echo rawurlencode(get_permalink()); ?>">इमेलमार्फत पठाउनुहोस्</a></div>
    <?php the_post_navigation(); ?>
    <?php if (comments_open() || get_comments_number()) comments_template(); ?>
</article>
<?php get_sidebar(); ?>
</div>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
