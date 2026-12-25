<?php
/**
 * BPK News 1.3 feature layer.
 * Theme-owned presentation and editorial metadata; existing posts remain intact.
 */
if (!defined('ABSPATH')) { exit; }

/* ---------- Defaults and helpers ---------- */
function bpk13_defaults() {
    return array(
        'ticker_enabled' => 1, 'ticker_label' => 'ब्रेकिङ समाचार', 'ticker_count' => 6,
        'popular_enabled' => 1, 'popular_count' => 5, 'popular_title' => 'धेरै पढिएका समाचार', 'trending_enabled' => 1,
        'homepage_latest' => 1, 'homepage_categories' => 1, 'video_enabled' => 1, 'gallery_enabled' => 1,
        'ad_header' => '', 'ad_below_ticker' => '', 'ad_below_lead' => '',
        'ad_between' => '', 'ad_in_article' => '', 'ad_footer' => '',
        'ad_start' => '', 'ad_end' => ''
    );
}
function bpk13_options() {
    return wp_parse_args((array)get_option('bpk13_options', array()), bpk13_defaults());
}
function bpk13_enabled($key) {
    $o = bpk13_options();
    return !empty($o[$key]);
}

/* ---------- Admin control center ---------- */
add_action('admin_menu', function () {
    add_theme_page('BPK News Control Center', 'BPK News Control', 'edit_theme_options', 'bpk-news-control', 'bpk13_settings_page');
});
add_action('admin_init', function () {
    register_setting('bpk13_settings_group', 'bpk13_options', 'bpk13_sanitize_options');
});
function bpk13_sanitize_options($input) {
    $d = bpk13_defaults(); $out = array();
    foreach (array('ticker_enabled','popular_enabled','trending_enabled','homepage_latest','homepage_categories','video_enabled','gallery_enabled') as $k) $out[$k] = empty($input[$k]) ? 0 : 1;
    $out['ticker_label'] = sanitize_text_field($input['ticker_label'] ?? $d['ticker_label']);
    $out['ticker_count'] = min(20, max(1, absint($input['ticker_count'] ?? 6)));
    $out['popular_count'] = min(12, max(1, absint($input['popular_count'] ?? 5)));
    $out['popular_title'] = sanitize_text_field($input['popular_title'] ?? $d['popular_title']);
    foreach (array('ad_header','ad_below_ticker','ad_below_lead','ad_between','ad_in_article','ad_footer') as $k) {
        // Permit standard ad markup; scripts/iframes are available only to trusted admins with unfiltered_html.
        $raw = (string)($input[$k] ?? '');
        $out[$k] = current_user_can('unfiltered_html') ? $raw : wp_kses_post($raw);
    }
    $out['ad_start'] = sanitize_text_field($input['ad_start'] ?? '');
    $out['ad_end'] = sanitize_text_field($input['ad_end'] ?? '');
    foreach (array('ad_start','ad_end') as $date_key) {
        if ($out[$date_key] !== '') {
            $date_obj = DateTime::createFromFormat('!Y-m-d', $out[$date_key]);
            if (!$date_obj || $date_obj->format('Y-m-d') !== $out[$date_key]) $out[$date_key] = '';
        }
    }
    return $out;
}
function bpk13_settings_page() {
    if (!current_user_can('edit_theme_options')) return;
    $o = bpk13_options();
    ?>
    <div class="wrap">
      <h1>BPK News Control Center</h1>
      <p>गृहपृष्ठ, ब्रेकिङ समाचार र विज्ञापनका मुख्य सेटिङ एउटै ठाउँबाट व्यवस्थापन गर्नुहोस्। पुराना पोस्ट र मेनु सुरक्षित रहन्छन्।</p>
      <form method="post" action="options.php">
      <?php settings_fields('bpk13_settings_group'); ?>
      <h2>गृहपृष्ठ व्यवस्थापन</h2>
      <table class="form-table"><tbody>
        <tr><th>ताजा समाचार खण्ड</th><td><label><input type="checkbox" name="bpk13_options[homepage_latest]" value="1" <?php checked($o['homepage_latest']); ?>> देखाउने</label></td></tr>
        <tr><th>वर्गअनुसार समाचार</th><td><label><input type="checkbox" name="bpk13_options[homepage_categories]" value="1" <?php checked($o['homepage_categories']); ?>> देखाउने</label></td></tr>
        <tr><th>भिडियो समाचार</th><td><label><input type="checkbox" name="bpk13_options[video_enabled]" value="1" <?php checked($o['video_enabled']); ?>> देखाउने</label></td></tr>
        <tr><th>फोटो ग्यालरी</th><td><label><input type="checkbox" name="bpk13_options[gallery_enabled]" value="1" <?php checked($o['gallery_enabled']); ?>> देखाउने</label></td></tr>
        <tr><th>धेरै पढिएका समाचार</th><td><label><input type="checkbox" name="bpk13_options[popular_enabled]" value="1" <?php checked($o['popular_enabled']); ?>> देखाउने</label></td></tr>
        <tr><th>ट्रेन्डिङ समाचार</th><td><label><input type="checkbox" name="bpk13_options[trending_enabled]" value="1" <?php checked($o['trending_enabled']); ?>> देखाउने</label></td></tr>
        <tr><th>खण्डको शीर्षक</th><td><input class="regular-text" name="bpk13_options[popular_title]" value="<?php echo esc_attr($o['popular_title']); ?>"></td></tr>
        <tr><th>समाचार संख्या</th><td><input type="number" min="1" max="12" name="bpk13_options[popular_count]" value="<?php echo esc_attr($o['popular_count']); ?>"></td></tr>
      </tbody></table>
      <h2>ब्रेकिङ समाचार</h2>
      <table class="form-table"><tbody>
        <tr><th>टिकर सक्रिय</th><td><label><input type="checkbox" name="bpk13_options[ticker_enabled]" value="1" <?php checked($o['ticker_enabled']); ?>> सक्रिय</label></td></tr>
        <tr><th>टिकर शीर्षक</th><td><input class="regular-text" name="bpk13_options[ticker_label]" value="<?php echo esc_attr($o['ticker_label']); ?>"></td></tr>
        <tr><th>हेडलाइन संख्या</th><td><input type="number" min="1" max="20" name="bpk13_options[ticker_count]" value="<?php echo esc_attr($o['ticker_count']); ?>"></td></tr>
      </tbody></table>
      <h2>विज्ञापन व्यवस्थापक</h2>
      <p>प्रत्येक स्थानमा विज्ञापनको HTML/AdSense कोड राख्नुहोस्। JavaScript वा iframe चाहिने विज्ञापनका लागि WordPress प्रयोगकर्तासँग unfiltered_html अनुमति हुनुपर्छ।</p>
      <table class="form-table"><tbody>
      <?php foreach (array('ad_header'=>'हेडर','ad_below_ticker'=>'टिकरमुनि','ad_below_lead'=>'मुख्य समाचारपछि','ad_between'=>'समाचार खण्डबीच','ad_in_article'=>'समाचारभित्र','ad_footer'=>'फुटर') as $k=>$label): ?>
        <tr><th><?php echo esc_html($label); ?></th><td><textarea class="large-text code" rows="4" name="bpk13_options[<?php echo esc_attr($k); ?>]"><?php echo esc_textarea($o[$k]); ?></textarea></td></tr>
      <?php endforeach; ?>
        <tr><th>क्याम्पेन सुरु हुने मिति</th><td><input type="date" name="bpk13_options[ad_start]" value="<?php echo esc_attr($o['ad_start']); ?>"></td></tr>
        <tr><th>क्याम्पेन समाप्त हुने मिति</th><td><input type="date" name="bpk13_options[ad_end]" value="<?php echo esc_attr($o['ad_end']); ?>"><p class="description">मिति खाली राखेमा विज्ञापन समयसीमा लागू हुँदैन।</p></td></tr>
      </tbody></table>
      <?php submit_button('सेटिङ सुरक्षित गर्नुहोस्'); ?>
      </form>
      <hr><h2>उपयोगी सर्टकोड</h2>
      <p><code>[bpk_breaking_ticker]</code> — ब्रेकिङ टिकर</p>
      <p><code>[bpk_most_read]</code> — धेरै पढिएका समाचार</p>
      <p><code>[bpk_ad position="in_article"]</code> — विज्ञापन स्थान</p>
      <p><code>[bpk_video_gallery]</code> — भिडियो सूची</p>
      <p><code>[bpk_photo_gallery]</code> — फोटो ग्यालरी सूची</p>
    </div>
    <?php
}

