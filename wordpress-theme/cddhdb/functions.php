<?php
/**
 * CDDHHDB Theme Functions
 */

// Enqueue styles
function cddhdb_enqueue_styles() {
    // Main theme stylesheet
    wp_enqueue_style('cddhdb-main', get_template_directory_uri() . '/assets/css/cdrd-combined.css', array(), '1.0.0');
    
    // Font preload
    wp_enqueue_style('cddhdb-fonts', get_template_directory_uri() . '/assets/fonts/exljbris-MuseoSlab-500.woff', array(), null);
    
    // Ensure header top bar text is white (override WordPress defaults)
    $header_css = '
        .cdrd-header-top p,
        .cdrd-header-top a,
        .header-contact-item p,
        .header-contact-item a {
            color: #ffffff !important;
        }
    ';
    wp_add_inline_style('cddhdb-main', $header_css);
}
add_action('wp_enqueue_scripts', 'cddhdb_enqueue_styles');

// Enqueue scripts
function cddhdb_enqueue_scripts() {
    // Add any custom JavaScript here
    if (file_exists(get_template_directory() . '/assets/js/scripts.js')) {
        wp_enqueue_script('cddhdb-scripts', get_template_directory_uri() . '/assets/js/scripts.js', array('jquery'), '1.0.0', true);
    }
}
add_action('wp_enqueue_scripts', 'cddhdb_enqueue_scripts');

// Register navigation menus
function cddhdb_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'cddhdb'),
        'footer' => __('Footer Menu', 'cddhdb'),
    ));
}
add_action('after_setup_theme', 'cddhdb_register_menus');

// Add theme support
function cddhdb_theme_support() {
    // Add post thumbnail support
    add_theme_support('post-thumbnails');
    
    // Add title tag support
    add_theme_support('title-tag');
    
    // Add HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'cddhdb_theme_support');

// Register Custom Post Types
function cddhdb_register_post_types() {
    // Programs Post Type
    register_post_type('program', array(
        'labels' => array(
            'name' => 'Programs',
            'singular_name' => 'Program',
            'add_new' => 'Add New Program',
            'add_new_item' => 'Add New Program',
            'edit_item' => 'Edit Program',
            'new_item' => 'New Program',
            'view_item' => 'View Program',
            'search_items' => 'Search Programs',
            'not_found' => 'No programs found',
            'not_found_in_trash' => 'No programs found in Trash',
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'programs'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-groups',
        'show_in_rest' => true, // Enable Gutenberg editor
    ));
    
    // Team Members Post Type
    register_post_type('team_member', array(
        'labels' => array(
            'name' => 'Team Members',
            'singular_name' => 'Team Member',
            'add_new' => 'Add New Team Member',
            'add_new_item' => 'Add New Team Member',
            'edit_item' => 'Edit Team Member',
            'new_item' => 'New Team Member',
            'view_item' => 'View Team Member',
            'search_items' => 'Search Team Members',
            'not_found' => 'No team members found',
            'not_found_in_trash' => 'No team members found in Trash',
        ),
        'public' => true,
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-admin-users',
        'show_in_rest' => true,
    ));
}
add_action('init', 'cddhdb_register_post_types');

// Set image sizes
function cddhdb_image_sizes() {
    add_image_size('program-card', 400, 300, true);
    add_image_size('hero-image', 1920, 600, true);
    add_image_size('team-member', 305, 250, true);
}
add_action('after_setup_theme', 'cddhdb_image_sizes');

// Custom excerpt length
function cddhdb_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'cddhdb_excerpt_length');

// Custom excerpt more
function cddhdb_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'cddhdb_excerpt_more');

