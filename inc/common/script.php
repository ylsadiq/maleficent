<?php
// wp functions to enqueue scripts and styles
function maleficent_enqueue_scripts()
{
    // Enqueue Styles
    wp_enqueue_style( 'swiper', get_template_directory_uri() . '/assets/css/swiper-bundle.min.css', array(), '11.0.7', 'all' );

    wp_enqueue_style( 'maleficent-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.3.3', 'all' );

    wp_enqueue_style( 'maleficent-style', get_template_directory_uri() . '/assets/css/maleficent-core.css', array(), '1.1', 'all' );

    wp_enqueue_style( 'maleficent-flaticon', get_template_directory_uri() . '/assets/css/flaticon-exdos.css', array(), '1.1', 'all' );

    wp_enqueue_style( 'maleficent-fontawesome', get_template_directory_uri() . '/assets/css/fontawesome-pro.min.css', array(), '1.1', 'all' );

    wp_enqueue_style( 'maleficent-animate', get_template_directory_uri() . '/assets/css/animate.min.css', array(), '4.1.1', 'all' );

    wp_enqueue_style( 'maleficent-popup', get_template_directory_uri() . '/assets/css/magnific-popup.css', array(), '1.1', 'all' );

    wp_enqueue_style( 'maleficent-style', get_stylesheet_uri() );

    // Enqueue Scripts
	wp_enqueue_script( 'maleficent-bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array( 'jquery' ), '5.3.3', true );

	wp_enqueue_script( 'maleficent-isotope', get_template_directory_uri() . '/assets/js/isotope.pkgd.min.js', array( 'jquery-ui-slider' ), '3.0.6', true );

	wp_enqueue_script( 'maleficent-jarallax', get_template_directory_uri() . '/assets/js/jarallax.min.js', array( 'imagesloaded' ), '2.2.1', true );

	wp_enqueue_script( 'maleficent-jquery-magnific-popup', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array( 'jquery' ), '1.1.0', true );

	wp_enqueue_script( 'maleficent-mobile-menu-script', get_template_directory_uri() . '/assets/js/mobile-menu-scripts.js', array( 'jquery' ), '1.1', true );

	wp_enqueue_script( 'maleficent-wow', get_template_directory_uri() . '/assets/js/wow.js', array( 'jquery' ), '1.1', true );

	wp_enqueue_script( 'maleficent-swiper', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', array( 'jquery' ), '11.0.6', true );

    wp_enqueue_script( 'maleficent-main-script', get_template_directory_uri() . '/assets/js/main.js', array( 'jquery' ), '1.1', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action('wp_enqueue_scripts', 'maleficent_enqueue_scripts');