/* ---------- Breaking news editor controls ---------- */
add_action('add_meta_boxes', function () {
    add_meta_box('bpk13_breaking_box', 'बाघपानी खबर — ब्रेकिङ समाचार', 'bpk13_breaking_metabox', 'post', 'side', 'high');
});
function bpk13_breaking_metabox($post) {
    wp_nonce_field('bpk13_save_breaking', 'bpk13_breaking_nonce');
    $enabled = get_post_meta($post->ID, '_bpk13_is_breaking', true);
    $expiry = get_post_meta($post->ID, '_bpk13_breaking_expiry', true);
    $priority = get_post_meta($post->ID, '_bpk13_breaking_priority', true);
    echo '<p><label><input type="checkbox" name="bpk13_is_breaking" value="1" '.checked($enabled, '1', false).'> यो समाचारलाई ब्रेकिङ बनाउनुहोस्</label></p>';
    echo '<p><label>समाप्त हुने मिति/समय<br><input style="width:100%" type="datetime-local" name="bpk13_breaking_expiry" value="'.esc_attr($expiry).'"></label></p>';
    echo '<p><label>प्राथमिकता (ठूलो अंक = माथि)<br><input style="width:100%" type="number" min="0" max="100" name="bpk13_breaking_priority" value="'.esc_attr($priority).'"></label></p>';
}
add_action('save_post_post', function ($post_id) {
    if (!isset($_POST['bpk13_breaking_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bpk13_breaking_nonce'])), 'bpk13_save_breaking')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    update_post_meta($post_id, '_bpk13_is_breaking', isset($_POST['bpk13_is_breaking']) ? '1' : '0');
    update_post_meta($post_id, '_bpk13_breaking_expiry', sanitize_text_field(wp_unslash($_POST['bpk13_breaking_expiry'] ?? '')));
    update_post_meta($post_id, '_bpk13_breaking_priority', min(100, absint($_POST['bpk13_breaking_priority'] ?? 0)));
});
function bpk13_breaking_query($count = null) {
    $o = bpk13_options();
    $args = array(
        'post_type'=>'post','post_status'=>'publish','posts_per_page'=>50,
        'meta_query'=>array('relation'=>'AND',array('key'=>'_bpk13_is_breaking','value'=>'1')),
        'ignore_sticky_posts'=>true,'no_found_rows'=>true,
        'orderby'=>array('meta_value_num'=>'DESC','date'=>'DESC'),
        'meta_key'=>'_bpk13_breaking_priority'
    );
    $q = new WP_Query($args);
    if ($q->have_posts()) {
        $valid = array();
        foreach ($q->posts as $p) {
            $expiry = get_post_meta($p->ID, '_bpk13_breaking_expiry', true);
            if ($expiry) {
                $expiry_date = DateTimeImmutable::createFromFormat('Y-m-d\\TH:i', $expiry, wp_timezone());
                if ($expiry_date && $expiry_date->getTimestamp() < current_time('timestamp')) continue;
            }
            $valid[] = $p;
        }
        $valid = array_slice($valid, 0, $count ? absint($count) : absint($o['ticker_count']));
        $q->posts = $valid; $q->post_count = count($valid);
    }
    return $q;
}
function bpk13_ticker_shortcode() {
    $o = bpk13_options();
    if (!$o['ticker_enabled']) return '';
    $q = bpk13_breaking_query();
    if (!$q->have_posts()) { wp_reset_postdata(); return ''; }
    ob_start(); ?>
    <section class="bpk-ticker bpk13-ticker" aria-label="ब्रेकिङ समाचार">
      <span class="bpk-ticker-label"><?php echo esc_html($o['ticker_label']); ?></span>
      <div class="bpk-ticker-track">
      <?php $links=array(); foreach ($q->posts as $p) $links[]='<a href="'.esc_url(get_permalink($p)).'">'.esc_html(get_the_title($p)).'</a>'; echo implode(' <span aria-hidden="true">•</span> ', $links); ?>
      </div>
    </section>
    <?php wp_reset_postdata(); return ob_get_clean();
}
add_shortcode('bpk_breaking_ticker', 'bpk13_ticker_shortcode');

