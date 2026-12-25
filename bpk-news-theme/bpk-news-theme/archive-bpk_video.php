<?php get_header(); ?>
<main id="main-content" class="bpk-container">
<section class="bpk-section bpk-archive-section">
<h1 class="bpk-archive-title">भिडियो समाचार</h1>
<div class="bpk-grid bpk-card-grid">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article class="bpk-news-card"><a href="<?php the_permalink(); ?>"><?php bpk_news_image(); ?></a>
<div class="bpk-news-card-body"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php bpk_news_meta(); ?></div></article>
<?php endwhile; else: ?><p>हाललाई सामग्री उपलब्ध छैन।</p><?php endif; ?>
</div>
<div class="bpk-pagination"><?php the_posts_pagination(array('prev_text'=>'← अघिल्लो','next_text'=>'अर्को →')); ?></div>
</section></main>
<?php get_footer(); ?>
