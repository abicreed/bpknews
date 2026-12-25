<?php
if (!defined('ABSPATH')) { exit; }
define('BPK_NEWS_VERSION', '1.3.0');
function bpk_news_setup() {
    load_theme_textdomain('bpk-news', get_template_directory() . '/languages');
    add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('custom-logo', array('height'=>100,'width'=>320,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('responsive-embeds'); add_theme_support('align-wide');
    register_nav_menus(array('primary'=>__('मुख्य मेनु','bpk-news'),'footer'=>__('फुटर मेनु','bpk-news')));
    add_image_size('bpk-lead', 900, 560, true); add_image_size('bpk-card', 520, 330, true);
}
add_action('after_setup_theme','bpk_news_setup');
function bpk_news_assets() {
    wp_enqueue_style('bpk-nepali-font', 'https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700;800;900&display=swap', array(), null);
    wp_enqueue_style('bpk-news-style', get_stylesheet_uri(), array(), BPK_NEWS_VERSION);
    wp_enqueue_script('bpk-news-script', get_template_directory_uri().'/assets/js/theme.js', array(), BPK_NEWS_VERSION, true);
}
add_action('wp_enqueue_scripts','bpk_news_assets');
function bpk_news_widgets() {
    register_sidebar(array('name'=>__('मुख्य साइडबार','bpk-news'),'id'=>'sidebar-1','before_widget'=>'<section id="%1$s" class="widget %2$s">','after_widget'=>'</section>','before_title'=>'<h3 class="widget-title">','after_title'=>'</h3>'));
    foreach (array('top'=>'शीर्ष फुल-विथ विज्ञापन (970×90)','header'=>'हेडर विज्ञापन (728×90)','mobile'=>'मोबाइल शीर्ष विज्ञापन','below-ticker'=>'टिकरमुनि विज्ञापन','below-lead'=>'मुख्य समाचारपछि विज्ञापन','between-sections'=>'सेक्सनबीच विज्ञापन','in-content'=>'समाचार सामग्रीबीच विज्ञापन','sidebar-ad'=>'साइडबार विज्ञापन','footer-ad'=>'फुटर विज्ञापन') as $id=>$name) register_sidebar(array('name'=>$name,'id'=>'bpk-ad-'.$id,'before_widget'=>'<div class="bpk-ad">','after_widget'=>'</div>','before_title'=>'<span class="bpk-ad-label">','after_title'=>'</span>'));
    register_sidebar(array('name'=>'फुटर क्षेत्र १','id'=>'footer-1','before_widget'=>'<section class="widget">','after_widget'=>'</section>','before_title'=>'<h3>','after_title'=>'</h3>'));
    register_sidebar(array('name'=>'फुटर क्षेत्र २','id'=>'footer-2','before_widget'=>'<section class="widget">','after_widget'=>'</section>','before_title'=>'<h3>','after_title'=>'</h3>'));
}
add_action('widgets_init','bpk_news_widgets');
function bpk_news_customize($wp_customize) {
    $wp_customize->add_section('bpk_news_options',array('title'=>'BPK News Settings','priority'=>30));
    $settings=array(
      'bpk_tagline'=>array('ट्यागलाइन','सत्य, निष्पक्षता र विश्वसनीय समाचार'),
      'bpk_breaking_label'=>array('ब्रेकिङ समाचार लेबल','ब्रेकिङ समाचार'),
      'bpk_footer_company'=>array('प्रकाशक / सञ्चालक','मिनिमाउन्टेन पब्लिकेशन प्रा. लि.'),
      'bpk_footer_credit'=>array('वेबसाइट निर्माण क्रेडिट','नयन भट्टराई'),
      'bpk_footer_credit_url'=>array('क्रेडिट वेबसाइट','https://nayanbhattarai.info.np'),
      'bpk_primary_color'=>array('मुख्य रङ','#1557A0')
    );
    foreach($settings as $key=>$data){$wp_customize->add_setting($key,array('default'=>$data[1],'sanitize_callback'=>$key==='bpk_primary_color'?'sanitize_hex_color':'sanitize_text_field'));$wp_customize->add_control($key,array('label'=>$data[0],'section'=>'bpk_news_options','type'=>'text'));}
}
add_action('customize_register','bpk_news_customize');
function bpk_news_custom_css(){ $c=get_theme_mod('bpk_primary_color','#1557A0'); if(!preg_match('/^#[0-9a-fA-F]{6}$/',$c))$c='#1557A0'; echo '<style>:root{--bpk-blue:'.esc_attr($c).';}</style>'; }
add_action('wp_head','bpk_news_custom_css',20);
function bpk_news_excerpt($length){return 24;} add_filter('excerpt_length','bpk_news_excerpt');
function bpk_news_meta(){ echo '<span class="bpk-meta">'; echo esc_html(get_the_date()); if(get_the_author()) echo ' · '.esc_html(get_the_author()); echo '</span>'; }
function bpk_news_image($size='bpk-card'){ if(has_post_thumbnail()) the_post_thumbnail($size,array('loading'=>'lazy')); else echo '<div class="bpk-empty-image">बाघपानी खबर</div>'; }
function bpk_news_posts_by_category($category_id,$count=4,$exclude=array()) { return new WP_Query(array('cat'=>absint($category_id),'posts_per_page'=>absint($count),'post__not_in'=>$exclude,'ignore_sticky_posts'=>true)); }
function bpk_news_category_section($category_id,$title='',$count=4){$category=get_category($category_id);if(!$category||is_wp_error($category))return;$q=bpk_news_posts_by_category($category_id,$count);if(!$q->have_posts())return;?><section class="bpk-section bpk-container"><div class="bpk-section-heading"><h2><?php echo esc_html($title?:$category->name);?></h2><a href="<?php echo esc_url(get_category_link($category_id));?>">सबै समाचार →</a></div><div class="bpk-grid bpk-card-grid"><?php while($q->have_posts()):$q->the_post();?><article class="bpk-news-card"><a href="<?php the_permalink();?>"><?php bpk_news_image();?></a><div class="bpk-news-card-body"><h3><a href="<?php the_permalink();?>"><?php the_title();?></a></h3><?php bpk_news_meta();?></div></article><?php endwhile;?></div></section><?php wp_reset_postdata();}

// BPK News 1.2 utilities: lightweight reading time, view counter and related stories.
function bpk_news_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $plain = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags(strip_shortcodes($content))));
    $words = $plain === '' ? 0 : count(preg_split('/\s+/u', $plain));
    $minutes = max(1, (int) ceil($words / 180));
    return sprintf('%d मिनेट पढ्ने समय', $minutes);
}
function bpk_news_views_count($post_id) { return max(0, (int) get_post_meta($post_id, '_bpk_news_views', true)); }
function bpk_news_track_views() {
    if (!is_singular('post') || is_preview() || is_admin()) return;
    $id = get_queried_object_id();
    if (!$id) return;
    $views = bpk_news_views_count($id);
    update_post_meta($id, '_bpk_news_views', $views + 1);
}