/* ---------- Most-read and trending ---------- */
function bpk13_most_read_shortcode($atts = array()) {
    $o=bpk13_options(); $atts=shortcode_atts(array('count'=>$o['popular_count'],'title'=>$o['popular_title']),$atts,'bpk_most_read');
    $q=new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>min(20,max(1,absint($atts['count']))),'meta_key'=>'_bpk_news_views','orderby'=>'meta_value_num','order'=>'DESC','ignore_sticky_posts'=>true,'no_found_rows'=>true));
    if (!$q->have_posts()) return '';
    ob_start(); ?>
    <section class="bpk-section bpk-popular-section"><div class="bpk-section-heading"><h2><?php echo esc_html($atts['title']); ?></h2><span>पाठकले धेरै पढेका समाचार</span></div><div class="bpk-grid bpk-card-grid">
    <?php while($q->have_posts()):$q->the_post(); ?><article class="bpk-news-card"><a href="<?php the_permalink(); ?>"><?php bpk_news_image(); ?></a><div class="bpk-news-card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><?php bpk_news_meta(); ?><span class="bpk-meta"><?php echo esc_html(number_format_i18n(bpk_news_views_count(get_the_ID()))); ?> पटक हेरिएको</span></div></article><?php endwhile; ?>
    </div></section>
    <?php wp_reset_postdata(); return ob_get_clean();
}

