<?php
/**
 * Flavor Starter Theme Functions
 *
 * Registers theme support, enqueues assets, defines custom post types,
 * and loads ACF field configuration.
 *
 * @package FlavorStarter
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Prevent direct access.
}

define( 'FLAVOR_VERSION', '1.0.0' );
define( 'FLAVOR_DIR', get_template_directory() );
define( 'FLAVOR_URI', get_template_directory_uri() );

/**
 * --------------------------------------------------------------------------
 * 1. Theme Support
 * --------------------------------------------------------------------------
 */
function flavor_setup() {
    // Let WordPress handle the <title> tag.
    add_theme_support( 'title-tag' );

    // Enable featured images on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Register primary navigation menu.
    register_nav_menus( array(
        'primary'  => __( 'Primary Navigation', 'flavor-starter' ),
        'footer'   => __( 'Footer Navigation', 'flavor-starter' ),
    ) );

    // Responsive embeds and block editor support.
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );

    // HTML5 markup for search forms, comments, galleries.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );

    // Custom logo support.
    add_theme_support( 'custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action( 'after_setup_theme', 'flavor_setup' );

/**
 * --------------------------------------------------------------------------
 * 2. Enqueue Styles & Scripts (Webpack-compiled assets)
 * --------------------------------------------------------------------------
 */
function flavor_enqueue_assets() {
    // Main stylesheet compiled by Webpack from src/scss/main.scss.
    wp_enqueue_style(
        'flavor-main',
        FLAVOR_URI . '/dist/css/main.css',
        array(),
        FLAVOR_VERSION
    );

    // Main JavaScript compiled by Webpack from src/js/main.js.
    wp_enqueue_script(
        'flavor-main',
        FLAVOR_URI . '/dist/js/main.js',
        array(),
        FLAVOR_VERSION,
        true // Load in footer.
    );
}
add_action( 'wp_enqueue_scripts', 'flavor_enqueue_assets' );

/**
 * --------------------------------------------------------------------------
 * 3. Custom Post Type: Projects
 * --------------------------------------------------------------------------
 * Demonstrates WP CPT registration for a portfolio section.
 */
function flavor_register_post_types() {
    $labels = array(
        'name'               => __( 'Projects', 'flavor-starter' ),
        'singular_name'      => __( 'Project', 'flavor-starter' ),
        'add_new'            => __( 'Add New Project', 'flavor-starter' ),
        'add_new_item'       => __( 'Add New Project', 'flavor-starter' ),
        'edit_item'          => __( 'Edit Project', 'flavor-starter' ),
        'view_item'          => __( 'View Project', 'flavor-starter' ),
        'all_items'          => __( 'All Projects', 'flavor-starter' ),
        'search_items'       => __( 'Search Projects', 'flavor-starter' ),
        'not_found'          => __( 'No projects found.', 'flavor-starter' ),
        'not_found_in_trash' => __( 'No projects found in Trash.', 'flavor-starter' ),
    );

    register_post_type( 'project', array(
        'labels'       => $labels,
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array( 'slug' => 'projects' ),
        'menu_icon'    => 'dashicons-portfolio',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest' => true, // Gutenberg support.
    ) );
}
add_action( 'init', 'flavor_register_post_types' );

/**
 * --------------------------------------------------------------------------
 * 4. Custom Taxonomy: Project Category
 * --------------------------------------------------------------------------
 */
function flavor_register_taxonomies() {
    register_taxonomy( 'project_category', 'project', array(
        'labels'       => array(
            'name'          => __( 'Project Categories', 'flavor-starter' ),
            'singular_name' => __( 'Project Category', 'flavor-starter' ),
        ),
        'public'       => true,
        'hierarchical' => true,
        'rewrite'      => array( 'slug' => 'project-category' ),
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'flavor_register_taxonomies' );

/**
 * --------------------------------------------------------------------------
 * 5. ACF Configuration
 * --------------------------------------------------------------------------
 * - Save/load ACF field groups as JSON for version control.
 * - ACF JSON files are stored in /acf-json/ directory.
 */

// Save ACF JSON to theme directory.
function flavor_acf_json_save_point( $path ) {
    return FLAVOR_DIR . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'flavor_acf_json_save_point' );

// Load ACF JSON from theme directory.
function flavor_acf_json_load_point( $paths ) {
    unset( $paths[0] ); // Remove default.
    $paths[] = FLAVOR_DIR . '/acf-json';
    return $paths;
}
add_filter( 'acf/settings/load_json', 'flavor_acf_json_load_point' );

/**
 * --------------------------------------------------------------------------
 * 6. Include Modular Files
 * --------------------------------------------------------------------------
 */
require_once FLAVOR_DIR . '/inc/acf-fields.php';    // ACF field group definitions.
require_once FLAVOR_DIR . '/inc/template-helpers.php'; // Reusable template functions.
