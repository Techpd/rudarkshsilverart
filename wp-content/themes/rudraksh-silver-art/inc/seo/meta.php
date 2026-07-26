<?php
/**
 * Dynamic meta title, description, Open Graph, Twitter Card.
 * Defers to Yoast / Rank Math if active.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Skip if an SEO plugin is handling this */
function rsa_seo_plugin_active(): bool {
    return ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEOP_VERSION' ) );
}

add_action( 'wp_head', 'rsa_output_meta_tags', 1 );
function rsa_output_meta_tags(): void {
    if ( rsa_seo_plugin_active() ) return;

    global $post;

    /* --- Title & Description ---------------------------------------- */
    $site_name = get_bloginfo( 'name' );
    $sep       = ' | ';

    if ( is_singular( 'rsa_product' ) ) {
        $short_desc = rsa_field( $post->ID, 'rsa_product_short_desc', '' );
        $title      = get_the_title( $post ) . $sep . __( 'Handcrafted Silver', 'rudraksh-silver-art' ) . $sep . $site_name;
        $desc       = $short_desc ?: wp_trim_words( get_the_excerpt( $post ), 30 );
        $image      = get_the_post_thumbnail_url( $post->ID, 'rsa-wide' );
    } elseif ( is_singular() ) {
        $title = get_the_title( $post ) . $sep . $site_name;
        $desc  = wp_trim_words( get_the_excerpt( $post ) ?: get_the_content( null, false, $post ), 30 );
        $image = get_the_post_thumbnail_url( $post->ID, 'rsa-wide' );
    } elseif ( is_post_type_archive( 'rsa_product' ) ) {
        $title = __( 'Silver Products', 'rudraksh-silver-art' ) . $sep . $site_name;
        $desc  = __( 'Explore our range of handcrafted silver idols, religious artifacts, and bespoke silver gifts.', 'rudraksh-silver-art' );
        $image = '';
    } elseif ( is_front_page() ) {
        $title = $site_name . $sep . get_bloginfo( 'description' );
        $desc  = get_bloginfo( 'description' );
        $image = rsa_option( 'rsa_site_logo', [] )['url'] ?? '';
    } else {
        $title = wp_title( $sep, false, 'right' ) . $site_name;
        $desc  = get_bloginfo( 'description' );
        $image = '';
    }

    $desc  = wp_strip_all_tags( $desc );
    $url   = ( is_singular() && $post ) ? get_permalink( $post ) : ( ( isset( $_SERVER['HTTPS'] ) ? 'https' : 'http' ) . '://' . sanitize_text_field( $_SERVER['HTTP_HOST'] ?? '' ) . sanitize_text_field( $_SERVER['REQUEST_URI'] ?? '' ) );

    /* --- Output ------------------------------------------------------ */
    echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";
    echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";

    /* Open Graph */
    echo '<meta property="og:type" content="' . ( is_singular() ? 'article' : 'website' ) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
    echo '<meta property="og:locale" content="en_IN">' . "\n";
    if ( $image ) {
        echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
        echo '<meta property="og:image:width" content="1200">' . "\n";
        echo '<meta property="og:image:height" content="630">' . "\n";
    }

    /* Twitter Card */
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
    if ( $image ) echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";
}

/* Favicon */
add_action( 'wp_head', 'rsa_output_favicon', 2 );
function rsa_output_favicon(): void {
    $favicon = rsa_option( 'rsa_favicon', [] );
    if ( empty( $favicon['url'] ) ) return;
    echo '<link rel="icon" href="' . esc_url( $favicon['url'] ) . '" sizes="32x32">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url( $favicon['url'] ) . '">' . "\n";
}

/* Dynamic CSS vars from ACF options */
add_action( 'wp_head', 'rsa_output_css_vars', 5 );
function rsa_output_css_vars(): void {
    $primary    = rsa_option( 'rsa_primary_color',   '#d4a843' );
    $secondary  = rsa_option( 'rsa_secondary_color', '#2b2118' );
    $accent     = rsa_option( 'rsa_accent_color',    '#b8860b' );
    $light      = rsa_option( 'rsa_light_color',     '#fdfaf5' );
    $dark       = rsa_option( 'rsa_dark_color',      '#5a4a38' );
    $h_font     = rsa_option( 'rsa_heading_font',    'Cormorant Garamond' );
    $b_font     = rsa_option( 'rsa_body_font',       'Nunito Sans' );
    $radius     = rsa_option( 'rsa_border_radius',   '4' );
    $container  = rsa_option( 'rsa_container_width', '1280' );
    $base_size  = rsa_option( 'rsa_base_font_size',  '16' );

    echo '<style id="rsa-css-vars">:root{';
    echo '--rsa-primary:' . esc_attr( $primary ) . ';';
    echo '--rsa-secondary:' . esc_attr( $secondary ) . ';';
    echo '--rsa-accent:' . esc_attr( $accent ) . ';';
    echo '--rsa-light:' . esc_attr( $light ) . ';';
    echo '--rsa-dark:' . esc_attr( $dark ) . ';';
    echo '--rsa-font-heading:"' . esc_attr( $h_font ) . '";';
    echo '--rsa-font-body:"' . esc_attr( $b_font ) . '";';
    echo '--rsa-font-display:"Cinzel";';
    echo '--rsa-radius:' . absint( $radius ) . 'px;';
    echo '--rsa-container:' . absint( $container ) . 'px;';
    echo 'font-size:' . absint( $base_size ) . 'px;';
    echo '}</style>' . "\n";

    /* Google Fonts — always include Cinzel for labels/eyebrows */
    $heading_str = 'Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600';
    $cinzel_str  = 'Cinzel:wght@400;500;600;700';
    $body_str    = urlencode( $b_font ) . ':wght@200;300;400;600;700';
    $google_url  = 'https://fonts.googleapis.com/css2?family=' . $heading_str . '&family=' . $cinzel_str . '&family=' . $body_str . '&display=swap';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="stylesheet" href="' . esc_url( $google_url ) . '">' . "\n";
}