add_shortcode('bpk_most_read','bpk13_most_read_shortcode');
function bpk13_trending_shortcode($atts=array()) {
    $atts=shortcode_atts(array('count'=>5,'title'=>'यस साताका ट्रेन्डिङ समाचार'),$atts,'bpk_trending');
    $week_key='_bpk_news_views_week'; $week_id=wp_date('oW');
    $q=new WP_Query(array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>min(12,max(1,absint($atts['count']))),'meta_key'=>$week_key,'meta_query'=>array(array('key'=>'_bpk_news_views_week_id','value'=>$week_id)),'orderby'=>'meta_value_num','order'=>'DESC','ignore_sticky_posts'=>true,'no_found_rows'=>true));
    if(!$q->have_posts()) return '';
    ob_start(); ?>
    <section class="bpk-section bpk-trending-week"><div class="bpk-section-heading"><h2><?php echo esc_html($atts['title']); ?></h2><span>यस साताको पढाइका आधारमा</span></div><div class="bpk-grid bpk-card-grid">
    <?php while($q->have_posts()):$q->the_post(); ?><article class="bpk-news-card"><a href="<?php the_permalink(); ?>"><?php bpk_news_image(); ?></a><div class="bpk-news-card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><span class="bpk-meta"><?php echo esc_html(number_format_i18n((int)get_post_meta(get_the_ID(),$week_key,true))); ?> पटक हेरिएको</span></div></article><?php endwhile; ?>
    </div></section>
    <?php wp_reset_postdata(); return ob_get_clean();
}

function bpk13_render_popular() { if (bpk13_enabled('popular_enabled')) echo do_shortcode('[bpk_most_read]'); }

/* ---------- Advertisement placements ---------- */

