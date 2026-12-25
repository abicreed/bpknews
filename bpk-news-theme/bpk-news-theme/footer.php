
<?php
/**
 * Baghpani Khabar - Onlinekhabar Style Footer
 */
?>

<?php if (is_active_sidebar('bpk-ad-footer-ad')) : ?>
<div class="bpk-container bpk-footer-ad">
    <?php dynamic_sidebar('bpk-ad-footer-ad'); ?>
</div>
<?php endif; ?>

<footer class="bpk-footer">

<style>
@import url('https://fonts.googleapis.com/css2?family=Anek+Devanagari:wght@400;500;600;700;800;900&display=swap');

.bpk-footer,
.bpk-footer *,
.bpk-footer *::before,
.bpk-footer *::after {
    box-sizing: border-box;
    font-family: 'Anek Devanagari', sans-serif !important;
}

.bpk-footer {
    width: 100%;
    margin: 0;
    padding: 0;
    color: #687386;
    background: #f5f8fc;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.65;
}

.bpk-footer-main {
    width: 100%;
    padding: 42px 0 48px;
    background: #f5f8fc;
}

.bpk-footer-container,
.bpk-footer-bottom-inner,
.bpk-footer-copyright {
    width: min(100% - 40px, 1260px);
    margin-inline: auto;
}

.bpk-footer-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 28px;
    align-items: start;
}

.bpk-footer-column {
    min-width: 0;
    text-align: left;
}

.bpk-footer-column h3 {
    margin: 0 0 16px;
    padding: 0 0 9px;
    color: #bf1e2e;
    border-bottom: 2px solid #d7e4f4;
    font-size: 19px;
    font-weight: 800;
    line-height: 1.4;
    text-align: left;
}

.bpk-footer-column ul {
    display: block;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
}

.bpk-footer-column ul li {
    display: block;
    margin: 0 0 9px !important;
    padding: 0 !important;
    list-style: none !important;
    line-height: 1.55;
}

.bpk-footer-column ul li a {
    display: inline-block;
    color: #687386;
    font-size: 14px;
    font-weight: 600;
    line-height: 1.6;
    text-decoration: none;
    overflow-wrap: anywhere;
    transition: color .2s ease;
}

.bpk-footer-column ul li a:hover,
.bpk-footer-contact a:hover,
.bpk-footer-copyright a:hover {
    color: #1557a0;
}

.bpk-footer-column .sub-menu {
    margin: 6px 0 0 12px !important;
    padding-left: 10px !important;
    border-left: 2px solid #d7e4f4;
}

.bpk-footer-apps {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 9px;
    margin-top: 16px;
}

.bpk-footer-apps a {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 8px 12px;
    border-radius: 7px;
    background: #17202c;
    color: #fff !important;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.35;
    text-decoration: none;
}

.bpk-footer-apps a strong {
    display: block;
    font-size: 15px;
    font-weight: 800;
}

.bpk-footer-apps a:hover { opacity: .82; }

/* Lower information strip */
.bpk-footer-bottom {
    width: 100%;
    padding: 28px 0 14px;
    background: #e5edf7;
    border-top: 1px solid #d5e0ed;
}

.bpk-footer-bottom-inner {
    display: grid;
    grid-template-columns: minmax(180px, 1fr) minmax(300px, 2fr) minmax(210px, 1.1fr) auto;
    gap: 22px;
    align-items: center;
}

.bpk-footer-logo {
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: flex-start;
}

.bpk-footer-logo img {
    display: block;
    width: auto;
    max-width: 220px;
    max-height: 58px;
    object-fit: contain;
    object-position: left center;
}

.bpk-footer-logo-text {
    color: #1557a0;
    font-size: 27px;
    font-weight: 900;
    line-height: 1.25;
    text-decoration: none;
}

.bpk-footer-info,
.bpk-footer-contact {
    min-width: 0;
    min-height: 54px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    padding-left: 17px;
    border-left: 1px solid #c5d2e2;
    text-align: left;
}

.bpk-footer-info p {
    margin: 0;
    color: #465367;
    font-size: 13px;
    font-weight: 400;
    line-height: 1.55;
}

.bpk-footer-info span { color: #687386; font-weight: 400; }

.bpk-footer-info strong,
.bpk-footer-contact a {
    color: #465367;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.55;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.bpk-footer-social {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 13px;
    min-width: 0;
    padding-left: 16px;
    border-left: 1px solid #c5d2e2;
}

.bpk-footer-social a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #fff;
    color: #1557a0;
    text-decoration: none;
    transition: background .2s ease, color .2s ease;
}

.bpk-footer-social a:hover {
    background: #1557a0;
    color: #fff;
}

.bpk-footer-social svg {
    display: block;
    width: 16px;
    height: 16px;
    fill: currentColor;
}

.bpk-footer-copyright {
    width: min(100% - 40px, 1260px);
    margin: 0 auto;
    padding: 13px 0 2px;
    color: #687386;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.8;
    text-align: center;
}

