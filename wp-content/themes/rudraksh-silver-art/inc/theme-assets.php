<?php
/**
 * Theme Asset Management — scripts and styles enqueue.
 * Clean, no block-editor dependencies.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', 'rsa_enqueue_frontend_assets' );
function rsa_enqueue_frontend_assets(): void {

    $manifest = rsa_vite_manifest();
    $ver      = RSA_VERSION;

    /* Google Fonts */
    wp_enqueue_style(
        'rsa-google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Cinzel:wght@400;600;700&family=Nunito+Sans:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    /* Main CSS from Vite manifest */
    $js_entry  = $manifest['js/main.js'] ?? [];
    $css_files = $js_entry['css'] ?? [];
    foreach ( $css_files as $i => $css_file ) {
        if ( ! file_exists( RSA_DIST_DIR . '/' . $css_file ) ) continue;
        wp_enqueue_style(
            'rsa-main' . ( $i > 0 ? "-{$i}" : '' ),
            RSA_DIST_URI . '/' . $css_file,
            [ 'rsa-google-fonts' ],
            $ver
        );
    }
    if ( empty( $css_files ) && file_exists( RSA_DIST_DIR . '/css/main.css' ) ) {
        wp_enqueue_style( 'rsa-main', RSA_DIST_URI . '/css/main.css', [ 'rsa-google-fonts' ], $ver );
    }

    $main_style = wp_style_is( 'rsa-main', 'registered' ) || wp_style_is( 'rsa-main', 'enqueued' ) ? 'rsa-main' : 'rsa-google-fonts';

    /* Theme overrides — contrast & refinements */
    if ( file_exists( RSA_DIST_DIR . '/css/theme-overrides.css' ) ) {
        wp_enqueue_style( 'rsa-theme-overrides', RSA_DIST_URI . '/css/theme-overrides.css', [ $main_style ], $ver );
    }

    /* Main JS */
    $js_file = $js_entry['file'] ?? 'js/main.js';
    if ( file_exists( RSA_DIST_DIR . '/' . $js_file ) ) {
        wp_enqueue_script( 'rsa-main', RSA_DIST_URI . '/' . $js_file, [], $ver, true );

        wp_localize_script( 'rsa-main', 'RSA', [
            'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'rsa_ajax' ),
            'whatsapp' => rsa_get( 'rsa_whatsapp', '' ),
            'phone'    => rsa_get( 'rsa_phone', '' ),
            'siteUrl'  => home_url(),
            'themeUrl' => RSA_URI,
            'i18n'     => [
                'inquirySuccess' => __( 'Thank you! We will contact you within 24 hours.', 'rudraksh-silver-art' ),
                'inquiryError'   => __( 'Something went wrong. Please try again.', 'rudraksh-silver-art' ),
                'required'       => __( 'This field is required.', 'rudraksh-silver-art' ),
            ],
        ] );
    }
}

/* Vite manifest reader */
function rsa_vite_manifest(): array {
    static $manifest = null;
    if ( $manifest !== null ) return $manifest;
    $path = RSA_DIST_DIR . '/.vite/manifest.json';
    $manifest = file_exists( $path ) ? ( json_decode( file_get_contents( $path ), true ) ?? [] ) : [];
    return $manifest;
}

/* Remove noise from wp_head */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