function bpk13_has_ad($position) {
    $map=array('header'=>'ad_header','below_ticker'=>'ad_below_ticker','below_lead'=>'ad_below_lead','between'=>'ad_between','in_article'=>'ad_in_article','footer'=>'ad_footer');
    if (!isset($map[$position])) return false;
    $o=bpk13_options(); $today=current_time('Y-m-d');
    if (($o['ad_start'] && $today < $o['ad_start']) || ($o['ad_end'] && $today > $o['ad_end'])) return false;
    return !empty($o[$map[$position]]);
}

function bpk13_ad_shortcode($atts=array()) {
    $atts=shortcode_atts(array('position'=>'in_article'),$atts,'bpk_ad');
    $map=array('header'=>'ad_header','below_ticker'=>'ad_below_ticker','below_lead'=>'ad_below_lead','between'=>'ad_between','in_article'=>'ad_in_article','footer'=>'ad_footer');
    if (!isset($map[$atts['position']])) return '';
    $o=bpk13_options(); $today=current_time('Y-m-d');
    if (($o['ad_start'] && $today < $o['ad_start']) || ($o['ad_end'] && $today > $o['ad_end'])) return '';
    $html=$o[$map[$atts['position']]];
    return $html ? '<div class="bpk-ad bpk13-managed-ad bpk13-ad-'.esc_attr($atts['position']).'">'.$html.'</div>' : '';
}
add_shortcode('bpk_ad','bpk13_ad_shortcode');

