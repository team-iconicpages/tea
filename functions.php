<?php
/**
 * Iconicpages Theme Functions
 *
 * @package Iconicpages
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Theme Setup
 */
function iconicpages_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'iconicpages'),
        'footer' => __('Footer Menu', 'iconicpages'),
    ));
}
add_action('after_setup_theme', 'iconicpages_setup');

/**
 * Enqueue Scripts and Styles
 */
function iconicpages_scripts() {
    $theme_version = wp_get_theme()->get('Version');
    
    // Enqueue Tailwind CSS (CDN)
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', array(), null, false);
    
    // Enqueue GSAP
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array('gsap'), '3.12.2', true);
    
    // Enqueue Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');
    
    // Enqueue Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Limelight&display=swap', array(), null);
    
    // Enqueue Alpine.js
    wp_enqueue_script('alpinejs', 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js', array(), '3.0.0', true);
    wp_script_add_data('alpinejs', 'defer', true);
    
    // Enqueue Anime.js (if needed)
    wp_enqueue_script('animejs', 'https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js', array(), '3.2.1', true);
    
    // Enqueue theme stylesheet
    wp_enqueue_style('iconicpages-style', get_stylesheet_uri(), array(), $theme_version);
    wp_enqueue_style('iconicpages-main', get_template_directory_uri() . '/assets/css/main.css', array(), $theme_version);
    
    // Enqueue theme scripts
    wp_enqueue_script('iconicpages-common', get_template_directory_uri() . '/assets/js/common.js', array('gsap', 'gsap-scrolltrigger'), $theme_version, true);
    
    // Conditionally load page-specific scripts
    if (is_front_page()) {
        wp_enqueue_script('iconicpages-index', get_template_directory_uri() . '/assets/js/index.js', array('iconicpages-common', 'gsap', 'gsap-scrolltrigger'), $theme_version, true);
    }
    if (is_page_template('page-services.php') || is_singular('service')) {
        wp_enqueue_script('iconicpages-services', get_template_directory_uri() . '/assets/js/services.js', array('iconicpages-common'), $theme_version, true);
    }
}
add_action('wp_enqueue_scripts', 'iconicpages_scripts');

/**
 * Register Widget Areas
 */
function iconicpages_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'iconicpages'),
        'id'            => 'footer-1',
        'description'   => __('Add widgets here to appear in your footer.', 'iconicpages'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'iconicpages_widgets_init');

/**
 * Custom Excerpt Length
 */
function iconicpages_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'iconicpages_excerpt_length');

/**
 * Custom Excerpt More
 */
function iconicpages_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'iconicpages_excerpt_more');

/**
 * Add custom body classes
 */
function iconicpages_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter('body_class', 'iconicpages_body_classes');

/**
 * Get Logo URL
 */
function iconicpages_get_logo() {
    $logo_id = get_theme_mod('custom_logo');
    if ($logo_id) {
        return wp_get_attachment_image_url($logo_id, 'full');
    }
    return get_template_directory_uri() . '/assets/images/logo.png';
}


