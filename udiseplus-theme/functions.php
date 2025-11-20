<?php
/**
 * UDISE Plus Theme Functions
 *
 * @package UDISE_Plus
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Theme version
define( 'UDISEPLUS_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
function udiseplus_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 675, true );

    // Add custom image sizes
    add_image_size( 'udiseplus-hero', 1920, 1080, true );
    add_image_size( 'udiseplus-feature', 800, 600, true );

    // Register navigation menus
    register_nav_menus(
        array(
            'primary' => esc_html__( 'Primary Menu', 'udiseplus' ),
            'footer-1' => esc_html__( 'Footer Menu 1', 'udiseplus' ),
            'footer-2' => esc_html__( 'Footer Menu 2', 'udiseplus' ),
        )
    );

    // Switch default core markup for search form, comment form, and comments
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Add theme support for selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Add support for custom logo
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 60,
            'width'       => 200,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );

    // Add support for responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Add support for editor styles
    add_theme_support( 'editor-styles' );
}
add_action( 'after_setup_theme', 'udiseplus_setup' );

/**
 * Set the content width in pixels
 */
function udiseplus_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'udiseplus_content_width', 1200 );
}
add_action( 'after_setup_theme', 'udiseplus_content_width', 0 );

/**
 * Register widget areas
 */
function udiseplus_widgets_init() {
    register_sidebar(
        array(
            'name'          => esc_html__( 'Sidebar', 'udiseplus' ),
            'id'            => 'sidebar-1',
            'description'   => esc_html__( 'Add widgets here.', 'udiseplus' ),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );
}
add_action( 'widgets_init', 'udiseplus_widgets_init' );

/**
 * Enqueue scripts and styles - OPTIMIZED FOR PERFORMANCE
 */
function udiseplus_scripts() {
    // Main stylesheet
    wp_enqueue_style( 'udiseplus-style', get_stylesheet_uri(), array(), UDISEPLUS_VERSION );

    // Additional CSS
    wp_enqueue_style( 'udiseplus-main', get_template_directory_uri() . '/css/main.css', array(), UDISEPLUS_VERSION );

    // Main JavaScript - defer loading
    wp_enqueue_script( 'udiseplus-main', get_template_directory_uri() . '/js/main.js', array(), UDISEPLUS_VERSION, true );

    // Add inline script for critical functionality
    wp_add_inline_script( 'udiseplus-main', '
        // Remove page loader when page is fully loaded
        window.addEventListener("load", function() {
            const loader = document.getElementById("page-loader");
            if (loader) {
                loader.style.opacity = "0";
                setTimeout(() => loader.style.display = "none", 300);
            }
        });
    ', 'before' );

    // Localize script for AJAX
    wp_localize_script(
        'udiseplus-main',
        'udiseplusAjax',
        array(
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'udiseplus-nonce' ),
        )
    );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'udiseplus_scripts' );

/**
 * PERFORMANCE OPTIMIZATIONS
 */

// Remove jQuery Migrate
function udiseplus_remove_jquery_migrate( $scripts ) {
    if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
        $script = $scripts->registered['jquery'];
        if ( $script->deps ) {
            $script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) );
        }
    }
}
add_action( 'wp_default_scripts', 'udiseplus_remove_jquery_migrate' );

// Defer JavaScript loading
function udiseplus_defer_scripts( $tag, $handle, $src ) {
    // Skip deferring for specific scripts
    $skip_defer = array( 'jquery', 'jquery-core' );

    if ( in_array( $handle, $skip_defer, true ) ) {
        return $tag;
    }

    // Add defer attribute
    return str_replace( ' src', ' defer src', $tag );
}
add_filter( 'script_loader_tag', 'udiseplus_defer_scripts', 10, 3 );

// Preload critical assets
function udiseplus_preload_assets() {
    echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/css/main.css' ) . '" as="style">' . "\n";
    echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/js/main.js' ) . '" as="script">' . "\n";
}
add_action( 'wp_head', 'udiseplus_preload_assets', 1 );

// Disable emoji scripts
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

// Remove WordPress version
remove_action( 'wp_head', 'wp_generator' );

// Remove RSD link
remove_action( 'wp_head', 'rsd_link' );

// Remove wlwmanifest link
remove_action( 'wp_head', 'wlwmanifest_link' );

// Remove shortlink
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// Optimize embeds
function udiseplus_deregister_scripts() {
    if ( ! is_admin() ) {
        wp_deregister_script( 'wp-embed' );
    }
}
add_action( 'wp_footer', 'udiseplus_deregister_scripts' );

// Lazy load images
function udiseplus_lazy_load_images( $content ) {
    if ( is_admin() || is_feed() || wp_is_mobile() ) {
        return $content;
    }

    $content = preg_replace( '/<img(.*?)src=/i', '<img$1loading="lazy" src=', $content );
    return $content;
}
add_filter( 'the_content', 'udiseplus_lazy_load_images' );

// Optimize database queries
function udiseplus_optimize_queries() {
    if ( ! is_admin() ) {
        // Remove unnecessary queries
        remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
    }
}
add_action( 'init', 'udiseplus_optimize_queries' );

// Limit post revisions
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
    define( 'WP_POST_REVISIONS', 3 );
}

// Increase autosave interval
if ( ! defined( 'AUTOSAVE_INTERVAL' ) ) {
    define( 'AUTOSAVE_INTERVAL', 300 );
}

/**
 * Default menu fallback
 */
function udiseplus_default_menu() {
    echo '<ul id="primary-menu" class="nav-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'udiseplus' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/about' ) ) . '">' . esc_html__( 'About', 'udiseplus' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/services' ) ) . '">' . esc_html__( 'Services', 'udiseplus' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">' . esc_html__( 'Contact', 'udiseplus' ) . '</a></li>';
    echo '</ul>';
}

/**
 * Excerpt length
 */
function udiseplus_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'udiseplus_excerpt_length' );

/**
 * Excerpt more
 */
function udiseplus_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'udiseplus_excerpt_more' );

/**
 * Custom template tags
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Customizer additions
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Security enhancements
 */
function udiseplus_security() {
    // Remove WordPress version from RSS
    add_filter( 'the_generator', '__return_empty_string' );

    // Disable XML-RPC
    add_filter( 'xmlrpc_enabled', '__return_false' );

    // Remove REST API info
    remove_action( 'wp_head', 'rest_output_link_wp_head' );
    remove_action( 'template_redirect', 'rest_output_link_header', 11 );
}
add_action( 'init', 'udiseplus_security' );

/**
 * Add security headers
 */
function udiseplus_security_headers() {
    header( 'X-Content-Type-Options: nosniff' );
    header( 'X-Frame-Options: SAMEORIGIN' );
    header( 'X-XSS-Protection: 1; mode=block' );
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
}
add_action( 'send_headers', 'udiseplus_security_headers' );

/**
 * Enable Gzip compression
 */
function udiseplus_enable_gzip() {
    if ( ! in_array( 'ob_gzhandler', ob_list_handlers(), true ) ) {
        ob_start( 'ob_gzhandler' );
    }
}
add_action( 'init', 'udiseplus_enable_gzip' );
