<?php
$address_facebook = get_theme_mod('footer_facebook_url', __('#', 'maleficent'));
$address_twitter = get_theme_mod('footer_twitter_url', __('#', 'maleficent'));
$address_linkedin = get_theme_mod('footer_linkedin_url', __('#', 'maleficent'));
$address_instagram = get_theme_mod('footer_instagram_url', __('#', 'maleficent'));
$address_printerest = get_theme_mod('footer_printerest_url', __('#', 'maleficent'));
$address_whatsapp = get_theme_mod('footer_whatsapp_url', __('#', 'maleficent'));

$header_footer_switch = get_theme_mod('footer_bottom_switch', 'on');

$footer_bg_image1 = get_theme_mod('footer_bg_image1', get_template_directory_uri() . '/assets/img/shape/footer/shape-01.png');
$footer_bg_image2 = get_theme_mod('footer_bg_image2', get_template_directory_uri() . '/assets/img/shape/footer/shape-02.png');
$footer_bg_image3 = get_theme_mod('footer_bg_image3', get_template_directory_uri() . '/assets/img/shape/footer/shape-03.png');
$footer_bg_image4 = get_theme_mod('footer_bg_image4', get_template_directory_uri() . '/assets/img/shape/footer/shape-04.png');

?>

<!-- footer start  -->
<footer class="tp-theme-black-bg p-relative">
    <?php if (!empty($footer_bg_image1)) : ?>
        <div class="tp-footer-shape-01 p-absolute ">
            <img src="<?php echo esc_url($footer_bg_image1); ?>" alt="">
        </div>
    <?php endif; ?>
    <?php if (!empty($footer_bg_image2)) : ?>
        <div class="tp-footer-shape-02 p-absolute">
            <img src="<?php echo esc_url($footer_bg_image2); ?>" alt="">
        </div>
    <?php endif; ?>
    <?php if (!empty($footer_bg_image3)) : ?>
        <div class="tp-footer-shape-03 p-absolute">
            <img src="<?php echo esc_url($footer_bg_image3); ?>" alt="">
        </div>
    <?php endif; ?>
    <?php if (!empty($footer_bg_image4)) : ?>
        <div class="tp-footer-shape-04 p-absolute">
            <img src="<?php echo esc_url($footer_bg_image4); ?>" alt="">
        </div>
    <?php endif; ?>
    <div class="container">
        <?php if (!empty($header_footer_switch) && $header_footer_switch == 'on') : ?>
            <div class="tp-footer-logo-area pt-130">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-3 col-md-4 z-index-1">
                        <div class="footer-logo mb-30">
                            <?php maleficent_footer_logo(); ?>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-5 col-md-4 d-none d-md-block">
                        <div class="footer-sep mb-30"></div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-4">
                        <div class="tpfooter-social pl-35 mb-30">
                            <?php maleficent_footer_social_url(); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (is_active_sidebar('footer-widget-1') || is_active_sidebar('footer-widget-2') || is_active_sidebar('footer-widget-3')) : ?>
            <div class="tp-footer-widget-area pt-70 pb-40">
                <div class="row">
                    <div class="col-xl-3"></div>
                    <?php if (is_active_sidebar('footer-widget-1')): ?>
                        <div class="col-xl-3 col-lg-4 col-md-4">
                            <?php dynamic_sidebar('footer-widget-1'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (is_active_sidebar('footer-widget-2')): ?>
                        <div class="col-xl-3 col-lg-4 col-md-4">
                            <?php dynamic_sidebar('footer-widget-2'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (is_active_sidebar('footer-widget-3')): ?>
                        <div class="col-xl-3 col-lg-4 col-md-4">
                            <?php dynamic_sidebar('footer-widget-3'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="tp-footer-copyright-area pt-40 pb-10 p-relative z-index-1">
            <div class="row align-items-center">
                <div class="col-xl-3 col-lg-4">
                    <div class="tp-footer-copyright mb-30 text-md-center text-lg-start">
                        <?php maleficent_footer_copyright(); ?>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="tp-footer-menu text-md-center text-lg-end mb-30 ">
                        <?php
                                    wp_nav_menu( array(
                                        'theme_location' => 'footer',
                                        'menu_id'        => '',
                                        'menu_class'     => '',
                                        'fallback_cb'    => 'wp_page_menu',
                                        'fallback_cb'    => 'Maleficent_Walker_Nav_Menu::fallback',
                                        'container'      => false,
                                        'walker'         => new Maleficent_Walker_Nav_Menu(),
                                    ) );
                                ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- footer end  -->