.bpk-copyright-line,
.bpk-developer-line { display: block; }
.bpk-copyright-line { margin-bottom: 3px; }
.bpk-footer-copyright a {
    color: #334155;
    font-weight: 400;
    text-decoration: none;
}
.bpk-footer-copyright a:hover { color: #1557a0; }

/* Tablet */
@media (max-width: 1050px) {
    .bpk-footer-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 30px 24px;
    }

    .bpk-footer-bottom-inner {
        grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr);
        gap: 18px;
    }

    .bpk-footer-logo { grid-column: 1 / -1; padding-bottom: 8px; }
    .bpk-footer-info { padding-left: 0; border-left: 0; }
    .bpk-footer-contact { padding-left: 16px; }
    .bpk-footer-social {
        grid-column: 1 / -1;
        justify-content: flex-start;
        border-left: 0;
        padding-left: 0;
    }
}

/* Mobile */
@media (max-width: 600px) {
    .bpk-footer-main { padding: 30px 0 34px; }

    .bpk-footer-container,
    .bpk-footer-bottom-inner,
    .bpk-footer-copyright {
        width: calc(100% - 32px);
    }

    .bpk-footer-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px 18px;
    }

    .bpk-footer-column h3 {
        margin-bottom: 12px;
        padding-bottom: 7px;
        font-size: 17px;
    }

    .bpk-footer-column ul li { margin-bottom: 7px !important; }
    .bpk-footer-column ul li a { font-size: 13px; }

    .bpk-footer-bottom { padding: 23px 0 12px; }

    .bpk-footer-bottom-inner {
        grid-template-columns: minmax(0, 1fr);
        gap: 13px;
    }

    .bpk-footer-logo {
        grid-column: auto;
        padding: 0 0 8px;
    }

    .bpk-footer-logo img {
        max-width: 200px;
        max-height: 50px;
    }

    .bpk-footer-info,
    .bpk-footer-contact {
        min-height: 0;
        width: 100%;
        padding: 11px 0 0;
        border-left: 0;
        border-top: 1px solid #c5d2e2;
    }

    .bpk-footer-social {
        justify-content: flex-start;
        padding: 12px 0 0;
        border-left: 0;
        border-top: 1px solid #c5d2e2;
    }

    .bpk-footer-info p { font-size: 13px; }

    .bpk-footer-copyright {
        width: calc(100% - 32px);
        padding-top: 13px;
        text-align: center;
    }
}
</style>

<!-- ===================================
     TOP SIX COLUMNS
=================================== -->

<div class="bpk-footer-main">
<div class="bpk-footer-container">

<div class="bpk-footer-grid">

<!-- COLUMN 1: NEWS -->

<div class="bpk-footer-column">
<h3>समाचार</h3>

<?php
if (has_nav_menu('footer-1')) {
    wp_nav_menu(array(
        'theme_location' => 'footer-1',
        'container' => false,
        'fallback_cb' => false
    ));
} else {
?>
<ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">समाज</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">विचार/ब्लग</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">साहित्य</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">अन्तर्वार्ता</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">खेलकुद</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">जीवनशैली/स्वास्थ्य</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">प्रवास</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">अन्तर्राष्ट्रिय</a></li>
</ul>
<?php } ?>
</div>

<!-- COLUMN 2: BUSINESS -->

<div class="bpk-footer-column">
<h3>बिजनेस</h3>

<?php
if (has_nav_menu('footer-2')) {
    wp_nav_menu(array(
        'theme_location' => 'footer-2',
        'container' => false,
        'fallback_cb' => false
    ));
} else {
?>
<ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">बजार</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">पर्यटन</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">रोजगार</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">बैंक / वित्त</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">अटो</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">सूचना-प्रविधि</a></li>
</ul>
<?php } ?>
</div>

<!-- COLUMN 3: SPORTS -->

<div class="bpk-footer-column">
<h3>खेलकुद लाइभ</h3>

<?php
if (has_nav_menu('footer-3')) {
    wp_nav_menu(array(
        'theme_location' => 'footer-3',
        'container' => false,
        'fallback_cb' => false
    ));
} else {
?>
<ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">एनपीएल २०८१</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">ICC Men T20 World Cup 2024</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">IPL 2024</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">Aaha RARA Pokhara Gold Cup</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">Nepal Super League - 2080</a></li>
</ul>
<?php } ?>
</div>

<!-- COLUMN 4: LIST -->

<div class="bpk-footer-column">
<h3>उपयोगी लिङ्कहरू</h3>

<?php
if (has_nav_menu('footer-4')) {
    wp_nav_menu(array(
        'theme_location' => 'footer-4',
        'container' => false,
        'fallback_cb' => false
    ));
} else {
?>
<ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">नेपालका ५० प्रभावशाली महिला</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">चार्लीस मुनिका चालिस</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">मेरो कथा</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">फ्रन्टलाइन हिरोज</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">प्रीति र युनिकोड कन्भर्टर</a></li>
</ul>
<?php } ?>
</div>

<!-- COLUMN 5: SPECIAL -->

<div class="bpk-footer-column">
<h3>विशेष श्रृंखला</h3>

