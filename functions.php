<?php

function maleficent_theme_support()
{
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // Enable support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    // HTML5 support for search form, comment form, comment list, gallery, caption.
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Support for various post formats
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
        'gallery',
        'audio',
    ));

    // register nav menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'maleficent'),
        'sidebar' => esc_html__('Sidebar Menu', 'maleficent'),
        'footer' => esc_html__('Footer Menu', 'maleficent'),
    ));

    // Disable block editor for widgets
    // remove_theme_support('widgets-block-editor');
}
add_action('after_setup_theme', 'maleficent_theme_support');

// Add a Footer Widget Area
function maleficent_widgets_init()
{
    register_sidebar([
        'name' => __('Blog Sidebar Widget', 'maleficent'),
        'id' => 'sidebar-widget',
        'description' => __('Widgets in this area will be shown on the blog sidebar.', 'maleficent'),
        'before_widget' => '<div id="%1$s" class="tp-blog-sidebar-widget mb-30 %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="tp-blog-sidebar-title tp-fs-24 mb-25"><span></span> ',
        'after_title' => '</h3>',
    ]);
    register_sidebar(array(
        'name'          => __('Footer Widget 01', 'maleficent'),
        'id'            => 'footer-widget-1',
        'description'   => __('Widgets in this area will be shown on the footer.', 'maleficent'),
        'before_widget' => '<div id="%1$s" class="tp-footer-widget tp-footer-col-2 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="tp-footer-widget-title">',
        'after_title'   => '</h3>',
    ));
    register_sidebar(array(
        'name'          => __('Footer Widget 02', 'maleficent'),
        'id'            => 'footer-widget-2',
        'description'   => __('Widgets in this area will be shown on the footer.', 'maleficent'),
        'before_widget' => '<div id="%1$s" class="tp-footer-widget tp-footer-col-3 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="tp-footer-widget-title">',
        'after_title'   => '</h3>',
    ));
    register_sidebar(array(
        'name'          => __('Footer Widget 03', 'maleficent'),
        'id'            => 'footer-widget-3',
        'description'   => __('Widgets in this area will be shown on the footer.', 'maleficent'),
        'before_widget' => '<div id="%1$s" class="tp-footer-widget tp-footer-col-4 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="tp-footer-widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'maleficent_widgets_init');

/**
 * ========================================
 * REGISTER ALL WIDGETS
 * ========================================
 */
function maleficent_register_custom_widgets() {
    register_widget('Maleficent_Search_Widget');
    register_widget('Maleficent_Recent_Posts_Widget');
}
add_action('widgets_init', 'maleficent_register_custom_widgets');

include_once('inc/common/script.php');
include_once('inc/template-function.php');
include_once('inc/nav-walker.php');
include_once('inc/breadcrumb.php');
include_once('inc/recent-post.php');
if (class_exists('Kirki')) {
    include_once('inc/maleficent-kirki.php');
}
