<?php
$header_search_switch = get_theme_mod('header_search_switch', 'on');
$header_phone_switch = get_theme_mod('header_phone_switch', 'on');

$phone_text = get_theme_mod('header_phone_text', __('Free Call', 'maleficent'));
$phone_number = get_theme_mod('header_phone_number', __('02 (256) 256 025', 'maleficent'));
$phone_tel = preg_replace( '/[^0-9+]/', '', $phone_number );
$call_icon = get_theme_mod( 'header_call_icon', __('flaticon-phone-book', 'maleficent') );

$menu_center = $header_phone_switch === 'on' ? 'between' : 'center';

?>

<!-- header start  -->
<header>
    <div id="tp-header-sticky" class="tp-header-area tp-transparent-header pl-100 tp-header-border tp-sticky-black">
        <div class="container-fluid p-0">
            <div class="row gx-0 align-items-center">
                <div class="col-xl-2 col-lg-5 col-md-4 col-6">
                    <div class="tp-logo">
                        <?php maleficent_header_logo(); ?>
                    </div>
                </div>
                <div class="col-xl-10 col-lg-7 col-md-8 col-6">
                    <div class="tp-header-box d-flex justify-content-xl-between justify-content-end">
                        <div class="tp-main-menu pl-45 d-none d-xl-block">
                            <nav class="tp-mobile-menu-active">
                                <?php
                                    wp_nav_menu( array(
                                        'theme_location' => 'primary',
                                        'menu_id'        => '',
                                        'menu_class'     => '',
                                        'fallback_cb'    => 'wp_page_menu',
                                        'fallback_cb'    => 'Maleficent_Walker_Nav_Menu::fallback',
                                        'container'      => false,
                                        'walker'         => new Maleficent_Walker_Nav_Menu(),
                                    ) );
                                ?>
                            

                            </nav>
                        </div>
                        <div class="tp-header-right d-flex justify-content-end flex-wrap align-items-center">
                            <?php if (!empty($header_search_switch) && $header_search_switch == 'on') : ?>
                                <div class="tp-header-search d-none d-md-flex">
                                    <button class="d-flex align-items-center tp-search-toggle">
                                        <i class="flaticon-search"></i>
                                    </button>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($header_phone_switch) && $header_phone_switch == 'on') : ?>
                            <div class="tp-header-cta d-none d-md-flex">
                                <div class="tp-header-cta-icon d-flex align-items-center">
                                    <i class="<?php echo esc_attr( $call_icon ); ?>"></i>
                                    <!-- <i class="flaticon-phone-book"></i> -->
                                </div>
                                <div class="tp-header-cta-text">
                                    <span><?php echo esc_html($phone_text); ?></span>
                                    <a href="tel:<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html($phone_number); ?></a>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="tp-header-bar">
                                <button class="tp-offcanvas-toogle"><i class="flaticon-menu"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header end  -->

<div class="tp-offcanvas-overlay"></div>


<?php echo get_template_part( 'template-parts/header/header-search'); ?>

<?php echo get_template_part( 'template-parts/header/offcanvas'); ?>