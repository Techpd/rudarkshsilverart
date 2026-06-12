<?php
/**
 * Performance optimisations — lazy loading, preload, defer, WebP.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ── Defer non-critical scripts ─────────────────────────────────── */
add_filter( 'script_loader_tag', function( string $tag, string $handle ): string {
    $no_defer = [ 'jquery', 'rsa-main', 'wp-embed' ];
    if ( in_array( $handle, $no_defer, true ) || is_admin() ) return $tag;
    if ( str_contains( $tag, 'defer' ) || str_contains( $tag, 'async' ) ) return $tag;
    return str_replace( ' src=', ' defer src=', $tag );
}, 10, 2 );

/* ── Add fetchpriority=high to LCP image (first img on page) ────── */
add_filter( 'wp_get_attachment_image_attributes', function( $attr, $_attachment, $size ) {
    static $lcp_done = false;
    if ( ! $lcp_done && in_array( $size, [ 'rsa-hero', 'rsa-product', 'full', 'large' ], true ) && ! is_admin() ) {
        $attr['fetchpriority'] = 'high';
        $attr['loading']       = 'eager';
        $lcp_done = true;
    }
    return $attr;
}, 10, 3 );

/* ── Add preload hints for critical assets ──────────────────────── */
add_action( 'wp_head', 'rsa_preload_hints', 0 );
function rsa_preload_hints(): void {
    $manifest  = rsa_vite_manifest();
    $css_files = $manifest['js/main.js']['css'] ?? [];
    if ( ! empty( $css_files[0] ) ) {
        $css = RSA_DIST_URI . '/' . $css_files[0];
        echo '<link rel="preload" href="' . esc_url( $css ) . '" as="style">' . "\n";
    }

    // Preload first hero image if on front page
    if ( is_front_page() ) {
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    }
}

/* ── Disable emojis (saves ~17KB) ───────────────────────────────── */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
add_filter( 'emoji_svg_url', '__return_false' );

/* ── Remove unnecessary head noise ─────────────────────────────── */
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
remove_action( 'wp_head', 'feed_links_extra', 3 );

/* ── Enable browser caching via .htaccess (filters added to template) */
add_filter( 'wp_headers', function( $headers ) {
    if ( ! is_admin() ) {
        $headers['Cache-Control'] = 'public, max-age=3600, must-revalidate';
    }
    return $headers;
} );

/* ── Native lazy load on all images ────────────────────────────── */
add_filter( 'wp_lazy_loading_enabled', '__return_true' );

/* ── Remove query strings from static assets ───────────────────── */
add_filter( 'script_loader_src', 'rsa_remove_query_strings' );
add_filter( 'style_loader_src',  'rsa_remove_query_strings' );
function rsa_remove_query_strings( string $src ): string {
    if ( str_contains( $src, site_url() ) && str_contains( $src, '?ver=' ) ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}

/* ── Heartbeat API — limit to admin only ───────────────────────── */
add_filter( 'heartbeat_settings', function( $settings ) {
    $settings['interval'] = 60;
    return $settings;
} );
add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
        wp_deregister_script( 'heartbeat' );
    }
} );