<?php
if (has_nav_menu('footer-5')) {
    wp_nav_menu(array(
        'theme_location' => 'footer-5',
        'container' => false,
        'fallback_cb' => false
    ));
} else {
?>
<ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">सहकारी संकट विशेष</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">लघुवित्त संकट विशेष</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">संसद विघटन विशेष</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">निर्वाचन २०७४</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">स्थानीय चुनाव २०७९</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">निर्वाचन २०७९</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">निर्वाचन २०८२</a></li>
</ul>
<?php } ?>
</div>

<!-- COLUMN 6: OTHER -->

<div class="bpk-footer-column">
<h3>अन्य</h3>

<?php
if (has_nav_menu('footer-6')) {
    wp_nav_menu(array(
        'theme_location' => 'footer-6',
        'container' => false,
        'fallback_cb' => false
    ));
} else {
?>
<ul>
<li><a href="<?php echo esc_url(home_url('/')); ?>">हाम्रो टिम</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">प्रयोगका सर्त</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">विज्ञापन</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">प्राइभेसी पोलिसी</a></li>
<li><a href="<?php echo esc_url(home_url('/')); ?>">सम्पर्क</a></li>
</ul>
<?php } ?>

<!-- APP DOWNLOAD -->
<div class="bpk-footer-apps">

<?php
$app_store = get_theme_mod('bpk_footer_app_store', '');
$play_store = get_theme_mod('bpk_footer_play_store', '');
?>

<?php if ($app_store) : ?>
<a href="<?php echo esc_url($app_store); ?>" target="_blank" rel="noopener noreferrer">
<span></span>
<span>Download on the<strong>App Store</strong></span>
</a>
<?php endif; ?>

<?php if ($play_store) : ?>
<a href="<?php echo esc_url($play_store); ?>" target="_blank" rel="noopener noreferrer">
<span>▶</span>
<span>GET IT ON<strong>Google Play</strong></span>
</a>
<?php endif; ?>

</div>

</div>

</div>
</div>
</div>

<!-- ===================================
     BOTTOM FOOTER
=================================== -->

<div class="bpk-footer-bottom">

<div class="bpk-footer-bottom-inner">

<!-- LOGO -->

<div class="bpk-footer-logo">
    <a href="https://news.baghpanikhabar.com/" aria-label="बाघपानी खबरको गृहपृष्ठ">
        <img src="https://news.baghpanikhabar.com/wp-content/uploads/2026/12/SAVE_20261220_155323-scaled.jpg" alt="बाघपानी खबर" loading="lazy">
    </a>
</div>

<!-- PUBLICATION DETAILS -->

<div class="bpk-footer-info">
    <p><span>प्रकाशक:</span> <strong>मिनिमाउन्टेन पब्लिकेशन प्रा. लि.</strong></p>
    <p><span>प्रधान सम्पादक:</span> <strong>टीकामाया राई</strong></p>
    <p><span>सूचना विभाग दर्ता नं.:</span> <strong>५५९६-२०८३/०८४</strong></p>
</div>

<!-- CONTACT -->

<div class="bpk-footer-contact">
    <a href="tel:+9779842520367">+977-9842520367</a>
    <a href="mailto:contact@baghpanikhabar.com">contact@baghpanikhabar.com</a>
</div>

<!-- SOCIAL MEDIA -->

<div class="bpk-footer-social">

<?php
$facebook = get_theme_mod('bpk_footer_facebook', '');
$twitter = get_theme_mod('bpk_footer_twitter', '');
$youtube = get_theme_mod('bpk_footer_youtube', '');
?>

<?php if ($facebook) : ?>
<a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
<svg viewBox="0 0 24 24">
<path d="M13.5 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.8-.1-1.7-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8z"/>
</svg>
</a>
<?php endif; ?>

<?php if ($twitter) : ?>
<a href="<?php echo esc_url($twitter); ?>" target="_blank" rel="noopener noreferrer" aria-label="X">
<svg viewBox="0 0 24 24">
<path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.8 5.7 22H2.5l7.3-8.4L1.8 2h6.5l4.4 6.6zm-1.1 18h1.7L7.3 3.9H5.5z"/>
</svg>
</a>
<?php endif; ?>

<?php if ($youtube) : ?>
<a href="<?php echo esc_url($youtube); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
<svg viewBox="0 0 24 24">
<path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.7V8.3l6.3 3.7z"/>
</svg>
</a>
<?php endif; ?>

</div>

</div>

<!-- COPYRIGHT: separate lines -->

<div class="bpk-footer-copyright">
    <div class="bpk-copyright-line">
        © <?php echo esc_html(wp_date('Y')); ?>
        <a href="https://news.baghpanikhabar.com/">बाघपानी खबर</a>। सर्वाधिकार सुरक्षित।
    </div>
    <div class="bpk-developer-line">
        वेबसाइट निर्माण: <a href="https://nayanbhattarai.info.np/" target="_blank" rel="noopener noreferrer">नयन भट्टराई</a>
    </div>
</div>

</div>

</footer>

<button class="bpk-back-top" data-bpk-top aria-label="माथि जानुहोस्">↑</button>

<?php wp_footer(); ?>

</body>
</html>
