<?php
/**
 * Theme setup: add_theme_support, image sizes, menus.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'after_setup_theme', 'rsa_setup' );
function rsa_setup() {

    load_theme_textdomain( 'rudraksh-silver-art', RSA_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form','comment-form','comment-list','gallery','caption','style','script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'block-templates' );
    add_theme_support( 'appearance-tools' );

    /* Editor color palette using ACF-managed brand colours */
    add_theme_support( 'editor-color-palette', [
        [ 'name' => 'Gold',       'slug' => 'gold',       'color' => '#C9A84C' ],
        [ 'name' => 'Deep Navy',  'slug' => 'deep-navy',  'color' => '#1A1A2E' ],
        [ 'name' => 'Ivory',      'slug' => 'ivory',      'color' => '#FAF8F3' ],
        [ 'name' => 'Charcoal',   'slug' => 'charcoal',   'color' => '#2D2D2D' ],
        [ 'name' => 'Silver',     'slug' => 'silver',     'color' => '#C0C0C0' ],
        [ 'name' => 'White',      'slug' => 'white',      'color' => '#FFFFFF' ],
    ] );

    /* Custom image sizes */
    add_image_size( 'rsa-hero',       1920, 900,  true );
    add_image_size( 'rsa-product',    800,  900,  true );
    add_image_size( 'rsa-thumb',      600,  450,  true );
    add_image_size( 'rsa-square',     600,  600,  true );
    add_image_size( 'rsa-wide',       1200, 600,  true );
    add_image_size( 'rsa-portrait',   600,  800,  true );
    add_image_size( 'rsa-gallery',    800,  600,  true );

    /* Navigation menus */
    register_nav_menus( [
        'primary'   => __( 'Primary Navigation', 'rudraksh-silver-art' ),
        'footer-1'  => __( 'Footer Column 1',    'rudraksh-silver-art' ),
        'footer-2'  => __( 'Footer Column 2',    'rudraksh-silver-art' ),
        'footer-3'  => __( 'Footer Column 3',    'rudraksh-silver-art' ),
    ] );

    /* Add editor stylesheet */
    add_editor_style( 'assets/dist/css/editor.css' );
}

/* Content width */
if ( ! isset( $content_width ) ) {
    $content_width = 1200;
}

/* Disable Gutenberg full-site editor (classic header/footer used) */
add_filter( 'use_block_editor_for_post_type', '__return_true' );

/* Allow SVG uploads */
add_filter( 'upload_mimes', function( $mimes ) {
    $mimes['svg']  = 'image/svg+xml';
    $mimes['webp'] = 'image/webp';
    $mimes['avif'] = 'image/avif';
    return $mimes;
} );

/* Add AVIF/WebP to allowed mime types */
add_filter( 'file_is_displayable_image', function( $result, $path ) {
    if ( ! $result ) {
        $info = @getimagesize( $path );
        if ( $info && in_array( $info['mime'], [ 'image/avif', 'image/webp' ], true ) ) {
            $result = true;
        }
    }
    return $result;
}, 10, 2 );
