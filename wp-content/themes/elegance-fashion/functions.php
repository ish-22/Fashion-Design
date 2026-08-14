<?php
/**
 * Elegance Fashion Theme Functions
 */

// Enqueue Google Fonts and Styles
function elegance_enqueue_scripts() {
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Nunito:wght@300;400;600;700;800&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'elegance-style',
        get_stylesheet_uri(),
        array('google-fonts'),
        '1.0.0'
    );
    wp_enqueue_script(
        'elegance-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'elegance_enqueue_scripts');

// Theme Setup
function elegance_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption'));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('woocommerce');

    // Register Navigation Menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'elegance-fashion'),
        'footer'  => __('Footer Menu', 'elegance-fashion'),
    ));
}
add_action('after_setup_theme', 'elegance_theme_setup');

// Register Widgets
function elegance_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'elegance-fashion'),
        'id'            => 'sidebar-1',
        'before_widget' => '<section class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'elegance-fashion'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'elegance_widgets_init');

// Handle Contact Form Submission
function elegance_handle_contact_form() {
    if (isset($_POST['elegance_contact_nonce']) && wp_verify_nonce($_POST['elegance_contact_nonce'], 'elegance_contact')) {
        $name    = sanitize_text_field($_POST['contact_name'] ?? '');
        $email   = sanitize_email($_POST['contact_email'] ?? '');
        $subject = sanitize_text_field($_POST['contact_subject'] ?? '');
        $message = sanitize_textarea_field($_POST['contact_message'] ?? '');

        // Store as a WordPress option (for demo purposes)
        $submissions = get_option('elegance_contact_submissions', array());
        $submissions[] = array(
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message,
            'date'    => current_time('mysql'),
        );
        update_option('elegance_contact_submissions', $submissions);

        wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
        exit;
    }
}
add_action('init', 'elegance_handle_contact_form');

// Custom excerpt length
function elegance_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'elegance_excerpt_length');

// Add body classes
function elegance_body_classes($classes) {
    if (is_page('home') || is_front_page()) {
        $classes[] = 'page-home';
    }
    return $classes;
}
add_filter('body_class', 'elegance_body_classes');