/* ---------- Video news and photo galleries ---------- */
add_action('init', function () {
    register_post_type('bpk_video', array(
        'labels'=>array('name'=>'भिडियो समाचार','singular_name'=>'भिडियो समाचार','add_new_item'=>'नयाँ भिडियो थप्नुहोस्','edit_item'=>'भिडियो सम्पादन गर्नुहोस्'),
        'public'=>true,'has_archive'=>true,'menu_icon'=>'dashicons-video-alt3',
        'supports'=>array('title','editor','thumbnail','excerpt','author'),
        'rewrite'=>array('slug'=>'video-news'),'show_in_rest'=>true
    ));
    register_post_type('bpk_gallery', array(
        'labels'=>array('name'=>'फोटो ग्यालरी','singular_name'=>'फोटो ग्यालरी','add_new_item'=>'नयाँ ग्यालरी थप्नुहोस्','edit_item'=>'ग्यालरी सम्पादन गर्नुहोस्'),
        'public'=>true,'has_archive'=>true,'menu_icon'=>'dashicons-format-gallery',
        'supports'=>array('title','editor','thumbnail','excerpt','author'),
        'rewrite'=>array('slug'=>'photo-gallery'),'show_in_rest'=>true
    ));
});
add_action('add_meta_boxes', function () {
    add_meta_box('bpk13_video_url','भिडियो URL','bpk13_video_metabox','bpk_video','normal','high');
});
function bpk13_video_metabox($post) {
    wp_nonce_field('bpk13_video_save','bpk13_video_nonce');
    $url=get_post_meta($post->ID,'_bpk13_video_url',true);
    echo '<p><label>YouTube वा समर्थित भिडियो URL</label><br><input class="widefat" type="url" name="bpk13_video_url" value="'.esc_attr($url).'"></p>';
}
add_action('save_post_bpk_video', function($id) {
    if (!isset($_POST['bpk13_video_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['bpk13_video_nonce'])),'bpk13_video_save') || (defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE) || !current_user_can('edit_post',$id)) return;
    update_post_meta($id,'_bpk13_video_url',esc_url_raw(wp_unslash($_POST['bpk13_video_url']??'')));
});
function bpk13_video_shortcode() { $q=new WP_Query(array('post_type'=>'bpk_video','post_status'=>'publish','posts_per_page'=>8,'no_found_rows'=>true)); if(!$q->have_posts())return ''; ob_start(); echo '<section class="bpk-section bpk-media-list"><div class="bpk-section-heading"><h2>भिडियो समाचार</h2><a href="'.esc_url(get_post_type_archive_link('bpk_video')).'">सबै भिडियो →</a></div><div class="bpk-grid bpk-card-grid">'; while($q->have_posts()):$q->the_post(); echo '<article class="bpk-news-card"><a href="'.esc_url(get_permalink()).'">'; bpk_news_image(); echo '</a><div class="bpk-news-card-body"><h3><a href="'.esc_url(get_permalink()).'">'.esc_html(get_the_title()).'</a></h3>'.wp_kses_post(wp_trim_words(get_the_excerpt(),18)).'</div></article>'; endwhile; echo '</div></section>'; wp_reset_postdata(); return ob_get_clean(); }
add_shortcode('bpk_video_gallery', function(){ return bpk13_enabled('video_enabled') ? bpk13_video_shortcode() : ''; });
function bpk13_photo_shortcode() { $q=new WP_Query(array('post_type'=>'bpk_gallery','post_status'=>'publish','posts_per_page'=>8,'no_found_rows'=>true)); if(!$q->have_posts())return ''; ob_start(); echo '<section class="bpk-section bpk-media-list"><div class="bpk-section-heading"><h2>फोटो ग्यालरी</h2><a href="'.esc_url(get_post_type_archive_link('bpk_gallery')).'">सबै ग्यालरी →</a></div><div class="bpk-grid bpk-card-grid">'; while($q->have_posts()):$q->the_post(); echo '<article class="bpk-news-card"><a href="'.esc_url(get_permalink()).'">'; bpk_news_image(); echo '</a><div class="bpk-news-card-body"><h3><a href="'.esc_url(get_permalink()).'">'.esc_html(get_the_title()).'</a></h3></div></article>'; endwhile; echo '</div></section>'; wp_reset_postdata(); return ob_get_clean(); }
add_shortcode('bpk_photo_gallery', function(){ return bpk13_enabled('gallery_enabled') ? bpk13_photo_shortcode() : ''; });

/* ---------- Author archive profile ---------- */
function bpk13_author_profile() {
    $author=get_queried_object(); if(!$author || empty($author->ID)) return;
    echo '<section class="bpk-author-profile"><div class="bpk-author-avatar">'.get_avatar($author->ID,96).'</div><div><h2>'.esc_html($author->display_name).'</h2><p>'.esc_html(get_the_author_meta('description',$author->ID)).'</p></div></section>';
}

/* ---------- Better view tracking: skip logged-in staff and bots ---------- */
add_action('wp', function () {
    if (!is_singular('post') || is_preview() || is_admin() || is_user_logged_in()) return;
    $ua=strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua && preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|telegram/i',$ua)) return;
    $id=get_queried_object_id(); if(!$id)return;
    $views=(int)get_post_meta($id,'_bpk_news_views',true);
    update_post_meta($id,'_bpk_news_views',$views+1);
    $week_key='_bpk_news_views_week'; $week_id=wp_date('oW');
    if (get_post_meta($id,'_bpk_news_views_week_id',true) !== $week_id) {
        update_post_meta($id,'_bpk_news_views_week_id',$week_id);
        update_post_meta($id,$week_key,0);
    }
    $week_views=(int)get_post_meta($id,$week_key,true);
    update_post_meta($id,$week_key,$week_views+1);
}, 20);

/* ---------- Shortcode pages and theme activation ---------- */
add_action('after_switch_theme', function () {
    flush_rewrite_rules();
});


/* ---------- Safe front-end performance housekeeping ---------- */
add_action('init', function () {
    // Core emoji assets are unnecessary for a text-first newspaper and can add requests.
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
}, 1);
add_filter('heartbeat_settings', function ($settings) {
    if (!is_admin()) return $settings;
    $settings['interval'] = 60;
    return $settings;
});
add_filter('wp_resource_hints', function ($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = array('href'=>'https://fonts.googleapis.com');
        $urls[] = array('href'=>'https://fonts.gstatic.com','crossorigin'=>'anonymous');
    }
    return $urls;
}, 10, 2);