add_action('after_setup_theme', function () {

    register_nav_menus(array(
        'footer-1' => 'Footer 1 - समाचार',
        'footer-2' => 'Footer 2 - बिजनेस',
        'footer-3' => 'Footer 3 - खेलकुद लाइभ',
        'footer-4' => 'Footer 4 - सूची',
        'footer-5' => 'Footer 5 - विशेष श्रृंखला',
        'footer-6' => 'Footer 6 - अन्य',
    ));

});

// BPK 1.3 view tracking is registered in inc/bpk13-features.php.
function bpk_news_related_posts() {
    $cats = wp_get_post_categories(get_the_ID());
    if (!$cats) return;
    $q = new WP_Query(array('category__in'=>$cats,'post__not_in'=>array(get_the_ID()),'posts_per_page'=>4,'ignore_sticky_posts'=>true,'no_found_rows'=>true));
    if (!$q->have_posts()) return;
    echo '<section class="bpk-related"><h2>सम्बन्धित समाचार</h2><div class="bpk-related-grid">';
    while ($q->have_posts()) { $q->the_post(); echo '<article><a href="'.esc_url(get_permalink()).'">'; if (has_post_thumbnail()) the_post_thumbnail('bpk-card',array('loading'=>'lazy')); echo '<span>'.esc_html(get_the_title()).'</span></a></article>'; }
    echo '</div></section>'; wp_reset_postdata();
}


require_once get_template_directory() . '/inc/bpk13-features.php';
