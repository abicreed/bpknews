<?php get_header(); ?>
<main id="main-content" class="bpk-container">
<div class="bpk-columns">
<section class="bpk-section bpk-archive-section">
<?php if (have_posts()) : $author=get_queried_object(); ?>
<section class="bpk-author-profile">
    <?php echo get_avatar($author->ID,100); ?>
    <div><h1><?php echo esc_html($author->display_name); ?></h1>
    <?php if ($author->description) : ?><p><?php echo esc_html($author->description); ?></p><?php endif; ?></div>
</section>
<h2 class="bpk-section-heading">लेखकका समाचार</h2>
<div class="bpk-archive-list">
<?php while(have_posts()):the_post(); ?>
<article class="bpk-archive-card"><a href="<?php the_permalink(); ?>"><?php bpk_news_image(); ?></a>
<div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php bpk_news_meta(); ?><p><?php the_excerpt(); ?></p></div></article>
<?php endwhile; ?>
</div>
<div class="bpk-pagination"><?php the_posts_pagination(array('prev_text'=>'← अघिल्लो','next_text'=>'अर्को →')); ?></div>
<?php else: ?><p>यो लेखकका समाचार उपलब्ध छैनन्।</p><?php endif; ?>
</section>
<?php get_sidebar(); ?>
</div></main>
<?php get_footer(); ?>
