<?php
/**
 * Theme Setup — add_theme_support, image sizes, nav menus.
 * Block editor removed; uses classic PHP templates.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', 'rsa_theme_setup' );
function rsa_theme_setup(): void {
    load_theme_textdomain( 'rudraksh-silver-art', RSA_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );

    /* Image sizes */
    add_image_size( 'rsa-hero',     1920, 900, true );
    add_image_size( 'rsa-product',  800,  900, true );
    add_image_size( 'rsa-thumb',    600,  450, true );
    add_image_size( 'rsa-square',   600,  600, true );
    add_image_size( 'rsa-wide',     1200, 600, true );
    add_image_size( 'rsa-portrait', 600,  800, true );

    /* Navigation menus */
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'rudraksh-silver-art' ),
        'footer-1' => __( 'Footer Quick Links',  'rudraksh-silver-art' ),
        'footer-2' => __( 'Footer Collections',  'rudraksh-silver-art' ),
    ] );

    /* Allow extra mime types */
    add_filter( 'upload_mimes', function( $mimes ) {
        $mimes['svg']  = 'image/svg+xml';
        $mimes['webp'] = 'image/webp';
        $mimes['avif'] = 'image/avif';
        return $mimes;
    } );
}

if ( ! isset( $content_width ) ) $content_width = 1200;

add_filter( 'body_class', 'rsa_body_classes' );
function rsa_body_classes( array $classes ): array {
    if ( is_front_page() ) {
        $classes[] = 'rsa-has-hero-swiper';
    }
    return $classes;
}

/* Disable block editor for pages — use classic editor via classic-editor plugin or theme filter */
add_filter( 'use_block_editor_for_post', '__return_false' );
add_filter( 'use_block_editor_for_post_type', '__return_false' );

/* Register widget areas for footer */
add_action( 'widgets_init', 'rsa_register_sidebars' );
function rsa_register_sidebars(): void {
    $defaults = [
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ];
    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Footer Column 1', 'rudraksh-silver-art' ),
        'id'   => 'footer-1',
    ] ) );
    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Footer Column 2', 'rudraksh-silver-art' ),
        'id'   => 'footer-2',
    ] ) );
    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Blog Sidebar', 'rudraksh-silver-art' ),
        'id'   => 'blog-sidebar',
    ] ) );
}
